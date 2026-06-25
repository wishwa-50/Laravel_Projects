<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CustomerLead;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateLeadStatusRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerLeadController extends Controller
{
    /**
     * GET /api/customer-leads
     * Returns a list of customer leads with specific attributes.
     */
    public function index(Request $request)
    {
        // Based on the request, fetching only: id, name_with_initials, full_name, nic, customer_code
        // Note: The model has new_nic and old_nic. We use new_nic for 'nic'.
        $leads = CustomerLead::select([
            'id',
            'name_with_initials',
            'full_name',
            'new_nic as nic',
            'customer_code'
        ])->get();

        return response()->json([
            'status' => 'success',
            'data' => $leads
        ]);
    }

    /**
     * GET /api/customer-leads/{id}
     * Returns full data for a specific customer lead including related information.
     */
    public function show($id)
    {
        $lead = CustomerLead::with([
            'images',
            'recoveryOfficer',
            'creator',
            'businessCategory',
            'activities',
            'route',
            'occupations',
            'bankAccounts',
            'firstVisit',
            'secondVisit',
            'agreementSigning',
            'comments'
        ])->find($id);

        if (!$lead) {
            return response()->json([
                'status' => 'error',
                'message' => 'Customer lead not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $lead
        ]);
    }

    /**
     * POST /api/customer-leads/update-status
     * Updates the status of a customer lead and calls the relevant process function.
     */
    public function updateStatus(UpdateLeadStatusRequest $request)
    {
        $lead = CustomerLead::find($request->lead_id);
        $status = $request->status;

        switch ($status) {
            case 'approve-for-first-visit-in-progress':
                return $this->approveForFirstVisitInProgress($lead, $request);
            case 'approved-for-first-visit':
                return $this->approvedForFirstVisit($lead, $request);
            case 'approve-for-second-visit-in-progress':
                return $this->approveForSecondVisitInProgress($lead, $request);
            case 'approved-for-second-visit':
                return $this->approvedForSecondVisit($lead, $request);
            case 'document-sigining-in-progress':
                return $this->documentSiginingInProgress($lead, $request);
            case 'document-siginig-complete':
                return $this->documentSiginigComplete($lead, $request);
            case 'agreement-sigining-in-progress':
                return $this->agreementSiginingInProgress($lead, $request);
            case 'agreement-sigining-complete':
                return $this->agreementSiginingComplete($lead, $request);
            case 'mapped-to-customer':
                return $this->mappedToCustomer($lead, $request);
            case 'rejected':
                return $this->rejected($lead, $request);
            default:
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid status provided'
                ], 400);
        }
    }

    private function saveComments(CustomerLead $lead, UpdateLeadStatusRequest $request, $stage)
    {
        if ($request->has('comments')) {
            foreach ($request->comments as $commentText) {
                \App\Models\CustomerLeadHasComment::create([
                    'customer_lead_id' => $lead->id,
                    'uploaded_user' => $request->user_id,
                    'text' => $commentText,
                    'stage' => $stage,
                ]);
            }
        }
    }

    private function saveImages(CustomerLead $lead, UpdateLeadStatusRequest $request, $imageType)
    {
        $processedImages = [];

        if ($request->has('location_images')) {
            foreach ($request->location_images as $imageItem) {
                $tag = null;
                $base64Image = null;

                if (is_array($imageItem)) {
                    $tag = $imageItem['tag'] ?? null;
                    $base64Image = $imageItem['image'] ?? null;
                } elseif (is_string($imageItem)) {
                    $base64Image = $imageItem;
                }

                if (!is_string($base64Image)) {
                    continue;
                }

                if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
                    $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
                    $type = strtolower($type[1]); // jpg, png, etc

                    if (!in_array($type, ['jpg', 'jpeg', 'gif', 'png'])) {
                        continue;
                    }

                    $base64Image = str_replace(' ', '+', $base64Image);
                    $image = base64_decode($base64Image);

                    if ($image === false) {
                        continue;
                    }
                } else {
                    // If it's not a base64 string, skip it to avoid PDOException
                    continue;
                }

                $fileName = 'lead_' . $lead->id . '_' . time() . '_' . Str::random(10) . '.' . $type;
                $path = 'lead_images/' . $fileName;

                Storage::disk('public')->put($path, $image);

                // Combine stage + tag, e.g. "First Visit - outside"
                $fullImageType = $tag ? $imageType . ' - ' . $tag : $imageType;

                \App\Models\LeadHasImages::create([
                    'lead_id' => $lead->id,
                    'image_path' => $path,
                    'image_type' => $fullImageType,
                    'latitude' => $request->location['latitude'] ?? null,
                    'longitude' => $request->location['longitude'] ?? null,
                ]);

                $processedImages[] = [
                    'tag' => $fullImageType,
                    'image' => $path
                ];
            }
        }

        return $processedImages;
    }

    private function approveForFirstVisitInProgress(CustomerLead $lead, UpdateLeadStatusRequest $request)
    {
        $lead->update(['status' => $request->status]);
        \Log::info('status at first approval', ['status' => $request->status]);

        // dd($request->all());

        \App\Models\CustomerLeadFirstVisit::updateOrCreate(
            ['customer_lead_id' => $lead->id],
            [
                'first_visit_visited_date' => $request->visited_date,
                'first_visit_latitude' => $request->location['latitude'],
                'first_visit_longitude' => $request->location['longitude'],
                'location_mismatch_status' => $request->locations_mismtachs,
                'first_visit_visited' => 0,
            ]
        );

        return response()->json(['status' => 'success', 'message' => 'Processed: approve-for-first-visit-in-progress']);
    }

    private function approvedForFirstVisit(CustomerLead $lead, UpdateLeadStatusRequest $request)
    {
        $lead->update(['status' => $request->status]);
        \Log::info('status at first approval', ['status' => $request->status]);

        // dd($request->all());

        $this->saveComments($lead, $request, 'Initial Approval');
        $this->saveImages($lead, $request, 'Initial Approval');

        \App\Models\CustomerLeadFirstVisit::updateOrCreate(
            ['customer_lead_id' => $lead->id],
            [
                'first_visit_visited_date' => $request->visited_date,
                'first_visit_latitude' => $request->location['latitude'],
                'first_visit_longitude' => $request->location['longitude'],
                'location_mismatch_status' => $request->locations_mismtachs,
                'first_visit_address' => $request->first_visit_address,
                'first_visit_visited' => 0,
                // Document handed-over flag
                'first_visit_handed_over_document' => $request->application_handed_over ? 1 : 0,
                // Document checklist
                'doc_nic_dl_passport' => $request->nic_copy ? 1 : 0,
                'doc_spouse_nic_dl_passport' => $request->spouse_nic_copy ? 1 : 0,
                'doc_marriage_birth_certs' => $request->marriage_children_certs ? 1 : 0,
                'doc_utility_bill' => $request->utility_bill ? 1 : 0,
                'doc_gramaniladhari_cert' => $request->gramaniladhari_certificate ? 1 : 0,
                'doc_business_registration' => $request->br_copy ? 1 : 0,
                'doc_rent_agreement' => $request->rent_agreement ? 1 : 0,
                'doc_bank_book' => $request->bank_book_copy ? 1 : 0,
                'doc_bank_statements' => $request->bank_statements ? 1 : 0,
                'doc_income_tax_id' => $request->income_tax_id ? 1 : 0,
                'doc_salary_slips' => $request->salary_slips ? 1 : 0,
                'doc_employment_letter' => $request->employer_letter ? 1 : 0,
                'doc_photos_residence_business' => $request->business_residence_photos ? 1 : 0,
                'doc_location_residence_business' => $request->business_residence_location ? 1 : 0,
                'doc_photos_vehicle' => $request->vehicle_photos ? 1 : 0,
                'doc_location_vehicle' => $request->vehicle_location ? 1 : 0,
                'doc_cheque_for_100_rupee' => $request->hundred_ruppe_cheque ? 1 : 0,
            ]
        );
        \Log::info('Checklist value after FirstVisit update (approvedForFirstVisit):', [
            'raw_request_value' => $request->hundred_ruppe_cheque,
            'mapped_db_value' => $request->hundred_ruppe_cheque ? 1 : 0
        ]);
        $saved_first_visit = \App\Models\CustomerLeadFirstVisit::where('customer_lead_id', $lead->id)->first();
        \Log::info('Final database state for First Visit Model (approvedForFirstVisit):', ['status' => $saved_first_visit]);

        return response()->json(['status' => 'success', 'message' => 'Processed: approved-for-first-visit']);
    }

    private function approveForSecondVisitInProgress(CustomerLead $lead, UpdateLeadStatusRequest $request)
    {
        \Log::info('status at second approval', ['status' => $request->all()]);
        $lead->update(['status' => $request->status]);

        $this->saveComments($lead, $request, 'First Visit');
        $savedPhotos = $this->saveImages($lead, $request, 'First Visit');

        // \App\Models\CustomerLeadSecondVisit::updateOrCreate(
        //     ['customer_lead_id' => $lead->id],
        //     [
        //         'second_visit_visited_date' => $request->visited_date,
        //         'second_visit_location' => $request->location['latitude'] . ',' . $request->location['longitude'],
        //         'second_visit_latitude' => $request->location['latitude'],
        //         'second_visit_longitude' => $request->location['longitude'],
        //         'second_visit_aprroval_status' => 'pending',
        //         'approve_amount' => $request->approved_value ?? null,
        //         'customer_stock_value' => $request->stock_value ?? null,
        //         'photos' => $savedPhotos,
        //         // 'comment' => $request->has('comments') ? implode("\n", $request->comments) : null,
        //     ]
        // );

        // Update first visit fields (address + document checklist) if any are provided
        $firstVisitData = [];

        if ($request->filled('first_visit_address')) {
            $firstVisitData['first_visit_address'] = $request->first_visit_address;
        }

        // Save location mismatch status and coordinates to first visit
        if ($request->has('locations_mismtachs')) {
            $firstVisitData['location_mismatch_status'] = $request->locations_mismtachs;
        }

        if ($request->has('location')) {
            $firstVisitData['first_visit_latitude'] = $request->location['latitude'] ?? null;
            $firstVisitData['first_visit_longitude'] = $request->location['longitude'] ?? null;
        }

        // Document handed-over flag
        if ($request->has('application_handed_over')) {
            $firstVisitData['first_visit_handed_over_document'] = $request->application_handed_over ? 1 : 0;
        }

        // Document checklist booleans
        $docMap = [
            'nic_copy' => 'doc_nic_dl_passport',
            'spouse_nic_copy' => 'doc_spouse_nic_dl_passport',
            'marriage_children_certs' => 'doc_marriage_birth_certs',
            'utility_bill' => 'doc_utility_bill',
            'gramaniladhari_certificate' => 'doc_gramaniladhari_cert',
            'br_copy' => 'doc_business_registration',
            'rent_agreement' => 'doc_rent_agreement',
            'bank_book_copy' => 'doc_bank_book',
            'bank_statements' => 'doc_bank_statements',
            'income_tax_id' => 'doc_income_tax_id',
            'salary_slips' => 'doc_salary_slips',
            'employer_letter' => 'doc_employment_letter',
            'business_residence_photos' => 'doc_photos_residence_business',
            'business_residence_location' => 'doc_location_residence_business',
            'vehicle_photos' => 'doc_photos_vehicle',
            'vehicle_location' => 'doc_location_vehicle',
            'hundred_ruppe_cheque' => 'doc_cheque_for_100_rupee',
        ];

        foreach ($docMap as $requestKey => $dbColumn) {
            if ($request->has($requestKey)) {
                $firstVisitData[$dbColumn] = $request->$requestKey ? 1 : 0;
            }
        }

        if (!empty($firstVisitData)) {
            \App\Models\CustomerLeadFirstVisit::updateOrCreate(
                ['customer_lead_id' => $lead->id],
                $firstVisitData
            );
        }

        $saved_first_visit = \App\Models\CustomerLeadFirstVisit::where('customer_lead_id', $lead->id)->first();
        \Log::info('status at second approval in progress (First Visit Model)', ['status' => $saved_first_visit]);

        return response()->json(['status' => 'success', 'message' => 'Processed: approve-for-second-visit-in-progress']);
    }

    private function approvedForSecondVisit(CustomerLead $lead, UpdateLeadStatusRequest $request)
    {
        \Log::info('status at second approval', ['status' => $request->all()]);

        $lead->update(['status' => $request->status]);

        $this->saveComments($lead, $request, 'First Visit');
        $savedPhotos = $this->saveImages($lead, $request, 'First Visit');

        // \App\Models\CustomerLeadSecondVisit::updateOrCreate(
        //     ['customer_lead_id' => $lead->id],
        //     [
        //         'second_visit_visited_date' => $request->visited_date,
        //         'second_visit_location' => $request->location['latitude'] . ',' . $request->location['longitude'],
        //         'second_visit_latitude' => $request->location['latitude'],
        //         'second_visit_longitude' => $request->location['longitude'],
        //         'approve_amount' => $request->approved_value,
        //         'customer_stock_value' => $request->stock_value,
        //         'second_visit_aprroval_status' => 'approved',
        //         'photos' => $savedPhotos,
        //         'comment' => $request->has('comments') ? implode("\n", $request->comments) : null,
        //     ]
        // );

        // Update first visit fields (address + document checklist)
        $firstVisitData = [];

        if ($request->filled('first_visit_address')) {
            $firstVisitData['first_visit_address'] = $request->first_visit_address;
        }

        if ($request->has('locations_mismtachs')) {
            $firstVisitData['location_mismatch_status'] = $request->locations_mismtachs;
        }

        if ($request->has('location')) {
            $firstVisitData['first_visit_latitude'] = $request->location['latitude'] ?? null;
            $firstVisitData['first_visit_longitude'] = $request->location['longitude'] ?? null;
        }

        if ($request->has('application_handed_over')) {
            $firstVisitData['first_visit_handed_over_document'] = $request->application_handed_over ? 1 : 0;
            $firstVisitData['first_visit_visited'] = 1;
        }

        $docMap = [
            'nic_copy' => 'doc_nic_dl_passport',
            'spouse_nic_copy' => 'doc_spouse_nic_dl_passport',
            'marriage_children_certs' => 'doc_marriage_birth_certs',
            'utility_bill' => 'doc_utility_bill',
            'gramaniladhari_certificate' => 'doc_gramaniladhari_cert',
            'br_copy' => 'doc_business_registration',
            'rent_agreement' => 'doc_rent_agreement',
            'bank_book_copy' => 'doc_bank_book',
            'bank_statements' => 'doc_bank_statements',
            'income_tax_id' => 'doc_income_tax_id',
            'salary_slips' => 'doc_salary_slips',
            'employer_letter' => 'doc_employment_letter',
            'business_residence_photos' => 'doc_photos_residence_business',
            'business_residence_location' => 'doc_location_residence_business',
            'vehicle_photos' => 'doc_photos_vehicle',
            'vehicle_location' => 'doc_location_vehicle',
            'hundred_ruppe_cheque' => 'doc_cheque_for_100_rupee',
        ];

        foreach ($docMap as $requestKey => $dbColumn) {
            if ($request->has($requestKey)) {
                $firstVisitData[$dbColumn] = $request->$requestKey ? 1 : 0;
            }
        }

        \Log::info('Data prepared for FirstVisit update (approved-for-second-visit):', ['lead_id' => $lead->id, 'data' => $firstVisitData]);

        if (!empty($firstVisitData)) {
            $result = \App\Models\CustomerLeadFirstVisit::updateOrCreate(
                ['customer_lead_id' => $lead->id],
                $firstVisitData
            );
            \Log::info('Result of FirstVisit updateOrCreate:', ['id' => $result->id, 'doc_cheque' => $result->doc_cheque_for_100_rupee]);
        }

        $saved_first_visit = \App\Models\CustomerLeadFirstVisit::where('customer_lead_id', $lead->id)->first();
        \Log::info('Final database state for First Visit Model in method:', ['status' => $saved_first_visit]);

        return response()->json(['status' => 'success', 'message' => 'Processed: approved-for-second-visit']);
    }

    private function documentSiginingInProgress(CustomerLead $lead, UpdateLeadStatusRequest $request)
    {
        $lead->update(['status' => $request->status]);

        $this->saveComments($lead, $request, 'Second Visit');
        $savedPhotos = $this->saveImages($lead, $request, 'Second Visit');


        \App\Models\CustomerLeadSecondVisit::updateOrCreate(
            ['customer_lead_id' => $lead->id],
            [
                'second_visit_visited_date' => $request->visited_date,
                'second_visit_location' => $request->first_visit_address,
                'second_visit_latitude' => $request->location['latitude'],
                'second_visit_longitude' => $request->location['longitude'],
                'approve_amount' => $request->approved_value,
                'customer_stock_value' => $request->stock_value,
                'location_mismatch_status' => $request->locations_mismtachs,
                'second_visit_aprroval_status' => 'not approved',
                // 'photos' => $savedPhotos,
                // 'comment' => $request->has('comments') ? implode("\n", $request->comments) : null,
            ]
        );

        return response()->json(['status' => 'success', 'message' => 'Processed: document-sigining-in-progress']);
    }

    private function documentSiginigComplete(CustomerLead $lead, UpdateLeadStatusRequest $request)
    {
        $lead->update(['status' => $request->status]);

        $this->saveComments($lead, $request, 'Agreement Signing');
        $savedPhotos = $this->saveImages($lead, $request, 'Agreement Signing');

        \App\Models\CustomerLeadSecondVisit::updateOrCreate(
            ['customer_lead_id' => $lead->id],
            [
                'second_visit_visited_date' => $request->visited_date,
                'second_visit_location' => $request->first_visit_address,
                'second_visit_latitude' => $request->location['latitude'],
                'second_visit_longitude' => $request->location['longitude'],
                'approve_amount' => $request->approved_value,
                'customer_stock_value' => $request->stock_value,
                'location_mismatch_status' => $request->locations_mismtachs,
                'second_visit_aprroval_status' => 'approved',
                // 'photos' => $savedPhotos,
                // 'comment' => $request->has('comments') ? implode("\n", $request->comments) : null,
            ]
        );

        return response()->json(['status' => 'success', 'message' => 'Processed: document-siginig-complete']);
    }


    private function agreementSiginingInProgress(CustomerLead $lead, UpdateLeadStatusRequest $request)
    {
        $lead->update(['status' => $request->status]);

        $this->saveComments($lead, $request, 'Agreement Signing');
        $savedPhotos = $this->saveImages($lead, $request, 'Agreement Signing');

        \App\Models\CustomerLeadAgreementSigning::updateOrCreate(
            ['customer_lead_id' => $lead->id],
            [
                'location_mismatch_status' => $request->locations_mismtachs,
                'agreement_signing_address' => $request->first_visit_address,
                'agreement_signing_date' => $request->visited_date,
                'location' => json_encode($request->location),
                'photos' => $savedPhotos,
                'comment' => $request->has('comments') ? implode("\n", $request->comments) : null,
            ]
        );

        return response()->json(['status' => 'success', 'message' => 'Processed: document-sigining-in-progress']);
    }


    private function agreementSiginingComplete(CustomerLead $lead, UpdateLeadStatusRequest $request)
    {
        $lead->update(['status' => $request->status]);

        $this->saveComments($lead, $request, 'Agreement Signing');
        $savedPhotos = $this->saveImages($lead, $request, 'Agreement Signing');


        \App\Models\CustomerLeadAgreementSigning::updateOrCreate(
            ['customer_lead_id' => $lead->id],
            [
                'location_mismatch_status' => $request->locations_mismtachs,
                'agreement_signing_address' => $request->first_visit_address,
                'agreement_signing_date' => $request->visited_date,
                'location' => json_encode($request->location),
                'photos' => $savedPhotos,
                'comment' => $request->has('comments') ? implode("\n", $request->comments) : null,
            ]
        );

        return response()->json(['status' => 'success', 'message' => 'Processed: document-sigining-in-progress']);
    }

    private function mappedToCustomer(CustomerLead $lead, UpdateLeadStatusRequest $request)
    {
        $lead->update(['status' => $request->status]);
        return response()->json(['status' => 'success', 'message' => 'Processed: mapped-to-customer']);
    }

    private function rejected(CustomerLead $lead, UpdateLeadStatusRequest $request)
    {
        if ($lead->status === 'approved-for-first-visit') {
            $lead->is_visited = 1;
        }

        $lead->status = $request->status;
        $lead->save();

        return response()->json(['status' => 'success', 'message' => 'Processed: rejected']);
    }

    /**
     * POST /api/customer-leads/verify-location
     *
     * Checks whether the incoming coordinates are within a 200m×200m square
     * of the lead's first "Own Business" occupation location.
     *
     * Request body:
     *   lead_id   (required) - ID of the customer lead
     *   latitude  (required) - Incoming latitude to verify
     *   longitude (required) - Incoming longitude to verify
     */
    public function verifyLocation(Request $request)
    {
        $request->validate([
            'lead_id' => 'required|exists:customer_leads,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        // Fetch the first "Own Business" occupation for this lead
        $occupation = \App\Models\LeadOccupation::where('lead_id', $request->lead_id)
            ->where('type', 'Own Business')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->first();

        if (!$occupation) {
            return response()->json([
                'status' => 'success',
                'base_location_found' => false,
                'message' => 'Base location could not be found. No "Own Business" occupation with a registered location exists for this lead.',
            ]);
        }

        $baseLat = (float) $occupation->latitude;
        $baseLng = (float) $occupation->longitude;
        $incomingLat = (float) $request->latitude;
        $incomingLng = (float) $request->longitude;

        // 200m bounding box:
        // ~0.0009 degrees latitude  ≈ 100m  → ±0.0009 gives a 200m N-S span
        // Longitude degrees vary with latitude, so scale by cos(lat) to keep it square
        $latOffset = 0.0009; // ~100m in latitude degrees
        $lngOffset = 0.0009 / max(cos(deg2rad($baseLat)), 0.0001); // adjusted for longitude

        $latMin = $baseLat - $latOffset;
        $latMax = $baseLat + $latOffset;
        $lngMin = $baseLng - $lngOffset;
        $lngMax = $baseLng + $lngOffset;

        $isWithinBounds =
            $incomingLat >= $latMin && $incomingLat <= $latMax &&
            $incomingLng >= $lngMin && $incomingLng <= $lngMax;

        // Also compute the actual Haversine distance for informational purposes
        $earthRadius = 6371000; // metres
        $dLat = deg2rad($incomingLat - $baseLat);
        $dLng = deg2rad($incomingLng - $baseLng);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($baseLat)) * cos(deg2rad($incomingLat)) * sin($dLng / 2) ** 2;
        $distanceMetres = $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));

        return response()->json([
            'status' => 'success',
            'within_200m' => $isWithinBounds,
            'distance_metres' => round($distanceMetres, 2),
            'base_location' => [
                'latitude' => $baseLat,
                'longitude' => $baseLng,
            ],
            'incoming_location' => [
                'latitude' => $incomingLat,
                'longitude' => $incomingLng,
            ],
            'bounding_box' => [
                'lat_min' => $latMin,
                'lat_max' => $latMax,
                'lng_min' => $lngMin,
                'lng_max' => $lngMax,
            ],
        ]);
    }

    /**
     * GET /api/collector/customer-leads
     * Returns a list of customer leads assigned to the authenticated collector's routes.
     */
    public function collectorLeads(Request $request)
    {
        $userId = $request->user()->id;

        // Get route IDs assigned to this collector
        $routeIds = \Illuminate\Support\Facades\DB::table('collector_has_route')
            ->where('collector_id', $userId)
            ->pluck('route_id');

        // Fetch leads belonging to those routes
        $leads = CustomerLead::whereIn('route_id', $routeIds)
            ->with([
                'businessCategory',
                'route',
                'recoveryOfficer'
            ])
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $leads
        ]);
    }
}
