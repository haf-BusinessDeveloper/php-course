<?php
function greet(string $name = "Guest"){
    if($name === "Guest"){
        return "Welcome, Guest! Please provide your name.";
    }
    return "Welcome $name";
}
// function great(string $name){
//     echo "Welcome $name";
// }

echo greet();
echo "<br>================================<br>";
// sum function
function sum(int $num1, int $num2){
    return $num1 + $num2;
    }
    echo sum(10,20);
    echo "<br>================================<br>";

    // sum and diff function
    function sum_diff(int $num1, int $num2){
        $sum = $num1 + $num2;
        $diff = $num1 - $num2;
        return [$sum, $diff];
        // return array($sum, $diff);
        }
        
list($sum, $diff) = sum_diff(10, 5);
echo "The sum is: $sum and the difference is: $diff";


$diff = function(int $num1, int $num2){
    return $num1 - $num2;
};

echo "<br>================================<br>";
echo $diff(200, 50);

?>