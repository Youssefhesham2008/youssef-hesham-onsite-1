<?php
include "includes/header.php";
include "includes/data.php";  

$book = null;
$id = 0;

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    if (isset($Books[$id])) {
        $book = $Books[$id];
    }
}

if (!$book) {
    echo '<div class="container my-5"><div class="alert alert-warning">Book not found.</div></div>';
    include "includes/footer.php";
    exit;
}
?>

<div class="container my-5">
    <div class="card shadow-sm">
        <div class="row g-0">
            <div class="col-md-4 text-center p-3">
                <img src="imgs/<?php echo htmlspecialchars($book['image']); ?>" 
                     class="img-fluid rounded" 
                     alt="<?php echo htmlspecialchars($book['title']); ?>" />
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h2 class="card-title"><?php echo htmlspecialchars($book['title']); ?></h2>
                    <h5 class="text-muted mb-3">By <?php echo htmlspecialchars($book['author']); ?></h5>
                    <hr />
                    <p class="card-text">
                        <?php 
                        
                        echo isset($des[$id]) ? htmlspecialchars($des[$id]) : 'No description available.'; 
                        ?>
                    </p>
                    <a href="index.php" class="btn btn-primary mt-4">Back to Books List</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include "includes/footer.php";
?>
