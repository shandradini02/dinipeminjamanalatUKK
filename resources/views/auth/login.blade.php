<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>

    <style>
        body{
            font-family: Arial;
            background: #dfe6ee;
        }

        .login-box{
            width: 350px;
            background: white;
            padding: 30px;
            margin: 80px auto;
            border-radius: 10px;
        }

        h2{
            text-align: center;
        }

        input{
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        button{
            width: 100%;
            padding: 10px;
            background: royalblue;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .error{
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-box">

    <h2>Login</h2>

    @if(session('error'))
        <p class="error">
            {{ session('error') }}
        </p>
    @endif

    <form method="POST" action="/login">
        @csrf

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">
            Login
        </button>
    </form>

</div>

</body>
</html>