<?php
$servername = "YOUR_INFINITYFREE_HOST"; 
$username = "YOUR_INFINITYFREE_USER";
$password = "YOUR_INFINITYFREE_PASSWORD";
$dbname = "YOUR_INFINITYFREE_DB_NAME";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
  }
  ?>