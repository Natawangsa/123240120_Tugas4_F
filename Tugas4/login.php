<?php
include 'connection.php';

if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bakery Bliss</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h1 {
            text-align: center;
            color: #d4845c;
        }
        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #d4845c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #c87550;
        }
        .link {
            text-align: center;
            margin-top: 15px;
        }
        .link a {
            color: #d4845c;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🍞 Bakery Bliss</h1>
        <h2 style="text-align: center;">Login</h2>
        
        <?php
        if(isset($_GET['success']) && $_GET['success'] == 'register'):
        ?>
            <div class="alert alert-success">
                Registrasi berhasil! Silahkan login.
            </div>
        <?php endif; ?>

        <?php
        if(isset($_GET['error'])):
        ?>
            <div class="alert alert-error">
                <?php 
                if($_GET['error'] == 'user_not_found'){
                    echo "Username tidak ditemukan!";
                } elseif($_GET['error'] == 'wrong_password'){
                    echo "Password salah!";
                } elseif($_GET['error'] == 'empty_fields'){
                    echo "Username dan Password harus diisi!";
                } else {
                    echo "Error: " . htmlspecialchars($_GET['error']);
                }
                ?>
            </div>
        <?php endif; ?>

        <form action="logic/loginLogic.php" method="post">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required>
            
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
            
            <button type="submit">Login</button>
        </form>
        
        <div class="link">
            Belum punya akun? <a href="register.php">Register disini</a>
        </div>
    </div>
</body>
</html>