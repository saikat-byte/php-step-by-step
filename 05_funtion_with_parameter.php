
<style>
    .h1Color {
        color: #6b1515ff;
    }
</style>

<?php 


// function sum($a,$b){
//     echo $a+$b;
//     echo "<br>";
// }

// sum(10,20);
// sum(50,20);




function userData($name, $color){
    echo "<h1 class='$color'>$name</h1>";
}


userData('Saikat Golder', 'h1Color');
?>