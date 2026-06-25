@if(count($pendingApprovals) > 0)
@foreach($pendingApprovals as $approval)
<tr>
    <td>{{ $approval['idapproval_request'] }}</td>
    <td>
        <span class="badge bg-info">{{ $approval['approval_name'] }}</span>
    </td>
    <td>
        @if(isset($approval['data']['description']))
        {{ $approval['data']['description'] }}
        @elseif(isset($approval['data']['Full_Name']))
        {{ $approval['data']['Full_Name'] }} (User)
        @elseif(isset($approval['data']['customer_data']['First_Name']))
        {{ $approval['data']['customer_data']['First_Name'] }} (Customer)
        @else
        N/A
        @endif
    </td>
    <td>{{ $approval['user_name'] ?? 'N/A' }}</td>
    <td>{{ $approval['branch_name'] ?? 'N/A' }}</td>
    <td>{{ \Carbon\Carbon::parse($approval['created_at'])->format('Y-m-d H:i') }}</td>
    <td>
        <span class="badge bg-warning">Pending</span>
    </td>
    <td>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-success" onclick="approveRequest({{ $approval['id'] }})">
                <i class="ri-check-line"></i> Approve
            </button>
            <button class="btn btn-sm btn-danger" onclick="rejectRequest({{ $approval['id'] }})">
                <i class="ri-close-line"></i> Reject
            </button>
            <button class="btn btn-sm btn-primary" onclick="viewDetails({{ $approval['id'] }})">
                <i class="ri-eye-line"></i> View
            </button>
        </div>
    </td>
</tr>
@endforeach
@else
<tr>
    <td colspan="8" class="text-center">No pending approvals found.</td>
</tr>
@endif