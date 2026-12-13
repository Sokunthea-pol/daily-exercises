<?php
// 01-variables.php
// នេះជាលំហាត់ដំបូងរបស់ខ្ញុំ ដើម្បីរំលឹក PHP ឡើងវិញ

// 1. String (អក្សរ)
$name = "Sokunthea";
echo "Hello, my name is " . $name . "!<br>";

// 2. Integer (លេខគត់)
$age = 24;
echo "I am " . $age . " years old.<br>";

// 3. Float (លេខទសភាគ)
$price = 15.50;
echo "The price is $" . $price . "<br>";

// 4. Boolean (ពិត ឬ មិនពិត)
$isDeveloper = true;
if ($isDeveloper) {
    echo "I am a developer.<br>";
} else {
    echo "I am not a developer yet.<br>";
}

// 5. Array (បញ្ជី)
$skills = ["PHP", "Laravel", "MySQL"];
echo "My first skill to rebuild is: " . $skills[0] . "<br>";
?>
