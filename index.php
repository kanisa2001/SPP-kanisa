<?php
require('./controller/login.php')
?>

<!DOCTYPE html>
<html lang="en">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login SPP</title>

<link rel="stylesheet" href="../css/all.min.css" />
<link rel="stylesheet" href="./dashboard.php" />

<head>
    <style>
    body {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        background-image: url(image/bg-login.jpeg);
        background-size: cover;
    }

    .card-login {
        background-color: white;
        z-index: 2;
        width: 360px;
        padding: 34px;
        border-radius: 18px;
        box-shadow: 0 4px 8px rgb(238, 236, 236);
        animation: fadeIn 0.08s ease;
        color: #333;
    }

    .header-card {
        margin: 50px;
        font-size: 50px;
        text-align: center;
    }

    .input-login {
        margin-bottom: 17px;
        position: relative;
    }

    .input-login input {
        width: 100%;
        border-radius: 25px;
        padding: 12px 20px;
        outline: none;
        font-size: 15px;
        background:
            #ffff;
        color: #333;
        box-sizing: border-box;
        transition: 0.25s;
    }

    button {
        width: 100%;
        margin-top: 5px;
        padding: 12px;
        border: none;
        border-radius: 25px;
        background-color: #99BC85;
    }
    </style>
</head>

<body>
    <div class="card-login">
        <div class="header-card">
            <b>USER LOGIN</b>
        </div>

        <form method="POST" action="">
            <div class="input-login">
                <input type="text" name="username" placeholder="Masukan username/NIS anda..." required>
            </div>

            <div class="input-login">
                <input type="password" name="password" placeholder="Masukan password anda..." required>
            </div>

            <button type="submit" name="login" style="cursor: pointer;">LOGIN</button>
        </form>

</body>

</html>