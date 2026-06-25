<style>
    .top-image::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('{{ asset('build/images/Logo/top.jpg') }}');
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        /*opacity: 0.5; !* Adjust opacity as needed *!*/
        /*z-index: -1;*/
    }

    .title {
        color: #ffffff;
        /* font-size: xx-large; */
        font-family: inherit;
        text-transform: uppercase;
        margin-top: .4rem;
        font-weight: bold;
        font-size: 10rem !important;
        width:100%;
    }

    .title-inner{
        width:100%;
    }

</style>
<header id="page-topbar">
    <div class="layout-width ">
        <div class="navbar-header " style="background-image:  url('{{ asset('build/images/Logo/venture-navbar-backdrop.jpg') }}') !important;
                    background-size: cover !important;
                    background-repeat: no-repeat;
                    background-position: center;">

            <div class="d-flex">
                <!-- LOGO -->
                <div class="navbar-brand-box horizontal-logo">
                </div>

                <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger"
                    id="topnav-hamburger-icon">
                    <span class="hamburger-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>

                <div class="d-flex justify-content-center align-items-center text-center title">
                    <span class="title-inner fs-4 fs-md-6 fs-lg-6">HJ VENTURE CAPITAL (PVT) LTD</span>
                </div>

            </div>

            <div class="d-flex align-items-center">

                <div class="dropdown d-md-none topbar-head-dropdown header-item">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                        id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false">
                        <i class="bx bx-search fs-22"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                        aria-labelledby="page-header-search-dropdown">
                        <form class="p-3">
                            <div class="form-group m-0">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Search ..."
                                        aria-label="Recipient's username">
                                    <button class="btn btn-primary" type="submit"><i class="mdi mdi-magnify"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="dropdown ms-sm-3 header-item topbar-user">
                    <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                            <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">
                                {{ optional(\Modules\Admin\app\Models\Branch::find(Auth::user()->branch_id))->name ?? 'No Branch Assigned' }}
                            </span>
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="page-header-user-dropdown">
                        <!-- Check if user has branches -->
                        @if (Auth::user()->branches->count())
                            @foreach (Auth::user()->branches as $branch)
                                <form method="POST" action="{{ route('update.auth_branch') }}">
                                    @csrf
                                    <input type="hidden" name="branch_id" value="{{ $branch->id }}">
                                    <button class="dropdown-item" type="submit">
                                        {{ $branch->name }}
                                    </button>
                                </form>
                            @endforeach
                        @else
                            <a class="dropdown-item" href="#">No Branches Available</a>
                        @endif
                    </div>
                </div>
                <div class="dropdown ms-sm-3 header-item topbar-user">
                    <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                            <img class="rounded-circle header-profile-user"
                               src="{{ Auth::user()->avatar && file_exists(public_path('images/' . Auth::user()->avatar))
                                ? asset('images/' . Auth::user()->avatar)
                                : asset('build/images/users/avatar-1.jpg') }}"
                                alt="Header Avatar">
                            <span class="text-start ms-xl-2">
                                <span
                                    class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ Auth::user()->name }}</span>
                                {{-- <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">Founder</span> --}}
                            </span>
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <h6 class="dropdown-header">Welcome {{ Auth::user()->name }}!</h6>
                        <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#passwordModel"
                            data-bs-whatever="@mdo"><i class="mdi mdi-key text-muted fs-16 align-middle me-1"></i> <span
                                class="align-middle">Change Password</span></button>
                        <a class="dropdown-item " href="javascript:void();"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                                class="bx bx-power-off font-size-16 align-middle me-1"></i> <span
                                key="t-logout">@lang('translation.logout')</span></a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- removeNotificationModal -->
<div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    id="NotificationModalbtn-close"></button>
            </div>
            <div class="modal-body">
                <div class="mt-2 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                    <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                        <h4>Are you sure ?</h4>
                        <p class="text-muted mx-4 mb-0">Are you sure you want to remove this Notification ?</p>
                    </div>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn w-sm btn-danger" id="delete-notification">Yes, Delete
                        It!</button>
                </div>
            </div>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="modal fade passwordModel" data-bs-backdrop="static" id="passwordModel" tabindex="-1"
    aria-labelledby="passwordModelLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="passwordModelLabel">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="submitForm2" method="POST" action="{{ route('change_password') }}">
                <div class="modal-body">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 form-group Password">
                            <label for="password" class="form-label">Password <span class="text-danger">
                                    *</span></label>
                            <input type="password" class="form-control" id="password" placeholder="Password"
                                name="password">
                        </div>
                        <div class="col-md-6 form-group Password">
                            <label for="password_confirmation" class="form-label">Confirm Password <span
                                    class="text-danger"> *</span></label>
                            <input type="password" class="form-control" id="password_confirmation"
                                placeholder="Confirm Password" name="password_confirmation">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="submitFormBtn2" class="btn btn-primary">Change</button>
                </div>
            </form>

        </div>
    </div>
</div>
