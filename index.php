<?php

session_start();

if (isset($_POST["valid"])) {
    if (!empty($_POST["name"]) && !empty($_POST["password"])) {
        $_SESSION["name"] = filter_input(INPUT_POST, "name", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $_SESSION["password"] = filter_input(INPUT_POST, "password", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        header("Location: profil.php");
        exit();
    } else {
        echo "<p style='color:red;'>Error: All fields are required!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Upload</title>
    <style>
        body{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: gold;
        }
        form{
           display: flex; 
           margin-top: 80px;
           flex-direction: column;
           gap: 10px ;
           justify-content: center;
           align-items: center;
           height: 80vh;
           background-color: khaki;
           width: 400px;
           box-shadow: 1px 1px 10px 20px ;
           border-radius: 40px;
           
        }
        div{
            display: flex;
            flex-direction: column;
        }
        div input{
            padding: 10px 5px;
            width: 300px;
            border-radius: 30px;
            outline: 0 ;
            border-width: 1px;
        }
        div input:hover{
            outline: 0;
            border-width: 2px;
            border-color: blue;
        }

        [type = "submit"]{
            padding: 10px 40px;
            background-color: gold;
            border-width: 1px;
            border-radius: 20px;
        }
        [type = "submit"]:hover{
            background-color: goldenrod;
            cursor:pointer;
        }
    </style>
</head>
<body>
    <form action="" method="post" onsubmit="return saveImageBeforeSubmit()">
        <div>
            <label for="name">Name: </label>
            <input type="text" maxlength="10" name="name" id="name" required>
        </div>
        <div>
            <label for="password">Password: </label>
            <input type="password" maxlength="10" name="password" id="password" required>
        </div>
        <div>
            <label for="imageInput">Choose a profile picture:</label>
            <input type="file" id="imageInput" accept="image/*">
        </div>
        <br>
        <input type="submit" value="Confirm" name="valid">
    </form>
    <script>
        function saveImageBeforeSubmit() {
            const fileInput = document.getElementById('imageInput');
            const file = fileInput.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    localStorage.setItem('userPhoto', e.target.result);
                };
                reader.readAsDataURL(file);
                
            }
            return true; 
        }

        document.getElementById('imageInput').addEventListener('change', function() {
            const reader = new FileReader();
            reader.onload = function(e) {
                localStorage.setItem('userPhoto', e.target.result);
            };
            reader.readAsDataURL(this.files[0]);
        });
    </script>
</body>
</html>