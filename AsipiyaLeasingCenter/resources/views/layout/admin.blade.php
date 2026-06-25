<?php
$company = user_data('company') ?? null;
$logo = $company['Logo'] ?? null;

// All branches
$branch = user_data('branches') ?? [];

// Allowed branches 
$allowedBranches = $branch;

// Use company data from session
$companyData = user_data('company') ?? null;
$companyItem = $companyData ? (object) $companyData : null;
//Sms Mask
$companyMask = $companyItem ? $companyItem->SMS_Mask : null;
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="{{ session('theme', 'light') }}" data-layout-mode="{{ session('theme', 'light') }}" data-menu-color="{{ session('theme', 'light') }}" data-topbar-color="{{ session('theme', 'light') }}" data-layout-position="fixed" data-sidenav-size="condensed" class="menuitem-active">

<head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{session('company_name') ?? session('user') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ $logo ?? 'https://accountcenter.asipiya.com/asipiya.svg' }}">

    {{-- jQuery - Loaded synchronously in head to support legacy scripts and inline code --}}
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    {{-- Select2 - Loaded synchronously in head to attach to global jQuery --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <script src="{{ asset('assets/js/config.js') }}"></script>
    <script>
        window.config = {
            baseUrl: "{{ url('/') }}",
            accountCenterUrl: "{{ config('services.account_center.url') }}",
            authToken: "{{ session('auth_token') }}",
            refreshToken: "{{ session('refresh_token') }}"
        };
    </script>

    {{-- Google Fonts: Inter & Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">

    @vite(['resources/css/app.scss', 'resources/js/app.js', 'resources/js/session-handler.js'])

    <style>
        :root {
            --asipiya-bg: #f8fafc;
            --asipiya-primary: #4f46e5;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
            background-color: var(--asipiya-bg) !important;
        }

        .required-asterisk {
            color: #ef4444;
        }

        @media print {
            body {
                font-family: Arial, sans-serif;
                font-size: 11px;
                /* color: #000; */
            }

            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }

            table th,
            table td {
                border: 2px solid #000 !important;
                padding: 6px !important;
                text-align: center;
                vertical-align: middle;
            }

            thead {
                background-color: #f0f0f0 !important;
            }

            tr {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            /* Hide unnecessary UI elements */
            .btn,
            .no-print,
            .dataTables_length,
            .dataTables_filter,
            .dataTables_info,
            .dataTables_paginate,
            .dt-buttons {
                display: none !important;
            }

            .dt-buttons {
                display: none !important;
            }
        }

        /* Select2 Global Fixes - Corner Clear Button */
        .select2-container--default .select2-selection--single,
        .select2-container--bootstrap-5 .select2-selection--single {
            position: relative !important;
            padding-right: 35px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__clear,
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__clear {
            position: absolute !important;
            right: 30px !important;
            /* Far right corner, before arrow */
            top: 50% !important;
            transform: translateY(-50%) !important;
            margin: 0 !important;
            /* color: #dc3545 !important; */
            font-size: 1.2rem !important;
            line-height: 1 !important;
            z-index: 10;
            display: flex !important;
            align-items: center !important;
            padding: 0 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow,
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
            right: 5px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered,
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            padding-right: 45px !important;
        }
    </style>


    @include('component.header.navbarcss')
    @include('layout.partials.sidebar-styles')
    @include('component.header.styles')

    <!-- Global Modern Styles -->
    <link href="{{ asset('css/global-modern.css') }}" rel="stylesheet">

    @yield('head')
</head>


<body>
    @include('layout.sidebar')
    @include('layout.navbar')
    <div class="wrapper glass-bg">

        <div class="content-page">
            <div class="content">
                <div class="container-fluid p-0">
                    @yield('content')
                </div>
            </div>
        </div>


        <!-- Global Camera Modal -->
        <div id="globalCameraModal" class="modal fade" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden bg-black">
                    <!-- Header removed for immersive feel -->

                    <div class="modal-body p-0 position-relative">
                        <!-- Square Video Container -->
                        <div class="ratio ratio-1x1 position-relative overflow-hidden">
                            <video id="globalVideo" autoplay playsinline class="w-100 h-100 object-fit-cover"></video>
                            <canvas id="globalCanvas" style="display:none;"></canvas>

                            <!-- Top Right Close Button -->
                            <button type="button" class="btn btn-dark bg-black bg-opacity-50 text-white rounded-circle position-absolute top-0 end-0 m-3 border-0 shadow-sm" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" onclick="closeGlobalCamera()" data-bs-dismiss="modal">
                                <i class="bi bi-x-lg small"></i>
                            </button>
                        </div>

                        <!-- Controls Overlay (Bottom) -->
                        <div class="position-absolute bottom-0 w-100 p-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, transparent 100%);">

                            <!-- Toggle Camera Icon -->
                            <button id="toggleCameraBtn" class="btn btn-outline-light rounded-circle border-0 bg-white bg-opacity-10 backdrop-blur" style="width: 48px; height: 48px;" onclick="toggleCameraFacing()">
                                <i class="bi bi-arrow-repeat fs-4"></i>
                            </button>

                            <!-- Capture Button (Center) -->
                            <button class="btn btn-light rounded-circle p-1 shadow-lg border-2 border-white d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;" onclick="captureGlobalImage()">
                                <div class="rounded-circle bg-danger w-100 h-100 border border-2 border-white"></div>
                            </button>

                            <!-- Dummy Spacer for Flex Balance -->
                            <div style="width: 48px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('component.header.modals.cashier-start')
        @include('component.header.modals.day-end')

        {{-- Stack for dynamic modals/drawers to ensure root-level rendering --}}
        @stack('modals')

    </div>


    @include('component.header.scripts')

    <!-- FORCE NATIVE SCROLLING (User Request) -->
    <script>
        (function() {
            function killSmoothScroll() {
                // 1. Force CSS on HTML/Body
                document.documentElement.style.scrollBehavior = 'auto';
                document.body.style.scrollBehavior = 'auto';

                // 2. Kill SimpleBar by removing attributes and resetting overflow
                const simpleBars = document.querySelectorAll('[data-simplebar]');
                simpleBars.forEach(el => {
                    // Try to destroy instance if compatible
                    if (el.SimpleBar) {
                        el.SimpleBar.unMount();
                    }
                    el.removeAttribute('data-simplebar');
                    el.style.overflow = 'auto';
                });

                // 3. Kill smooth scroll on all elements just in case
                const allElements = document.querySelectorAll('*');
                allElements.forEach(el => {
                    const style = window.getComputedStyle(el);
                    if (style.scrollBehavior === 'smooth') {
                        el.style.setProperty('scroll-behavior', 'auto', 'important');
                    }
                });
            }

            // Run immediately
            killSmoothScroll();

            // Run on DOMContentLoaded
            document.addEventListener('DOMContentLoaded', killSmoothScroll);

            // Run on Load (for late scripts)
            window.addEventListener('load', killSmoothScroll);

            // Run periodically for a few seconds to catch async inits
            setInterval(killSmoothScroll, 500);
        })();
    </script>
    @yield('script')
    @stack('scripts')

    <div id="custom-backdrop" class="offcanvas-backdrop fade transition-all" style="display:none;"></div>
</body>
@include('layout.footer')

</html>