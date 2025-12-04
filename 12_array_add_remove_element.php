<?php 

$users = ["Anil","Amal"];

array_push($users, "Bimal", "Tony", "Rojina", "Viswas");

// array_pop($users);

// Multiple element remove
array_splice($users, -3);
echo "<pre>";
print_r($users);
echo "</pre>";


