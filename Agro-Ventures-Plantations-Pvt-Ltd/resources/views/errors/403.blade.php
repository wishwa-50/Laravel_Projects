@extends('layouts.master-without-nav')

@section('title')
    Permission Denied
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
                            <div class="" style="width: 70%">
                               <img src="{{ URL::asset('build/images/403.svg') }}" alt="" class="img-fluid error-500-img "  />
                            </div>
                            <div class="error-500 position-relative">
{{--                                <h6 class="title text-muted">403</h6>--}}
                            </div>
                            <div class="mt-3">
                                <h3>Permission Denied!</h3>
                                <p class="text-muted w-75 mx-auto">Sorry! You haven't right permission to access this area...</p>
                                <a href="{{route('root')}}" class="btn btn-success"><i class="mdi mdi-home me-1"></i>Back to home</a>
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
