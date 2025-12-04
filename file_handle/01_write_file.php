<!-- File handle a 3 te function 1. File open 2. File write 3. File close -->

<?php

// $fileName= "files/dummy.txt";
// $content = "this is dummy text";

// $file = fopen($fileName,"w") or die("Unable to create file");

// fwrite($file,$content);
// fclose($file);

// echo "File created successfully";

?>

<!DOCTYPE html>  
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File create dynamic</title>
</head>

<body>
    <form action="" method="POST">
        <input type="text" name="filename" placeholder="Enter file name">
        <br>
        <br>
        <textarea name="content" placeholder="Enter your message..." rows="5" cols="40"></textarea>
        <br>
        <br>

        <button name="">Create file</button>    
    </form>
</body>

</html>

<?php

if (isset($_POST['filename'])) {
    $fileName = "files/" . $_POST['filename'].".txt";
    $content = $_POST['content'];
    $file = fopen($fileName, "w") or die("Unable to create file");
    fwrite($file, $content);
    fclose($file);
    echo "File created successfully";
}

?>