<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="update.css">
</head>
<body>

   <?php include('header.php');?>

  <div class="common-container"id="head">
    <h2>Edit Appointment</h2>
  </div>

  <form>
    <div class="common-container" id="divform">


   <div class="cid">
        <label for="cem">Client Id</label>
        <input type="text" id="cid" />
      </div>


      <div class="row">
        <div class="form-group">
          <label for="cname">Client Name</label>
          <input type="text" id="cname" />
        </div>
        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="text" id="phone" />
        </div>
      </div>

      <div class="email">
        <label for="cem">Email Address</label>
        <input type="text" id="cem" />
      </div>

      <div class="row1">
        <div class="form-group">
          <label for="aser">Services</label>
          <select id="aser">
            <option value="">Select a Service</option>
            <option value="haircut">Haircut</option>
            <option value="shave">Shave</option>
          </select>
        </div>
        <div class="form-group">
          <label for="abr">Style</label>
          <select id="abr">
            <option value="">Select a Style</option>
            <option value="mulet">Mulet</option>
            <option value="tape">Tape</option>
            <option value="buzz">Buzz</option>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="form-group">
          <label for="date">Date</label>
          <input type="date" id="date" />
        </div>
        <div class="form-group">
          <label for="time">Time</label>
          <input type="time" id="time" />
        </div>
      </div>

      <button type="submit" id="btn_book">Book Appointment</button>
    </div>
  </form>
</body>    
</html>


