<?php 
// body_content.php
// This file contains the main content for Punnagai Pookal Madurai homepage.

// Show all errors (for development only)
//error_reporting(E_ALL);
//ini_set('display_errors', 1);

$images = [
"assets/img/home/punnagaipookal-home-1.jpg",
    "assets/img/home/punnagaipookal-home-2.jpg",
    "assets/img/home/punnagaipookal-home-3.jpg",
    "assets/img/home/punnagaipookal-home-4.jpg",
    "assets/img/home/punnagaipookal-home-5.jpg",
    "assets/img/home/punnagaipookal-home-6.jpg"
];
$random_image = $images[array_rand($images)];
?>

<main id="main-content">
    <section class="hero-section text-white text-center py-5" style="background: linear-gradient(135deg, #3a7bd5, #00d2ff);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 text-lg-start">
                    <h1 class="display-4 fw-bold mb-3 animate-fade-in-up">Empowering Children with Special Needs</h1>
                    <p class="lead mb-4 animate-fade-in-up" style="animation-delay: 0.2s;">
                        Punnagai Pookal Madurai, run by Aishwaryam Trust, nurtures children diagnosed early with autism, cerebral palsy, muscular dystrophy, and intellectual disabilities, providing care, education, and hope.
                    </p>
                   <a href="service.php" class="btn btn-light btn-lg animate-fade-in-up" style="animation-delay: 0.4s;">
    View Our Activities <i class="bi bi-arrow-right-short"></i>
</a>

<a href="donate.php" class="btn btn-outline-light btn-lg ms-2 animate-fade-in-up btn-mobile-gap" style="animation-delay: 0.6s;">
    Support Us
