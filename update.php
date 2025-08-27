<?php 
 include('dbconnection.php');
 
 if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $editdata = edit_data($connect,$id); 
 }

 function edit_data($connect,$id){
    $query = "SELECT *  FROM  database_table WHERE ID = $id";
    $exec = mysqli_query($connect, $query);
    $row = mysqli_fetch_assoc($exec);
    return $row;
 }

 if(isset($_POST['update_button']) && isset($_GET['edit'])){
    $id = $_GET['edit'];
    update_data($connect,$id);

 }


 function update_data($connect,$id){
    $firstname = $_POST['Name']; 
    $lastname = $_POST['LastName'];
    $email = $_POST['Email'];
    $pass = $_POST['Pass'];
    $address = $_POST['Address'];
    $pincode = $_POST['Pincode'];
    $phone = $_POST['Phone'];

    $query = "UPDATE database_table SET 
    Name ='$firstname',
    LastName ='$lastname',
    Email = '$email',
    Pass ='$pass',
    Address ='$address',
    Pincode ='$pincode',
    Phone ='$phone'
    WHERE ID =$id";

    $exec = mysqli_query($connect,$query);

    if($exec){
        header('location: Table.php');
    }
    else{
        $msg = "Error".$query."<br>". mysqli_error($connect);
        echo $msg;
    }
 }

 ?>

 