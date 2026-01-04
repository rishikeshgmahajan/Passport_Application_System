<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue / Re-Issue Passport Form</title>
    <?php include 'dependancies.php'; ?>
</head>
<body data-bs-spy="scroll" data-bs-target="#form-nav" data-bs-offset="100">
    <?php include 'navbar.php'; ?>

    <div class="card m-5 shadow">
        <h5 class="card-header bg-danger-subtle text-danger">Important Note:</h5>
        <div class="card-body">
            <p class="card-text">Please read the Passport Instruction Booklet carefully before filling the application form. Furnishing of incorrect information/suppression of information would lead to rejection of application and would attract penal provisions as prescribed under the Passports Act, 1967. Please produce your original documents at the time of submission of the form.</p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-3 mb-4">
                <div id="form-nav" class="list-group sticky-top rounded-4 shadow">
                    <a class="list-group-item list-group-item-action active" href="#account-sec">Login Credentials</a>
                    <a class="list-group-item list-group-item-action" href="#applicant-sec">1. Applicant Details</a>
                    <a class="list-group-item list-group-item-action" href="#family-sec">2. Family Details</a>
                    <a class="list-group-item list-group-item-action" href="#address-sec">3. Address Details</a>
                    <a class="list-group-item list-group-item-action" href="#other-sec">4. Identity Details</a>
                    <a class="list-group-item list-group-item-action" href="#service-sec">5. Service Details</a>
                </div>
            </div>

            <div class="col-md-9">
                <div class="rounded-4 bg-primary-subtle p-5 shadow">
                    <div class="text-center mb-5">
                        <h1 class="fw-bold text-dark fs-1">Issue / Re-Issue Passport Form</h1>
                        <hr>
                    </div>

                    <form action="issue_DB.php" method="post" enctype="multipart/form-data">
                        
                        <div id="account-sec" class="py-4">
                            <h5 class="text-dark fs-3 mb-4">Login Credentials</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="username" class="form-label lead">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label lead">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                            </div>
                        </div>
                        <hr>

                        <div id="applicant-sec" class="py-4">
                            <h5 class="text-dark fs-3 mb-4">1. Applicant Details</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="fname" class="form-label lead">First Name</label>
                                        <input type="text" class="form-control" id="fname" name="fname" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="dob" class="form-label lead">Date of Birth</label>
                                        <input type="date" class="form-control" id="dob" name="dob" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="mobile" class="form-label lead">Mobile Number</label>
                                        <input type="tel" class="form-control" id="mobile" name="mobile" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="edqual" class="form-label lead">Educational Qualification</label>
                                        <select class="form-select" id="edqual" name="edqual" required>
                                            <option value="" selected disabled>-- Select --</option>
                                            <option value="Matriculation">Matriculation</option>
                                            <option value="Intermediate">Intermediate</option>
                                            <option value="Bachelors Degree">Bachelor's Degree</option>
                                            <option value="Masters Degree">Master's Degree</option>
                                            <option value="Doctorate">Doctorate</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="gender" class="form-label lead">Gender</label>
                                        <select class="form-select" id="gender" name="gender" required>
                                            <option value="" selected disabled>-- Select --</option>
                                            <option value="Male">Male</option>        
                                            <option value="Female">Female</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="lname" class="form-label lead">Last Name</label>
                                        <input type="text" class="form-control" id="lname" name="lname" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="pob" class="form-label lead">Place of Birth</label>
                                        <input type="text" class="form-control" id="pob" name="pob" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label lead">Email address</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="emptp" class="form-label lead">Employment Type</label>
                                        <select class="form-select" id="emptp" name="emptp" required>
                                            <option value="" selected disabled>-- Select --</option>
                                            <option value="Government">Government</option>
                                            <option value="Private Sector">Private Sector</option>
                                            <option value="Self-Employed">Self-Employed</option>
                                            <option value="Unemployed">Unemployed</option>
                                            <option value="Retired">Retired</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="app-photo" required class="form-label lead">Applicant Photo</label>
                                        <input class="form-control" type="file" id="app-photo" name="app-photo" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>

                        <div id="family-sec" class="py-4">
                            <h5 class="text-dark fs-3 mb-4">2. Family Details</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="father-name" class="form-label lead">Father's Name</label>
                                        <input type="text" class="form-control" id="father-name" name="father-name" >
                                    </div>
                                    <div class="mb-3">
                                        <label for="guardian-name" class="form-label lead">Guardian's Name</label>
                                        <input type="text" class="form-control" id="guardian-name" name="guardian-name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="mother-name" class="form-label lead">Mother's Name</label>
                                        <input type="text" class="form-control" id="mother-name" name="mother-name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="spouse-name" class="form-label lead">Spouse's Name</label>
                                        <input type="text" class="form-control" id="spouse-name" name="spouse-name">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>

                        <div id="address-sec" class="py-4">
                            <h5 class="text-dark fs-3 mb-4">3. Address Details</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="address" class="form-label lead">Residential Address</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="perm-address" class="form-label lead">Permanent Address</label>
                                    <textarea class="form-control" id="perm-address" name="perm-address" rows="3"></textarea>
                                    <input type="checkbox" class="form-check-input mt-2" id="same-addr" onclick="copyAddress()">
                                    <label for="same-addr" class="form-label lead">Same as Residential Address</label>
                                </div>
                            </div>
                        </div>
                        <hr>

                        <div id="other-sec" class="py-4">
                            <h5 class="text-dark fs-3 mb-4">4. Identity Details</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="aadhar" class="form-label lead">Aadhar Card Number</label>
                                    <input type="number" class="form-control" id="aadhar" name="aadhar" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="pan" class="form-label lead">PAN Card Number (If Applicable)</label>
                                    <input type="text" class="form-control" id="pan" name="pan">
                                </div>
                            </div>
                        </div>
                        <hr>

                        <div id="service-sec" class="py-4">
                            <h5 class="text-dark fs-3 mb-4">5. Service Details</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="pp-type" class="form-label lead">Passport Booklet Pages</label>
                                    <select class="form-select" id="pp-type" name="pp-type" required>
                                        <option value="">-- Select --</option>
                                        <option value="36 Pages">36 Pages</option>
                                        <option value="60 Pages">60 Pages</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="app-type" class="form-label lead">Application Type</label>
                                    <select class="form-select" id="app-type" name="app-type" required>
                                        <option value="">-- Select --</option>
                                        <option value="Normal">Normal</option>
                                        <option value="Tatkal">Tatkal</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="psk" class="form-label lead">Select your nearest PSK</label>
                                    <p class="small my-1">(You will be required to verify all documents at the PSK.)</p>
                                    <select class="form-select" id="psk" name="psk" required>
                                        <option value="" selected disabled>-- Select Location --</option>
                                        <optgroup label="Mumbai">
                                            <option value="PSK Andheri (East)">PSK Andheri (East)</option>
                                            <option value="PSK Malad (East)">PSK Malad (East)</option>
                                            <option value="PSK Lower Parel">PSK Lower Parel</option>
                                            <option value="POPSK Vikhroli">POPSK Vikhroli</option>
                                            <option value="POPSK Sion">POPSK Sion</option>
                                            <option value="RPO Mumbai (BKC)">RPO Mumbai (BKC)</option>
                                        </optgroup>
                                        <optgroup label="Thane & Navi Mumbai">
                                            <option value="PSK Thane (Wagle Estate)">PSK Thane (Wagle Estate)</option>
                                            <option value="POPSK Vashi (Navi Mumbai)">POPSK Vashi (Navi Mumbai)</option>
                                        </optgroup>
                                        <optgroup label="Pune">
                                            <option value="PSK Pune (Mundhwa)">PSK Pune (Mundhwa)</option>
                                            <option value="POPSK Pimpri Chinchwad">POPSK Pimpri Chinchwad</option>
                                        </optgroup>
                                        <optgroup label="Nashik">
                                            <option value="PSK Nashik (Nashik Road)">PSK Nashik (Nashik Road)</option>
                                        </optgroup>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="ser-type" class="form-label lead">Service Type</label>
                                    <p class="small my-4"></p>
                                    <select class="form-select" id="ser-type" name="ser-type" required>
                                        <option value="">Select</option>
                                        <option value="Issue">Issue</option>
                                        <option value="Re-Issue">Re-Issue</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="date" class="form-label lead">Appointment Date</label>
                                    <input type="date" class="form-control" id="date" name="date" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="time" class="form-label lead">Appointment Time</label>
                                    <input type="time" class="form-control" id="time" name="time" required>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 text-center">
                            <button type="submit" class="btn btn-primary text-white w-100">Submit Application ></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>