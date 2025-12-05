<?php
    session_start();
    $_SESSION['user']='';
    $_SESSION['userid']='';
    include "../controller/connection.php";
    $conn= connect();
    $m= '';
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    if(isset($_POST['submit'])){
        $uname = mysqli_real_escape_string($conn, $_POST['uname']);
        $passInput = $_POST['password'];

        // Fetch user by username using prepared statement to avoid SQL injection
        $stmt = $conn->prepare("SELECT id, name, password FROM users_info WHERE u_name = ? LIMIT 1");
        $stmt->bind_param('s', $uname);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
            $user = $res->fetch_assoc();
            if (isset($user['password']) && password_verify($passInput, $user['password'])) {
                $id = $user['id'];
                $upd = $conn->prepare("UPDATE users_info SET last_login_time = current_timestamp() WHERE id = ?");
                $upd->bind_param('i', $id);
                $upd->execute();
                $_SESSION['user'] = $user['name'];
                $_SESSION['userid'] = $user['id'];
                header('Location: ../model/dashboard.php');
                exit();
            } else {
                $m = 'User name or password is not matched!';
            }
        } else {
            $m = 'User name or password is not matched!';
        }
    }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/login.css">
    <title>Login</title>
    <link rel="stylesheet" type="text/css" href="../css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <!-- Możesz dodać logo tutaj, np.: <img src="logo.png" alt="Logo"> -->
        </div>
        <form method="POST" enctype="multipart/form-data">
            <div class="content">
                <h2>THE SECRET</h2>
                <h2><span>is out there</span></h2>
                <hr>
                <div class="forms">
                    <p style="color: red; padding: 10px;">
                        <?php if($m != '') echo $m; ?>
                    </p>
                    <div class="user-input">
                        <input name="uname" type="text" class="form-control" placeholder="Login" id="name" required/>
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="pass-input">
                        <input name="password" type="password" class="form-control" placeholder="Hasło" id="my-password" required />
                        <span class="eye" onclick="myFunction()">
                            <i id="hide-1" class="fas fa-eye-slash"></i>
                            <i id="hide-2" class="fas fa-eye" style="display: none;"></i>
                        </span>
                    </div>
                </div>
                <button class="login-btn" type="submit" name="submit">Sign In</button>
            </div>
        </form>
    </div>
    <script src="https://kit.fontawesome.com/c0078485ae.js" crossorigin="anonymous"></script>
    <script>
        function myFunction() {
            var x = document.getElementById("my-password");
            var hide1 = document.getElementById("hide-1");
            var hide2 = document.getElementById("hide-2");
            if (x.type === "password") {
                x.type = "text";
                hide1.style.display = "none";
                hide2.style.display = "block";
            } else {
                x.type = "password";
                hide1.style.display = "block";
                hide2.style.display = "none";
            }
        }
    </script>
</body>
</html>
