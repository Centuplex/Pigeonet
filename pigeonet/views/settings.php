<?php
session_start();
if ($_SESSION['logged'] != true) {
    header("location: /login");
}
?>
<?php

if (isset($_POST['ajax'])) {
    require_once("pigeonet/api/db.php");


    $oldpath = "";

    $stmt = $conn->prepare("SELECT profilePic FROM accounts WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $_SESSION["username"]);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $oldpath = "pigeonet/" . $row["profilePic"];
        }
    }
    $stmt->close();

    unlink($oldpath);

    $data = $_POST['image'];

    $image_array_1 = explode(";", $data);
    $image_array_2 = explode(",", $image_array_1[1]);

    $data = base64_decode($image_array_2[1]);


    $unique_id = uniqid();
    

    $image_name = 'user_icon/'. $_SESSION["username"] . "_" . $unique_id . '.jpg';

    $image_name_local = 'pigeonet/user_icon/'. $_SESSION["username"] . "_" . $unique_id . '.jpg';

    $stmt = $conn->prepare("UPDATE accounts SET profilePic = ? WHERE username=?");
    $stmt->bind_param("ss", $image_name, $_SESSION["username"]);
    $stmt->execute();
    $stmt->close();

    $maxWidth = 270;
    $maxHeight = 270;
    $image_resource = imagecreatefromstring($data);
    $originalWidth = imagesx($image_resource);
    $originalHeight = imagesy($image_resource);

    // Calculate the new dimensions while maintaining the aspect ratio
    if ($originalWidth > $maxWidth || $originalHeight > $maxHeight) {
        $ratio = min($maxWidth / $originalWidth, $maxHeight / $originalHeight);
        $newWidth = round($originalWidth * $ratio);
        $newHeight = round($originalHeight * $ratio);

        $resizedResource = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($resizedResource, $image_resource, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);

        // Save the resized image with lower quality
        $restrainedQuality = 30;
        imagejpeg($resizedResource, $image_name_local, $restrainedQuality);
        imagedestroy($resizedResource);
    } else {
        // Save the original image with lower quality
        $restrainedQuality = 30;
        imagejpeg($image_resource, $image_name_local, $restrainedQuality);
    }

    imagedestroy($image_resource);
    exit();
}
?>
<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Pigeonet - Impostazioni</title>
    <link rel="stylesheet" href="pigeonet/style/settings.css">
    <link rel="shortcut icon" href="pigeonet/image/favicon.png" type="image/x-icon">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/dropzone/dist/dropzone.css" />
    <link href="https://unpkg.com/cropperjs/dist/cropper.css" rel="stylesheet" />
    <script src="https://unpkg.com/dropzone"></script>
    <script src="https://unpkg.com/cropperjs"></script>
    
    <style>
        .image_area {
            position: relative;
        }

        .the-img {
            display: block;
            max-width: 100%;
        }

        .preview {
            overflow: hidden;
            width: 160px;
            height: 160px;
            margin: 10px;
            border: 1px solid red;
        }

        .modal-lg {
            max-width: 1000px !important;
        }

        .overlay {
            position: absolute;
            bottom: 10px;
            left: 0;
            right: 0;
            background-color: rgba(255, 255, 255, 0.5);
            overflow: hidden;
            height: 0;
            transition: .5s ease;
            width: 100%;
        }

        .image_area:hover .overlay {
            height: 50%;
            cursor: pointer;
        }

        .text {
            color: #333;
            font-size: 20px;
            position: absolute;
            top: 50%;
            left: 50%;
            -webkit-transform: translate(-50%, -50%);
            -ms-transform: translate(-50%, -50%);
            transform: translate(-50%, -50%);
            text-align: center;
        }
    </style>
</head>

