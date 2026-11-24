<?php
require_once 'assets/functions.php';
session_start();

$records = getEvents();

if ($records->rowCount() > 0) {
    $row_Recordset1 = $records->fetch(PDO::FETCH_ASSOC);
}


$error = false;


if (isset($_POST['submit'])) {
    if (
        isset($_POST['eventname'])
        && isset($_POST['date'])
        && isset($_POST['price'])
        && isset($_POST['place'])
        && isset($_POST['country'])
        && ($_POST["eventname"] != "")
        && ($_POST["date"] != "")
        && ($_POST["price"] != "")
        && ($_POST["place"] != "")
        && ($_POST["country"] != "")
    ) {

        $eventname = filter_input(INPUT_POST, "eventname", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $date = filter_input(INPUT_POST, "date", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $price = filter_input(INPUT_POST, "price", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $place = filter_input(INPUT_POST, "place", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $country = filter_input(INPUT_POST, "country", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $data = [
            'eventname' => $eventname,
            'date' => $date,
            'price' => $price,
            'place' => $place,
            'country' => $country
        ];


        if (addEvent($data)) {
            $_SESSION['eventname'] = $eventname;
            $_SESSION['date'] = $date;
            $_SESSION['price'] = $price;
            $_SESSION['place'] = $place;
            $_SESSION['country'] = $country;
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
            <li><a href="users.php">Users</a></li>
            <li><a href="artists.php">Artists</a></li>
            <li><a href="event.php">Events</a></li>
            <li><a href="trip.php">Trips</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
    <h2>Events</h2>
    <div class="form-container">
        <form method="post" action="">
            <label for="eventname">eventname:</label>
            <input type="text" id="eventname" name="eventname" required>
            <br>
            <label for="artist">artist:</label>
            <input type="text" id="artist" name="artist" required>
            <br>
            <label for="date">date:</label>
            <input type="text" id="date" name="date" required>
            <br>
            <label for="price">price:</label>
            <input type="text" id="price" name="price" required>
            <br>
            <label for="place">place:</label>
            <input type="text" id="place" name="place" required>
            <br>
            <label for="country">country:</label>
            <input type="text" id="country" name="country" required>
            <br>

            <input type="submit" id="submit" name="submit">

        </form>
    </div>

    <?php do { ?>
        <form method="post">
            <table>
                <tr>
                    <td>Event ID: <?php echo $row_Recordset1['event_id']; ?></td>
                    <input type="hidden" name="event_id" value="<?php echo $row_Recordset1['event_id']; ?>">
                    <td><input class="textFiled" name="eventname" type="text" id="eventname" value="<?php echo $row_Recordset1['eventname']; ?>"></td>
                    <td><input class="textFiled" name="date" type="text" id="date" value="<?php echo $row_Recordset1['date']; ?>"></td>
                    <td><input class="textFiled" name="price" type="text" id="price" value="<?php echo $row_Recordset1['price']; ?>"></td>
                    <td colspan="2"><input type="submit" name="spara" id="spara" value="spara"></td>
                    <td colspan="2"><input type="submit" name="delete" id="delete" value="delete"></td>
                </tr>
            </table>
        </form>

    <?php } while ($row_Recordset1 = $records->fetch(PDO::FETCH_ASSOC)); ?>

</body>

</html>