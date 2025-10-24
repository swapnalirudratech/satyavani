<!-- navbar -->
<script src="https://kit.fontawesome.com/f364b180c9.js" crossorigin="anonymous"></script>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap');

    :root {
        --clr-bg-header: white;
        --clr-btn: white;
        --clr-dropdown: #1C6758;
        --clr-nav-hover: #1E6F5C;
        --clr-dropdown-hov: #289672;
        --clr-dropdown-link-hov: #29BB89;
        --clr-light: #facc15;
    }

    * {
        padding: 0;
        margin: 0;
    }

    body {
        font-family: 'Poppins', sans-serif;
        /* overflow: hidden; */
    }

    ul {
        list-style: none;
    }

    a {
        text-decoration: none;
    }

    header {
        position: sticky;
        top: 0px;
        background-color: var(--clr-bg-header);
        width: 100%;
        z-index: 1000;
    }

    .content__container {
        font-weight: 600;
        overflow: hidden;
        height: 76px;
        padding: 0 40px;
        position: relative;
    }

    .content__container:before {

        left: 0;
        position: absolute;
        top: 0;
        color: #16a085;
        font-size: 42px;
        line-height: 60px;
        -webkit-animation-name: opacity;
        -webkit-animation-duration: 3s;
        -webkit-animation-iteration-count: infinite;
        animation-name: opacity;
        animation-duration: 3s;
        animation-iteration-count: infinite;
    }

    .content__container:after {
        right: 0;
        position: absolute;
        top: 0;
        color: #16a085;
        font-size: 42px;
        line-height: 60px;
        -webkit-animation-name: opacity;
        -webkit-animation-duration: 3s;
        -webkit-animation-iteration-count: infinite;
        animation-name: opacity;
        animation-duration: 3s;
        animation-iteration-count: infinite;
    }

    .content__container__text {
        display: inline;
        float: left;
        margin: 0;
    }

    .content__container__list {
        margin-top: 0;
        padding-left: 110px;
        text-align: left;
        list-style: none;
        -webkit-animation-name: change;
        -webkit-animation-duration: 10s;
        -webkit-animation-iteration-count: infinite;
        animation-name: change;
        animation-duration: 10s;
        animation-iteration-count: infinite;
    }

    .content__container__list__item {
        line-height: 80px;
        margin: 0;
        font-size: 4rem;
        font-weight: 600;
        text-align: center;
    }

    @-webkit-keyframes opacity {

        0%,
        100% {
            opacity: 0;
        }

        50% {
            opacity: 1;
        }
    }

    @-webkit-keyframes change {

        0%,
        12.66%,
        100% {
            transform: translate3d(0, 0, 0);
        }

        16.66%,
        29.32% {
            transform: translate3d(0, -25%, 0);
        }

        33.32%,
        45.98% {
            transform: translate3d(0, -50%, 0);
        }

        49.98%,
        62.64% {
            transform: translate3d(0, -75%, 0);
        }

        66.64%,
        79.3% {
            transform: translate3d(0, -50%, 0);
        }

        83.3%,
        95.96% {
            transform: translate3d(0, -25%, 0);
        }
    }

    @-o-keyframes opacity {

        0%,
        100% {
            opacity: 0;
        }

        50% {
            opacity: 1;
        }
    }

    @-o-keyframes change {

        0%,
        12.66%,
        100% {
            transform: translate3d(0, 0, 0);
        }

        16.66%,
        29.32% {
            transform: translate3d(0, -25%, 0);
        }

        33.32%,
        45.98% {
            transform: translate3d(0, -50%, 0);
        }

        49.98%,
        62.64% {
            transform: translate3d(0, -75%, 0);
        }

        66.64%,
        79.3% {
            transform: translate3d(0, -50%, 0);
        }

        83.3%,
        95.96% {
            transform: translate3d(0, -25%, 0);
        }
    }

    @-moz-keyframes opacity {

        0%,
        100% {
            opacity: 0;
        }

        50% {
            opacity: 1;
        }
    }

    @-moz-keyframes change {

        0%,
        12.66%,
        100% {
            transform: translate3d(0, 0, 0);
        }

        16.66%,
        29.32% {
            transform: translate3d(0, -25%, 0);
        }

        33.32%,
        45.98% {
            transform: translate3d(0, -50%, 0);
        }

        49.98%,
        62.64% {
            transform: translate3d(0, -75%, 0);
        }

        66.64%,
        79.3% {
            transform: translate3d(0, -50%, 0);
        }

        83.3%,
        95.96% {
            transform: translate3d(0, -25%, 0);
        }
    }

    @keyframes opacity {

        0%,
        100% {
            opacity: 0;
        }

        50% {
            opacity: 1;
        }
    }

    @keyframes change {

        0%,
        12.66%,
        100% {
            transform: translate3d(0, 0, 0);
        }

        16.66%,
        29.32% {
            transform: translate3d(0, -25%, 0);
        }

        33.32%,
        45.98% {
            transform: translate3d(0, -50%, 0);
        }

        49.98%,
        62.64% {
            transform: translate3d(0, -75%, 0);
        }

        66.64%,
        79.3% {
            transform: translate3d(0, -50%, 0);
        }

        83.3%,
        95.96% {
            transform: translate3d(0, -25%, 0);
        }
    }

    .overlay {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background-color: rgba(30, 130, 95, 0.5);
    }

    .nav-container {
        height: 10vh;
        max-width: 90%;
        /* padding: 0 2rem; */
        margin: 0 auto;
        display: flex;
        position: relative;
    }

    .logo-container {
        display: flex;
        align-items: center;
    }

    .nav-btn {
        flex: 3;
        display: flex;
    }

    .nav-links {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 2;
    }

    .log-sign {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .logo {
        font-size: 1.4rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .logo span {
        font-weight: 300;
    }

    .btn {
        display: inline-block;
        padding: .8rem 1.3rem;
        font-size: .8rem;
        border: 2px solid var(--clr-light);
        border-radius: 2rem;
        line-height: 1;
        margin: 0 .2rem;
        transition: .3s;
        text-transform: uppercase;
    }

    .transparent {

        color: #facc15;
    }

    .transparent:hover {}

    .btn.solid:hover {
        background-color: yellow;
        /* color: var(--clr-btn); */
    }

    .btn.transparent,
    .btn.solid:hover {
        background-color: transparent;
        color: var(--clr-light);
    }

    .nav-links>ul {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .nav-link {
        position: relative;
    }

    .nav-link>a {
        line-height: 3rem;
        /* color: var(--clr-light); */
        padding: 0 .8rem;
        letter-spacing: 1px;
        font-size: .95rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: .5s;
    }

    .nav-link>a>i {
        margin-left: .2rem;
    }

    .nav-link:hover>a {
        transform: scale(1.1);
    }

    .dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        width: 16rem;
        /* padding-top: 10%; */
        transform: translateY(10px);
        opacity: 0;
        pointer-events: none;
        transition: .5s;
    }

    .dropdown ul {
        position: relative;
    }

    .dropdown-link>a {
        display: flex;
        background-color: white;
        padding: .5rem 1rem;
        font-size: .9rem;
        align-items: center;
        justify-content: space-between;
        transition: .3s;
    }

    .dropdown-link:hover>a {
        background-color: aliceblue;
    }

    .dropdown-link:not(:nth-last-child(2)) {
        border-bottom: 1px solid aliceblue;
    }

    .dropdown-link i {
        transform: rotate(-90deg);
    }

    .arrow {
        position: absolute;
        width: 11px;
        height: 11px;
        top: -5.5px;
        left: 32px;
        background-color: white;
        transform: rotate(45deg);
        cursor: pointer;
        transition: .3s;
        z-index: -1;
    }

    .dropdown-link:first-child:hover~.arrow {
        background-color: white;
    }

    .dropdown-link {
        position: relative;
    }

    .dropdown.second {
        top: 0;
        left: 100%;
        padding-left: .8rem;
        cursor: pointer;
        transform: translateX(10px);
    }

    .dropdown.second .arrow {
        top: 10px;
        left: -5.5px;
    }

    .nav-link:hover>.dropdown,
    .dropdown-link:hover>.dropdown {
        transform: translate(0, 0);
        opacity: 1;
        pointer-events: auto;
    }

    .hamburger-menu-container {
        flex: 1;
        display: none;
        align-items: center;
        justify-content: flex-end;
    }

    .hamburger-menu {
        width: 2.5rem;
        height: 2.5rem;
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .hamburger-menu div {
        width: 1.6rem;
        height: 3px;
        border-radius: 3px;
        background-color: var(--clr-light);
        position: relative;
        z-index: 1001;
        transition: .5s;
    }

    .hamburger-menu div:before,
    .hamburger-menu div:after {
        content: '';
        position: absolute;
        width: inherit;
        height: inherit;
        background-color: var(--clr-light);
        border-radius: 3px;
        transition: .5s;
    }

    .hamburger-menu div:before {
        transform: translateY(-7px);
    }

    .hamburger-menu div:after {
        transform: translateY(7px);
    }

    #check {
        position: absolute;
        top: 50%;
        right: 1.5rem;
        transform: translateY(-50%);
        width: 2.5rem;
        height: 2.5rem;
        z-index: 90000;
        cursor: pointer;
        opacity: 0;
        display: none;
    }

    #check:checked~.hamburger-menu-container .hamburger-menu div {
        background-color: transparent;
    }

    #check:checked~.hamburger-menu-container .hamburger-menu div:before {
        transform: translateY(0) rotate(-45deg);
    }

    #check:checked~.hamburger-menu-container .hamburger-menu div:after {
        transform: translateY(0) rotate(45deg);
    }

    @keyframes animation {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0px);
        }
    }

    @media (max-width: 920px) {
        .hamburger-menu-container {
            display: flex;
        }

        #check {
            display: block;
        }

        .nav-btn {
            position: fixed;
            height: calc(100vh - 3rem);
            top: 4rem;
            left: 0;
            width: 100%;
            background-color: var(--clr-btn);
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            overflow-x: hidden;
            overflow-y: auto;
            transform: translateX(100%);
            transition: .65s;
        }

        #check:checked~.nav-btn {
            transform: translateX(0);
        }

        #check:checked~.nav-btn .nav-link,
        #check:checked~.nav-btn .log-sign {
            animation: animation .5s ease forwards var(--i);
        }

        .nav-container {

            max-width: 100%;
            padding: 0 1rem;
        }

        .nav-links {
            flex: initial;
            display: block;
            width: 100%;
        }

        .nav-links>ul {
            flex-direction: column;
        }

        .nav-link {
            width: 100%;
            opacity: 0;
            transform: translateY(15px);
        }

        .nav-link>a {
            line-height: 1;
            padding: 1.6rem 2rem;
        }

        .nav-link:hover>a {
            transform: scale(1);
            background-color: aliceblue;
        }

        .dropdown,
        .dropdown.second {
            position: initial;
            top: initial;
            left: initial;
            transform: initial;
            opacity: 1;
            pointer-events: auto;
            width: 100%;
            padding: 0;
            background-color: var(--clr-dropdown-hov);
            display: none;
        }

        .nav-link:hover>.dropdown,
        .dropdown-link:hover>.dropdown {
            display: block;
        }

        .nav-link:hover>a>i,
        .dropdown-link:hover>a>i {
            transform: rotate(360deg);
        }

        .dropdown-link>a {
            background-color: whitesmoke;
            color: black;
            padding: 1.2rem 3.5rem;
            line-height: 1;
        }

        .dropdown.second .dropdown-link>a {
            padding: 1.2rem 2rem 1.2rem 4.6rem;
        }

        .dropdown.second .dropdown.second .dropdown-link>a {
            padding: 1.2rem 2rem 1.2rem 4rem;
        }

        .dropdown-link:not(:nth-last-child(2)) {
            border-bottom: none;
        }

        .arrow {
            z-index: 1;
            background-color: var(--clr-btn);
            left: 10%;
            transform: scale(1.1) rotate(45deg);
            transition: .5s;
        }

        .nav-link:hover .arrow {
            background-color: aliceblue;
        }

        .dropdown .dropdown .arrow {
            display: none;
        }

        .dropdown-link:hover>a {
            background-color: whitesmoke;
        }

        .dropdown-link:first-child:hover~.arrow {
            background-color: var(--clr-nav-hover);
        }

        .nav-link>a>i {
            font-size: 1.1rem;
            transform: rotate(-90deg);
            transition: .7s;
        }

        .dropdown i {
            font-size: 1rem;
            transition: .7s;
        }

        .log-sign {
            flex: initial;
            width: 100%;
            padding: 1.5rem 1.9rem;
            justify-content: flex-start;
            opacity: 0;
            transform: translateY(15px);
        }

        .nav-links {

            display: none;
        }

    }

    .spinner {

        width: 120px;
        height: 50px;
        text-align: center;
        font-size: 30px;
    }

    .spinner>div {
        background-color: #fff;
        height: 100%;
        width: 8px;
        display: inline-block;

        animation: meregang 1.2s infinite ease-in-out;
    }

    .spinner .react2 {
        animation-delay: -1.1s;
    }

    .spinner .react3 {
        animation-delay: -1s;
    }

    .spinner .react4 {
        animation-delay: -0.9s;
    }

    .spinner .react5 {
        animation-delay: -0.8s;
    }

    @keyframes meregang {

        0%,
        40%,
        100% {
            transform: scaleY(0.4);
        }

        20% {
            background-color: #ed7058;
            transform: scaleY(1);
        }
    }
