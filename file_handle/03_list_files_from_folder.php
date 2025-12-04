<!-- 
 1. Use the path and get the files array
 2. Remove extra elements.
 3. Use each loop for the display list. 
-->

<?php

$path = "files";
// scandr() folder er modhye file scan kore
$items = scandir($path);
// array _diff() array er modhye thaka element remove kore.
$items = array_diff($items, [".", ".."]);
// print_r($items);

foreach ($items as $item) {
    echo "<a href=./files/$item>$item</a>";
    echo "<br/>";
}


?>