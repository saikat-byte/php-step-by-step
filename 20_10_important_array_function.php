<?php 
// How to check variablearray or not? use is_array() is true show = 1, or nothing
// 1. is_array 
$users = ["Ram", "Shyam","Kamal", "Karim","Shyam"];
$user = ["name"=>"saikat", "age"=>18, "email"=>"saikat@gmail.com"];
// echo is_array($users);

// 2. count()
// echo count($users);

// 3. unset() Array theke kono element ber kora
//  unset($users[2]);
//  print_r($users);

// 4. array_push() element last add
// array_push($users,"Swapan");
// print_r($users);

// 5. array_pop() last element delete
// array_pop($users);
// print_r($users);

// 6. array_keys() to findkey name
// print_r(array_keys($user));

// 7.   array to string convert
// echo implode($users);

// 8. string to array convert
// $str= "Hello how are you";
// print_r(explode(" ", $str));

// 9. array merge
// print_r(array_merge($users, $user));

// 10. Duplicate element remove
// print_r(array_unique($users));



?>