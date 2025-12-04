<?php 

print_r($_FILES);

if (isset($_FILES['user_photo'])) {
 $path = $_FILES['user_photo']['name'];
$uploads_path = "./uploads/".$path;

if (move_uploaded_file($_FILES['user_photo']['tmp_name'], $uploads_path)) {
    echo "File uploaded successfully";
}else{
    echo "File uploaded failed";
}

}else{
    die("No file found");
}

?>