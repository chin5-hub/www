<?php
session_start();
require_once "db.php";
 
try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
  $stmt = $conn->prepare("SELECT * FROM myguestbook");
  $stmt->execute();
 
  $result = $stmt->fetchAll();
}
catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}
$conn = null;
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Guestbook</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<main class="container py-5">
  <div class="mb-4">
    <h1 class="h3 mb-3">Guestbook entries</h1>
    <div>
      <a class="btn btn-primary me-2 mb-2" href="form.php">Add a comment</a>
      <a class="btn btn-outline-secondary mb-2" href="index.php">Home</a>
    </div>
  </div>

  <?php if (isset($_SESSION['flash_message'])): ?>
    <div class="alert alert-success" role="alert">
      <?= htmlspecialchars($_SESSION['flash_message'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php unset($_SESSION['flash_message']); ?>
  <?php endif; ?>

  <?php if (isset($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger" role="alert">
      <?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
  <?php endif; ?>

  <ol class="list-group shadow-sm">
    <?php
foreach($result as $index => $row) {
?>
  <li class="list-group-item p-4">
    <span class="fw-semibold me-2"><?= $index + 1 ?>.</span>
    <h2 class="d-inline h5 fw-semibold mb-2"><?= htmlspecialchars($row["user"], ENT_QUOTES, 'UTF-8') ?></h2>
    <div class="mb-3">
      <span class="text-primary"><?= htmlspecialchars($row["email"], ENT_QUOTES, 'UTF-8') ?></span>
      <span class="badge text-bg-light border text-secondary ms-2"><?= htmlspecialchars($row["postdate"], ENT_QUOTES, 'UTF-8') ?></span>
      <span class="badge text-bg-light border text-secondary ms-1"><?= htmlspecialchars($row["posttime"], ENT_QUOTES, 'UTF-8') ?></span>
    </div>
    <div class="bg-light rounded p-3 mb-3">
      <blockquote class="blockquote fst-italic mb-0 text-break">
        <p class="mb-0">“<?= htmlspecialchars($row["comment"], ENT_QUOTES, 'UTF-8') ?>”</p>
      </blockquote>
    </div>
    <div>
      <a href="edit.php?id=<?= htmlspecialchars($row["id"], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline-primary me-2">Edit</a>
      <a href="delete.php?id=<?= htmlspecialchars($row["id"], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this entry?')">Delete</a>
    </div>
  </li>
<?php
}
?>
  </ol>
</main>

</body>
</html>