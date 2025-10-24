<?php
require_once __DIR__ . '../../../vendor/autoload.php'; // Adjust the path as necessary

include('../config/conn.php');
// Example data - replace with actual dynamic data as needed
if(isset($_POST['submit'])){
$name = $_POST['name'];
$description = $_POST['description'];

$select="SELECT * FROM `application` WHERE id= $name";
$runselect = mysqli_query($conn,$select);
$fetchname = mysqli_fetch_array($runselect);
$name = $fetchname['name'];
// Create an instance of the mPDF class with specified paper size, orientation, and margins
$mpdf = new \Mpdf\Mpdf([
    'format' => 'A4-L',
    'margin_left' => 20,
    'margin_right' => 20,
    'margin_top' => 20,
    'margin_bottom' => 20
]);

// HTML content to be converted to PDF
$html = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate of Membership</title>
    <style>
        body {
            font-family: \'Alex Brush\', cursive;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .certificate-container {
            // border: 10px solid #03A9F4;
            padding: 30px;
            width: 100%;
            height: 100%;
            box-sizing: border-box;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .certificate-header {
            font-size: 24px;
            font-weight: bold;
            color: #ded3b5;
        }
        .certificate-title {
            font-size: 40px;
            font-weight: bold;
            margin: 20px 0;
        }
        .certificate-body {
            font-size: 18px;
            margin: 20px 0;
        }
        .certificate-footer {
            font-size: 16px;
            position: absolute;
            bottom: 30px;
            width: 100%;
        }
        .signature {
            border-top: 1px solid #000;
            width: 200px;
            margin: 0 auto;
            padding-top: 5px;
        }
        .logo1{
width:100px;
height:auto;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
    <div class="logo"><img src="../../images/5.png" class="logo1"></div>
        <div class="certificate-header">Certificate of Membership</div>
        <div class="certificate-title">Satyavani Ministry</div>
        <div class="certificate-body">
            <p>This is to certify that</p>
            <p style="font-size: 24px; font-weight: bold;">' . $name . '</p>
            <p>'.$description.'</p>
            <p style="font-size: 24px; font-weight: bold;">' . $joiningDate . '</p>
        </div>
        <div class="certificate-footer">
            <div class="signature">Signature</div>
            <div>' . $name . '</div>
        </div>
    </div>
</body>
</html>
';
$mpdf->SetWatermarkImage('1.png');
// Write the HTML content to the PDF
$mpdf->WriteHTML($html);
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 1;
// Write the HTML content to the PDF
// $mpdf->WriteHTML($html);

// Force download the PDF
$mpdf->Output('Satyavani_Certificate.pdf', \Mpdf\Output\Destination::INLINE);
    }else{

        ECHO "NOICE";
        print_r($_POST);
    }
?>
