<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f3f4f6;
            font-family: Arial, sans-serif;
            text-align: center;
            color: #333;
        }
        .container {
            margin-top: 10%;
        }
        h1 {
            font-size: 80px;
            font-weight: bold;
            color: #d90429;
            margin-bottom: 10px;
        }
        h2 {
            font-size: 24px;
            margin-bottom: 20px;
        }
        p {
            font-size: 16px;
            margin-bottom: 30px;
        }
        a {
            padding: 12px 25px;
            background: #1d4ed8;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
        }
        a:hover {
            background: #2563eb;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>500</h1>
    <h2>Internal Server Error</h2>
    <p>Something went wrong on our end. Please try again later.</p>
    <a href="{{ url('/') }}">Go Back Home</a>
</div>

</body>
</html>
