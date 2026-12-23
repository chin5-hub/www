<?php
require_once "update.php";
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

<div class="container py-5">
  <div class="row">
    <div class="col-12 col-md-8 col-lg-6 mx-auto">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
          <h1 class="h3 card-title mb-4">Edit comment</h1>

          <?php if (isset($_SESSION['flash_error'])): ?>
            <div class="alert alert-danger" role="alert">
              <?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
          <?php endif; ?>
          
          <form method="post" action="">
            <div class="mb-3">
              <label for="name" class="form-label">Nama</label>
              <input type="text" class="form-control" id="name" name="name" size="40" required
                     value="<?= htmlspecialchars($result["user"] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" size="25" required
                     value="<?= htmlspecialchars($result["email"] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            
            <div class="mb-4">
              <label for="comment" class="form-label">Comments</label>
              <textarea class="form-control" id="comment" name="comment" cols="30" rows="8" required><?= htmlspecialchars($result["comment"] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            
            <input type="hidden" name="id" value="<?= htmlspecialchars($result["id"] ?? ($_GET['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            
            <input class="btn btn-primary me-2 mb-2" type="submit" name="edit_form" value="Modify Comment">
            <input class="btn btn-outline-secondary me-2 mb-2" type="reset" value="Reset">
            <a class="btn btn-outline-dark mb-2" href="list.php">Cancel</a>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>