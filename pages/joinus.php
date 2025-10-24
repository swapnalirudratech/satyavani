<?php 
session_start();
// print_r($_SESSION);
include '../pages/include/navbar.php' ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Satyavani - Be the Change</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            clifford: '#da373d',
          },
          boxShadow: {
            'custom': '0px 25px 20px -20px rgb(0 0 0 / 5%)',
          },
        }
      }
    }
</script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Ensure the image does not scroll with the form */
        .container {
            display: flex;
        }

        .form-container {
            flex: 1;
            overflow-y: auto;
        }

        .image-container {
            width: 400px;
            flex-shrink: 0;
        }

        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
</head>


<body class="bg-gray-100 font-['Poppins']">
    <div class="container w-[50%] mx-auto max-md:w-[90%]">
        <div class="form-container bg-white p-8 rounded-lg shadow-lg mt-7 ">
            <h1 class="text-2xl font-semibold mb-6 text-gray-800">Join Us Form</h1>
            <form action="./joinusmail.php" method="POST">
                <div class="grid grid-cols-1  max-md:flex-col max-md:flex gap-6">
                    <!-- First Name -->
                    <div class="flex flex-col">
                        <label for="first-name" class="mb-2 text-gray-700">First Name <span
                                class="text-red-500">*</span></label>
                        <input id="first-name" name="first-name" type="text"
                            class="border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <span class="text-red-500 text-sm mt-1">First Name is required.</span>
                    </div>

                    <!-- Last Name -->
                    <div class="flex flex-col">
                        <label for="last-name" class="mb-2 text-gray-700">Last Name <span
                                class="text-red-500">*</span></label>
                        <input id="last-name" name="last-name" type="text"
                            class="border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <span class="text-red-500 text-sm mt-1">Last Name is required.</span>
                    </div>

                    <!-- Email Id -->
                    <div class="flex flex-col col-span-2">
                        <label for="email" class="mb-2 text-gray-700">Email Id <span
                                class="text-red-500">*</span></label>
                        <input id="email" name="email" type="email"
                            class="border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <span class="text-gray-600 text-sm mt-1">example@gmail.com</span>
                    </div>

                    <!-- Mobile No -->
                    <div class="flex flex-col">
                        <label for="mobile" class="mb-2 text-gray-700">Mobile No <span
                                class="text-red-500">*</span></label>
                        <input id="mobile" name="phone" type="text"
                            class="border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <span class="text-red-500 text-sm mt-1">Mobile number is required.</span>
                    </div>

                    <!-- Gender -->
                    <div class="flex flex-col">
                        <label class="mb-2 text-gray-700">Gender <span class="text-red-500">*</span></label>
                        <div class="flex items-center space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" name="gender" value="male" class="form-radio text-blue-500"
                                    required>
                                <span class="ml-2">Male</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="gender" value="female" class="form-radio text-blue-500"
                                    required>
                                <span class="ml-2">Female</span>
                            </label>
                        </div>
                        <span class="text-red-500 text-sm mt-1">Gender Required</span>
                    </div>

                    <!-- Date of Birth -->
                    <div class="flex flex-col">
                        <label for="dob" class="mb-2 text-gray-700">Date of Birth <span
                                class="text-red-500">*</span></label>
                        <input id="dob" name="dob" type="date"
                            class="border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <span class="text-red-500 text-sm mt-1">Date of Birth is required.</span>
                    </div>

                    <!-- Pincode -->
                    <div class="flex flex-col">
                        <label for="pincode" class="mb-2 text-gray-700">Pincode <span
                                class="text-red-500">*</span></label>
                        <input id="pincode" name="pincode" type="text"
                            class="border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <span class="text-red-500 text-sm mt-1">PIN Code is required.</span>
                    </div>

                    <!-- Country -->
                    <div class="flex flex-col">
                        <label for="country" class="mb-2 text-gray-700">Country <span
                                class="text-red-500">*</span></label>
                        <input id="country" name="country" type="text"
                            class="border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <span class="text-red-500 text-sm mt-1">Country is required.</span>
                    </div>

                    <!-- State -->
                    <div class="flex flex-col">
                        <label for="state" class="mb-2 text-gray-700">State <span class="text-red-500">*</span></label>
                        <input id="state" name="state" type="text"
                            class="border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <span class="text-red-500 text-sm mt-1">State Required</span>
                    </div>

                    <!-- City -->
                    <div class="flex flex-col">
                        <label for="city" class="mb-2 text-gray-700">City <span class="text-red-500">*</span></label>
                        <input id="city" name="city" type="text"
                            class="border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <span class="text-red-500 text-sm mt-1">City is required.</span>
                    </div>

                    <!-- Address -->
                    <div class="flex flex-col col-span-2">
                        <label for="address" class="mb-2 text-gray-700">Address <span
                                class="text-red-500">*</span></label>
                        <textarea id="address" name="address" rows="3"
                            class="border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required></textarea>
                        <span class="text-red-500 text-sm mt-1">Address is required.</span>
                    </div>

                    <!-- Nationality -->
                    <div class="flex flex-col">
                        <label for="nationality" class="mb-2 text-gray-700">Nationality <span
                                class="text-red-500">*</span></label>
                        <input id="nationality" name="nationality" type="text"
                            class="border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <span class="text-red-500 text-sm mt-1">Nationality is required.</span>
                    </div>

                    <!-- Running Club -->
                    <div class="flex flex-col col-span-2">
                        <label for="running-club" class="mb-2 text-gray-700">If you are a member of a running club,
                            please select the running club you represent:</label>
                        <input id="running-club" name="running-club" type="text"
                            class="border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Occupation -->
                    <div class="flex flex-col">
                        <label for="occupation" class="mb-2 text-gray-700">Occupation</label>
                        <select id="occupation" name="occupation"
                            class="border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select your occupation</option>
                            <option value="student">Student</option>
                            <option value="employed">Employed</option>
                            <option value="self-employed">Self-Employed</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>

                <button type="submit" name="submit"
                    class="mt-6 bg-blue-500 text-white p-3 rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">Submit</button>
            </form>
        </div>

    </div>
</body>

</html>