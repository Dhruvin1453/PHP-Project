<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

  <style>

     body{
          background-color: #f8f9fb;
     }

 .header {
       display: flex;
       justify-content: space-between; 
       align-items: center; 
       padding: 10px 20px;
       background-color: white; 

   
    border: 1px solid #ccc;
   box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05)

 }

 a {
  text-decoration: none;    
  color: black; 
  font-size: 25px;
  display: inline;     
   padding: 10px 30px;      
  
}

a:hover {
  color: blue;

}
    h5{
        font-size: 30px;
        font-weight:600;
        padding: 10px;
        font-family: sans-serif;
    }

    #menu{

       display: flex;
       justify-content: space-between; 
       align-items: center; 
       
       gap: 80px;
    }


  </style>

</head>
<body>
    <div class="header">
     
  
        <div id ="title">
            <h5>StyleBook</h5>
       </div>
    
       <div id ="menu">
        
            <a href="home.php">Dashboard</a>

            <a href="display.php">Appointments</a>

            <a href="appointment.php">Add New</a>
    
      </div>
    

    



</div>
</body>
</html>