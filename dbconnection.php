<?php
$servername = "localhost";
$username = "root";
$password ="";
$dbname ="demo_db";

$connect = new mysqli($servername, $username, $password, $dbname);
if($connect){
    echo "";
}
else{
    echo "connection failed";
}

?>