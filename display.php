<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="Stylesheet" href="disp.css">
</head>
<body>

 <?php include('header.php');?>

 

    <div id="head">

     <h3>All Appointments</h3>
  
     <button id ="add_app">+ New Appointment</button>

    </div>

    <div id="table">

         <h2>Appointment</h2>

          <table>

                <tr>     
                    <th>Client Id</th> 
                    <th> Client Name </th>
                    <th> Service </th>
                    <th> Style </th>
                    <th> Date </th>
                    <th> Time </th>
                    <th> Charge </th>

                </tr>

                <tr>    
                     <td>1</td>  
                    <td> Om Bohari </td>
                    <td> Hair-Cut </td>
                    <td> Mulet </td>
                    <td> 20/08/2025 </td>
                    <td> 01:30 AM </td>
                    <Td> 300 </td>

                </tr>
          </table>

    </div>
</body>
</html>