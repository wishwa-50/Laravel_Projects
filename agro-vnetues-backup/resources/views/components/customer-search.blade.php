
<div class="position-relative">
    <label for="" class="form-label">Customer <span class="text-danger">*</span></label>
    <input type="text" id="customer_search" class="form-control" placeholder="Search customer...(NIC or Name)" autocomplete="off" value="">
    <div id="dropdown_results"></div>
    <input type="hidden" id="customer_id" name="customer_id" value="">
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    let typingTimer;
    const debounceDelay = 200;

    $(document).ready(function() {
        let selectedCustomerId = $('#customer_id').val();
        let selectedCustomerName = $('#customer_search').val();

        if (selectedCustomerId && selectedCustomerName) {
            $('#customer_id').trigger('change'); // Auto-trigger event when editing
        }
    });

    // Fetch customers dynamically on input
    $(document).on('keyup', '#customer_search', function() {
        clearTimeout(typingTimer);
        const searchTerm = $(this).val().trim();
        if (searchTerm.length > 0) {
            typingTimer = setTimeout(() => {
                fetchCustomers(searchTerm);
            }, debounceDelay);
        } else {
            $('#dropdown_results').hide();
        }
    });

    // Fetch customers via AJAX
    function fetchCustomers(searchTerm) {
        $.ajax({
            url: '/group_loan/saving_product/getCustomers'
            , method: 'GET'
            , dataType: 'json'
            , data: {
                q: searchTerm
            }
            , success: function(response) {
                if (response.length > 0) {
                    populateDropdown(response);
                } else {
                    $('#dropdown_results').html('<div class="dropdown-item">No results found</div>').show();
                }
            }
            , error: function(xhr, status, error) {
                console.error('Failed to fetch customers:', error);
            }
        });
    }

    // Populate dropdown with results
    function populateDropdown(customers) {
        let dropdownHtml = '';
        customers.forEach(customer => {
            dropdownHtml += `<div class="dropdown-item" data-id="${customer.id}" data-name="${customer.name_with_initial}">
                ${customer.name_with_initial} (${customer.nic})
            </div>`;
        });
        $('#dropdown_results').html(dropdownHtml).show();
    }

    // Select customer from dropdown
    $(document).on('click', '#dropdown_results .dropdown-item', function() {
        const customerId = $(this).data('id');
        const customerName = $(this).data('name');
        $('#customer_search').val(customerName);
        $('#customer_id').val(customerId).trigger('change'); // Ensure event is triggered
        $('#dropdown_results').hide();
    });

    $(document).ready(function() {
        $(document).on('click', '.btnEdit', function() {
            let selectedCustomerId = $('#customer_id').val();
            if (selectedCustomerId) {
                fetchCustomerDetails(selectedCustomerId);
            }
        });

        $(document).on('click', '.btnView', function() {
            let selectedCustomerId = $('#customer_id').val();
            if (selectedCustomerId) {
                fetchCustomerDetails(selectedCustomerId);
            }
        });

        function fetchCustomerDetails(customerId) {
            return new Promise((resolve, reject) => {
                $.ajax({
                    url: '/group_loan/saving_product/getCustomerById/' + customerId, // Adjust the route
                    method: 'GET'
                    , dataType: 'json'
                    , success: function(response) {
                        if (response) {
                            $('#customer_search').val(response.name_with_initial); // Set name
                            $('#customer_id').val(response.id); // Set hidden ID
                        }
                    }
                    , error: function(xhr, status, error) {
                        console.error('Failed to fetch customer details:', error);
                    }
                });
            });
        }
    });

    // Function to update customer ID dynamically
    function setCustomerId(customerId) {
        $('#customer_id').val(customerId);
        fetchCustomerDetails(customerId);
    }

</script>

<style>
    #dropdown_results {
        position: absolute;
        width: 100%;
        background: #fff;
        border: 1px solid #ccc;
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
    }

    #dropdown_results .dropdown-item {
        padding: 8px;
        cursor: pointer;
    }

    #dropdown_results .dropdown-item:hover {
        background-color: #f1f1f1;
    }

    .invalid-feedback {
        display: block !important;
    }

</style>
