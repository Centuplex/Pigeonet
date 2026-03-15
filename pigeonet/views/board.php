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
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Pigeonet - Board</title>
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('../service-worker.js');
        };
    </script>
    <link rel="shortcut icon" href="pigeonet/image/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../pigeonet/style/section.css">
    <link rel="stylesheet" href="../../pigeonet/style/new.css">
</head>

<body>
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
        <a class="selected" href="/board">Seguiti</a>
        <a class="unselected" href="/discovery">Scopri</a>
    </div>
    <br><br>


    <div class="post-container">

        <div class="post">
            <div class="topinfo">
                <?= get_image($_SESSION["username"]) ?>
                <span class="username"><a>
                        <?= $_SESSION["username"] ?>
                    </a></span>
                <?= get_premium($_SESSION["username"]) ?>
            </div>
            <form action="" method="post" autocomplete="off">
                <?php set_csrf() ?>
                <?php
                if (isset($_POST["newPost"])) {
                    if (!is_csrf_valid()) {
                        exit();
                    }

                    require_once("pigeonet/api/do_post.php");

                    if ($_POST["text"] != "") {
                        do_post($_POST["text"]);
                    }

                } ?>

                <textarea name="text" class="new-post-text" placeholder="Condividi un pensiero..." rows="5"
                    required></textarea>

                <div class="commands-container">
                    <button type="submit" name="newPost" class="button">Pubblica</button>
                </div>

            </form>
            <br>

        </div>
        <br>

        <?php
        require_once("pigeonet/api/db.php");
        require_once("pigeonet/api/print.php");

        $count = 1;
        $followed = get_follows($_SESSION["username"]);

        // Create a comma-separated string of placeholders for the SQL query
        $followedPlaceholders = implode(",", array_fill(0, count($followed), "?"));

        $stmt = $conn->prepare("SELECT id, author, text, score, ispremium, calendar FROM posts WHERE author IN ($followedPlaceholders) ORDER BY id DESC LIMIT 250");

        // Bind parameters for the followed authors
        $stmt->bind_param(str_repeat("s", count($followed)), ...$followed);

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