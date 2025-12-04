<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session set</title>
</head>
<body>
        <form action="" method="POST">
        <input type="text" name="user" placeholder="Session set">
        <br />
        <br />
        <br />
        <button name="button" value="set">Session set</button>
        <br />
        <br />
        <button name="button" value="display">Display Session</button>
        <br />
        <br />
        <button name="button" value="delete">Delete session</button>
        <br />
        <br />
    </form>
</body>
</html>

<?php 

if (isset($_POST['button'])) {
   if ($_POST['button'] == 'set') {
        $val = $_POST['user'];
        $_SESSION['user'] =  $val;
        echo "Session is set";
   }
}

if (isset($_POST['button'])) {
    if ($_POST['button'] == 'display') {
        echo  $_SESSION['user'];
    }
}
if (isset($_POST['button'])) {
    if ($_POST['button'] == 'delete') {
        session_unset();
        session_destroy();
    }
}


?>