<?php

require_once 'config/db.php';


function getUsers()
{
    $sql = "select * from users";

    global $forum;
    $stmt = $forum->prepare($sql);
    $stmt->execute();
    return $stmt;
}

function login($username, $password)
{
    global $forum;

    $sql = "SELECT * FROM employee WHERE username = :username";

    $stmt = $forum->prepare($sql);
    $stmt->bindValue(':username', $username);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (password_verify($password, $user['password'])) {
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
}

function addUser($felt)
{
    global $forum;

    $sql = "INSERT INTO users(username, firstname, lastname, email, password) VALUES (:username,:firstname,:lastname,:email,:password)";
    //  UPDATE `user` SET `username`='[value-1]',`name`='[value-2]',`email`='[value-3]',`password`='[value-4]' WHERE 1

    $stmt = $forum->prepare($sql);

    $stmt->bindValue(':username', $felt['username']);
    $stmt->bindValue(':firstname', $felt['firstname']);
    $stmt->bindValue(':lastname', $felt['lastname']);
    $stmt->bindValue(':email', $felt['email']);
    $stmt->bindValue(':password', $felt['password']);
    /*
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }*/
    try {
        return $stmt->execute();
    } catch (Exception $e) {
        return false;
    }
}

function changeUser($felt)
{
    global $forum;

    $sql = "UPDATE `users` 
            SET username = :username, firstname = :firstname, lastname = :lastname, email = :email, password = :password WHERE user_id=:user_id";

    $stmt = $forum->prepare($sql);

    $stmt->bindValue(':username', $felt['username']);
    $stmt->bindValue(':firstname', $felt['firstname']);
    $stmt->bindValue(':lastname', $felt['lastname']);
    $stmt->bindValue(':email', $felt['email']);
    $stmt->bindValue(':password', $felt['password']);
    $stmt->bindValue(':user_id', $felt['user_id'], PDO::PARAM_STR);

    try {
        return $stmt->execute();
    } catch (Exception $e) {
        return false;
    }
}
function deleteUser($user_id)
{
    global $forum;

    $sql = "DELETE FROM users WHERE user_id = :user_id";
    $stmt = $forum->prepare($sql);
    $stmt->bindValue(':user_id', $user_id);
    return $stmt->execute();
}


function addFavoriteArtist($data)
{
    global $forum;

    $sql = "INSERT INTO favoriteartists(artist_id, user_id) VALUES (:artist_id, :user_id)";
    //INSERT INTO `favoriteartists`(`artist_id`, `user_id`) VALUES ('[value-1]','[value-2]')
    $stmt = $forum->prepare($sql);

    $stmt->bindValue(':artist_id', $data['artist_id']);
    $stmt->bindValue(':user_id', $data['user_id']);
    try {
        return $stmt->execute();
    } catch (Exception $e) {
        return false;
    }
}

function getFavoriteArtists($user_id)
{
    global $forum;

    //$sql = "SELECT * FROM favoriteartists WHERE user_id = :user_id";
$sql = "SELECT artists.* FROM favoriteartists INNER JOIN artists ON favoriteartists.artist_id = artists.artist_id WHERE favoriteartists.user_id = :user_id";
    //$sql = "SELECT artists.artist_id, artists.artistname FROM favoriteartists INNER JOIN artists ON favoriteartists.artist_id = artists.artist_id WHERE favoriteartists.user_id = :user_id";

    $stmt = $forum->prepare($sql);
    $stmt->execute([':user_id' => $user_id]);
    return $stmt;
}

function addTrip($data)
{
    global $forum;

    $sql = "INSERT INTO trip(event_id, createdby, startdate, enddate) VALUES (:event_id, :createdby, :startdate, :enddate)";
    //INSERT INTO `trip`(`trip_id`, `event_id`, `createdby`, `startdate`, `enddate`) VALUES 
    $stmt = $forum->prepare($sql);

    $stmt->bindValue(':event_id', $data['event_id']);
    $stmt->bindValue(':createdby', $data['createdby']);
    $stmt->bindValue(':startdate', $data['startdate']);
    $stmt->bindValue(':enddate', $data['enddate']);
    try {
        return $stmt->execute();
    } catch (Exception $e) {
        return false;
    }
}

function getTrips()
{
    $sql = "select * from trip INNER JOIN event ON trip.event_id = event.event_id";

    global $forum;
    $stmt = $forum->prepare($sql);
    $stmt->execute();
    return $stmt;
}

function deleteTrip($trip_id)
{
    global $forum;

    $sql = "DELETE FROM trip WHERE trip_id = :trip_id";
    $stmt = $forum->prepare($sql);
    $stmt->bindValue(':trip_id', $trip_id);
    return $stmt->execute();
}

function getArtists()
{
    $sql = "select * from artists";

    global $forum;
    $stmt = $forum->prepare($sql);
    $stmt->execute();
    return $stmt;
}
function addArtist($data)
{
    global $forum;

    $sql = "INSERT INTO artists(artistname, genre, image) VALUES (:artistname, :genre, :image)";
    $stmt = $forum->prepare($sql);

    $stmt->bindValue(':artistname', $data['artistname']);
    $stmt->bindValue(':genre', $data['genre']);
    $stmt->bindValue(':image', $data['image']);

    try {
        return $stmt->execute();
    } catch (Exception $e) {
        return false;
    }
}
function deleteArtist($artist_id)
{
    global $forum;

    $sql = "DELETE FROM artists WHERE artist_id = :artist_id";
    $stmt = $forum->prepare($sql);
    $stmt->bindValue(':artist_id', $artist_id);
    return $stmt->execute();
}


function addevent($data)
{
    global $forum;

    $sql = "INSERT INTO event(eventname, artist_id, date, place, country) VALUES (:eventname, :artist_id, :date, :place, :country)";
    $stmt = $forum->prepare($sql);

    $stmt->bindValue(':eventname', $data['eventname']);
    $stmt->bindValue(':artist_id', $data['artist_id']);
    $stmt->bindValue(':date', $data['date']);
    $stmt->bindValue(':place', $data['place']);
    $stmt->bindValue(':country', $data['country']);

    try {
        return $stmt->execute();
    } catch (Exception $e) {
        return false;
    }
}

function getEvents()
{
    $sql = "select * from event INNER JOIN artists ON event.artist_id = artists.artist_id ";
    global $forum;
    $stmt = $forum->prepare($sql);
    $stmt->execute();
    return $stmt;
}

function getEmployees()
{
    $sql = "select * from employee";
    global $forum;
    $stmt = $forum->prepare($sql);
    $stmt->execute();
    return $stmt;
}
function addEmployee($data)
{
    global $forum;

    $sql = "INSERT INTO employee(username, Name, email, password, role) VALUES (:username, :Name, :email, :password, :role)";
    $stmt = $forum->prepare($sql);

    $stmt->bindValue(':username', $data['username']);
    $stmt->bindValue(':Name', $data['Name']);
    $stmt->bindValue(':email', $data['email']);
    $stmt->bindValue(':password', $data['password']);
    $stmt->bindValue(':role', $data['role']);

    try {
        return $stmt->execute();
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
        return false;
    }
}
function deleteEmployee($employee_id)
{
    global $forum;

    $sql = "DELETE FROM employee WHERE employee_id = :employee_id";
    $stmt = $forum->prepare($sql);
    $stmt->bindValue(':employee_id', $employee_id);
    return $stmt->execute();
}
function updateEmployee($data)
{
    global $forum;

    $sql = "UPDATE employee SET username = :username, Name = :Name, email = :email, password = :password, role = :role WHERE employee_id = :employee_id";
    $stmt = $forum->prepare($sql);

    $stmt->bindValue(':username', $data['username']);
    $stmt->bindValue(':Name', $data['Name']);
    $stmt->bindValue(':email', $data['email']);
    $stmt->bindValue(':password', $data['password']);
    $stmt->bindValue(':role', $data['role']);
    $stmt->bindValue(':employee_id', $data['employee_id']);

    try {
        return $stmt->execute();
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
        return false;
    }
}