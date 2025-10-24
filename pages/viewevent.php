<?php 
include('../admin/admin/config/conn.php');

// Check if 'id' is set in the GET request
if (isset($_GET['id'])) {
    // Initialize the blogs array
    $blogs = array();
    
    // Prepare the SQL statement
    if ($stmt = $conn->prepare("SELECT * FROM `event` WHERE id = ?")) {
        // Bind the parameter to the statement
        $stmt->bind_param('i', $_GET['id']);
        
        // Execute the statement
        $stmt->execute();
        
        // Get the result
        $result = $stmt->get_result();
        
        // Fetch all results into the blogs array
        while ($fetch = $result->fetch_assoc()) {
            $blogs[] = $fetch;
        }
        
        // Free the result and close the statement
        $result->free();
        $stmt->close();
    } else {
        echo "Failed to prepare the statement: " . $conn->error;
    }
    
    // Optional: Display the blogs array for debugging
    // echo '<pre>';
    // print_r($blogs);
    // echo '</pre>';
} else {
    echo "No ID parameter provided in the GET request.";
}
$select = "SELECT * FROM `event`";
$runselect = mysqli_query($conn, $select);

$recents =array();
while($fetch = mysqli_fetch_array($runselect)){

    $recents[] =$fetch;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
</head>
<body>
<style>
     body {

            padding: 0;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            /* gap: 70px; */
            overflow-x: hidden;
        }

        .containerss{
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
    .main_container {
        width: 90%;
        display: flex;
        /* flex-direction: column; */
        gap: 7%;
        align-items: flex-start;
        justify-content: center;
    }

    .main_container h2 {
        text-underline-offset: 10px;
    }

    .main_container p {
        text-align: left;
    }

    .inner-heading {
        padding: 90px 0;
    }

    .content {
    width: 65%;
    display: flex;
    flex-direction: column;
    gap: 20px;
}
    .blogtitletag p{

font-size: 12px;
}
    .content h2 {

        width: 100%;
        text-align: left;
        text-decoration: none;
    }

    .content img {

        width: 100%;
        border-radius: 8px ;
    }

    .blog_author {
        padding-left: 1vh;
        gap: 2vh;
        background-color: #8080801c;

    }

    .blog_author {
        width: 100%;
        display: flex;
        flex-direction: row;
        align-items: center;
        /* justify-content: center; */
        gap: 5vh;
        /* padding-left: 5vh; */
    }

    .author_data {
        padding: 1vw;
    }


    .author_data {
        display: flex;
        gap: 2vh;
        align-items: center;
    }

    .author_img {
        background-color: #4f4f4f75;
        color: white;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .fa-solid,
    .fas {
        font-weight: 900;
    }

    .blogs_date {
        color: #808080c2;
        font-size: 2vh;
        text-transform: uppercase;
    }

    .author_img i {

        padding: 10px;
    }
    .author_data span{
font-size: 1rem;
    }

    @media screen and (max-width: 1150px) {
    .share {
        padding-left: 1vh;
    }
}
.share {
    display: flex;
    /* justify-content: center; */
    align-items: center;
    width: 100%;
    padding-left: 1vh;
    margin-top: 3vh;
}
.shareme {
    display: flex;
    /* justify-content: center; */
    align-items: center;
    border: solid #0000001f;
    padding: 1vh;
    padding-left: 1vh;
    padding-right: 1vh;
    gap: 0.3vh;
    border-radius: 11vh;
}
body {
            font-family: 'Poppins', sans-serif;
            background-color: white;
        }

        .blogsec {

            width: 90%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-bottom: 4vh;
            /* margin-left: 30vh; */
            /* min-height: 50vh; */

        }
        .eventdate{

            width: 100%;
        }
.blogcontent img{

    width: 100%;
    height: max-content;
    border-radius: 10px;
    padding: 10px;
}
.blogcontent h2{

    padding: 10px;
}
.subtitle h2{
    font-size: large;
    color: #000000cc;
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
height: 75vh;
transition: 0.2s;


        }
        .incontent:hover{
background-color: #64c034;
color: white;

        }

        .blogimg {
            border-radius: 20px;
            height: 45%;
            width: 100%;


        }

        .blogimg img {
            border-radius: 20px;
            width: 100%;
            height: 100%;
            object-fit: cover;

        }
        .blogtitletag h2 {

font-weight: 600;
width: 100%;
font-size: 20px;
}
.address{

font-size: small;
width: 100%;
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

            /* font-size: 2.5rem; */
            font-weight: 600;
            width: 100%;
        }

        .tags {
            width: 80%;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
            flex-wrap: wrap;
        }
        .tags1 {
            /* width: 80%; */
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
            flex-wrap: wrap;
            top: 50px;
    right: 50px;
    position: absolute;

        }
        .tags1 span {
            background-color: rgba(0, 0, 0, .075);
            padding: 7px 15px 7px 15px;
            border-radius: 20px;
            font-size: 11px;
            backdrop-filter: blur(9px); /* Add a blur effect to the background */
    -webkit-backdrop-filter: blur(9px); /* Ensure compatibility with WebKit browsers */
        }

        .tags span {
            background-color: rgba(0, 0, 0, .075);
            padding: 4px 7px 4px 7px;
            border-radius: 20px;
            font-size: 11px;
        }

        .redmore {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .anchoormore{

            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;
            background-color: black;
            border-radius: 50%;
            transition: 0.5s;
           
        }
        .topbanner{
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}
.topbanner h2{

    /* font-size: 25px; */
    font-weight: 800;
}
        .anchoormore:hover{

            transform: rotate(-45deg);
        }
        .anchoormore i{
padding: 10px;
        }
        @media only screen and (max-width:590px) {
            .incontent{

                justify-content: flex-start;
            }
            .card_layout {
display: flex;
flex-direction: column;
gap: 15px;
            }
        }
        .previous{

            width: 30%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            gap: 20px;
            /* background-color: rgb(197 197 197 / 8%); */
            /* box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px; */
            border-radius: 17px;
        }
       .blogtitletag h2{

            text-decoration: none;
            text-align: left;
        }
        .previous h2{

            width: 100%;
            /* text-align: left; */
        }
        .blog_title {
    font-size: 5.6vh;
    font-weight: bold;
    /* text-align: center; */
    width: 80%;
    padding-left: 5vh;
}
        @media only screen and (max-width:590px) {

            .main_container{
                flex-direction: column;
            }
            .content {
width: 100%;
            }
            .author_data {
    padding: 2vw;
}
.previous{

    width: 100%;
}
.topbanner{

    height: 35vh;
}
.topbanner h1{

    font-size: 26px;
}
.tags1{

    bottom: 10px;
    align-items: end;
}
.main_container h2 {

    text-align: left;
}
.main_container{

    gap: 2%;
}
        }
</style>
<?php
foreach ($blogs as $a) {
// print_r($lists)
$tags = explode(',', $a['tags']);
                $dateString = $a['date']; 

$date = new DateTime($dateString);

$formattedDate = $date->format('j F Y');
$tags = explode(',', $a['tags']);
    ?>
    <?php include './include/navbar.php' ?>
<div class="containerss">
<div class="topbanner">
    <h2><?= $formattedDate ?></h2>
        <h1> <?=$a['name'] ?></h1>
        <h3 class="w-[98%] text-center pb-5 max-md:text-center"><i class="fa-solid fa-location-dot"></i>&emsp;<?= $a['address'] ?></h3>
        <a href="<?= $a['url'] ?>" target="_blank" ><button class="bg-black text-white  py-2 px-4 rounded-lg">Register Now&ensp;<i class="fa-solid fa-arrow-up-right-from-square"></i></button></a>
        <div class="tags1 "><?php foreach($tags as $tag){ ?><span><?php echo htmlspecialchars($tag); ?></span><?php  } ?></div>

    </div>
<?php } ?>

<div class="main_container">
    <?php
    foreach ($blogs as $a) { ?>
    <style>
         .topbanner {

background-image: url("/admin/uploads/<?php echo $a['image']; ?>");

         }
    </style>
        <div class="content">
            <div class="subtitle"><h2><?= $a['subtitle'] ?></h2></div>
            <img src="/admin/uploads/<?php echo $a['image']; ?>" alt="">
            <div class="blog_author">
                <div class="author_data">
                    <div class="author_img"><i class="fa-solid fa-user user" aria-hidden="true"></i></div> By
                    
                    <b><span>Satyavani Ministry</span> </b>
                </div>
                <div class="blogs_date">
                <?php echo $a['date'] ?> </div>
            </div>
            <div class="share">
                <div class="shareme shareButton" style="cursor:pointer" data-url="/pages/viewblog.php?id=<?= $a['id']; ?>"><button style="background:none; border:none; font-size:2.3vh"><i class="fa-solid fa-share-nodes" style="color:black" aria-hidden="true"></i></button>
                    <div class="divider"></div> <span>Share</span>
                </div>
                </div>
            <h2><strong>Satyavani Ministry</strong></h2>
            <div class="blogcontent" style="marging-top:4vh">
            <?php echo $a['content']; ?>
            </div>
            <a href="<?= $a['url'] ?>" class="w-full flex justify-center items-center" target="_blank" ><button class="bg-black text-white  py-2 px-4 rounded-lg">Register Now&ensp;<i class="fa-solid fa-arrow-up-right-from-square"></i></button></a>

        </div>

    <?php } ?>

    <div class="previous sticky top-[6.8rem]">
        <h2 class="text-4xl .main_container text-center text-semibold">Recent Events</h2>
        <?php foreach ($recents as $a) {

$tags = explode(',', $a['tags']);
$dateString = $a['date'];

$date = new DateTime($dateString);

$formattedDate = $date->format('d F Y'); // Format date as 01 June 2024

$dateVar = $date->format('d'); // This will give you "01"
$monthVar = $date->format('M'); // This will give you "June"
?>
                    <div class="w-full flex items-center justify-center flex-col">
                        <div class="w-[90%] h-auto border-t border-gray-400 flex-col   items-center gap-9 justify-center py-9 max-md:h-auto max-md:flex-col max-md:w-full">
                        <div class="w-full h-[30vh] flex items-center justify-center gap-3 max-md:w-full">    
                        <div class="w-[20%] h-full flex items-start justify-start flex-col gap-3 ">
                                <p class="text-uppercase text-3xl tracking-[6px]"><?= $monthVar ?></p>
                                <div class="h-[1px] bg-gray-400 w-[40%]"></div>
                                <h2 class="text-5xl font-semibold"><?= $dateVar ?></h2>
                            </div>
                            <div class="w-[80%] h-full items-center justify-center">
                                <img src="/admin/uploads/<?php echo $a['image']; ?>" class="w-full h-full object-cover object-top ">
                            </div>
                        </div>
                            <div class="w-full flex items-center justify-center flex-col gap-3 max-md:w-full">
                                <h2 class="w-full py-3 text-left text-3xl font-semibold "><?php echo $a['name']; ?></h2>

                                <div class="w-full flex items-center flex-col justify-center pb-3 pt-2 gap-2">
                                    <p class="w-full text-left text-xl text-gray-500"><?= $a['address'] ?></p>
                                    <p class="w-full text-left text-xl text-gray-500">7:00 pm -- 8:00 pm</p>
                                </div>
                                <p class="w-full text-left text-gray-400 pb-3"><?php echo $a['subtitle']; ?></p>
<div class="w-full h-[1px] bg-gray-400 mt-3"></div>
<a href="./viewevent.php?id=<?= $a['id']; ?> " class="w-full group" >
<p class="w-full text-left text-xl py-3">View Event Details <i class="fa-solid fa-arrow-right-long text-gray-400 pl-1 group-hover:pl-2 group-hover:text-black"></i></p></a>
                            </div>

                        </div>

                    </div>
                    <?php  } ?>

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
<script>
                    // Get all share buttons
                    var shareButtons = document.querySelectorAll('.shareButton');

                    // Loop through each share button and attach click event listener
                    shareButtons.forEach(function (shareButton) {
                        shareButton.addEventListener('click', function () {
                            var url = this.getAttribute('data-url');
console.log(url);
                            var tempInput = document.createElement('input');

                            tempInput.setAttribute('value', url);

                            document.body.appendChild(tempInput);

                            tempInput.select();

                            document.execCommand('copy');

                            document.body.removeChild(tempInput);

                            alert('URL copied to clipboard');
                        });
                    });
                </script>
                 <?php include './include/footer.php' ?>
    <script src="/assets/script/main.js"></script>
</body>
</html>