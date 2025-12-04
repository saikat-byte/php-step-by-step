<?php 
echo "Line 1<br>";
goto jumpHere;

echo "Line 2<br>"; // এই লাইন কখনো চলবে না

jumpHere:
echo "Jumped to here!";
?>