<?php

namespace App\Http\Controllers;

use App\Models\LoanComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanCommentController extends Controller
{
    /**
     * Store a newly created comment in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'loan_id' => 'required|exists:customer_loans,id',
            'description' => 'required|string|max:255',
        ]);

        try {
            LoanComment::create([
                'loan_id' => $request->loan_id,
                'description' => $request->description,
                'user_id' => user_data('idUser'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Comment added successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add comment: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get comments for a specific loan.
     */
    public function getComments($loanId)
    {
        try {
            $comments = LoanComment::where('loan_id', $loanId)
                ->orderBy('created_at', 'desc')
                ->get();

            $accountCenterService = app(\App\Services\AccountCenterService::class);
            $allUsers = $accountCenterService->getSystemUsers();
            $userMap = collect($allUsers)->keyBy('idUser');

            $data = $comments->map(function ($comment) use ($userMap) {
                $user = $userMap->get($comment->user_id);
                $userName = $user ? ($user['full_name'] ?? $user['name'] ?? 'User ID: ' . $comment->user_id) : 'User ID: ' . $comment->user_id;

                return [
                    'id'          => $comment->id,
                    'loan_id'     => $comment->loan_id,
                    'description' => $comment->description,
                    'user_id'     => $comment->user_id,
                    'user_name'   => $userName,
                    'created_at'  => $comment->created_at,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch comments: ' . $e->getMessage(),
            ], 500);
        }
    }
}
