<?php
// arrays 
// numbers 
$numbers = [1, 2, 3, 4, 5];

// associative array
$person = [
    'name' => 'John',
    'age' => 30,
    'city' => 'New York'
];

echo "Name: " . $person['name'] . "<br>";
echo "Age: " . $person['age'] . "<br>"; 
echo "City: " . $person['city'] . "<br>";

echo "<br>================================<br>";

// multi-dimensional array
// $students = [
//     [
//         'name' => 'Alice',
//         'age' => 20,
//         'grade' => 'A'
//     ],
//     [
//         'name' => 'Bob',
//         'age' => 22,
//         'grade' => 'B'
//     ],
//     [
//         'name' => 'Charlie',
//         'age' => 21,
//         'grade' => 'A'
//     ]
// ];

// // echo with cards of students
// foreach($students as $key => $student){
//     echo "Student " . ($key + 1) . ":<br>";
//     echo "Name: " . $student['name'] . "<br>";
//     echo "Age: " . $student['age'] . "<br>";
//     echo "Grade: " . $student['grade'] . "<br>";
//     echo "<br>-----------------------------<br>";
// }

// CRUD operations on arrays (CRUD = Create, Read, Update, Delete)
// create
$students[] = [
    'name' => 'Mohamed',
    'age' => 23,
    'grade' => 'C'
];
$students[] = [
    'name' => 'Ibrahim',
    'age' => 19,
    'grade' => 'A'
];
// $students[] = [
//     'name' => 'Tamer',
//     'age' => 20,
//     'grade' => 'B'
// ];

array_push($students, [
    'name' => 'Tamer',
    'age' => 20,
    'grade' => 'B'
]);

// var_dump($students); // to see the array

echo "<br>================================<br>";
echo "Total students before update/delete: " . count($students) . "<br>";


// read
foreach($students as $key => $student){
    echo "Student " . ($key + 1) . ":<br>";
    echo "Name: " . $student['name'] . "<br>";
    echo "Age: " . $student['age'] . "<br>";
    echo "Grade: " . $student['grade'] . "<br>";
    echo "<br>-----------------------------<br>";
}

// update
$students[0]['name'] = 'Ahmed';
$students[0]['age'] = 25;
$students[0]['grade'] = 'A';

// delete
// unset($students[1]);
array_splice($students, 1, 1); // to delete the second element



echo "<br>================================<br>";
echo "Total students after update/delete: " . count($students) . "<br>";

var_dump($students); // to see the array

// search for a student by name
$search_name = 'Tamer';
$found_student = null;
// in_array() function to search for a student by name
$result = array_filter($students, function($student) use ($search_name){
    return $student['name'] === $search_name;
});

// print_r($result);
echo "<br>================================<br>";

echo json_encode($result); // to see the result in json format
echo "<br>================================<br>";

// search with in_array()
if(in_array($search_name, array_column($students, 'name'))){
    echo "$search_name is found";
    }else{
        echo "$search_name is not found";
        }
        
        echo "<br>================================<br>";
// search with array_search
$index = array_search($search_name, array_column($students, 'name'));
if($index !== false){
    echo "$search_name is found at index $index"."<br>";
    echo "Student details: <br>";
    // var_dump($students); // to see the result in json format
    echo "Name: " . $students[$index]['name'] . "<br>";
    echo "Age: " . $students[$index]['age'] . "<br>";
    echo "Grade: " . $students[$index]['grade'] . "<br>";
    }else{
        echo "$search_name is not found";
        }
?>