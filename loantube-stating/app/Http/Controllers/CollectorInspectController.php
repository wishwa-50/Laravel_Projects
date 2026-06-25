<?php

namespace App\Http\Controllers;

use App\Models\OdometerRecord;
use App\Models\User;
use App\Models\UserLocation;
use Illuminate\Http\Request;

class CollectorInspectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(OdometerRecord $collectorInspect)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OdometerRecord $collectorInspect)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OdometerRecord $collectorInspect)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OdometerRecord $collectorInspect)
    {
        //
    }


    /**
     * Remove the specified resource from storage.
     */
    public function odometerRecordsPage(OdometerRecord $collectorInspect)

    {
        $users = User::all();
        return view('pages.collectorInspect.odometerRecords', compact('users'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function odometerRecordsData(Request $request)
    {
        $query = OdometerRecord::with('verifiedUser')->orderByDesc('created_at');

        if ($request->filled('user_id') && $request->user_id !== 'all') {
            $query->where('collector_id', $request->user_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        $odometerRecords = $query->get();

        return \Yajra\DataTables\Facades\DataTables::of($odometerRecords)
            ->addColumn('action', function ($row) {
                $verifyButton = '<button type="button" class="btn btn-sm btn-success rounded-circle" data-bs-toggle="tooltip" title="Verify" onclick="verifyLeadRecord(' . $row->id . ')" ' . ($row->verified_status == 1 ? 'disabled' : '') . '><i class="bi bi-check-circle"></i></button>';
                return '<div class="d-flex gap-2">
                    ' . $verifyButton . '
                    <button type="button" class="btn btn-sm btn-warning rounded-circle text-white" data-bs-toggle="tooltip" title="Add Comment" onclick="loadComments(' . $row->id . ')"><i class="bi bi-chat-left-text"></i></button>
                    <button type="button" class="btn btn-md btn-info rounded-circle text-white" data-bs-toggle="tooltip" title="View Location" onclick="loadLeadVerification(' . $row->id . ')"><i class="bi bi-geo-alt"></i></button>
                </div>';
            })
            ->editColumn('verified_user_id', function ($row) {
                return $row->verifiedUser ? $row->verifiedUser->Full_Name : '-';
            })
            // ->editColumn('created_at', function ($row) {
            //     return $row->created_at_lead ? \Carbon\Carbon::parse($row->created_at_lead)->format('Y-m-d H:i') : '-';
            // })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function verifyLead($id)
    {
        try {
            $record = OdometerRecord::findOrFail($id);

            if ($record->verified_status == 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'This record is already verified.'
                ]);
            }

            $record->update([
                'verified_status' => 1,
                'verified_user_id' => auth()->id() ?? null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Lead verified successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify lead: ' . $e->getMessage()
            ], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function userTrackingPage(OdometerRecord $collectorInspect)
    {
        return view('pages.leads.verified_list');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function storeComment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string|max:255',
        ]);

        try {
            $record = OdometerRecord::findOrFail($id);

            $record->comments()->create([
                'user_id' => auth()->id() ?? 1, // Fallback to 1 if not authenticated for testing
                'comment' => $request->comment,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Comment added successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add comment: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getComments($id)
    {
        $record = OdometerRecord::with('comments.user')->findOrFail($id);

        $html = '';
        if ($record->comments->count() > 0) {
            foreach ($record->comments as $comment) {
                $user = 'Unknown User';
                if ($comment->user) {
                    $user = $comment->user->Full_Name;
                    if ($comment->user->Designation) {
                        $user .= ' (' . $comment->user->Designation . ')';
                    }
                }

                $date = $comment->created_at->format('Y-m-d H:i');
                $html .= '<div class="border-bottom pb-2 mb-2">
                            <div class="d-flex justify-content-between">
                                <strong class="text-primary">' . e($user) . '</strong>
                                <small class="text-muted">' . $date . '</small>
                            </div>
                            <p class="mb-0 text-dark">' . e($comment->comment) . '</p>
                          </div>';
            }
        } else {
            $html = '<p class="text-center text-muted">No comments yet.</p>';
        }

        return response()->json([
            'success' => true,
            'html' => $html
        ]);
    }

    public function getUserLocations($id)
    {
        try {
            $record = OdometerRecord::findOrFail($id);

            $locations = UserLocation::where('user_id', $record->collector_id)
                ->whereDate('captured_at', $record->date)
                ->orderBy('captured_at')
                ->get();

            return response()->json([
                'success' => true,
                'locations' => $locations
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch locations: ' . $e->getMessage()
            ], 500);
        }
    }
}
