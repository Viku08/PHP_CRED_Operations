<?php

include('dbconnection.php');

if(isset($_GET['view'])){
    $id = $_GET['view'];
    $view_data = viewdata($connect,$id);
}

function viewdata($connect,$id){
    $query = "SELECT * FROM database_table WHERE id = $id";
    $res = $connect -> query($query);
    $data = mysqli_fetch_assoc($res);
    return $data;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View</title>
    <link rel="stylesheet" href="./style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
 <style>
    .btn6 {
        margin-left:45%;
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
  background: #343a40;
  box-shadow: 0 5px #212529;
}
.btn6:hover {
  box-shadow: 0 3px #212529;
  top: 1px;
}
.btn6:active {
  box-shadow: 0 0 #212529;
  top: 5px;
}

.textt{
    color:white;
    text-decoration:none;
}
.dd{
    margin-top:220px;
    border-radius:10px;
}
.table{
    border-radius:0px !important;
}
.table-danger{
    background-color:#990909 !important;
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
     box-shadow: rgba(115, 243, 238, 0.884) 1px 4px 10px;
}
 </style>
</head>
<body class="bg">
    <div class="container cc">
        <div>
            <h1 class="ff">CHECK YOUR DETAILS</h1>
        </div>
        <table class="shadow p-3 bg-body-tertiary  table dd" >
            <tr class="table table-dark " >
            <th>ID</th>
            <th>Name</th>
            <th>LastName</th>
            <th>Email</th>
            <th>Pass</th>
            <th>Address</th>
            <th>Pincode</th>
            <th>Phone</th>
           
            </tr>

            <tr>
                <td><?php echo $view_data['ID']; ?> </td>
                 <td><?php echo $view_data['Name']; ?> </td>
                 <td><?php echo $view_data['LastName']; ?></td>
                 <td><?php echo $view_data['Email']; ?></td>
                 <td><?php echo $view_data['Pass']; ?></td>
                 <td><?php echo $view_data['Address']; ?></td>
                 <td><?php echo $view_data['Pincode']; ?></td>
                 <td><?php echo $view_data['Phone']; ?></td>
            </tr>
        </table>
        
    </div>
    <div>
            <button class ="btn6 mt-3"><a class="textt" href="Table.php">Back</a></button>
        </div>
    
</body>
</html>