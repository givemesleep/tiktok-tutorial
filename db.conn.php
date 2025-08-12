<?php 
//Create a DB Connection using PHP PDO 

$host = "localhost"; //Local Hosting/ System Host
$user = "husto"; //DB Username
$pass = "0730"; //DB Password
$dbname = "sampleproj"; //DB name

$dns = "mysql:host={$host}; dbname={$dbname}"; //Create a DB Opening

try{
    $connect = new PDO($dns, $user, $pass); //Create a PDO
    // echo "Connected"; //Echo If connected success!
}catch(PDOException $e){
    echo $e->getMessage(); //If there is a error it will echo here
}


?>