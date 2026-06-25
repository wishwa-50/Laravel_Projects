<?php

namespace Modules\Leasings\app\Http\Controllers;

use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use App\Traits\CommonCRUDTrait;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Modules\Admin\app\Models\VehicleYard;
use Modules\Admin\app\Models\AuctionCompany;
use Modules\Leasings\app\Models\LeasingLoanCode;
use Modules\Leasings\app\Models\LeasingVehicleDetail;
use Modules\Leasings\app\Models\LeasingYardCheckList;
use Modules\Leasings\app\Models\LeasingYardHasFacility;
use Modules\Leasings\app\Models\LeasingYardToolsCheckList;
use Modules\Leasings\app\Models\LeasingYardLightsCheckList;
use Modules\Leasings\app\Models\LeasingYardWheelsCheckList;
use Modules\Leasings\app\Models\LeasingYardDevicesCheckList;
use Modules\Leasings\app\Models\LeasingYardFittingsCheckList;
use Modules\Leasings\app\Models\LeasingYardTractorDetailsCheckList;
use Modules\Leasings\app\Http\Requests\LeasingYardHasFacilityRequest;
use Modules\Leasings\app\Models\LeasingFacilityDetail;

class LeasingYardHasFacilityController extends Controller
{
    use CommonCRUDTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LeasingYardHasFacility::with('yard', 'facility_detail', 'facility_detail.customer');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('status', function ($data) {
                        switch ($data->release_status) {
                            case 'not_released':
                                $status = '<span class="badge bg-danger " style="text-transform: capitalize">Not Released</span>';
                                break;
                            case 'settled':
                                $status = '<span class="badge bg-success " style="text-transform: capitalize">Settled</span>';
                                break;
                            case 'transferred':
                                $status = '<span class="badge bg-secondary " style="text-transform: capitalize">Transferred</span>';
                                break;
                            case 'auction':
                                $status = '<span class="badge bg-info " style="text-transform: capitalize">Auctioned</span>';
                                break;
                            case 'settle_pending':
                                $status = '<span class="badge bg-warning " style="text-transform: capitalize">Pending for Settlement</span>';
                                break;
                            case 'transfer_pending':
                                $status = '<span class="badge bg-warning " style="text-transform: capitalize">Pending for Transfer</span>';
                                break;
                            case 'auction_pending':
                                $status = '<span class="badge bg-warning " style="text-transform: capitalize">Pending for Auction</span>';
                                break;
                            default:
                                $status = '<span class="badge bg-warning " style="text-transform: capitalize">Not Released</span>';
                        }
                        return $status;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-toggle="tooltip" data-placement="top" title="Insert Check List" class="btn btn-info btn-sm btn-show mt-1" data-id=\'' . $data->id . '\' data-checklist_id=\'' . $data->check_list_id . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        if (isset($data->check_list_release_id) && $data->release_status != 'not_released' && $data->release_status != "settle_pending") {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-toggle="tooltip" data-placement="top" title="Release Check List" class="btn btn-secondary btn-sm btn-show mt-1" data-id=\'' . $data->id . '\' data-checklist_id=\'' . $data->check_list_release_id . '\' data-checklist_state="release" ><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if ($data->release_status == 'not_released') {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-toggle="tooltip" data-placement="top" title="Release" class="btn btn-success btn-sm btn-transfer mt-1" data-id=\'' . $data->id . '\' data-checklist_id=\'' . $data->check_list_id . '\'><i class="ri ri-file-transfer-line"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $yards = VehicleYard::all();
            return view('leasings::YardProcess.index', compact('yards'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function store(LeasingYardHasFacilityRequest $request): \Illuminate\Http\JsonResponse
    {
        // dd($request->all());

        DB::beginTransaction();
        try {

            $input = $request->all();
            // dd($input);
            $loan_code = LeasingFacilityDetail::where('facility_code', $request->facility_code)->first();
            if (!isset($loan_code)) {
                return response()->json(['message' => 'Facility can\'t find', 'status' => false], 500);
            }

            if(LeasingYardHasFacility::where('facility_id', $loan_code->id)->where('yard_id', $request->yard_id)->where('release_status', 'not_released')->exists()){
                return response()->json(['message' => 'This facility already added to the yard and not yet released', 'status' => false], 500);
            }

            $input['facility_id'] = $loan_code->id;
            $input['release_status'] = 'not_released';
            $checklist = $input['checklist'];
            unset($input['checklist']);

            $lights_check_list = LeasingYardLightsCheckList::create($checklist);
            $checklist['yard_lights_check_list_id'] = $lights_check_list->id;

            $device_check_list = LeasingYardDevicesCheckList::create($checklist);
            $checklist['yard_devices_check_list_id'] = $device_check_list->id;

            $wheel_check_list = LeasingYardWheelsCheckList::create($checklist);
            $checklist['yard_wheels_check_list_id'] = $wheel_check_list->id;

            $tool_check_list = LeasingYardToolsCheckList::create($checklist);
            $checklist['yard_tools_check_list_id'] = $tool_check_list->id;

            $fitting_check_list = LeasingYardFittingsCheckList::create($checklist);
            $checklist['yard_fittings_check_list_id'] = $fitting_check_list->id;

            $tractor_detail_check_list = LeasingYardTractorDetailsCheckList::create($checklist);
            $checklist['yard_tractor_check_list_id'] = $tractor_detail_check_list->id;

            $checklist['state'] = 'insert';
            $check_list = LeasingYardCheckList::create($checklist);
            $input['check_list_id'] = $check_list->id;

            LeasingYardHasFacility::create($input);
            DB::commit();
            return response()->json(['message' => 'Facility Added To Yard Successfully', 'status' => true], 200);
        } catch (\Throwable $t) {
            DB::rollBack();
            return response()->json(['message' => $t->getMessage(), 'status' => false], 500);
        }
    }

    public function update(LeasingYardHasFacilityRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        // dd("here");
        DB::beginTransaction();

        try {
            $yard_facility = LeasingYardHasFacility::findOrFail($id);
            $input = $request->all();
            $checklist = $input['checklist'];
            unset($input['checklist']);

            // Create sub checklists
            $lights_check_list = LeasingYardLightsCheckList::create($checklist);
            $device_check_list = LeasingYardDevicesCheckList::create($checklist);
            $wheel_check_list = LeasingYardWheelsCheckList::create($checklist);
            $tool_check_list = LeasingYardToolsCheckList::create($checklist);
            $fitting_check_list = LeasingYardFittingsCheckList::create($checklist);
            $tractor_detail_check_list = LeasingYardTractorDetailsCheckList::create($checklist);

            // Prepare main checklist
            $checklist['yard_lights_check_list_id'] = $lights_check_list->id;
            $checklist['yard_devices_check_list_id'] = $device_check_list->id;
            $checklist['yard_wheels_check_list_id'] = $wheel_check_list->id;
            $checklist['yard_tools_check_list_id'] = $tool_check_list->id;
            $checklist['yard_fittings_check_list_id'] = $fitting_check_list->id;
            $checklist['yard_tractor_check_list_id'] = $tractor_detail_check_list->id;
            $checklist['state'] = 'release';

            $check_list = LeasingYardCheckList::create($checklist);

            // Update yard_facility
            $yard_facility->check_list_release_id = $check_list->id;
            $yard_facility->release_status = $input['release_status'];

            if ($input['release_status'] === 'auction_pending') {
                $yard_facility->auction_company_id = $input['auction_company_id'] ?? null;
                $yard_facility->auction_address = $input['auction_address'] ?? null;
                $yard_facility->auction_location = $input['auction_location'] ?? null;
            }

            $yard_facility->save(); // ✅ ensures persistence

            DB::commit();

            $message = match ($input['release_status']) {
                'auction_pending' => 'Vehicle Auction Request Successfully',
                'settle_pending' => 'Vehicle Settlement Request Successfully',
                'transfer_pending' => 'Vehicle Transfer Request Successfully',
                default => 'Vehicle Released Successfully',
            };

            return response()->json(['message' => $message, 'status' => true], 200);

        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getDetailsByFacility(Request $request)
    {
        try {

            $facility_code = LeasingLoanCode::where('facility_code', $request->facility_code)->first();
            if ($facility_code) {
                //need to check facility areas details
                $vehicle_details = LeasingVehicleDetail::where('facility_code_id', $facility_code->id)->first();
                if ($vehicle_details) {
                    return response()->json([
                        'customer' => $facility_code->customer->name_with_initial ?? '',
                        'customer_code' => $facility_code->customer->code ?? '',
                        'customer_nic' => $facility_code->customer->nic ?? '',
                        'vehicle_registered_no' => $vehicle_details->registered_no ?? '',
                        'vehicle_chassis_no' => $vehicle_details->chassis_no ?? '',
                    ], 200);
                } else {
                    return response()->json(['message' => 'Can\'t find related vehicle details for this facility.'], 500);
                }
            } else {
                return response()->json(['message' => 'Invalid facility code'], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 404);
        }
    }

    public function getDetails(Request $request)
    {
        try {

            $yard_facility = LeasingYardHasFacility::findOrFail($request->id);
            if ($yard_facility) {
                $loan_code = LeasingFacilityDetail::with('vehicle_detail')->where('id', $yard_facility->facility_id)->first();
                $data['yard_facility'] = $yard_facility;
                $data['facility_code'] = $loan_code->facility_code;
                $data['customer_code'] = $loan_code->customer->code;
                $data['customer_nic'] = $loan_code->customer->nic;
                $data['customer'] = $loan_code->customer->name_with_initial;
                $vehicle_details = LeasingVehicleDetail::where('facility_code_id', $loan_code->id)->first();
                $data['vehicle_registered_no'] = $loan_code->vehicle_detail->registered_no;
                $data['vehicle_chassis_no'] = $loan_code->vehicle_detail->chassis_no;
                //need to check facility areas details
                $checklist = LeasingYardCheckList::findOrFail($request->checklist_id);
                if ($checklist) {

                    $data['checklist'] = $checklist;

                    $lights_check_list = LeasingYardLightsCheckList::findOrFail($checklist->yard_lights_check_list_id);
                    $data['lights_checklist'] = $lights_check_list;


                    $device_checklist = LeasingYardDevicesCheckList::findOrFail($checklist->yard_devices_check_list_id);
                    $data['device_checklist'] = $device_checklist;

                    $wheel_check_list = LeasingYardWheelsCheckList::findOrFail($checklist->yard_wheels_check_list_id);
                    $data['wheel_checklist'] = $wheel_check_list;

                    $tool_checklist = LeasingYardToolsCheckList::findOrFail($checklist->yard_tools_check_list_id);
                    $data['tool_checklist'] = $tool_checklist;

                    $fitting_checklist = LeasingYardFittingsCheckList::findOrFail($checklist->yard_fittings_check_list_id);
                    $data['fitting_checklist'] = $fitting_checklist;

                    $tractor_detail_checklist = LeasingYardTractorDetailsCheckList::findOrFail($checklist->yard_tractor_check_list_id);
                    $data['tractor_detail_checklist'] = $tractor_detail_checklist;


                    return response()->json([
                        'data' => $data
                    ], 200);
                } else {
                    return response()->json(['message' => 'Failed to find checklist'], 500);
                }
            } else {
                return response()->json(['message' => 'Failed to find details'], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 404);
        }
    }

    public function getAuctionCompanies(Request $request)
    {
        try {

            $auctionCompanies = AuctionCompany::all();
            return $auctionCompanies;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 404);
        }
    }

    public function getAuctionCompanyDetail(Request $request)
    {
        try {

            $auctionCompany = AuctionCompany::find($request->id);

            return \response()->json(['mobile' => $auctionCompany->mobile_no ?? '']);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 404);
        }
    }

    public function generateChecklist(Request $request)
    {
        try {
            $checklist = LeasingYardCheckList::with('yard_lights_check_list', 'yard_devices_check_list', 'yard_wheels_check_list', 'yard_tools_check_list', 'yard_fittings_check_list', 'yard_tractor_check_list')->where('id', $request->checklist_id)->first();
            $yard_facility = LeasingYardHasFacility::with('facility_detail')->where('id', $request->yard_facility_id)->first();

            if (!$yard_facility || !$checklist) {
                return response()->json(['message' => 'Checklist not found'], 500);
            }

            $data = [
                'date' => Carbon::now()->format('d F Y'),
                'checklist' => $checklist,
                'yard_facility' => $yard_facility,
            ];

            // dd($data['checklist']);

            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $dompdf = new Dompdf($options);

            $html = view('leasings::YardProcess.templates.checklist', $data)->render();
            $dompdf->loadHtml($html);

            $dompdf->setPaper('A4', 'portrait');

            $dompdf->render();

            $folderPath = 'checklists';
            if (!Storage::disk('public')->exists($folderPath)) {
                Storage::disk('public')->makeDirectory($folderPath);
            }
            $fileName = 'checklist_' . time() . '.pdf';
            $filePath = $folderPath . '/' . $fileName;

            // Save the PDF to the storage
            Storage::disk('public')->put($filePath, $dompdf->output());

            $url = asset('storage/' . $filePath);
            return response()->json(['url' => $url, 'message' => 'Checklist Downloaded'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }
}
