<?php 

$users = ['Anil','Sunil','madhab','Kunal','Mamata','Hemanta','Supratap','Raju'];

foreach($users as $user){
    // if ($user == 'Hemanta') {
    //    break;
    // }
    // echo $user ."<br>";
    if ($user == 'Hemanta') {
       continue;
    }
    echo $user ."<br>";

}


?>