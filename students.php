<?php
include "header.php";

if (!file_exists("students.txt")) {
    echo "<p>No students found.</p>";
    include "footer.php";
    exit;
}

$students = file("students.txt");

echo "<h2>Student List</h2>";

foreach ($students as $student) {
    list($name, $email, $skills) = explode("|", $student);
    $skillsArray = explode(",", $skills);

    echo "<strong>Name:</strong> $name <br>";
    echo "<strong>Email:</strong> $email <br>";
    echo "<strong>Skills:</strong>";
    echo "<pre>";
    print_r($skillsArray);
    echo "</pre><hr>";
}

include "footer.php";
?>