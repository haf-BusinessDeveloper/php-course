<?php

// التحكم في تدفق البرنامج (Control Structures)
// if statement
// test if is a man or a woman
$gender = "male"; // female
if ($gender == "male") {
    echo "Hello Mr.";
} else {
    echo "Hello Ms.";
}
echo "<br>================================<br>";
// ex:2
$age = 17;
if ($age < 18) {
    echo "أنت قاصر.";
} elseif ($age >= 18 && $age < 65) {
    echo "أنت بالغ.";
} else {
    echo "أنت مسن.";
}
echo "<br>================================<br>";

// ex3 : grades
$grade = 75;

echo "Your grade is: " . $grade . "<br>";
echo "Your grade is: ";

if ($grade >= 90) {
    echo "ممتاز";
} elseif ($grade >= 80 && $grade < 90) {
    echo "جيد جدا";
} elseif ($grade >= 70 && $grade < 80) {
    echo "جيد";
} elseif ($grade >= 60 && $grade < 70) {
    echo "مقبول";
} else {
    echo "راسب";
}
echo "<br>================================<br>";


// switch statement
// sentax:
// switch (expression) {
//     case value1:
//         // code to be executed if expression matches value1
//         break;
//     case value2:
//         // code to be executed if expression matches value2
//         break;
//     default:
//         // code to be executed if expression doesn't match any case
// }
// test if is a man or a woman
$gender = "male"; // female
switch ($gender) {
    case "male":
        echo "Hello Mr.";
        break;
    case "female":
        echo "Hello Ms.";
        break;
    default:
        echo "Hello";
}
echo "<br>================================<br>";

// ex:2
$age = 17;
switch ($age) {
    case ($age < 18):
        echo "أنت قاصر.";
        break;
    case ($age >= 18 && $age < 65):
        echo "أنت بالغ.";
        break;
    default:
        echo "أنت مسن.";
}
echo "<br>================================<br>";    
// ex3 : grades
$grade = 75;

echo "Your grade is: " . $grade . "<br>";
echo "Your grade is: ";

switch ($grade) {
    case ($grade >= 90):
        echo "ممتاز";
        break;
    case ($grade >= 80 && $grade < 90):
        echo "جيد جدا";
        break;
    case ($grade >= 70 && $grade < 80):
        echo "جيد";
        break;
    case ($grade >= 60 && $grade < 70):
        echo "مقبول";
        break;
    default:
        echo "راسب";
}
echo "<br>================================<br>";


// for loop
for ($i = 1; $i <= 5; $i++) {
    echo "The number is: " . $i . "<br>";
}

echo "<br>================================<br>";
// ex:2
// جدول الضرب بإستخدام حلقة for loop
for ($i = 1; $i <= 10; $i++) {
    for ($j = 1; $j <= 10; $j++) {
        echo $i . " x " . $j . " = " . $i * $j . "<br>";
    }
    echo "<br>";
}
echo "<br>================================<br>";


// while loop
$i = 1;
while ($i <= 5) {
    echo "The number is: " . $i . "<br>";
    $i++;
}
echo "<br>================================<br>";
// ex:2
// جدول الضرب بإستخدام حلقة while loop
$i = 1;
while ($i <= 10) {
    $j = 1;
    while ($j <= 10) {
        echo $i . " x " . $j . " = " . $i * $j . "<br>";
        $j++;
    }
    echo "<br>";
    $i++;
}


// do-while Loop
$i = 1;
do {
    echo "The number is: " . $i . "<br>";
    $i++;
} while ($i <= 5);
echo "<br>================================<br>";
// ex:2
// جدول الضرب بإستخدام حلقة do-while loop
$i = 1;
do {
    $j = 1;
    do {
        echo $i . " x " . $j . " = " . $i * $j . "<br>";
        $j++;
    } while ($j <= 10);
    echo "<br>";
    $i++;
} while ($i <= 10);


echo "<br>================================<br>";

// foreach Loop
$fruits = ["apple", "banana", "orange"];
foreach ($fruits as $item) {
    echo "The fruit is: " . $item . "<br>";
}

echo "<br>================================<br>";
for($i = 0; $i < count($fruits); $i++) {
    echo "The fruit is: " . $fruits[$i] . "<br>";
    }
    
    echo "<br>================================<br>";

for ($i = 0; $i < 10; $i++) {
    if ($i == 5) {
        continue; // تخطي
    }
    echo $i . "<br>";
}

?>