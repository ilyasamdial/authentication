<?php
include("header.html");
session_start();

if (!isset($_SESSION["name"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        .profile-container { text-align: center; margin-top: 50px; font-family: sans-serif; }
        #outputImage { width: 200px; height: 200px; border-radius: 50%; object-fit: cover; border: 3px solid #333; }
    </style>
</head>
<body>
    <div class="profile-container">
        <h1>Welcome, Mr/Miss <?php echo $_SESSION["name"]; ?>!</h1>
    </div>
</body>
</html>

<?php
if (isset($_POST["logout"])) {
    session_destroy();
    echo "<script>localStorage.removeItem('userPhoto'); window.location.href='index.php';</script>";
    exit();
}
?>