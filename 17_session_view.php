<?php
session_start();


print_r($_SESSION['user_name']);
echo "<br>";
print_r($_SESSION['password']);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session view in html</title>
</head>
<body>
    <div>
        <h2>User name: <?php echo $_SESSION['user_name']; ?></h2>
        <h2>Password: <?php echo $_SESSION['password']; ?></h2>
    </div>
</body>
</html>