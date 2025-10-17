<?php require 'login.func.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix Login</title>
    <style>
        body {
            background-image: url("css/img/backg.jpg");
            background-size: cover; 
            color: white;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background-color: rgba(0, 0, 0, 0.75);
          padding: 20px;
            border-radius: 8px;
            width: 300px;
            height: 350px;
            text-align: center;
            display: flex;
            flex-direction: column;
        }
        .login-container h1 {
            margin-bottom: 20px;
        }
        .login-container input {
          display: flex;
          flex-direction: column;
         width: 267px;
            padding: 15px;
            margin: 10px 0;
            border: none;
            border-radius: 4px;
        }
        .login-container button {
            width: 100%;
            padding: 10px;
            background-color:rgb(210, 29, 38);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease-out;
            margin-bottom: 20px;
        }
        .login-container button:hover {
            background-color:rgb(216, 7, 17);
        }
        .login-container input:focus{
            outline: none
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Sign In</h1>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Sign In</button>
            <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
            Don't have an account? <a href="sign2.php">Sign Up</a>
        </form>
    </div>
</body>
</html>