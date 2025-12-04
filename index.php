<?php 


echo "hello world";
echo "</br>";
if (isset($_COOKIE['fruit'])) {
   echo "Cookie is" . " " . $_COOKIE['fruit'];
}else{
    echo "cookie not set";
}

echo "</br>";
if (isset($_COOKIE['color'])) {
   echo "Cookie is" . " " . $_COOKIE['color'];
}else{
    echo "cookie not set";
}   


?>