@extends('layout.admin')

@section('content')
<div class="content-wrapper p-3">
    <div class="row mb-3">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Blacklist Management</h4>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <label class="form-label">Customer</label>
            <select class="form-control select2" id="customer_select">
                <option value="">Select Customer</option>
                @foreach($customers as $customer)
                <option value="{{ $customer->id }}" data-nic="{{ $customer->new_nic }}">{{ $customer->customer_code }} - {{ $customer->first_name }} {{ $customer->last_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Select Loan</label>
            <select class="form-control select2" id="loan_select" disabled>
                <option value="">Select Loan</option>
            </select>
        </div>
    </div>

    <div class="row mb-4" id="details_row" style="display: none;">
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar-md bg-soft-primary text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background-color: rgba(52, 131, 255, 0.1);">
                            <i class="bi bi-person fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-1" id="cust_name">---</h5>
                            <p class="text-muted mb-0 small" id="cust_phone">---</p>
                        </div>
                        <div class="ms-auto">
                            <span class="badge bg-soft-info text-info rounded-pill px-3" id="cust_type">Individual</span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <label class="text-muted small d-block">NIC / Passport</label>
                            <span class="fw-medium" id="cust_nic">---</span>
                        </div>
                        <div class="col-6">
                            <label class="text-muted small d-block">Registration Date</label>
                            <span class="fw-medium" id="cust_reg_date">---</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar-md bg-soft-success text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background-color: rgba(0, 194, 146, 0.1);">
                            <i class="bi bi-file-earmark-text fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-1">Loan Details</h5>
                            <p class="text-muted mb-0 small" id="loan_no_text">---</p>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-4">
                            <label class="text-muted small d-block">Arrears Amount</label>
                            <span class="fw-bold text-danger" id="loan_arrears_amount">LKR 0.00</span>
                        </div>
                        <div class="col-4">
                            <label class="text-muted small d-block">Arrears Days</label>
                            <span class="fw-bold text-warning" id="loan_arrears_days">0 Days</span>
                        </div>
                        <div class="col-4 d-flex align-items-end">
                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3 w-100">View Loan Details</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-medium">Reason for Blacklist</label>
                        <textarea class="form-control border-0 bg-light rounded-3" rows="5" id="blacklist_reason" placeholder="Enter Detailed Reason ..."></textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="text-muted small d-block">User</label>
                            <span class="fw-medium">{{ user_data('full_name') }}</span>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small d-block">Date</label>
                            <span class="fw-medium">{{ date('d M Y') }}</span>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small d-block">Time</label>
                            <span class="fw-medium">{{ date('h:i A') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row pb-4">
        <div class="col-12 text-end">
            <button class="btn btn-primary btn-lg rounded-pill px-5 shadow" id="submit_blacklist">
                Submit Blacklist for Approval
            </button>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('#customer_select').select2();
        $('#loan_select').select2();

        $('#customer_select').on('change', function() {
            const customerId = $(this).val();
            if (!customerId) {
                $('#details_row').hide();
                $('#loan_select').val('').trigger('change').prop('disabled', true);
                return;
            }

            // Fetch Customer Data
            $.ajax({
                url: `/get-customer-data-by-customer-id/${customerId}`,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        const cust = response.customer;
                        $('#cust_name').text(`${cust.first_name} ${cust.last_name}`);
                        $('#cust_phone').text(cust.contact_no || 'N/A');
                        $('#cust_nic').text(cust.new_nic || 'N/A');
                        $('#cust_reg_date').text(cust.created_at ? new Date(cust.created_at).toLocaleDateString() : 'N/A');
                        $('#details_row').show();
                    } else {
                        Swal.fire('Error', response.message || 'Failed to load customer data.', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'An error occurred while fetching customer details.', 'error');
                }
            });

            // Fetch Loans
            $.ajax({
                url: `/get-customer-loans/${customerId}`,
                type: 'GET',
                success: function(loans) {
                    $('#loan_select').empty().append('<option value="">Select Loan</option>');
                    if (loans && loans.length > 0) {
                        loans.forEach(loan => {
                            $('#loan_select').append(`<option value="${loan.id}" data-arrears="${loan.total_loan_balance}" data-days="0">${loan.loan_no}</option>`);
                        });
                        $('#loan_select').prop('disabled', false).trigger('change');
                    } else {
                        $('#loan_select').prop('disabled', true).trigger('change');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'An error occurred while fetching customer loans.', 'error');
                }
            });
        });

        $('#loan_select').on('change', function() {
            const loanId = $(this).val();
            if (!loanId) {
                $('#loan_no_text').text('---');
                $('#loan_arrears_amount').text('LKR 0.00');
                $('#loan_arrears_days').text('0 Days');
                return;
            }

            const option = $(this).find('option:selected');
            $('#loan_no_text').text(option.text());
            $('#loan_arrears_amount').text(`LKR ${parseFloat(option.data('arrears')).toLocaleString(undefined, {minimumFractionDigits: 2})}`);
            $('#loan_arrears_days').text(`${option.data('days')} Days`);
        });

        $('#submit_blacklist').on('click', function() {
            const customerId = $('#customer_select').val();
            const loanId = $('#loan_select').val();
            const reason = $('#blacklist_reason').val();

            if (!customerId || !reason) {
                Swal.fire('Warning', 'Please select a customer and provide a reason.', 'warning');
                return;
            }

            Swal.fire({
                title: 'Are you sure?',
                text: "Submit this customer for blacklisting approval?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Submit',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Placeholder for submission logic
                    Swal.fire('Success', 'Blacklist request submitted successfully.', 'success');
                }
            });
        });
    });
</script>
@endsection