<body>
    <div id="preloader"></div>
    <div class="navigation">
        <div class="element">
            <a href="javascript:history.back()">
                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                </svg>
            </a>
        </div>
        <span onclick="window.location.replace('/board');">pigeonet</span>
        <div class="element" style="visibility: hidden;"">
            <a href="">
                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                </svg>
            </a>
        </div>
    </div>
    
    <br><br><br>
    <div class="post-container">
        <div class="text-center">
            <?php
            require_once("pigeonet/api/print.php");
            echo '<img class="picture" src="pigeonet/' . get_image_path($_SESSION["username"]) . '">';
            ?>
        </div>

        <form enctype="multipart/form-data" action="" method="post" id="settings" class="settings">
            <?php set_csrf() ?>
            <br>
            <button type="button" id="fileInputButton" class="button">Seleziona immagine</button>

            <input style="display:none;" onchange="previewFile()" type="file" name="fileToUpload" id="fileToUpload" accept="image/jpeg, image/png, .jpeg, .jpg, .png">
            <br>
            <div class="user-input">
                <br />
                <input style="text-transform: lowercase;" type="text" name="username" class="inputText" value="<?php echo $_SESSION["username"]; ?>" required />
                <span class="floating-label">Nome utente</span>
            </div>
            <br>
            <div class="user-input">
                <br />
                <input style="text-transform: capitalize;" type="text" name="name" class="inputText"
                    value="<?php echo $_SESSION["name"]; ?>" required />
                <span class="floating-label">Nome</span>
            </div>
            <br>
            <div class="user-input">
                <br />
                <input style="text-transform: capitalize;" type="text" name="surname" class="inputText"
                    value="<?php echo $_SESSION["surname"]; ?>" required />
                <span class="floating-label">Cognome</span>
            </div>
            <br>
            <div class="text-center">
                <button type="submit" name="submitbtn" class="button">Salva</button>
            </div>
        </form>
        <br><br>
        <a class="logout"  href="/terms">Termini e condizioni</a>
        <br>
        <a class="logout" href="/logout">Esci dall'account</a>
        <br>
        <br>
        <br>
        <br>
    </div>




    <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" id="crop" class="button">Salva immagine</button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="img-container">
                        <img class="the-img" src="" id="sample_image" />
                    </div>
                </div>
            </div>
            <div class="modal-footer">

            </div>
        </div>
    </div>
    <script>

        $(document).ready(function () {
            $("#fileInputButton").click(function() {
                $("#fileToUpload").click();
            });


            var $modal = $('#modal');

            var image = document.getElementById('sample_image');

            var cropper;

            $('#fileToUpload').change(function (event) {
                var files = event.target.files;

                var done = function (url) {
                    image.src = url;
                    $modal.modal('show');
                };

                if (files && files.length > 0) {
                    reader = new FileReader();
                    reader.onload = function (event) {
                        done(reader.result);
                    };
                    reader.readAsDataURL(files[0]);
                }
            });

            $modal.on('shown.bs.modal', function () {
                cropper = new Cropper(image, {
                    aspectRatio: 1,
                    viewMode: 3,
                    preview: '.preview'
                });
            }).on('hidden.bs.modal', function () {
                cropper.destroy();
                cropper = null;
            });

            $('#crop').click(function () {
                canvas = cropper.getCroppedCanvas({
                    width: 270,
                    height: 270
                });

                canvas.toBlob(function (blob) {
                    url = URL.createObjectURL(blob);
                    var reader = new FileReader();
                    reader.readAsDataURL(blob);
                    reader.onloadend = function () {
                        var base64data = reader.result;
                        $.ajax({
                            method: 'POST',
                            data: {
                                ajax: 1,
                                image: base64data
                            },
                            success: function (data) {
                                $modal.modal('hide');
                                $('.picture').attr('src', base64data);
                            }
                        });
                    };
                });
            });

        });
    </script>

    <script src="pigeonet/loader.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
        crossorigin="anonymous"></script>
</body>

</html>
<?php
function removeWhitespaceAndSpecialChars($inputString) {
    // Define the special characters to be removed
    $specialChars = ['@', '!', '+', '?'];

    // Remove whitespaces
    $cleanString = preg_replace('/\s+/', '', $inputString);

    // Remove special characters
    $cleanString = str_replace($specialChars, '', $cleanString);

    return $cleanString;
}

if (isset($_POST["submitbtn"])) {
    if( ! is_csrf_valid() ){
        exit();
    }
    require_once("pigeonet/api/db.php");

    if ($_POST["name"] != $_SESSION["name"]) {

        $newName = $conn->real_escape_string(ucfirst($_POST["name"]));
        $stmt = $conn->prepare("UPDATE accounts SET name = ? WHERE name=?");
        $stmt->bind_param("ss", $newName, $_SESSION["name"]);
        $stmt->execute();
        $stmt->close();
        $_SESSION["name"] = $newName;
    }

    if ($_POST["surname"] != $_SESSION["surname"]) {
        $newSurname = $conn->real_escape_string(ucfirst($_POST["surname"]));
        $stmt = $conn->prepare("UPDATE accounts SET surname = ? WHERE surname=?");
        $stmt->bind_param("ss", $newSurname, $_SESSION["surname"]);
        $stmt->execute();
        $stmt->close();
        $_SESSION["surname"] = $newSurname;
    }


    if ($_POST["username"] != $_SESSION["username"]) {
        $usernameUsed = false;


        $stmt = $conn->prepare("SELECT username FROM accounts WHERE username=?");
        $stmt->bind_param("s", $_POST["username"]);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $usernameUsed = true;
            $stmt->close();
        }


        if($usernameUsed == false){
            $newUsername = $conn->real_escape_string(strtolower(removeWhitespaceAndSpecialChars($_POST["username"])));
            $stmt = $conn->prepare("UPDATE accounts SET username = ? WHERE username=?");
            $stmt->bind_param("ss", $newUsername, $_SESSION["username"]);
            $stmt->execute();
            $stmt->close();
            $_SESSION["username"] = $newUsername;
            
        }
        elseif($usernameUsed == true){
            echo '<br><p class="error-text" id="error-text">Username già in uso</p><br>';
        }
        else{
            echo '<br><p class="error-text" id="error-text">Username e Email già in uso</p><br>';
        }



        
    
        
    }


    echo '<script>window.location.replace("/board");</script>';

}




?>