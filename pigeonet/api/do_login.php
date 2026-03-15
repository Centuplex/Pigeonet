<?php


function do_login($_email, $_password){
    require_once('db.php');

    $email = $conn->real_escape_string($_email);
    $password_clear = $conn->real_escape_string($_password);

    $stmt = $conn->prepare("SELECT * FROM accounts WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows == 1){
        $row = $result->fetch_array(MYSQLI_ASSOC);
        if(password_verify($password_clear, $row['password'])){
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
            header("location: /splash/w");
            
        }
        else{
            echo '<p class="error-text" id="error-text">Email o Password non corrispondenti</p>';
        }
    }
    else
    {
        echo '<p class="error-text" id="error-text">Email o Password non corrispondenti</p>';
    }
    $stmt->close();
    $conn->close();
    exit();





}

?>