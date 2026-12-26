<link rel="stylesheet" href="assets/css/template-style-v2.css">

<main id="main-content">
    <section class="page-header bg-light py-5">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Terms & Conditions</h1>
        </div>
    </section>

    <!-- First: Darker Gradient Sections -->
    <?php for ($i=1; $i<=50; $i++): ?>
        <section class="section-sample gradient-<?php echo $i; ?>">
            <div class="container text-center">
                <h2>Section with Gradient <?php echo $i; ?></h2>
                <p>This is a sample section using gradient style <?php echo $i; ?> for background.</p>
                <div class="row justify-content-center mt-4">
                    <div class="col-md-4">
                        <div class="card p-3 shadow">
                            <h5>Sample Card</h5>
                            <p>This card is inside the gradient section.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endfor; ?>

    <!-- Second: Lighter Gradient Sections -->
    <?php for ($i=1; $i<=50; $i++): ?>
        <section class="section-sample gradient-light-<?php echo $i; ?>">
            <div class="container text-center">
                <h2>Section with Gradient Light <?php echo $i; ?></h2>
                <p>This is a sample section using gradient light style <?php echo $i; ?> for background.</p>
                <div class="row justify-content-center mt-4">
                    <div class="col-md-4">
                        <div class="card p-3 shadow">
                            <h5>Sample Card</h5>
                            <p>This card is inside the gradient section.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endfor; ?>

</main>
