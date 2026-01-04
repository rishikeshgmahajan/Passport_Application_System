<?php

include 'dependancies.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require "vendor/autoload.php";


$file_name = $_FILES['app-photo']['name'];
$file_tmp = $_FILES['app-photo']['tmp_name'];

move_uploaded_file($file_tmp, "uploads/".$file_name);

$uname = $_POST['username'];
$password = $_POST['password'];
$fname = $_POST['fname'];
$dob = $_POST['dob'];
$mobile = $_POST['mobile'];
$edqual = $_POST['edqual'];
$gender = $_POST['gender'];
$lname = $_POST['lname']; 
$pob = $_POST['pob'];
$email = $_POST['email'];
$emptp = $_POST['emptp'];
$fathname = $_POST['father-name'];
$guardname = $_POST['guardian-name'];
$mothname = $_POST['mother-name'];
$spousename = $_POST['spouse-name'];
$resaddr = $_POST['address'];
$permaddr = $_POST['perm-address'];
$aadhar = $_POST['aadhar'];
$pan = $_POST['pan'];
$pptype = $_POST['pp-type'];
$apptype = $_POST['app-type'];
$psk = $_POST['psk'];
$sertype = $_POST['ser-type'];
$datein = $_POST['date'];
$timein = $_POST['time'];

if ($fathname == "") {
    $fathname = $guardname;
}

$passPreview = "
<style>
.passprehr {
    margin-top: 2px !important;
    margin-bottom: 2px !important;
    border: 0;
    border-top: 1px solid #000;
}
.compact-table {
    margin: 10px!important;
    width: 100%;
}
.compact-table th {
    text-align: center!important;
}
.compact-table td {
        padding: 5px!important;
        line-height: 1.1;
        vertical-align: top;
}
.page {
    margin-top: 10px;
    border: 1px solid grey;
    border-radius: 10px;
    padding: 10px!important;
    overflow: hidden;
    background-image: url('images/ppbg.jpg');
}
</style>

<div class='container page'>
    <div class='row'>
        <table class='fs-6 compact-table'>
            <tr>
                <th colspan='4' class='fs-5'>भारतीय गणराज्य   REPUBLIC OF INDIA<hr class='passprehr'></th>
            </tr>
            <tr>
                <td rowspan='5' style='text-align: center;'><img src='uploads/$file_name' height='150px' width='150px'></td>
                <td>टाइप/Type<br><label class='lead'>P</label><hr class='passprehr'></td>
                <td>राष्ट्र कोड/Country Code<br><label class='lead'>IND</label><hr class='passprehr'></td>
                <td>पासपोर्ट नं./Passport Number<br><label class='lead'>X-XXXXXXX</label><hr class='passprehr'></td>
            </tr>
            <tr>
                <td colspan='3'>उपनाम/Surname<br><label class='lead'>$lname</label><hr class='passprehr'></td>
            </tr>
            <tr>
                <td colspan='3'>दिया गया नाम/Given Name(s)<br><label class='lead'>$fname $fathname</label><hr class='passprehr'></td>
            </tr>
            <tr>
                <td>राष्ट्रीयता/Nationality<br><label class='lead'>भारतीय/INDIAN</label><hr class='passprehr'></td>
                <td>लिंग/Gender<br><label class='lead'>$gender</label><hr class='passprehr'></td>
                <td>जन्म तिथि/Date of Birth<br><label class='lead'>$dob</label><hr class='passprehr'></td>
            </tr>
            <tr>
                <td colspan='3'>जन्म स्थान/Place of Birth<br><label class='lead'>$pob</label><hr class='passprehr'></td>
            </tr>
            <tr>
                <td rowspan='2' colspan='2' style='text-align: center; border:1px solid lightgrey; margin-right: 10px;'>Signature</td>
                <td colspan='2'>जारी करने का स्थान/Place of Issue<br><label class='lead'>$psk</label><hr class='passprehr'></td>
            </tr>
            <tr>
                <td>जारी करने की तिथि/Date of Issue<br><label class='lead'>$datein</label><hr class='passprehr'></td>
                <td>वैधता की अवधि/Date of Expiry<br><label class='lead'>yyyy/mm/dd</label><hr class='passprehr'></td>
            </tr>
        </table>
    </div>
