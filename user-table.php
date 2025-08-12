<?php 
    require_once 'db.conn.php'; 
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
        <div class="col-lg-3 text-center mt-5">
        </div>
   
        <div class="col-lg-6">
            <div class="card" style="border: none;">
                <div class="card-title mt-5 text-center">
                    <h1><strong>Basic Crud</strong></h1>
                    <p><strong>C</strong>reate, <strong>R</strong>ead, <strong>U</strong>pdate, <strong>D</strong>elete</p>
                </div>
                <div class="card-body mt-3">
                <a href="index.php"><button class="btn btn-outline-primary"><i class="bi bi-person-fill-add"></i></button></a>
                    
                    <table class="table mt-3">
                        <thead>
                            <tr>
                            <th scope="col">#</th>
                            <th scope="col">Username</th>
                            <th scope="col">Email Address</th>
                            <th scope="col">Password</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Add PHP Here, Lets have our Viewing from Database! -->
                             <?php 
                                $SQL = "SELECT * FROM userLogs ORDER BY isActive DESC"; //Let's add a orderby statement
                                $STMT = $connect->prepare($SQL);
                                $STMT->execute();

                                $fetchData = $STMT->fetchAll();

                                foreach($fetchData as $data){

                                    if($data['isActive'] == 1){
                                        $status = '<span class="text-success">Active</span>';
                                    }elseif($data['isActive'] == 0){
                                        $status = '<span class="text-danger">Inactive</span>';
                                    }else{
                                        $status = '<span class="text-secondary">Null</span>';
                                    }
                                    //Just add a status updater into your codes!

                                    echo '
                                    <tr>
                                        <td>'.$data['id'].'</td>
                                        <td>'.$data['usrName'].'</td>
                                        <td>'.$data['usrEmail'].'</td>
                                        <td>'.$data['usrPswd'].'</td>
                                        <td>'.$status.'</td>
                                        <td>
                                            <a href="index.php?userID='.$data['id'].'"><button class="btn btn-outline-success">Edit</button></a>
                                            <a href="crud.php?deletedID='.$data['id'].'"><button class="btn btn-outline-danger">Delete</button></a>
                                        </td>
                                    </tr>
                                    
                                    ';
                                }
                             
                             ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

        <div class="col-lg-3"></div>
    </div>
</body>
</html>