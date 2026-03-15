<?php
session_start();
if ($_SESSION['logged'] != true){
    header("location: /login");
}
?>
<?php
if(isset($_POST['ajax']) && isset($_POST['notification_id'])){
    require_once("pigeonet/api/db.php");
    $not = $_POST['notification_id'];
    $stmt = $conn->prepare("DELETE FROM notifications WHERE id = ?");
    $stmt->bind_param("s", $not);
    $stmt->execute();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Pigeonet - Notifiche</title>
    <link rel="shortcut icon" href="pigeonet/image/favicon.png" type="image/x-icon">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link rel="stylesheet" href="pigeonet/style/notifications.css">
</head>
<body>
    <div id="preloader"></div>          
    <div class="navbar">
        <span>pigeonet</span>
    </div>
    <div class="navigation">
        <div class="element">
            <a href="../../board">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
                <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5ZM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5 5 5Z"/>
                </svg>
            </a>
        </div>
        <div class="element">
            <a href="../../search">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                </svg>
            </a>
        </div>
        <div class="element">
            <a href="../../notifications">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-bell" viewBox="0 0 16 16">
                    <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z"/>
                </svg>
            </a>
        </div>
        <div class="element">
            <a href="../../<?php echo $_SESSION["username"]?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                </svg>
            </a>
        </div>
    </div>         
    <br><br><br>
    <div class="post-container">
    <?php
            require_once("pigeonet/api/db.php");
            require_once("pigeonet/api/print.php");

            $stmt = $conn->prepare("SELECT id, sender, receiver, post_id, calendar, text FROM notifications WHERE receiver = ? ORDER BY id DESC LIMIT 50");
            $stmt->bind_param("s", $_SESSION["username"]);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo
                    '<div class="post notification" data-content_id="'. $row["post_id"] .'" data-not_id="'. $row["id"] .'">
                            <div class="topinfo">
                                '.get_image($row["sender"]).'
                                <span class="username"><a href="/'. $row["sender"] .'">'. $row["sender"] .'</a></span>
                                '. get_premium($row["sender"]).'
                                <span class="distance">'. time_elapsed_string($row["calendar"]) .'</span>
                            </div>
                            <p class="text"><b>Ha commentato il tuo post:</a></b></p>
                            <p class="text">'. $row["text"] .'</p>
                            <hr>
                    </div>';
                }
            }else{
                echo '<span style="text-align:center; color: rgb(121, 121, 121); font-size:12px;">Nessuna notifica</span>';
            }
            
            
            $stmt->close();
            
            
            
    ?>

    </div>
    <br><br><br>
<script>
$(document).on('click', '.notification', function(){
    var content_id = $(this).data('content_id');
    var not_id = $(this).data('not_id');
    $.ajax({
        method: 'post',
        data: {
            ajax: 1,
            notification_id: not_id
        },
        success: function(res){
            window.location.href = '/comments/' + content_id;
        }
    });
    
});
</script>
<script src="pigeonet/loader.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
</body>
</html>