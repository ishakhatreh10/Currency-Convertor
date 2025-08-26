<?php

session_start();

?>


<?php if(isset($_SESSION['transInfo']) && !empty($_SESSION['transInfo'])) { ?>
       
                 <!DOCTYPE html>
                 <html lang="en">
                 <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title><?php echo $_GET['name'];?> Transactions</title>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
                    <link rel="stylesheet" href="./CSS/transactions.css">
                 </head>
                 <body>
                 <!--Main Container-->
                 <div class="welcome-message-container"> 
                  <!--Greeting message container-->     
                 <div class="greeting-container margin-top">

                    <h1>Welcome! <?php echo $_GET['name'];?></h1>

                    <p><?php echo $_GET['message']; ?></p>

                 </div>

                 </div>
                  <!--Bootstarp styles-->
                  <div class="container mt-5">
                  <?php if(count($_SESSION['transInfo'])>0) {?>
                  <table class="table table-striped table-bordered table-hover" id="table-container">
                        <thead class="table-dark">
                            <tr>
                                <th>Old Currency</th>
                                <th>New Currency</th>
                                <th>Amount</th>
                                <th>Name</th>
                                <th>Transaction Date</th>
                                <th>Transaction Time</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php 

                        $data=$_SESSION['transInfo'];

                        $size=count($data);

                        ?>
                        
                        <?php for($i=0;$i<$size;$i++){?>

                                  <?php $curr=$data[$i]; $currSize=count($curr);?>  

                                 <?php for($j=0;$j<$currSize;$j++) {?>

                                            <tr>
                                                <td><?php echo $curr[$j]['oild_currency'];?></td>
                                                <td><?php echo $curr[$j]['new_currency'];?></td>
                                                <td><?php echo $curr[$j]['amount'];?></td>
                                                <td><?php echo $curr[$j]['name'];?></td>
                                                <td><?php echo $curr[$j]['transaction_date'];?></td>
                                                <td><?php echo $curr[$j]['transaction_time'];?></td>
                                            </tr>
                                 <?php } ?>

                        <?php } ?>

                        </tbody>
                    </table>
                    <?php }else { ?>

                                <div class="message-container">
                                    <div class="message-header">Warning!</div>
                                    <div class="message-body">
                                        <p>Hello, <?php echo $_GET['name'];?>! 👋</p>
                                        <p>There is no any data for you <?php echo $_GET['name'];?> availabel right now</p>
                                    </div>
                                    <div class="message-footer">
                                        <a href="./currency.php" class="btn">Go to currency page and make a new transaction</a>
                                    </div>
                                </div>
                    <?php } ?>
                   <div class="d-flex justify-content-center align-items-center mt-5">

                    <button class="btn btn-dark text-white" onclick="logout()">Log Out</button>

                    </div>
                  </div>
                  <script>
                    function logout(){

                           window.location.href="../index.php";
                    }
                  </script>
                 </body>
                 </html>
<?php } else{?>

   <?php

       require_once '../StatciFunctions/layout/errorPageDesign.php';
    ?>

<?php } ?>