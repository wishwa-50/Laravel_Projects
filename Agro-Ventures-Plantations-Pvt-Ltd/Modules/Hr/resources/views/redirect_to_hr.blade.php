<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting...</title>
</head>
<body>

    <form id="redirect-form" action="{{ config('services.hr_backend') }}/api/external-auth-login" method="POST">
        <input type="hidden" name="token" value="{{ $hrToken }}">
    </form>

    <script>

        const token = "{{ $hrToken }}";
        const hrFrontendUrl = "{{ config('services.hr_frontend', env('HRFROUNTEND', 'http://localhost:8080/')) }}";

        const params = new URLSearchParams({
            token: token,
        });

        setTimeout(() => {
            window.location.href = `${hrFrontendUrl}?${params.toString()}`;
        }, 1000);
    </script>

</body>
</html>
