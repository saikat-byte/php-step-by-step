<?php
// $filePath = "files/document.txt";
// $myFile = fopen($filePath, 'r') or die("Unable to open this file");
// echo fread($myFile, filesize($filePath));
// fclose($myFile);




if (isset($_FILES['file'])) {
    // print_r($_FILES['file']);
    $filePath = $_FILES['file']['tmp_name'];
    $myFile = fopen($filePath, 'r') or die("Unable to open this file");
    echo fread($myFile, filesize($filePath));
    fclose($myFile);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic FIle read</title>
</head>

<body>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="file" name="file">
        <br>
        <br>
        <button type="submit">Read file</button>
    </form>
</body>

</html>