<!-- 
1️⃣ JSON আসলে কী?
JSON → JavaScript Object Notation
এটা হচ্ছে data লেখার একটা format – যেটা প্রায় সব programming language বুঝতে পারে। 
-> Server আর Frontend (JavaScript) – একে অপরকে data পাঠানোর জন্য যে common language ব্যবহার করে
👉 মনে রাখবে: JSON শুধু data structure, এর মধ্যে function, comment ইত্যাদি থাকে না।

2️⃣ PHP কেন JSON ব্যবহার করে?

তুমি PHP দিয়ে API বানাবে → JavaScript/React/Android app data নেবে → JSON দিয়ে পাঠানো লাগবে।

PHP script JS থেকে data পাবে → JSON format এ আসবে → PHP সেটা read করবে।

অনেক সময় ফাইলেও JSON data রাখা হয় (config, dummy data, ইত্যাদি)।

তাই দুইটা main কাজ শিখতে হবে:

PHP data → JSON বানানো → json_encode()

JSON → PHP data বানানো → json_decode()
-->

<!-- 3️⃣ PHP → JSON : json_encode() -->
<?php 
// $user = [
//     "name" => "Saikat",
//     "age" => 20,
//     "skills" => ["PHP", "JavaScript"],
//     "is_student" => true
// ];


// $json = json_encode($user);
// echo $json;

// pretty print korte chaile
// $json = json_encode($user, JSON_PRETTY_PRINT);
// echo "<pre>$json</pre>";

?>

<!-- 
4️⃣ JSON → PHP : json_decode()
এবার ধরো তুমি এই JSON টা পেয়েছো:
 -->

 <?php 
$json = '{
    "name": "Saikat",
    "age": 20,
    "skills": ["PHP", "JavaScript"],
    "is_student": true
}';

$data = json_decode($json); // 2nd parameter নাই

echo $data->name;      // "Saikat"
echo "<br/>";
echo $data->age;       // 20
echo "<br/>";
echo $data->skills[0]; // "PHP"

// (B) Associative Array আকারে চাইলে

$data = json_decode($json, true); // 2nd parameter = true
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo " Associative array :- ";
echo "<br/>";
echo $data['name'];       // "Saikat"
echo "<br/>";
echo $data['skills'][1];  // "JavaScript"

?>