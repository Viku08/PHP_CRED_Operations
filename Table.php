
<?php


include('dbconnection.php');

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
     <style>
        .btn3 {
  min-width: 130px;
  height: 40px;
  color: #fff;
  padding: 5px 10px;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
  display: inline-block;
  outline: none;
  border-radius: 5px;
  border: none;
  background: #332d2fff;
  box-shadow: 0 5px #52464bff;
  text-decoration:none;
  
}
.btn3:hover {
  box-shadow: 0 3px #ff0a78;
  top: 1px;
}
.btn3:active {
  box-shadow: 0 0 #ff0a78;
  top: 5px;
}
.textt{
    color:white;
    text-decoration:none;
}

.btn4 {
  min-width: 130px;
  height: 40px;
  color: #fff;
  padding: 5px 10px;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
  display: inline-block;
  outline: none;
  border-radius: 5px;
  border: none;
  background: #3d348b;
  box-shadow: 0 5px #2c0b8e;
}
.btn4:hover {
  box-shadow: 0 3px #2c0b8e;
  top: 1px;
}
.btn4:active {
  box-shadow: 0 0 #2c0b8e;
  top: 5px;
}

.btn5 {
  min-width: 130px;
  height: 40px;
  color: #fff;
  padding: 5px 10px;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
  display: inline-block;
  outline: none;
  border-radius: 5px;
  border: none;
  background: #950818ff;
  box-shadow: 0 5px #d90429;
}
.btn5:hover {
  box-shadow: 0 3px #d90429;
  top: 1px;
}
.btn5:active {
  box-shadow: 0 0 #d90429;
  top: 5px;
}
.dd{
  padding: bottom 80px;;
}
.yy{
  margin-top:160px;
}
.ff{
    font-family: Arial, Helvetica, sans-serif;color: white;position: absolute;top: 60px;left: 38%;font-weight: 800;-webkit-text-stroke-color: 10px  red ;
    margin-left:-50px;
}
.bg{
   background-image: url('./dark-black-background-design-with-stripes_1017-38064.avif');
   background-repeat: no-repeat;
   background-size: cover;
   
   
}
.cc{
     box-shadow: rgba(115, 243, 238, 0.884) px 9px 10px;
}
     </style>
</head>
<body class="bg" >
    <div  class="container cc  yy">
      <h1 class="ff">PEOPLE INFORMATION</h1>
    <table class="shadow  bg-body-tertiary rounded table dd">
        <tr class="table table-dark yy">
            <th>ID</th>
            <th>Name</th>
            <th>LastName</th>
            <th>Email</th>
            <th>Password</th>
            <th>Address</th>
            <th>Pincode</th>
            <th>Phone</th>
            <th>View</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>


        <?php

        $query = "SELECT * FROM database_table";

        $result = mysqli_query($connect, $query);

        while($data = mysqli_fetch_assoc($result)){
            


?>

        <tr>
            <td><?php echo $data['ID']; ?></td>
            <td><?php echo $data['Name']; ?></td>
            <td><?php echo $data['LastName']; ?></td>
            <td><?php echo $data['Email']; ?></td>
            <td><?php echo $data['Pass']; ?></td>
            <td><?php echo $data['Address']; ?></td>
            <td><?php echo $data['Pincode']; ?></td>
            <td><?php echo $data['Phone']; ?></td>


                                    <td> <button class="btn3"><a class="textt" href="view.php?view=<?php echo $data['ID']; ?>">View</a></button></td>
                                    <td><button class="btn4"><a class="textt" href="copyedit.php?edit=<?php echo $data['ID']; ?>">Edit</a></button></td>
                                    <td><button class="btn5"><a class="textt" href="dlt.php?delete=<?php echo $data['ID'];?>">Delete</a></button></td>





        </tr>
        

        <?php

        }  
        ?>
        
    </table>
    </div>
     
</body>
</html>