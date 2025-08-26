<?php

 require_once '../StatciFunctions/static.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../images/icons/contactUS.ico" type="image/x-icon">
    <title>Contact Us</title>
    <link rel="stylesheet" href="./css/contact_style.css">
</head>
<body>
    <div class="container">
        <h2>Contact Us</h2>
        <form action="../controller/contact_controller.php" method="POST">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email">
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="4"></textarea>
            </div>
            <button type="submit" class="submit-btn">Submit</button>
        </form>

        <?php if(isset($_SESSION['error']) && !empty($_SESSION['error']) ){ ?>

            <div class="error-container">
                <h1>Error!</h1>
                <p><?php echo $_SESSION['error'];?></p>
            </div>

            <?php

            $sessionName=session_name();
            $sessionStatus=session_status();
            removeSession($sessionName,$sessionStatus);

            ?>

        <?php } else if(isset($_SESSION['valid_email']) && !empty($_SESSION['valid_email'])){ ?>
            <div class="error-container">
                <h1>Error!</h1>
                <p><?php echo $_SESSION['valid_email'];?></p>
            </div>

            <?php

            $sessionName=session_name();
            $sessionStatus=session_status();
            removeSession($sessionName,$sessionStatus);

            ?>

        <?php }else if(isset($_GET['errorMessage']) && !empty($_GET['errorMessage'])){ ?>   
                      
            <div class="error-container">
                <h1>Error!</h1>
                <p><?php echo $_GET['errorMessage'];?></p>
            </div>
        <?php } ?>     
    </div>

    
</body>
</html>
