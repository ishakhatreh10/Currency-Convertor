<?php

require_once '../StatciFunctions/static.php';

?>

<?php if(isset($_SESSION['logeedin']) && !empty($_SESSION['logeedin'])) { ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="./CSS/currecny.css">
        <link rel="stylesheet" href="../StatciFunctions/layout/CSS/static.css">
        <title><?php echo $_SESSION['title'];?></title>
          
    </head>
    <body>
    <div class="flex-container">
    <div class="greeting-container">
        <h1>Welcome! <?php echo $_SESSION['message'];?></h1>
        <a id="button" class="btn btn-danger btn-outline-success text-white btn-lg mt-3" title="Profile"><?php echo $_SESSION['userName'];?></a>
        <p>Hope you have a great day ahead!</p>
    </div>
     </div>
       <?php

        $userName=$_SESSION['userName'];
        $userID=$_SESSION['user_id'];

        ?>
     <section class="currency-ui">
          <form action="../controller/currencyController.php" id="form" autocomplete="off" method="POST">

             <select name="" id="select" class="select"></select>
              <input type="text" name="old" id="" placeholder="Enter old currency">
              <input type="text" name="new" id="" placeholder="Enter new currency">
              <input type="number" name="amount" id="">
              <input type="submit" value="conversion">
              <?php if(isset($_SESSION['error']) && !empty($_SESSION['error'])) { ?>

                    <div class="container">
                    <div class="error"><?php echo $_SESSION['error'];?></div>
                    </div>
               <?php } else if(isset($_SESSION['success']) && !empty($_SESSION['success'])) {?>
                       <div class="container">
                              <div class="success">
                                  <?php echo $_SESSION['success'];?>
                              </div>
                       </div>
                <?php } ?>
          </form> 
         
     </section>

     <?php
       $_SESSION['go_to_profile']=true;
     ?>
     <script>
        const button=document.getElementById('button');
        button.onclick=function(){

            const userID="<?php echo $userID;?>";
            const userName="<?php echo $userName;?>";
            window.location.href=`./profile.php?id=${userID}&name=${userName}`;
        }
        
        
        async function getAllCoinsWithLogog(){

              const response=await fetch('../controller/fetchCoins.php');
              const responseData=await response.json();
              const select=document.getElementById('select');
              const form=document.getElementById('form');
              if(responseData.code!=200){
                      
                     if(responseData.code==429){

                           select.style.display="none";
                           const div=document.createElement('div');
                           div.classList.add('errorMessage');
                           div.textContent=responseData.message;
                     }else{
                        select.style.display="none";
                           const div=document.createElement('div');
                           div.classList.add('errorMessage');
                           div.textContent=responseData.message; 
                     }
                     
              }else{

                   const data=responseData.data;
                   
                   const size=data.length;
                   
                   for(let i=0;i<size;i++){
                        
                       const option=document.createElement("option"); 
                        option.value=`${data[i]}`;

                        option.textContent=`${data[i]}`;

                        select.appendChild(option);
                   }
              }
        }

       getAllCoinsWithLogog();
       
     </script>     
    </body>
    </html>

<?php } else{ ?> 
     
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f8f9fa;
            text-align: center;
        }
        .container {
            max-width: 600px;
        }
        h1 {
            font-size: 6rem;
            color: #dc3545;
        }
        p {
            font-size: 1.5rem;
            color: #6c757d;
            margin: 20px 0;
        }
        a {
            display: inline-block;
            text-decoration: none;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border-radius: 5px;
            font-size: 1.2rem;
            transition: background 0.3s;
        }
        a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>403</h1>
        <p>Oops! You do not have permission to access this page directly.</p>
        <a href="./signin.php">Go to signin page</a>
    </div>
</body>
</html>

<?php } ?>    
