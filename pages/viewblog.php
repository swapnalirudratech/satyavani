<?php
include('../admin/admin/config/conn.php');

// Check if 'id' is set in the GET request
if (isset($_GET['id'])) {
    // Initialize the blogs array
    $blogs = array();

    // Prepare the SQL statement
    if ($stmt = $conn->prepare("SELECT * FROM `blogs` WHERE id = ?")) {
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
$select = "SELECT * FROM `blogs`";
$runselect = mysqli_query($conn, $select);

$recents = array();
while ($fetch = mysqli_fetch_array($runselect)) {

    $recents[] = $fetch;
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
            background-image: url("../assets/images/Environmental_Conservation1.jpg");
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

        .main_container {
            width: 90%;
            display: flex;
            /* flex-direction: column; */
            gap: 7%;
            align-items: flex-start;
            justify-content: center;
        }

        .main_container h2 {
            /* text-align: center; */
            /* text-decoration: underline; */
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

        .blogtitletag p {

            font-size: 12px;
        }

        .content h2 {

            width: 100%;
            text-align: left;
            text-decoration: none;
        }

        .content img {

            width: 100%;
            border-radius: 8px;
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
            padding: 7px;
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

        .author_data span {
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

        .blogcontent img {

            width: 100%;
            height: max-content;
            border-radius: 10px;
            padding: 10px;
        }

        .blogcontent h2 {

            padding: 10px;
        }

        .subtitle h2 {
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
            /* height: 69vh; */
            background-color: white;
            gap: 20px;

        }

        .blogimg {
            border-radius: 20px;
            height: 60%;
            width: 100%;


        }

        .blogimg img {
            border-radius: 20px;
            width: 100%;
            height: 100%;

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
        }

        .previous {

            width: 35%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            gap: 20px;
            background-color: rgb(197 197 197 / 8%);
            box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
            border-radius: 17px;
        }

        .blogtitletag h2 {

            text-decoration: none;
            text-align: left;
        }

        .previous h2 {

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

            .main_container {
                flex-direction: column;
            }

            .content {
                width: 100%;
            }

            .author_data {
                padding: 2vw;
            }

            .previous {

                width: 100%;
            }

            .topbanner {

                height: 35vh;
            }

            .topbanner h1 {

                font-size: 26px;
            }
        }
    </style>
    <?php
    foreach ($blogs as $a) {
        // print_r($lists)
    ?>
        <?php include './include/navbar.php' ?>
        <div class="containerss mt-6">
           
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
                    <h1 class="text-5xl font-semibold"><?= $a['name'] ?></h1>
                    <div class="text-gray-500">
                        <h2><?= $a['subtitle'] ?></h2>
                    </div>
                    <div class="blog_author">
                        <div class="author_data">
                            <div class="author_img"><i class="fa-solid fa-user user" aria-hidden="true"></i></div> By

                            <b><span>Satyavani Ministry</span> </b>
                        </div>
                        <div class="blogs_date">
                            <?php echo $a['date'] ?> </div>
                    </div>
                    <img src="/admin/uploads/<?php echo $a['image']; ?>" alt="">
                
                    <h2><strong>Satyavani Ministry</strong></h2>
                    <div class="blogcontent" style="marging-top:4vh">
                        <?php echo $a['content']; ?>
                    </div>

                </div>

            <?php } ?>

            <div class="w-[30%] items-start justify-start sticky top-[6.5rem] max-md:w-full">
                <div class="w-full items-start justify-start">
                    <h2 class="font-bold">RECENT BLOGS</h2>
                    <div class="w-[15%] h-[3px] bg-blue-300 mt-4" style="background: linear-gradient(to right, rgb(5, 82, 138) 50%, rgb(208, 44, 34) 50%);"></div>
                    <?php
    foreach ($recents as $b) { 
        
        $tags = explode(',', $b['tags']);?>
                    <div class="h-[10vh] w-full flex items-center justify-start gap-4 my-4">
                        <div class="h-full w-[30%] flex items-center justify-center">
                            <img src="../admin/uploads/<?php echo $b['image']; ?>" class="w-full h-full object-cover" alt="">
                        </div>
                        <div class="w-full flex flex-col items-center justify-center">
                            <h2 class="w-full text-lg font-semibold text-left"><?php echo $b['name']; ?></h2>
                            <span class=" w-full text-left text-uppercase  text-gray-400 text-[12px]">SATYAVANI - NOV 11, 2023</span>

                        </div>
                    </div>
                    <?php  } ?>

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
        <script>
            // Get all share buttons
            var shareButtons = document.querySelectorAll('.shareButton');

            // Loop through each share button and attach click event listener
            shareButtons.forEach(function(shareButton) {
                shareButton.addEventListener('click', function() {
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