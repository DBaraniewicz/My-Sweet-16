<?php
session_start();

$currentPage = 'dashboard.php';
include "navigation.php";
include "connection.php";

// Ustawienie daty dla filtrowania produktów
$date = date('Y-m-d', strtotime('-7 days'));
$conn = connect();

$sql = "SELECT * FROM products WHERE updated_at > ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $date);
$stmt->execute();
$prod = $stmt->get_result();

$id = $_SESSION['userid'];
$sql2 = "SELECT * FROM users_info WHERE id = ? LIMIT 1";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("i", $id);
$stmt2->execute();
$res2 = $stmt2->get_result()->fetch_assoc();

if (isset($_POST['submit'])) {        
    // Pobranie wartości dla `notifications` i `active`
    $notifications = isset($_POST['notifications']) ? $_POST['notifications'] : 0;
    $active = $notifications ? 1 : 0;  

    // Aktualizacja danych użytkownika
    $sql = "UPDATE users_info SET coming = ?, is_active = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $notifications, $active, $id);
    $stmt->execute();
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    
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
    <div class="container">
        
        <div class="row">
            <div class="col-md-8">


                            <!-- HAkER -->
                            <?php if ( $res2['is_active'] == 3): ?>
                <div class="card">
                    <h2>Wspaniale HAkERZE</h2>
                    <div class="table-responsive">
                        <p>Udało się, to fajnie. A teraz to co tygryski lubią najbardziej: NAGRODA.
                            W celu pewności, że tu się znalazłeś/aś zmień hasło aby nikt inny nie przeczytał tego.
                            Teraz wyślij mi SMS z hasłem: KRÓL NARZEKANIA.
                            Nagroda to niespodzianka!
                        </p>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Informacje o wydarzeniu -->
                <?php if ( $res2['is_active'] == 1 || $res2['is_active'] == 2): ?>
                <div class="card">
                    <h2>Informacje o wydarzeniu</h2>
                    <div class="table-responsive">
                        <p>Dariusz Baraniewicz uprzejmie informuje i zaprasza na wydarzenie, jakim jest <strong>PIWKO</strong> z okazji... w sumie z kilku okazji:</p>
                        <ul>
                            <li>Moje urodziny (tak, mam urodziny 11 listopada).</li>
                            <li>Roczek mojej firmy "Quanta Morph".</li>
                            <li>Rocznica śmierci mojej babci.</li>
                        </ul>
                        <p>Wydarzenie odbędzie się w <strong>Hearts Pub</strong>, który znajduje się pod adresem:</p>
                        <p>
                            ul. Pszczyńska 29, Gliwice, Poland, 44-100
                            (<a href="https://www.google.com/maps/place/ul.+Pszczyńska+29,+Gliwice,+Poland" target="_blank">Zobacz na mapie Google</a>)
                        </p>
                        <p>Data: <strong>10 listopada 2024</strong>, godzina: <strong>19:30</strong> ( można się spóźnić :) )</p>
                        <p>Telefon kontaktowy do mnie w celu wyjaśnienia niejasności: <strong>533 882 888</strong></p>
                        <p></p>
                    </div>
                </div>
                <?php endif; ?>    
                <!-- Sekcja "Czasomierz" dla uczestników wydarzenia -->
                <?php if (isset($res2['is_active']) && $res2['is_active'] == 1): ?>
                <div class="card-countdown">
                    <h2>Wielkie DZIĘKUJĘ :*</h2>
                    <div class="table-responsive">
                        <p>Dziękuję za to, że przyjdziesz. To miło z Twojej strony. Napijemy się "piwka" i zjemy ciacho.</p>
                        
                        <div class="card-countdown">
                            <h2>Czasomierz do wydarzenia</h2>
                            <p id="countdown"></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                               <!-- Sekcja "Czasomierz" dla uczestników wydarzenia -->
                               <?php if (isset($res2['is_active']) && $res2['is_active'] == 0): ?>

                        <div class="card-countdown">
                            <h2>Czasomierz do wydarzenia</h2>
                         <p id="countdown"></p>
                        </div>
                <?php endif; ?>

                <!-- Sekcja z modalem dla pytania -->
                <?php if (isset($res2['is_active']) && $res2['is_active'] == 2): ?>
                <div class="card_q">
                    <h2>Istotne pytanie</h2>
                    <label>Tylko raz możesz odpowiedzieć.</label><br>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#updateInfo">
                        Zaktualizuj informacje
                    </button>
                    <div class="modal fade" id="updateInfo" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <h2 class="modal-title" id="exampleModalScrollableTitle">Użytkownik: <?php echo htmlspecialchars($res2['name']); ?></h2>
                                </div>
                                <div class="modal-body">
                                    <form method="POST" action="dashboard.php">
                                        <div class="form-group">
                                            <label>Czy zjawisz się na wydarzeniu?</label><br>
                                            <label>Tylko raz możesz odpowiedzieć.</label><br>
                                            <label>
                                                <input type="radio" name="notifications" value="1" required> Tak
                                            </label>
                                            <label>
                                                <input type="radio" name="notifications" value="0"> Nie
                                            </label>
                                        </div>
                                        <button type="submit" name="submit" class="btn btn-success">Zaktualizuj</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>\
                <?php 
                if ( $res2['is_active'] == 1 || $res2['is_active'] == 2){
                include('product_cards.php'); 
                }?>
            </div>
            <div class="col-md-4">
                <?php include('side_info.php'); ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include('footer.php'); ?>
</body>
<script>

const targetDate = new Date("2024-11-11T00:00:00").getTime();

function updateCountdown() {
    const now = new Date().getTime(); 
    const timeRemaining = targetDate - now;     
    const days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
    const hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);
    document.getElementById("countdown").innerHTML = 
        `${days} dni ${hours} godziny ${minutes} minuty ${seconds} sekundy`;
    if (timeRemaining < 0) {
        clearInterval(countdownInterval);
        document.getElementById("countdown").innerHTML = "Wydarzenie już się rozpoczęło!";
    }
}
const countdownInterval = setInterval(updateCountdown, 1000);
</script>
</html>
