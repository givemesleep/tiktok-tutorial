<?php 
require_once "db.conn.php"; //to ensure $conn can be used!
if(isset($_POST['submit'])){

    $usrID = $_POST['usrID'];
    $usrName = $_POST['usrName'];
    $usrEmail = $_POST['usrEmail'];
    $usrPswd = $_POST['usrPswd'];
    $usrRePswd = $_POST['usrRePswd'];

    
    if($usrID != 0){
        $SQL="UPDATE userLogs SET usrName=?, usrEmail=?, usrPswd=? WHERE id=?";
        $DATA_ENTRY = array($usrName, $usrEmail, $usrPswd, $usrID);
    }else{
        $SQL="INSERT INTO userLogs(usrName, usrEmail, usrPswd, isActive)
                VALUES(?, ?, ?, 1)";
        $DATA_ENTRY = array($usrName, $usrEmail, $usrPswd);
    }
    $STMT=$connect->prepare($SQL);
    $STMT->execute($DATA_ENTRY);

    header("location: user-table.php");
    //Let's Try it!
}

if(isset($_GET['deletedID'])){
    $userID = $_GET['deletedID'];
    //At this moment we will create a soft-deletion, Inactive status!
    $SQL="UPDATE userLogs SET isActive=0 WHERE id=?";
    $DE=array($userID);
    $STMT=$connect->prepare($SQL);
    $STMT->execute($DE);

    header("location: user-table.php");
    //And it is done now!
}


?>