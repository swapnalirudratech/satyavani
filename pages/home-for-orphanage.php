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
            background-image: url("../assets/images/home1.jpeg");
            background-position: top center;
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
        .we_doingimg img{

            width: 100%;
        }
        .topbanner h1{

            font-size: 2rem;
        }
    </style>
</head>

<body>
    <!-- <p>hello</p> -->
    <?php include './include/navbar.php' ?>

    <div class="containerss">
        <div class="topbanner">
            <h1 class="section_paragraph max-md:text-3xl">Home for Orphanage</h1>
        </div>
        <div class="what_We_do fadeDown">
            <div class="what_We_doin max-md:flex-col">
                <div class="we_doingimg max-md:w-full"><img src="/assets/images/photo_6278384757117140334_y.jpg"></div>
                <div class="we_doingtext max-md:w-full">
                    <div class="whatwe_text">
    
                        <h2 class="headingofcontent max-md:text-2xl max-md:text-center">Offers Comprehensive Support</h2>
                        <P class="max-md:py-4">This framework offers a strong narrative for the program, emphasizing both immediate and long-term solutions to hunger and homelessness.:</P>
                    </div>
                    <div class="whatwe_text flex items-start justify-start flex-col gap-4">
                        <p><b>Provides a Safe Haven:</b> Our facility serves as a safe and loving home for children in need, where they can grow and thrive in a positive environment.</p>
                        <p><b>Offers Comprehensive Support:</b>From healthcare to education, we cover all aspects of a child’s wellbeing to ensure they have a well-rounded upbringing.</p>
                        <p><b>Fosters Emotional Growth:</b> In addition to physical needs, we focus on the emotional growth of each child by providing them with individual attention, counseling, and mentorship.</p>

                    </div>
                </div>

            </div>


        </div>
        <div class="solution1 section_paragraph max-md:h-auto">
            <div class="solutions max-md:flex-col">

                <div class="solutiontext max-md:w-full">
                    <div class="solution_text max-md:w-full">
                            <h2 class="solutionofcontent max-md:text-3xl max-md:text-center">Initiative to Home for Orphanage Program
                            </h2>
                        <p class="max-md:py-4 max-md:text-center">The Home for Orphanage program at Satyavani Ministry is dedicated to providing a safe, nurturing, and supportive environment for orphaned and vulnerable children. Our solutions focus on:
                        </p>
                        <ul class="flex flex-col items-center justify-start gap-4 pt-5">
                            <li class="text-gray-600"><b>Comprehensive Care</b>: We offer a secure home where children receive nutritious meals, clothing, healthcare, and education, ensuring their holistic development.</li>
                            <li class="text-gray-600"><b>Emotional and Psychological Support:</b> We recognize the emotional challenges orphaned children face, and our team of counselors and caregivers provide constant emotional support and guidance.</li>
                            <li class="text-gray-600"><b>Educational Opportunities</b>: Education is a key part of our mission, and we ensure that each child has access to quality education, vocational training, and life skills development to prepare them for a brighter future.</li>
                        </ul>

                    </div>


                </div>
                <div class="solutionimg max-md:w-full max-md:rounded-lg"><img src="/assets/images/aboutus5.jpeg" class="max-md:rounded-lg"></div>

            </div>


        </div>
        <div class="solution">
            <div class="solutions max-md:flex-col-reverse">
                <div class="educationimg section_paragraph max-md:w-full"><img src="../assets/images/food3.webp"></div>
                <div class="solutiontext fadeRight max-md:w-full">
                    <div class="solution_text max-md:w-full max-md:text-center ">
                        <h2 class="solutionofcontent max-md:text-3xl">Join Us in Making a <br>Difference</h2>
                        <p class="max-md:py-4">At Satyavani Ministry, we believe that creating meaningful change requires a collective effort. Your support can transform lives and help us reach our goals. Here’s how you can get involved:
                        </p>
                    </div>

                    <div class="solution_text">

                        <ul class=" flex flex-col items-center justify-start gap-5">
                            <li class="text-gray-600 text-sm"><strong>Volunteer:</strong> Offer your time and skills to directly impact our programs. Whether it’s organizing events, assisting with food distribution, or mentoring children, your involvement makes a difference.</li>
                            <li class="text-gray-600 text-sm"><strong>Donate:</strong> Financial contributions are vital to sustaining and expanding our programs. Your donations help us provide essential resources, from food and clothing to educational materials and healthcare services.</li>
                            <li class="text-gray-600 text-sm"><strong>Partner with Us:</strong>Collaborate with us to leverage your organization’s resources, expertise, or network. Together, we can enhance the reach and effectiveness of our initiatives.</li>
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