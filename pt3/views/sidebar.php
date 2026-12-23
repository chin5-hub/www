<div id="mySidebar" class="col-auto bg-dark text-white offcanvas-lg offcanvas-start">
        <div class="p-4">
          <a href="<?= BASE_URL ?>" class="text-white text-decoration-none">
            <div class="row">
              <h5 class="">WildHoney Co.</h5>
            </div>
          </a>
 
          <hr>
           
          <ul class="mynav nav nav-pills flex-column">
            <li class="nav-item mb-3 mt-2">
              <a href="<?= BASE_URL ?>" class="text-decoration-none text-white">
                <i class="bi bi-house-fill me-2"></i>
                Home
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="<?= BASE_URL ?>" class="text-decoration-none text-white">
                <i class="bi bi-bar-chart-line-fill me-2"></i>
                Dashboard
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="<?= BASE_URL ?>productcontroller" class="text-decoration-none text-white">
                <i class="bi bi-box-seam-fill me-2"></i>
                Products
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="<?= BASE_URL ?>customercontroller" class="text-decoration-none text-white">
                <i class="bi bi-person-badge-fill me-2"></i>
                Customers
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="<?= BASE_URL ?>staffcontroller" class="text-decoration-none text-white">
                <i class="bi bi-person-square me-2"></i>
                Staffs
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="<?= BASE_URL ?>ordercontroller" class="text-decoration-none text-white">
                <i class="bi bi-send-fill me-2"></i>
                Orders
              </a>
            </li>
          </ul>
 
          <hr>
             
          <?php
            $currentUser = $_SESSION['staff'] ?? null;
            $userName = $currentUser ? $currentUser['staff_name'] : 'Guest';
            $userEmail = $currentUser ? $currentUser['staff_email'] : 'Not logged in';
            $userRole = $currentUser ? $currentUser['staff_role'] : '';
          ?>
          <div class="dropdown">
            <a href="#" class="text-decoration-none text-white dropdown-toggle d-inline-block align-middle" data-bs-toggle="dropdown">
                 
              <div class="rounded-circle bg-secondary text-center d-inline-block align-middle"
                style="width: 50px; height: 50px; line-height: 50px;">
                <i class="bi bi-person-fill text-white fs-4"></i>
              </div>
               
              <div class="d-inline-block align-middle ms-2 text-start">
                <h6 class="mb-0 text-nowrap"><?= htmlspecialchars($userName) ?></h6>
                <small class="text-white-50 text-nowrap d-block"><?= htmlspecialchars($userEmail) ?></small>
                <?php if ($userRole !== ''): ?>
                  <span class="badge <?= $userRole === 'Admin' ? 'bg-danger' : 'bg-secondary' ?> mt-1">
                    <?= htmlspecialchars($userRole) ?>
                  </span>
                <?php endif; ?>
              </div>
                 
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <?php if ($currentUser): ?>
                    <li><a class="dropdown-item" href="<?= BASE_URL ?>authcontroller/logout">Logout</a></li>
                <?php else: ?>
                    <li><a class="dropdown-item" href="<?= BASE_URL ?>authcontroller">Login</a></li>
                <?php endif; ?>
            </ul>
          </div>
 
        </div>
      </div>