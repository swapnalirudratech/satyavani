<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

include ('conn.php'); // Adjust the path as needed
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $city = $_POST['city'];
    $message = $_POST['message'];

    $status = '1';
    $checkmail = "SELECT * FROM `application` WHERE email = '$email'";
    $runcheck = mysqli_query($conn, $checkmail);
    if (mysqli_num_rows($runcheck) > 0) {

        // echo"bsdk";
        $_SESSION['send'] = "unsend";
        header('location:/joinus.php');
        exit();

    } else {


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

            //Recipients
            $mail->setFrom($email, 'Mailer');
            $mail->addAddress('rudratech.karthik1@gmail.com', 'Joe User');           // Add a recipient
            // $mail->addReplyTo('info@example.com', 'Information');
            // $mail->addCC('cc@example.com');
            // $mail->addBCC('bcc@example.com');

            // Content
            $mail->isHTML(true);                                        // Set email format to HTML
            $mail->Subject = 'Applicant request for Satyavani Ministry';
            $mail->Body = '<style>
    td, th {
        border: 1px solid #dddddd;
        text-align: left;
        padding: 8px;
      }
      
      tr:nth-child(even) {
        background-color: #dddddd;
      }
    </style>
    <center><div class="heading" style="width="100%";display:flex; align-items:center; justify-content:center;"><h1><b></b>Applicant Details</b></h1></div></center><br>
    <center><div class="img" style="width="100%";display:flex; align-items:center; justify-content:center;"><img src="https://satyavani.gurukrupahospitalthane.com/wp-content/uploads/2023/08/Make_A_Difference__2_-removebg-preview.png" style="width:100px"> </div></center><br>
    <div class="table">
    <table style="
    border-collapse: collapse;
    width: 100%;">
    <tr>
    <th style="border: 1px solid #dddddd;
    text-align: left;
    padding: 8px;">Name</th>
    <td style="border: 1px solid #dddddd;
    text-align: left;
    padding: 8px;">'.$name.'</td>

   
  </tr>
  <tr style=" background-color: #dddddd59;">
    <th style="border: 1px solid #dddddd;
    text-align: left;
    padding: 8px;">Contact No.</th>
    <td style="border: 1px solid #dddddd;
    text-align: left;
    padding: 8px;">'.$phone.'</td>

  </tr>
  <tr>
  <th style="border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;">Email</th>
  <td style="border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;">'.$email.'</td>
 
</tr>
<tr style=" background-color: #dddddd59;">
  <th style="border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;">City</th>
  <td style="border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;">'.$city.'</td>
 
</tr>
<tr>
  <th style="border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;">Message</th>
  <td style="border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;">'.$message.'</td>
 
</tr>

    </table>
   
    </div>';
            // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

            $mail->send();
            echo 'Message has been sent';
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }

        $insert = "INSERT INTO `application`(`name`, `phone`, `email`, `city`, `message`, `created_at`, `status`) VALUES 
('$name','$phone','$email','$city','$message','$today','$status')";
$runinsert = mysqli_query($conn,$insert);
if($runinsert){

            $_SESSION['send'] = "send";
    header('location:/joinus.php');
    exit();
}else{

            $_SESSION['send'] = "unsend";
    header('location:/joinus.php');
    exit();

        }
    }
}
?>

    </div>
</div>