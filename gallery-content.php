<?php
	// Configuration
$gallery_dir = 'assets/img/gallery/';
$images_per_page = 12;

// Get all images from the folder
$images = glob($gallery_dir . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);

// Pagination logic
$total_images = count($images);
$total_pages = ceil($total_images / $images_per_page);
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, min($total_pages, $page));

// Slice images for current page
$start = ($page - 1) * $images_per_page;
$images_to_display = array_slice($images, $start, $images_per_page);
?>

<main id="main-content">
    <section class="page-header bg-light py-5">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Our Gallery </h1>
        </div>
    </section>


<section id="gallery" class="py-5" style="background: linear-gradient(135deg, #fff8f5, #f6faff);">
    <div class="container">
        <div class="text-center mb-5">
            <p class="lead text-muted">A glimpse into our events, activities, and cherished moments.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($images_to_display as $img): ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card shadow-sm border-0 gallery-card h-100">
                        <a href="<?= $img ?>" data-bs-toggle="modal" data-bs-target="#lightboxModal" data-bs-image="<?= $img ?>">
                            <img src="<?= $img ?>" class="card-img-top rounded" alt="Gallery Image">
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <nav aria-label="Gallery Pagination" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
                    </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>

    <!-- Lightbox Modal -->
    <div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0">
                <img id="lightboxImage" src="" class="img-fluid rounded shadow" alt="Large View">
            </div>
        </div>
    </div>
</section>


<script>
document.addEventListener("DOMContentLoaded", function(){
    var lightboxModal = document.getElementById('lightboxModal');
    var lightboxImage = document.getElementById('lightboxImage');

    lightboxModal.addEventListener('show.bs.modal', function (event) {
        var link = event.relatedTarget;
        var imageSrc = link.getAttribute('data-bs-image');
        lightboxImage.src = imageSrc;
    });
});
</script>


</main>