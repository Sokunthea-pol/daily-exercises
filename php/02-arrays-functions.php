<?php
// 02-arrays-functions.php

// ១. Array ធម្មតា (Indexed Array)
$fruits = ["Apple", "Banana", "Orange", "Mango"];
echo "ផ្លែឈើទី២ គឺ៖ " . $fruits[1] . "<br>"; // ចាំថាការរាប់ចាប់ផ្តើមពី 0

// ២. Array បែប Key-Value (Associative Array)
$student = [
    "name" => "Sokunthea",
    "major" => "Computer Science",
    "gpa" => 3.5
];
echo "និស្សិតឈ្មោះ " . $student["name"] . " មាន GPA " . $student["gpa"] . "<br><br>";

// ៣. Function (មុខងារ) ដើម្បីគណនា
function calculateGPA($score1, $score2, $score3) {
    $total = $score1 + $score2 + $score3;
    $average = $total / 3;
    return round($average, 2); // បង្គត់ទៅ ២ តំណែង
}

// ហៅ Function មកប្រើ
$myGPA = calculateGPA(85, 90, 78);
echo "GPA របស់ខ្ញុំគឺ៖ " . $myGPA . "<br>";

// ៤. Function សម្រាប់ពិនិត្យ Email
function isValidEmail($email) {
    // ប្រើ filter_var ដែលជា built-in function របស់ PHP
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "អ៊ីមែល " . $email . " គឺត្រឹមត្រូវ។<br>";
    } else {
        return "អ៊ីមែល " . $email . " គឺមិនត្រឹមត្រូវទេ។<br>";
    }
}

// សាកល្បងតេស្ត
echo isValidEmail("sokunthea@gmail.com");
echo isValidEmail("sokunthea_gmail.com"); // ខុស ព្រោះគ្មាន @
?>
