<?php
session_start();
if ($_SESSION['logged'] != true) {
    header("location: /login");
}

require_once("pigeonet/api/db.php");
?>
<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Pigeonet - Commenta</title>
    <link rel="shortcut icon" href="../../pigeonet/image/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../pigeonet/style/comments.css">
    <link rel="stylesheet" href="../../pigeonet/style/section.css">
</head>

<body>
    <div id="preloader"></div>
    <div class="navigation">
        <div class="element">
            <a href="javascript:history.back()">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
                    class="bi bi-arrow-left" viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                        d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z" />
                </svg>
            </a>
        </div>
        <span onclick="window.location.replace('/board');">pigeonet</span>
        <div class="element" style="visibility: hidden;"">
            <a href=" ../../<?php echo $_SESSION["username"] ?>">
            <?php
            require("pigeonet/api/print.php");
            echo get_image($_SESSION["username"]);

            ?>
            </a>
        </div>
    </div>
    <br><br><br><br>
    <div class="post-container">
        <?php
        require_once("pigeonet/api/print.php");
        $stmt = $conn->prepare("SELECT id, author, text, ispremium, calendar FROM posts WHERE id= ?");
        $stmt->bind_param("s", $post_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                if ($row["ispremium"] == "true") {
                    display_post_to_comment($row["id"], $row["author"], $row["text"], $row["ispremium"], $row["calendar"]);
                } else {
                    display_post_to_comment($row["id"], $row["author"], $row["text"], $row["ispremium"], $row["calendar"]);
                }
            }
        }

        $stmt->close();
        ?>
    </div>
    
        <div class="post-container">
            <div class="post">
                <div class="topinfo">
                    <?= get_image($_SESSION["username"]) ?>
                    <span class="username"><a>
                            <?= $_SESSION["username"] ?>
                        </a></span>
                    <?= get_premium($_SESSION["username"]) ?>
                </div>
                <form action="" method="post" autocomplete="off" id="comments">
                    <?php set_csrf() ?>
                    
                    <textarea class="new-post-text" name="text" id="text" rows="4" placeholder="Inserisci il commento..." required></textarea>

                    <div class="commands-container">
                        <button type="submit" name="create_comment" class="button">Commenta</button>
                    </div>

                </form>
                <br>
            </div>
        </div>
    <div class="post-container">
        <h2>Commenti</h2>
        <?php
        $stmt = $conn->prepare("SELECT id, postid, author, text, ispremium, calendar FROM comments WHERE postid=? ORDER BY id DESC");
        $stmt->bind_param("s", $post_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                if ($row["ispremium"] == "true") {
                    display_post_to_comment($row["id"], $row["author"], $row["text"], $row["ispremium"], $row["calendar"]);
                } else {
                    display_post_to_comment($row["id"], $row["author"], $row["text"], $row["ispremium"], $row["calendar"]);
                }
            }
        }

        $stmt->close();


        ?>
        <br><br><br>



    </div>
    <script>
        const shareData = {
            text: window.location.href
        };

        const btn = document.getElementById("share");

        btn.addEventListener("click", async () => {
            await navigator.share(shareData);

        });
    </script>
    <script src="../../pigeonet/loader.js"></script>
</body>

</html>
<?php
if (isset($_POST["create_comment"])) {
    require_once("pigeonet/api/print.php");

    $not_receiver = "";

    $postid = $conn->real_escape_string($post_id);
    ;
    $text = htmlspecialchars($_POST["text"]);
    $author = $_SESSION["id"];
    $ispremium = $_SESSION["ispremium"];
    $time = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("INSERT INTO comments (postid, author, text, ispremium, calendar) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $postid, $author, $text, $ispremium, $time);
    $stmt->execute();
    $stmt->close();



    $stmt = $conn->prepare("SELECT author FROM posts WHERE id=? LIMIT 1");
    $stmt->bind_param("s", $postid);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $not_receiver = $row["author"];
        }


    }
    $stmt->close();

    if ($not_receiver != $author) {
        $email = "";
        $stmt = $conn->prepare("SELECT email FROM accounts WHERE username=? LIMIT 1");
        $stmt->bind_param("s", $not_receiver);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $email = $row["email"];
            }


        }
        $stmt->close();

        $stmt = $conn->prepare("INSERT INTO notifications (sender, receiver, post_id, calendar, text) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $author, $not_receiver, $postid, $time, $text);
        $stmt->execute();
        $stmt->close();
        $conn->close();
        $title = "Nuovo commento su un tuo post!";

        $msg = $author . " ha commentato:\r\n\r\n" . $text;


        $headers = [
            'From' => 'palermo <apache@fropity.altervista.org>'
        ];

        mail($email, $title, $msg, $headers);


    }


    echo '<script>window.location.replace("../comments/' . $postid . '");</script>';

}
?>