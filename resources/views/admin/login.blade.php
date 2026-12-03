<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login · Bloom Studio</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            background: #f5f5f5;
            color: #000;
            display: grid;
            place-items: center;
            min-height: 100vh;
            margin: 0
        }

        .card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 16px;
            padding: 32px;
            width: 100%;
            max-width: 360px
        }

        h1 {
            font-size: 20px;
            margin: 0 0 20px
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px
        }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font: inherit;
            margin-bottom: 14px
        }

        button {
            width: 100%;
            padding: 12px;
            background: #000;
            color: #fff;
            border: none;
            border-radius: 10px;
            font: inherit;
            font-weight: 600;
            cursor: pointer
        }

        .error {
            color: #000;
            background: #eee;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 14px
        }
    </style>
</head>

<body>
    <form class="card" method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <h1>Bloom Studio · Admin</h1>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Sign in</button>
    </form>
</body>

</html>