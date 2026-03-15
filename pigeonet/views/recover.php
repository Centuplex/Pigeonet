<?php
if (isset($_COOKIE["id"])) {
    require_once('pigeonet/api/db.php');
    $id = $_COOKIE["id"];

    $stmt = $conn->prepare("SELECT * FROM accounts WHERE login_token = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $row = $result->fetch_array(MYSQLI_ASSOC);
        session_start();
        $_SESSION['logged'] = true;
        $_SESSION['id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['surname'] = $row["surname"];
        $_SESSION['ispremium'] = $row["ispremium"];
        $stmt->close();
        header("location: /board");

    } else {
        header("location: /logout");
    }
}



?>
<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Pigeonet - Accedi</title>
    <link rel="shortcut icon" href="pigeonet/image/favicon.png" type="image/x-icon">
    <link rel="manifest" href="manifest.json">
    <link rel="stylesheet" href="pigeonet/style/login.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
</head>

<body>
    <div id="preloader"></div>
    <div class="popup">
        <span>Non hai un account?<a class="link" href="/register"> Crealo</a></span>
    </div>
    <div class="container">
        <br>
        <div style="display: flex;" id="firstStep">
            <?php set_csrf() ?>
            <div class="credentials-container">
                <span class="header">recupera password</span>
                <div class="user-input">
                    <br />
                    <input type="email" name="email" class="inputText" required />
                    <span class="floating-label">Email del tuo account</span>
                </div>
                <br>
                <button type="submit" class="button" name="recover">Continua</button>
            </div>
        </div>
        <form action="" method="post" style="display: none;" id="secondStep">
            <?php set_csrf() ?>
            <div class="credentials-container">
                <span class="header">codice di recupero</span>
                <div class="user-input">
                    <br />
                    <input type="text" name="otp" class="inputText" required />
                    <span class="floating-label">codice a 6 cifre</span>
                </div>
                <br>
                <button type="submit" class="button" name="otp">Verifica</button>
            </div>
        </form>
        <form action="" method="post" style="display: none;" id="thirdStep">
            <?php set_csrf() ?>
            <div class="credentials-container">
                <span class="header">imposta nuova password</span>
                <div class="user-input">
                    <br />
                    <input type="password" name="password" class="inputText" required />
                    <span class="floating-label">Nuova password</span>
                </div>
                <br>
                <div class="user-input">
                    <br />
                    <input type="password" name="repeatPassword" class="inputText" required />
                    <span class="floating-label">Conferma password</span>
                </div>
                <br>
                <button type="submit" class="button" name="reset">Reimposta</button>
            </div>
        </form>
        
    </div>
    <script src="pigeonet/loader.js"></script>
</body>

</html>
<?php
if (!is_csrf_valid()) {
    exit();
}

if (isset($_POST["recover"])) {
    require_once("pigeonet/api/db.php");



    $email = $conn->real_escape_string($_POST["email"]);

    $stmt = $conn->prepare("SELECT email, id FROM accounts WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        
        $id = $row['id'];
        $code = rand(100000,999999);
        $stmt = $conn->prepare("UPDATE accounts SET otp = ? WHERE email=?");

        $stmt->bind_param("ss", $code, $email);
        $stmt->execute();
        $stmt->close();
        $title = "Codice di verifica";

        $msg = "Ecco codice per ripristinare la password: ". $code . " </br></br></br> Se non sei stato tu a richiedere il ripristino della password puoi ignorare questa email.";


        $headers = [
            'From' => 'Pigeonet <apache@pigeonet.it>'
        ];
        $headers = "MIME-Version: 1.0" . "\r\n"; 
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

        mail($email, $title, $msg, $headers);

        $stmt->close();
        echo "<h1>CIACOAOCAC</h1>";
        echo "<script type='text/javascript'>$('#firstStep').hide(); $('#secondStep').show();</script>";

    }else{
        echo "<h1>Account non trovato</h1>";
    }

}


if (isset($_POST["otp"])) {
    require_once("pigeonet/api/db.php");

    $email = $_GET['email'];

    $otp = $conn->real_escape_string($_POST["otp"]);

    $stmt = $conn->prepare("SELECT otp FROM accounts WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $stmt->close();

    }else{
        echo "<h1>Codice OTP non valido</h1>";
    }


}

if (isset($_POST["reset"])) {
    require_once("pigeonet/api/db.php");

    $email = $conn->real_escape_string($_POST["email"]);

    $stmt = $conn->prepare("SELECT email FROM accounts WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $password_clear = $conn->real_escape_string($_POST["password"]);
    
        $password = password_hash($password_clear, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE accounts SET password = ? WHERE email=?");

        $stmt->bind_param("ss", $password, $email);
        header("location: /login");
        $stmt->execute();
        $stmt->close();
        

        $stmt->close();
        $conn->close();

    }else{
        echo "<h1>Impossibile modificare la password</h1>";
    }


}

?>