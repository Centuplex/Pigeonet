<?php



function time_elapsed_string($datetime, $full = false)
{
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    // Set the maximum time to a week
    if ($diff->days > 7) {
        $diff->w = floor($diff->days / 7);
        $diff->d = $diff->days % 7;
    }

    $string = array(
        'w' => 'sett',
        'd' => 'g',
        'h' => 'h',
        'i' => 'm',
        's' => 's',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? '' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full)
        $string = array_slice($string, 0, 1);
    return $string ? implode(',', $string) . '' : 'adesso';
}

function makeLinks($str, $target = '_blank')
{
    if ($target) {
        $target = ' target="' . $target . '"';
    } else {
        $target = '';
    }

    $str = preg_replace('@((https?://)?([-\w]+\.[-\w\.]+)+\w(:\d+)?(/([-\w/_\.~]*(\?\S+)?)?)*)@', '<a style="color: #45b6f7; !important" href="$1" ' . $target . '>$1</a>', $str);

    $str = preg_replace('/<a\s[^>]*href\s*=\s*"((?!https?:\/\/)[^"]*)"[^>]*>/i', '<a style="color: #45b6f7; !important" href="http://$1" ' . $target . '>', $str);
    return $str;
}


function get_follows($username) {
    $follows = [];
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "my_fropity";

    $conn = new mysqli($host, $user, $password, $db);

    $stmt = $conn->prepare("SELECT follows FROM accounts WHERE username = ?");
    $stmt->bind_param("s", $username);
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
    $conn->close();
    return $follows;
}



function get_image($username)
{
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "my_fropity";

    $conn = new mysqli($host, $user, $password, $db);

    $stmt = $conn->prepare("SELECT profilePic FROM accounts WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if ($row["profilePic"] != "") {
                return '<img src="../pigeonet/' . $row["profilePic"] . '" class="pic rounded-circle">';
            } else {
                return '
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                </svg>';
            }

        }
    }
    $stmt->close();
    $conn->close();
}


function get_image_comment($username)
{
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "my_fropity";

    $conn = new mysqli($host, $user, $password, $db);

    $stmt = $conn->prepare("SELECT profilePic FROM accounts WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if ($row["profilePic"] != "") {
                return '<img src="../../pigeonet/' . $row["profilePic"] . '" class="pic rounded-circle">';
            } else {
                return '
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                </svg>';
            }

        }
    }
    $stmt->close();
    $conn->close();
}




function get_image_path($username)
{
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "my_fropity";

    $conn = new mysqli($host, $user, $password, $db);

    $stmt = $conn->prepare("SELECT profilePic FROM accounts WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if ($row["profilePic"] != "") {
                return $row["profilePic"];
            } else {
                return 'pigeonet/image/user.svg';
            }

        }
    }
    $stmt->close();
    $conn->close();
}


function get_premium($username)
{
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "my_fropity";

    $conn = new mysqli($host, $user, $password, $db);

    $stmt = $conn->prepare("SELECT ispremium FROM accounts WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if ($row["ispremium"] == "true") {
                return '<img src="../pigeonet/image/premium.png" alt="immagine" class="premium">';
            }

        }
    }
    $stmt->close();
    $conn->close();
}

function get_premium_comment($username)
{
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "my_fropity";

    $conn = new mysqli($host, $user, $password, $db);

    $stmt = $conn->prepare("SELECT ispremium FROM accounts WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if ($row["ispremium"] == "true") {
                return '<img src="../../pigeonet/image/premium.png" alt="immagine" class="premium">';
            }

        }
    }
    $stmt->close();
    $conn->close();
}


function get_comment_number($post_id)
{
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "my_fropity";

    $conn = new mysqli($host, $user, $password, $db);

    $count = 0;


    $stmt = $conn->prepare("SELECT postid FROM comments WHERE postid=?");
    $stmt->bind_param("s", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $count += 1;
        }
    }
    $stmt->close();
    $conn->close();

    return $count;
}


function get_username_from_id($accountID)
{
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "my_fropity";

    $conn = new mysqli($host, $user, $password, $db);

    $username = "";


    $stmt = $conn->prepare("SELECT username FROM accounts WHERE id=? LIMIT 1");
    $stmt->bind_param("s", $accountID);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $username = $row["username"];
        }
    }
    $stmt->close();
    $conn->close();

    return $username;
}
 
function get_id_from_username($accountUsername)
{
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "my_fropity";

    $conn = new mysqli($host, $user, $password, $db);

    $id = "";


    $stmt = $conn->prepare("SELECT id FROM accounts WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $accountUsername);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $id = $row["id"];
        }
    }
    $stmt->close();
    $conn->close();

    return $id;
}



