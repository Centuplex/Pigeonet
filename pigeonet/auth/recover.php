<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="manifest" href="../manifest.json">
    <script>
    if('serviceWorker' in navigator) {
        navigator.serviceWorker.register('../service-worker.js');
    };
    </script>
    <link rel="shortcut icon" href="../image/favicon.png" type="image/x-icon">
    <script src="https://code.jquery.com/jquery-3.7.0.slim.js" integrity="sha256-7GO+jepT9gJe9LB4XFf8snVOjX3iYNb0FHYr5LI1N5c=" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" href="../style/global.css">
    <link rel="stylesheet" href="../style/forms.css">
</head>
<body>
    <div class="container">
        <div id="recover-password" class="recover-password">
            <h1 class="header">recupera password</h1><br>
            <h5 class="modal-title" id="exampleModalLabel" style="text-align:center;">Ti invieremo una email contenente tutte le istruzioni per recuperare la password</h5><br>
            <form action="" method="post" id="login" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" aria-describedby="email" required>
                    <div class="valid-feedback">Perfetto!</div>
                    <div class="invalid-feedback">Inserisci la tua email</div>
                </div>
                <div class="submitbuttoncontainer">
                    <button type="submit" name="submitbtn" class="btn btn-dark">Recupera</button>
                </div>
            </form>
        </div>
        <div class="input-password">
            <h1 class="header">nuova password</h1><br>
            <h5 class="modal-title" id="exampleModalLabel" style="text-align:center;">Inserisci la tua nuova password</h5><br>
            <form action="" method="post" id="changepwd" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Nuova Password</label>
                    <input type="password" class="form-control" id="password" name="password" aria-describedby="password" required>
                    <div class="valid-feedback">Perfetto!</div>
                    <div class="invalid-feedback">Inserisci la tua nuova password</div>
                </div>
                <div class="submitbuttoncontainer">
                    <button type="submit" name="submitbtnchange" class="btn btn-dark">Cambia</button>
                </div>  
        </div>
    </div>
<?php
session_start();
require_once("db.php"); 
if($_GET["option"] == "password"){
    echo '<script>$("#recover-password").hide(); $("#input-password").show();</script>';    
}



 
if(isset($_POST['submitbtn'])) {
    $email = $conn->real_escape_string($_POST["email"]); 

    $object = "Recupera la tua password";
    $body = "Clicca sul link per reimpostare la tua password: <a>https://fropity.altervista.org/auth/recover?option=password&user=" . $email . "</a>";



    mail($email, $object, $body);

}

if(isset($_POST["submitbtnchange"])){

    $newPassword = password_hash($_POST["password"], PASSWORD_BCRYPT);

    $newUsername = $conn->real_escape_string($_POST["newUsername"]);
    $stmt = $conn->prepare("UPDATE accounts SET password = ? WHERE email=?");
    $stmt->bind_param("ss", $newPassword, $conn->real_escape_string($_GET["user"]));
    $stmt->execute();
    $stmt->close();
}



?>
</body>
</html>


