<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#eff6ff;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .login-box{
            width:400px;
            background:white;
            padding:40px;
            border-radius:15px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        .login-box h1{
            text-align:center;
            margin-bottom:30px;
            color:#1e293b;
        }

        .input-group{
            margin-bottom:20px;
        }

        .input-group label{
            display:block;
            margin-bottom:8px;
            color:#475569;
        }

        .input-group input{
            width:100%;
            padding:12px;
            border:1px solid #cbd5e1;
            border-radius:8px;
        }

        .btn-login{
            width:100%;
            padding:12px;
            border:none;
            background:#2563eb;
            color:white;
            border-radius:8px;
            font-size:16px;
            cursor:pointer;
        }

        .btn-login:hover{
            background:#1d4ed8;
        }

    </style>

</head>
<body>

    <div class="login-box">

        <h1>Login</h1>

        <form action="/dashboard" method="GET">

            <div class="input-group">
                <label>Email</label>
                <input type="email" placeholder="Masukkan email">
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" placeholder="Masukkan password">
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>

        </form>

    </div>

</body>
</html>