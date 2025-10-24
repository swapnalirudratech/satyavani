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

        .containerss{
width: 100%;
display: flex;
flex-direction: column;
align-items: center;
gap: 150px;

        }

        .topbanner {
    position: relative;
    /* top: 10vh; */
    width: 100vw;
    height: 50vh;
    background-image: url("../assets/images/Environmental_Conservation1.jpg");
    background-position: center;
    background-size: cover;
    background-attachment: fixed;
    background-repeat: no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
    color: whitesmoke;
    overflow: hidden; /* to ensure pseudo-element doesn't overflow */
    /* font-size: 2rem; */
}

.topbanner::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: inherit; /* inherit the background image */
    background-position: inherit;
    background-size: inherit;
    background-attachment: inherit;
    background-repeat: inherit;
    filter: brightness(0.7); /* adjust brightness */
    z-index: 1;
}

.topbanner > * {
    position: relative;
    z-index: 2; /* ensure content is above the pseudo-element */
}

.topbanner h1{

  font-size:4rem ;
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
            font-weight: 600;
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
            background-image: url("../assets/images/Environmental_Conservation2.png");
            background-position: center left;
            background-size: cover;
            background-repeat: no-repeat;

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
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: url("../assets/images/Environmental_Conservation4.png");
            background-position: bottom left;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            /* object-fit: content; */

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
            height: 70vh;
            margin-top: 3vh;

        }

        .solutionimg img {

            width: 90%;
            height: 100%;
            object-fit: cover;
            /* border-radius: 15px; */
        }

        .solutiontext {

            width: 50%;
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

        .solution_text1 p {

            color:whitesmoke;
            font-size: 14px;
        }

        .solutionofcontent {

            color: #333333;
            font-size: 45px;
            margin: 0;
            line-height: 3.5rem;
            font-weight: 600
        }
        .solutionofcontent1 {

color: white;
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
        .solutionimg img{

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
  .solutionimg{

    height: 50vh;
  }
  .solutionimg img{

    width: 100%;
    border-radius: 0.5rem;
    
  }
  .solution_text p {
      width: 100%;
  }
  .content__container__list{

    padding-left: 0px;
  }
  .content__container__list__item{

    font-size: 2.5rem;
    line-height: 2.4rem;  }
}
</style>
<div class="containerss">
    <div class="topbanner">
    <div class="content__container section_paragraph">
    
    
    <ul class="content__container__list">
      <li class="content__container__list__item">Sanrakshan Paryavaran</li>
      <li class="content__container__list__item">Environmental Conservation</li>
      <li class="content__container__list__item">Sanrakshan Paryavaran</li>
      <li class="content__container__list__item ">Environmental Conservation</li>
     
    </ul>
  </div>    </div>
    <div class="what_We_do max-md:bg-none">
        <div class="what_We_doin fadeDown max-md:flex-col max-md:bg-none">
            <div class="we_doingimg max-md:w-full"><img src="../assets/images/Environmental_Conservation2.png" alt=""></div>
            <div class="we_doingtext max-md:w-full max-md:text-center">
                <div class="whatwe_text">

                    <h2 class="headingofcontent max-md:text-3xl">Environmental Conservation</h2>
                    <p class="max-md:py-4">Sanrakshan Paryavaran, translating to “Environmental Conservation” in Hindi, embodies our
                        commitment to protecting and preserving the natural world at Satyavani Charity. Through our
                        Sanrakshan Paryavaran initiatives, we strive to raise awareness about environmental issues,
                        promote sustainable practices, and engage communities in conservation efforts. Our programs
                        encompass a range of activities aimed at safeguarding ecosystems, reducing environmental
                        degradation, and promoting biodiversity conservation.

                    </p>
                </div>
                <div class="whatwe_text">
                    <p>By working hand-in-hand with local communities, stakeholders, and environmental organizations, we
                        seek to create a healthier, more sustainable planet for current and future generations.</p>

                </div>
            </div>

        </div>


    </div>
    <div class="solution section_paragraph">
        <div class="solutions max-md:flex-col">

            <div class="solutiontext max-md:w-full max-md:text-center">
                <div class="solution_text">
                    <h2 class="solutionofcontent max-md:text-3xl">Environmental Education and Awareness Campaigns:</h2>
                    <p class="max-md:py-5 max-md:text-center "><b>Environmental Education and Awareness Campaigns:</b><br>
                        <span class="text-gray-500"> Our environmental education and awareness campaigns aim to inform and inspire
                        individuals about the importance of environmental conservation. Through workshops, seminars, and
                        outreach programs, we raise awareness about pressing environmental issues, such as climate
                        change, pollution, deforestation, and habitat loss, and empower communities to take action.<br><br class="hidden max-md:block"></span>
                        <b class="max-md:py-4">Tree Plantation and Reforestation Projects:</b><br><span class="text-gray-500 ">
                        Description: Our tree plantation and reforestation projects focus on replenishing and restoring
                        degraded ecosystems. By organizing tree planting events, establishing community nurseries, and
                        partnering with local authorities and organizations, we aim to increase green cover, combat
                        deforestation, and enhance biodiversity in our local communities.</span>
                    </p>
                </div>
                <div class="solution_text">
                    <p><b>Water Conservation and Clean Water Projects:</b>
                    <span class="text-gray-500">
                        Description: Our water conservation and clean water projects focus on preserving precious water
                        resources and improving access to clean and safe drinking water. Through water conservation
                        awareness campaigns, rainwater harvesting initiatives, and water purification projects, we work
                        to ensure sustainable water management and address water scarcity issues in our communities.</span></p>
                </div>

            </div>
            <div class="solutionimg max-md:w-full max-md:rounded-lg"><img src="../assets/images/Environmental_Conservation3.jpg" class="max-md:w-full max-md:rounded-lg"></div>

        </div>


    </div>
    <div class="solution1">
        <div class="solutions max-md:flex-col">
            
            <div class="solutiontext fadeIn max-md:w-full">
                <div class="solution_text1 max-md:text-center">
                    <h2 class="solutionofcontent1 max-md:text-3xl max-md:text-center">Reforestation Projects</h2>
                    <p class="max-md:text-center max-md:py-4">Reforestation Projects” involve the strategic planting of trees in areas that have experienced
                        deforestation or environmental degradation. These projects aim to restore ecosystems, combat
                        climate change, and promote biodiversity.
                    </p>
                </div>

                <div class="solution_text1 max-md:text-center">
                    <p>Through Sanrakshan Paryavaran, we are committed to being stewards of the environment and
                        champions for sustainability. Join us in our efforts to protect and preserve the natural world
                        for the benefit of all living beings.<br><br>
                        Join us in our efforts to protect and preserve the natural world for the benefit of all living beings.

</p>
                        
                </div>
            </div>
            <div class="educationimg"></div>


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