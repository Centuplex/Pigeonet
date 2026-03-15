<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pigeonet</title>
    <link rel="shortcut icon" href="../image/favicon.png" type="image/x-icon">
    <script src="https://code.jquery.com/jquery-3.7.0.slim.js" integrity="sha256-7GO+jepT9gJe9LB4XFf8snVOjX3iYNb0FHYr5LI1N5c=" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" href="pigeonet/style/global.css">
</head>
<body>
<style>
html, body {
    height: 100%;
}
body {
    margin: 0;
}
.flex-container {
    height: 100%;
    padding: 0;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.greeting {
    text-align: center;
    opacity: 1;
    animation: fade 3s linear;
}

@keyframes fade {
  0%,100% { opacity: 0 }
  50% { opacity: 1 }
}
</style>
<div class="flex-container">
    <div class="row">
        <?php
        session_start();
        if($option == "w"){
            echo '<h1 class="greeting">Ciao, '. $_SESSION['name']. '</h1>';
        }
        if($option == "t"){
            echo '<h1 class="greeting">Segnalazione inoltrata</h1>';
            echo '<h3 class="greeting">Grazie '. $_SESSION['name']. '</h3>';
        }
            
        header("Refresh: 3;URL= /board");
        ?>
    </div>
</div>
</body>
</html>