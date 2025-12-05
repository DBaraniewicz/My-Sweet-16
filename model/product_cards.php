<?php
    $sql= "SELECT COUNT(*) as coming FROM users_info where coming='1'";
    $total_products= mysqli_fetch_assoc($conn->query($sql));

    $sql= "SELECT COUNT(*) as not_coming FROM users_info where coming='0'";
    $total_bought= mysqli_fetch_assoc($conn->query($sql));

    $sql= "SELECT COUNT(*) as undecided FROM users_info where coming='2'";
    $undecided= mysqli_fetch_assoc($conn->query($sql));
?>
<!DOCTYPE html>
<html lang="pl">
<head>
        <meta name="viewport" content="width=device-width, initial-scale=10" >

        <!-- jQuery library -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

        <!-- Latest compiled JavaScript -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
        <link rel="stylesheet" type="text/css" href="../css/product.css">
    </head>
<body>
    <div class="row card-section">
        <div class="col-sm-3">
            <div class="card card-green">
                <h3>Będą</h3>
                <h2><?php echo $total_products['coming']; ?></h2>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card card-yellow">
                <h3>Nie będą</h3>
                <h2><?php echo $total_bought['not_coming']; ?></h2>
            </div>
        </div>

        <div class="col-sm-3">
            <div class="card card-blue">
                <h3>MĘCZYBUŁY<br></h3>
                <h2><?php echo $undecided['undecided']; ?></h2>
            </div>
        </div>

    </div>
</body>
</html>
