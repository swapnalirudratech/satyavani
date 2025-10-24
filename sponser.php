<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sponsorship Marquee</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.2.7/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .marquee {
            overflow: hidden;
            white-space: nowrap;
            box-sizing: border-box;
        }
        .marquee-content {
            display: inline-block;
            padding-left: 100%;
            animation: marquee 15s linear infinite;
        }
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-4 bg-blue-500 text-white text-lg font-semibold text-center">
                Our Proud Sponsors
            </div>
            <div class="marquee bg-gray-200">
                <div class="marquee-content flex items-center space-x-8 p-4">
                    <img src="https://via.placeholder.com/150" alt="Sponsor 1" class="h-16">
                    <img src="https://via.placeholder.com/150" alt="Sponsor 2" class="h-16">
                    <img src="https://via.placeholder.com/150" alt="Sponsor 3" class="h-16">
                    <img src="https://via.placeholder.com/150" alt="Sponsor 4" class="h-16">
                    <img src="https://via.placeholder.com/150" alt="Sponsor 5" class="h-16">
                </div>
            </div>
            <div class="p-4 text-center text-gray-600">
                Thank you to our amazing sponsors for their support!
            </div>
        </div>
    </div>
</body>
</html>
