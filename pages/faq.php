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
*,
*:before,
*:after {
    -webkit-box-sizing: border-box; 
    -moz-box-sizing: border-box; 
    box-sizing: border-box;
}

#integration-list {
    font-family: 'Open Sans', sans-serif;
    width: 80%;
    margin: 0 auto;
    display: table;
}
#integration-list ul {
    padding: 0;
    margin: 20px 0;
    color: #555;
}
#integration-list ul > li {
    list-style: none;
    border-top: 1px solid #ddd;
    display: block;
    padding: 15px;
    overflow: hidden;
}
#integration-list ul:last-child {
    border-bottom: 1px solid #ddd;
}
#integration-list ul > li:hover {
    background: #efefef;
}
.expand {
    display: block;
    text-decoration: none;
    color: #555;
    cursor: pointer;
}
h2 {
    padding: 0;
    margin: 0;
    font-size: 17px;
    font-weight: 400;
}
span {
    /* font-size: 12.5px; */
}
#left,#right{
    display: table;
}
#sup{
    display: table-cell;
    vertical-align: middle;
    width: 80%;
}
.detail a {
    text-decoration: none;
    color: #C0392B;
    border: 1px solid #C0392B;
    padding: 6px 10px 5px;
    font-size: 13px;
  margin-right: 7px;
}
.detail {
    margin: 10px 0 10px 0px;
    display: none;
    line-height: 22px;
    height: 150px;
}
.detail span{
    margin: 0;
}
.right-arrow {
    margin-top: 12px;
    margin-left: 20px;
    width: 10px;
    height: 100%;
    float: right;
    font-weight: bold;
    font-size: 20px;
}
.icon {
    /* height: 75px;
    width: 75px; */
    float: left;
    margin: 0 15px 0 0;
}
.london {
    background: url("http://placehold.it/50x50") top left no-repeat;
    background-size: cover;
}
.newyork {
    background: url("http://placehold.it/50x50") top left no-repeat;
    background-size: cover;
}
.paris {
    background: url("http://placehold.it/50x50") top left no-repeat;
    background-size: cover;
}
      
    </style>
</head>

<body>
<?php include './include/navbar.php' ?>

    <!-- <p>hello</p> -->
    <div class="containerss">
    <div class="topbanner">
        <h1>FAQ</h1>
    </div>
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700,800' rel='stylesheet' type='text/css' />

<link href="//maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">

