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
    <div class="col-12 col-lg-10 mx-auto">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Guestbook Entries</h1>
        <div>
          <a class="btn btn-primary me-2" href="<?= BASE_URL ?>guestbookcontroller/form">Add New</a>
          <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>guestbookcontroller">Home</a>
        </div>
      </div>

      <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="ps-4">No.</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Date</th>
                  <th>Time</th>
                  <th>Comments</th>
                  <th class="pe-4">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                $i = 1;
                foreach($result as $row) { 
                ?>
                <tr>
                  <td class="ps-4"><?= $i++; ?></td>
                  <td><?= htmlspecialchars($row['user']); ?></td>
                  <td><?= htmlspecialchars($row['email']); ?></td>
                  <td class="text-nowrap"><?= $row['postdate']; ?></td>
                  <td><?= $row['posttime']; ?></td>
                  <td class="text-break" style="max-width: 250px;"><?= htmlspecialchars($row['comment']); ?></td>
                  <td class="pe-4">
                    <a class="btn btn-sm btn-outline-primary me-1" href="<?= BASE_URL ?>guestbookcontroller/form/<?= $row['id']; ?>">Edit</a>
                    <a class="btn btn-sm btn-outline-danger" href="<?= BASE_URL ?>guestbookcontroller/delete/<?= $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
                  </td>
                </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>