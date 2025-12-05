<?php
    session_start();

    $currentPage = 'user.php';
    
    include "navigation.php";

    $m='';
    $conn=connect();

    $id= $_SESSION['userid'];
    if(isset($_POST['submit'])){
        // if($thisUser['password']==$_POST['pass']){
        //     $sq= "UPDATE users_info SET ";
        //     if(isset($_POST['uname'])){
        //         $uName= $_POST['uname'];
        $uname = mysqli_real_escape_string($conn, $_POST['uname']);
        $passInput = $_POST['pass'];
        if (isset($thisUser['password']) && password_verify($passInput, $thisUser['password'])){
            $sq= "UPDATE users_info SET ";
            
           
            if(isset($_POST['email'])){
                $uEmail= $_POST['email'];
                if($uName!= $thisUser['email']){
                    $sq .= "email = '$uEmail',";
                }
            }
            if(isset($_FILES['uavtr'])){
                $tmpName= $_FILES['uavtr']['tmp_name'];
                $uAvtr= $_FILES['uavtr']['name'];
                $size= $_FILES['uavtr']['size'];
                if(isset($uAvtr) &&  $uAvtr!=''){
                    if($size<5000000){
                        $format= explode('.', $uAvtr);
                        $actualName= strtolower($format[0]);
                        $actualFormat= strtolower($format[1]);
                        $allowedFormat= ['jpeg', 'jpg', 'png', 'gif'];
                        $location = 'Users/'.$actualName.'.'.$actualFormat;
                        if($actualFormat=='jpg'||$actualFormat=='jpeg'){
                            $img= imagecreatefromjpeg($tmpName);
                            $resizedImage= imagescale($img, 300,200);
                            imagejpeg($resizedImage,$location,-1);
                        } elseif($actualFormat=='png'){
                            $img= imagecreatefrompng($tmpName);
                            $resizedImage= imagescale($img, 300,200);
                            imagepng($resizedImage,$location,-1);
                        } elseif($actualFormat=='gif'){
                            $img= imagecreatefromgif($tmpName);
                            $resizedImage= imagescale($img, 300,200);
                            imagegif($resizedImage,$location,-1);
                        }
                        $sq .="avatar='$location',";
                    } else{
                    $m= "Image size should be less than 5MB";
                    }
                }
            }
            if(isset($_POST['npass']) && isset($_POST['cpass']) && $_POST['npass'] != '' && $_POST['npass'] === $_POST['cpass']){
                $newpass = $_POST['npass'];
                // Hash the new password before storing
                $newHash = password_hash($newpass, PASSWORD_DEFAULT);
                $newHash = mysqli_real_escape_string($conn, $newHash);
                $sq .= "password='$newHash',";
            }
            $sq= substr($sq, 0,-1);
            $sq .=" WHERE id='$id'";
            $conn->query($sq);
            $m= 'Users Information Successfully Updated!';
        } else{
            $m= "Credentials mismatch!";
        }
    }
    $sql= "SELECT * from users_info";
    $res= $conn->query($sql);

    $sql2= "SELECT * from users_info WHERE id=$id limit 1";
        $res2= mysqli_fetch_assoc($conn->query($sql2));

        $img= $res2['avatar'];
