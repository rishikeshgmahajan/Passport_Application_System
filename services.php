<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services</title>
    <?php include 'dependancies.php'; ?>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="p-5 bg-primary-subtle">
        <div class="row">
            <div class="col my-auto">
                <img src="images/pservice.jpg" alt="Services" class="img-fluid rounded shadow" height="300px" width="400px">
            </div>
            <div class="col-6 mx-4 my-auto">
                <p class="text-primary fw-bold fs-1 text-center">Our Services</p>
                <p class="lead text-black fs-4 text-center">We offer a range of services to make your passport application process smooth and efficient.</p>
                <div class="text-center">
                    <div class="btn-group">
                        <a class="btn btn-outline-primary lead" href="services.php#appl-ser">Application Services</a>
                        <a class="btn btn-outline-primary lead" href="services.php#misc-ser">Miscellaneous Services</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <img src="images/ill-ser.png" class="img-fluid" height="300px" width="300px">
            </div>
        </div>
    </div>

    <section>
        <div class="container my-5">
            <div class="container rounded-4 bg-info-subtle mt-5 p-5 shadow" id="appl-ser">
                <h1 class="text-center fw-bold">Application Services</h1>
                <hr>
                <div class="row mb-5 p-5 service-box bg-warning-subtle align-items-center shadow">
                    <div class="col-md-3 text-center">
                        <img src="images/new.png" alt="Fresh Passport Application" class="img-fluid">
                    </div>
                    <div class="col-md-9">
                        <h5 class="text-dark fs-2">Applying for fresh passport</h5>
                        <hr>
                        <p class="fs-5">If an Indian individual has never issued a passport, they can apply for a fresh passport. 
                        The application process involves submitting the required documents, filling out the application form, and attending an appointment at the passport office for verification and biometric data collection.</p>
                        <p class="fs-6 text-muted"><b>Note :</b> When applying for a Fresh Issuance, ensure you have never held a passport of that specific category (Ordinary, Diplomatic, or Official). If you have held that category before, you must apply for a Re-issue. However, if you are switching categories—such as moving from an Ordinary to a Diplomatic passport for the first time—you must apply under the Fresh category for that new type.</p>
                        <br>
                        <a href="issue.php" class="btn btn-primary btn-lg text-white">Apply for fresh passport ></a>
                    </div>
                </div>
                <div class="row mb-5 p-5 service-box bg-warning-subtle align-items-center shadow">
                    <div class="col-md-3 text-center">
                        <img src="images/reissue.png" alt="Re-Issue Expired Passport" class="img-fluid">
                    </div>
                    <div class="col-md-9">
                        <h5 class="text-dark fs-2">Re-Issue expired passport</h5>
                        <hr>
                        <p class="fs-5">If an Indian individual's passport has expired or is about to expire, they can apply for a re-issue of the passport. 
                        The re-issue process typically involves submitting the expired passport, along with the necessary documents and application form, to the passport office for processing.</p>
                        <a href="issue.php" class="btn btn-primary btn-lg text-white">Apply for re-issue of passport ></a>
                    </div>
                </div>
            </div>
            <div class="container rounded-4 bg-info-subtle mt-5 p-5 shadow" id="misc-ser">
                <h1 class="text-center fw-bold">Miscellaneous Services</h1>
                <hr>
                <div class="row mb-5 p-5 report-box bg-danger-subtle align-items-center shadow">
                    <div class="col-md-3 text-center">
                        <img src="images/report.png" alt="Report Passport Issue" class="img-fluid">
                    </div>
                    <div class="col-md-9">
                        <h5 class="text-dark fs-2">Report passport issue</h5>
                        <hr>
                        <p class="fs-5">If an Indian individual encounters any issues with their passport, such as loss, theft, or damage, they can report the issue to the passport authorities by filling report form. 
                        Filling out the necessary forms to initiate the process of obtaining a new passport or resolving the issue.</p>
                        <a href="report.php" class="btn btn-primary btn-lg text-white">Report an issue ></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
<hr>
    <section>

    </section>

    <?php include 'footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>