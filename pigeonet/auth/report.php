<?php
session_start();
if ($_SESSION['logged'] != true){
    header("location: auth/login");
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="manifest" href="manifest.json">
    <script>
    if('serviceWorker' in navigator) {
        navigator.serviceWorker.register('service-worker.js');
    };
    </script>
    <link rel="shortcut icon" href="image/favicon.png" type="image/x-icon">
    <script src="https://code.jquery.com/jquery-3.7.0.slim.js" integrity="sha256-7GO+jepT9gJe9LB4XFf8snVOjX3iYNb0FHYr5LI1N5c=" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" href="../style/global.css">
    <link rel="stylesheet" href="../style/forms.css">
</head>
<body>
    <div id="preloader"></div>
    <ul class="nav nav-fill fixed-bottom">
    <a class="nav-link navigation active" href="../../board">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
        <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5ZM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5 5 5Z"/>
        </svg>
    </a>

    <a class="nav-link navigation" href="../../search">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
        </svg>
    </a>

    <a class="nav-link navigation" href="../../notifications">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-bell" viewBox="0 0 16 16">
            <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z"/>
            <?php
            require_once("auth/db.php");

            $stmt = $conn->prepare("SELECT id, sender, receiver, post_id, calendar FROM notifications WHERE receiver = ? ORDER BY id DESC LIMIT 1");
            $stmt->bind_param("s", $_SESSION["username"]);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                echo '<ellipse style="fill: rgb(228, 53, 53); stroke: rgb(228, 53, 53);" cx="12" cy="3" rx="2" ry="2"></ellipse>';
            }
            
            
            $stmt->close();
            
            
            
            ?>

        </svg>
    </a>
    <a class="nav-link navigation" href="../../<?php echo $_SESSION["username"]?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
        <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>

        </svg>
    </a>
</ul>               
    <div class="container">
        <h1 class="header">segnalazione</h1>
        <form action="" method="post" id="report" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Testo</label>
                <textarea class="form-control" id="text" name="text" rows="5" required></textarea>
                <div class="valid-feedback">Perfetto!</div>
                <div class="invalid-feedback">Inserisci il testo</div>
            </div>
            <div class="submitbuttoncontainer">
                <h1>Nota dello sviluppatore, ancora non funziona, appena ho tempo le implemento</h1>
                <!-- <button type="submit" name="submitbtn" class="btn btn-dark">Segnala</button> -->
            </div>
        </form>
    </div>
    <br><br><br>
<script src="../loader.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
</body>
</html>
<?php
if(isset($_POST["submitbtn"])){
    require_once("db.php");
    $author = $_SESSION["username"];
    $text = $conn->real_escape_string($_POST["text"]);
    $postid = $_GET['id'];
    $ispremium = $_SESSION["ispremium"];
    $type = $conn->real_escape_string($_GET["type"]);
    


    $stmt = $conn->prepare("INSERT INTO reports (postid, author, thetype, report_text, ispremium) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss",$postid, $author, $type, $text, $ispremium);
    $stmt->execute();
    $stmt->close();
    echo '<script>window.location.replace("../style/splash?o=r");</script>';
    
}
?>