<div id="integration-list">
    <ul>
        <li>
            <a class="expand">
                <div class="right-arrow">+</div>
                <div>
                    <h2>What is Satyavani Ministry?</h2>
                    <!-- <span>Satyavani Ministry is a charitable organization dedicated to making a meaningful difference in the world through various service areas such as feeding the homeless, promoting health, empowering women, and environmental conservation.</span> -->
                </div>
            </a>

            <div class="detail">
                <!-- <div id="left" style="width:15%;float:left;height:100%;">
                    <div id="sup">
                        <img src="http://www.ciagent.com/ciagent/cialogo4.png" width="100%" />
                    </div>
                </div> -->
                <div id="right" style="width:85%;float:left;height:100%;padding-left:20px;">
                    <div id="sup">
                        <div>                    <span>Satyavani Ministry is a charitable organization dedicated to making a meaningful difference in the world through various service areas such as feeding the homeless, promoting health, empowering women, and environmental conservation.</span>

                        </div>
                    </div>
                </div>
            </div>
        </li>
        <li>
            <a class="expand">
                <div class="right-arrow">+</div>
                <h2>How does Satyavani Ministry help feed the homeless</h2>
                <!-- <span>We organize regular meal distributions, partner with local shelters, and run food drives to ensure that homeless individuals have access to nutritious meals.</span> -->
            </a>

            <div class="detail">
                <!-- <div id="left" style="width:15%;float:left;height:100%;">
                    <div id="sup">
                        <img src="http://www.dcddesign.com/images/dcd-logo.jpg" width="100%" />
                    </div>
                </div> -->
                <div id="right" style="width:85%;float:left;height:100%;padding-left:20px;">
                    <div id="sup">
                        <div>                <span>We organize regular meal distributions, partner with local shelters, and run food drives to ensure that homeless individuals have access to nutritious meals.</span>

                        </div>
                    </div>
                </div>
            </div>
        </li>
        <li>
            <a class="expand">
                <div class="right-arrow">+</div>
                <h2> How can I volunteer to help with feeding the homeless?</h2>
                <!-- <span>Huskie Tools battery powered compression tools and cutters, hydraulic compression and cutting tools and dies</span> -->
            </a>

            <div class="detail">
                <!-- <div id="left" style="width:15%;float:left;height:100%;">
                    <div id="sup">
                        <img src="http://www.huskietools.info/ht_wp//wp-content/uploads/2012/06/logo.gif" width="100%" />
                    </div>
                </div> -->
                <div id="right" style="width:85%;float:left;height:100%;padding-left:20px;">
                    <div id="sup">
                        <div><span>You can sign up to volunteer through our website or contact our volunteer coordinator at [contact information]. We welcome volunteers for meal preparation, distribution, and food drives.</span>
                        </div>
                    </div>
                </div>
            </div>
        </li>
        <li>
        <a class="expand">
                <div class="right-arrow">+</div>
                <h2> What health programs does Satyavani Ministry offer?</h2>
                <!-- <span>Huskie Tools battery powered compression tools and cutters, hydraulic compression and cutting tools and dies</span> -->
            </a>

            <div class="detail">
                <!-- <div id="left" style="width:15%;float:left;height:100%;">
                    <div id="sup">
                        <img src="http://www.huskietools.info/ht_wp//wp-content/uploads/2012/06/logo.gif" width="100%" />
                    </div>
                </div> -->
                <div id="right" style="width:85%;float:left;height:100%;padding-left:20px;">
                    <div id="sup">
                        <div><span>We offer health education workshops, free medical camps, and wellness programs to promote overall health and well-being in the communities we serve.</span>
                        </div>
                    </div>
                </div>
            </div>
        </li>
        <li>
        <a class="expand">
                <div class="right-arrow">+</div>
                <h2> Can I donate medical supplies or equipment?</h2>
                <!-- <span>Huskie Tools battery powered compression tools and cutters, hydraulic compression and cutting tools and dies</span> -->
            </a>

            <div class="detail">
                <!-- <div id="left" style="width:15%;float:left;height:100%;">
                    <div id="sup">
                        <img src="http://www.huskietools.info/ht_wp//wp-content/uploads/2012/06/logo.gif" width="100%" />
                    </div>
                </div> -->
                <div id="right" style="width:85%;float:left;height:100%;padding-left:20px;">
                    <div id="sup">
                        <div><span>Yes, we gratefully accept donations of medical supplies and equipment. Please contact us at [contact information] to arrange your donation.</span>
                        </div>
                    </div>
                </div>
            </div>
        </li>
        <li>
        <a class="expand">
                <div class="right-arrow">+</div>
                <h2>  How does Satyavani Ministry empower women?</h2>
                <!-- <span>Huskie Tools battery powered compression tools and cutters, hydraulic compression and cutting tools and dies</span> -->
            </a>

            <div class="detail">
                <!-- <div id="left" style="width:15%;float:left;height:100%;">
                    <div id="sup">
                        <img src="http://www.huskietools.info/ht_wp//wp-content/uploads/2012/06/logo.gif" width="100%" />
                    </div>
                </div> -->
                <div id="right" style="width:85%;float:left;height:100%;padding-left:20px;">
                    <div id="sup">
                        <div><span>We offer educational programs, vocational training, and support networks to help women gain skills, confidence, and independence.</span>
                        </div>
                    </div>
                </div>
            </div>
        </li>
        <li>
        <a class="expand">
                <div class="right-arrow">+</div>
                <h2> Are there specific programs for women in need?</h2>
                <!-- <span>Huskie Tools battery powered compression tools and cutters, hydraulic compression and cutting tools and dies</span> -->
            </a>

            <div class="detail">
                <!-- <div id="left" style="width:15%;float:left;height:100%;">
                    <div id="sup">
                        <img src="http://www.huskietools.info/ht_wp//wp-content/uploads/2012/06/logo.gif" width="100%" />
                    </div>
                </div> -->
                <div id="right" style="width:85%;float:left;height:100%;padding-left:20px;">
                    <div id="sup">
                        <div><span>Yes, we have several programs specifically designed for women in need, including entrepreneurship training, mentorship, and financial literacy workshops.

