<?php
require_once 'assets/functions.php';
session_start();
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: index.php');
    exit();
}


$records = getEvents();
$records2 = getArtists();

if ($records->rowCount() > 0) {
    $row_Recordset1 = $records->fetch(PDO::FETCH_ASSOC);
}


$error = false;


if (isset($_POST['submit'])) {
    if (
        isset($_POST['eventname'])
        && isset($_POST['artist_id'])
        && isset($_POST['date'])
        && isset($_POST['place'])
        && isset($_POST['country'])
        && ($_POST["eventname"] != "")
        && ($_POST["artist_id"] != "")
        && ($_POST["date"] != "")
        && ($_POST["place"] != "")
        && ($_POST["country"] != "")
    ) {

        $eventname = filter_input(INPUT_POST, "eventname", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $artist = filter_input(INPUT_POST, "artist_id", FILTER_VALIDATE_INT);
        $date = filter_input(INPUT_POST, "date", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $place = filter_input(INPUT_POST, "place", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $country = filter_input(INPUT_POST, "country", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $data = [
            'eventname' => $eventname,
            'artist_id' => $artist,
            'date' => $date,

            'place' => $place,
            'country' => $country
        ];


        if (addEvent($data)) {
            $_SESSION['eventname'] = $eventname;
            $_SESSION['date'] = $date;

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
            <li><a href="employees.php">Employees</a></li>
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
            <select name="artist_id" id="artist_id" required>
                <?php
                $row_artists = $records2->fetch(PDO::FETCH_ASSOC);
                do { ?>
                    <option value="<?php echo $row_artists['artist_id']; ?>"><?php echo $row_artists['artistname']; ?>
                    </option>

                <?php } while ($row_artists = $records2->fetch(PDO::FETCH_ASSOC)); ?>
            </select>
            <br>
            <label for="date">date:</label>
            <input type="date" id="date" name="date" required>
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

    <div class="table-container">
        <table>
            <tr>
                <th>Event ID</th>
                <th>Event Name</th>
                <th>Artist</th>
                <th>Date</th>
                <th>Place</th>
                <th>Country</th>
                <th colspan="2">Actions</th>
            </tr>

            <?php do { ?>
                <tr>
                    <form method="post">

                        <td>Event ID: <?php echo $row_Recordset1['event_id']; ?></td>
                        <input type="hidden" name="event_id" value="<?php echo $row_Recordset1['event_id']; ?>">
                        <input type="hidden" name="artist_id" value="<?php echo $row_Recordset1['artist_id']; ?>">
                        <td><input class="textFiled" name="eventname" type="text" id="eventname" value="<?php echo $row_Recordset1['eventname']; ?>"></td>
                        <td><input class="textFiled" name="artist" type="text" id="artist" value="<?php echo $row_Recordset1['artistname']; ?>"></td>
                        <td><input class="textFiled" name="date" type="text" id="date" value="<?php echo $row_Recordset1['date']; ?>"></td>
                        <td><input class="textFiled" name="place" type="text" id="place" value="<?php echo $row_Recordset1['place']; ?>"></td>
                        <td><input class="textFiled" name="country" type="text" id="country" value="<?php echo $row_Recordset1['country']; ?>"></td>
                        <td colspan="2"><input type="submit" name="spara" id="spara" value="spara"></td>
                        <td colspan="2"><input type="submit" name="delete" id="delete" value="delete"></td>

                    </form>
                </tr>

            <?php } while ($row_Recordset1 = $records->fetch(PDO::FETCH_ASSOC)); ?>
        </table>
</body>

</html>