?>
<!DOCTYPE html>
<html lang="pl">
<head>    
    <style>       
        .btn-update {
            background-color: #ff0000;
            color: #ffffff;
            font-size: 18px;
            font-weight: bold;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            margin-bottom: 20px;
            animation: blink 1s infinite alternate;
        }
   
        @keyframes blink {
            from { background-color: #ff0000; }
            to { background-color: #ff4c4c; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-8 leftcolumn">                
                <div class="card">
                    <div class="text-center">                       
                        <button type="button" class="btn btn-update" data-toggle="modal" data-target="#updateInfo">
                            Zaktualizuj siebie
                        </button>
                        <h4 style="color: green"><?php echo $m; ?></h4>    
                        <div class="modal fade" id="updateInfo" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        <h2 class="modal-title" id="exampleModalScrollableTitle"><?php echo $thisUser['name']; ?></h2>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST" action="user.php" enctype="multipart/form-data">
                                            <div class="form-group">
                                                <label for="uname">User Name</label>
                                                <input name="uname" type="text" class="form-control" id="uname" value="<?php echo $thisUser['name']; ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="email">Email</label>
                                                <input name="email" type="email" class="form-control" id="email" value="<?php echo $thisUser['email']; ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="uavtr">User Avatar</label>
                                                <input name="uavtr" type="file" class="form-control-file" id="uavtr">
                                            </div>
                                            <div class="form-group">
                                                <label for="pass">Password</label>
                                                <input name="pass" type="password" class="form-control" id="pass" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="npass">New Password</label>
                                                <input name="npass" type="password" class="form-control" id="npass">
                                            </div>
                                            <div class="form-group">
                                                <label for="cpass">Confirm New Password</label>
                                                <input name="cpass" type="password" class="form-control" id="cpass">
                                            </div>
                                            <button type="submit" name="submit" class="btn btn-success">Change</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row" style="padding: 50px;">
            <div class="leftcolumn">

                <div class="pt-20 pl-20">
                    <div class="col-sm-12" style="background-color: white; border: solid rgb(0, 162, 255);">
                        <div class="text-center">
                            <h1 style="color:#130553;"> Takie tam detale</h1>
                        </div>
                        <div class="row p-20" >
                            <div class="row col-sm-6">
                                <div class="col-sm-6 p-20 pull-left" >
                                    <img src="<?php echo $img; ?>" height="250" width="250">
                                </div>
                            </div>
                            <div class="row col-sm-6">
                                <h4 class="pull-left col-sm-6">Name:</h4>
                                <div class="col-sm-6">
                                    <h4  class="pull-left" style="color: black;"><?php echo ucwords($res2['name']) ?></h4>
                                </div>
                            </div>
                            <div class="row col-sm-6">
                                <h4 class="pull-left col-sm-6">Email:</h4>
                                <div class="col-sm-6">
                                    <h4  class="pull-left" style="color: black;"><?php echo $res2['email']?></h4>
                                </div>
                            </div>
                            <div class="row col-sm-6">
                                <h4 class="pull-left col-sm-6">Status:</h4>
                                <div class="col-sm-6">
                                    <h4  class="pull-left" style="color: black;">
                                                                      <?php 
                                            if($res2['is_active']=='1'){
                                                $active= "Przyjdziesz. SUUPER :)";
                                            }elseif($res2['is_active']=='0'){
                                                $active= "WTF SERIO?";
                                            }else{
                                                $active= "NO ILE MOŻNA?";
                                            }
                                            echo $active;
                                        ?>
                                    </h4>
                                </div>
                            </div>
                            <div class="row col-sm-6">
                                <h4 class="pull-left col-sm-6">Position:</h4>
                                <div class="col-sm-6">
                                    <h4  class="pull-left" style="color: black;">
                                        <?php 
                                            if($res2['is_admin']=='1'){
                                                $postion= "Admin";
                                            } else{
                                                $postion= "Zaproszony przybysz";
                                            }
                                            echo $postion;
                                        ?>
                                    </h4>
                                </div>
                            </div>
                            <div class="row  col-sm-6">
                                <h4 class="pull-left col-sm-6">Zameldowany:</h4>
                                <div class="col-sm-6">
                                    <h4  class="pull-left" style="color: black;"><?php echo date("F j, Y",strtotime(str_replace('-','/', $res2['created_at'])))?></h4>
                                </div>
                            </div>
                            <div class="row col-sm-6">
                                <h4 class="pull-left col-sm-6">Ostatnio tutaj:</h4>
                                <div class="col-sm-6">
                                    <h4  class="pull-left" style="color: black;"><?php echo date("Y-m-d h:i:s",strtotime($res2['last_login_time']))?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          
        </div>
                    
                    <?php if($thisUser['is_admin'] == 1): ?>
                        <!-- Tabela użytkowników -->
                        <div class="table-container">
                            <h1>Users Table</h1>
                            <div class="table-responsive">
                                <table class="table table-dark table-striped" id="table">
                                    <thead>
                                        <tr>
                                            <th>User</th>
                                            <th>Email</th>
                                            <th>Is Active</th>
                                            <th>Last Login Time</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if(mysqli_num_rows($res) > 0) {
                                            while ($row = mysqli_fetch_assoc($res)) {
                                                echo '<tr>';
                                                echo '<td>'. $row['name'] .'</td>';
                                                echo '<td>'. $row['email'] .'</td>';
                                                echo '<td>' . ($row['is_active'] == '1' ? "Active" : "Inactive") . '</td>';
                                                echo '<td>'. date("Y-m-d h:i:sa", strtotime($row['last_login_time'])) .'</td>';
                                                echo "<td><a href='viewUser.php?id=".$row['id']."' class='btn btn-success btn-sm'><span class='glyphicon glyphicon-eye-open'></span> View</a></td>";
                                                echo '</tr>';
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Side Information -->
            <div class="col-md-4 rightcolumn">
                <?php include('side_info.php'); ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include('footer.php'); ?>
</body>
</html>
