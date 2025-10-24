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
    top: 10vh;
    width: 100vw;
    height: 50vh;
    background-image: url("../assets/images/Widowed_Women1.jpg");
    background-position: top center;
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
            background-image: url("../assets/images/Stri_Shaktikaran5.png");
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
<div class="containerss">
    <div class="topbanner">
        <h1>Help For Widowed Women</h1>
    </div>
    <div class="what_We_do">
        <div class="what_We_doin">
            <div class="we_doingimg"><img src="../assets/images/Widowed_Women2.png"></div>
            <div class="we_doingtext">
                <div class="whatwe_text">

                    <h2 class="headingofcontent">Help For Widowed Women</h2>
                    <p>Satyavani Ministry, is dedicated to empowering widowed women who often find themselves
                        marginalized and fighting for their rights. Our mission is to be a beacon of hope for these
                        women, offering them comprehensive support to alleviate their struggles. At Saviour Foundation
                        in Delhi, India, we understand the pressing concerns faced by widowed women who often find
                        themselves fighting for their rights and enduring societal discrimination.

                    </p>
                </div>
                <div class="whatwe_text">
                    <p>Our mission is to be a beacon of hope for widows, providing them with comprehensive support. Our
                        mission is to bring about a social change, instilling a sense of welfare, and making widowed
                        women’s lives more secure. Join us in supporting this noble cause by donating generously to Save
                        The Humanity, and together, we can turn this vision into a reality.</p>

                </div>
            </div>

        </div>


    </div>
    <div class="solution">
        <div class="solutions">

            <div class="solutiontext">
                <div class="solution_text">
                    <h2 class="solutionofcontent">Assistance to widowed women</h2>
                    <p>Empowering widowed women to become self-reliant is at the core of our mission. Through skill
                        development and vocational training programs, we equip widows with the tools and resources they
                        need to pursue sustainable livelihoods. From computer literacy to artisanal crafts, we offer a
                        diverse range of training opportunities tailored to their interests and abilities.
                    </p>
                </div>


            </div>
            <div class="solutionimg"><img src="../assets/images/Widowed_Women3.jpeg"></div>

        </div>


    </div>
    <div class="solution1">
        <div class="solutions">
        <div class="educationimg"><img src="../assets/images/Widowed_Women4.jpg"></div>

            <div class="solutiontext">
                <div class="solution_text">
                    <h2 class="solutionofcontent">Join Us in Empowering Widowed Women</h2>
                    <p>Are you passionate about making a difference in the lives of widowed women? Join us in our
                        mission to provide support, assistance, and empowerment to those who have lost their spouses.
                        Together, we can create a community where widows find strength, resilience, and opportunities
                        for a brighter future.
                    </p>
                </div>

                <div class="solution_text">
                    <p>No matter how big or small your contribution, your involvement can make a meaningful difference
                        in the lives of widowed women. Together, let’s ensure that no widow walks alone on her journey
                        towards healing and empowerment. Join us today and be a catalyst for positive change!

                    </p>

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