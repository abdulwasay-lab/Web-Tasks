<?php
// Path to your Access database file - update this to match your setup
$dbFile = "C:\\xampp\\htdocs\\studentform\\database.accdb";

$dsn = "odbc:Driver={Microsoft Access Driver (*.mdb, *.accdb)};Dbq=$dbFile;";

try {
    $conn = new PDO($dsn);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Collect form data
    $name  = $_POST['name'];
    $reg   = $_POST['reg'];
    $dob   = $_POST['dob'];
    $email = $_POST['email'];

    // Prepared statement (prevents SQL injection)
    $stmt = $conn->prepare("INSERT INTO Students (Name, RegNo, DOB, Email) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $reg, $dob, $email]);

    echo "Data saved successfully!";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
