<!DOCTYPE html>
<html>
<head>
    <title>{{$mailData['title']}}</title>
</head>
<body>
    <h1>Hello, {{ $mailData['name'] }}</h1>
    <p>Thank you for registering on our site.</p>
    <p><a href="{{ $mailData['url']}}">Click here to visit your dashboard</a></p>
    <p>Regards,<br>{{ config('app.name') }}</p>
</body>
</html>