</div>
<div class='container page'>
    <table class='fs-6 compact-table'>
        <tr>
            <td>पिता/कानूनी अभिभावक का नाम/Name of Father/Legal Guardian<br><label class='lead'>$fathname</label><hr class='passprehr'></td>
        </tr>
        <tr>
            <td>माता का नाम/Name of Mother<br><label class='lead'>$mothname</label><hr class='passprehr'></td>
        </tr>
        <tr>
            <td>पति या पत्नी का नाम/Name of Spouse<br><label class='lead'>$spousename</label><hr class='passprehr'></td>
        </tr>
        <tr>
            <td>पता/Address<br><label class='lead'>$resaddr</label><hr class='passprehr'></td>
        </tr>
        <tr>
            <td>पुरान पासपोर्ट का नंबर और इसके जारी होने की तिथि एवं स्थान/Old Passport No. with Date and Place of Issue<br><label class='lead'>‎</label><hr class='passprehr'></td>
        </tr>
        <tr>
            <td>फाइल नंबर/File No.<br><label class='lead'>X-XXXXXXXXXXXXXX</label><hr class='passprehr'></td>
        </tr>
    </table>
</div>

";

$receipt = "
<table class='table table-bordered table-hover fs-5'>
    <tr>
        <td colspan='2' align='center' class='bg-primary-subtle fw-bold fs-5 p-2'><b>ONLINE APPLICATION RECEIPT</b></td>
    </tr>
    <tr>
        <td class='fs-5 text-center text-success bg-success-subtle' colspan='2'>Your appointment is scheduled on <b>$datein</b> at <b>$timein</b> in <b>$psk</b>.</td>
    </tr>
    <tr>
        <td colspan='2' class='bg-dark-subtle fw-bold fs-5 text-center'>1. Application details</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Applicants Photo : </td>
        <td class='fs-5 lead'><img src='uploads/$file_name' height='100px' width='100px'></td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>First Name : </td>
        <td class='fs-5 lead'>$fname</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Last Name : </td>
        <td class='fs-5 lead'>$lname</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Date of Birth : </td>
        <td class='fs-5 lead'>$dob</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Place of Birth : </td>
        <td class='fs-5 lead'>$pob</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Email : </td>
        <td class='fs-5 lead'>$email</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Mobile : </td>
        <td class='fs-5 lead'>$mobile</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Gender : </td>
        <td class='fs-5 lead'>$gender</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Educational Qualification : </td>
        <td class='fs-5 lead'>$edqual</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Employment Type : </td>
        <td class='fs-5 lead'>$emptp</td>
    </tr>
    <tr>
        <td colspan='2' class='bg-dark-subtle fw-bold fs-5 text-center'>2. Family details</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Father's Name : </td>
        <td class='fs-5 lead'>$fathname</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Mother's Name : </td>
        <td class='fs-5 lead'>$mothname</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Guardian's Name : </td>
        <td class='fs-5 lead'>$guardname</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Spouse's Name : </td>
        <td class='fs-5 lead'>$spousename</td>
    </tr>
    <tr>
        <td colspan='2' class='bg-dark-subtle fw-bold fs-5 text-center'>3. Address details</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Residential Address : </td>
        <td class='fs-5 lead'>$resaddr</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Permanent Address : </td>
        <td class='fs-5 lead'>$permaddr</td>
    </tr>
    <tr>
        <td colspan='2' class='bg-dark-subtle fw-bold fs-5 text-center'>4. Identity details</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Aadhar Number : </td>
        <td class='fs-5 lead'>$aadhar</td>   
    </tr>
    <tr>
        <td class='fs-5 text-end'>PAN Number : </td>
        <td class='fs-5 lead'>$pan</td>
    </tr>
    <tr>
        <td colspan='2' class='bg-dark-subtle fw-bold fs-5 text-center'>5. Service details</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Passport Booklet Pages : </td>
        <td class='fs-5 lead'>$pptype</td>
    </tr>
    <tr>
        <td class='fs-5 text-end'>Application Type : </td>
        <td class='fs-5 lead'>$apptype</td>
    </tr>    
    <tr>
        <td class='fs-5 text-end'>Passport Seva Kendra : </td>
        <td class='fs-5 lead'>$psk</td>   
    </tr>
    <tr>
        <td class='fs-5 text-end'>Service Type : </td>
        <td class='fs-5 lead'>$sertype</td>
    </tr>
</table>
</div>
<ul class='list-group mx-5 mb-5 shadow' width='70%'>
<li class='list-group-item list-group-item-danger fw-bold'>IMPORTANT:</li>
<li class='list-group-item'>Please save this receipt for future reference.</li>
<li class='list-group-item'>Make sure you have all the required documents with you.</li>
<li class='list-group-item'>Do not share your application receipt with anyone.</li>
<li class='list-group-item'>Your application is being processed. You will be notified via email and SMS about the next steps.</li>
<li class='list-group-item'>If you have any questions or need assistance, please contact our support team.</li>
</ul>
";

