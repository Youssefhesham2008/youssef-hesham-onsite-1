<?php 
include "includes/header.php";
include "includes/data.php";
?>
<div class="container my-4">

  <!-- Slider -->
  <div id="booksCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-inner">
      <?php $isFirst = true; ?>
      <?php foreach ($Books as $key => $book) { ?>
        <div class="carousel-item <?= $isFirst ? 'active' : '' ?>">
          <img src="imgs/<?= htmlspecialchars($book['image']) ?>" class="d-block w-100" alt="<?= htmlspecialchars($book['title']) ?>" style="height: 400px; object-fit: cover;">
          <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
            <h5><?= htmlspecialchars($book['title']) ?></h5>
            <p><?= htmlspecialchars($book['author']) ?></p>
          </div>
        </div>
        <?php $isFirst = false; ?>
      <?php } ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#booksCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#booksCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>

  <!-- Cards -->
  <div class="row">
    <?php foreach ($Books as $key => $book) { ?>
      <div class="col-md-4 col-sm-6 mb-4">
        <div class="card">
          <img class="card-img-top w-100" src="imgs/<?= htmlspecialchars($book['image']) ?>" alt="Book Image" style="cursor: pointer;">
          <div class="card-body">
            <h4 class="card-title"><?= htmlspecialchars($book['title']) ?></h4>
            <p class="card-text"><?= htmlspecialchars($book['author']) ?></p>
            <a href="details.php?id=<?= urlencode($key) ?>" class="btn btn-primary">Show Details</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<?php 
include "includes/footer.php";
?>