</style>



<header class="shadow-custom ">
    <div class="flex w-full items-center justify-center border border-gray-200 bg-slate-100 py-1 max-md:hidden">
        <div class="flex items-center justify-between w-[90%] ">
            <div class="flex items-center justify-start gap-6">
                <a href="tel:+91-8828248471" class="text-[13px] text-gray-700"><i class="fa-solid fa-phone fa-sm"></i>&ensp;+(91) 8828248471</a>
                <a href="tel:+91-9594317727" class="text-[13px] text-gray-700"><i class="fa-solid fa-phone fa-sm"></i>&ensp;+(91) 9594317727</a>
            </div>
            <div class="flex items-center justify-end gap-3 text-gray-700">
                <p class="text-lg text-blue-500"><i class="fa-brands fa-facebook"></i></p>
                <p class="text-lg text-pink-500"><i class="fa-brands fa-instagram"></i></p>
                <p class="text-lg text-red-500"><i class="fa-brands fa-youtube"></i></p>
                <p class="text-lg text-green-500"><i class="fa-brands fa-whatsapp"></i></p>


            </div>
        </div>
    </div>
    <div class="nav-container">
        <input type="checkbox" name="check" id="check">
        <a href="/">
            <div class="logo-container">
                <img src="/assets/images/logo - Copy (1).jpg" alt="Satyavani Foundation Logo" class="h-16 w-auto mr-4 p-1 max-md:h-16 max-md:mr-0">
                <div class="logo-text flex items-center justify-center flex-col">
                    <h3 class="logo text-[#facc15]">SATYAVANI</h3>
                    <span class="text-[10px] text-[#aaabac] max-md:text-sm max-md:mt-[-8px]">MAKE A DIFFERENCE</span>
                </div>
            </div>
        </a>
        <div class="nav-btn">
            <div class="nav-links">
                <ul>
                    <li class="nav-link" style="--i: .6s">
                        <a href="/">Home</a>
                    </li>
                    <li class="nav-link" style="--i: .85s">
                        <a href="/pages/aboutus.php">About Us</a>
                    </li>
                    <li class="nav-link" style="--i: 1.1s">
                        <a href="#">Initiatives &emsp;<i class="fa-solid fa-chevron-down fa-xs"></i></a>
                        <div class="dropdown pt-[10%]">
                            <ul>
                                <li class="dropdown-link">
                                    <a href="#">Projects<i class="fa-solid fa-chevron-down fa-xs"></i></a>
                                    <div class="dropdown second">
                                        <ul>
                                            <li class="dropdown-link">
                                                <a href="/pages/savaasthy_seva.php">Healthcare Initiatives</a>
                                            </li>
                                            <li class="dropdown-link">
                                                <a href="/pages/stri_shaktikaran.php">Women Empowerment</a>
                                            </li>
                                            <li class="dropdown-link">
                                                <a href="/pages/shiksha_seva.php">Education Initiatives</a>
                                            </li>
                                            <li class="dropdown-link">
                                                <a href="/pages/sanrakshan_paryavaran.php">Environmental Conservation</a>
                                            </li>
                                            <li class="dropdown-link">
                                                <a href="/pages/sanvardhan_ajeevika.php">Livelihood Enhancement</a>
                                            </li>
                                            <li class="dropdown-link">
                                                <a href="/pages/Foodpack-to-Footpath.php">Foodpack to Footpath</a>
                                            </li>
                                            <li class="dropdown-link">
                                                <a href="/pages/home-for-orphanage.php">Home for orphanages</a>
                                            </li>
                                            <li class="dropdown-link">
                                                <a href="/pages/stray_animal_feeding.php">Feeding Animals</a>
                                            </li>
                                            <li class="dropdown-link">
                                                <a href="/pages/disaster-relief-program.php">Disaster Relief</a>
                                            </li>
                                            <li class="dropdown-link">
                                                <a href="/pages/youth-and-counseling.php">Youth and Counseling</a>
                                            </li>

                                            <div class="arrow"></div>
                                        </ul>
                                    </div>
                                </li>

                                <li class="dropdown-link">
                                    <a href="#">Campaigns<i class="fa-solid fa-chevron-down fa-xs"></i></a>
                                    <div class="dropdown second">
                                        <ul>
                                            <li class="dropdown-link">
                                                <a href="#">Health Campaigns</a>
                                            </li>
                                            <li class="dropdown-link">
                                                <a href="#">Shiksha Sahayak</a>
                                            </li>

                                            <div class="arrow"></div>
                                        </ul>
                                    </div>
                                </li>

                                <div class="arrow"></div>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-link" style="--i: 1.35s">
                        <a href="#">News & Media &emsp;<i class="fa-solid fa-chevron-down fa-xs"></i></a>
                        <div class="dropdown  pt-[10%]">
                            <ul>
                                <li class="dropdown-link">
                                    <a href="/pages/blog.php">Blog</a>
                                </li>
                                <li class="dropdown-link">
                                    <a href="/pages/media_gallery.php">Gallery</a>
                                </li>
                                <li class="dropdown-link">
                                    <a href="/pages/event.php">Events</a>
                                </li>

                                <div class="arrow"></div>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-link" style="--i: 1.6s">
                        <a href="#">Certificates&emsp;<i class="fa-solid fa-chevron-down fa-xs"></i></a>
                        <div class="dropdown  pt-[10%]">
                            <ul>
                                <li class="dropdown-link">
                                    <a href="#" class="flex items-center justify-start flex-col w-full"><span class="w-full">12AA Certificate</span><span class="text-[0.7rem] text-gray-500  w-full">Registration to take Money</span>
                                    </a>

                                </li>
                                <li class="dropdown-link">
                                <a href="#" class="flex items-center justify-start flex-col w-full"><span class="w-full">80G Certificate</span><span class="text-[0.7rem] text-gray-500  w-full">50% Discount</span>
                                </a>                                </li>
                                <li class="dropdown-link">
                                <a href="#" class="flex items-center justify-start flex-col w-full"><span class="w-full">NITI IO</span><span class="text-[0.7rem] text-gray-500  w-full">NITI Aayog Certificate</span>
                                </a>                                </li>
                                <li class="dropdown-link">
                                <a href="#" class="flex items-center justify-start flex-col w-full"><span class="w-full">CSR1</span><span class="text-[0.7rem] text-gray-500  w-full">Corporate Social Responsibility</span>
                                </a>                                </li>
                                <div class="dropdown  pt-[20%]">
                            <ul>
                                
                               

                                <div class="arrow"></div>
                            </ul>
                        </div>
                                <div class="arrow"></div>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-link" style="--i: 1.9s">
                        <a href="/">CSR</a>
                    </li>

                </ul>
            </div>
            <div class="w-full  items-center justify-center flex-col py-4 hidden max-md:flex">
                <div class="w-full flex items-center justify-start flex-col gap-6">
                    <a href="/" class="text-lg text-gray-700 w-[90%]" style="--i: .6s">Home</a>
                    <a href="/pages/aboutus.php" class="text-lg text-gray-700 w-[90%]" style="--i: .85s">About Us</a>
                    <div id="kitch" onclick="dikha('chupa','drop','right')" class="flex text-lg items-center justify-between w-[90%]" style="--i: 1.1s">
                        <span>Initiatives </span> <i id="drop" class="fa-solid fa-angle-down" style="display:none;"></i> <i
                            class="fa-solid fa-chevron-right" id="right"></i>
                    </div>
                    <div class="w-full bg-gray-100 flex items-center justify-center" id="chupa" style="display:none;">
                        <div class="flex flex-col items-center justify-center w-[90%] gap-3 py-3" >
                            <div class="w-full border-b border-gray-200 pb-2 flex  items-center justify-between" onclick="dikha('chupa1','drop1','right1')">
                                <span class="w-[80%] pl-6">Projects </span> <i id="drop1" class="fa-solid fa-angle-down" style="display:none"></i> <i
                                    class="fa-solid fa-chevron-right" id="right1"></i>
                            </div>
                            <div class="w-full bg-gray-100 flex items-center justify-center">
                                <div class="flex flex-col items-center justify-center w-full gap-3 py-3" id="chupa1" style="display:none;">
                                    <span class="w-[90%] border-b border-gray-200 pb-2">
                                        <a href="/pages/savaasthy_seva.php" class="px-4">Healthcare Initiatives</a>
                                    </span>
                                    <span class="w-[90%] border-b border-gray-200 pb-2">
                                        <a href="/pages/stri_shaktikaran.php" class="px-4">Women Empowerment</a>
                                    </span>
                                    <span class="w-[90%] border-b border-gray-200 pb-2">
                                        <a href="/pages/shiksha_seva.php" class="px-4">Education Initiatives</a>

                                    </span>
                                    <span class="w-[90%] border-b border-gray-200 pb-2">
                                        <a href="/pages/sanrakshan_paryavaran.php" class="px-4">Environmental Conservation</a>
                                    </span>
                                    <span class="w-[90%] border-b border-gray-200 pb-2">
                                        <a href="/pages/sanvardhan_ajeevika.php" class="px-4">Livelihood Enhancement</a>
                                    </span>
                                    <span class="w-[90%] border-b border-gray-200 pb-2">
                                        <a href="/pages/Foodpack-to-Footpath.php" class="px-4">Foodpack to Footpath</a>
                                    </span>
                                    <span class="w-[90%] border-b border-gray-200 pb-2">
                                        <a href="/pages/home-for-orphanage.php" class="px-4">Home for orphanages</a>
                                    </span>
                                    <span class="w-[90%] border-b border-gray-200 pb-2">
                                        <a href="/pages/stray_animal_feeding.php" class="px-4">Feeding Animals</a>
                                    </span>
                                    <span class="w-[90%] border-b border-gray-200 pb-2">
                                        <a href="/pages/disaster-relief-program.php" class="px-4">Disaster Relief</a>
                                    </span>
                                    <span class="w-[90%] border-b border-gray-200 pb-2">
                                        <a href="/pages/youth-and-counseling.php" class="px-4">Youth and Counseling</a>
                                    </span>
                                </div>
                            </div>
                            <span class="w-full border-b border-gray-200 pb-2">
                                <a href="#" class="px-6">Campaign</a>
                            </span>


                        </div>
                    </div>
                    <div id="kitch" onclick="dikha('chupa2','drop2','right2')" class="flex text-lg items-center justify-between w-[90%]" style="--i: 1.35s">
                        <span>News & Media </span> <i id="drop2" class="fa-solid fa-angle-down" style="display:none"></i> <i
                            class="fa-solid fa-chevron-right" id="right2"></i>
                    </div>
                    <div class="w-full bg-gray-100 flex items-center justify-center" id="chupa2" style="display:none;">
                        <div class="flex flex-col items-center justify-center w-[90%] gap-3 py-3" >
                        <span class="w-full border-b border-gray-200 pb-2">
                                <a href="/pages/blog.php" class="px-6">Blog</a>
                            </span>
                            <span class="w-full border-b border-gray-200 pb-2">
                                <a href="/pages/media_gallery.php" class="px-6">Gallery</a>
                            </span>
                            <span class="w-full border-b border-gray-200 pb-2">
                                <a href="/pages/event.php" class="px-6">Events</a>
                            </span>
                        </div>
                    </div>
                    <div id="kitch" onclick="dikha('chupa3','drop3','right3')" class="flex text-lg items-center justify-between w-[90%]" style="--i: 1.6s">
                        <span>Certificates </span> <i id="drop3" class="fa-solid fa-angle-down" style="display:none"></i> <i
                            class="fa-solid fa-chevron-right" id="right3"></i>
                    </div>
                    <div class="w-full bg-gray-100 flex items-center justify-center" id="chupa3" style="display:none;">
                        <div class="flex flex-col items-center justify-center w-[90%] gap-3 py-3" >
                        <span class="w-full border-b border-gray-200 pb-2 flex flex-col items-center justify-center">
                                <a href="#" class="px-6 w-full">12AA Certificate</a>
                                <span class="text-sm text-gray-500 w-full px-6">Registration to take Money</span>
                            </span>
                            <span class="w-full border-b border-gray-200 pb-2 flex flex-col items-center justify-center">
                            <a href="#" class="px-6 w-full">80G Certificate</a>
                            <span class="text-sm text-gray-500 w-full px-6">50% Discount</span>

                            </span>
                            <span class="w-full border-b border-gray-200 pb-2 flex flex-col items-center justify-center">
                            <a href="#" class="px-6 w-full">NITI IO</a>
                            <span class="text-sm text-gray-500 w-full px-6">NITI Aayog Certificate</span>

                            </span>
                            <span class="w-full border-b border-gray-200 pb-2 flex flex-col items-center justify-center">
                            <a href="#" class="px-6 w-full">CSR1</a>
                            <span class="text-sm text-gray-500 w-full px-6">Corporate Social Responsibility</span>

                            </span>
                        </div>
                    </div>
                    <a href="/pages/joinus.php" class="text-lg text-gray-700 w-[90%]" style="--i: 1.9s">CSR</a>

                </div>
            </div>
            <div class="log-sign" style="--i: 1.8s">
                <a href="/pages/donate.php" class="btn transparent">Donate Now &ensp;<i class="fa-solid fa-piggy-bank fa-xl"></i></a>
                <a href="/pages/joinus.php" class="btn solid text-black">Join Us</a>
            </div>
        </div>

        <div class="hamburger-menu-container">
            <div class="hamburger-menu">
                <div></div>
            </div>
        </div>
    </div>