$navbar = include 'navbar.php';

$receipt_full = "<div class='p-3 mb-4 row bg-primary-subtle'>
    <div class='col'>
        <button type='button' class='btn btn-secondary btn-sm' data-bs-toggle='modal' data-bs-target='#myModal'>Preview Passport</button>
    </div>
    <div class='col'>
        <button class='btn btn-secondary btn-sm' onclick='window.print()'>Print Receipt</button>
    </div>
    <div class='col'>
        <a href='uploads/$fname-receipt.pdf' class='btn btn-secondary btn-sm' download>Download Receipt</a>
    </div>
</div>
<div class='modal' id='myModal'>
  <div class='modal-dialog modal-dialog-scrollable modal-lg'>
    <div class='modal-content'>

      <div class='modal-header'>
        <h4 class='modal-title'>Passport Preview</h4>
        <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
      </div>

      <div class='modal-body'>
        $passPreview  
      </div>

    </div>
  </div>
</div>
<div class='mx-5 shadow rounded-4 my-3'>
$receipt
<script>
alert('Application submitted successfully!');

function passPreview() {
    
}
</script>
";

$conn = mysqli_connect("localhost", "root", "", "applications");
if ($conn -> connect_error) {
    die("
<div class='alert alert-danger m-5 fs-4 rounded-4'>
    <div class='row'>
        <div class='col'>
            <strong class='text-danger'>Sorry!</strong> Something went wrong.
        </div>
        <div class='col text-end'>
            <a href='report.php' class='btn btn-danger'>Try Again</a>
        </div>
    </div>
</div>
".$conn->connect_error);
}

$sql = "INSERT INTO applications (
    username,
    password,
    fname,
    dob,
    mobile,
    edqual,
    gender,
    lname,
    pob,
    email,
    emptp,
    father_name,
    guardian_name,
    mother_name,
    spouse_name,
    address,
    perm_address,
    aadhar,
    pan,
    pp_type,
    app_type,
    psk,
    ser_type,
    datein,
    timein
    ) VALUES (
    '$uname',
    '$password',
    '$fname',
    '$dob',
    '$mobile',
    '$edqual',
    '$gender',
    '$lname',
    '$pob',
    '$email',
    '$emptp',
    '$fathname',
    '$guardname',
    '$mothname',
    '$spousename',
    '$resaddr',
    '$permaddr',
    '$aadhar',
    '$pan',
    '$pptype',
    '$apptype',
    '$psk',
    '$sertype',
    '$datein',
    '$timein'
)";

require_once __DIR__.'/vendor/autoload.php';
$mpdf = new \Mpdf\Mpdf();
$mpdf->WriteHTML($receipt);
$mpdf->Output("uploads/$fname-receipt.pdf", "F");

if ($conn -> query($sql) === TRUE) {
echo $navbar.$receipt_full;

} else {
echo "
<div class='alert alert-danger m-5 fs-4 rounded-4'>
    <div class='row'>
        <div class='col'>
            <strong class='text-danger'>Sorry!</strong> Something went wrong.
        </div>
        <div class='col text-end'>
            <a href='report.php' class='btn btn-danger'>Try Again</a>
        </div>
    </div>
</div>
"."<br> Error: " .$conn->error;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mail = new PHPMailer(true);
    try {
        $mail -> isSMTP();
        $mail -> Host = "smtp.gmail.com";
        $mail -> SMTPAuth = true;
        $mail -> Username = "rishimahajan2410@gmail.com";
        $mail -> Password = "zrfp nvmg klbu joig";
        $mail -> SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail -> Port = 587;
        $mail -> setFrom("rishimahajan2410@gmail.com", "Passport Application System");
        $mail -> addAddress($email, $fname." ".$lname);
        $mail -> Subject = "Passport Application Confirmation";
        $mail -> Body = "
        Dear,\n
        $fname $fathname $lname your application has been submitted successfully.\n
        Your appointment for $apptype passport $sertype is scheduled on $datein at $timein in $psk.\n\n
        IMPORTANT:Please bring all the required documents for physical verification at your respective passport seva kendra.
        ";
        if ($mail -> send()) {
            echo "
            <script>
                alert('Application confirmation email has been sent successfully!');
            </script>
            ";
        }
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: $mail->ErrorInfo";
    }
}

?>