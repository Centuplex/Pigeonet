<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Registrati - Pigeonet</title>
    <link rel="shortcut icon" href="pigeonet/image/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="pigeonet/style/register.css">
</head>

<body>
    <section class="sticky">
        <div class="bubbles">
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
        </div>
    </section>
    <div id="preloader"></div>
    <div class="popup">
        <span>Hai un account?<a class="link" href="/login"> Accedi</a></span>
    </div>
    <div class="container">
        <form action="" method="post">
            <?php set_csrf() ?>
            <div class="credentials-container">
                <span class="header">registrati</span>
                <div class="user-input">
                    <br />
                    <input style="text-transform: capitalize;" type="text" name="name" class="inputText" required />
                    <span class="floating-label">Nome</span>
                </div>
                <br>
                <div class="user-input">
                    <br />
                    <input style="text-transform: capitalize;" type="text" name="surname" class="inputText" required />
                    <span class="floating-label">Cognome</span>
                </div>
                <br>
                <div class="user-input">
                    <br />
                    <input style="text-transform: lowercase;" type="text" name="username" class="inputText" required />
                    <span class="floating-label">Nome utente</span>
                </div>
                <br>
                <div class="user-input">
                    <br />
                    <input type="email" name="email" class="inputText" required />
                    <span class="floating-label">Email</span>
                </div>
                <br>
                <div class="user-input">
                    <br />
                    <input type="password" name="password" class="inputText" required />
                    <span class="floating-label">Password</span>
                </div>
                <br>
                <div class="user-input">
                    <br />
                    <input type="password" name="confirmPassword" class="inputText" required />
                    <span class="floating-label">Conferma password</span>
                </div>
                <br>
                <span class="legal">Proseguendo accetti i <a class="link" href="/terms">Termini e condizioni</a></span>
                <button type="submit" class="button" name="register">Registrati</button>
            </div>
        </form>
    </div>
    <br><br><br>
    <script src="pigeonet/loader.js"></script>
</body>

</html>
<?php
function removeWhitespaceAndSpecialChars($inputString)
{
    // Define the special characters to be removed
    $specialChars = ['@', '!', '+', '?'];

    // Remove whitespaces
    $cleanString = preg_replace('/\s+/', '', $inputString);

    // Remove special characters
    $cleanString = str_replace($specialChars, '', $cleanString);

    return $cleanString;
}
if (!is_csrf_valid()) {
    exit();
}

if (isset($_POST['register'])) {
    if ($_POST["confirmPassword"] == $_POST["password"]) {
        require_once("pigeonet/api/db.php");

        $emailUsed = false;
        $usernameUsed = false;


        $name = $conn->real_escape_string(ucfirst($_POST["name"]));
        $surname = $conn->real_escape_string(ucfirst($_POST["surname"]));
        $username = $conn->real_escape_string(strtolower(removeWhitespaceAndSpecialChars($_POST["username"])));
        $email = $conn->real_escape_string($_POST["email"]);
        $ispremium = "false";
        $password_clear = $conn->real_escape_string($_POST["password"]);

        $password = password_hash($password_clear, PASSWORD_BCRYPT);


        $stmt = $conn->prepare("SELECT username FROM accounts WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $usernameUsed = true;
            $stmt->close();
        }

        $stmt = $conn->prepare("SELECT email FROM accounts WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $emailUsed = true;

            $stmt->close();
        }


        if ($emailUsed == false && $usernameUsed == false) {
            $stmt = $conn->prepare("INSERT INTO accounts (name, surname, username, ispremium, email, password) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $name, $surname, $username, $ispremium, $email, $password);
            $stmt->execute();
            $stmt->close();


            $stmt = $conn->prepare("SELECT * FROM accounts WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 1) {
                $row = $result->fetch_array(MYSQLI_ASSOC);
                session_start();
                $login_token = bin2hex(base64_encode(random_bytes(256) . time()));

                $stmt = $conn->prepare("UPDATE accounts SET login_token = ? WHERE id=?");
                $stmt->bind_param("ss", $login_token, $row['id']);
                $stmt->execute();
                $stmt->close();
                $_SESSION['logged'] = true;
                $_SESSION['id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['surname'] = $row["surname"];
                $_SESSION['ispremium'] = $row["ispremium"];

                setcookie("logged", "true", time() + 60 * 60 * 24 * 365, "/");
                setcookie("id", $login_token, time() + 60 * 60 * 24 * 365, "/");
                $conn->close();
                header("location: /splash/w");

            }




            //$code = generateRandomOTP(6);
            //$stmt = $conn->prepare("UPDATE accounts SET otp = ? WHERE email=?");

            //$stmt->bind_param("ss", $code, $email);
            //$stmt->execute();
            //$stmt->close();
            //$title = "Codice di verifica";

            //$msg = "$code";


            //$headers = [
            //    'From' => 'Palermo <apache@fropity.altervista.org>'
            //];
            //$headers  = 'MIME-Version: 1.0' . "\r\n";
            //$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

            //mail($email, $title, $msg, $headers);

            //header("location: /otp");

        } elseif ($emailUsed == true) {
            echo '<br><p class="error-text" id="error-text">Email già in uso</p><br>';
        } elseif ($usernameUsed == true) {
            echo '<br><p class="error-text" id="error-text">Username già in uso</p><br>';
        } else {
            echo '<br><p class="error-text" id="error-text">Username e Email già in uso</p><br>';
        }
    } else {
        echo '<br><p class="error-text" id="error-text">Password non corrispondenti</p><br>';
    }

}

?>