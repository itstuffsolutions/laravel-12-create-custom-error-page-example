<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: #f3f4f6;
            color: #333;
            text-align: center;
        }
        .container {
            margin-top: 10%;
        }
        h1 {
            font-size: 80px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #e63946;
        }
        h2 {
            font-size: 24px;
            margin-bottom: 20px;
        }
        a {
            display: inline-block;
            padding: 12px 25px;
            background: #1d4ed8;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
        }
        a:hover {
            background: #2563eb;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>404</h1>
    <h2>Oops! The page you're looking for doesn't exist.</h2>
    <a href="{{ url('/') }}">Go Back Home</a>
</div>

</body>
</html>
