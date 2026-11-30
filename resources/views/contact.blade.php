<!DOCTYPE html>
<html>

<head>
    <title>Contact Form Submission</title>
</head>
<link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

<body>
    <p>Name: {{ $details['name'] }}</p>
    <p>Email: {{ $details['email'] }}</p>
    <p>Message: {{ $details['message'] }}</p>
</body>

</html>
