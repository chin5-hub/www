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
          <h1 class="h3 card-title mb-4"><?= isset($result['id']) ? 'Edit Guestbook Entry' : 'Add Guestbook Entry'; ?></h1>

          <form method="post" action="<?= BASE_URL ?>guestbookcontroller/save">
            <input type="hidden" name="id" value="<?= $result['id'] ?? ''; ?>">

            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control" id="name" name="name" size="40" value="<?= htmlspecialchars($result['user'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" size="25" value="<?= htmlspecialchars($result['email'] ?? ''); ?>" required>
            </div>

            <div class="mb-4">
              <label for="comment" class="form-label">Comments</label>
              <textarea class="form-control" id="comment" name="comment" cols="30" rows="8" required><?= htmlspecialchars($result['comment'] ?? ''); ?></textarea>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" name="add_form" class="btn btn-primary"><?= isset($result['id']) ? 'Update' : 'Add a New Comment'; ?></button>
              <button type="reset" class="btn btn-outline-secondary">Reset</button>
              <a href="<?= BASE_URL ?>guestbookcontroller" class="btn btn-link ms-auto">Home</a>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>