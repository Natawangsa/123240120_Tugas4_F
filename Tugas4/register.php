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
    <title>Register - Bakery Bliss</title>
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
        <h1>ðŸž Bakery Bliss</h1>
        <h2 style="text-align: center;">Register</h2>
        
        <?php
        if(isset($_GET['error'])):
        ?>
            <div class="alert alert-error">
                <?php 
                if($_GET['error'] == 'username_exists'){
                    echo "Username sudah terdaftar!";
                } elseif($_GET['error'] == 'password_mismatch'){
                    echo "Password dan Re-Password tidak sama!";
                } elseif($_GET['error'] == 'empty_fields'){
                    echo "Semua field harus diisi!";
                }
                ?>
            </div>
        <?php endif; ?>

        <form action="logic/registerLogic.php" method="post">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required>
            
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
            
            <label for="re_password">Re-Password:</label>
            <input type="password" name="re_password" id="re_password" required>
            
            <button type="submit">Register</button>
        </form>
        
        <div class="link">
            Sudah punya akun? <a href="login.php">Login disini</a>
        </div>
    </div>
</body>
</html>