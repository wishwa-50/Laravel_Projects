@extends('layout.admin')

@section('head')
<link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<style>
    /* Modern Switch */
    .form-switch .form-check-input {
        width: 2.2em;
        height: 1.1em;
        cursor: pointer;
    }

    .form-switch .form-check-input:checked {
        background-color: #764ba2;
        border-color: #764ba2;
    }

    /* Table Header Style from Product.blade.php */
    .bg-purple th {
        color: #e1e1e1 !important;
    }

    .bg-purple {
        background-color: #1A2942 !important;
        color: white !important;
    }

    /* Chevron Flow Breadcrumb Styles */
    .flow-chevron-container {
        display: flex;
        align-items: center;
        width: 100%;
        margin-bottom: 2rem;
        filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
        padding: 0.5rem; /* Space for shadow */
    }

    .chevron-step {
        position: relative;
        height: 60px; /* Fixed height for consistency */
        display: flex;
        align-items: center;
        padding-left: 3rem; /* Space for the arrow tail */
        padding-right: 1.5rem;
        color: white;
        background: #7767EF; /* Fallback */
        clip-path: polygon(0% 0%, 95% 0%, 100% 50%, 95% 100%, 0% 100%, 5% 50%);
        margin-left: -1.5rem; /* Overlap quantity */
        opacity: 0;
        transform: translateX(-30px);
        transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
        pointer-events: none;
        flex: 1;
        min-width: 0;
    }

    /* Gradients for each step */
    .chevron-step.step-1 { 
        background: linear-gradient(135deg, #4A00E0 0%, #6826E7 100%);
        z-index: 4; 
        padding-left: 2rem; /* First item has less padding */
        clip-path: polygon(0% 0%, 95% 0%, 100% 50%, 95% 100%, 0% 100%); /* Flat start */
        margin-left: 0;
        opacity: 1; /* Always visible */
        transform: translateX(0);
        pointer-events: auto;
    }
    .chevron-step.step-2 { 
        background: linear-gradient(135deg, #6a26e7de 0%, #8E2DE2 100%);
        z-index: 3; 
    }
    .chevron-step.step-3 { 
        background: linear-gradient(135deg, #8d2de2d2 0%, #B045E6 100%);
        z-index: 2; 
    }
    .chevron-step.step-4 { 
        background: linear-gradient(135deg, #b045e698 0%, #CF6EEA 100%);
        z-index: 1; 
    }

    /* Active/Visible State */
    .chevron-step.visible {
        opacity: 1;
        transform: translateX(0);
        pointer-events: auto;
    }

    /* Typography */
    .step-label {
        font-weight: 700;
        font-size: 0.95rem;
        margin-right: 0.75rem;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .step-value {
        font-weight: 500;
        font-size: 0.95rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Embed Select */
    .step-select {
        background: transparent;
        border: none;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        outline: none;
        width: 100%;
        appearance: none; /* Remove default arrow */
    }
    
    .step-select option {
        color: #333;
        background: white;
    }

    .step-select:focus {
        background: rgba(255,255,255,0.1);
        border-radius: 4px;
    }

    /* Sticky Header & Glass Effect */
    .sticky-flow-header {
        position: -webkit-sticky;
        position: sticky;
        top: 60px;
        z-index: 1020;
        transition: all 0.3s ease;
        padding-top: 50px;
    }

    .glass-active {
        background: rgba(255, 255, 255, 0.5); /* Semi-transparent white */
        backdrop-filter: blur(16px);       /* Glass blur */
        -webkit-backdrop-filter: blur(16px);
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        margin-left: -12px;
        margin-right: -12px;
        padding-left: 12px;
        padding-right: 12px;
        width: calc(100% + 24px); 
        border-radius: 0 0 20px 20px;
    }

    /* Enhanced Dropdown Width */
    .route-dropdown-menu {
        min-width: 300px;
    }
    
    .route-dropdown-btn {
        min-width: 250px;
        text-align: left;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
</style>
@endsection




@section('content')


<div id="sticky-flow-header" class="container-fluid mb-2 pb-1 sticky-flow-header">

    {{-- 🟢 TOP FLOW NAVIGATION (CHEVRON STYLE) --}}
    <div class="flow-chevron-container">
        
        {{-- Step 1: Route (Always Visible) --}}
        <div class="chevron-step step-1 visible" id="step-route">
            <span class="step-label">Route name :</span>
            <select class="step-select" id="select-route">
                <option value="" disabled>Select Route</option>
                @foreach($routes as $route)
                    <option value="{{ $route->id_route }}" {{ $loop->first ? 'selected' : '' }}>{{ $route->route_name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Step 2: Center (Visible after Route selection triggers logic) --}}
        <div class="chevron-step step-2" id="step-center">
            <span class="step-label">Center name :</span>
            <select class="step-select" id="select-center">
                <option value="" selected disabled>Select Center</option>
                <option value="Agulpotha">Agulpotha</option>
                <option value="Other">Other Center</option>
            </select>
        </div>

        {{-- Step 3: Group (Visible after Center selection) --}}
        <div class="chevron-step step-3" id="step-group">
            <span class="step-label">Group code :</span>
            <select class="step-select" id="select-group">
                <option value="" selected disabled>Select Group</option>
                <option value="Kelaniya">Kelaniya</option>
                <option value="Other">Other Group</option>
            </select>
        </div>

        {{-- Step 4: Member (Visible after Group selection) --}}
        <div class="chevron-step step-4" id="step-member">
            <span class="step-label">Member name :</span>
             <select class="step-select" id="select-member">
                <option value="" selected disabled>Select Member</option>
                <option value="Kelaniya">Kelaniya</option>
                <option value="Other">Other Member</option>
            </select>
        </div>

    </div>
</div>

<div class="container-fluid">
    <div>

    {{-- 🟢 ROUTE DETAILS HEADER SECTION --}}
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h4 class="mb-1 fw-bold text-dark">View route details</h4>
            <p class="text-muted mb-0 small">Define path and details for routes</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0 d-flex justify-content-md-end gap-2">
            
            {{-- Dropdown Placeholder --}}
            <div class="dropdown">
                <button class="btn btn-primary rounded-pill shadow-sm fw-bold dropdown-toggle px-4 route-dropdown-btn" type="button" id="routeDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                    {{ $routes->first()->route_name ?? 'Select Route' }}
                </button>
                <ul class="dropdown-menu shadow border-0 rounded-3 route-dropdown-menu" aria-labelledby="routeDropdownBtn">
                    @forelse($routes as $route)
                        <li><a class="dropdown-item route-select-item" href="#" data-route-id="{{ $route->id_route }}" data-route-name="{{ $route->route_name }}">{{ $route->route_name }}</a></li>
                    @empty
                        <li><a class="dropdown-item disabled" href="#">No routes found</a></li>
                    @endforelse
                </ul>
            </div>

            {{-- Add Route Button --}}
            <button class="btn btn-primary-common rounded-pill shadow-sm fw-bold px-4">
                <i class="bi bi-plus-lg me-1"></i> add new route
            </button>
        </div>
    </div>

    {{-- 🟢 ROUTE DETAILS MIDDLE GRID SECTION --}}
    <div class="row mb-5">
        
        {{-- Unified Route & Officers Card --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0 p-lg-4">
                    <div class="row g-0">
                        
                        {{-- 👈 LEFT SECTION: Route Details --}}
                        <div class="col-lg-8 border-end pe-lg-4" style="flex: 0 0 65%; max-width: 65%;"> {{-- Reduced internal padding --}}
                            <h5 class="fw-bold text-dark mb-4">Route details</h5>
                            {{-- Bottom Floating Action Button --}}
                            

                            <div class="row g-1">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark">Route name</div>
                                        <div class="col-5 text-dark " id="route-name-val">-</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Route Code</div>
                                        <div class="col-5 text-dark " id="route-code-val">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Collection Type</div>
                                        <div class="col-5 text-dark " id="route-collection-type-val">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Collection Date</div>
                                        <div class="col-5 text-dark " id="route-collection-date-val">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Created At</div>
                                        <div class="col-5 text-dark " id="route-created-at-val">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Updated At</div>
                                        <div class="col-5 text-dark " id="route-updated-at-val">-</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-1 pl-4 mt-4">
                                <button class="btn btn-primary-common rounded-3 px-3 py-2 fw-bold mr-5">
                                    <span>Edit</span> <i class="bi bi-pencil-square ms-2"></i>
                                </button>
                            </div>
                            
                        </div>

                        {{-- 👉 RIGHT SECTION: Credit Officers --}}
                        <div class="col-lg-4 ps-lg-4 pt-4 pt-lg-0 d-flex flex-column" style="flex: 0 0 35%; max-width: 35%;">
                            <h5 class="fw-bold text-dark mb-4">Credit officers for the route</h5>

                            {{-- Add Officer Input Group (Styled to match sketch) --}}
                            <div class="d-flex gap-3 mb-2">
                                <div class="col-md-8">
                                <!-- <label class="form-label">Collection Period Type</label> -->
                                    <select name="officer_id" id="officer-dropdown" class="form-select select2">
                                        <option value="" disabled selected>Select Officer</option>
                                    </select>
                                </div>
                                <button class="btn btn-primary-common rounded-3 px-4 fw-bold" id="add-officer-btn">
                                        <i class="bi bi-plus-lg me-1 pr-4"></i> add
                                    </button>
                            </div>

                            <div class="d-flex flex-column gap-3 mb-2 p-3 ps-0" id="route-officers-list">
                                <span class="text-muted small">Select a route to view officers</span>
                            </div>

                           
                        </div>

                         

                    </div>
                    
                </div>
            </div>
        </div>

    </div>

    {{-- 🟢 CENTERS SECTION --}}
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h4 class="mb-1 fw-bold text-dark">View centers details of the selected route</h5>
            <p class="text-muted mb-0 small">Define options and details for centers</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <button class="btn btn-primary-common rounded-pill shadow-sm fw-bold px-4">
                <i class="bi bi-plus-lg me-1"></i> add new center
            </button>
        </div>
    </div>

    {{-- Centers Table Card --}}
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover table-modern align-middle w-100 table-borderless text-nowrap">
                    <thead class="bg-purple">
                        <tr class="text-uppercase fw-bold">
                            <th class="py-3 ps-4">Name</th>
                            <th class="py-3">Code</th>
                            <th class="py-3">Created At</th>
                            <th class="py-3">Groups</th>
                            <th class="py-3">Members</th>
                            <th class="py-3">Active Loans</th>
                            <th class="py-3">Credit Officer</th>
                            <th class="py-3 pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0" id="centers-table-body">
                        {{-- Empty rows to mimic design lines --}}
                        @for ($i = 0; $i < 8; $i++)
                        <tr class="border-bottom">
                            <td class="py-4 ps-4">&nbsp;</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="pe-4"></td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 🟢 ROUTE DETAILS MIDDLE GRID SECTION --}}
    <div class="row mb-5">
        
        {{-- Unified Route & Officers Card --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0 p-lg-4"> {{-- Reduced consistent padding --}}
                    <div class="row g-0">
                        
                        {{-- 👈 LEFT SECTION: Center Details --}}
                        <div class="col-lg-8 border-end pe-lg-4" style="flex: 0 0 65%; max-width: 65%;"> {{-- Reduced internal padding --}}
                            <h5 class="fw-bold text-dark mb-4">Center details</h5>
                            {{-- Bottom Floating Action Button --}}
                            

                            <div class="row g-1">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark">Center name</div>
                                        <div class="col-5 text-dark ">Kelaniya</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark">Status</div>
                                        <div class="col-5 text-dark ">Kelaniya</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Center Code</div>
                                        <div class="col-5 text-dark ">K-C Center</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Contact No</div>
                                        <div class="col-5 text-dark ">074345875</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Address</div>
                                        <div class="col-5 text-dark ">No 20 , kelaniya	</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Longitude</div>
                                        <div class="col-5 text-dark ">21.22	</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Latitude</div>
                                        <div class="col-5 text-dark ">12.23	</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Center In Charge</div>
                                        <div class="col-5 text-dark ">JAYAKODI	</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Created At</div>
                                        <div class="col-5 text-dark ">01 January 2015</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Updated At</div>
                                        <div class="col-5 text-dark ">04 February 2018</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-1 pl-4 mt-4">
                                <button class="btn btn-primary-common rounded-3 px-3 py-2 fw-bold mr-5">
                                    <span>Edit</span> <i class="bi bi-pencil-square ms-2"></i>
                                </button>
                            </div>
                            
                        </div>

                        {{-- 👉 RIGHT SECTION: Credit Officers --}}
                        <div class="col-lg-4 ps-lg-4 pt-4 pt-lg-0 d-flex flex-column" style="flex: 0 0 35%; max-width: 35%;">
                            <h5 class="fw-bold text-dark mb-4">Credit officers for the center</h5>

                            {{-- Add Officer Input Group (Styled to match sketch) --}}
                            <div class="d-flex gap-3 mb-2">
                                <div class="col-md-8">
                                <!-- <label class="form-label">Collection Period Type</label> -->
                                    <select name="collection_period_type" class="form-select select2">
                                        <option value="Months">Months</option>
                                        <option value="Weeks">Weeks</option>
                                        <option value="Days">Days</option>
                                    </select>
                                </div>
                                <button class="btn btn-primary-common rounded-3 px-4 fw-bold">
                                        <i class="bi bi-plus-lg me-1 pr-4"></i> add
                                    </button>
                            </div>

                            <div class="d-flex flex-column gap-3 mb-2 p-3 ps-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-dark ">Nipun Pavithra</span>
                                    <a href="#" class="text-decoration-none text-muted">Edit</a>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-dark ">Shehan dananjana</span>
                                    <a href="#" class="text-decoration-none text-muted">Edit</a>
                                </div>
                            </div>

                           
                        </div>

                         

                    </div>
                    
                </div>
            </div>
        </div>

    </div>

       {{-- 🟢 CENTERS SECTION --}}
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h4 class="mb-1 fw-bold text-dark">View group details of the selected center</h5>
            <p class="text-muted mb-0 small">Define options and details for centers</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <button class="btn btn-primary-common rounded-pill shadow-sm fw-bold px-4">
                <i class="bi bi-plus-lg me-1"></i> add new group
            </button>
        </div>
    </div>

    {{-- Group Table Card --}}
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover table-modern align-middle w-100 table-borderless text-nowrap">
                    <thead class="bg-purple">
                        <tr class="text-uppercase fw-bold">
                            <th class="py-3 ps-4">Group code</th>
                            <th class="py-3">Contact no</th>
                            <th class="py-3">Leader</th>
                            <th class="py-3">Groups</th>
                            <th class="py-3 pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        {{-- Empty rows to mimic design lines --}}
                        @for ($i = 0; $i < 8; $i++)
                        <tr class="border-bottom">
                            <td class="py-4 ps-4">&nbsp;</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="pe-4"></td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 🟢 Group DETAILS MIDDLE GRID SECTION --}}
    <div class="row mb-5">
        
        {{-- Unified Group & Officers Card --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0 p-lg-4"> {{-- Reduced consistent padding --}}
                    <div class="row g-0">
                        
                        {{-- 👈 LEFT SECTION: Group Details --}}
                        <div class="col-lg-8 border-end pe-lg-4" style="flex: 0 0 65%; max-width: 65%;"> {{-- Reduced internal padding --}}
                            <h5 class="fw-bold text-dark mb-4">Group details</h5>
                            {{-- Bottom Floating Action Button --}}
                            

                            <div class="row g-1">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark">Group name</div>
                                        <div class="col-5 text-dark ">Kelaniya</div>
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Contact No</div>
                                        <div class="col-5 text-dark ">074345875</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Leader</div>
                                        <div class="col-5 text-dark ">No 20 , kelaniya	</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Created At</div>
                                        <div class="col-5 text-dark ">01 January 2015</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-5 fw-bold text-dark ">Updated At</div>
                                        <div class="col-5 text-dark ">04 February 2018</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-1 pl-4 mt-4">
                                <button class="btn btn-primary-common rounded-3 px-3 py-2 fw-bold mr-5">
                                    <span>Edit</span> <i class="bi bi-pencil-square ms-2"></i>
                                </button>
                            </div>
                            
                        </div>

                        {{-- 👉 RIGHT SECTION: Credit Officers --}}
                        <div class="col-lg-4 ps-lg-4 pt-4 pt-lg-0 d-flex flex-column" style="flex: 0 0 35%; max-width: 35%;">
                            <h5 class="fw-bold text-dark mb-4">Group Financial Overview</h5>

                            <div class="card border-0 bg-light rounded-4 mb-3">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Financial Goodness</h6>
                                            <span class="text-muted small">Repayment Efficiency Score</span>
                                        </div>
                                        <div style="width: 80px; height: 80px;"> {{-- Fixed container for chart --}}
                                            <div id="groupHealthChart"></div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <span class="h4 fw-bold text-success mb-0">85%</span>
                                        </div>
                                        <div>
                                            <span class="badge bg-success-subtle text-success border border-success px-2 py-1 rounded-pill">
                                                <i class="bi bi-graph-up-arrow me-1"></i> Excellent
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="p-3 rounded-4 bg-white border shadow-sm h-100">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="icon-shape icon-sm bg-primary-subtle text-primary rounded-circle me-2">
                                                <i class="bi bi-people-fill"></i>
                                            </div>
                                            <span class="text-muted small fw-bold">Active Loans</span>
                                        </div>
                                        <h5 class="fw-bold text-dark mb-0">12</h5>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 rounded-4 bg-white border shadow-sm h-100">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="icon-shape icon-sm bg-warning-subtle text-warning rounded-circle me-2">
                                                <i class="bi bi-currency-dollar"></i>
                                            </div>
                                            <span class="text-muted small fw-bold">Portfolio</span>
                                        </div>
                                        <h5 class="fw-bold text-dark mb-0">1.2M</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                         

                    </div>
                    
                </div>
            </div>
        </div>

    </div>

        {{-- 🟢 Members SECTION --}}
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h4 class="mb-1 fw-bold text-dark">View members of the selected group</h5>
            <p class="text-muted mb-0 small">Define options and details for members</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <button class="btn btn-primary-common rounded-pill shadow-sm fw-bold px-4">
                <i class="bi bi-plus-lg me-1"></i> add new member
            </button>
        </div>
    </div>

        {{-- Members Table Card --}}
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover table-modern align-middle w-100 table-borderless text-nowrap">
                    <thead class="bg-purple">
                        <tr class="text-uppercase fw-bold">
                            <th class="py-3 ps-4">Title</th>
                            <th class="py-3">Code</th>
                            <th class="py-3">Created At</th>
                            <th class="py-3">Groups</th>
                            <th class="py-3">Members</th>
                            <th class="py-3">Active Loans</th>
                            <th class="py-3">Credit Officer</th>
                            <th class="py-3 pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        {{-- Empty rows to mimic design lines --}}
                        @for ($i = 0; $i < 8; $i++)
                        <tr class="border-bottom">
                            <td class="py-4 ps-4">&nbsp;</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="pe-4"></td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script src="{{ asset('JS/common.js') }}"></script>
<script>
    $(document).ready(function() {
        
        // --- 🟢 FLOW ANIMATION LOGIC ---

        // Helper to show/hide steps
        function showStep(stepId) {
            $(stepId).addClass('visible');
        }
        function hideStep(stepId) {
            $(stepId).removeClass('visible');
            // Reset selection inside if needed
            $(stepId + ' select').val('');
        }

        // 1. Initial State: Check if Route is loaded (it usually is)
        // If route text exists (not "Select Route"), show center step prompt
        const currentRouteText = $('#breadcrumb-route-name').text().trim();
        if(currentRouteText && currentRouteText !== 'Select Route') {
             // Delay slightly for nice effect on load
             setTimeout(() => showStep('#step-center'), 300);
        }

        // 2. Center Selection Change
        $('#select-center').on('change', function() {
            if($(this).val()) {
                showStep('#step-group');
            } else {
                hideStep('#step-group');
                hideStep('#step-member');
            }
        });

        // 3. Group Selection Change
        $('#select-group').on('change', function() {
            if($(this).val()) {
                showStep('#step-member');
            } else {
                hideStep('#step-member');
            }
        });

        // --- END FLOW ANIMATION LOGIC ---


        // 1. Top Chevron Dropdown Change
        $('#select-route').on('change', function() {
            const routeId = $(this).val();
            const routeName = $(this).find('option:selected').text();
            loadRouteDetails(routeId, routeName);
        });

        // 2. Page Body Dropdown Click (Restored)
        $('.route-select-item').on('click', function(e) {
            e.preventDefault();
            const routeId = $(this).data('route-id');
            // Sync the top dropdown
            $('#select-route').val(routeId).trigger('change');
        });

        // Shared Logic Function
        function loadRouteDetails(routeId, routeName) {
            // Update Body Button Text
            $('#routeDropdownBtn').text(routeName);

            // Reset downstream flow
            hideStep('#step-group');
            hideStep('#step-member');
            $('#select-center').val(''); 
            showStep('#step-center');

            // Fetch Route Details via AJAX
            $.ajax({
                url: `/field-structure/route-details/${routeId}`,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const route = response.route;
                        // Update Details
                        $('#route-name-val').text(route.route_name);
                        $('#route-code-val').text(route.root_code);
                        $('#route-collection-type-val').text(route.collection_type);
                        $('#route-collection-date-val').text(route.collection_date);
                        
                        const createdAt = route.created_at ? new Date(route.created_at).toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' }) : '-';
                        const updatedAt = route.updated_at ? new Date(route.updated_at).toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' }) : '-';
                        
                        $('#route-created-at-val').text(createdAt);
                        $('#route-updated-at-val').text(updatedAt);

                        const officersList = $('#route-officers-list');
                        officersList.empty();
                        // Check if we have users in route.officer.user
                        const users = (route.officer && route.officer.user) ? route.officer.user : [];

                        if (users && users.length > 0) {
                            users.forEach(u => {
                                const officerHtml = `
                                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-dark">${u.full_name}</span>
                                            <small class="text-muted" style="font-size: 0.75rem;">${u.Contact_no || ''}</small>
                                        </div>
                                        <a href="#" class="text-decoration-none text-muted small"><i class="bi bi-pencil-square"></i></a>
                                    </div>
                                `;
                                officersList.append(officerHtml);
                            });
                        } else {
                            officersList.append('<span class="text-muted small">No officers assigned</span>');
                        }

                        // --- Populate Centers Table ---
                        const centersTableBody = $('#centers-table-body');
                        centersTableBody.empty();

                        if (route.centers && route.centers.length > 0) {
                            route.centers.forEach(center => {
                                const centerName = center.center_name || '-';
                                const centerCode = center.center_code || '-';
                                const centerCreatedAt = center.created_at ? new Date(center.created_at).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : '-';
                                const groupsCount = center.groups_count || 0;
                                const membersCount = '-'; // Placeholder
                                const activeLoans = '-'; // Placeholder
                                const creditOfficer = (center.customer && center.customer.first_name) ? center.customer.first_name + ' ' + (center.customer.last_name || '') : '-';

                                const rowHtml = `
                                    <tr class="border-bottom">
                                        <td class="py-4 ps-4 fw-bold text-dark">${centerName}</td>
                                        <td><span class="badge bg-light text-dark border">${centerCode}</span></td>
                                        <td>${centerCreatedAt}</td>
                                        <td><span class="fw-bold">${groupsCount}</span></td>
                                        <td>${membersCount}</td>
                                        <td>${activeLoans}</td>
                                        <td>${creditOfficer}</td>
                                        <td class="pe-4">
                                            <button class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                `;
                                centersTableBody.append(rowHtml);
                            });
                        } else {
                            centersTableBody.append('<tr><td colspan="8" class="text-center py-5 text-muted">No centers found for this route.</td></tr>');
                        }


                        // Load Dummy Users into Dropdown (if empty)
                        const dropdown = $('#officer-dropdown');
                        if (dropdown.children('option').length <= 1) { // Only default option exists
                            const dummyOfficers = [
                                { id: 101, name: 'Saman Kumara' },
                                { id: 102, name: 'Nimal Perera' },
                                { id: 103, name: 'Kamal Gunarathne' },
                                { id: 104, name: 'Sunil Shantha' }
                            ];
                            
                            dummyOfficers.forEach(officer => {
                                const newOption = new Option(officer.name, officer.id, false, false);
                                dropdown.append(newOption);
                            });
                            dropdown.trigger('change');
                        }
                    }
                },
                error: function(err) {
                    console.error('Error fetching route details:', err);
                }
            });
        }

        // Add Officer Button Click
        $('#add-officer-btn').on('click', function(e) {
            e.preventDefault();
            
            const routeId = $('#select-route').val();
            const officerId = $('#officer-dropdown').val();

            if (!routeId) {
                Swal.fire('Warning', 'Please select a route first.', 'warning');
                return;
            }

            if (!officerId) {
                Swal.fire('Warning', 'Please select an officer first.', 'warning');
                return;
            }

            // Show loading state
            const btn = $(this);
            const originalHtml = btn.html();
            btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...').prop('disabled', true);

            $.ajax({
                url: "{{ route('field-structure.update-officer') }}", // Use route helper
                method: 'POST',
                data: {
                    route_id: routeId,
                    officer_id: officerId
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 3000
                        });
                        // Refresh Data
                        const routeName = $('#select-route find:selected').text();
                         loadRouteDetails(routeId, routeName);
                         //Clear dropdown
                         $('#officer-dropdown').val('').trigger('change');
                    }
                },
                error: function(xhr) {
                    let msg = 'Failed to assign officer.';
                    if(xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire('Error', msg, 'error');
                },
                complete: function() {
                    btn.html(originalHtml).prop('disabled', false);
                }
            });
        });

        // Trigger initial route load manually if needed, or rely on existing state
        // $('#select-route').trigger('change');

        // Sticky Glass Header Effect
        const header = document.querySelector('.sticky-flow-header');
        if (header) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 10) {
                    header.classList.add('glass-active');
                } else {
                    header.classList.remove('glass-active');
                }
            });
        }

        // Initialize Select2
        $('.select2').select2({
            width: '100%'
        });

        // Trigger first route selection on page load
        $('.route-select-item').first().trigger('click');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var table = $('#product-table').DataTable({
            processing: true,
            serverSide: true,
            scrollX: false,
            ajax: "{{ route('product.index') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'product_name',
                    name: 'product_name'
                },
                {
                    data: 'product_code',
                    name: 'product_code'
                },
                {
                    data: 'interest_method',
                    name: 'interest_method'
                },
                {
                    data: 'loan_period_type',
                    name: 'loan_period_type'
                },
                {
                    data: 'items_list',
                    name: 'items_list',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'charges_list',
                    name: 'charges_list',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'status',
                    name: 'status',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-end'
                },
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search products..."
            },
            dom: '<"d-flex justify-content-between align-items-center mb-3"Bf><"table-responsive"t><"d-flex justify-content-between align-items-center mt-3"ip>',
            buttons: []
        });

        // Status Toggle
        $(document).on('change', '.status-toggle', function() {
            var status = $(this).prop('checked') ? 'active' : 'inactive';
            var id = $(this).data('id');

            $.ajax({
                type: "POST",
                dataType: "json",
                url: "{{ route('product.status_update') }}",
                data: {
                    'status': status,
                    'id': id
                },
                success: function(data) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: data.success,
                        showConfirmButton: false,
                        timer: 3000
                    });
                },
                error: function(data) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong!'
                    });
                    $(this).prop('checked', !$(this).prop('checked'));
                }
            });
        });

        // View Product
        $(document).on('click', '.js-view-product', function() {
            let id = $(this).data('id');
            // Use Bootstrap 5 Vanilla JS to avoid jQuery conflict
            let modalElement = document.getElementById('viewProductModal');
            let modalInstance = bootstrap.Modal.getInstance(modalElement);
            if (!modalInstance) {
                modalInstance = new bootstrap.Modal(modalElement);
            }
            modalInstance.show();

            // Reset fields
            $('#view-product-name').text('Loading...');

            $.ajax({
                url: '/product/get-details/' + id,
                type: 'GET',
                success: function(res) {
                    let p = res.product;
                    console.log(p);

                    // General
                    $('#view-product-name').text(p.product_name);
                    $('#view-product-code').text(p.product_code);
                    $('#view-status').html(p.status === 'active' ?
                        '<span class="badge bg-success">Active</span>' :
                        '<span class="badge bg-danger">Inactive</span>');

                    $('#view-interest-method').text(formatText(p.interest_method));
                    $('#view-min-loan').text(parseFloat(p.minimum_loan_amount).toLocaleString('en-US', {
                        minimumFractionDigits: 2
                    }));
                    $('#view-max-loan').text(parseFloat(p.maximum_loan_amount).toLocaleString('en-US', {
                        minimumFractionDigits: 2
                    }));

                    // Items
                    let itemsHtml = '';
                    if (p.product_has_items && p.product_has_items.length > 0) {
                        // Create table header first
                        $('#view-items-table thead').html(`
                            <tr class="text-secondary text-uppercase small fw-bolder" style="font-size: 0.75rem; letter-spacing: 0.05em; background-color: #f8f9fa;">
                                <th class="py-3 ps-4">Label</th>
                                <th class="py-3">Loan Amount</th>
                                <th class="py-3">Period</th>
                                <th class="py-3">Interest</th>
                                <th class="py-3">Penalty</th>
                                <th class="py-3 pe-4">Savings</th>
                            </tr>
                        `);

                        p.product_has_items.forEach(item => {
                            // Formatting values
                            let minLoan = parseFloat(item.minimum_loan_amount || 0).toLocaleString('en-US', {
                                minimumFractionDigits: 2
                            });
                            let maxLoan = parseFloat(item.maximum_loan_amount || 0).toLocaleString('en-US', {
                                minimumFractionDigits: 2
                            });
                            let minInt = parseFloat(item.minimum_interest || 0);
                            let maxInt = parseFloat(item.maximum_interest || 0);

                            // Penalty Logic (Simplified for View)
                            let penaltyTxt = '-';
                            if (item.penalty_percentage && item.penalty_percentage > 0) {
                                let methodDesc = item.penalty_method === 'every_installment' ? 'APPLY PENALTY FOR EVERY INSTALLMENT' : 'APPLY PENALTY FOR LOAN AFTER MATURITY';
                                penaltyTxt = `${item.penalty_percentage}% (${methodDesc}) after ${item.penalty_start_after_days} ${item.penalty_apply_type}`;
                            }

                            // Savings Logic
                            let savingTxt = '-';
                            if (item.saving_amount) {
                                let amt = parseFloat(item.saving_amount).toFixed(2);
                                let rate = item.saving_interest_rate ? item.saving_interest_rate + '%' : '-';
                                savingTxt = `<span class="d-block small fw-bold text-dark">${amt}</span>
                                             <small class="text-muted d-block" style="font-size: 0.7rem;">${rate} Int.</small>`;
                            }


                            itemsHtml += `
                                <tr class="border-bottm">
                                    <td class="align-middle ps-4 py-3">
                                        <span class="d-block text-dark fw-bold h6 mb-0 text-uppercase">${item.product_item_name}</span>
                                    </td>
                                    <td class="align-middle py-3">
                                        <span class="text-dark">${minLoan} - ${maxLoan}</span>
                                    </td>
                                    <td class="align-middle py-3">
                                        <div class="d-flex flex-column">
                                            <span>${item.minimum_loan_period} - ${item.maximum_loan_period} ${formatText(p.loan_period_type)}</span>
                                            ${item.minimum_collection_period ? `<small class='text-muted'>Coll: ${item.minimum_collection_period}-${item.maximum_collection_period}</small>` : ''}
                                        </div>
                                    </td>
                                    <td class="align-middle py-3">
                                        <span>${minInt} - ${maxInt}% ${formatText(p.interest_period_type)}</span>
                                    </td>
                                    <td class="align-middle py-3">
                                         <span class="small text-uppercase" style="font-size: 0.75rem;">${penaltyTxt}</span>
                                         <div class="small text-muted mt-1">${item.required_guarantee_count || 0} Guarantors</div>
                                    </td>
                                    <td class="align-middle pe-4 py-3">
                                        ${savingTxt}
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        $('#view-items-table thead').html(''); // Clear header if no items
                        itemsHtml = '<tr><td colspan="6" class="text-center text-muted py-5"><i class="bi bi-box-seam display-6 d-block mb-3 opacity-25"></i>No items configured.</td></tr>';
                    }
                    $('#view-items-body').html(itemsHtml);

                    // Charges
                    let chargesHtml = '';
                    if (p.additional_charges && p.additional_charges.length > 0) {
                        p.additional_charges.forEach(op => {
                            let valueDisplay = parseFloat(op.value).toLocaleString('en-US', {
                                minimumFractionDigits: 2
                            });
                            let typeDisplay = op.value_type === 'percentage' ? 'Percentage (%)' : 'Fixed Amount';
                            let deductionDisplay = formatText(op.deduction_type || '-');
                            if (op.value_type === 'percentage') valueDisplay += '%';

                            chargesHtml += `
                                <tr>
                                    <td class="ps-3 py-3">
                                        <span class="fw-bold text-dark">${op.description}</span>
                                    </td>
                                    <td class="py-3">
                                        <span class="fw-bold text-primary">${valueDisplay}</span>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge bg-light text-dark border">${typeDisplay}</span>
                                    </td>
                                    <td class="pe-3 py-3 text-end">
                                        <span class="text-muted small">${deductionDisplay}</span>
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        chargesHtml = '<tr><td colspan="4" class="text-center text-muted py-3">No charges found.</td></tr>';
                    }
                    $('#view-charges-list').html(chargesHtml);

                    // Docs
                    let docsHtml = '';
                    if (p.required_documents && p.required_documents.length > 0) {
                        p.required_documents.forEach(d => {
                            docsHtml += `
                                <li class="list-group-item px-0">
                                    <i class="bi bi-check2-circle text-success me-2"></i>${d.name}
                                </li>
                            `;
                        });
                    } else {
                        docsHtml = '<li class="list-group-item text-muted text-center">No documents required.</li>';
                    }
                    $('#view-docs-list').html(docsHtml);

                },
                error: function() {
                    Swal.fire('Error', 'Failed to fetch product details.', 'error');
                }
            });
        });

        function formatText(text) {
            if (!text) return '';
            return text.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        }

        // Initialize Group Health Chart
        var options = {
            series: [85],
            chart: {
                height: 120,
                type: 'radialBar',
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
                radialBar: {
                    hollow: {
                        margin: 0,
                        size: '60%',
                    },
                    track: {
                        background: "#e7e7e7",
                        strokeWidth: '100%',
                        margin: 5, // margin is in pixels
                    },
                    dataLabels: {
                        show: false
                    }
                }
            },
            colors: ['#20E647'],
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'dark',
                    type: 'horizontal',
                    shadeIntensity: 0.5,
                    gradientToColors: ['#87D4F9'],
                    inverseColors: true,
                    opacityFrom: 1,
                    opacityTo: 1,
                    stops: [0, 100]
                }
            },
            stroke: {
                lineCap: 'round'
            },
            labels: ['Percent'],
        };

        var chart = new ApexCharts(document.querySelector("#groupHealthChart"), options);
        chart.render();
    });
</script>
@endsection