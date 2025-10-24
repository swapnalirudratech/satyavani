<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate to Satyavani</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body >
<?php include './include/navbar.php' ?>
<div class="flex justify-center items-center h-auto py-6">
    <div class="bg-white rounded-lg shadow-2xl p-8 max-w-3xl w-full">
        <h1 class="text-4xl font-bold text-center mb-6 text-green-600">Support Satyavani</h1>
        <p class="text-gray-600 text-center mb-8">Your contribution helps us spread truth and knowledge. Every donation, big or small, makes a difference.</p>
        
        <div class="grid md:grid-cols-2 gap-8">
            <div class="space-y-4">
                <h2 class="text-2xl font-semibold ">Bank Details</h2>
                <div class="bg-gray-100 p-4 rounded-lg h-[90%] flex flex-col space-y-2">
                    <p><strong>Account Name:</strong> Satyavani Foundation</p>
                    <p><strong>Account Number:</strong> 43301919648</p>
                    <p><strong>IFSC Code:</strong> SBIN0016388</p>
                    <p><strong>Bank Name:</strong> State Bank of India</p>
                </div>
                <!-- <div class="flex space-x-4">
                    <button class="bg-yellow-400 text-white px-4 py-2 rounded-full hover:bg-yellow-700 transition duration-300 flex-1">
                        <i class="fas fa-copy mr-2"></i> Copy Details
                    </button>
                    <button class="bg-green-500 text-white px-4 py-2 rounded-full hover:bg-green-600 transition duration-300 flex-1">
                        <i class="fas fa-share-alt mr-2"></i> Share
                    </button>
                </div> -->
            </div>
            <div class="flex flex-col items-center justify-center">
                <h2 class="text-2xl font-semibold  mb-4">Scan to Donate</h2>
                <img src="../assets/images/qrcode.png" alt="QR Code" class="mb-4 w-48 h-48 rounded-lg shadow-md">
                <p class="text-sm text-gray-500">Scan this QR code with your banking app</p>
            </div>
        </div>
        
        
        
        <div class="mt-12 text-center">
            <p class="text-gray-600">For any queries, please contact us at:</p>
            <p class="font-semibold text-slate-600">support@satyavani.org | +91 9594317727</p>
        </div>
    </div>
</div>
</body>
</html>