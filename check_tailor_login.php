<?php
require_once 'config.php';
echo "<h2>Tailor Login Diagnostic</h2>";
$tailor_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$result = $conn->query("SELECT id, name, pin_code, LENGTH(pin_code) as pin_len FROM tailors WHERE id = $tailor_id");
if($row = $result->fetch_assoc()) {
    echo "Tailor ID: {$row['id']}<br>";
    echo "Name: {$row['name']}<br>";
    echo "Stored PIN: '{$row['pin_code']}' (length: {$row['pin_len']})<br>";
    echo "PIN type: " . (is_numeric($row['pin_code']) ? "number" : "string") . "<br>";
    
    // Test trim and string conversion
    $clean_pin = trim((string)$row['pin_code']);
    echo "Trimmed string PIN: '$clean_pin'<br>";
    
    // Test with a test PIN
    $test_pin = '1234'; // change to actual PIN
    if($test_pin === $clean_pin) {
        echo "<span style='color:green'>Match: Login would succeed.</span>";
    } else {
        echo "<span style='color:red'>Mismatch: Stored PIN '$clean_pin' vs entered '$test_pin'</span>";
    }
} else {
    echo "No tailor with ID $tailor_id";
}
?>