</a>
                </div>
                <div class="col-lg-5 mt-4 mt-lg-0">
                    <img src="<?php echo $random_image; ?>" class="img-fluid rounded shadow-lg animate-zoom-in" alt="Punnagai Pookal Madurai">
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Key Services</h2>
                <p class="lead text-muted">Creating an inclusive, supportive, and caring environment for every child.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm service-card">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="bi bi-heart-fill fs-1 text-danger"></i>
                            </div>
                            <h5 class="card-title fw-semibold">Special Education</h5>
                            <p class="card-text">Individualized learning plans for children with autism, cerebral palsy, and other conditions.</p>
                            <a href="special-education.php" class="btn btn-sm btn-outline-danger">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm service-card">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="bi bi-capsule-pill fs-1 text-primary"></i>
                            </div>
                            <h5 class="card-title fw-semibold">Free Medicines</h5>
                            <p class="card-text">Providing essential medicines to children and conducting health camps in rural areas.</p>
                            <a href="free-medicines.php" class="btn btn-sm btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm service-card">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="bi bi-people-fill fs-1 text-warning"></i>
                            </div>
                            <h5 class="card-title fw-semibold">Community Outreach</h5>
                            <p class="card-text">Awareness programs and support for families of children with special needs.</p>
                            <a href="community-outreach.php" class="btn btn-sm btn-outline-warning">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm service-card">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="bi bi-journal-medical fs-1 text-success"></i>
                            </div>
                            <h5 class="card-title fw-semibold">Therapy Support</h5>
                            <p class="card-text">Physical, speech, and occupational therapies tailored to each child’s needs.</p>
                            <a href="therapy-support.php" class="btn btn-sm btn-outline-success">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about-snippet" class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <img src="assets/img/home/punnagaipookal-about.jpg" class="img-fluid rounded shadow" alt="About Punnagai Pookal Madurai">
                </div>
                <div class="col-lg-6 mt-4 mt-lg-0">
                    <h2 class="fw-bold">About Punnagai Pookal Madurai</h2>
                    <p>Punnagai Pookal Madurai, under the Aishwaryam Trust, is dedicated to improving the lives of children with special needs through education, healthcare, and community support.</p>
                    <p>Our goal is to create an inclusive space where every child receives the care, love, and learning opportunities they deserve.</p>
                    <p class="fst-italic">Every child’s smile is our greatest achievement.</p>
                    <a href="about.php" class="btn btn-primary">Discover More</a>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section text-white py-5 text-center" style="background: linear-gradient(135deg, #11998e, #38ef7d);">
        <div class="container">
            <h2 class="fw-bold display-5">Be a Part of Our Mission</h2>
            <p class="lead my-3">Join us in bringing smiles, hope, and opportunities to children with special needs.</p>
            <a href="donate.php" class="btn btn-light btn-lg fw-semibold">
                Donate Now <i class="bi bi-heart-fill ms-2"></i>
            </a>
        </div>
    </section>



<section class="py-5">
  <div class="container">
    <!-- Section Title -->
    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-8">
        <h2 class="fw-bold text-primary">Begin Their Journey Towards Excellence</h2>
        <p class="lead">With advanced ABA therapy and treatment for speech impediments, autism, ADHD, and other learning disabilities, we help children unlock their full potential.</p>
      </div>
    </div>

    <!-- Cards -->
    <div class="row g-4">
      <!-- Speech Delay -->
      <div class="col-md-3 col-sm-6">
        <div class="gradient-card shadow-sm">
          <div class="card-inner">
            <div class="text-primary fs-1 mb-3"><i class="bi bi-chat-square-text-fill"></i></div>
            <h5 class="fw-semibold">Speech Delay</h5>
            <p class="text-muted small">Helping children find their voice with personalized speech therapy.</p>
          </div>
        </div>
      </div>

      <!-- Challenging Behaviour -->
      <div class="col-md-3 col-sm-6">
        <div class="gradient-card shadow-sm">
          <div class="card-inner">
            <div class="text-warning fs-1 mb-3"><i class="bi bi-exclamation-triangle-fill"></i></div>
            <h5 class="fw-semibold">Challenging Behaviour</h5>
            <p class="text-muted small">Guidance and strategies for a calmer, happier child.</p>
          </div>
        </div>
      </div>

<!-- Autism -->
      <div class="col-md-3 col-sm-6">
        <div class="gradient-card shadow-sm">
          <div class="card-inner">
            <div class="text-danger fs-1 mb-3"><i class="bi bi-puzzle-fill"></i></div>
            <h5 class="fw-semibold">Autism</h5>
            <p class="text-muted small">Structured programs to nurture social and learning skills.</p>
          </div>
        </div>
      </div>

      <!-- Poor Listener Responding Skills -->
      <div class="col-md-3 col-sm-6">
        <div class="gradient-card shadow-sm">
          <div class="card-inner">
            <div class="text-success fs-1 mb-3"><i class="bi bi-ear-fill"></i></div>
            <h5 class="fw-semibold">Poor Listener Responding</h5>
            <p class="text-muted small">Improving listening and response through interactive exercises.</p>
          </div>
        </div>
      </div>

      <!-- Limited School Readiness Skills -->
      <div class="col-md-3 col-sm-6">
        <div class="gradient-card shadow-sm">
          <div class="card-inner">
            <div class="text-info fs-1 mb-3"><i class="bi bi-journal-bookmark-fill"></i></div>
            <h5 class="fw-semibold">Limited School Readiness</h5>
            <p class="text-muted small">Preparing children with skills for a smooth school transition.</p>
          </div>
        </div>
      </div>

      <!-- Sensory Seeking Behaviours -->
      <div class="col-md-3 col-sm-6">
        <div class="gradient-card shadow-sm">
          <div class="card-inner">
            <div class="text-secondary fs-1 mb-3"><i class="bi bi-eye-fill"></i></div>
            <h5 class="fw-semibold">Sensory Seeking</h5>
            <p class="text-muted small">Engaging activities to fulfill sensory needs in a healthy way.</p>
          </div>
        </div>
      </div>

      <!-- ADHD -->
      <div class="col-md-3 col-sm-6">
        <div class="gradient-card shadow-sm">
          <div class="card-inner">
            <div class="text-dark fs-1 mb-3"><i class="bi bi-lightning-charge-fill"></i></div>
            <h5 class="fw-semibold">ADHD</h5>
            <p class="text-muted small">Focused activities to enhance attention and self-control.</p>
          </div>
        </div>
      </div>

      <!-- Developmental Delays -->
      <div class="col-md-3 col-sm-6">
        <div class="gradient-card shadow-sm">
          <div class="card-inner">
            <div class="text-primary fs-1 mb-3"><i class="bi bi-bar-chart-line-fill"></i></div>
            <h5 class="fw-semibold">Developmental Delays</h5>
            <p class="text-muted small">Support to reach milestones at every stage of growth.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- CTA Button -->
    <div class="text-center mt-5">
      <a href="contact.php" class="btn btn-primary btn-lg rounded-pill">Get Started Today</a>
    </div>
  </div>
</section>
    <section id="testimonials" class="py-5" style="background: linear-gradient(135deg, #fff7f7, #f5f9ff);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">What People Say</h2>
            <p class="lead text-muted">Heartfelt stories from our supporters and families.</p>
        </div>

        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="3"></button>
                <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="4"></button>
            </div>

            <div class="carousel-inner">

                <!-- Wheelchair Donation -->
                <div class="carousel-item active">
                    <div class="testimonial-card p-4 p-md-5 bg-white rounded shadow-sm text-center mx-auto" style="max-width: 700px;">
                        <p class="fst-italic">"Thanks to the wheelchair donation, my son can now move around freely and join his friends in school. It’s more than just a chair—it’s independence restored."</p>
                        <h5 class="fw-semibold mt-3 mb-0">Parent</h5>
                        <p class="text-muted small">Madurai</p>
                    </div>
                </div>

                <!-- Cancer Donation -->
                <div class="carousel-item">
                    <div class="testimonial-card p-4 p-md-5 bg-white rounded shadow-sm text-center mx-auto" style="max-width: 700px;">
                        <p class="fst-italic">"Your generous contribution covered my treatment costs during a critical time. It gave my family hope when we needed it most."</p>
                        <h5 class="fw-semibold mt-3 mb-0">Beneficiary</h5>
                        <p class="text-muted small">Cancer Donation Campaign</p>
                    </div>
                </div>

                <!-- Community Visit -->
                <div class="carousel-item">
                    <div class="testimonial-card p-4 p-md-5 bg-white rounded shadow-sm text-center mx-auto" style="max-width: 700px;">
                        <p class="fst-italic">"Seeing the Giant’s Group join hands with Aishwaryam Trust inspired our neighborhood to step forward and volunteer. It brought the community closer together."</p>
                        <h5 class="fw-semibold mt-3 mb-0">Local Resident</h5>
                        <p class="text-muted small">Giant’s Group of Madurai Event</p>
                    </div>
                </div>

                <!-- Newly Married Couple Donation -->
                <div class="carousel-item">
                    <div class="testimonial-card p-4 p-md-5 bg-white rounded shadow-sm text-center mx-auto" style="max-width: 700px;">
                        <p class="fst-italic">"We dedicated our wedding anniversary fund to children in need. It was the most meaningful celebration we could imagine—sharing love beyond ourselves."</p>
                        <h5 class="fw-semibold mt-3 mb-0">Donor Couple</h5>
                        <p class="text-muted small">Wedding Donation Event</p>
                    </div>
                </div>

                <!-- Birthday Donation -->
                <div class="carousel-item">
                    <div class="testimonial-card p-4 p-md-5 bg-white rounded shadow-sm text-center mx-auto" style="max-width: 700px;">
                        <p class="fst-italic">"I asked guests to donate rather than gift me, and together we spread kindness to families in rural areas. It made my birthday unforgettable in the most beautiful way."</p>
                        <h5 class="fw-semibold mt-3 mb-0">Mrs. Suganthi</h5>
                        <p class="text-muted small">Birthday Celebration Donor</p>
                    </div>
                </div>

            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

</main>
