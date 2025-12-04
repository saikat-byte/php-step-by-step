<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie request</title>
</head>

<body>
    <form action="" method="POST">
        <input type="text" name="user" placeholder="Enter user name">
        <br />
        <br />
        <br />
        <button name="button" value="set">Set cookie</button>
        <br />
        <br />
        <button name="button" value="display">Display cookie</button>
        <br />
        <br />
        <button name="button" value="delete">Delete cookie</button>
        <br />
        <br />
    </form>
</body>

</html>

<?php


if (isset($_POST['button'])) {
    if ($_POST['button'] == 'set') {
        $val = $_POST['user'];
        setcookie('user_name', $val, time() + (3600));
        echo "Cookie is set";
    }

    if ($_POST['button'] == 'display') {
        if (isset($_COOKIE['user_name'])) {
            echo $_COOKIE['user_name'];
        }
    }
    if ($_POST['button'] == 'delete') {
        if (isset($_COOKIE['user_name'])) {
            setcookie('user_name','',-1);
        }
    }
}



?>