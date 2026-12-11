<?php
require_once 'assets/functions.php';
session_start();
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: index.php');
    exit();
}

$records = getTrips();
$records2 = getEvents();

if ($records->rowCount() > 0) {
    $row_Recordset1 = $records->fetch(PDO::FETCH_ASSOC);
}
$error = false;


if (isset($_POST['submit'])) {
    if (
        isset($_POST['startdate'])
        && isset($_POST['event_id'])
        && isset($_POST['enddate'])
        && isset($_POST['createdby'])
        && ($_POST["startdate"] != "")
        && ($_POST["enddate"] != "")
        && ($_POST["createdby"] != "")
    ) {

        $event_id = filter_input(INPUT_POST, "event_id", FILTER_VALIDATE_INT);
        $startdate = filter_input(INPUT_POST, "startdate", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $enddate = filter_input(INPUT_POST, "enddate", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $createdby = filter_input(INPUT_POST, "createdby", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $data = [
            'event_id' => $event_id,
            'startdate' => $startdate,
            'enddate' => $enddate,
            'createdby' => $createdby
        ];


        if (addTrip($data)) {
            $_SESSION['startdate'] = $startdate;
            $_SESSION['enddate'] = $enddate;
            $_SESSION['createdby'] = $createdby;
            header("Location: " . $_SERVER['PHP_SELF']);
        } else {
            $error = true;
        }
    } else {
        $error = true;
    }
}


if (isset($_POST['delete'])) {

    $trip_id = filter_input(INPUT_POST, "trip_id", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if (deleteTrip($trip_id)) {
        header("Location: trips.php");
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
    <h2>Trips</h2>
    <div class="form-container">
        <form method="post" action="">
            <label for="event">Event:</label>
            <select name="event_id" id="event" required>
                <?php while ($row_events = $records2->fetch(PDO::FETCH_ASSOC)) { ?>
                    <option value="<?php echo $row_events['event_id']; ?>"><?php echo $row_events['eventname']; ?></option>
                <?php } ?>
            </select>
            <br>
            <label for="startdate">startdate:</label>
            <input type="date" id="startdate" name="startdate" required>
            <br>
            <label for="enddate">enddate:</label>
            <input type="date" id="enddate" name="enddate" required>
            <br>
            <label for="createdby">createdby:</label>
            <input type="text" id="createdby" name="createdby" required>
            <br>
            <input type="submit" id="submit" name="submit">
        </form>
    </div>
    <h2>Trips</h2>

    <div class="table-container">
    <table>
        <tr>
            <th>trip_id</th>
            <th>event</th>
            <th>startdate</th>
            <th>enddate</th>
            <th>createdby</th>
        </tr>
        

        <?php do { ?>
                <form method="post">
                    <tr>
                        <td>Trip ID: <?php echo $row_Recordset1['trip_id']; ?></td>
                        <input type="hidden" name="event_id" value="<?php echo $row_Recordset1['event_id']; ?>">
                        <td><input class="textFiled" name="eventname" type="text" id="eventname" value="<?php echo $row_Recordset1['eventname']; ?>"></td>
                        <td><input class="textFiled" name="startdate" type="text" id="startdate" value="<?php echo $row_Recordset1['startdate']; ?>"></td>
                        <td><input class="textFiled" name="enddate" type="text" id="enddate" value="<?php echo $row_Recordset1['enddate']; ?>"></td>
                        <td><input class="textFiled" name="createdby" type="text" id="createdby" value="<?php echo $row_Recordset1['createdby']; ?>"></td>
                        <td colspan="2"><input type="submit" name="spara" id="spara" value="spara"></td>
                        <td colspan="2"><input type="submit" name="delete" id="delete" value="delete"></td>
                    </tr>
                </form>

            <?php } while ($row_Recordset1 = $records->fetch(PDO::FETCH_ASSOC)); ?>


    </table>
    </div>
</body>

</html>