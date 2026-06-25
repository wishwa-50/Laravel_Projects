@extends('layout.admin')

@section('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    #locationMap {
        height: 300px;
        width: 100%;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        margin-bottom: 20px;
        z-index: 1;
    }
    .leaflet-container {
        font-family: 'Inter', sans-serif;
    }
</style>
@endsection

@section('head')
<!-- DataTables & Plugins -->
<link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">

<!-- Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<!-- Reuse Customer CSS for consistent styling -->
<link href="/css/pages/customer.css" rel="stylesheet" />
<link href="/css/pages/customer-loan-create.css" rel="stylesheet" />

<style>
    /* Specific overrides for this page if needed, otherwise rely on external CSS */
    .table-modern thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #e9ecef;
    }
</style>
@endsection

@section('content')
<div class="px-2 px-md-4 pb-5 pt-1 mt-1">
    <div class="row g-4">
        <div class="col-12">
            <!-- Sticky Action Bar / Header -->
            <div id="sticky-action" class="sticky-action mb-3">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-3">
                        <div class="row align-items-center">
                            <div class="col-sm-6">
                                <h4 class="mb-0 fw-bold">Customer List</h4>
                                <small class="text-muted">Manage your customers and their details</small>
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <a href="{{ route('customers.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                                    <i class="bi bi-plus-lg me-2"></i> Create Customer
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <!-- Filter Section: Matching requested image style -->
            <div class="card card-modern border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- System Context / Quick Search -->
                        <div class="col-lg-4 border-end">
                            <div class="text-uppercase fw-bold text-secondary mb-3 d-flex align-items-center" style="font-size: 0.8rem;">
                                <i class="bi bi-cpu-fill me-2 text-primary"></i> System Context
                            </div>

                            <div class="mb-4 p-3 bg-light rounded-4 border border-light shadow-sm">
                                <label for="filter-code" class="form-label-modern text-primary small">Customer Code</label>
                                <input type="text" id="filter-code" class="form-control border-0 bg-transparent fw-bold fs-5 p-0" placeholder="Enter Number">
                            </div>

                            @if($isHeadOffice)
                            <div class="mb-3">
                                <label for="filter-branch" class="form-label-modern text-primary">Branch <span class="text-danger">*</span></label>
                                <select id="filter-branch" class="form-select border-0 shadow-sm bg-white rounded-3 select2">
                                    <option value="{{ session('branch_id') }}">Current Branch ({{ session('branch_name') }})</option>
                                    @foreach($branches as $branch)
                                        @if($branch['idBranch'] != session('branch_id'))
                                        <option value="{{ $branch['idBranch'] }}">{{ $branch['Name'] }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <div class="mb-0">
                                <label for="filter-route" class="form-label-modern">{{ $routeLabel }} <span class="text-danger">*</span></label>
                                <select id="filter-route" class="form-select border-0 shadow-sm bg-white rounded-3">
                                    <option value="">All {{ $routeLabel }}s</option>
                                    @foreach(App\Models\Route::where('branch_id', session('branch_id'))->get() as $route)
                                    <option value="{{ $route->id }}">{{ $route->route_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Search Filters -->
                        <div class="col-lg-8">
                            <div class="text-uppercase fw-bold text-secondary mb-3 d-flex align-items-center" style="font-size: 0.8rem;">
                                <i class="bi bi-funnel-fill me-2 text-primary"></i> Search Criteria
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="filter-nic" class="form-label-modern">NIC / Identity Number</label>
                                    <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                        <span class="input-group-text border-0 bg-white text-muted"><i class="bi bi-person-badge"></i></span>
                                        <input type="text" id="filter-nic" class="form-control border-0" placeholder="Search by NIC">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="filter-status" class="form-label-modern">Registration Status</label>
                                    <select id="filter-status" class="form-select border-0 shadow-sm bg-white rounded-3">
                                        <option value="">Any Status</option>
                                        <option value="Active">Active Records</option>
                                        <option value="Inactive">Deleted / Inactive</option>
                                    </select>
                                </div>
                                <div class="col-12 text-end mt-4">
                                    <button class="btn btn-light rounded-pill px-4 fw-bold me-2 border" id="btn-reset">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i> Clear Filters
                                    </button>
                                    <button class="btn btn-primary-common rounded-pill px-4 fw-bold shadow-sm" id="btn-filter">
                                        <i class="bi bi-search me-1"></i> Search Records
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="customer-table" class="table table-hover table-modern-premium align-middle w-100">
                            <thead>
                                <tr>
                                    <th class="ps-3">#</th>
                                    <th>Customer Identity</th>
                                    <th>Status Details</th>
                                    <th>Contact Points</th>
                                    <th>Location Context</th>
                                    <th class="text-end pe-3">Record Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Customer Details Modal -->
<div class="modal fade mt-4" id="viewCustomerModal" tabindex="-1" aria-labelledby="viewCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen modal-dialog-scrollable modal-modern">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 bg-white pb-3 pt-4 px-4">
                <div class="w-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-shape icon-lg bg-primary-subtle text-primary rounded-4 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-person-lines-fill fs-3"></i>
                            </div>
                            <div>
                                <h4 class="modal-title fw-bold text-dark mb-1" id="viewCustomerModalLabel">Customer Details</h4>
                                <p class="text-muted small mb-0">Full view of customer information</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
            </div>

            <div class="modal-body p-0 bg-light-subtle">
                <div id="customerModalContent" class="p-4">
                    <!-- Content will be loaded via AJAX -->
                    <div class="text-center p-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Loading customer details...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-white pt-3 pb-4 px-4 mb-4">
                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Location Entry Modal -->
<div class="modal fade" id="locationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-0 pt-4 px-4 bg-white">
                <h5 class="fw-bold mb-0 text-dark d-flex align-items-center">
                    <div class="icon-shape icon-sm bg-danger-subtle text-danger rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="bi bi-geo-alt-fill fs-6"></i>
                    </div>
                    Update Location
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <p class="text-muted small mb-4">Set exact GPS coordinates for this customer. You can capture current location or type manually.</p>
                
                <form id="locationForm">
                    <input type="hidden" id="loc-customer-id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-secondary">LATITUDE</label>
                            <div class="input-group shadow-sm rounded-3 overflow-hidden border">
                                <span class="input-group-text border-0 bg-light-subtle text-muted"><i class="bi bi-compass"></i></span>
                                <input type="text" id="loc-latitude" class="form-control border-0 px-3" placeholder="e.g. 6.9271">
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label small fw-bold text-secondary">LONGITUDE</label>
                            <div class="input-group shadow-sm rounded-3 overflow-hidden border">
                                <span class="input-group-text border-0 bg-light-subtle text-muted"><i class="bi bi-compass"></i></span>
                                <input type="text" id="loc-longitude" class="form-control border-0 px-3" placeholder="e.g. 79.8612">
                            </div>
                        </div>
                    </div>

                    <!-- Map Container -->
                    <div id="locationMap"></div>

                    <div class="d-grid gap-3">
                        <button type="button" id="btn-capture-modal" class="btn btn-light-primary rounded-pill fw-bold py-2 border-primary border-opacity-25 shadow-sm">
                            <i class="bi bi-geo-fill me-2"></i>Use My Current Location
                        </button>
                        <button type="submit" id="btn-save-location" class="btn btn-primary rounded-pill fw-bold py-2 shadow-md">
                            <i class="bi bi-check-circle me-2"></i>Save Coordinates
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>

<script>
    var customerIndexRoute = "{{ route('customers.index') }}";
    var customerStatusUpdateRoute = "{{ route('customers.change_status') }}";
    var getRoutesByBranchRoute = "{{ route('customers.get_routes_by_branch') }}";
    var isHeadOffice = {{ $isHeadOffice ? 'true' : 'false' }};
</script>
@vite(['resources/js/customer-list.js'])
@endsection