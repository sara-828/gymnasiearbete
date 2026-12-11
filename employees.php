<?php

require_once 'assets/functions.php';

session_start();
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: index.php');
    exit();
}

$error = false;

$records = getEmployees();

if (isset($_POST['submit'])) {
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

if (isset($_POST['save'])) {

    $user_id = filter_input(INPUT_POST, "user_id", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $name = filter_input(INPUT_POST, "name", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $role = filter_input(INPUT_POST, "role", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    $data = [
        'user_id' => $user_id,
        'username' => $username,
        'name' => $name,
        'email' => $email,
        'role' => $role,
        'password' => $password
    ];

    updateEmployee($data);

    header("Location: employees.php");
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
        echo "<p> Kontrollera uppgifterna</p>";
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

    <div class="table-container">
        <table>
            <tr>
                <th>Employee ID</th>
                <th>Username</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Password</th>
            </tr>


            <?php do { ?>

                <tr>
                    <form method="post">

                <tr>
                    <td>Employee ID: <?php echo $row_Recordset1['employee_id']; ?> <input type="hidden" name="user_id" value="<?php echo $row_Recordset1['employee_id']; ?>"></td>
                    <td><input class="textFiled" name="username" type="text" id="username" value="<?php echo $row_Recordset1['username']; ?>"></td>
                    <td><input class="name" name="name" type="text" id="name" value="<?php echo $row_Recordset1['name']; ?>"></td>
                    <td><input class="textFiled" name="email" type="text" id="email" value="<?php echo $row_Recordset1['email']; ?>"></td>
                    <td><input class="textFiled" name="role" type="text" id="role" value="<?php echo $row_Recordset1['role']; ?>"></td>
                    <td><input class="textFiled" name="password" type="password" id="password"></td>
                    <td colspan="2"><input type="submit" name="save" id="save" value="save"></td>
                    <td colspan="2"><input type="submit" name="delete" id="delete" value="delete"></td>
                </tr>


                </form>
                </tr>

            <?php } while ($row_Recordset1 = $records->fetch(PDO::FETCH_ASSOC)); ?>

        </table>

    </div>
</body>

</html>