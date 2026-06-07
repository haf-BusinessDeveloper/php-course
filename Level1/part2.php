<?php
//  المعاملات الحسابية (Arithmetic)
// $a = 11;
// $b = 5;
// echo "a + b = " . ($a + $b) . "<br>"; // 15
// echo "a - b = " . ($a - $b) . "<br>"; // 5
// echo "a * b = " . ($a * $b) . "<br>"; // 50
// echo "a / b = " . ($a / $b) . "<br>"; // 2
// // شرح a % b هو باقي قسمة a على b
// echo "a % b = " . ($a % $b) . "<br>"; // 0
// echo "a ** 2 = " . ($a ** 2) . "<br>"; // 100

// شرح  معاملات التعيين (Assignment)
$x = 10; // تعيين القيمة 10 للمتغير x
$x += 5; // x = x + 5 => 15
$x -= 3; // x = x - 3 => 12
$x *= 2; // x = x * 2 => 24
$x /= 4; // x = x / 4 => 6
$x %= 3; // x = x % 3 => 0
echo "The final value of x is: " . $x; // 0
echo "<br>================================<br>";

// شرح  معاملات المقارنة (Comparison) 
$a = 5;
$b = 10;
$c = "5";
echo "a == b: " . ($a == $b) . "<br>"; // false
echo "a == c: " . ($a == $c) . "<br>"; // true
echo "a === c: " . ($a === $c) . "<br>"; // false
echo "a != b: " . ($a != $b) . "<br>"; // true
echo "a > b: " . ($a > $b) . "<br>"; // false
echo "a < b: " . ($a < $b) . "<br>"; // true
echo "a >= b: " . ($a >= $b) . "<br>"; // false
echo "a <= b: " . ($a <= $b) . "<br>"; // true
echo "<br>================================<br>";

// شرح  معاملات المنطقية (Logical)
$is_admin = true;
$is_logged_in = false;

echo "is_admin && is_logged_in: " . ($is_admin && $is_logged_in) . "<br>"; // true
echo "is_admin || is_logged_in: " . ($is_admin || $is_logged_in) . "<br>"; // true
echo "!is_admin: " . (!$is_admin) . "<br>"; // false
echo "<br>================================<br>";

// test login 
$username = "admin1";
$password = "password123";


if ($username == "admin" && $password == "password123") {
    echo "Welcome, admin!";
    } else {
        echo "Invalid username or password.";
        }
        
        
        //  معاملات النصوص (String) 
        echo "<br>================================<br>";
        $first_name = "John";
        $last_name = "Doe";
$full_name = $first_name . " " . $last_name; // concatenation
echo "Full name: " . $full_name . "<br>"; // Full name: John Doe
echo "Length of full name: " . strlen($full_name) . "<br>"; // Length of full name: 9
echo "Uppercase full name: " . strtoupper($full_name) . "<br>"; // Uppercase full name: JOHN DOE
echo "Lowercase full name: " . strtolower($full_name) . "<br>"; // Lowercase full name: john doe

echo "<br>================================<br>";
//  معاملات المصفوفات (Array)
$numbers1 = array(1, 2, 3, 4, 5);
$numbers2 = array(6, 7, 8, 9, 10);
// $merged_numbers = array_merge($numbers1, $numbers2);
// concat two arrays
$merged_numbers = [...$numbers1, ...$numbers2]; // spread operator
print_r($merged_numbers); // Array ( [0] => 1 [1] => 2 [2] => 3 [3] => 4 [4] => 5 [5] => 6 [6] => 7 [7] => 8 [8] => 9 [9] => 10 )



?>