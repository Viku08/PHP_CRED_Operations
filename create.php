<?php


include ('dbconnection.php');




if(isset($_POST['submit'])){

    $firstname = $_POST['Name'];
    $lastname = $_POST['LastName'];
    $email = $_POST['Email'];
    $pass = $_POST['Pass'];
    $address = $_POST['Address'];
    $pincode = $_POST['Pincode'];
    $phone = $_POST['Phone'];

    $query = "INSERT INTO database_table(Name,LastName,Email,Pass,Address,Pincode,Phone) VALUES ('$firstname','$lastname','$email','$pass','$address','$pincode','$phone')";

    $result = mysqli_query($connect,$query);

    if($result){
        header('location: Table.php');
    }
    else{
        echo "error";
    }
}
