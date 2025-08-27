<?php
 include('update.php');
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo from</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="./style.css">
</head>
<body class="bg">
    <div>
        <h1 style="font-family: Arial, Helvetica, sans-serif;color: white;position: absolute;top: 60px;left: 38%;font-weight: 800;-webkit-text-stroke-color: 10px  red ;">Update Form</h1>
    </div>

    <form action="" method="post" >
    <div class="formback"> 
        <div>
            <div style="display: flex;column-gap: 150px;">
            <div>
            <label >First Name:</label>
            <input type="text" placeholder="Enter your First name" class="form-control mt-2" style="width: 150%;" 
             name="Name"  value="<?php echo isset($editdata) ? $editdata['Name'] : ''?>" required>
            </div>
            <div>
                <label >Last Name:</label>
                <input type="text" placeholder="Enter your Last Name" class="form-control mt-2" name="LastName" style="width: 150%;"
                value ="<?php echo isset($editdata) ? $editdata['LastName'] : ''?>" required>
            </div>
            </div>

            <div class="mt-3" style="display: flex;column-gap: 150px;">
            <div>
            <label>Email:</label>
            <input type="email" placeholder="Enter your email" class="form-control mt-2" style="width: 150%;" 
             name="Email"  value="<?php echo isset($editdata) ? $editdata['Email'] : ''?>" required>
            </div>
            <div>
                <label>Password:</label>
                <input type="password" placeholder="Enter your password" class="form-control mt-2" 
                name="Pass" style="width: 150%;" value ="<?php echo isset($editdata) ? $editdata['Pass'] : ''?>" required >
            </div>
            </div>

            <div class="mt-3" >
            <div>
            <label>Address:</label>
            <input type="text" placeholder="Enter your First address" class="form-control mt-2" 
              name="Address"  value="<?php echo isset($editdata) ? $editdata['Address'] : ''?>" required>
            </div>
            
            </div>

            <div class="mt-3"  style="display: flex;column-gap: 150px;">
            <div>
            <label>Pincode:</label>
            <input type="text" placeholder="Enter your pincode" class="form-control mt-2" style="width: 150%;" 
            name="Pincode" value="<?php echo isset($editdata) ? $editdata['Pincode'] : ''?>" required>
            </div>
            <div>
                <label>Phone:</label>
                <input type="number" placeholder="Enter your phone number" style="width: 150%;"
                 name="Phone" class="form-control mt-2" value="<?php echo isset($editdata) ? $editdata['Phone'] : ''?>" required>
            </div>
            </div>

            <div style="margin-top: 20px;margin-left: 40%;">
                <button type="submit" class="btn2" value="Update" name="update_button">Update</button>
            </div>
        </div>
    </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  
</body>
</html>