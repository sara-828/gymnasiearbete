<?php
require_once 'assets/functions.php';


session_start();
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: index.php');
    exit();
}

$records = getUsers();

if ($records->rowCount() > 0) {
    $row_Recordset1 = $records->fetch(PDO::FETCH_ASSOC);
}

session_start();
$error = false;
if (isset($_POST['submit'])) {
    if (
        isset($_POST['username'])
        && isset($_POST['firstname'])
        && isset($_POST['lastname'])
        && isset($_POST['email'])
        && isset($_POST['password'])
        && ($_POST["username"] != "")
        && ($_POST["firstname"] != "")
        && ($_POST["lastname"] != "")
        && ($_POST["email"] != "")
        && ($_POST["password"] != "")
    ) {

        $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $firstname = filter_input(INPUT_POST, "firstname", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $lastname = filter_input(INPUT_POST, "lastname", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $password = $_POST['password'];

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $data = [
            'username' => $username,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'password' => $hashed_password
        ];


        if (addUser($data)) {
            $_SESSION['username'] = $username;
            $_SESSION['firstname'] = $firstname;
            $_SESSION['lastname'] = $lastname;
            $_SESSION['email'] = $email;
            //$_SESSION['password']= $password;
        } else {
            $error = true;
        }
    } else {
        $error = true;
    }
}

if (isset($_POST['save'])) {

    if (
        isset($_POST['username'])

        && isset($_POST['firstname'])
        && isset($_POST['lastname'])
        && isset($_POST['email'])
        && ($_POST["username"] != "")
        && ($_POST["firstname"] != "")
        && ($_POST["lastname"] != "")
        && ($_POST["email"] != "")


    ) {

        $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $firstname = filter_input(INPUT_POST, "firstname", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $lastname = filter_input(INPUT_POST, "lastname", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $password = $_POST['password'];

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $data = [
            'username' => $username,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'password' => $hashed_password,
            'user_id' => $_POST['user_id']
        ];

        if (changeUser($data)) {
            $_SESSION['username'] = $username;
            $_SESSION['firstname'] = $firstname;
            $_SESSION['lastname'] = $lastname;
            $_SESSION['email'] = $email;
            header("Location: users.php");
        } else {
            $error = true;
        }
    } else {
        $error = true;
    }
}
if (isset($_POST['delete'])) {

    $user_id = filter_input(INPUT_POST, "user_id", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if (deleteUser($user_id)) {
        header("Location: users.php");
    } else {
        $error = true;
    }
}

if (isset($_POST['addFavoriteArtist'])) {

    $artist_id = filter_input(INPUT_POST, "artist_id", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $user_id = filter_input(INPUT_POST, "user_id", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    $data = [
        'artist_id' => $artist_id,
        'user_id' => $user_id
    ];
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="script.js"></script>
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
    <h2>Users</h2>

    <?php
    if ($error)
        echo "<p> Kontrollera dina uppgifter</p>";
    ?>
    <div class="form-container">
        <form method="post" action="">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <br>
            <label for="firstname">Firstname:</label>
            <input type="text" id="firstname" name="firstname" required>
            <br>
            <label for="lastname">Lastname:</label>
            <input type="text" id="lastname" name="lastname" required>
            <br>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <br>
            <input type="submit" id="submit" name="submit">
        </form>
    </div>

    <div class="table-container">
        <table>
            <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Firstname</th>
                <th>Lastname</th>
                <th>Email</th>
                <th>Password</th>
            </tr>

            <?php do { ?>
                <form method="post">

                    <tr>
                        <td>User ID: <?php echo $row_Recordset1['user_id']; ?> <input type="hidden" name="user_id" value="<?php echo $row_Recordset1['user_id']; ?>"></td>

                        <td><input class="textFiled" name="username" type="text" id="username" value="<?php echo $row_Recordset1['username']; ?>"></td>
                        <td><input class="textFiled" name="firstname" type="text" id="firstname" value="<?php echo $row_Recordset1['firstname']; ?>"></td>
                        <td><input class="textFiled" name="lastname" type="text" id="lastname" value="<?php echo $row_Recordset1['lastname']; ?>"></td>
                        <td><input class="textFiled" name="email" type="text" id="email" value="<?php echo $row_Recordset1['email']; ?>"></td>
                        <td><input class="textFiled" name="password" type="password" id="password"></td>
                        <td colspan="2"><input type="submit" name="save" id="save" value="save"></td>
                        <td colspan="2"><input type="submit" name="delete" id="delete" value="delete"></td>
                    </tr>
                    <tr>
                        <td><a href="favoriteArtists.php?user_id=<?php echo htmlspecialchars($row_Recordset1['user_id']); ?>" class="knapp">
                                configureFavoriteArtists
                            </a></td>
                    </tr>
                    <tr>
                        <td>
                            <button type="button" onclick="toggleArtists(<?php echo $row_Recordset1['user_id']; ?>)">Visa/Dölj favoritartister</button>
                            <div id="favoriteArtists-<?php echo $row_Recordset1['user_id']; ?>" style="display: none;">
                                <?php
                                $favoriteArtists = getFavoriteArtists($row_Recordset1['user_id']);
                                if ($favoriteArtists->rowCount() > 0) {
                                    while ($artist = $favoriteArtists->fetch(PDO::FETCH_ASSOC)) {

                                        echo htmlspecialchars($artist['artistname']) . "<br>";
                                        echo htmlspecialchars($artist['genre']) . "<br>";
                                        echo '<img src="uploads/' . htmlspecialchars($artist['image']) . '" width="100" height="100" alt="Artistbild"><br>';
                                    }
                                } else {
                                    echo "No favorite artists.";
                                }
                                ?>

                        </td>
    </div>
    </tr>


    </form>

<?php } while ($row_Recordset1 = $records->fetch(PDO::FETCH_ASSOC)); ?>


</table>
</div>
</body>

</html>