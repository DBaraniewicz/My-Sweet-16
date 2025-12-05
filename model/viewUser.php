<?php
    session_start();

    $currentPage = 'user.php';
    
    $conn= connect();

    if(isset($_GET['id'])){
        $id= $_GET['id'];

        $sql= "SELECT * from users_info WHERE id=$id limit 1";
        $res= mysqli_fetch_assoc($conn->query($sql));

        $img= $res['avatar'];
    }

?>
<html>

        <div class="row" style="padding: 50px;">
            <div class="leftcolumn">

                <div class="pt-20 pl-20">
                    <div class="col-sm-12" style="background-color: white; border: solid rgb(0, 162, 255);">
                        <div class="text-center">
                            <h1 style="color:#130553;"> O Tobie TECZKA</h1>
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
                                    <h4  class="pull-left" style="color: black;"><?php echo ucwords($res['name']) ?></h4>
                                </div>
                            </div>
                            <div class="row col-sm-6">
                                <h4 class="pull-left col-sm-6">Email:</h4>
                                <div class="col-sm-6">
                                    <h4  class="pull-left" style="color: black;"><?php echo $res['email']?></h4>
                                </div>
                            </div>
                            <div class="row col-sm-6">
                                <h4 class="pull-left col-sm-6">Status:</h4>
                                <div class="col-sm-6">
                                    <h4  class="pull-left" style="color: black;">
                                        <?php 
                                            if($res['is_active']=='1'){
                                                $active= "Przyjdziesz SUUPER :)";
                                            }elseif($res['is_active']=='0'){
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
                                            if($res['is_admin']=='1'){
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
                                    <h4  class="pull-left" style="color: black;"><?php echo date("F j, Y",strtotime(str_replace('-','/', $res['created_at'])))?></h4>
                                </div>
                            </div>
                            <div class="row col-sm-6">
                                <h4 class="pull-left col-sm-6">Ostatnio tutaj:</h4>
                                <div class="col-sm-6">
                                    <h4  class="pull-left" style="color: black;"><?php echo date("Y-m-d h:i:sa",strtotime($res['last_login_time']))?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          
        </div>
    ?>
   
</html>