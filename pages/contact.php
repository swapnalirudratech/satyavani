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
    <link rel="stylesheet" href="../style.css">

    <title>Document</title>
    <style>
        .containerss {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 150px;

        }

        .topbanner {
            position: relative;
           
            width: 100vw;
            height: 50vh;
            background-image: url("../assets/images/8.png");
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
            color: whitesmoke;
        }

        .getint {
            width: 85%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 50px;

        }

        .contactinfo,
        .form {
            width: 50%;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            gap: 4vh;
        }

        .heading h2 {

            font-size: 2rem;
            font-weight: 600;
        }

        .line {
            width: 50%;
            height: 2px;
            background-color: #ffd315;
        }

        .infobox {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            width: 100%;
            gap: 30px;
        }

        .desbox h2 {

            font-size: 20px;
            font-weight: 500;
        }

        .desbox {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            gap: 5px;
        }

        .contacinfos {


            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;

        }
    </style>
</head>

<body>

    <?php include './include/navbar.php' ?>

    <!-- <p>hello</p> -->
    <div class="containerss">
        <div class="topbanner">
            <h1>Contact Us</h1>
        </div>
        <div class="getint">
            <div class="contactinfo">
                <div class="heading">
                    <h2>
                        Get in Touch
                    </h2>
                    <div class="line"></div>
                </div>
                <div class="contacinfos">
                    <div class="infobox">
                        <i class="fa-solid fa-phone fa-lg"></i>
                        <div class="desbox">
                            <h2>Phone Number</h2>
                            <p>+91-882-824-8471</p>
                            <p>+91-959-431-7727</p>

                        </div>
                    </div>
                    <div class="infobox">
                        <i class="fa-solid fa-envelope fa-lg"></i>
                        <div class="desbox">
                            <h2>Email</h2>
                            <p>satyavanifoundation@gmail.com</p>


                        </div>
                    </div>
                    <div class="infobox">
                        <i class="fa-solid fa-location-dot fa-lg"></i>
                        <div class="desbox">
                            <h2>Address</h2>
                            <p>Ranvindra Dinkar Jade, D-17, Mangal Murti, Anjalinagar CO. OPP., HSG Society, Hendrepada, Badlapur(W) 421503</p>

                        </div>
                    </div>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3768.630682472792!2d73.24594619999999!3d19.167636899999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be79357988a97e3%3A0x9aedbe2e779eaa99!2sThe%20green%20heart%20advertising%20agency!5e0!3m2!1sen!2sin!4v1726296345712!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                       
                </div>
            </div>
            <div class="form">
                <form method="POST" id="contactForm" name="contactForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" name="name" id="name" placeholder="Name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="email" class="form-control" name="email" id="email" placeholder="Email">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="text" class="form-control" name="subject" id="subject"
                                    placeholder="Subject">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <textarea name="message" class="form-control" id="message" cols="30" rows="7"
                                    placeholder="Message"></textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="submit" value="Send Message" class="btn btn-primary">
                                <div class="submitting"></div>
                            </div>
                        </div>
                    </div>
                </form>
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
                    we can provide vital resources, support education, and foster sustainable livelihoods for
                    marginalized
                    communities.
                </p>
            </div>
        </div>
    </div>
    <?php include './include/footer.php' ?>
    <script src="/assets/script/main.js"></script>
    <script src="../js/jquery.min.js"></script>
    <script src="../js/popper.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/jquery.validate.min.js"></script>
    <script src="../js/main.js"></script>
</body>

</html>