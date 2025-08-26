<?php

session_start();

?>
<?php if(isset($_SESSION['statisticalPage']) && !empty($_SESSION['statisticalPage']) && $_SESSION['statisticalPage']===true) { ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $_GET['title'];?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./CSS/statistical.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

   <!--Aside-->

   <aside class="container">

    <!--
    <div class="absolute-container">
         <i class="fa-solid fa-arrow-left"></i>
    </div>-->
      <!--Show user info-->

       <div class="user-name">
            <span><?php echo $_GET['name'];?></span>
            <i class="fa-regular fa-user"></i>
       </div>

       <!--Drop Dowun Menu-->

       <div class="drop-down-menu">

             <button type="button" onclick="showDropDownMenu()">show</button>

             <ul class="elements" id="show">
                <li class="stat" data-statistical="show last five transactions">show last five transactions</li>
                <li class="stat" data-statistical="charts">charts</li>
                
                <li class="stat" data-statistical="charts for last month">charts for last month</li>
                <li><i class="fa-solid fa-x" id="hide"></i></li>
             </ul>

       </div>
   </aside>
    
   <section class="showStatistical">
       <div class="show-data-container" id="div-container">
       <canvas id="salesChart"></canvas>
       </div>
   </section>
  
   <script>
       
       function showDropDownMenu(){

                const show=document.getElementById('show');
                show.style.display="flex";
                show.style.flexDirection="column";
                show.style.alignItems="center";
                show.style.gap="20px";

                const hide = document.getElementById('hide');
                //Hide the drop down menu
                hide.onclick=function(){

                      show.style.display='none';
                }
       }

       async function statistical(){

              const stat=document.querySelectorAll('.stat');  
          
              stat.forEach(currStat=>{

                           currStat.onclick=function(){

                                   const data=currStat.dataset.statistical;
                                   const showStatistical=document.getElementsByClassName('showStatistical');
                         
                                   if(data==="show last five transactions"){
                                          
                                           getLastFiveTransaction(); 

                                   }else if(data==="charts"){
                                                
                                            //window.location.href='./charts.php';
                                            
                                            chart();
                                   }else{

                                             getLastMonthOfTransactions();
                                   }
                           }
              });
       }
       
       async function getLastFiveTransaction(){

        const user_id="<?php echo $_GET['id'];?>";
                
        const user_name="<?php echo $_GET['name'];?>";
                   const object={
                       userID:user_id,
                       userName:user_name
                   }
                const json_data=JSON.stringify(object);
               
                const response=await fetch('../controller/statistical/getLastFiveTransactions.php',{

                        method: "POST",
                        headers: {

                            "Content-Type": "application/json",
                            "Request-Method": "POST"
                        },
                        body: json_data 
                });

                const responseData=await response.json();
                const code=responseData.code;
                let message=""; 
                const showStatistical=document.getElementsByClassName('showStatistical');
                if(code!=200){

                      if(code!=405){

                             message=responseData.message;
                             showMessageError(message,showStatistical);
                      }else{

                            message=responseData.message;
                            showMessageError(message,showStatistical);
                      }

                }else{

                    if(responseData.data.length>=5){

                          const data=responseData.data;
                          message=responseData.message;
                          showMessageError(message,showStatistical,false);
                          const path=`./showLastFiveTransactions.php?title=${responseData['user_name']}'s last transactions&name=${responseData['user_name']}`;
                          window.location.href=path;
                    }else{

                        message='Your transactions are less than 5';
                        showMessageError(message,showStatistical);
                    }
                }
       }
       async function chart(){
                
        const user_id="<?php echo $_GET['id'];?>";
                
                           const user_name="<?php echo $_GET['name'];?>";
                           const object={
                               userID:user_id,
                               userName:user_name
                           }
                        const json_data=JSON.stringify(object);
                       
                        const response=await fetch('../controller/statistical/getAllData.php',{
        
                                method: "POST",
                                headers: {
        
                                    "Content-Type": "application/json",
                                    "Request-Method": "POST"
                                },
                                body: json_data 
                        });
                        
                        const responseData=await response.json();
                        const code=responseData.code;
                        
                        if(code!=200){

                              if(code==405){
                                 
                                      const path=`./errorPages/403.php?message=${responseData.message}`;
                                      window.location.href=path;
                              }else{

                                    const showStatistical=document.getElementsByClassName('showStatistical');
                                    const message=responseData.message;
                                    showMessageError(message,showStatistical);
                              }
                        }else{

                             if(responseData.message!='The process is completed successfully'){

                                    const showStatistical=document.getElementsByClassName('showStatistical');
                                    const message=responseData.message;
                                    showMessageError(message,showStatistical);
                             }else{

                                   const data=responseData.data;
                                   const showStatistical=document.getElementsByClassName('showStatistical');
                                   const message=responseData.message;
                                   
                                   let labels=[];
                                   const size=data.length;
                                   for(let i=0;i<size;i++){
                                        let currLength=data[i].length;
                                        for(let j=0;j<currLength;j++){

                                             const currDate=data[i][j]['transaction_date'];
                                             const month=new Date(currDate).getMonth()+1;
                                             const monthName=await getTheNameOfTheMonth(month);
                                            //  if(!labels.includes(monthName)){

                                            //              labels.push(monthName);
                                            //  }

                                            labels.push(monthName);
                                        }
                                   }
         
                                    let resData=[];
           
                                    for(let i=0;i<size;i++){
                                        let currLength=data[i].length;
                                        for(let j=0;j<currLength;j++){

                                             const currency_amount=data[i][j]['currency_amount'];
                                             resData.push(currency_amount);
                                        }
                                   }

                                   let bgColors=[];
                                   const hex=[1,2,3,4,5,6,7,8,9,'A','B','C','D','E','F'];
                                   let size1=data[0].length;
                                   for(let i=0;i<size1;i++){
                                         let currHexColor='#';  
                                           for(let j=0;j<6;j++){

                                                let currIndex=Math.floor(hex.length*Math.random());
                                                currHexColor+=hex[currIndex];
                                           }

                                           bgColors.push(currHexColor);
                                   }
                                    
                                   showMessageError(message,showStatistical,false); 
                                   const ctx = document.getElementById('salesChart').getContext('2d');
               
                                    new Chart(ctx, {
                                        type: 'bar',  // Change to 'pie', 'line', etc., for different charts
                                        data: {
                                            labels: labels,
                                            datasets: [{
                                                label: 'Quantity Sold',
                                                data: resData,
                                                backgroundColor: bgColors,
                                                borderColor: bgColors,
                                                borderWidth: 1
                                            }]
                                        },
                                        options: {
                                            responsive: true,
                                            scales: {
                                                y: { beginAtZero: true }
                                            }
                                        }
                                    });
                             }
                        }

               
       } 
       
      
       function showMessageError(message,container,isFailed=true){
               const div_container=document.getElementById('div-container');
               if(isFailed){

                    const div=document.createElement("div");
                    const i=document.createElement('i');
                    i.id="close";
                    i.classList.add("fa-solid","fa-x");
                    div.classList.add('show-message-error');
                    div.textContent=message;
                    div.appendChild(i);
                    div_container.appendChild(div);
                    hideMessageContainer(div_container);
               }else{

                    const div=document.createElement("div");
                    const i=document.createElement('i');
                    i.id="close";
                    i.classList.add("fa-solid","fa-x");
                    div.classList.add('show-message-error');
                    div.textContent=message;
                    div.appendChild(i);
                    div_container.appendChild(div);
                    hideMessageContainer(div_container);
               }
       }
       
       async function getTheNameOfTheMonth(month){

                let res=""; 

                switch(month){

                    case 1:
                        res="January";
                        break;
                    case 2:
                        res="February";
                        break;  
                    case 3:
                        res="March";
                        break;
                    case 4:
                        res="April";
                        break; 
                    case 5:
                        res="May";
                        break;
                    case 6:
                        res="June";
                        break; 
                    case 7:
                        res="July";
                        break;
                    case 8:
                        res="August";
                        break; 
                    case 9:
                        res="September";
                        break;
                    case 10:
                        res="October";
                        break;
                    case 11:
                        res="November";
                        break;
                    case 12:
                        res="December";
                        break;                                       
                }

                return res;
       }
       function hideMessageContainer(container){

            const close=document.getElementById('close');
            close.onclick=function(){

                container.style.display="none";
            }
       }
       
       async function getLastMonthOfTransactions(){

        const user_id="<?php echo $_GET['id'];?>";
                
                const user_name="<?php echo $_GET['name'];?>";
                           const object={
                               userID:user_id,
                               userName:user_name
                           }
                        const json_data=JSON.stringify(object);
                       
                        const response=await fetch('../controller/statistical/getDataOfLastMonth.php',{
        
                                method: "POST",
                                headers: {
        
                                    "Content-Type": "application/json",
                                    "Request-Method": "POST"
                                },
                                body: json_data 
                        });
        
                        const responseData=await response.json();
                        const code=responseData.code;
                        let message=""; 
                        const showStatistical=document.getElementsByClassName('showStatistical');
                        if(code!=200){
        
                              if(code!=405){
        
                                     message=responseData.message;
                                     showMessageError(message,showStatistical);
                              }else{
        
                                    message=responseData.message;
                                    showMessageError(message,showStatistical);
                              }
        
                        }else{
        
                            if(responseData.data.length>0){
        
                                  const data=responseData.data;
                                  message=responseData.message;
                                  showMessageError(message,showStatistical,false);
                                  let labels=[];
                                   const size=data.length;
                                   for(let i=0;i<size;i++){
                                        let currLength=data[i].length;
                                        for(let j=0;j<currLength;j++){

                                             const currDate=data[i][j]['transaction_date'];
                                             const month=new Date(currDate).getMonth()+1;
                                             const monthName=await getTheNameOfTheMonth(month);
                                            //  if(!labels.includes(monthName)){

                                            //              labels.push(monthName);
                                            //  }

                                            labels.push(monthName);
                                        }
                                   }
         
                                    let resData=[];
           
                                    for(let i=0;i<size;i++){
                                        let currLength=data[i].length;
                                        for(let j=0;j<currLength;j++){

                                             const currency_amount=data[i][j]['currency_amount'];
                                             resData.push(currency_amount);
                                        }
                                   }

                                   let bgColors=[];
                                   const hex=[1,2,3,4,5,6,7,8,9,'A','B','C','D','E','F'];
                                   let size1=data[0].length;
                                   for(let i=0;i<size1;i++){
                                         let currHexColor='#';  
                                           for(let j=0;j<6;j++){

                                                let currIndex=Math.floor(hex.length*Math.random());
                                                currHexColor+=hex[currIndex];
                                           }

                                           bgColors.push(currHexColor);
                                   }
                                   
                                   const ctx = document.getElementById('salesChart').getContext('2d');
               
                                    new Chart(ctx, {
                                        type: 'bar',  // Change to 'pie', 'line', etc., for different charts
                                        data: {
                                            labels: labels,
                                            datasets: [{
                                                label: 'Last Month transactions',
                                                data: resData,
                                                backgroundColor: bgColors,
                                                borderColor: bgColors,
                                                borderWidth: 1
                                            }]
                                        },
                                        options: {
                                            responsive: true,
                                            scales: {
                                                y: { beginAtZero: true }
                                            }
                                        }
                                    });
                            }else{
        
                                message=responseData.message;
                                showMessageError(message,showStatistical);
                            }
                        }
       }
       statistical();
       
   </script>
</body>
</html>

<?php } else{ ?>

    <?php

        require_once '../StatciFunctions/layout/errorPageDesign.php';
    ?>

<?php } ?>