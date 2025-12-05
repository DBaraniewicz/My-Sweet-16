<?php
    $sq= "SELECT * FROM users_info WHERE id='$userid'";
    $thisUser= mysqli_fetch_assoc($conn->query($sq));
    
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <div class="card text-center">
        <h2>Trochę o Tobie</h2>
        <div class="avatar-container">
            <img src="<?php echo $thisUser['avatar']; ?>" class="avatar img-circle" alt="Avatar">
        </div>
        <p>
            <strong><?php echo $thisUser['name']; ?></strong> jesteś w tym od
            <strong><?php echo date('F j, Y', strtotime($thisUser['created_at'])); ?></strong>            
        </p>
        <p>
             ostatnio : 
            <strong><?php echo date('F j, Y', strtotime($thisUser['created_at'])); ?></strong>            
        </p>
    </div>
</body>
</html>

