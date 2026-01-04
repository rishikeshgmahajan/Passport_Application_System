<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <?php include 'dependancies.php'; ?>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="p-5 bg-primary-subtle">
        <div class="row">
            <div class="col my-auto">
                <img src="images/pabout.jpg" alt="Services" class="img-fluid rounded shadow" height="300px" width="400px">
            </div>
            <div class="col-6 mx-4 my-auto">
                <p class="text-primary fw-bold fs-1 text-center">About Us</p>
            </div>
            <div class="col">
                <img src="images/ill_about.png" class="img-fluid" height="300px" width="300px">
            </div>
        </div>
    </div>

    <section>
        <div class="container text-center my-5">
            <div class="row mb-5 p-5 bg-success-subtle text-center shadow rounded-4">
                <div>
                    <div class="col">
                        <img src="images/ill_vis.png" class="img-fluid" height="300px" width="300px">
                    </div>
                    <h1 class="text-dark fs-1 fw-bold">Vision</h1>
                    <hr>
                    <p class="fs-4 fw-bold">
                        To deliver all Passport related services to the citizens with process transparency, accountability, timeliness, accessibility and reliability in a comfortable environment by a dynamic and motivated workforce and through a digitally overhauled, agile ecosystem.
                    </p>
                    <br><br>
                    <div class="col">
                        <p class="fs-5 lead">
                        A Passport is an essential travel document for those who are traveling abroad for education, tourism, pilgrimage, medical attendance, business purposes and family visits. During the last few years, the growing economy and spreading globalization have led to an increased demand for Passport and related services. This increasing demand for Passports and related services is coming from both large cities and smaller towns, creating a need for wider reach and availability. To augment and improve the delivery of Passport services to Indian citizens, the Ministry of External Affairs (MEA) launched the Passport Seva Project (PSP) in May 2010.

                        The project has been implemented in a Public Private Partnership (PPP) mode with Tata Consultancy Services, selected through a public competitive procurement process. Under this program, the sovereign and fiduciary functions like verification, granting and issuing of Passport have been retained by MEA. The ownership and strategic control of the core assets including data/information is with MEA.

                        Passport Seva enables simple, efficient and transparent processes for delivery of Passport and related services. Apart from creating a countrywide networked environment for Government staff, it integrates with the Indian Missions and Posts abroad and with few external stakeholders such as State Police for physical verification of applicant's credentials with India Post for delivery of Passports and with UIDAI for applicant’s demographics and biometrics validation.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="faqs">
        <div class="container mt-3 text-center mb-5">
            <br>
            <div class="row">
                <div class="col text-center">
                    <h2 class="fw-bold text-primary mt-5 mb-2">FAQ's</h2>
                </div>
            </div>
            <hr class="my-5">
            <div id="accordion">
                <div class="card my-3 rounded-4 shadow">
                    <div class="card-header p-4 bg-info-subtle rounded-4 faq-head">
                        <a class="btn fs-4 fw-bold py-auto" data-bs-toggle="collapse" href="#collapseOne">
                            <div class="row">
                                <div class="col-md-1">
                                    <img src="images/question.png" alt="FAQ" class="" width="45px" height="45px">
                                </div>
                                <div class="col-md-11 py-auto">
                                    <h5 class="text-dark fs-4">How do I apply for a Passport?</h5>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div id="collapseOne" class="collapse m-3" data-bs-parent="#accordion">
                        <div class="card-body lead fs-4 text-start">
                        For issue of fresh/re-issue of Passport and PCC, applicant should fill in the application form online. In case of poor internet connectivity, applicant may choose e-Form (offline mode).
                        <br><b>Note</b>: It is mandatory for all applicants, including infants, to be physically present at the Passport Seva Kendra (PSK) or the Post Office Passport Seva Kendra (POPSK) to give their biometrics (fingerprints) and photographs and follow prescribed procedures.
                        </div>
                    </div>
                </div>
                <div class="card my-3 rounded-4 shadow">
                    <div class="card-header p-4 bg-info-subtle rounded-4 faq-head">
                        <a class="collapsed btn fs-4 fw-bold" data-bs-toggle="collapse" href="#collapseTwo">
                            <div class="row">
                                <div class="col-md-1">
                                    <img src="images/question.png" alt="FAQ" class="" width="45px" height="45px">
                                </div>
                                <div class="col-md-11 py-auto">
                                    <h5 class="text-dark fs-4">What are the various Passport services and which form should be filled in?</h5>
                                </div>
                            </div>
                    </a>
                    </div>
                    <div id="collapseTwo" class="collapse" data-bs-parent="#accordion">
                        <div class="card-body p-4 lead fs-4 text-start">
                            The various Passport services are:
                            <ul>
                                <li><b>Issue of Fresh Passport</b>: You can apply for fresh Passport if applying for the first time in the applied category.</li>
                                <li><b>Re-issue of Passport</b>: You can apply for re-issue of Passport if you want another Passport in lieu of an existing Passport for any of the following reasons:
                                    <ul>
                                        <li>Change in existing personal particulars.</li>
                                        <li>Validity expired within 3 years, or due to expire within one year.</li>
                                        <li>Validity expired more than 3 years ago.</li>
                                        <li>Exhaustion of pages.</li>
                                        <li>Damaged Passport.</li>
                                        <li>Lost Passport.</li>
                                    </ul>
                                </li>
                            </ul>
                            The applicant must apply under fresh category, in case they did not hold previously any Ordinary Passport, even if they currently hold Official/Diplomatic Passport.

                            The applicants for Official/Diplomatic Passport must apply under fresh category in case they did not hold previously any Official/Diplomatic Passport, even if they currently hold Ordinary Passport.
                        </div>
                    </div>
                </div>
                <div class="card my-3 rounded-4 shadow">
                    <div class="card-header p-4 bg-info-subtle rounded-4 faq-head">
                        <a class="collapsed btn fs-4 fw-bold" data-bs-toggle="collapse" href="#collapseThree">
                            <div class="row">
                                <div class="col-md-1">
                                    <img src="images/question.png" alt="FAQ" class="" width="45px" height="45px">
                                </div>
                                <div class="col-md-11 py-auto">
                                    <h5 class="text-dark fs-4">Who can help me in solving my queries?</h5>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div id="collapseThree" class="collapse" data-bs-parent="#accordion">
                        <div class="card-body p-4 lead fs-4 text-start">
                        You can ask your queries at the following places:
                        <ol>
                            <li>By visiting our website</li>
                            <li>By calling Helpline number at 1800-258-1800</li>
                            <li>By visiting Helpdesk at your nearest Passport Seva Kendra</li>
                        </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>