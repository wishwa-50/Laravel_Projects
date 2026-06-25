@extends('layouts.master-without-nav')

@section('title')
    Session Time Out
@endsection

@section('body')
    <body>
    @endsection
    @section('content')

        <!-- auth-page wrapper -->
        <div class="auth-page-wrapper py-5 d-flex justify-content-center align-items-center min-vh-100">

            <!-- auth-page content -->
            <div class="auth-page-content overflow-hidden p-0">
                <div class="container-fluid">
                    <div class="row justify-content-center">
                        <div class="col-xl-4 text-center">
                            <div class="error-500 position-relative">
{{--                                <img src="{{ URL::asset('build/images/error403.png') }}" alt="" class="img-fluid error-500-img error-img" />--}}
                                <h1 class="title text-muted">403</h1>
                            </div>
                            <div>
                                <h4>Session Time Out</h4>
                                <p class="text-muted w-75 mx-auto">Sorry! Your Session Time Out</p>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success">LogIn</button>
                                </form>
                            </div>
                        </div><!-- end col-->
                    </div>
                    <!-- end row -->
                </div>
                <!-- end container -->
            </div>
            <!-- end auth-page content -->
            <!-- footer -->
            <footer class="footer">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="text-center">
                                <script>document.write(new Date().getFullYear())</script> © Designed & Developed by <a href="https://vitalone.lk/" style="color:#000000"><img src="https://vitalone.lk/images/resources/logo-dark.png" alt="VitalOne" style="position: relative; bottom: 3px; left: 4px;" width="80px"></a>.
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- end Footer -->
        </div>
        <!-- end auth-page-wrapper -->
@endsection
