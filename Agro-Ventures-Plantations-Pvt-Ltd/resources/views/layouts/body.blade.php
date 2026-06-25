<style>
    .body-image::before {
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
        opacity: 1.5; /* Adjust opacity as needed */
        z-index: -1;
    }
</style>
{{-- <body class="body-image"> --}}
    <body>

<!-- <body data-layout="horizontal"> -->
