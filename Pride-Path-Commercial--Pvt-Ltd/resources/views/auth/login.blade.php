@extends('layouts.master-without-nav')
<!-- Include custom styles -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

    .form-control {
        font-family: 'Poppins', sans-serif;
        border: 1px solid rgba(8, 48, 33, 0.92);
        /* Transparent pink border */
        transition: border-color 0.3s ease-in-out;
    }

    .form-control:focus {
        border-color: rgba(250, 242, 246, 0.89) !important;
        /* Less transparent pink border on focus */
        box-shadow: none !important;
        /* Remove default focus shadow */
    }

    .form-control {
        border-color: rgba(4, 20, 17, 0.99) !important;
        /* Less transparent pink border on focus */
        box-shadow: 1px 1px rgba(17, 121, 107, 0.7) !important;
        /* Remove default focus shadow */
    }

    .btn-danger {
        width: 10px !important;
        background-color: rgb(18, 124, 12) !important;
        border-radius: 4px !important;
        padding: 20px;
        position: relative !important;
        z-index: 1 !important;
        overflow: hidden;
        box-shadow: 4px 3px rgba(38, 133, 0, 0.308) !important;
        font-family: 'Poppins', sans-serif;
    }

    /* Apply Poppins Font to Labels */
    .form-label {
        font-family: 'Poppins', sans-serif;
        font-size: 1rem;
    }

    .login-image::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('{{ asset('build/images/Logo/login.png') }}');
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        opacity: 0.5;
        /* Adjust opacity as needed */
        /*z-index: -1;*/
    }

    .auth-bg-cover::before {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('{{ asset('build/images/Logo/background.jpg') }}') !important;
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        opacity: 0.5;
        /* Adjust opacity as needed */
        z-index: -1;
    }

    .bg-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        /* Adjust the color and opacity as needed */
        z-index: 0;
    }

    .auth-bg-cover {
        background-image: url('{{ asset('build/images/Logo/background.jpg') }}') !important;
        background-size: cover !important;
        background-repeat: no-repeat;
        background-position: center;
    }

    .auth-page-wrapper {
        position: relative;
        z-index: 1;
    }

    .card {
        border-radius: 25px !important;
        padding: 10px;
        position: relative !important;
        z-index: 1 !important;
        background-color: rgba(255, 255, 255, 0.9) !important;
        /* Semi-transparent background */
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        /* Optional: Add a subtle shadow for better appearance */
        overflow: hidden;
        /* Ensure the content respects the border radius */
    }

    /* Scale down the page to 65% */
    .scale-65 {
        transform: scale(0.65);
        transform-origin: top center;
    }
    .footer {
    position: relative;
    backdrop-filter: blur(10px); /* blur effect */
    background: rgba(255, 255, 255, 0.6); /* semi-transparent background */
    border-top: 1px solid rgba(255, 255, 255, 0.3);
    padding: 15px 0;
    }
</style>
@section('title')
    @lang('translation.signin')
@endsection

@section('content')
    <div class="auth-page-wrapper auth-bg-cover py-5 d-flex justify-content-flex-start align-items-center min-vh-100">
        <div class="container py-5">
            <div class="row">
                <div class="col-12 col-sm-10 col-md-10 col-lg-6 col-xl-5">
                    <div class="card shadow rounded-4 border-0">
                        <div class="card-body p-3">
                            <div class="text-center mb-4">
                                <img src="{{ asset('build/images/Logo/logo.png') }}" alt="Logo" class="img-fluid"
                                    style="max-width: 150px;">
                            </div>
                            <form action="{{ route('login') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control @error('email') is-invalid @enderror"
                                        name="email" id="username" placeholder="Enter username">
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password-input" class="form-label">Password</label>
                                    <div class="position-relative">
                                        <input type="password"
                                            class="form-control pe-5 @error('password') is-invalid @enderror"
                                            name="password" id="password-input" placeholder="Enter password">
                                        <button type="button"
                                            class="btn btn-sm btn-link position-absolute end-0 top-0 mt-2 me-2 text-muted"
                                            id="toggle-password">
                                            <!-- <i class="ri-eye-fill"></i> -->
                                        </button>
                                    </div>
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4">
                                    <button class="btn btn-danger w-100" type="submit">LOGIN</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer -->
        <footer class="footer mt-4">
            <div class="text-center">
                <p class="mb-0 small">
                    &copy;
                    <script>
                        document.write(new Date().getFullYear())
                    </script>
                    Design & Develop by
                    <a href="https://vitalone.lk/" style="color:#000000">
                        <img src="https://vitalone.lk/images/resources/logo-dark.png" alt="VitalOne"
                            style="position: relative; bottom: 3px; left: 4px;" width="80">
                    </a>
                </p>
            </div>
        </footer>
    </div>
@endsection

@section('script')
    <script src="{{ URL::asset('build/libs/particles.js/particles.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/particles.app.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/password-addon.init.js') }}"></script>
@endsection
