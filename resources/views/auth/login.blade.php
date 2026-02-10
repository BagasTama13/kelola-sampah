<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Kelola Limbah</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(to right, #06b6d4, #0ea5e9);
        }

        .container {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 15px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .logo {
            width: 200px; /* diperbesar 2x */
            margin: 0 auto 20px auto;
        }

        h2 {
            margin-bottom: 30px;
            color: #0e7490;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
            transition: all 0.3s;
            font-size: 16px;
        }

        input:focus {
            border-color: #06b6d4;
            outline: none;
            box-shadow: 0 0 5px rgba(6,182,212,0.5);
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #06b6d4;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }

        button:hover {
            background-color: #0ea5e9;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }

        @media (max-width: 480px) {
            .container { padding: 30px 20px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Logo -->
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">

        <h2>Login Kelola Limbah</h2>

        @if($errors->any())
            <p class="error">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="/login">
            @csrf
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
