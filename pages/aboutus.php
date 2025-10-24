<?php

 $pagetitle = "aboutus";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/eaa0f4722e.js" crossorigin="anonymous"></script>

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

        .containerss {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 100px;

        }

        .topbanner {
            position: relative;
            width: 100vw;
            height: 50vh;
            background-image: url("/assets/images/photo_6278384757117140334_y.jpg");
            background-position: 0 -180px;
            background-size: cover;
            background-attachment: fixed;
            background-position: top center;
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
            /* background-image: url("../assets/images/Environmental_Conservation2.png"); */
            /* background-position: center left;
            background-size: cover;
            background-repeat: no-repeat; */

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

      

        .we_doingtext {

            width: 40%;
            display: flex;
            flex-direction: column;
            gap: 3vw;
            align-items: center;
            justify-content: center;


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
            width: 100%;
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
        }

        .solutionimg img {

            width: 100%;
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

            color: whitesmoke;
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

            width: 85%;
            border-radius: 15px;
        }

        .solutionimg img {

            border-radius: 15px;

        }
        @media screen and (max-width: 750px) {
            .we_doingimg img {
                width: 100%;
            }
            
        }
    </style>
      <style>
            .mainabout {

                width: 100%;
                display: flex;
                align-items: center;
                justify-content: center;

            }

            .headingabout {

                width: 85%;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 25px;
            }

            .headingabout h2 {

                color: #627B83;
                font-family: "Poppins", Sans-serif;
                font-size: 21px;
                font-weight: 400;
                font-style: italic;
                line-height: 24px;
                text-align: center;
            }

            .headingabout img {

                width: 80%;
                border-radius: 15px;
            }

            .aboutmain {

                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
                gap: 20px;
            }

            .aboutpoints h2 {

                color: #333333;
                font-family: "Poppins", Sans-serif;
                font-size: 20px;
                font-weight: 700;
                text-align: left;
            }

            .line {

                width: 30%;
                height: 2px;
                background-color: yellow;

            }

            .aboutpoints {

                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
                width: 32%;
            }

            .aboutpoints p {

                text-align: left;
                color: #666666;
                font-size: 14px;
            }
            .solution_text p{
                color: #666666;

            }
            .timeline {
	max-width: 800px;
	list-style: none;
	padding: 20px 0 20px;
	position: relative;
}
	.timeline:before {
		top: 2px;
		bottom: 15px;
		position: absolute;
		content: " ";
		width: 3px;
		background-color: #eeeeee;
		left: 50%;
		margin-left: -1.5px;
	}
		.arrowhead{
			width: 0;
			position: absolute;
			top: 0;
			left: 50%;
			margin-left: -15px;
			
			border-top: 0 solid transparent;
			border-left: 15px solid transparent;
			border-right: 15px solid transparent;
			border-bottom: 15px solid #eeeeee;
		}
	.timeline > li {
		min-height: 250px;
		width: 50%;
		padding-left: 42px;
		padding-right: 42px;		
		margin-bottom: 30px;		
		position: relative;		
		float: left;
		clear: left;
	}

/*Panel*/
	.timeline > li > .timeline-panel {
		width: 92%;
		float: left;
		border: 1px solid #d4d4d4;
		/*border-radius: 2px;*/
		/*padding: 20px;*/
		position: relative;
		-webkit-box-shadow: 0 1px 6px rgba(0, 0, 0, 0.175);
		box-shadow: 0 1px 6px rgba(0, 0, 0, 0.175);
	}
		.timeline > li > .timeline-panel:before {
			position: absolute;
			top: 26px;
			right: -15px;
			display: inline-block;
			border-top: 15px solid transparent;
			border-left: 15px solid #ccc;
			border-right: 0 solid #ccc;
			border-bottom: 15px solid transparent;
			content: " ";
		}
		.timeline > li > .timeline-panel:after {
			position: absolute;
			top: 27px;
			right: -14px;
			display: inline-block;
			border-top: 14px solid transparent;
			border-left: 14px solid #fff;
			border-right: 0 solid #fff;
			border-bottom: 14px solid transparent;
			content: " ";		
		}

		.timeline-panel img {
			width: 100%;
			padding: 10px 10px 0 10px;
		}


/*Inverted panel*/
	.timeline > li.timeline-inverted > .timeline-panel {
		float: right;
	}
		.timeline > li.timeline-inverted > .timeline-panel:before {
			border-left-width: 0;
			border-right-width: 15px;
			left: -15px;
			right: auto;
		}
		.timeline > li.timeline-inverted > .timeline-panel:after {
			border-left-width: 0;
			border-right-width: 14px;
			left: -14px;
			right: auto;
		}

	.timeline > li.timeline-inverted{
		float: right; 
		clear: right;
		margin-top: 0px;
		margin-bottom: 30px;
	}
		.timeline > li:nth-child(3) {
			margin-top: 100px;
		}


	/*Last panel*/
	@media (min-width: 850px) {
		.timeline .last{
			margin-top: -40px;
		}
			.timeline .last .timeline-panel{
          margin-top: 75px;
          left: calc(50% + 60px);
			}
			.timeline .last .timeline-panel:before{
				top: -15px;
				right: calc(50% - 7px);
				border-top: 0 solid transparent;
				border-left: 15px solid transparent;
				border-right: 15px solid transparent;
				border-bottom: 15px solid #ccc;
			}
			.timeline .last .timeline-panel:after{
				top: -14px;
				right: calc(50% - 6.5px);
				border-top: 0 solid transparent;
				border-left: 14px solid transparent;
				border-right: 14px solid transparent;
				border-bottom: 14px solid #fff;
			}
	}


/*Badge*/
	.timeline > li > .timeline-badge {   
		width: 50px;
		height: 50px;
		line-height: 50px;
		font-size: 1.2em;
		text-align: center;
		position: absolute;
		top: 16px;
		right: 5px;
		z-index: 100; 
		border-top-right-radius: 50%;
		border-top-left-radius: 50%;
		border-bottom-right-radius: 50%;
		border-bottom-left-radius: 50%; 
		cursor: default;
	}
		.timeline > li.timeline-inverted > .timeline-badge{
			left: 5px;
		}

	.timeline > li > .timeline-badge:before{
		position: absolute;
		top: 58%;
		right: -11px;
		content: ' ';
		display: block;
		width: 12px;
		height: 12px;
		margin-top: -10px;
		background: #fff;
		border-radius: 10px;
		border: 4px solid #73b54f;
		z-index: 10;
	}
		.timeline > li.timeline-inverted > .timeline-badge:before{
			left: -11px;
		}




/*Content*/
	.timeline-title {
	  margin-top: 0;
	  padding: 20px 20px 20px 20px;
	  color: inherit;
	}
	.timeline-body > p,
	.timeline-body > ul {
		padding:0 20px 20px 20px;
		margin-bottom: 0;
	}
		.timeline-body > p + p {
		  margin-top: 5px;
		}

	.timeline-footer{
		background-color:#f4f4f4;
		padding: 10px;
		text-align: center;		
	}
		.timeline-footer > a{
			padding:20px;
			cursor: pointer;
			text-decoration: none;
		}

/*Placement small devices*/
@media (max-width: 850px) {
     ul.timeline:before { 
 		    bottom: -15px;
  }
    ul.timeline:before, .arrowhead {
        left: 10px;    
    }
  
    ul.timeline > li {
	  min-height: 50px;
      margin-bottom: 20px;
      padding-right: 5px;
      position: relative;
      width:100%;
      float: left;
      clear: left;
    }
    ul.timeline > li > .timeline-panel {
        width: calc(100% - 40px);
        width: -moz-calc(100% - 40px);
        width: -webkit-calc(100% - 40px);
    }


    ul.timeline > li > .timeline-panel {
        float: right;
    }

        ul.timeline > li > .timeline-panel:before {
            border-left-width: 0;
            border-right-width: 15px;
            left: -15px;
            right: auto;
        }

        ul.timeline > li > .timeline-panel:after {
            border-left-width: 0;
            border-right-width: 14px;
            left: -14px;
            right: auto;
        }
    
	.timeline > li.timeline-inverted{
		float: left; 
		clear: left;
		margin-top: 0;
		margin-bottom: 20px;
	}

  ul.timeline > li > .timeline-badge, ul.timeline > li.timeline-inverted > .timeline-badge{
    left: 15.5px;
  }   
	ul.timeline > li > .timeline-badge:before, ul.timeline > li.timeline-inverted > .timeline-badge:before{
    left: -11.5px;
	}
}
.text-blk {
  margin-top: 0px;
  margin-right: 0px;
  margin-bottom: 0px;
  margin-left: 0px;
  line-height: 25px;
}

.responsive-cell-block {
  min-height: 75px;
}

.responsive-container-block {
  min-height: 75px;
  height: fit-content;
  width: 100%;
  display: flex;
  flex-wrap: wrap;
  margin-top: 0px;
  margin-right: auto;
  margin-bottom: 0px;
  margin-left: auto;
  justify-content: space-evenly;
}

.outer-container {
  padding-top: 10px;
  padding-right: 50px;
  padding-bottom: 10px;
  padding-left: 50px;
  /* background-color: #ddffb8; */
}

.inner-container {
  max-width: 1320px;
  flex-direction: column;
  align-items: center;
  margin-top: 50px;
  margin-right: auto;
  margin-bottom: 50px;
  margin-left: auto;
}

.section-head-text {
    color: #333333;
    font-size: 45px;
    margin: 0;
    line-height: 3.5rem;
    font-weight: 600;
}

.section-subhead-text {
  /* font-size: 25px; */
  color: rgb(153, 153, 153);
  line-height: 35px;
  max-width: 470px;
  text-align: center;
  margin-top: 0px;
  margin-right: 0px;
  margin-bottom: 60px;
  margin-left: 0px;
}

.img-wrapper {
  width: 100%;
}

.team-card {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.social-media-links {
  width: 125px;
  display: flex;
  justify-content: space-between;
}

.name {
  font-size: 25px;
  font-weight: 700;
  color: #333333;
  margin-top: 0px;
  margin-right: 0px;
  margin-bottom: 5px;
  margin-left: 0px;
}

.position {
  font-size: 25px;
  font-weight: 700;
  color: #74b650;
  margin-top: 0px;
  margin-right: 0px;
  margin-bottom: 30px;
  margin-left: 0px;
}

.team-img {
  width: 100%;
  height: 100%;
}

.team-card-container {
  width: 280px;
  margin: 0 0 40px 0;
}

@media (max-width: 500px) {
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
}
        </style>
</head>

<body>
    <!-- <p>hello</p> -->
    <?php include './include/navbar.php' ?>
    <div class="containerss">
        <div class="topbanner">
            <h1>About Us</h1>
        </div>
        <div class="what_We_do">
            <div class="what_We_doin max-md:flex-col">
                <div class="we_doingimg max-md:w-full">
                    <img src="/assets/images/aboutus2.jpeg" class="max-md:w-full" alt="">
                </div>
                <div class="we_doingtext max-md:w-full max-md:text-center">
                    <div class="whatwe_text">
                        <!-- 
                    <h2 class="headingofcontent">Environmental Conservation</h2> -->
                        <p><b>we have 12 Childers in Satyavani Shelter. We take care of their schools,
                                shelter,
                                food and so on. we develop their personal life and spiritual life upgrading skills and
                                knowledge</b>

                        </p>
                    </div>
                    <div class="whatwe_text">
                        <p>At Satyavani Shelter, we provide comprehensive care services to meet the physical, emotional,
                            and developmental needs of our residents. From nutritious meals and comfortable shelter to
                            access to education and healthcare, we ensure that every child and adult receives the
                            support and resources they need to thrive.</p>

                    </div>
                </div>

            </div>


        </div>
        <div class="what_We_do">
            <div class="what_We_doin flex-row-reverse max-md:flex-col">
                <div class="we_doingimg max-md:w-full">
                    <img src="/assets/images/aboutus5.jpeg" alt="">
                </div>
                <div class="we_doingtext max-md:w-full">
                    <div class="whatwe_text w-full">
                    <h2 class="headingofcontent w-full text-left max-md:text-3xl max-md:text-center">What we do
                    To Help</h2>
                        
                    </div>
                    <div class="whatwe_text max-md:text-center">
                        <p>Satyavani Ministry is more than an organization; it’s a movement dedicated to fostering positive change and embracing community. In addition to our core services of feeding the homeless, promoting healthcare, empowering women, and preserving the environment, we actively engage in various social activities. From organizing community events to promoting cultural awareness and advocating for social justice, we work tirelessly to build stronger, more inclusive societies. Join us in our mission to create a world where compassion and solidarity thrive, one social activity at a time.</p>

                    </div>
                </div>

            </div>


        </div>
      
      
        
        <div class="w-full h-auto pt-20 pb-20 flex items-center justify-center flex-col gap-20">
        <!-- <h1 class="font-extrabold text-5xl text-[#64c034] uppercase">Who we are</h1> -->
        <div class="w-[83%] flex items-center flex-row-reverse justify-center gap-10 h-auto max-md:flex-col max-md:w-[90%] ">
            <div class="w-1/2 h-auto flex flex-col items-start justify-start gap-6 max-md:w-full">
                <h3 class="text-[#333333] text-5xl font-[500] leading-[1.2em] max-lg:text-3xl max-md:text-center">
                    Satyavani Charity Nurturing Hope, Transforming Lives.
                </h3>
                <p class="whowearetxt max-md:text-center max-md:text-gray-500">
                    Welcome to Satyavani Ministry, where compassion meets action, and every endeavor is dedicated to
                    uplifting lives and nurturing communities. Founded on the principles of empathy, equity, and
                    empowerment, we are committed to addressing a wide spectrum of social challenges with comprehensive
                    solutions.
                </p>
                <p class="whowearetxt max-md:text-center max-md:text-gray-500">
                    At Satyavani Ministry, our mission is multi-faceted, reflecting our deep-rooted belief in the
                    interconnectedness of all aspects of human well-being and environmental stewardship. From providing
                    sustenance to the homeless through our “Feed a Homeless” initiative to promoting healthcare and
                    wellness with our “Savaasthy Seva,” our efforts extend far and wide.
                </p>
            </div>
            <div class="w-1/2 h-auto flex items-center flex-col justify-center gap-6 max-md:w-full">
                <img src="../assets/images/6.webp" class="rounded-[10px] w-[100%]" alt="">
                <p class="whowearetxt max-md:text-center max-md:text-gray-500">
                    Recognizing the crucial role of women in society, we are dedicated to empowering them through our
                    “Stri Shaktikaran” program. By offering financial assistance, health awareness, legal support, and
                    more, we strive to create a supportive environment where widowed women can rebuild their lives with
                    dignity and resilience.
                </p>
            </div>
        </div>
    </div>
        <section class="page-container">
  <nav class="global-sidebar"></nav>
  <section class="page">  

     
<div class="row"> <!-- NVE content div -->
  
<ul id="timeline" class="timeline">
	<div class="arrowhead"></div>
		<li class=" ">
          <div class="timeline-badge">2008 </div>
          <div class="timeline-panel">  
		
            <div class="timeline-heading">
              	<h3 class="timeline-title">NVE får tildelt utvidet ansvar for statlige forvaltningsoppgaver innen forebygging av skredulykker</h3>
		  	</div>
				  
            <div class="timeline-body">
              	
            </div>
				
          </div>
        </li>
		<li class="timeline-inverted ">
          <div class="timeline-badge">2007 </div>
          <div class="timeline-panel">  
		
            <div class="timeline-heading">
              	<h3 class="timeline-title">EUs rammedirektiv for vann innført. NVE har spesielt ansvar for å tolke direktivets miljømål og – tiltak i vassdrag der det er gjort fysiske inngrep</h3>
		  	</div>
				  
            <div class="timeline-body">
              	
            </div>
				
          </div>
        </li>
		<li class=" ">
          <div class="timeline-badge">2003 </div>
          <div class="timeline-panel">  
		
            <div class="timeline-heading">
              	<h3 class="timeline-title">Permanent museums- og kulturminneordning i NVE</h3>
		  	</div>
				  
            <div class="timeline-body">
              	
            </div>
				
          </div>
        </li>
		<li class="timeline-inverted ">
          <div class="timeline-badge">2002 </div>
          <div class="timeline-panel">  
		
            <div class="timeline-heading">
              	<h3 class="timeline-title">Enova blir opprettet og overtar NVEs tidligere ansvar for tildeling av tilskudd til energiøkonomisering og energiomlegging</h3>
		  	</div>
				  
            <div class="timeline-body">
              	
            </div>
				
          </div>
        </li>
		<li class=" ">
          <div class="timeline-badge">2001 </div>
          <div class="timeline-panel">  
		
            <div class="timeline-heading">
              	<h3 class="timeline-title">Ny lov om vassdrag og grunnvann - en moderne vannressurslov</h3>
		  	</div>
				  
            <div class="timeline-body">
              	
            </div>
				
          </div>
        </li>
		
<div style="clear: both"></div>		
</ul>

</div> <!-- NVE content div -->

    
  </section>
</section>
<div class="responsive-container-block outer-container">
  <div class="responsive-container-block inner-container">
    <p class="text-blk section-head-text max-md:text-3xl">
      Meet Our Team
    </p>
    <p class="text-blk section-subhead-text max-md:leading-1">
      Lorem ipsum dolor sit amet, consectetur adipiscing elit.
    </p>
    <div class="responsive-container-block">
      <div class="responsive-cell-block wk-desk-3 wk-ipadp-3 wk-tab-6 wk-mobile-12 team-card-container">
        <div class="team-card">
          <div class="img-wrapper">
            <img class="team-img rounded-full" src="/assets/images/sachi_sir.jpg">
          </div>
          <p class="text-blk name pt-5">
           Sachin Sawant
          </p>
          <p class="text-blk position">
            Founder
          </p>
          <div class="social-media-links">
            
            <a href="https://www.facebook.com/profile.php?id=100007047254996" target="_blank">
              <img src="https://workik-widget-assets.s3.amazonaws.com/widget-assets/images/gray-fb.svg">
            </a>
            <a href="https://www.instagram.com/sachinsawnt522/" target="_blank">
              <img src="https://workik-widget-assets.s3.amazonaws.com/widget-assets/images/gray-insta.svg">
            </a>
            <a href="https://api.whatsapp.com/send/?phone=8828248471&text=Hello" target="_blank">
            <i class="fa-brands fa-whatsapp fa-lg"></i>            </a>
            <a href="mailto:sawantsachin974@gmail.com" target="_blank">
            <i class="fa-regular fa-envelope fa-lg"></i>
            </a>
          </div>
        </div>
      </div>
      <div class="responsive-cell-block wk-desk-3 wk-ipadp-3 wk-tab-6 wk-mobile-12 team-card-container">
        <div class="team-card">
          <div class="img-wrapper">
            <img class="team-img rounded-full" src="/assets/images/poonam_mam1.jpg">
          </div>
          <p class="text-blk name pt-5">
         Poonam Sawant
          </p>
          <p class="text-blk position">
            Secretory
          </p>
          <div class="social-media-links">
            
            <a href="https://www.facebook.com/poonamnarayan.narayan" target="_blank">
              <img src="https://workik-widget-assets.s3.amazonaws.com/widget-assets/images/gray-fb.svg">
            </a>
            <a href="https://www.instagram.com/poonamnarayannarayan/" target="_blank">
              <img src="https://workik-widget-assets.s3.amazonaws.com/widget-assets/images/gray-insta.svg">
            </a>
            <a href="https://api.whatsapp.com/send/?phone=9324366547&text=Hello" target="_blank">
            <i class="fa-brands fa-whatsapp fa-lg"></i>
            </a>
            <a href="#" target="_blank">
            <i class="fa-regular fa-envelope fa-lg"></i>
            </a>

          </div>
        </div>
      </div>
      <div class="responsive-cell-block wk-desk-3 wk-ipadp-3 wk-tab-6 wk-mobile-12 team-card-container">
        <div class="team-card">
          <div class="img-wrapper">
            <img class="team-img rounded-full" src="/assets/images/rohit_pradhan.jpg">
          </div>
          <p class="text-blk name pt-5">
         Rohit Pradhan
          </p>
          <p class="text-blk position">
            Treasurer
          </p>
          <div class="social-media-links">
           
            <a href="https://www.facebook.com/rohit.yeshua.5" target="_blank">
              <img src="https://workik-widget-assets.s3.amazonaws.com/widget-assets/images/gray-fb.svg">
            </a>
            <a href="https://www.instagram.com/rohit.pradhan7727/" target="_blank">
              <img src="https://workik-widget-assets.s3.amazonaws.com/widget-assets/images/gray-insta.svg">
            </a>
            <a href="https://api.whatsapp.com/send/?phone=9594317727&text=Hello" target="_blank">
            <i class="fa-brands fa-whatsapp fa-lg"></i>            </a>
            <a href="https://api.whatsapp.com/send/?phone=9324366547&text=Hello" target="_blank">
            <a href="#" target="_blank">
            <i class="fa-regular fa-envelope fa-lg"></i>
            </a>
          </div>
        </div>
      </div>
      
    </div>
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