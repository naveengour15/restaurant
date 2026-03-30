<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Error</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ff6a00, #ff3c00);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-card {
            background: #fff;
            padding: 40px 25px;
            border-radius: 20px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            animation: fadeIn 0.5s ease-in-out;
        }

        .icon {
            font-size: 60px;
            margin-bottom: 15px;
        }

        h2 {
            margin: 10px 0;
            color: #333;
            font-weight: 600;
        }

        p {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            background: #ff3c00;
            color: #fff;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #e63300;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="error-card">
        <div class="icon">📱❌</div>

        <h2>{{ $message ?? 'Invalid QR Code' }}</h2>

        <p>
            The QR code you scanned is not valid or does not have a table assigned.
            Please try scanning a correct QR code.
        </p>

        <!-- Optional Button -->
        <a href="#" class="btn">Go Back</a>
    </div>

</body>
</html>