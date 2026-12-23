<?php
ob_start();
?>
 
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Staff</h2>
        <p class="text-muted mb-0">Manage and track all your staff information</p>
    </div>
</div>
 
<div class="card shadow-sm mb-4">
    <div class="card-body">
 
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?php echo isset($astaff) ? 'Edit Staff' : 'Staff Form'; ?>
                </h5>
                <small class="text-muted">Fill in the details of a staff</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>
         
        <hr>
 
        <form action="<?= BASE_URL ?>staffcontroller/<?= isset($astaff) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
            <?php if (isset($astaff)): ?>
                <input type="hidden" name="original_staff_num" value="<?php echo htmlspecialchars($astaff['fld_staff_num']); ?>">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-3">
                    <label for="pid" class="form-label">Staff ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="staff_num" id="pid" type="text" class="form-control" placeholder="Enter Staff ID" value="<?php echo isset($astaff) ? htmlspecialchars($astaff['fld_staff_num']) : ''; ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Staff ID.
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="staff_name" id="name" type="text" class="form-control" placeholder="Enter Staff Name" value="<?php echo isset($astaff) ? htmlspecialchars($astaff['fld_staff_name']) : ''; ?>" required>
                    <div class="invalid-feedback">
                        Please enter the staff name.
                    </div>
                </div>
        
                <div class="col-md-3">
                    <label for="staff_phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <input name="staff_phone" id="staff_phone" type="text" class="form-control" placeholder="Enter Phone Number" value="<?php echo isset($astaff) ? htmlspecialchars($astaff['fld_staff_phone']) : ''; ?>" required>
                    <div class="invalid-feedback">
                        Please enter a phone number.
                    </div>
                </div>
 
                <div class="col-md-3">
                    <label for="staff_email" class="form-label">Email Address <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="staff_email" id="staff_email" type="email" class="form-control" placeholder="Enter Email Address" value="<?php echo isset($astaff) ? htmlspecialchars($astaff['fld_staff_email']) : ''; ?>" required>
                    <div class="invalid-feedback">
                        Please enter a valid email address.
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="staff_password" class="form-label">
                        Password
                        <?php if (!isset($astaff)): ?>
                            <span class="text-danger" aria-hidden="true">*</span>
                        <?php endif; ?>
                    </label>
                    <input name="staff_password" id="staff_password" type="password" class="form-control" placeholder="<?php echo isset($astaff) ? 'Leave blank to keep current password' : 'Enter Password'; ?>" <?php echo isset($astaff) ? '' : 'required'; ?>>
                    <div class="invalid-feedback">
                        Please enter a password.
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="staff_role" class="form-label">Role <span class="text-danger" aria-hidden="true">*</span></label>
                    <select name="staff_role" id="staff_role" class="form-select" required>
                        <option value="Normal Staff" <?php echo (isset($astaff) && $astaff['fld_staff_role'] === 'Normal Staff') ? 'selected' : ''; ?>>Normal Staff</option>
                        <option value="Admin" <?php echo (isset($astaff) && $astaff['fld_staff_role'] === 'Admin') ? 'selected' : ''; ?>>Admin</option>
                    </select>
                    <div class="invalid-feedback">
                        Please select a role.
                    </div>
                </div>
            </div>
             
            <hr class="mt-4 mb-3">
             
            <div>
                <button type="submit" name="<?= isset($astaff) ? 'update' : 'create' ?>" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= isset($astaff) ? 'Update' : 'Create' ?>
                </button>
                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
  
        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Staff List
                </h5>
                <small class="text-muted">View and manage all staffs</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?php echo count($staffs); ?> items</span>
            </div>
        </div>
 
        <hr>
 
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable">
                <thead class="table-dark">
                    <tr>
                        <th>Staff ID</th>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Email Address</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($staffs)): ?>
                        <?php foreach ($staffs as $staff): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($staff['fld_staff_num']); ?></td>
                                <td><?php echo htmlspecialchars($staff['fld_staff_name']); ?></td>
                                <td><?php echo htmlspecialchars($staff['fld_staff_phone']); ?></td>
                                <td><?php echo htmlspecialchars($staff['fld_staff_email']); ?></td>
                                <td>
                                    <?php if (($staff['fld_staff_role'] ?? 'Normal Staff') === 'Admin'): ?>
                                        <span class="badge bg-danger">Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Normal Staff</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL; ?>staffcontroller/edit/<?php echo htmlspecialchars($staff['fld_staff_num']); ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>staffcontroller/delete/<?= htmlspecialchars($staff['fld_staff_num']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>