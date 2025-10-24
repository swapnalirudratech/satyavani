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
            background-image: url("../assets/images/flood2.jpg");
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
            <h1 class="section_paragraph">Disaster Relief Program</h1>
        </div>
        <div class="what_We_do fadeDown">
            <div class="what_We_doin max-md:flex-col">
                <div class="we_doingimg max-md:w-full"><img src="/assets/images/flood1.png"></div>
                <div class="we_doingtext max-md:w-full">
                    <div class="whatwe_text">
    
                        <h2 class="headingofcontent max-md:text-center max-md:text-3xl">Disaster Relief Program</h2>
                        <P class="max-md:py-4 max-md:text-center">Through the Disaster Relief program, Satyavani Ministry:</P>
                    </div>
                    <div class="whatwe_text flex items-start justify-start flex-col gap-4">
                        <p><b>Mobilizes Rapid Response Teams:</b> Our trained volunteers and staff are ready to respond quickly when disaster strikes, delivering aid where it is needed most.</p>
                        <p><b>Distributes Essential Supplies:</b> We provide food, water, medicine, and other necessities to individuals and families who have lost everything in the aftermath of a disaster.</p>
                        <p><b>Coordinates with Local Authorities:</b> We collaborate with local governments, NGOs, and relief organizations to ensure that our efforts are aligned with broader disaster response strategies, maximizing the impact of our work.</p>
                        <p><b>Facilitates Rehabilitation::</b> After the immediate crisis has passed, we assist in the recovery process by rebuilding homes, schools, and community centers, ensuring that people can regain a sense of normalcy as quickly as possible.</p>

                    </div>
                </div>

            </div>


        </div>
        <div class="solution1 section_paragraph max-md:h-auto">
            <div class="solutions max-md:w-full max-md:flex-col">

                <div class="solutiontext max-md:w-full">
                    <div class="solution_text w-[90%]">
                            <h2 class="solutionofcontent max-md:text-3xl max-md:text-center">Disaster Relief Program :</h2>
                        <p class="max-md:text-center max-md:py-4">The Disaster Relief program at Satyavani Ministry is dedicated to providing immediate and effective assistance to communities affected by natural disasters. Our solutions focus on:
                        </p>
                        <ul class="flex flex-col items-center justify-start gap-4 pt-5">
                            <li class="text-gray-600"><b>Emergency Response</b>:We provide swift, on-the-ground support with essential supplies such as food, clean water, clothing, and medical care.</li>
                            <li class="text-gray-600"><b>Shelter and Safety:</b> We recognize the emotional challenges orphaned children face, and our team of counselors and caregivers provide constant emotional support and guidance.</li>
                            <li class="text-gray-600"><b>Long-term Recovery:</b>: Beyond immediate relief, we assist in rebuilding homes and restoring communities by providing tools, resources, and skilled labor.</li>
                        </ul>

                    </div>


                </div>
                <div class="solutionimg max-md:w-full max-md:rounded-lg"><img src="/assets/images/flood3.jpeg" class="max-md:rounded-lg"></div>

            </div>


        </div>
        <div class="solution">
            <div class="solutions max-md:flex-col-reverse ">
                <div class="educationimg section_paragraph max-md:w-full max-md:rounded-lg"><img src="../assets/images/flood4.png"></div>
                <div class="solutiontext fadeRight max-md:w-full">
                    <div class="solution_text">
                        <h2 class="solutionofcontent max-md:text-3xl max-md:text-center">Join Us in Making a <br>Difference</h2>
                        <p class="max-md:py-4 max-md:text-center">At Satyavani Ministry, we are committed to transforming lives through our programs and services. We invite you to join us in this mission and help make a lasting impact on those in need. Here’s how you can get involved:
                        </p>
                    </div>

                    <div class="solution_text">

                        <ul class="flex flex-col items-center justify-start gap-5">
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