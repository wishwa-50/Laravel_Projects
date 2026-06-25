@if(count($history) > 0)
@foreach($history as $item)
<tr>
    <td>{{ $item['id'] }}</td>
    <td>
        <span class="badge bg-secondary">{{ $item['approval_name'] }}</span>
    </td>
    <td>
        @if(isset($item['data']['description']))
        {{ $item['data']['description'] }}
        @elseif(isset($item['data']['Full_Name']))
        {{ $item['data']['Full_Name'] }} (User)
        @elseif(isset($item['data']['customer_data']['First_Name']))
        {{ $item['data']['customer_data']['First_Name'] }} (Customer)
        @else
        N/A
        @endif
    </td>
    <td>{{ $item['user_name'] ?? 'N/A' }}</td>
    <td>{{ $item['branch_name'] ?? 'N/A' }}</td>
    <td>{{ \Carbon\Carbon::parse($item['created_at'])->format('Y-m-d H:i') }}</td>
    <td>{{ isset($item['updated_at']) ? \Carbon\Carbon::parse($item['updated_at'])->format('Y-m-d H:i') : '-' }}</td>
    <td>
        @if($item['status'] == 'approved')
        <span class="badge bg-success">Approved</span>
        @elseif($item['status'] == 'rejected')
        <span class="badge bg-danger">Rejected</span>
        @else
        <span class="badge bg-secondary">{{ ucfirst($item['status']) }}</span>
        @endif
    </td>
    <td>{{ $item['approver_name'] ?? '-' }}</td>
    <td>
        <button class="btn btn-sm btn-primary" onclick="viewDetails({{ $item['id'] }})">
            <i class="ri-eye-line"></i> View
        </button>
    </td>
</tr>
@endforeach
@else
<tr>
    <td colspan="10" class="text-center">No history records found.</td>
</tr>
@endif