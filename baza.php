<?php 
$server = "127.0.0.1";
$dbUser = "root";
$dbPass = "";
$dbName = "projekt";

$conn = new mysqli($server, $dbUser, $dbPass, $dbName);

if ($conn->connect_error) {
  die("Błąd połączenia z bazą: " . $conn->connect_error);
}

?>

