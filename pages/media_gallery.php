<?php
// ini_set('display_errors', 1);
// error_reporting(E_ALL);
include('../admin/admin/config/conn.php');

$select = "SELECT * FROM `category`";
$runselect = mysqli_query($conn, $select);

$images = array();
while ($fetch = mysqli_fetch_array($runselect)) {

    $images[] = $fetch;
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
            gap: 50px;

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
        .custom-grid .custom-grid-item:nth-child(even) {
            height: 16rem;
        }

        .custom-grid .custom-grid-item:nth-child(odd) {
            height: 20rem;
        }

        @media (max-width: 550px) {
  /* Your CSS styles for screens with a width of 550 pixels or less go here */
  .custom-grid .custom-grid-item:nth-child(even) {
            height: 20rem;
        }

        .custom-grid .custom-grid-item:nth-child(odd) {
            height: 20rem;
        }
}

        .modal {
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.25s linear;
            position: fixed;
            z-index: 9999;
            padding-top: 100px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0 0 0 / 65%);
            -webkit-backdrop-filter: blur(7px);
            backdrop-filter: blur(7px);
        }

        .modal-content {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 700px;
            border-radius: 5px;
        }

        .close {
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            padding: 0px 0px 6px 0px;
            top: 35px;
            right: 35px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: transform 0.3s;
        }

        button {
            background: none;
            border: none;
        }

        .close:hover {
            transform: scale(0.9);
        }

        #caption {
            margin: auto;
            display: block;
            width: 90%;
            max-width: 700px;
            white-space: pre-line;
            text-align: center;
            color: #ccc;
            padding: 25px 0px 42px 0px;
            height: 150px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s;
        }

        #fullImage {

            height: 70%;
            /* width: 100%; */

        }

        @media screen and (max-width: 550px) {

            .filterbuttons {

                flex-direction: column;
                padding-left: 0vh;

            }

            .filter {

                padding: 0.6vh;
                padding-left: 1vh;
                padding-right: 1vh;
                font-size: 0.81rem;
                width: 96%;
            }

            .gtag {

                padding: 0.6vh;
                padding-left: 1vh;
                padding-right: 1vh;
                font-size: 0.81rem;
            }

            .headingpart {

                padding: 2vh;
            }

            #fullImage {
                height: auto;
                width: 90%;
            }

            .modular_kitchen_design .grid_container .item {
                height: 25vh;
                width: 100%;
            }

            .modal {

                padding-top: 25vh;

            }
            .topbanner h1 {
                font-size: 2.3rem;
            }
        }
    </style>
    </head>

    <body>
        <?php include './include/navbar.php' ?>
        <div class="containerss">
            <div class="topbanner">
                <h1 class="max-md:text-3xl">Gallery</h1>
            </div>
            <div class="w-full flex items-center justify-center flex-col">
<?php  

foreach($images as $image){
  


?>
<div class="flex items-center justify-center flex-col w-[90%] py-7">
    <h2 class="text-5xl font-semibold max-md:text-3xl max-md:text-center"><?= $image['name'] ?></h2>
    <div class="grid grid-cols-3 gap-4 py-[10vh] max-md:grid-cols-1">
        <?php
$select = "SELECT * FROM `gallery` WHERE category = '" . $image['id'] . "'";
$runselect = mysqli_query($conn, $select);

$images = array();
while ($fetch = mysqli_fetch_array($runselect)) {

    $images1[] = $fetch;
}
// echo "<pre>";
// print_r($images1);
// echo"</pre>";
foreach($images1 as $img){
?>
        <div class="w-full h-[50vh]">
        <img src="/upload/gallery/<?= $img['image'] ?>" class="w-full h-full object-cover item" alt="">
        </div>
       
    <?php  } 
    
    $images1 =[];
    ?>
    </div>
</div>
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
            <div id="imageModal" class="modal" role="dialog" aria-label="Image View Modal">
                <button class="close" aria-label="Close" tabindex="0">&times;</button>
                <!-- <div class="tags">
                                <div class="tagdiv"><i class="fa-solid fa-tag"></i> </div>
                               
                            </div> -->
                <img class="modal-content object-cover object-top" id="fullImage">
                <div id="caption" aria-live="polite"></div>

            </div>
            <?php include './include/footer.php' ?>
            <script src="/assets/script/main.js"></script>
            <script>


const modal = document.getElementById("imageModal");
const modalImg = document.getElementById("fullImage");
const captionText = document.getElementById("caption");
const imageGallery = document.querySelectorAll(".item");
const imageModal = document.getElementById('imageModal');

imageGallery.forEach((element, index) => {
    element.addEventListener("click", function (event) {



        console.log(element)
        showModal(element)

    });
})

function showModal(img) {

    // console.log(tag);
    modal.style.visibility = "visible";
    modal.scrollTop = 0;
    requestAnimationFrame(() => {
        modal.style.opacity = "1";
    });




    console.log('tagData', img);


    //   modalImg.src = img.dataset.full;
    modalImg.src = img.src;
    captionText.style.opacity = "0";
    captionText.style.visibility = "visible";
    setTimeout(() => {
        captionText.innerHTML = img.alt;
        captionText.style.opacity = "1";
    }, 1000);

    document.addEventListener("keydown", handleEscape, false);
}

function handleEscape(event) {
    if (event.key === "Escape" || event.key === "Esc") {
        closeModal();
    }
}

const span = document.querySelector(".close");

span.addEventListener("click", closeModal);
modal.addEventListener("click", function (event) {
    if (event.target === modal) {
        closeModal();
    }
});

function closeModal() {

    modal.style.opacity = "0";
    modal.addEventListener(
        "transitionend",
        () => {
            modal.style.visibility = "hidden";
            captionText.style.visibility = "hidden";
            captionText.style.opacity = "0";
            captionText.innerHTML = "";
        },
        {
            once: true
        }
    );

    document.removeEventListener("keydown", handleEscape, false);
}

</script>
    </body>

</html>