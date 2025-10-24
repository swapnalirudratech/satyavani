<?php
require_once __DIR__ . '../../../vendor/autoload.php'; // Adjust the path as necessary

include('../config/conn.php');

// Example data - replace with actual dynamic data as needed
if(isset($_POST['submit'])){
 $description = $_POST['description'];
 $date = $_POST['date'];

?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script>
        // Function to trigger print dialog
        function printPage() {
            window.print();
        }

        // Run the print function when the page loads
        window.onload = function() {
            printPage();
        };
    </script>
        <style>
            body {
                margin: 0;
                padding: 0;
font-family: "Times New Roman", Times, serif;            }
                td{
text-align: center;
}
            .certificate-container {
                width: 100%;
                height: 100%;
                padding: 20px; /* Padding to create space from the edges */
                box-sizing: border-box; /* Ensures padding is included within the width/height */
            }
                table{
width: 100%;

}
                .logo {
    width: 150px; /* Adjust width as needed */
  
}

.satyavani{
font-family: "Times New Roman", Times, serif;
font-size: 59px;
font-weight:semibold;
            color: #b4842c;
            letter-spacing: 8px;
}
            .satyavani2{
 font-size: 20px;
            margin: 0;
            font-family: "Times New Roman", Times, serif;
}
.satyavani3{
font-size: 12px;
font-weight: 400 !important;
padding-top:10px;
text-align: center;
}
 .date {
            text-align: right;
            font-size: 14px;
            margin-bottom: 20px;
        }
             .content {
            font-size: 14px;
            line-height: 1.6;
        }
          .signature {
            margin-top: 40px;
            font-size: 14px;
            text-align: left;
        }
           
        .footer {
            margin-top: 50px;
            font-size: 12px;
            text-align: center;
            color: #777;
        }
        .letterhead{

            display: flex;
            justify-content: center;
            align-items: center
        }
        .logocontainer{

            display: flex;
            align-items: center;
            justify-content: center;
            width: 150px;
        }
        .logo{

            width: 150px;
        }
        h2,h1{

            margin: 0;
            padding: 0;
            text-align: center;
        }
.signaturepic{

    width: 200px;
}

        </style>
    </head>
    <body>
        <div class="certificate-container">
        <!-- <table>
        <tr>
        <td style="width: 150px;"><img src="/assets/images/logo - Copy (1).jpg" class="logo"></td>
        <td>
         <div class="header">
            <h1 class="satyavani">SATYAVANI</h1>
            <h2 class="satyavani2">CHARITABLE TRUST</h2>
            <p class="satyavani3">Date: 25 Aug 2023, Public Trusts E- 0013427(THN), CSR, 12A/80G</p>
        </div>
        </td>
        
        </tr>
        </table> -->
        <div class="letterhead">

        <div class="logocontainer">
        <img class="logo" src="/assets/images/logo - Copy (1).jpg" >
        </div>
        <div class="header">
            <h1 class="satyavani">SATYAVANI</h1>
            <h2 class="satyavani2">CHARITABLE TRUST</h2>
            <p class="satyavani3">Date: 25 Aug 2023, Public Trusts E- 0013427(THN), CSR, 12A/80G</p>
        </div>
        </div>
        <hr>
         <div class="date" style="padding-top: 10px; font-weight: bold;">
            Date: <?= $date  ?>
        </div>
        <div class="content">
          <?= $description ?>
        </div>

<table style="width:60%">
<tr>

<td style="height:fit-content">
            <img class="signaturepic" src="/assets/images/lettersignature.jpg" alt="Signature"> <!-- Add your signature image path -->

</td>
<td>
                    <img class="logo" src="/assets/images/letterstamp.jpg" alt="Signature"> <!-- Add your signature image path -->

</td>
</tr>
</table>

        <div class="footer">
            <p>Register Office Address</p>
            <p>14/103, Sahakar Nagar, New Ayre Road, Near Kopar Station, Dombivli - 421201,<br> Contact Number: 8282430471/9594377729/9324656457</p>
        </div>
        </div>
        
    </body>
    </html>

<?php }
?>
