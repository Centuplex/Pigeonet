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
    <title>Pigeonet - Profilo</title>
    <link rel="shortcut icon" href="pigeonet/image/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="pigeonet/style/profile.css">
</head>

<body>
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
    <br><br><br>
    <div class="container">
        <div class="master-container">
            <div class="image-container">
                <?php
                require_once("pigeonet/api/db.php");
                $stmt = $conn->prepare("SELECT profilePic FROM accounts WHERE username=?");
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        if ($row["profilePic"] != "") {
                            echo '<img class="profile-picture" src="pigeonet/' . $row["profilePic"] . '">';
                        } else {
                            echo '
                                    <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                    <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                                    </svg>';
                        }

                    }
                }
                $stmt->close();
                ?>
            </div>

            <div class="details-container">


                <?php
                $USERNAME = "";
                $exist = false;
                $stmt = $conn->prepare("SELECT username, name, surname, ispremium FROM accounts WHERE username=?");
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $exist = true;
                    while ($row = $result->fetch_assoc()) {
                        $USERNAME = $row["username"];
                        echo '<span class="name-p">' . $row["name"] . " " . $row["surname"] . '</span>';

                        if ($row["ispremium"] == "true") {
                            echo '<span class="username-p">@' . $username . ' <img class="premium" src="pigeonet/image/premium.png" alt="Premium" style="width:25px; height: 25;"></span>';
                        } else {
                            echo '<h1 class="username-p">@' . $username . '</h1>';
                        }



                    }
                } else {
                    echo '<h3>Utente non trovato!</h3>';
                }
                $stmt->close();
                ?>

                </br></br><br>
            </div>

        </div>

    </div>

    <?php
    $stmt = $conn->prepare("SELECT follower_number, post_number, follows FROM accounts WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $follower_number = $row["follower_number"];
            $post_number = $row["post_number"];

            echo '<br>
                <div style="width:100% !important; display:flex; justify-content: space-around; align-items:center;">
                    <span class="followers"><img class="icon" src="pigeonet/image/user.svg" style="width: 15px">' . $follower_number . '</span>';

            if ($_SESSION["username"] != $username) {
                $follow_user_id = "";
                $follows = [];

                $stmt = $conn->prepare("SELECT follows FROM accounts WHERE username = ?");
                $stmt->bind_param("s", $_SESSION["username"]);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $follows = unserialize($row["follows"]);
                    if (!is_array($follows)) {
                        // If $follows is not an array, initialize it as an empty array
                        $follows = [];
                    }
                }
                $stmt->close();

                $stmt = $conn->prepare("SELECT id FROM accounts WHERE username = ?");
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $follow_user_id = $row["id"];
                }
                $stmt->close();



                if (in_array($follow_user_id, $follows)) {
                    echo '<a class="button resprise disabled" href="/unfollow/' . $username . '"> Non Seguire</a>';
                } else {
                    echo '<a class="button resprise" href="/follow/' . $username . '">Segui</a>';
                }
            }

            echo '<span class="followers"><img class="icon" src="pigeonet/image/pencil.svg" style="width: 15px">' . $post_number . '</span>
                    </div>
                    <br><br>
                ';

            if ($USERNAME == $_SESSION["username"]) {
                echo '<div class="edit-btn">';
                echo '  <a class="button" href="/settings">Modifica profilo</a>';
                echo '</div>';
            }
        }
    }
    ?>

    <div class="post-container">
        <?php
        if ($exist == true) {

            require_once("pigeonet/api/db.php");
            require_once("pigeonet/api/print.php");
            $idfromusername = get_id_from_username($username);

            $stmt = $conn->prepare("SELECT id, author, text, ispremium, calendar FROM posts WHERE author=? ORDER BY id DESC");

            $stmt->bind_param("s", $idfromusername);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                // output data of each row
                while ($row = $result->fetch_assoc()) {
                    if ($row["ispremium"] == "true") {
                        display($row["id"], $row["author"], $row["text"], $row["ispremium"], $row["calendar"]);
                    } else {
                        display($row["id"], $row["author"], $row["text"], $row["ispremium"], $row["calendar"]);
                    }
                }
            } else {
                echo '<span style="text-align:center; color: rgb(121, 121, 121); font-size:12px;">Ancora nessun post...</span>';
            }
            $stmt->close();
        }

        ?>
    </div>



    <br><br><br><br><br><br><br>
    </div>
    <script src="pigeonet/loader.js"></script>
</body>

</html>