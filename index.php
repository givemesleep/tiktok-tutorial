<?php 
require_once 'db.conn.php';

//Add a null values
$usrName="";
$usrEmail="";
$usrPswd="";
$userID=0;

if(isset($_GET['userID'])){
    $userID = $_GET['userID'];

    $SQL="SELECT * FROM userLogs WHERE id=?";
    $DE = array($userID);
    $STMT = $connect->prepare($SQL);
    $STMT->execute($DE);

    $fetchData = $STMT->fetch(); //We only used fetch because we are only looking for 1 row
    $usrName = $fetchData['usrName'];
    $usrEmail = $fetchData['usrEmail'];
    $usrPswd = $fetchData['usrPswd'];

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basic Crud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="row">
        <div class="col-lg-4 text-center mt-5">
        </div>
   
        <div class="col-lg-4">
            <div class="card" style="border: none;">
                <div class="card-title mt-5 text-center">
                    <h1><strong>Basic Crud</strong></h1>
                    <p><strong>C</strong>reate, <strong>R</strong>ead, <strong>U</strong>pdate, <strong>D</strong>elete</p>
                </div>
                <div class="card-body mt-3">
                <a href="user-table.php"><button class="btn btn-outline-primary"><i class="bi bi-houses-fill"></i></button></a>
                    
                    <form action="crud.php" method="post" class="row g-3 mt-3">

                        <div class="col-md-3">
                            <input type="hidden" value="<?php echo $userID; ?>" name="usrID">
                        </div>
                        <div class="col-md-6">
                            <label for="username">Username<span class="text-danger">*</span></label>
                            <input required type="text" id="username" class="form-control" name="usrName" value="<?php echo $usrName; ?>">  
                        </div>
                        <div class="col-md-3"></div>

                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label for="username">Email<span class="text-danger">*</span></label>
                            <input required type="email" id="username" class="form-control" name="usrEmail" value="<?php echo $usrEmail; ?>">  
                        </div>
                        <div class="col-md-3"></div>

                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label for="username">Password<span class="text-danger">*</span></label>
                            <input required type="text" id="username" class="form-control" name="usrPswd" value="<?php echo $usrPswd; ?>">  
                        </div>
                        <div class="col-md-3"></div>

                        <div class="col-md-3"></div>
                        <!-- <div class="col-md-6">
                            <label for="username">Confirm Password<span class="text-danger">*</span></label>
                            <input required type="text" id="username" class="form-control" name="usrRePswd">  
                        </div> -->
                        <div class="col-md-3"></div>

                        <div class="text-center mt-4">
                            <button class="btn btn-outline-success" name="submit">Sign Up</button>
                        </div>


                    </form>

                </div>
            </div>
        </div>

        <div class="col-lg-4"></div>
    </div>
</body>
</html>