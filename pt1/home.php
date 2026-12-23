<?php
ob_start();
?>


<div class="d-flex flex-column justify-content-center align-items-center text-center" style="min-height: 75vh;">
    
    <div class="mb-3">
        <img src="honey-22.jpg" alt="WildHoney" style="width: 8rem; height: auto;"></i>
    </div>
    

    <h1 class="fw-bold mb-2 text-dark">WildHoney. Co </h1>
    
    
    <p class="text-muted fs-6">Welcome to the ordering system of WildHoney.Co</p>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>