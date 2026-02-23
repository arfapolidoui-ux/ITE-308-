<?php

include "$conn.php"
if(isset($_POST['reg'])){

$ln = $_POST['ln'];
$fn = $_POST['fn'];
$email = $_POST['email'];
$pass = $_POST['pass'];

$insert+=mysqli_query($conn,"INSERT INTO accounts VALUE('','$ln','$email','$pass')");

if($insert ==true){
    echo "Data Inserted";
    }
}

?>