<?php
// ini_set('display_errors', 1);
// error_reporting(E_ALL);
include('../admin/admin/config/conn.php');

$select = "SELECT * FROM `blogs`";
$runselect = mysqli_query($conn, $select);

$blogs = array();
while ($fetch = mysqli_fetch_array($runselect)) {

    $blogs[] = $fetch;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
            align-items: center;
            justify-content: center;
        }

        .containerss {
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
        }

        .container_fluid {
            width: 90%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
            /* padding: 5vh 5vw; */
        }

        @media screen and (max-width: 600px) {

            .footer-wrap {
                margin-top: 30vh;
            }

        }

        .card_layout {
            display: grid;
            grid-template-columns: repeat(3, 33%);
            row-gap: 2%;
            column-gap: 1%;
            width: 100%;
        }

        .card {
            width: 100%;
            min-height: 50vh;
            /* border: 2px solid gray; */
            border-radius: 12px;
            box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .card-img {
            height: 50%;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-img img {
            height: 95%;
            width: 95%;
            border-radius: 12px 12px 0 0;
        }

        .card-body {
            height: 50%;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 1rem;
        }
    </style>


<body>


    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: white;
        }

        .blogsec {

            /* width: 33.33%; */
            display: flex;
            flex-direction: column;
            align-items: center;
            /* justify-content: center; */
            /* margin-top: 30vh;
            margin-left: 30vh; */
            /* min-height: 50vh; */

        }

        .blogtitletag p {

            font-size: 12px;
        }

        .incontent {

            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            border-radius: 20px;
            border: 1px solid #99999929;
            gap: 20px;
            height: 65vh;
            transition: 0.2s;

        }

        /* .incontent:hover{
background-color: #64c034;
color: white;

        } */

        .blogimg {
            border-radius: 20px;
            height: 60%;
            width: 100%;


        }

        .blogimg img {
            border-radius: 20px;
            width: 100%;
            height: 100%;
            object-fit: cover;

        }

        .blogtitletag {
            width: 90%;
            margin-bottom: 4vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
        }

        .blogtitletag h2 {

            font-weight: 600;
            width: 100%;
        }

        .tags {
            width: 80%;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
        }

        .tags span {
            background-color: #a0ff6e45;
            padding: 7px 20px 7px 20px;
            border-radius: 20px;
            font-size: 11px;
        }

        .redmore {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .anchoormore {

            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;
            background-color: black;
            border-radius: 50%;
            transition: 0.5s;

        }

        .anchoormore:hover {

            transform: rotate(-45deg);
        }

        .anchoormore i {
            padding: 10px;
        }

        @media only screen and (max-width:590px) {
            .incontent {

                justify-content: flex-start;
            }

            .card_layout {
                display: flex;
                flex-direction: column;
                gap: 15px;
            }

            .incontent {
                height: auto;
            }
        }
    </style>
    </head>

    <body>
        <?php include './include/navbar.php' ?>
        <div class="containerss">
            <div class="topbanner">
                <h1> Blogs</h1>
            </div>
            <div class=" w-full container_fluid">
                <div class="w-[80%] grid  grid-cols-3 gap-6 max-md:grid-cols-1">
                    <?php foreach ($blogs as $a) {

                        $tags = explode(',', $a['tags']);
                        // print_r($tags)
                    ?>
                     <a href="./viewblog.php?id=<?= $a['id']; ?> " class="pb-8" style="text-decoration:none">
                        <div class="h-[60vh] flex items-center justify-center hover:scale-105  transition-transform duration-300 max-md:h-[70vh]">
                            <div class="h-full w-full flex flex-col items-center justify-between">
                                <div class="h-[60%] w-full flex items-center justify-center">
                                    <img src="../admin/uploads/<?php echo $a['image']; ?>" class="w-full h-full object-cover object-top" alt="">
                                </div>
                                <div class="h-[40%] w-full py-6  flex items-center justify-center flex-col gap-3">
                                    <span class=" w-full text-left text-uppercase  text-gray-400 text-[12px]">SATYAVANI - NOV 11, 2023</span>
                                    <h2 class="text-xl font-semibold w-full text-left"><?php echo $a['name']; ?></h2>
                                    <p class="text-gray-500"><?php echo $a['subtitle']; ?></p>
                                </div>
                            </div>

                        </div>
                     </a>
                        <!-- <div class="blogsec">
        <div class="incontent hover:shadow-lg">
            <div class="blogimg">
                <img src="../admin/uploads/<?php echo $a['image']; ?>" alt="">
            </div>
            <div class="blogtitletag">
                <h2><?php echo $a['name']; ?></h2>
                <p><?php echo $a['subtitle']; ?> </p>
                <div class="redmore">
                    <div class="tags"><?php foreach ($tags as $tag) { ?><span><?php echo htmlspecialchars($tag); ?></span><?php  } ?></div>
                    <a href="./viewblog.php?id=<?= $a['id']; ?> " style="text-decoration:none"><div class="anchoormore"><i class="fa-solid fa-arrow-right"></i></div></a>
                </div>
            </div>
        </div>
    </div> -->

                    <?php } ?>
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
            <?php include './include/footer.php' ?>
            <script src="/assets/script/main.js"></script>
    </body>

</html>