function display($id, $author, $text, $ispremium, $time)
{
    if(get_username_from_id($author) != $_SESSION["username"]){
        echo '<div class="post" id="' . $id . '">
        <div class="topinfo">
            ' . get_image(get_username_from_id($author)) . '
            <span class="username"><a href="/' . get_username_from_id($author) . '">' . get_username_from_id($author) . '</a></span>
            ' . get_premium(get_username_from_id($author)) . '
            <span class="distance">' . time_elapsed_string($time) . '</span>
        </div>
        <p class="text">' . makeLinks($text) . '</p>
        
        <a class="color" href="../comments/' . $id . '"><span class="comment-container"><img  class="comment-icon" src="pigeonet/image/comment.svg" alt="comment">' . get_comment_number($id) . '</a></span>
        
        <br>

        </div>';
    }else{
        echo '<div class="post" id="' . $id . '">
        <div class="topinfo">
            ' . get_image(get_username_from_id($author)) . '
            <span class="username"><a href="/' . get_username_from_id($author) . '">' . get_username_from_id($author) . '</a></span>
            ' . get_premium(get_username_from_id($author)) . '
            <span class="distance">' . time_elapsed_string($time) . '</span>
        </div>
        <p class="text">' . makeLinks($text) . '</p>
        
        <a style="display:block; width: fit-content;" class="color" href="../comments/' . $id . '"><span class="comment-container"><img  class="comment-icon" src="pigeonet/image/comment.svg" alt="comment">' . get_comment_number($id) . '</a></span>
        <a class="color" style="margin-left: auto;" href="/remove/' . $id . '"><img src="pigeonet/image/bin.svg" alt="report" class="report"></a> 
        
        
        <br>

        </div>';
    }

}

//         <a class="color" style="margin-left: auto;" href="/report"><img src="../image/report.svg" alt="report" class="report"></a>       

//<button class="color" id="share"><img src="../image/share.svg" alt="share"></button>

function display_post_to_comment($id, $author, $text, $ispremium, $time)
{
    echo '
    <div class="post" id="' . $id . '">
        <div class="topinfo">
            ' . get_image_comment(get_username_from_id($author)) . '
            <span class="username"><a href="/' . get_username_from_id($author) . '">' . get_username_from_id($author) . '</a></span>
            ' . get_premium_comment(get_username_from_id($author)) . '
            <span class="distance">' . time_elapsed_string($time) . '</span>
        </div>
        <p class="text">' . makeLinks($text) . '</p>
        
    </div>';
}

//



function display_comment($id, $author, $text, $ispremium, $time)
{
    echo
        '<div class="post" id="' . $id . '">
                <div class="topinfo">
                    ' . get_image_comment(get_username_from_id($author)) . '
                    <span class="username"><a href="/' . get_username_from_id($author) . '">' . get_username_from_id($author) . '</a></span>
                    ' . get_premium_comment(get_username_from_id($author)) . '
                    <span class="distance">' . time_elapsed_string($time) . '</span>
                </div>
                <p class="text">' . makeLinks($text) . '</p>

                <a class="color" href="/report"><img src="../../pigeonet/image/report.svg" alt="comment"></a>
        </div>';
}


function display_notification($id, $author, $text, $ispremium, $time)
{
    echo
        '<div class="post" id="' . $id . '">
                <div class="topinfo">
                    ' . get_image(get_username_from_id($author)) . '
                    <span class="username"><a href="/' . get_username_from_id($author) . '">' . get_username_from_id($author) . '</a></span>
                    ' . get_premium(get_username_from_id($author)) . '
                    <span class="distance">' . time_elapsed_string($time) . '</span>
                </div>
                <p class="text">' . makeLinks($text) . '</p>
                <a class="color" href="/report"><img src="pigeonet/image/report.svg" alt="comment"></a>
        </div>';
}



function display_search_profile($username)
{
    echo
        '<div class="post">
            <div class="topinfo">
                ' . get_image($username) . '
                <span class="username"><a href="/' . $username . '">' . $username . '</a></span>
                ' . get_premium($username) . '
            </div>
    </div>';
}






function display_ads()
{
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "my_fropity";

    $conn = new mysqli($host, $user, $password, $db);
    $stmt = $conn->prepare("SELECT name, text FROM ad WHERE id=1");
    //$stmt->bind_param("s", 1);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<div class="post">
                <div class="topinfo">
                    <img src="pigeonet/image/AD.png" class="pic rounded-circle">
                    <span class="username"><a>' . $row["name"] . '</a></span>
                </div>
                <p class="text">' . makeLinks($row["text"]) . '</p>
                </div>';


        }
    }
    $stmt->close();
    $conn->close();



}



?>