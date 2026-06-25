<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-topbar="light" data-sidebar-image="none">

    <head>
    <meta charset="utf-8" />
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Pride-Path-Commercial-Pvt-Ltd" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
        {{-- <link rel="shortcut icon" href="{{asset('build/images/Logo/logo1.png')}}"> --}}
        @include('layouts.head-css')
  </head>

    @yield('body')

    @yield('content')

    @include('layouts.vendor-scripts')
    </body>
</html>
