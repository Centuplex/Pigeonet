<?php
session_start();
if ($_SESSION['logged'] != true){
    header("location: /login");
}
?>
<?php
if(isset($_POST['ajax']) && isset($_POST['search'])){
    if($_POST["search"] != ""){
        require("pigeonet/api/print.php");
        require_once("pigeonet/api/db.php");;
        $search = $_POST["search"];
        $stmt = $conn->prepare("SELECT username FROM accounts WHERE username LIKE CONCAT('%', ?, '%') LIMIT 100");
        $stmt->bind_param("s", $search);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                display_search_profile($row["username"]);
            }
        
        
        } else{
            echo '<span style="text-align:center; color: rgb(121, 121, 121); font-size:12px;">Nessun risultato</span>';
        }
    
        $stmt->close();
        exit();
    }else{
        echo '<span style="text-align:center; color: rgb(121, 121, 121); font-size:12px;">Nessun risultato</span>';
        exit();
    }    
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Pigeonet - Cerca</title>
    <link rel="shortcut icon" href="pigeonet/image/favicon.png" type="image/x-icon">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link rel="stylesheet" href="pigeonet/style/search.css">
</head>
<body>
    <div id="preloader"></div>
    <div class="navigation">
        <div class="element">
            <a href="javascript:history.back()">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                </svg>
            </a>
        </div>
        <span onclick="window.location.replace('/board');">pigeonet</span>
        <div class="element" style="visibility: hidden;"">
            <a href="../../<?php echo $_SESSION["username"] ?>">
                <?php
                require("pigeonet/api/print.php");
                echo get_image($_SESSION["username"]);

                ?>
            </a>
        </div>
    </div>
<br><br><br><br><br>
    <div class="post-container">
    <div class="search-container">
			<input class="search" type="text" name="search" id="search" placeholder="Cerca utente..." />
			<div class="icon">
				<svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="#fff" class="bi bi-search"
					viewBox="0 0 16 16">
					<path
						d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
				</svg>
			</div>
		</div>
        <br>

        <div class="profiles">

        </div>
    </div>
<script src="pigeonet/search.js"></script>
<script src="pigeonet/loader.js"></script>
</body>
</html>