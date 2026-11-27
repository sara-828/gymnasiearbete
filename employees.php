<?php

require_once 'assets/functions.php';

session_start();
$error = false;

//$records = getEmployees();

if(isset($_POST['submit'])) {
    if (
        isset($_POST['username'])
        && isset($_POST['Name'])
        && isset($_POST['email'])
        && isset($_POST['password'])
        && isset($_POST['role'])
        && ($_POST["username"] != "")
        && ($_POST["Name"] != "")
        && ($_POST["email"] != "")
        && ($_POST["password"] != "")
        && ($_POST["role"] != "")
    ) {

        $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $Name = filter_input(INPUT_POST, "Name", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $role = filter_input(INPUT_POST, "role", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $data = [
            'username' => $username,
            'Name' => $Name,
            'email' => $email,
            'password' => $hashed_password,
            'role' => $role
        ];

        if (addEmployee($data)) {
            $_SESSION['username'] = $username;
            $_SESSION['Name'] = $Name;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $role;
            header("Location: " . $_SERVER['PHP_SELF']);
        } else {
            $error = true;
        }
    } else {
        $error = true;
    }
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


<nav>
        <ul>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="employees.php">Employees</a></li>
            <li><a href="users.php">Users</a></li>
            <li><a href="artists.php">Artists</a></li>
            <li><a href="event.php">Events</a></li>
            <li><a href="trip.php">Trips</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
    <h2>Employees</h2>


    <?php
    if ($error)
        echo "<p> Kontrollera dina uppgifter</p>";
    ?>
    <div class="form-container">
        <form method="post" action="">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <br>
            <label for="Name">Name:</label>
            <input type="text" id="Name" name="Name" required>
            <br>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <br>
            <label for="role">Role:</label>
            <select name="role" id="role">
                <option value="admin">Admin</option>
                <option value="employee">Employee</option>
            </select>
            <br>

            <input type="submit" id="submit" name="submit">
        </form>
    </div>


</body>

</html>