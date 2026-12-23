<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$result = ['id' => '', 'user' => '', 'email' => '', 'comment' => ''];

$get_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($get_id !== false && $get_id !== null && $get_id > 0) {
  require_once "db.php";
  try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT * FROM myguestbook WHERE id = :record_id");
    $stmt->bindParam(':record_id', $get_id, PDO::PARAM_INT);

    $stmt->execute();
    $fetched = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($fetched) {
      $result = $fetched;
    }
  }
  catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
  }
  $conn = null;
}

if (isset($_POST['edit_form'])) {
  $id      = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
  $name    = trim($_POST['name'] ?? '');
  $email   = trim($_POST['email'] ?? '');
  $comment = trim($_POST['comment'] ?? '');

  if (!$id || $id <= 0 || $name === '' || $comment === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['flash_error'] = "Please enter a valid name, email address, and comment.";
    $result['id']      = $id ?: ($get_id ?: '');
    $result['user']    = $name;
    $result['email']   = $email;
    $result['comment'] = $comment;
  } else {
    require_once "db.php";
    try {
      $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
      $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

      $stmt = $conn->prepare("UPDATE myguestbook SET user = :name, email = :email,
        comment = :comment WHERE id = :record_id");

      $stmt->bindParam(':name', $name, PDO::PARAM_STR);
      $stmt->bindParam(':email', $email, PDO::PARAM_STR);
      $stmt->bindParam(':comment', $comment, PDO::PARAM_STR);
      $stmt->bindParam(':record_id', $id, PDO::PARAM_INT);

      $stmt->execute();

      $_SESSION['flash_message'] = "Comment updated successfully!";
      header("Location: list.php");
      exit();
    }
    catch(PDOException $e) {
      echo "Error: " . $e->getMessage();
    }
    $conn = null;
  }
}
?>