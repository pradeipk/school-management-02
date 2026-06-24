<?php
/**
 * Password Hash Generator
 * Use this to generate bcrypt hashes for new passwords
 * Once you have the hash, update the database directly
 */

$password = "Admin@123"; // Change this to your desired password

// Generate bcrypt hash (cost 10)
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

echo "Password: " . htmlspecialchars($password) . "<br>";
echo "Hash: " . htmlspecialchars($hash) . "<br><br>";

// Display the SQL update statement
echo "Copy and execute this SQL to update the admin password:<br>";
echo "<code>";
echo "UPDATE `admin` SET `password` = '" . htmlspecialchars($hash) . "' WHERE `email` = 'admin@school.com';<br>";
echo "</code>";

// For Teachers
echo "<hr>";
echo "<h3>For Teachers:</h3>";
$teacher_password = "Teacher@123";
$teacher_hash = password_hash($teacher_password, PASSWORD_BCRYPT, ['cost' => 10]);
echo "Password: " . htmlspecialchars($teacher_password) . "<br>";
echo "Hash: " . htmlspecialchars($teacher_hash) . "<br><br>";
echo "<code>";
echo "UPDATE `teachers` SET `password` = '" . htmlspecialchars($teacher_hash) . "';<br>";
echo "</code>";

// For Students
echo "<hr>";
echo "<h3>For Students:</h3>";
$student_password = "Student@123";
$student_hash = password_hash($student_password, PASSWORD_BCRYPT, ['cost' => 10]);
echo "Password: " . htmlspecialchars($student_password) . "<br>";
echo "Hash: " . htmlspecialchars($student_hash) . "<br><br>";
echo "<code>";
echo "UPDATE `students` SET `password` = '" . htmlspecialchars($student_hash) . "';<br>";
echo "</code>";
?>
