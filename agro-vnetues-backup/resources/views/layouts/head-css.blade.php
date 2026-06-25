@yield('css')
<!-- Layout config Js -->
<script src="{{ URL::asset('build/js/layout.js') }}"></script>
<!-- Bootstrap Css -->
<link href="{{ URL::asset('build/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Icons Css -->
<link href="{{ URL::asset('build/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
<!-- App Css-->
<link href="{{ URL::asset('build/css/app.min.css') }}" rel="stylesheet" type="text/css" />
<!-- custom Css-->
<link href="{{ URL::asset('build/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
{{-- @yield('css') --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<link href="{{ URL::asset('build/libs/fullcalendar/main.min.css') }}" rel="stylesheet">
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css">
<!--datatable responsive css-->
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet"
    type="text/css">
<link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.3/css/bootstrap-select.css" />

<style>
    fieldset {
        border: 3px solid #ccc;
        margin: 10px 0;
        padding: 15px;
        border-radius: 5px;
    }

    /* Custom CSS for Bootstrap Select Picker button when focused */
    .bootstrap-select .btn:focus {
        border-color: #ced4da !important;
        outline: 0 !important;
    }
    .dropdown-item {
    display: block;
    padding: var(--vz-dropdown-item-padding-y) var(--vz-dropdown-item-padding-x);
    clear: both;
    font-weight: 400;
    color: var(--vz-dropdown-link-color);
    text-align: inherit;
    text-decoration: none;
    white-space: nowrap;
    background-color: transparent;
    border: 0;
}
.req_star{
    color: red;
}

    .btn-add {
        position: relative;
        bottom: 6px;
    }

    fieldset {
        border: 1px solid #ddd;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    /* Style for legend */
    legend {
        font-size: 1.2rem !important;
        font-weight: bold;
        color: #333;
        padding: 0 10px;
        font-family: "Helvetica Neue", Arial, Helvetica, sans-serif;
        /*width: auto;*/
        margin-bottom: 20px;
    }

    .image-zoom-container {
        position: relative;
        width: auto; /* Set the default width */
        height: 100px; /* Set the default height */
        /*overflow: hidden;*/

    }

    .image-zoom {
        z-index: 1;
        width: 300%; /* Ensure the image takes the full width of its container */
        height: auto; /* Maintain aspect ratio */
        transition: transform 0.4s ease;
    }

    .image-zoom-container:hover .image-zoom {
        transform: scale(1.2); /* Adjust the scale factor as needed for the zoom effect */
        /*z-index: 99999999 !important;*/
        position: relative;
    }

    .enlarge-on-hover {
        transition: transform 0.3s ease-in-out; /* Add a smooth transition effect */
    }

    .enlarge-on-hover:hover {
        transform: scale(5); /* Enlarge the image on hover */
        z-index: 99999999 !important;
        position: relative;

    }
    .select2-container--default .select2-dropdown {
        border: 2px solid rgba(255, 255, 255, 0.73); /* Green border */
        border-radius: 4px; /* Optional: Add border radius for rounded corners */
        box-shadow: 0 4px 8px rgba(140, 139, 139, 0.92); /* Box shadow */
    }
    /* Custom CSS for Bootstrap Select Picker button */
    .bootstrap-select .btn {
        color: #333 !important;
        background-color: #fff !important;
        border-color: #ced4da !important;
        border-radius: 4px !important;
        height: calc(2.25rem + 2px) !important;
        padding: .375rem .75rem !important;
        font-size: 0.8rem !important;
        font-weight: 400 !important;
        line-height: 1.5 !important;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out !important;
    }

    .col-md-1.plus-btn-div {
        align-content: center;
        /* padding-top: 10px; */
    }

    .btn-xs {
        --vz-btn-padding-y: .1rem;
        --vz-btn-padding-x: .2rem;
        --vz-btn-font-size: .7rem;
        --vz-btn-border-radius: .3rem;
    }

    .select2-selection__clear {
        right: 5px;
        z-index: 1;
    }

    .text-right {
        text-align: right;
    }

    .grey-row {
        background-color: #c5c5c5;
        font-weight: bold;
    }

    .light-grey-row {
        background-color: #f5f5f5;
        font-weight: bold;
    }

    .modal-xxl {
        max-width: 1400px !important; /* Width of the modal */
    }

</style>