</header>
<style>
    body {

        position: relative;
    }
</style>
<div id="loadingScreen" class="absolute top-0 w-full h-[100vh] flex flex-col gap-6 items-center justify-center overflow-hidden bg-white z-[99999]">
    <img src="/assets/images/logo.webp" alt="" class="w-32">
    <div class="spinner">
        <div class="react1"></div>
        <div class="react2"></div>
        <div class="react3"></div>
        <div class="react4"></div>
        <div class="react5"></div>
    </div>
</div>
<script>
    // Disable body overflow on page load
    document.body.style.overflow = "hidden";

    // Hide the loading screen and restore body overflow after 2 seconds
    window.onload = function() {
        setTimeout(function() {
            document.getElementById("loadingScreen").style.display = "none";
            // Re-enable body overflow
            document.body.style.overflowY = "auto";
        }, 2000);
    };

    function dikha(show, down, right) {
        var show = document.getElementById(show);
        var down = document.getElementById(down);
        var right = document.getElementById(right);

        if (show.style.display === "none") {
            show.style.display = "flex";
            down.style.display = "flex";
            right.style.display = "none";

        } else {
            show.style.display = "none";
            down.style.display = "none";
            right.style.display = "flex";
        }
    }
</script>
<script src="assets/script/dropdown.js"></script>