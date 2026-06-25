<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print CR Book</title>
</head>
<body>
    @if(in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']))
        <img src="{{ asset('storage/' . $filePath) }}" alt="Original CR" style="width: 100%;">
    @elseif(strtolower($fileExtension) == 'pdf')
        <iframe src="{{ asset('storage/' . $filePath) }}" width="100%" height="600px"></iframe>
    @else
        <p>Unable to display the file.</p>
    @endif
</body>
</html>
