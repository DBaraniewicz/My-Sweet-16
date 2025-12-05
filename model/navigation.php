<?php
    include('../controller/connection.php');
    $conn= connect();

    $user= $_SESSION['user'];
    $userid= $_SESSION['userid'];
    if(!$_SESSION['userid']){
        header("Location: ../view/login.php");
    }
    
    $sq= "SELECT * FROM users_info WHERE id='$userid'";
    $thisUser= mysqli_fetch_assoc($conn->query($sq));

    $sql= "UPDATE users_info SET last_login_time=current_timestamp() WHERE id='$userid'";
    $conn->query($sql);
    $conn->close();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- jQuery library -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" crossorigin="anonymous">
    
    <!-- Bootstrap JavaScript -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
    <nav class="navbar navbar-inverse navbar-fixed-top">
        <div class="container-fluid">
            <!-- Navbar header with brand and toggle button for mobile view -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="dashboard.php" style="color: #ffce00;">My sweet 16</a>
            </div>

            <!-- Navbar links for desktop and mobile view -->
            <div id="navbar" class="navbar-collapse collapse">
                <ul class="nav navbar-nav">
                    <li><a class="<?php if($currentPage == 'dashboard.php'){echo 'active';} ?>" href="dashboard.php">Dashboard</a></li>                    
                    <li><a class="<?php if($currentPage == 'user.php'){echo 'active';} ?>" href="user.php">Users</a></li>
                    <?php if($thisUser['is_admin'] == 1): ?>
                        <li><a class="<?php if($currentPage == 'customer.php'){echo 'active';} ?>" href="customer.php">Customers</a></li>
                    <?php endif; ?>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="#"><b class="user">Zameldowany  <?php echo $user; ?></b></a></li>
                    <li><a href="logout.php"><button class="btn btn-danger navbar-btn">WYPAD</button></a></li>
                </ul>
            </div>
        </div>
    </nav>
</body>
</html>
