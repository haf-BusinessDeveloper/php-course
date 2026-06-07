<?php 
if(!isset($_GET['name']) && !isset($_GET['age']) && !isset($_GET['salary'])) {
    echo "Please provide a name, age, and salary in the URL, e.g. ?name=YourName&age=YourAge&salary=YourSalary";
    exit;
}
$name = $_GET['name']; // "مدحت عبدالرحمن";
$age = $_GET['age']; // "25";
$salary = $_GET['salary']; // "50000";
echo "Hello $name, you are $age years old and your salary is $salary!";
define("PI", 3.14159);
echo "<br> The value of PI is: " . PI;

$PI = 565757;
echo "<br> The value of PI is: " . $PI;

const MAX_USERS = 100;
echo "<br> The maximum number of users is: " . MAX_USERS;
$MAX_USERS = 200;
echo "<br> The maximum number of users is: " . $MAX_USERS;


// simple calculator
function add($a, $b) {
    return $a + $b;
}
function subtract($a, $b) {
    return $a - $b;
}
function multiply($a, $b) {
    return $a * $b;
}
function divide($a, $b) {
    return $a / $b;
}
// test the calculator functions
echo "<h2> Simple Calculator Results: </h2>";
echo "<br> The result of adding 5 and 3 is: " . add(5, 3);
echo "<br> The result of subtracting 3 from 5 is: " . subtract(5, 3);
echo "<br> The result of multiplying 5 and 3 is: " . multiply(5, 3);
echo "<br> The result of dividing 9 by 3 is: " . divide(9, 3);

echo "<br>================================<br>";
function counter() {
    static $count = 0;
    $count++;
    echo $count;
}

counter(); // 1
echo "<br>";
counter(); // 2
echo "<br>";
counter(); // 3
// echo phpinfo();
echo "<br>================================<br>";

// Boolean: منطقي
$is_active = true;
$is_deleted = false;
echo $is_active; // 1
echo "<br>";
echo $is_deleted; // 0
echo "<br>================================<br>";

echo "test if '5' is an integer: " .is_int((int) '5'); // false
echo "<br>";
echo "test if 5 is an integer: " .is_int(5); // true
echo "<br>";


// array: مصفوفة
$fruits = array("apple", "banana", "orange");
echo "The first fruit is: " . $fruits[0]; 
echo "<br>";
echo "The second fruit is: " . $fruits[1]; 
echo "<br>";
echo "The third fruit is: " . $fruits[2]; 
echo "<br>";
echo "The number of fruits is: " . count($fruits); 
echo "<br>";
echo "The number of fruits is: " . sizeof($fruits); 

var_dump($fruits); // array(3) { [0]=> string(5) "apple" [1]=> string(6) "banana" [2]=> string(6) "orange" }

// test sum string plus integer
echo "<br>================================<br>";
echo "The result of adding '5' and 3 is: " . ("5" + 3); // 8
echo "<br>";

?>