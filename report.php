<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Issue</title>
    <?php include 'dependancies.php'; ?>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="p-5 bg-primary-subtle">
        <div class="row">
            <div class="col my-auto">
                <img src="images/preport.png" alt="Services" class="img-fluid rounded shadow" height="300px" width="400px">
            </div>
            <div class="col-6 mx-4 my-auto text-center">
                <p class="text-primary fw-bold fs-1">Report an Issue</p>
                <p class="lead text-black fs-4">If an Indian individual encounters any issues with their passport, such as loss, theft, or damage, they can report the issue to the passport authorities by filling report form.</p>                
            </div>
            <div class="col">
                <img src="images/ill_iss.png" class="img-fluid" height="300px" width="300px">
            </div>
        </div>
    </div>

    <div class="container my-5 rounded-4 bg-danger-subtle p-5 shadow">
        <h2 class="text-center mb-4">Report Form</h2>
        <hr>
        <form action="report_DB.php" method="post" class="was-validated">
            <div class="mb-3">
                <label for="fname" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="fname" name="fname" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="mobile" class="form-label">Mobile</label>
                <input type="tel" class="form-control" id="mobile" name="mobile" required>
            </div>
            <div class="mb-3">
                <label for="location" class="form-label">Location</label>
                <input type="text" class="form-control" id="location" name="location" required>
            </div>
            <div class="mb-3">
                <label for="issue" class="form-label">Issue Description</label>
                <textarea class="form-control" id="issue" name="issue" rows="5" placeholder="Please describe the issue in detail." required></textarea>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="check-details" name="check-details" required>
                <label class="form-check-label text-secondary">All the details filled are correct and valid to the best of your knowledge.</label>
            </div>
            <button type="submit" class="btn btn-danger" id="submit-report" disabled>Submit Report ></button>
        </form>
    </div>

    <?php include 'footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>