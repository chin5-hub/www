<?php require_once 'header.php'; ?>
 
<?php require_once 'sidebar.php'; ?>
 
            <div class="col bg-light" style="min-height: 100vh;">
                <!-- Mobile Header with Burger -->
                <div id="myBurger" class="p-3 d-lg-none text-white bg-dark">
                    <div class="row">
                        <a href="#" class="text-white text-decoration-none" data-bs-toggle="offcanvas" data-bs-target="#mySidebar">
                            <i class="bi bi-list"></i><h5 class="ms-3 d-inline">WildHoney Co.</h5>
                        </a>
                    </div>
                </div>
                 
                <div class="p-4">
                   <?= $content ?? '' ?>
                </div>
            </div>

<?php if (isset($_SESSION['flash'])): ?>
    <?php
    $flashType = $_SESSION['flash']['type'] ?? 'success';
    $flashMessage = $_SESSION['flash']['message'] ?? '';
    $bgClass = ($flashType === 'danger' || $flashType === 'error') ? 'text-bg-danger' : 'text-bg-' . $flashType;
    ?>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
        <div id="flashToast" class="toast align-items-center <?= htmlspecialchars($bgClass) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <?= htmlspecialchars($flashMessage) ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toastEl = document.getElementById('flashToast');
            if (toastEl && typeof bootstrap !== 'undefined') {
                const toast = new bootstrap.Toast(toastEl, { delay: 3500 });
                toast.show();
            }
        });
    </script>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
 
<?php require_once 'footer.php'; ?>