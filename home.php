<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="home.css">
</head>
<body>
    
<?php include('header.php');?>

<div class ="container">
   
  <div class ="cards">
        <div class = "card">
           <h1>Total Revenue</h1>
           <h2>$12500</h2>
       </div>
        <div class="card" >
            <h1>Today's Appointment</h1>
            <h2>8</h2>
        </div>
   </div>
    
    <div class ="Buttons" >
     
       <h1>Welcome to StyleBook</h1>
    
      <p>Manage your barbershop efficiently with our comprehensive appointment system</p>

    <div id="buttons">

         <button type="submit" name="add appoint" id="h_aa">+ Add Appointment</button>
         <button type="submit" name="view appoint" id="h_va"> View Appointment</button>
         <button type="submit" name="edit appoint" id="h_ea"> Edit Appointment</button>
         <button type="submit" name="del appoint" id="h_da"> Delete Appointment</button>

   </div>

</div>




    


<div class="management-row">
  
  <div class="card">
    
      <div class="card-header">
           <h3>Services Management</h3>
           <button class="add-btn">+ Add Service</button>
      </div>
    
    
    <div class="card-list">
     
      <div class="list-item">
          
          <div class="item-info">
               <strong>Hair Cut</strong>
               <p>30 minutes - $25</p>
          </div>
        
          <div class="item-actions">
                  
                 <button class="action-btn">Delete</button>
          </div>
      
      </div>
      
    </div>
 
  </div>

  
  <div class="card">
    
         <div class="card-header">
               <h3>Styles Management</h3>
               <button class="add-btn">+ Add Style</button>
         </div>
    
         <div class="card-list">
              <div class="list-item">
              
                  <div class="item-info">
                       <strong>Fade Cut</strong>
                       <p>Popular modern style</p>
                 </div>
        
                 <div class="item-actions">
                    
                        <button class="action-btn">Delete</button>
                 </div>
              </div>
     
         </div>
  </div>
</div>

</div>
  


      
</body>
</html>