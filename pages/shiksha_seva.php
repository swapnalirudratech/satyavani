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
    background-image: url("../assets/images/jaikishan-patel-2eMemvByB-8-unsplash.jpg");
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
            height: 55vh;
        }

        .we_doingimg img {

            width: 90%;
            border-radius: 15px;
            height: 100%;
            object-fit: cover;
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

            width: 45%;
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
        .educationimg{

            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .educationimg img{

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
    
    
    <ul class="content__container__list">
      <li class="content__container__list__item">Shiksha Seva</li>
      <li class="content__container__list__item">Education Initiatives</li>
      <li class="content__container__list__item">Shiksha Seva</li>
      <li class="content__container__list__item ">Education Initiatives</li>
     
    </ul>
  </div>    </div>
    <div class="what_We_do fadeDown">
        <div class="what_We_doin max-md:flex-col">
            <div class="we_doingimg max-md:w-full max-md:h-auto"><img src="../assets/images/WhatsApp Image 2024-05-06 at 13.50.32 (2).jpeg"></div>
            <div class="we_doingtext max-md:w-full max-md:text-center">
                <div class="whatwe_text max-md:w-full">

                    <h2 class="headingofcontent max-md:text-3xl">Shiksha Seva</h2>
                    <p class="max-md:text-center max-md:py-4">Shiksha Seva, meaning “Education Service” in Hindi, epitomizes our dedication to providing
                        quality education and fostering lifelong learning opportunities for all at Satyavani Charity.
                        Through our Shiksha Seva initiatives, we endeavor to ensure access to education for every child,
                        regardless of their socio-economic background. Our programs encompass a comprehensive approach
                        to education, encompassing not only formal academic learning but also skill development,
                        character building, and community engagement.</p>
                </div>
                <div class="whatwe_text">
                    <p>By investing in education, we empower individuals to break the cycle of poverty, realize their
                        full potential, and contribute positively to society</p>
                </div>
            </div>

        </div>


    </div>
    <div class="solution">
        <div class="solutions max-md:flex-col">

            <div class="solutiontext fadeLeft max-md:w-full">
                <div class="solution_text max-md:w-full">
                    <h2 class="solutionofcontent max-md:text-3xl max-md:text-center">Shiksha Seva: Empowering Through Education and Service</h2>
                    <p class="max-md:text-center max-md:w-full max-md:py-4">Shiksha Seva” embodies a commitment to educational service, fostering a
                        brighter future through knowledge and compassion. Our initiative aims to uplift communities by
                        providing educational opportunities, empowering individuals to fulfill their potential and
                        contribute to society’s progress. With a blend of dedication and innovation, we strive to make
                        education accessible and impactful, ensuring every individual has the tools to thrive.

                    </p>
                </div>


            </div>
            <div class="solutionimg fadeRight max-md:w-full max-md:rounded-lg"><img src="../assets/images/WhatsApp Image 2024-05-06 at 11.15.33.jpeg" class="max-md:rounded-lg"></div>

        </div>


    </div>
    <div class="solution section_paragraph">
        <div class="solutions max-md:flex-col-reverse">
            <div class="educationimg max-md:w-full "><img src="../assets/images/WhatsApp Image 2024-05-06 at 13.47.08 (1).jpeg"></div>
            <div class="solutiontext max-md:w-full ">
                <div class="solution_text max-md:w-full">
                    <h2 class="solutionofcontent max-md:text-center max-md:text-3xl">Educational Infrastructure Development</h2>
                    <p class="max-md:text-center max-md:w-full max-md:py-4">Our educational infrastructure development initiatives aim to create conducive learning
                        environments for students. We invest in the construction and renovation of school buildings,
                        classrooms, libraries, and laboratories, ensuring that students have access to safe,
                        well-equipped facilities that inspire learning and creativity.

                    </p>
                </div>

                <div class="solution_text max-md:w-full max-md:text-center">
                    <p>By investing in education, we empower individuals to break the cycle of poverty, realize their
                        full potential, and contribute positively to society</p>
                </div>
            </div>


        </div>


    </div>
    <!-- <div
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
    </div> -->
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