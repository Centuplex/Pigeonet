<?php
session_start();
if ($_SESSION['logged'] != true) {
    header("location: /login");
}
?>
<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Board - Pigeonet</title>
    <link rel="stylesheet" href="pigeonet/style/board.css">
    <link rel="shortcut icon" href="pigeonet/image/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../pigeonet/style/section.css">
    <link rel="stylesheet" href="../../pigeonet/style/new.css">
</head>

<body>
    <div id="preloader"></div>
    <div class="navigation">
        <div class="element">
            <a href="../../search">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-search"
                    viewBox="0 0 16 16">
                    <path
                        d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                </svg>
            </a>
        </div>
        <span onclick="window.location.replace('/board');">pigeonet</span>
        <div class="element">
            <a href="../../<?php echo $_SESSION["username"] ?>">
                <?php
                require("pigeonet/api/print.php");
                echo get_image($_SESSION["username"]);

                ?>
            </a>
        </div>
    </div>
    <br><br><br><br>
    <div class="operation">
        <a class="unselected" href="/board">Seguiti</a>
        <a class="selected" href="/discovery">Scopri</a>
    </div>
    <br><br>

    
    <div class="post-container">
        <br>

        <?php
        require_once("pigeonet/api/db.php");
        require_once("pigeonet/api/print.php");


        $count = 1;
        $stmt = $conn->prepare("SELECT id, author, text, score, ispremium, calendar FROM posts ORDER BY id DESC LIMIT 250");
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                display($row["id"], $row["author"], $row["text"], $row["ispremium"], $row["calendar"]);
                if ($count == 10) {
                    //display_ads();
                    $count = 0;
                }


                $count++;
            }
        } else {
            echo '<span style="text-align:center; color: rgb(121, 121, 121); font-size:12px;">Ancora nessun post...</span>';
        }

        $stmt->close();
        $conn->close();

        ?>
    </div> 
    <br><br><br>
    <script src="pigeonet/loader.js"></script>
</body>

</html>