<?php
session_start();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id !== false && $id !== null &&$id > 0) {
  require_once "db.php";
  try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt =$conn->prepare("DELETE FROM myguestbook WHERE id = :record_id");
    $stmt->bindParam(':record_id',$id, PDO::PARAM_INT);

    $stmt->execute();

    $_SESSION['flash_message'] = "Entry deleted successfully!";
    header("Location: list.php");
    exit();
  }
  catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
  }
  $conn = null;
} else {
  $_SESSION['flash_error'] = "Invalid record ID.";
  header("Location: list.php");
  exit();
}
?>