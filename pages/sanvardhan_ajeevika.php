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
gap: 100px;

        }

        .topbanner {
    position: relative;
    /* top: 10vh; */
    width: 100vw;
    height: 50vh;
    background-image: url("../assets/images/Sanvardhan_Ajeevika1.jpg");
    background-position: center center;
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
            /* background-image: url("../assets/images/Stri_Shaktikaran5.png"); */
            background-position: bottom left;
            background-size: cover;
            background-repeat: no-repeat;
            /* background-attachment: fixed; */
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
        }

        .solutionimg img {

            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top;
            border-radius: 15px;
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
            width: 90%;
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

    font-size: 2.5rem;
    line-height: 2.4rem;  }
}
</style>
<div class="containerss">

    <div class="topbanner">
    <div class="content__container section_paragraph">
    
    
    <ul class="content__container__list">
      <li class="content__container__list__item">Sanvardhan Ajeevika</li>
      <li class="content__container__list__item">Livelihood Enhancement</li>
      <li class="content__container__list__item">Sanvardhan Ajeevika</li>
      <li class="content__container__list__item ">Livelihood Enhancement</li>
     
    </ul>
  </div>    </div>
    <div class="what_We_do">
        <div class="what_We_doin fadeIn max-md:flex-col">
            <div class="we_doingimg max-md:w-full"><img src="../assets/images/Sanvardhan_Ajeevika2.jpg"></div>
            <div class="we_doingtext max-md:w-full max-md:text-center">
                <div class="whatwe_text">

                    <h2 class="headingofcontent max-md:text-3xl">Sanvardhan Ajeevika</h2>
                    <p class="max-md:py-4">Sanvardhan Ajeevika, which translates to “Livelihood Enhancement” in Hindi, represents our
                        commitment to empowering individuals and communities with sustainable livelihood opportunities
                        at Satyavani Charity. Through our Sanvardhan Ajeevika initiatives, we strive to promote economic
                        empowerment, reduce poverty, and enhance the resilience of marginalized populations. Our
                        programs encompass a range of interventions aimed at creating income-generating activities,
                        building skills and capacities, and fostering entrepreneurship.</p>
                </div>
                <div class="whatwe_text">
                    <p>By investing in livelihood enhancement, we aim to improve the socio-economic well-being of
                        individuals and communities, enabling them to lead dignified and fulfilling lives.</p>
                </div>
            </div>

        </div>


    </div>
    <div class="solution1 section_paragraph">
        <div class="solutions max-md:flex-col max-md:w-full">

            <div class="solutiontext max-md:w-full">
                <div class="solution_text">
                    <h2 class="solutionofcontent max-md:text-3xl max-md:text-center">Sustainable Livelihood Initiative: Sanvardhan Ajeevika</h2>
                    <p class="max-md:py-4 max-md:text-center"><b>“Sanvardhan Ajeevika”</b> embodies a commitment to fostering sustainable livelihoods in rural
                        communities. Through skill development, entrepreneurship training, and access to resources, this
                        initiative empowers individuals to create their own pathways to economic independence. By
                        promoting local industries, agricultural innovation, and community-driven enterprises,
                        Sanvardhan Ajeevika paves the way for inclusive growth and prosperity, ensuring a brighter
                        future for generations to come.
                    </p>
                    <p class="max-md:text-center"><b>Description:</b> Our skills training and capacity-building programs focus on equipping individuals
                        with the knowledge, skills, and competencies needed to succeed in the workforce. Through
                        vocational training, apprenticeship programs, and entrepreneurship development workshops, we
                        empower individuals to acquire marketable skills and pursue sustainable livelihoods.</p>
                </div>
                <div class="solution_text max-md:text-center">
                    <p><b>Microfinance and Self-Help Groups:</b>
                        Description: Our microfinance and self-help group initiatives aim to provide access to financial
                        services and resources for aspiring entrepreneurs and small business owners. By forming
                        self-help groups, providing microloans, and offering financial literacy training, we enable
                        individuals to start or expand their businesses, generate income, and improve their financial
                        well-being.</p>
                </div>

            </div>
            <div class="solutionimg max-md:w-full max-md:h-[50vh]"><img src="../assets/images/Sanvardhan_Ajeevika3.jpg"></div>

        </div>


    </div>
    <div class="solution fadeIn">
        <div class="solutions max-md:flex-col-reverse">
            <div class="educationimg max-md:w-full"><img src="../assets/images/Sanvardhan_Ajeevika4.jpg"></div>
            <div class="solutiontext max-md:w-full max-md:text-center">
                <div class="solution_text max-md:w-full">
                    <h2 class="solutionofcontent max-md:text-3xl">Climate-Smart Agriculture (CSA) Practices</h2>
                    <p class="max-md:py-4">Our climate-smart agriculture (CSA) practices integrate climate-resilient strategies into farming
                        systems, helping farmers adapt to climate change and mitigate its impacts. By adopting CSA
                        practices such as conservation agriculture, rainwater harvesting, and agroecology, farmers can
                        improve soil health, conserve water, and enhance agricultural productivity in a changing
                        climate.
                    </p>
                </div>

                <div class="solution_text">
                    <p>Through Sanvardhan Ajeevika, we are committed to unlocking the potential of individuals and
                        communities, enabling them to build prosperous and sustainable livelihoods. Join us in our
                        efforts to create economic opportunities and empower individuals to achieve their fullest
                        potential.</p>
                </div>
            </div>


        </div>


    </div>
    <div
        class="w-full h-[80vh] flex flex-col bg-cover bg-fixed bg-[url('../assets/images/12.jpg')] items-center justify-center gap-6">
        <div class="w-full h-full bg-[#00000082] flex flex-col items-center justify-center gap-6">
            <h2 class="text-center text-5xl flex flex-col text-white font-bold">
                <span>Join Us in Building a</span>
                <span>Brighter Future Together</span>
            </h2>
            <div class="w-24 h-1 bg-amber-500"></div>
            <p class="text-[13px] w-[70%] font-[400] text-center text-white leading-[1.5em]">
                Your support can ignite transformation and empower change in the lives of those in need. With your
                donation,
                we can provide vital resources, support education, and foster sustainable livelihoods for marginalized
                communities.
            </p>
        </div>
    </div>
    </div>
    <?php include './include/footer.php' ?>
    <script src="/assets/script/main.js"></script>

</body>

</html>