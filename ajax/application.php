<?php
require_once '../vendor/autoload.php'; // Adjust the path as necessary

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
include '../admin/admin/config/conn.php';
// session_start();
if (isset($_POST['id'])) {
    // $username = $_POST['username'];
    // $password = $_POST['password'];
    // echo $username;
    $id = $_POST['id'];
    // echo $id;
    $update = "UPDATE `application` SET `status`='0' WHERE id = $id";
    $runupdate = mysqli_query($conn, $update);
    if ($runupdate) {
        $_SESSION['allow'] = "ok";
        echo "ok";

        $select = "SELECT * FROM `application` WHERE id= $id";
        $runselect = mysqli_query($conn, $select);
        $fetchname = mysqli_fetch_array($runselect);
        $name = $fetchname['name'];
        $email = $fetchname['email'];

        // $name = $_POST['name'];
        $description = "Your support can ignite transformation and empower change in the lives of those in need. With your donation, we can provide vital resources, support education, and foster sustainable livelihoods for marginalized communities.";
        $joiningDate = $fetchname['created_at'];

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
                <div class="logo"><img src="../admin/images/5.png" class="logo1"></div>
                <div class="certificate-header">Certificate of Membership</div>
                <div class="certificate-title">Satyavani Ministry</div>
                <div class="certificate-body">
                    <p>This is to certify that</p>
                    <p style="font-size: 24px; font-weight: bold;">' . $name . '</p>
                    <p>' . $description . '</p>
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

        $mpdf->SetWatermarkImage('../admin/admin/pages/1.png');
        // Write the HTML content to the PDF
        $mpdf->WriteHTML($html);
        $mpdf->showWatermarkImage = true;
        $mpdf->watermarkImageAlpha = 1;

        // Save the PDF to the specified path
        $pdfFilePath = __DIR__ . '/../pdf/Satyavani_Certificate.pdf';
        $mpdf->Output($pdfFilePath, \Mpdf\Output\Destination::FILE);

        if ($mpdf) {
            $mail = new PHPMailer(true);

            try {
                //Server settings
                $mail->isSMTP();                                            // Set mailer to use SMTP
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;                                   // Enable SMTP authentication
                $mail->Username = 'rudratech.karthik1@gmail.com';                     // SMTP username
                $mail->Password = 'tyuwjrhiymzidksk';                               // SMTP password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption, `PHPMailer::ENCRYPTION_SMTPS` also accepted
                $mail->Port = 587;                                    // TCP port to connect to

                // Define the sender email address
              
                //Recipients
                $mail->setFrom('rudratech.karthik1@gmail.com', 'Mailer');
                $mail->addAddress($email, 'Joe User');           // Add a recipient
                // $mail->addReplyTo('info@example.com', 'Information');
                // $mail->addCC('cc@example.com');
                // $mail->addBCC('bcc@example.com');

                // Attach the generated PDF as an attachment
                $mail->addAttachment($pdfFilePath);

                // Content
                $mail->isHTML(true);                                        // Set email format to HTML
                $mail->Subject = 'Here is the subject';
                $mail->Body = 'This is the HTML message body <b>in bold!</b>';
                $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

                $mail->send();
                // echo 'Message has been sent';
            } catch (Exception $e) {
                echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
        }
    } else {
        // Handle error
        echo "Failed to update application status.";
    }
}
?>
