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
            background-image: url("../assets/images/youth1.webp");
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
    </style>
</head>

<body>
    <!-- <p>hello</p> -->
    <?php include './include/navbar.php' ?>
    <style>
     @media (max-width: 500px) {
            .we_doingimg img{

                width: 100%;
            }
  .outer-container {
    padding: 10px 20px 10px 20px;
  }

  .section-head-text {
    text-align: center;
  }
  .section-subhead-text{

    line-height: normal;
  }
  .containerss{

    gap: 50px;
  }
  .solutions{
      width: 90%;
  }
  .solution_text p {
      width: 100%;
  }
  .content__container__list{

    padding-left: 0px;
  }
  .content__container__list__item{

    font-size: 2.875rem;
    line-height: 2.4rem;  }

    .topbanner h1 {

font-size: 2rem;
text-align: center;
}
}
</style>
    <div class="containerss">
        <div class="topbanner">
            <h1 class="section_paragraph">Youth and Counseling</h1>
        </div>
        <div class="what_We_do fadeDown">
            <div class="what_We_doin max-md:flex-col">
                <div class="we_doingimg max-md:w-full"><img src="/assets/images/youth2.jpeg"></div>
                <div class="we_doingtext max-md:w-full">
                    <div class="whatwe_text">
    
                        <h2 class="headingofcontent max-md:text-3xl max-md:text-center">Youth and CounselingS</h2>
                        <P class="max-md:text-center max-md:py-4">Through the Disaster Relief program, Satyavani Ministry:</P>
                    </div>
                    <div class="whatwe_text flex items-start justify-start flex-col gap-4">
                        <p><b>Provides Professional Counseling:</b> Our counselors work with young individuals to understand their personal challenges, offering emotional support and practical advice to help them overcome difficulties.</p>
                        <p><b>Organizes Workshops and Seminars:</b> We conduct workshops focused on mental health, career planning, and life skills, ensuring that youth have access to critical knowledge and tools for their personal and professional growth.</p>
                        <p><b>Supports Youth at Risk:</b> For those facing difficult circumstances such as homelessness, substance abuse, or family conflict, we offer specialized support to help them get back on track and make positive changes.</p>
                        <p><b>Mentorship and Peer Support:</b>We connect youth with mentors and peer groups to create a supportive network where they can share experiences, receive guidance, and feel empowered to make positive choices.</p>

                    </div>
                </div>

            </div>


        </div>
        <div class="solution1 section_paragraph max-md:h-auto">
            <div class="solutions max-md:flex-col">

                <div class="solutiontext max-md:w-full  ">
                    <div class="solution_text w-[90%] max-md:w-full">
                            <h2 class="solutionofcontent max-md:text-3xl max-md:text-center">Youth and Counseling Program :</h2>
                        <p class="max-md:text-center max-md:py-4">The Youth and Counseling program at Satyavani Ministry is designed to provide guidance, emotional support, and empowerment to young people, helping them navigate life’s challenges. Our solutions focus on:
                        </p>
                        <ul class="list-disc flex flex-col items-center justify-start gap-4 pt-5">
                            <li class="text-gray-600"><b>Emotional and Mental Well-being</b>:We offer one-on-one counseling sessions with trained professionals to address issues such as anxiety, depression, peer pressure, and family difficulties.</li>
                            <li class="text-gray-600"><b>Life Skills Development:</b> Our program equips youth with essential life skills, including communication, decision-making, and conflict resolution, empowering them to face challenges confidently.</li>
                            <li class="text-gray-600"><b>Career Guidance</b>:We help young people explore career paths, provide educational support, and offer vocational training to ensure they have the tools they need to build a successful future.</li>
                        </ul>

                    </div>


                </div>
                <div class="solutionimg max-md:w-full"><img src="/assets/images/youth2.jpg"></div>

            </div>


        </div>
        <div class="solution">
            <div class="solutions max-md:flex-col-reverse">
                <div class="educationimg section_paragraph max-md:w-full "><img src="../assets/images/youth3.jpg"></div>
                <div class="solutiontext fadeRight max-md:w-full">
                    <div class="solution_text max-md:w-full">
                        <h2 class="solutionofcontent max-md:text-3xl max-md:text-center">Join Us in Making a Difference</h2>
                        <p class="max-md:py-4 max-md:text-center">At Satyavani Ministry, we believe that everyone has the power to contribute to the well-being of our communities and the lives of those in need. Here's how you can become a part of our mission:
                        </p>
                    </div>

                    <div class="solution_text">

                        <ul class=" flex flex-col items-center justify-start gap-5">
                            <li class="text-gray-600 text-sm"><strong>Volunteer Your Time:</strong>  Whether it’s helping with our Disaster Relief efforts, distributing food through the Foodpack to Footpath program, or mentoring children in the Home for Orphanage program, your time and effort can create meaningful change.</li>
                            <li class="text-gray-600 text-sm"><strong>Contribute Financially:</strong>Your donations go directly to supporting our various initiatives, from providing daily essentials to orphans and vulnerable communities to rebuilding lives after disasters. Every contribution makes a difference.</li>
                            <li class="text-gray-600 text-sm"><strong>Partner with Us:</strong>If you represent an organization, business, or community group, you can collaborate with us to strengthen our programs and expand our reach. Together, we can maximize the impact of our efforts.</li>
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