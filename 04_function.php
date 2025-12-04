<?php 

// EASY Level

// একটা function বানাও sayHello() শুধু "Hello PHP" echo korbe 3 বার call করো

    // function sayHello(){
    //     echo "Hello PHP" . "<br>";
    // }

    // sayHello();
    // sayHello();
    // sayHello();

// 2. Hello With Name (1 parameter)

    // function greet($name){
    //     echo "Hello " . $name . "<br>";
    // }
    // greet("Saikat");
    // greet("Ethan");
    // greet("Sefali");


    // 3. Sum of Two Numbers (return)

    // function sum($num1,$num2){
    //     echo $num1 + $num2 ."<br>";
    // }

    // sum(23,12);
    // sum(3,2);
    // sum(267,67);


// 4. Even or Odd (if + function)


//    function isEven($num){
//         if ($num%2==0) {
//             echo "Even" . "<br>";
//         }else{
//             echo "Odd". "<br>";
//         }
//     }

//         isEven(12);
//         isEven(9);
//         isEven(78);

// 5. Maximum of Two

//    function maxOfTwo($a, $b){
//         if ($a>$b) {
//             return $a;
//         }elseif($b>$a){
//             return $b; 
//         }else{
//             return "Equal";
//         }
//     }

//    echo maxOfTwo(34,45);


// function getGrade($marks){
//     if ($marks >= 80) return "A+";
//     if ($marks >= 70 && $marks <=79) return "A";
//     if ($marks >= 60 && $marks <=69) return "A-";
//     return "Fail";
// }

// echo getGrade(85);
// echo "<br>";
// echo getGrade(73);
// echo "<br>";
// echo getGrade(64);
// echo "<br>";
// echo getGrade(54);

// Sum of 1 to N

// function sumToN($n){
//     $j = 1;
//     for ($i=1; $i <=$n ; $i++) { 
        
//         $j  = $j * $i;
//     }

//     return $j;
// }

// echo sumToN(5);

// // factorial
// function facto($n){
//     $j = 1;
//     for ($i=1; $i <=$n ; $i++) { 
        
//         $j  = $j * $i;
//     }

//     return $j;
// }
// echo facto(10);

// Count Vowels in a String

function countVowel($str){

    $vwl = ['a','e','i','o','u'];
    $count = 0;
    $str = strtolower($str);


        for ($i=0; $i < strlen($str) ; $i++) { 
          
            $chr = $str[$i];

           if (in_array($chr, $vwl)) {
            $count++;
           }
        }

        return $count;
}
echo countVowel('aeiou');

?>