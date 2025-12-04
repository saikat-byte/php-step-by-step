<?php

// $students = [
//     [1,'Saikat','Kolkata','Westbengal'],
//     [2,'Kamal','Burdwan','Westbengal'],
//     [3,'Arun','Medinipur','Westbengal'],
//     [4,'Bijoy','Kishangounge','Bihar'],
//     [5,'Radhe','Bangalore','Karnatak']
// ];
// echo "<table border=1>";
// for ($i=0; $i <count($students) ; $i++) { 
// echo "<tr>";
//     for ($j=0; $j < count($students[$i]) ; $j++) { 
//        echo "<td>";
//         echo $students[$i][$j];
//         echo "</td>";
//     }
//     echo "</td>";
// }
// echo "</table";



$students = [
    [
        "name"   => "Rahul",
        "class"  => 7,
        "marks"  => ["math" => 85, "science" => 78, "english" => 92],
        "address" => ["city" => "Kolkata", "pin" => 700001]
    ],
    [
        "name"   => "Ayesha",
        "class"  => 8,
        "marks"  => ["math" => 90, "science" => 88, "english" => 95],
        "address" => ["city" => "Delhi", "pin" => 110001]
    ],
    [
        "name"   => "Vikram",
        "class"  => 7,
        "marks"  => ["math" => 70, "science" => 75, "english" => 80],
        "address" => ["city" => "Mumbai", "pin" => 400001]
    ]
];
?>

<table border="1" cellspacing="0" cellpadding="8">
    <tr>
        <th>Sl</th>
        <th>Name</th>
        <th>Class</th>
        <th>Math</th>
        <th>Science</th>
        <th>English</th>
        <th>City</th>
        <th>Pin</th>
    </tr>

    <?php foreach($students as $key=> $student){ ?>
        <tr>
            <td> <?= $key +1; ?> </td>
            <td> <?= $student["name"]; ?> </td>
            <td> <?= $student["class"]; ?> </td>
            <td> <?= $student["marks"]["math"]; ?> </td>
            <td> <?= $student["marks"]["english"]; ?> </td>
            <td> <?= $student["marks"]["science"]; ?> </td>
            <td> <?= $student["address"]["city"]; ?> </td>
            <td> <?= $student["address"]["pin"]; ?> </td>
        </tr>

    <?php }; ?>
</table>