</span>
                        </div>
                    </div>
                </div>
            </div>
        </li>
        <li>
        <a class="expand">
                <div class="right-arrow">+</div>
                <h2>What environmental conservation initiatives does Satyavani Ministry participate in?</h2>
                <!-- <span>Huskie Tools battery powered compression tools and cutters, hydraulic compression and cutting tools and dies</span> -->
            </a>

            <div class="detail">
                <!-- <div id="left" style="width:15%;float:left;height:100%;">
                    <div id="sup">
                        <img src="http://www.huskietools.info/ht_wp//wp-content/uploads/2012/06/logo.gif" width="100%" />
                    </div>
                </div> -->
                <div id="right" style="width:85%;float:left;height:100%;padding-left:20px;">
                    <div id="sup">
                        <div><span>Our initiatives include tree planting campaigns, clean-up drives, and educational programs on sustainability and environmental stewardship.</span>
                        </div>
                    </div>
                </div>
            </div>
        </li>
        <li>
        <a class="expand">
                <div class="right-arrow">+</div>
                <h2>How can I get involved in your environmental conservation efforts?</h2>
                <!-- <span>Huskie Tools battery powered compression tools and cutters, hydraulic compression and cutting tools and dies</span> -->
            </a>

            <div class="detail">
                <!-- <div id="left" style="width:15%;float:left;height:100%;">
                    <div id="sup">
                        <img src="http://www.huskietools.info/ht_wp//wp-content/uploads/2012/06/logo.gif" width="100%" />
                    </div>
                </div> -->
                <div id="right" style="width:85%;float:left;height:100%;padding-left:20px;">
                    <div id="sup">
                        <div><span> You can join our environmental campaigns as a volunteer or support our projects through donations. For more information, visit our environmental conservation page or contact us at [contact information].</span>
                        </div>
                    </div>
                </div>
            </div>
        </li>
        <li>
        <a class="expand">
                <div class="right-arrow">+</div>
                <h2>How can I donate to Satyavani Ministry?</h2>
                <!-- <span>Huskie Tools battery powered compression tools and cutters, hydraulic compression and cutting tools and dies</span> -->
            </a>

            <div class="detail">
                <!-- <div id="left" style="width:15%;float:left;height:100%;">
                    <div id="sup">
                        <img src="http://www.huskietools.info/ht_wp//wp-content/uploads/2012/06/logo.gif" width="100%" />
                    </div>
                </div> -->
                <div id="right" style="width:85%;float:left;height:100%;padding-left:20px;">
                    <div id="sup">
                        <div><span>You can donate online through our website, by mail, or in person at our office. Visit our donations page for more details.</span>
                        </div>
                    </div>
                </div>
            </div>
        </li>
       
      
       
      
       
       
      
       

    </ul>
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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script>

$(function() {
  $(".expand").on( "click", function() {
    $(this).next().slideToggle(200);
    $expand = $(this).find(">:first-child");
    
    if($expand.text() == "+") {
      $expand.text("-");
    } else {
      $expand.text("+");
    }
  });
});
</script>
</body>

</html>