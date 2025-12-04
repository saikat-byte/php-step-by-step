<?php 
// Assotiative array


$userDetails = ['name'=>"Saikat","age"=>18, "city"=>"guskara","dist"=>"burdwan","state"=>"west bengal", "country"=>"India"];

foreach($userDetails as $key=>$user){

    echo $key. "=>" . $user . " " . "<br/>";
}




?>