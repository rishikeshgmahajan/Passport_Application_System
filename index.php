<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passport Application System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
    <?php include 'navbar.php'; ?>

    <div id="carouselExampleCaptions" class="carousel slide">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner carousel-css shadow">
            <div class="carousel-item active">
            <img src="images/pp2.jpg" class="d-block w-100" height="400px">
            <div class="carousel-caption d-none d-md-block">
            </div>
            </div>
            <div class="carousel-item">
            <img src="images/pp1.png" class="d-block w-100" height="400px">
            <div class="carousel-caption d-none d-md-block">
            </div>
            </div>
            <div class="carousel-item">
            <img src="images/pp3.png" class="d-block w-100" height="400px">
            <div class="carousel-caption d-none d-md-block">
            </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <section>
        <div class="container mt-4 rounded-4" id="welcome">
            <div class="row align-items-center mb-4">
                <div class="col-md-6 text-center text-md-start">
                    <h1 class="fw-bold text-primary fs-1">Welcome to the Passport Application System</h1>
                    <p class="lead">Your gateway to hassle-free passport services.</p>
                </div>
                <div class="col-md-6 text-center">
                    <img src="images/ill-pp.png" style="width: 300px; height: 300px;" class="img-fluid" alt="Passport Illustration">
                </div>
            </div>
            <hr>
        </div>
    </section>

    <section>
        <div class="container my-5 rounded-4 bg-primary-subtle p-5 shadow">
            <div class="row">
                <div class="col text-center">
                    <h2 class="fw-bold text-dark my-1">About Us</h2>
                    <hr>
                    <p class="lead fs-4">
                        The Passport Application System is designed to streamline the process of applying for and managing passports. 
                        Our mission is to provide efficient and user-friendly services to individuals seeking passports, ensuring a smooth experience from application to issuance 
                        and renewal.
                    </p>
                </div>
            </div>
            <div class="row my-4">
                <div class="col text-center">
                    <a href="about.php" class="btn btn-primary btn-lg text-white">Learn More ></a>
                </div>
            </div>
        </div>
    </section>

    <section class="my-5">
        <div class="container my-5 p-0">
            <div class="row">
                <div class="col text-center">
                    <h2 class="fw-bold text-primary mt-5 mb-2">Get to know Our Services</h2>
                </div>
            </div>
            <hr class="my-5">
            <div class="row p-0">
                <div class="col text-center service-box bg-warning-subtle shadow">
                    <img src="images/new.png" alt="Fresh Passport Application">
                    <hr>
                    <h5 class="text-dark">Applying for fresh passport</h5>
                </div>
                <div class="col text-center service-box bg-warning-subtle shadow">
                    <img src="images/reissue.png" alt="Re-Issue Expired Passport">
                    <hr>
                    <h5 class="text-dark">Re-Issue expired passport</h5>
                </div>
                <div class="col text-center service-box bg-warning-subtle shadow">
                    <img src="images/report.png" alt="Report Passport Issue">
                    <hr>                    
                    <h5 class="text-dark">Report passport issue</h5>
                </div>
            </div>
            <div class="row mb-5 mt-4">
                <div class="col text-center mb-5">
                    <a href="services.php" class="btn btn-primary btn-lg text-white">More Info ></a>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container my-5 rounded-4 bg-primary-subtle p-5 shadow">
            <h2 class="fw-bold text-dark fs-2 my-1 text-center">Important Passport Acts and Rules</h2>
            <hr>
            <div class="row row-cols-1 row-cols-md-3 g-4 mt-5">
                <div class="col">
                    <div class="card h-100">
                    <img src="images/file-pdf.png" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title"><a class="text-dark" target="_blank" href="https://www.passportindia.gov.in/AppOnlineProject/pdf/PassportActEng.pdf">Passport Act 1967</a></h5>
                    </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                    <img src="images/file-pdf.png" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title"><a class="text-dark" target="_blank" href="https://www.passportindia.gov.in/AppOnlineProject/pdf/Passport_Rules_1980.pdf">Passport Act 1980</a></h5>
                    </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                    <img src="images/file-pdf.png" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title"><a class="text-dark" target="_blank" href="https://www.passportindia.gov.in/AppOnlineProject/pdf/GSR_633_dt_23.08.2011.pdf">Amendment of various
provisions of Passport
Rules, 1980</a></h5>
                    </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                    <img src="images/file-pdf.png" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title"><a class="text-dark" target="_blank" href="https://www.passportindia.gov.in/AppOnlineProject/pdf/Latest_Passport_Manual_for_disclosure_under_RTI_Act.pdf">Latest Passport Manual for
disclosure under RTI Act</a></h5>
                    </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                    <img src="images/file-pdf.png" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title"><a class="text-dark" target="_blank" href="https://www.passportindia.gov.in/AppOnlineProject/pdf/Gazette_Notification_DoB.pdf">Revised documents for proof
of Date of birth for passport</a></h5>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container my-5 rounded-4 p-5">
            <div class="row text-center fw-bold text-primary">
                <h2 class="fw-bold text-primary fs-2">Need Video Support ?</h2>
            </div>
            <hr class="my-5">
            <div class="row text-center fw-bold text-dark">
                <div class="col bg-warning-subtle rounded-4 mx-2 p-5 service-box shadow">
                    <div class="row">
                        <h4 class="fw-bold text-dark fs-4">How to apply for a fresh Passport ?</h4>
                    </div>
                    <hr>
                    <div class="row">
                        <iframe width="420" height="345" src="https://www.youtube.com/embed/yEAQIsJkQcw"></iframe>
                    </div>
                </div>
                <div class="col bg-warning-subtle rounded-4 mx-2 p-5 service-box shadow">
                    <div class="row">
                        <h4 class="fw-bold text-dark fs-4">How to apply to reissue a Passport ?</h4>
                    </div>
                    <hr>
                    <div class="row">
                        <iframe width="420" height="345" src="https://www.youtube.com/embed/zddsyNtC7xk"></iframe>
                    </div>
                </div>
            </div> 
        </div>
    </section>

    <?php include 'footer.php'; ?>
    <script src="js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>