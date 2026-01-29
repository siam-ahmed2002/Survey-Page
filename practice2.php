<?php

$server = "localhost";
$username = "root";
$dbpassword = "";
$dbname = "website2";

$conn = mysqli_connect($server, $username, $dbpassword, $dbname);

if(!$conn){
    echo "failed to submit";
}
 
$a1 = $_POST['a1'] ?? null;
$a2 = $_POST['a2'] ?? null;
$a3 = $_POST['a3'] ?? null;
$a4 = $_POST['a4'] ?? null;
$a5 = $_POST['a5'] ?? null;
$a6 = $_POST['a6'] ?? null;
$a7 = $_POST['a7'] ?? null;


$sql = "INSERT INTO `survey`(`1.When do you wake up?`, `2.what do you eat for breakfast?`, `3.For launch what do you eat?`, `4.What is your hobby?`, `5.What education level are you In?`, `6.What do you want to be in the future?`, `7.When do you go to sleep at Night?`) VALUES ('$a1','$a2','$a3','$a4','$a5','$a6','$a7')";

$result = mysqli_query($conn ,$sql);

if($result){
    echo "Data Submitted";
}
else{
    echo "Failed";
}


?>