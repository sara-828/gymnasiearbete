<?php
session_start();
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: index.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <h1>Databasanvändare</h1>

    <p><a href="trip.php">trips</a></p>

    <p><a href="users.php">users</a></p>

    <p><a href="employees.php">employees</a></p>

    <p><a href="event.php">events</a></p>

    <p><a href="artists.php">artists</a></p>

    <p><a href="logout.php">logga ut</a></p>


</body>

</html>