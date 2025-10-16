<?php
// ============1===========
// Define variables that will be used to connect to the database
$host = "localhost";
$username = "root";
$password = "Itsna";
$db = "db_modul2";
$port = 3307;

// ===========2============
// Define $conn to connect to the database
$conn = mysqli_connect($host, $username, $password, $db, $port);

if (!$conn) {
    die("Connection failed: " . $koneksi->mysqli_connect_error());
}
