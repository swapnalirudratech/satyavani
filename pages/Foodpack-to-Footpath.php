<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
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
    <script src="https://kit.fontawesome.com/eaa0f4722e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
    <title>Document</title>
    <style>
        body {

            padding: 0;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            /* gap: 150px; */
            overflow-x: hidden;
        }

        .containerss {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 100px;

        }

        .topbanner {
            position: relative;
            /* top: 10vh; */
            width: 100vw;
            height: 50vh;
            background-image: url("../assets/images/food4.webp");
            background-position: center center;
            background-size: cover;
            background-attachment: fixed;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            color: whitesmoke;
            overflow: hidden;
            /* to ensure pseudo-element doesn't overflow */
            /* font-size: 2rem; */
        }

        .topbanner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: inherit;
            /* inherit the background image */
            background-position: inherit;
            background-size: inherit;
            background-attachment: inherit;
            background-repeat: inherit;
            filter: brightness(0.7);
            /* adjust brightness */
            z-index: 1;
        }

        .topbanner>* {
            position: relative;
            z-index: 2;
            /* ensure content is above the pseudo-element */
        }

        .topbanner h1 {

            font-size: 4rem;
            font-weight: 600;
        }

        .what_We_do {
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;

        }

        .what_We_doin {

            width: 90%;
            display: flex;
            align-items: left;
            justify-content: center;
            gap: 6vh;
        }

        .we_doingimg {

            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .we_doingimg img {

            width: 90%;
            border-radius: 15px;
        }

        .we_doingtext {

            width: 40%;
            display: flex;
            flex-direction: column;
            gap: 3vw;


        }

        .whatwe_text {

            display: flex;
            flex-direction: column;
            align-items: left;
            justify-content: center;

        }

        .whatwe_text p {

            color: #777777;
            font-size: 14px;
        }

        .headingofcontent {

            color: #333333;
            font-size: 45px;
            margin: 0;
        }

        .headingoftext {

            color: #FFC62A;
            font-family: "Urbanist", Sans-serif;
            font-size: 17px;
            font-weight: 700;
        }

        .what_We_do {
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;

        }

        .what_We_doin {

            width: 90%;
            display: flex;
            align-items: left;
            justify-content: center;
            gap: 6vh;
        }

        .we_doingimg {

            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .we_doingimg img {

            width: 90%;
            border-radius: 15px;
        }

        .we_doingtext {

            width: 40%;
            display: flex;
            flex-direction: column;
            gap: 3vw;


        }

        .whatwe_text {

            display: flex;
            flex-direction: column;
            align-items: left;
            justify-content: center;

        }

        .whatwe_text p {

            color: #777777;
            font-size: 14px;
        }

        .headingofcontent {

            color: #333333;
            font-size: 45px;
            margin: 0;
            line-height: 3.5rem;
            font-weight: 600;
        }

        .headingoftext {

            color: #FFC62A;
            font-family: "Urbanist", Sans-serif;
            font-size: 17px;
            font-weight: 700;
        }

        .solution1 {
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;
            /* background-image: url("../assets/images/food4.png"); */
            background-position: bottom left;
            background-size: cover;
            background-repeat: no-repeat;
            /* background-attachment: fixed; */
            /* object-fit: content; */
            height: 70vh;

        }

        .solution {
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;
            /* background-image: url("../assets/images/Stray_Animal_Feeding5.png"); */

        }

        .solutions {

            width: 90%;
            display: flex;
            align-items: left;
            justify-content: center;
            gap: 6vh;
        }

        .solutionimg {

            width: 40%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .solutionimg img {

            width: 100%;
            /* border-radius: 15px; */
        }

        .solutiontext {

            width: 55%;
            display: flex;
            flex-direction: column;
            gap: 2vw;


        }

        .solution_text {

            display: flex;
            flex-direction: column;
            align-items: left;
            justify-content: center;

        }

        .solution_text p {

            color: #777777;
            font-size: 14px;
        }

        .solutionofcontent {

            color: #333333;
            font-size: 45px;
            margin: 0;
            line-height: 3.5rem;
            font-weight: 600;
        }

        .solutionoftext {

            color: #FFC62A;
            font-family: "Urbanist", Sans-serif;
            font-size: 17px;
            font-weight: 700;
        }

        .educationimg {

            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .educationimg img {

            width: 100%;
            border-radius: 15px;
        }
    </style>
</head>

<body>
    <!-- <p>hello</p> -->
    <?php include './include/navbar.php' ?>
    <style>
        @media (max-width: 500px) {
            .we_doingimg img {

                width: 100%;
            }

            .outer-container {
                padding: 10px 20px 10px 20px;
            }

            .section-head-text {
                text-align: center;
            }

            .section-subhead-text {

                line-height: normal;
            }

            .containerss {

                gap: 50px;
            }

            .solutions {
                width: 90%;
            }

            .solution_text p {
                width: 100%;
            }

            .content__container__list {

                padding-left: 0px;
            }

            .content__container__list__item {

                font-size: 2.875rem;
                line-height: 2.4rem;
            }
        }
    </style>
    <div class="containerss">
        <div class="topbanner">
            <div class="content__container section_paragraph">


                <ul class="">

                    <li class="content__container__list__item ">Foodpack to Footpath</li>

                </ul>
            </div>
        </div>
        <div class="what_We_do fadeDown">
            <div class="what_We_doin max-md:flex-col">
                <div class="we_doingimg max-md:w-full">
                    <video controls class="w-full h-[50vh] object-cover">
                        <source src="/assets/images/v1.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="we_doingtext max-md:w-full">
                    <div class="whatwe_text max-md:w-full max-md:text-center">

                        <h2 class="headingofcontent max-md:text-3xl">Foodpack to Footpath</h2>
                        <P>This framework offers a strong narrative for the program, emphasizing both immediate and long-term solutions to hunger and homelessness.:</P>
                    </div>
                    <div class="whatwe_text flex items-start justify-start flex-col gap-4 max-md:w-full max-md:py-5">
                        <p><b>Organizes Food Drives:</b> We collaborate with volunteers and donors to distribute food packs filled with essentials like grains, fruits, and ready-to-eat meals.</p>
                        <p><b>Supports Homeless Individuals:</b>Our team engages with the homeless, offering not just food but also companionship and emotional support.</p>
                        <p><b>Collaborates with Local Networks:</b> We work with local shelters, businesses, and governments to create a network of care that extends beyond food aid, focusing on long-term rehabilitation.</p>

                    </div>
                </div>

            </div>


        </div>
        <div class="solution1 section_paragraph max-md:h-auto">
            <div class="solutions max-md:flex-col">

                <div class="solutiontext max-md:w-full max-md:text-center">
                    <div class="solution_text">
                        <h2 class="solutionofcontent max-md:text-3xl">Initiative to Foodpack to Footpath Program:</h2>
                        <p class="max-md:py-4">At Satyavani Ministry, we recognize the pressing need to provide nourishment and support to those facing hunger and homelessness. Our Foodpack to Footpath program addresses this by offering practical and compassionate solutions:
                        </p>
                        <ul class="list-none flex flex-col items-center justify-start gap-4 pt-5 max-md:text-left">
                            <li class="text-gray-600"><b>Food Distribution</b>: We deliver nutritious food packs to individuals living on the streets, ensuring they have access to regular meals.</li>
                            <li class="text-gray-600"><b>Sustainable Support</b>: Beyond immediate food relief, we work on sustainable solutions, such as partnerships with local shelters and communities to ensure ongoing care.</li>
                            <li class="text-gray-600"><b>Empowerment Initiatives</b>: Alongside food, we provide information and resources that empower individuals to transition from the streets to secure housing and stable lives.</li>
                        </ul>

                    </div>


                </div>
                <div class="solutionimg max-md:w-full max-md:rounded-lg"><img src="../assets/images/food2.jpg" class="max-md:rounded-lg"></div>

            </div>


        </div>
        <div class="solution">
            <div class="solutions max-md:flex-col-reverse">
                <div class="educationimg section_paragraph max-md:w-full">
                <video controls class="w-full h-[50vh] object-cover">
                        <source src="/assets/images/v2.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="solutiontext fadeRight max-md:w-full">
                    <div class="solution_text max-md:w-full max-md:text-center">
                        <h2 class="solutionofcontent max-md:text-3xl">Join Us in Making a <br>Difference</h2>
                        <p class="max-md:py-4 ">At Satyavani Ministry, we believe that together we can create lasting change. Whether you want to volunteer your time, contribute resources, or simply spread the word, there are many ways you can join us in our mission.
                        </p>
                    </div>

                    <div class="solution_text">

                        <ul class="list-none flex flex-col items-center justify-start gap-5">
                            <li class="text-gray-600 text-sm"><strong>Volunteer:</strong> Be part of our hands-on efforts by helping with food distribution, organizing drives, or offering your unique skills to support our programs.</li>
                            <li class="text-gray-600 text-sm"><strong>Donate:</strong> Your financial contributions help us expand our reach, ensuring that we can continue providing essential services to those in need.</li>
                            <li class="text-gray-600 text-sm"><strong>Spread Awareness:</strong> Share our mission with your community—whether through social media or word of mouth, you can inspire others to get involved.</li>
                            <li class="text-gray-600 text-sm"><strong>Partner with Us:</strong> Collaborate with Satyavani Ministry through corporate sponsorships, local partnerships, or by providing resources that help us reach more people.</li>
                        </ul>
                    </div>
                </div>


            </div>


        </div>
        <div
            class="w-full h-[80vh] flex flex-col bg-cover bg-fixed bg-[url('/assets/images/7.webp')] items-center justify-center gap-6">
            <div class="w-full h-full bg-[#00000082] flex flex-col items-start justify-center gap-6 px-12 max-md:px-6">
                <h2 class="text-left text-5xl text-white font-bold leading-tight max-md:text-3xl">
                    <span class="block">Join Us in Building a</span>
                    <span class="block text-[#64c034]">Brighter Future Together</span>
                </h2>
                <div class="w-32 h-1 bg-[#64c034] mb-4 max-md:w-24"></div>
                <p class="text-base w-[50%] font-normal text-left text-white leading-relaxed max-md:w-full max-md:text-sm max-md:leading-normal">
                    Your support can ignite transformation and empower change in the lives of those in need. With your donation,
                    we can provide vital resources, support education, and foster sustainable livelihoods for marginalized
                    communities.
                </p>
                <button class="bg-[#64c034] hover:bg-[#48a717]/90 text-white font-bold py-2 px-4 rounded-full">Join Us</button>
            </div>
        </div>
    </div>
    <?php include './include/footer.php' ?>
    <script src="/assets/script/main.js"></script>

</body>

</html>