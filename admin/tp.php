<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Certificate of Membership</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                text-align: center;
                margin: 0;
                padding: 0;
                background-image: url("3.png"); /* Path to your background image */
                background-size: contain;
                background-repeat: no-repeat;
                background-position: center;
                width: 100vw;
                height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
            }
            .certificate-container {
                // border: 10px solid #03A9F4;
                padding: 30px;
                width: 100%;
                height: 100%;
                box-sizing: border-box;
                /* background-image: url("3.png");
                background-size: contain;
                background-repeat: no-repeat; */
                width: 100%;
                height: 100%;
                position: relative;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                // background: rgba(255, 255, 255, 0.8); /* Semi-transparent white background for readability */
            }
            .certificate-header {
                font-size: 24px;
                font-weight: bold;
                color: #03A9F4;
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
            .logo1 {
                width: 100px;
                height: auto;
            }
        </style>
    </head>
    <body>
        <div class="certificate-container">
            <div class="logo"><img src="/logo.png" class="logo1"></div>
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