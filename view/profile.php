<?php

session_start();

?>
<?php if(isset($_SESSION['logeedin']) && !empty($_SESSION['logeedin']) && isset($_SESSION['go_to_profile']) && !empty($_SESSION['go_to_profile'])) { ?>

    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="./CSS/profile.css">
        <title><?php echo $_GET['name'];?></title>
       <style>
            
            .button{

                width:100%;
                margin:15.6px 0;
                display:flex;
                justify-content:center;
                align-items:center; 
                padding:10px 14px; 
                flex-wrap:wrap;
            }
            
            .button button{

                  width:max-content;
                  text-align:center;
                  outline:none;
                  border:none;
                  background:#444444;
                  color:white;
                  padding:12px;
                  cursor:pointer;
                  text-transform:uppercase;
            }
            .button button:last-child{

                   margin-left:10px;
            }  
        </style>
    </head>
    <body>
        
        <?php
           $_SESSION['statisticalPage']=true;
        ?>
        <!--Main Container-->

        <section class="flex-container">
            
            <!--Aside1-->

            <aside class="aside-container" id="show">
            <i class="fa-solid fa-user"></i>
            </aside>
             
            <!--Aside2-->

            <aside class="aside-container">

                  <h1 class="title">information</h1>

                  <div class="show-info" id="show-info">
                       
                  </div>
                  
                  <div class="button">
                    <button onclick="fetchTransactionReport()">show my transactions</button>
                    <button onclick="goToStatisticalPage()">statistical info</button>
                  </div>
                  <span id="errorMessage"></span>
            </aside>

        </section>
        <script>
            async function fetchData(){

                const user_id="<?php echo $_GET['id'];?>";
                
                const object={
                    userID:user_id
                }
                const json_data=JSON.stringify(object);

                const response=await fetch('../controller/profile_controller.php',{

                        method: "POST",
                        headers: {

                            "Content-Type": "application/json",
                            "Request-Method": "POST"
                        },
                        body: json_data 
                });

                const responseData=await response.json();

                if(responseData.status_code==405){
                    
                    const message=responseData.message;

                    const path=`./errorPages/403.php?message=${message}`; 

                    window.location.href=`${path}`;

                }else{
                    
                    const data=responseData.data;
                    const user_name=document.createElement("h4");
                    user_name.textContent=data.name;
                    user_name.classList.add("userName");
                    document.getElementById('show').appendChild(user_name);
                    let container=document.getElementById('show-info');
                    for(const key in data){

                                  const div=document.createElement('div');
                                  div.classList.add('card');
                                  const h4=document.createElement("h4");
                                  const span= document.createElement("span");
                                  
                                  h4.textContent=key;
                                  span.textContent=data[key];

                                  div.appendChild(h4);
                                  div.appendChild(span);

                                  container.appendChild(div);
                    }
                }
                }
                 
                async function fetchTransactionReport(){
                  
                  const user_id="<?php echo $_GET['id'];?>";
                  const user_name="<?php echo $_GET['name'];?>";
                   const object={
                       userID:user_id,
                       userName:user_name
                   }
                   const json_data=JSON.stringify(object);
                   const span=document.getElementById('errorMessage');
                   const response=await fetch('../controller/transaction.php',{

                           method: "POST",
                           headers: {

                               "Content-Type": "application/json",
                               "Request-Method": "POST"
                           },
                           body: json_data 
                   });

                   const responseData=await response.json();

                   if(responseData.status_code!=200){

                         if(responseData.status_code!=405){
                              
                                   span.textContent=responseData.message;
                         }else{

                                    const message=responseData.message;

                                const path=`./errorPages/403.php?message=${message}`; 

                                window.location.href=`${path}`;
                         }
                   }else{

                          const data=responseData.data;

                          if(data.length>0){
                              
                              const successMessage=responseData.message;
                              const name=responseData.user_name;
                              window.location.href=`../view/transactions.php?message=${successMessage}&name=${name}`;

                          }else{

                                span.textContent=responseData.message;
                          }
                   }
               }

                 function goToStatisticalPage(){

                         const userName="<?php echo $_GET['name'];?>";
                         const title=`${userName}'s statistical`;
                         const user_id="<?php echo $_GET['id'];?>";
                         const path=`./statistical.php?title=${title}&name=${userName}&id=${user_id}`;
                         window.location.href=path;
                 }
                fetchData();

                

        </script>
    </body>
    </html>

<?php }else{ ?>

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
