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
            width: 100vw;
            height: 50vh;
            background-image: url("/assets/images/Health9997.jpg");
            background-position: center;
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
            font-weight: 600;
        }

        .headingoftext {

            color: #FFC62A;
            font-family: "Urbanist", Sans-serif;
            font-size: 17px;
            font-weight: 700;
        }

        .solution {
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;

        }

        .solutions {

            width: 80%;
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

            width: 50%;
            display: flex;
            flex-direction: column;
            gap: 2vw;
            padding-top: 2rem;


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
            width: 70%;
            padding-top: 2rem;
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
}
</style>
    <!-- <p>hello</p> -->
    <div class="containerss">
        <div class="topbanner">
            <div class="content__container section_paragraph">


                <ul class="content__container__list max-md:pl-0">
                    <li class="content__container__list__item max-md:text-3xl">Savaasthy Seva</li>
                    <li class="content__container__list__item">Healthcare Initiatives</li>
                    <li class="content__container__list__item">Savaasthy Seva</li>
                    <li class="content__container__list__item ">Healthcare Initiatives</li>

                </ul>
            </div>
        </div>
        <div class="what_We_do">
            <div class="what_We_doin max-md:flex-col ">
                <div class="we_doingimg fadeDown max-md:w-full"><img src="../assets/images/md-shazzadul-alam-h4LeQSQvu_I-unsplash.jpg" class="max-md:w-full"></div>
                <div class="we_doingtext fadeDown max-md:w-full">
                    <div class="whatwe_text max-md:w-full">

                        <h2 class="headingofcontent max-md:text-center max-md:w-full max-md:text-3xl max-md:py-4" >Savaasthy Seva</h2>
                        <p class="max-md:text-center">Savaasthy Seva, meaning “Health Service” in Hindi, is a cornerstone of our commitment to holistic
                            well-being at Satyavani Charity. Through our Savaasthy Seva initiatives, we aim to promote
                            access to healthcare services and improve health outcomes for underserved communities. Our
                            programs encompass a range of healthcare services, including preventive care, medical treatment,
                            health education, and community outreach. </p>
                    </div>
                    <div class="whatwe_text max-md:text-center">
                        <p>By collaborating with healthcare professionals, volunteers, and local partners, we strive to
                            address the healthcare needs of individuals and families, ensuring that everyone has the
                            opportunity to lead healthy and fulfilling lives.</p>
                    </div>
                </div>

            </div>


        </div>
        <div class="solution">
            <div class="solutions max-md:flex-col">

                <div class="solutiontext fadeLeft max-md:w-full">
                    <div class="solution_text max-md:w-full max-md:text-center">
                        <h2 class="solutionofcontent max-md:text-3xl max-md:w-full">Savaasthy Seva: Healing Hearts, Changing Lives</h2>
                        <p class=" max-md:w-full">Savaasthy Seva embodies our commitment to ensuring access to healthcare services for all,
                            irrespective of their circumstances. Through our initiatives, we strive to promote well-being,
                            prevent illness, and empower individuals to lead healthier lives.
                        </p>
                    </div>


                </div>
                <div class="solutionimg fadeRight max-md:w-full rounded-lg"><img src="../assets/images/siddhant-soni-CvqCzwVOhCM-unsplash.jpg"></div>

            </div>


        </div>
        <div class="solution">
            <div class="solutions section_paragraph max-md:flex-col-reverse">
                <div class="educationimg max-md:w-full"><img src="../assets/images/vigneshwar-rajkumar-ARM0cLWgtuI-unsplash.jpg" class="max-md:w-full"></div>
                <div class="solutiontext max-md:w-full">
                    <div class="solution_text max-md:w-full">
                        <h2 class="solutionofcontent max-md:text-3xl max-md:w-full max-md:text-center">Nutrition and Wellness Initiatives</h2>
                        <p class="max-md:text-center max-md:w-full">Our nutrition and wellness initiatives focus on promoting healthy eating habits and lifestyle
                            choices to improve overall well-being. Through nutritional counseling, cooking demonstrations,
                            and fitness programs, we empower individuals to prioritize their health and lead happier, more
                            fulfilling lives.

                        </p>
                    </div>

                    <div class="solution_text max-md:w-full max-md:text-center">
                        <p>Through Savaasthy Seva, we are dedicated to making healthcare more accessible and inclusive,
                            ensuring that everyone has the opportunity to enjoy the highest attainable standard of health.
                            Join us in our mission to create healthier communities and a brighter future for all.</p>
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