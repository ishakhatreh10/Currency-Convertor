<?php

require_once '../StatciFunctions/static.php';

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }

        .error-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 400px;
        }
        .error-icon {
            font-size: 50px;
            color: #721c24;
        }
        .error-title {
            font-size: 24px;
            color: #721c24;
            margin: 10px 0;
        }
        .error-message {
            font-size: 16px;
            color: #721c24;
        }

    </style>
</head>
<body>
    <div class="container">
        <h2>Sign Up</h2>
        <form action="../controller/create_account_controller.php" method="POST">
            <input type="text" name="fullname" placeholder="Full Name">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
            <input type="password" name="confirmpassword" placeholder="Confirm Password">
            <button type="submit">Sign Up</button>
        </form>

        <?php if(isset($_SESSION['error']) && !empty($_SESSION['error'])) { ?>

            <div class="error-container">
            <div class="error-icon">&#9888;</div>
            <div class="error-title">Error!</div>
            <div class="error-message"><?php echo $_SESSION['error'];?>.</div>
            </div>
            <?php
                
                $sessionName=session_name();
                $sessionStatus=session_status();
                removeSession($sessionName,$sessionStatus);
            ?>
        <?php } ?>
    </div>
</body>
</html>