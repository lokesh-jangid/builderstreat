@include('components.header') 

<script src="https://js.stripe.com/v3/"></script>
<style>
    .group-1696 {
        width: 85%;
        margin: auto;
        align-items: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .ab_accordion_content {
    display: none;
    padding: 10px 0;
    transition: all 0.3s ease;
}
.ab_accordion_header {
    display: flex;
    justify-content: space-between;
    cursor: pointer;
}

    .most-popular-categories {
        /* width: 464px; */
        font-family: 'Ubuntu';
        font-style: normal;
        font-weight: 700;
        font-size: 30px;
        line-height: 15px;
        letter-spacing: -0.5px;
        text-transform: capitalize;
        color: #323232;
        text-align: center;
    }

    .our-categories {
        /* width: 224px; */
        height: 43px;
        font-family: 'Montserrat';
        font-style: normal;
        font-weight: 600;
        font-size: 18px !important;
        line-height: 180%;
        letter-spacing: 0.0015em;
        text-transform: uppercase;
        color: #A8BC25;
        text-align: center;
    }

    .c-d-waste {
        margin-top: 23px;
        font-family: 'Montserrat';
        font-style: normal;
        font-weight: 400;
        font-size: 16px;
        line-height: 15px;
        letter-spacing: 0.0015em;
        text-transform: uppercase;
        color: #A8BC25;
        text-align: center;
    }

    .missionunderline {
        background-color: black;
        width: 100px;
        height: 2px;
        align-items: center;
        display: flex;
        justify-content: center;
    }

    .service-det {
        font-family: Montserrat;
        font-size: 17px;
        font-weight: 400;
        line-height: 22px;
        text-align: left;
        color: #686868;
        text-align: justify;
        letter-spacing: -1px;
    }

    .projectblogdetails {
        /* In-depth research papers highlighting the environmental impact of C&D waste and the benefits of recycling and re-using such materials... */
        margin-top: -30px;
        margin-left: 13px;
        font-family: 'Montserrat';
        font-style: normal;
        font-weight: 400;
        font-size: 14px;
        line-height: 180%;
        /* or 29px */
        letter-spacing: 0.0015em;
        color: #646464;
        text-align: left;
        text-align: justify;
        text-justify: inter-word;
    }

    .info {
        font-family: Montserrat;
        font-size: 14px;
        font-weight: 500;
        line-height: 25.2px;
        letter-spacing: 0.0015em;
        text-align: center;
        color: #FFFFFF;
        padding-left: 15px;
        padding-right: 15px;
        text-align: justify;
        text-justify: inter-word;
    }

    .pcol {
        padding-bottom: 20px;
    }

    .slideshow-container {
        position: relative;
        width: 70%;
        margin: auto;
        overflow: hidden;
        margin-top: 50px;
    }

    .slideshow-container img {
        width: calc(100% / 3);
        float: left;
        padding-left: 5%;
    }

    .slideshow-container>img.mySlides {
        display: none !important;
    }

    /* Show only 3 <div> based slides on all devices */
    .slideshow-container>div {
        display: block !important;
    }

    .prev,
    .next {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        font-size: 18px;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 48px;
        height: 48px;
        /* background: #FFFFFF;
    box-shadow: 0px 0px 14px 4px rgba(0, 0, 0, 0.04); */
        transform: matrix(-1, 0, 0, 1, 0, 0);
        border-radius: 50%;
        z-index: 2;
        /* Adjusted z-index */
        display: none;
    }

    /* .prev {
    left: -12px;
}

.next {
    right: -10px;
} */
    .dot-container {
        text-align: center;
        margin-top: 20px;
        display: none;
    }

    .dot {
        height: 3px;
        width: 40px;
        background-color: #bbb;
        display: inline-block;
        margin: 0 5px;
        transition: background-color 0.3s ease;
    }
/* 
    .active {
        background-color: #000;
    } */

    .textonslide {
        position: absolute;
        left: 7%;
        bottom: 10px;
        font-family: 'Ubuntu';
        font-style: normal;
        font-weight: 900;
        font-size: 15px;
        line-height: 28px;
        color: #242121;
        background-color: rgba(255, 255, 255, 0.8);
        border-radius: 10px;
        padding: 4px 33px;
    }

    .textonslide2 {
        position: absolute;
        left: 40%;
        bottom: 10px;
        font-family: 'Ubuntu';
        font-style: normal;
        font-weight: 900;
        font-size: 15px;
        line-height: 28px;
        color: #242121;
        background-color: rgba(255, 255, 255, 0.8);
        border-radius: 10px;
        padding: 4px 33px;
    }

    .textonslide3 {
        position: absolute;
        left: 73%;
        bottom: 10px;
        font-family: 'Ubuntu';
        font-style: normal;
        font-weight: 900;
        font-size: 15px;
        line-height: 28px;
        color: #242121;
        background-color: rgba(255, 255, 255, 0.8);
        border-radius: 10px;
        padding: 4px 33px;
    }



    @media screen and (max-width: 600px) {
        .slideshow-container {
            width: 100%;
            max-width: 100%;
        }

        .textonslide3 {
            font-size: inherit;
            left: 257px !important;
        }

        .textonslide2 {
            font-size: inherit;
            left: 131px !important;
        }

        .textonslide {
            font-size: inherit;
            left: 10px !important;
        }
    }
</style>
<!-- ____________________________________________---------------------------_____________________________________________________________ -->
<div>
    <section class="mainContainer" id="main-welcome">
        <div class="leftsideContainer">
            <p class="welcometobuildersTreat"> Welcome to Builderstreat </p>
            <h1> Transforming Waste into Wealth </h1>
            <p class="welcomeDetails">Unlock the full potential of your construction projects with Builderstreat — an innovative platform turning surplus into opportunity.
More than waste management, we’re driving a new approach to building — one that’s efficient, circular and future-ready. <br>
Join the movement that’s redefining construction for a sustainable future. <br>
Discover what Builderstreat can do for you.
            </p>
            <a href="{{ url('buyer_register') }}" class="btn buttongetStared"> Get Started </a>
        </div>
        <div class="rightsideContainer">
            <div class="greenborderrighttop"></div>
            <div>
                <div class="welcomevedio">
                    <video id="myVideo" width="566px" height="566px" muted autoplay loop>
                        <source src="{{ asset('assets/frontend/Builderstreet video.mp4') }}" type="video/mp4"> Your
                        browser does not support the video tag.
                    </video>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var video = document.getElementById('myVideo');
                            video.play();
                            console.log("play");
                        });
                    </script>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- ------------------------------------------------------------------------------------____________________________________________ -->
<div>
    <div class="aboutContainer">
        <div class="aboutlefpart">
            <div class="aboutimages">
                <img src="{{ asset('assets/frontend/assests/ecoconsctuctionwhite2.png') }}" alt="Image 1" />
                <img src="{{ asset('assets/frontend/assests/Ecoconstruction1.png') }}" alt="Image 2" />
            </div>
        </div>
        <div class="aboutrightpart" id="abouttt">
            <p class="aboutaboutus">About Us</p>
            <span class="aboutdetails" style="text-align:justify;">Builderstreat - Pioneering Circular Economy Solutions for a Sustainable Future <br>
                At Builderstreat, we’re reimagining the future of construction and waste recycling through the lens of sustainability and innovation. Founded with a bold vision to eliminate waste and establish a truly circular economy within the industry, we’re transformaing today’s by-products into tomorrow’s resources. <br> Meet the team leading this industry shift and explore the proven values that position Builderstreat as a trusted partner in delivering smart and sustainable construction solutions. </span>
            <a href="{{ url('about') }}" class="btn buttongetStared">Know More</a>
        </div>
    </div>
</div>
<!-- _________________--------------------------________________________________________________________________________________ -->
<div>
    <div class="missioncontainer">
        <div class="missionleftbox">
            <p class="missionstatement">MISSION STATEMENT</p>
            <P class="missionBuildersTreat"> Builderstreat Mission</P>
            <p class="missiondetails">At Builderstreat, our mission is to revolutionize construction and demolition waste recycling by delivering seamless and sustainable solutions for material exchange. We are committed to building a circular economy where overabundant materials are repurposed, waste is minimized and environmental impact is significantly reduced. <br> By leveraging our innovative platform, we empower businesses and individuals to collaborate and contribute to a greener future. <br> We prioritize transparency, integrity and efficiency, coupled with our commitment to being the trusted partner in the construction industry as we accelerate the shift toward a regenerative world. </p>
        </div>
        <div class="missionrightbox">
            <div class="missionrightbox2">
                <div>
                    <img class="imagebackground" src="{{ asset('assets/frontend/assests/sunsetview.jpg') }}" alt="">
                </div>
            </div>
        </div>
    </div>
    <div id="hjfhj"></div>
    <div class="missionsecondcontainer">
        <div class="missionsecondleftbox">
            <div>
                <img class="missinimagess" src="{{ asset('assets/frontend/assests/man.png') }}" alt="">
            </div>
        </div>
        <div class="missionsecondrightbox">
            <p class="firstline"> what we do</p>
            <p class="headingofmission">We Help You to Build Something For Future</p>
            <p class="detailsofmission"> Our Digital Marketplace helps small construction sites or contractors by
                enabling them to use recycled or surplus resource of large construction site. <br />
                <br /> Big construction companies will be able to reduce their ecological impact and overall product
                waste. <br />
                <br /> The platform will allow customized search of resources and ability to generate request for the
                same as per requirements.
            </p>
        </div>
    </div>
    <div id="ourcatt"></div>
</div>
<!-- ------------------------------------------------------------------------------------------------------========================= -->

<!-- ------------------------------------------------------------------------------------------------------------------ -->
<div class="services-main" id="servee">
    <span class="sl1">OUR SERVICES</span>
    <span class="sl2">Explore Our Range of Expert Services</span>
    <div class="servicesthreeslicecontainer">
        <div class="container text-center ">
            <div class="row srow">
                <div class="col-md-4 scol">
                    <!-- <image src="./images/house.svg"></image> -->
                    <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="60" height="60" rx="30" fill="#6E7E1D"></rect>
                        <path d="M46.6667 46.6665H13.3333" stroke="white" stroke-width="2" stroke-linecap="round">
                        </path>
                        <path
                            d="M13.3333 28.3335L26.8765 17.499C28.7027 16.0381 31.2973 16.0381 33.1235 17.499L46.6667 28.3335"
                            stroke="white" stroke-width="2" stroke-linecap="round"></path>
                        <path
                            d="M35.8333 19.1667V15.8333C35.8333 15.3731 36.2065 15 36.6667 15H40.8333C41.2935 15 41.6667 15.3731 41.6667 15.8333V24.1667"
                            stroke="white" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M16.6667 46.6668V25.8335" stroke="white" stroke-width="2" stroke-linecap="round">
                        </path>
                        <path d="M43.3333 46.6668V25.8335" stroke="white" stroke-width="2" stroke-linecap="round">
                        </path>
                        <path
                            d="M35 46.6668V38.3335C35 35.9765 35 34.798 34.2678 34.0657C33.5355 33.3335 32.357 33.3335 30 33.3335C27.643 33.3335 26.4645 33.3335 25.7322 34.0657C25 34.798 25 35.9765 25 38.3335V46.6668"
                            stroke="white" stroke-width="2"></path>
                        <path
                            d="M33.3333 25.8333C33.3333 27.6743 31.841 29.1667 30 29.1667C28.159 29.1667 26.6667 27.6743 26.6667 25.8333C26.6667 23.9924 28.159 22.5 30 22.5C31.841 22.5 33.3333 23.9924 33.3333 25.8333Z"
                            stroke="white" stroke-width="2"></path>
                    </svg>
                    <span class="service-type">Residential Construction</span>
                    <p class="service-det">Offer services for building new residential properties, such as houses,
                        apartments, or condominiums. This can include custom home construction, renovations, and
                        additions.</p>
                </div>
                <div class="col-md-4 scol">
                    <!-- <image src="./images/building.svg"></image> -->
                    <svg width="60" height="61" viewBox="0 0 60 61" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect y="0.5" width="60" height="60" rx="30" fill="#6E7E1D"></rect>
                        <g clip-path="url(#clip0_218_4735)">
                            <path
                                d="M21.5788 46.8053H18.4831V42.0071C18.4831 41.9208 18.4488 41.838 18.3877 41.777C18.3267 41.7159 18.2439 41.6816 18.1575 41.6816H14.261C14.1728 41.6815 14.0879 41.7151 14.0237 41.7757C13.9595 41.8362 13.921 41.919 13.916 42.0071V46.8053H13.3659V47.8112H46.6341V46.8053H46.084V42.0071C46.079 41.919 46.0404 41.8362 45.9763 41.7757C45.9121 41.7151 45.8271 41.6815 45.7389 41.6816H41.8587C41.8146 41.6794 41.7705 41.6862 41.7291 41.7016C41.6877 41.7169 41.6499 41.7406 41.6179 41.771C41.586 41.8015 41.5605 41.8381 41.5431 41.8787C41.5258 41.9193 41.5169 41.963 41.5169 42.0071V46.8053H34.2318V40.0215C34.2322 39.9601 34.2203 39.8992 34.1969 39.8425C34.1734 39.7858 34.1388 39.7344 34.0951 39.6913C34.0514 39.6482 33.9994 39.6143 33.9424 39.5916C33.8854 39.5689 33.8244 39.5579 33.763 39.5592H26.1946C26.0729 39.5592 25.9562 39.6076 25.8701 39.6937C25.784 39.7797 25.7357 39.8965 25.7357 40.0182V46.8021H20.5762V23.8919H10.9765V46.8053H13.3821V47.8112H10.459C10.3372 47.8112 10.2205 47.7628 10.1344 47.6767C10.0483 47.5907 9.99998 47.4739 9.99998 47.3522V23.6087C9.99901 23.5201 10.0161 23.4323 10.0503 23.3506C10.0844 23.2689 10.1349 23.195 10.1985 23.1334C10.26 23.0707 10.3335 23.0211 10.4146 22.9876C10.4957 22.954 10.5828 22.9372 10.6706 22.9381H20.5762V13.9245C20.594 13.7372 20.6769 13.5621 20.8105 13.4297C20.8865 13.3526 20.9773 13.2918 21.0774 13.2509C21.1776 13.2101 21.285 13.19 21.3932 13.192H38.5905C38.6958 13.1913 38.8001 13.2116 38.8974 13.2519C38.9947 13.2921 39.0829 13.3515 39.1569 13.4264L39.1927 13.4655C39.3239 13.6111 39.397 13.8 39.3978 13.9961V22.9316H49.3262C49.4139 22.9307 49.501 22.9475 49.5821 22.981C49.6632 23.0146 49.7367 23.0642 49.7982 23.1269C49.8618 23.1885 49.9123 23.2624 49.9464 23.3441C49.9806 23.4258 49.9977 23.5136 49.9967 23.6022V47.3652C49.9967 47.4869 49.9484 47.6037 49.8623 47.6898C49.7762 47.7758 49.6595 47.8242 49.5377 47.8242H46.6308V46.8183H49.0364V23.8919H39.3945V46.8053H38.3887V14.1946H21.5788V46.8053ZM15.3483 25.8873H12.8678C12.8483 25.8873 12.8288 25.9134 12.8288 25.9459V27.554C12.8288 27.5866 12.8483 27.6159 12.8678 27.6159H15.3483C15.3678 27.6159 15.3874 27.5898 15.3874 27.554V25.9297C15.3874 25.8971 15.3678 25.8711 15.3483 25.8711V25.8873ZM15.3483 37.0429H12.8678C12.8483 37.0429 12.8288 37.0722 12.8288 37.1015V38.7096C12.8288 38.7389 12.8483 38.7715 12.8678 38.7715H15.3483C15.3678 38.7715 15.3874 38.7422 15.3874 38.7096V37.0853C15.3874 37.056 15.3678 37.0267 15.3483 37.0267V37.0429ZM19.5345 37.0429H17.054C17.0312 37.0429 17.015 37.0722 17.015 37.1015V38.7096C17.015 38.7389 17.0312 38.7715 17.054 38.7715H19.5345C19.554 38.7715 19.5703 38.7422 19.5703 38.7096V37.0853C19.5703 37.056 19.5703 37.0267 19.5345 37.0267V37.0429ZM15.3483 33.306H12.8678C12.8483 33.306 12.8288 33.3353 12.8288 33.3678V34.9759C12.8288 35.0084 12.8483 35.0377 12.8678 35.0377H15.3483C15.3678 35.0377 15.3874 35.0117 15.3874 34.9759V33.3743C15.3874 33.3385 15.3678 33.3125 15.3483 33.3125V33.306ZM15.3483 29.5885H12.8678C12.8483 29.5885 12.8288 29.6146 12.8288 29.6504V31.2584C12.8288 31.2877 12.8483 31.3203 12.8678 31.3203H15.3483C15.3678 31.3203 15.3874 31.291 15.3874 31.2584V29.6504C15.3874 29.6146 15.3678 29.5885 15.3483 29.5885ZM19.5345 25.8873H17.054C17.0312 25.8873 17.015 25.9134 17.015 25.9459V27.554C17.015 27.5866 17.0312 27.6159 17.054 27.6159H19.5345C19.554 27.6159 19.5703 27.5898 19.5703 27.554V25.9297C19.5703 25.8971 19.5703 25.8711 19.5345 25.8711V25.8873ZM19.5345 33.3222H17.054C17.0312 33.3222 17.015 33.3515 17.015 33.3841V34.9922C17.015 35.0247 17.0312 35.054 17.054 35.054H19.5345C19.554 35.054 19.5703 35.028 19.5703 34.9922V33.3743C19.5703 33.3385 19.5703 33.3125 19.5345 33.3125V33.3222ZM19.5345 29.6048H17.054C17.0312 29.6048 17.015 29.6308 17.015 29.6666V31.2584C17.015 31.2877 17.0312 31.3203 17.054 31.3203H19.5345C19.554 31.3203 19.5703 31.291 19.5703 31.2584V29.6504C19.5703 29.6146 19.5703 29.5885 19.5345 29.5885V29.6048ZM44.6517 25.8873H47.1321C47.1517 25.8873 47.1712 25.9134 47.1712 25.9459V27.554C47.1712 27.5866 47.1517 27.6159 47.1321 27.6159H44.6517C44.6321 27.6159 44.6126 27.5898 44.6126 27.554V25.9297C44.6126 25.8971 44.6321 25.8711 44.6517 25.8711V25.8873ZM44.6517 37.0429H47.1321C47.1517 37.0429 47.1712 37.0722 47.1712 37.1015V38.7096C47.1712 38.7389 47.1517 38.7715 47.1321 38.7715H44.6517C44.6321 38.7715 44.6126 38.7422 44.6126 38.7096V37.0853C44.6126 37.056 44.6321 37.0267 44.6517 37.0267V37.0429ZM40.4655 37.0429H42.9459C42.9687 37.0429 42.985 37.0722 42.985 37.1015V38.7096C42.985 38.7389 42.985 38.7715 42.9459 38.7715H40.4655C40.4459 38.7715 40.4297 38.7422 40.4297 38.7096V37.0853C40.4297 37.056 40.4297 37.0267 40.4655 37.0267V37.0429ZM44.6517 33.3222H47.1321C47.1517 33.3222 47.1712 33.3515 47.1712 33.3841V34.9922C47.1712 35.0247 47.1517 35.054 47.1321 35.054H44.6517C44.6321 35.054 44.6126 35.028 44.6126 34.9922V33.3743C44.6126 33.3385 44.6321 33.3125 44.6517 33.3125V33.3222ZM44.6517 29.6048H47.1321C47.1517 29.6048 47.1712 29.6308 47.1712 29.6666V31.2584C47.1712 31.2877 47.1517 31.3203 47.1321 31.3203H44.6517C44.6321 31.3203 44.6126 31.291 44.6126 31.2584V29.6504C44.6126 29.6146 44.6321 29.5885 44.6517 29.5885V29.6048ZM40.4655 25.8873H42.9459C42.9687 25.8873 42.985 25.9134 42.985 25.9459V27.554C42.985 27.5866 42.985 27.6159 42.9459 27.6159H40.4655C40.4459 27.6159 40.4297 27.5898 40.4297 27.554V25.9297C40.4297 25.8971 40.4297 25.8711 40.4655 25.8711V25.8873ZM40.4655 33.3222H42.9459C42.9687 33.3222 42.985 33.3515 42.985 33.3841V34.9922C42.985 35.0247 42.985 35.054 42.9459 35.054H40.4655C40.4459 35.054 40.4297 35.028 40.4297 34.9922V33.3743C40.4297 33.3385 40.4297 33.3125 40.4655 33.3125V33.3222ZM40.4655 29.6048H42.9459C42.9687 29.6048 42.985 29.6308 42.985 29.6666V31.2584C42.985 31.2877 42.985 31.3203 42.9459 31.3203H40.4655C40.4459 31.3203 40.4297 31.291 40.4297 31.2584V29.6504C40.4297 29.6146 40.4297 29.5885 40.4655 29.5885V29.6048ZM23.9974 16.7207H26.6959C26.7161 16.7207 26.7355 16.7284 26.7501 16.7424C26.7646 16.7563 26.7732 16.7754 26.7741 16.7955V19.4974C26.7732 19.5175 26.7646 19.5366 26.7501 19.5505C26.7355 19.5645 26.7161 19.5723 26.6959 19.5722H23.9974C23.9775 19.5722 23.9585 19.5643 23.9444 19.5503C23.9304 19.5363 23.9225 19.5172 23.9225 19.4974V16.7955C23.9225 16.7757 23.9304 16.7566 23.9444 16.7426C23.9585 16.7286 23.9775 16.7207 23.9974 16.7207ZM33.278 16.7207H35.9765C35.9967 16.7207 36.0161 16.7284 36.0307 16.7424C36.0452 16.7563 36.0538 16.7754 36.0547 16.7955V19.4974C36.0538 19.5175 36.0452 19.5366 36.0307 19.5505C36.0161 19.5645 35.9967 19.5723 35.9765 19.5722H33.2747C33.2546 19.5723 33.2352 19.5645 33.2206 19.5505C33.206 19.5366 33.1974 19.5175 33.1966 19.4974V16.7955C33.1974 16.7754 33.206 16.7563 33.2206 16.7424C33.2352 16.7284 33.2546 16.7207 33.2747 16.7207H33.278ZM28.636 16.7207H31.3379C31.3577 16.7207 31.3768 16.7286 31.3908 16.7426C31.4049 16.7566 31.4127 16.7757 31.4127 16.7955V19.4974C31.4127 19.5172 31.4049 19.5363 31.3908 19.5503C31.3768 19.5643 31.3577 19.5722 31.3379 19.5722H28.636C28.6164 19.5714 28.5979 19.5633 28.584 19.5494C28.5701 19.5355 28.562 19.517 28.5612 19.4974V16.7955C28.562 16.7759 28.5701 16.7574 28.584 16.7435C28.5979 16.7296 28.6164 16.7215 28.636 16.7207ZM23.9974 22.567H26.6959C26.7167 22.567 26.7365 22.5753 26.7512 22.5899C26.7658 22.6046 26.7741 22.6244 26.7741 22.6452V25.3437C26.7741 25.354 26.772 25.3641 26.7681 25.3736C26.7642 25.3831 26.7584 25.3917 26.7512 25.399C26.7439 25.4062 26.7353 25.412 26.7258 25.4159C26.7164 25.4198 26.7062 25.4218 26.6959 25.4218H23.9974C23.9873 25.4219 23.9773 25.4198 23.968 25.4159C23.9587 25.4119 23.9502 25.4061 23.9433 25.3988C23.9363 25.3915 23.9308 25.3828 23.9272 25.3734C23.9237 25.3639 23.9221 25.3538 23.9225 25.3437V22.6321C23.9249 22.614 23.9338 22.5974 23.9476 22.5854C23.9614 22.5734 23.9791 22.5669 23.9974 22.567ZM33.278 22.567H35.9765C35.9929 22.5696 36.008 22.5773 36.0197 22.589C36.0314 22.6007 36.0391 22.6158 36.0416 22.6321V25.3307C36.0416 25.3514 36.0334 25.3713 36.0188 25.3859C36.0041 25.4006 35.9842 25.4088 35.9635 25.4088H33.2747C33.254 25.4088 33.2341 25.4006 33.2195 25.3859C33.2048 25.3713 33.1966 25.3514 33.1966 25.3307V22.6321C33.1966 22.6114 33.2048 22.5915 33.2195 22.5769C33.2341 22.5622 33.254 22.554 33.2747 22.554L33.278 22.567ZM28.636 22.567H31.3379C31.348 22.567 31.358 22.5691 31.3673 22.573C31.3766 22.577 31.385 22.5828 31.392 22.5901C31.399 22.5974 31.4044 22.606 31.408 22.6155C31.4116 22.625 31.4132 22.6351 31.4127 22.6452V25.3437C31.4132 25.3538 31.4116 25.3639 31.408 25.3734C31.4044 25.3828 31.399 25.3915 31.392 25.3988C31.385 25.4061 31.3766 25.4119 31.3673 25.4159C31.358 25.4198 31.348 25.4219 31.3379 25.4218H28.636C28.6159 25.421 28.5969 25.4124 28.5829 25.3978C28.5689 25.3833 28.5612 25.3639 28.5612 25.3437V22.6321C28.5612 22.612 28.5689 22.5926 28.5829 22.578C28.5969 22.5634 28.6159 22.5548 28.636 22.554V22.567ZM23.9974 34.263H26.6959C26.7167 34.263 26.7365 34.2712 26.7512 34.2859C26.7658 34.3005 26.7741 34.3204 26.7741 34.3411V37.0397C26.7741 37.0604 26.7658 37.0803 26.7512 37.0949C26.7365 37.1096 26.7167 37.1178 26.6959 37.1178H23.9974C23.9873 37.1178 23.9773 37.1158 23.968 37.1118C23.9587 37.1079 23.9502 37.102 23.9433 37.0947C23.9363 37.0874 23.9308 37.0788 23.9272 37.0693C23.9237 37.0599 23.9221 37.0498 23.9225 37.0397V34.3509C23.9221 34.3408 23.9237 34.3307 23.9272 34.3212C23.9308 34.3118 23.9363 34.3031 23.9433 34.2958C23.9502 34.2885 23.9587 34.2827 23.968 34.2788C23.9773 34.2748 23.9873 34.2727 23.9974 34.2728V34.263ZM33.278 34.263H35.9765C35.9967 34.2662 36.0149 34.2772 36.027 34.2936C36.0392 34.3101 36.0445 34.3306 36.0416 34.3509V37.0495C36.0416 37.0702 36.0334 37.09 36.0188 37.1047C36.0041 37.1193 35.9842 37.1276 35.9635 37.1276H33.2747C33.254 37.1276 33.2341 37.1193 33.2195 37.1047C33.2048 37.09 33.1966 37.0702 33.1966 37.0495V34.3509C33.1966 34.3302 33.2048 34.3103 33.2195 34.2956C33.2341 34.281 33.254 34.2728 33.2747 34.2728L33.278 34.263ZM28.636 34.263H31.3379C31.348 34.263 31.358 34.265 31.3673 34.269C31.3766 34.273 31.385 34.2788 31.392 34.2861C31.399 34.2934 31.4044 34.302 31.408 34.3115C31.4116 34.3209 31.4132 34.331 31.4127 34.3411V37.0397C31.4132 37.0498 31.4116 37.0599 31.408 37.0693C31.4044 37.0788 31.399 37.0874 31.392 37.0947C31.385 37.102 31.3766 37.1079 31.3673 37.1118C31.358 37.1158 31.348 37.1178 31.3379 37.1178H28.636C28.6159 37.117 28.5969 37.1084 28.5829 37.0938C28.5689 37.0792 28.5612 37.0599 28.5612 37.0397V34.3509C28.5612 34.3307 28.5689 34.3113 28.5829 34.2968C28.5969 34.2822 28.6159 34.2736 28.636 34.2728V34.263ZM23.9974 28.4166H26.6959C26.7161 28.4166 26.7355 28.4244 26.7501 28.4384C26.7646 28.4523 26.7732 28.4714 26.7741 28.4915V31.1933C26.7741 31.2034 26.772 31.2135 26.7681 31.2228C26.7641 31.2321 26.7583 31.2405 26.751 31.2475C26.7437 31.2545 26.7351 31.2599 26.7256 31.2635C26.7161 31.267 26.706 31.2686 26.6959 31.2682H23.9974C23.9775 31.2682 23.9585 31.2603 23.9444 31.2463C23.9304 31.2322 23.9225 31.2132 23.9225 31.1933V28.4915C23.9225 28.4717 23.9304 28.4526 23.9444 28.4386C23.9585 28.4245 23.9775 28.4166 23.9974 28.4166ZM33.278 28.4166H35.9765C35.9944 28.4196 36.0106 28.4288 36.0225 28.4424C36.0344 28.4561 36.0411 28.4734 36.0416 28.4915V31.1933C36.0417 31.2034 36.0396 31.2135 36.0357 31.2228C36.0317 31.2321 36.0259 31.2405 36.0186 31.2475C36.0113 31.2545 36.0026 31.2599 35.9932 31.2635C35.9837 31.267 35.9736 31.2686 35.9635 31.2682H33.2747C33.2646 31.2686 33.2545 31.267 33.2451 31.2635C33.2356 31.2599 33.227 31.2545 33.2197 31.2475C33.2124 31.2405 33.2066 31.2321 33.2026 31.2228C33.1986 31.2135 33.1966 31.2034 33.1966 31.1933V28.4915C33.1974 28.4714 33.206 28.4523 33.2206 28.4384C33.2352 28.4244 33.2546 28.4166 33.2747 28.4166H33.278ZM28.636 28.4166H31.3379C31.3577 28.4166 31.3768 28.4245 31.3908 28.4386C31.4049 28.4526 31.4127 28.4717 31.4127 28.4915V31.1933C31.4127 31.2132 31.4049 31.2322 31.3908 31.2463C31.3768 31.2603 31.3577 31.2682 31.3379 31.2682H28.636C28.6257 31.2691 28.6152 31.2678 28.6054 31.2645C28.5955 31.2611 28.5865 31.2558 28.5788 31.2487C28.5712 31.2417 28.5651 31.2331 28.5609 31.2236C28.5568 31.214 28.5546 31.2037 28.5547 31.1933V28.4915C28.5555 28.4719 28.5636 28.4533 28.5775 28.4395C28.5914 28.4256 28.6099 28.4174 28.6295 28.4166H28.636Z"
                                fill="#FFFFFF"></path>
                        </g>
                        <defs>
                            <clipPath id="clip0_218_4735">
                                <rect width="40" height="40" fill="white" transform="translate(10 10.5)"></rect>
                            </clipPath>
                        </defs>
                    </svg>
                    <span class="service-type">Commercial Construction</span>
                    <p class="service-det">Provide services for constructing commercial buildings, including offices,
                        retail stores, restaurants, and warehouses. This may involve new construction, remodeling, or
                        tenant improvements.</p>
                </div>
                <div class="col-md-4 scol">
                    <!-- <image src="./images/office.svg"></image> -->
                    <svg width="60" height="61" viewBox="0 0 60 61" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect y="0.5" width="60" height="60" rx="30" fill="#6E7E1D"></rect>
                        <path
                            d="M47.3333 17.8332H37.3333V15.1665H38.6667C39.0667 15.1665 39.3333 14.8998 39.3333 14.4998V11.8332C39.3333 11.4332 39.0667 11.1665 38.6667 11.1665H21.3333C20.9333 11.1665 20.6667 11.4332 20.6667 11.8332V14.4998C20.6667 14.8998 20.9333 15.1665 21.3333 15.1665H22.6667V17.8332H12.6667C11.2 17.8332 10 19.0332 10 20.4998V30.4998C10 30.8998 10.2667 31.1665 10.6667 31.1665H12.6667V49.1665C12.6667 49.5665 12.9333 49.8332 13.3333 49.8332H35.3333V48.4998H14V31.1665H23.3333V29.8332H13.3333H11.3333V20.4998C11.3333 19.7665 11.9333 19.1665 12.6667 19.1665H23.3333H36.6667H47.3333C48.0667 19.1665 48.6667 19.7665 48.6667 20.4998V29.8332H46.6667H36.6667V31.1665H46V32.4998H47.3333V31.1665H49.3333C49.7333 31.1665 50 30.8998 50 30.4998V20.4998C50 19.0332 48.8 17.8332 47.3333 17.8332ZM22 12.4998H38V13.8332H22V12.4998ZM24 17.8332V15.1665H36V17.8332H24Z"
                            fill="white"></path>
                        <path
                            d="M34.6667 27.833H25.3333C24.9333 27.833 24.6667 28.0997 24.6667 28.4997V32.4997C24.6667 32.8997 24.9333 33.1663 25.3333 33.1663H34.6667C35.0667 33.1663 35.3333 32.8997 35.3333 32.4997V28.4997C35.3333 28.0997 35.0667 27.833 34.6667 27.833ZM34 31.833H26V29.1663H34V31.833Z"
                            fill="white"></path>
                        <path
                            d="M49.3333 33.833H37.3333C36.9333 33.833 36.6667 34.0997 36.6667 34.4997V49.1663C36.6667 49.5663 36.9333 49.833 37.3333 49.833H49.3333C49.7333 49.833 50 49.5663 50 49.1663V34.4997C50 34.0997 49.7333 33.833 49.3333 33.833ZM48.6667 35.1663V37.833H38V35.1663H48.6667ZM38 48.4997V39.1663H48.6667V48.4997H38Z"
                            fill="white"></path>
                        <path d="M41.3333 40.5H40V41.8333H41.3333V40.5Z" fill="white"></path>
                        <path d="M44 40.5H42.6667V41.8333H44V40.5Z" fill="white"></path>
                        <path d="M46.6667 40.5H45.3333V41.8333H46.6667V40.5Z" fill="white"></path>
                        <path d="M41.3333 43.1665H40V44.4998H41.3333V43.1665Z" fill="white"></path>
                        <path d="M44 43.1665H42.6667V44.4998H44V43.1665Z" fill="white"></path>
                        <path d="M46.6667 43.1665H45.3333V44.4998H46.6667V43.1665Z" fill="white"></path>
                        <path d="M41.3333 45.833H40V47.1663H41.3333V45.833Z" fill="white"></path>
                        <path d="M44 45.833H42.6667V47.1663H44V45.833Z" fill="white"></path>
                        <path d="M46.6667 45.833H45.3333V47.1663H46.6667V45.833Z" fill="white"></path>
                        <path d="M40 35.833H38.6667V37.1663H40V35.833Z" fill="white"></path>
                        <path d="M42 35.833H40.6667V37.1663H42V35.833Z" fill="white"></path>
                        <path d="M44 35.833H42.6667V37.1663H44V35.833Z" fill="white"></path>
                        <path d="M46 35.833H44.6667V37.1663H46V35.833Z" fill="white"></path>
                        <path d="M48 35.833H46.6667V37.1663H48V35.833Z" fill="white"></path>
                    </svg>
                    <span class="service-type">Project Management</span>
                    <p class="service-det">Offer project management services to oversee construction projects from
                        inception to completion. This can include budgeting, scheduling, quality control, and
                        coordination of subcontractors and suppliers.</p>
                    <div id="knowdet"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="category-section">
    <div style="margin-top: 60px;">
        <div class="group-1696">
            <div class="our-categories">Our categories</div>
            <div class="most-popular-categories">Most popular categories</div>
            <div class="c-d-waste">C&D Waste</div>
            <div class="missionunderline"></div>
        </div>
    </div>
    <div>
        <div class="slideshow-container">
            <div>
                <img class="mySlides" src="assets/frontend/assests/Maskgroup1.jpg">
                <p class="textonslide">Bricks</p>
            </div>
            <div>
                <img class="mySlides" src="assets/frontend/assests/Maskgroup2.png">
                <p class="textonslide2">Metals</p>
            </div>
            <div>
                <img class="mySlides" src="assets/frontend/assests/Maskgroup3.png">
                <p class="textonslide3">Cement</p>
            </div>
            <img class="mySlides" src="assets/frontend/assests/Maskgroup1.jpg">
            <img class="mySlides" src="assets/frontend/assests/Maskgroup2.png">
            <img class="mySlides" src="assets/frontend/assests/Maskgroup3.png">
            <img class="mySlides" src="assets/frontend/assests/Maskgroup1.jpg">
            <img class="mySlides" src="assets/frontend/assests/Maskgroup2.png">
            <img class="mySlides" src="assets/frontend/assests/Maskgroup3.png">
            <a class="next" onclick="plusSlides(1)">&#10094;</a>
            <a class="prev" onclick="plusSlides(-1)">&#10095;</a>
        </div>
        <div class="dot-container">
            <!-- Adjusted for dynamic generation -->
        </div>
    </div>
</div>
    <!-- ________________________________________________________________________________________ -->
    <div>
        <div class="projectcontainer" id="knowdet">
            <p class="projectheading"> Knowledge center about our various C&amp;D waste projects </p>
        </div>
        <div class="cd-main">
            <div class="projectsecondcontainer row">
                <div class="projectleftbox  col-md-5">
                    <img src="assets/frontend/assests/project1.png" alt="">
                    <div>
                        <p class="projectblog">White Papers</p>
                        <p class="projectblogdetails">In-depth research papers highlighting the environmental impact of
                            C&amp;D waste and the benefits of recycling and re-using such materials...</p>
                    </div>
                </div>
                <div class="projectleftbox  col-md-5">
                    <img src="assets/frontend/assests/project2.png" alt="">
                    <div>
                        <p class="projectblog">Blog Posts</p>
                        <p class="projectblogdetails">Updated blog posts discussing various topics related to C&amp;D
                            waste management, recycling techniques, innovative uses of recycled materials... </p>
                    </div>
                </div>
            </div>
            <div class="projectsecondcontainer row">
                <div class="projectleftbox col-md-5">
                    <img src="assets/frontend/assests/project3.png" alt="">
                    <div>
                        <p class="projectblog"> Information Workshops</p>
                        <p class="projectblogdetails">Workshops or webinars to provide interactive learning experiences
                            for users. Sessions will cover topics such as C&amp;D waste segregation, recycling
                            technologies...</p>
                    </div>
                </div>
                <div class="projectleftbox  col-md-5">
                    <img src="assets/frontend/assests/project4.png" alt="">
                    <div class="contentwillsee">
                        <p class="projectblog">User Testimonials</p>
                        <div class="projectblogdetails">
                            <p>Testimonials from businesses and individuals who have successfully incorporated C&amp;D
                                waste recycling and re-use into their construction projects...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="pricemainnnn"></div>
    </div>
</div>
<!-- ---------------------------------------------------------------------------------------------------------------------- -->
{{-- @php
    $plans = App\Models\SubscriptionPlan::where('is_active', 1)->orderBy('sort_order')->get();
@endphp --}}

{{-- <div class="pricing-main">
    <span class="pl1">PRICING</span>
    <span class="pl2 mb-5">Choose Your Builderstreat Membership</span>
    <div class="container pp">
        <div class="row prow">
            @foreach($plans as $plan)
            <div class="col-sm-12 col-md-4 pcol pcol2">
                <div class="gem">
                    @if($plan->icon)
                    <i class="{{ $plan->icon }}" style="font-size: 50px; color: #6E7E1D;"></i>
                    @else
                        <img src="{{ asset('assets/frontend/images/default.png') }}" alt="Plan">
                    @endif
                </div>
                <div class="pack">
                    <span class="pack-type">{{ $plan->name }}</span>
                    <span class="pack-det">{{ $plan->description }}</span>
                </div>
                <div>
                    <span class="dollar">$</span>
                    <span class="amt">{{ $plan->price }}</span>
                    <span class="year">{{ $plan->billing_period }}</span>
                </div>
                <a class="choose-btn" href="javascript:void(0);" onclick='handlePlanChoose(@json([
                    "name" => strtolower($plan->name),
                    "price" => $plan->price,
                    "duration" => $plan->billing_period
                ]))'>Choose Plan</a>
                <div class="points">
                    @php
                        $features = is_array($plan->features) ? $plan->features : (json_decode($plan->features, true) ?? []);
                    @endphp
                    @foreach($features as $feature)
                    <span class='point-text'>
                        <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.0869141" y="0.341309" width="20" height="20" rx="10" fill="{{ $plan->icon_color ?? '#70C043' }}" />
                            <path
                                d="M8.52728 13.9844C8.43554 13.9844 8.34634 13.9666 8.2597 13.9309C8.17305 13.8952 8.10424 13.8417 8.05328 13.7704L5.28569 11.0181C5.15317 10.8856 5.08691 10.7174 5.08691 10.5135C5.08691 10.3096 5.15317 10.1414 5.28569 10.0089C5.41821 9.87639 5.58386 9.81013 5.78263 9.81013C5.98141 9.81013 6.15215 9.87639 6.29487 10.0089L8.52728 12.2566L13.879 6.90493C14.0217 6.77241 14.1899 6.7036 14.3836 6.69851C14.5772 6.69341 14.7403 6.76222 14.8728 6.90493C15.0156 7.04764 15.0869 7.21838 15.0869 7.41716C15.0869 7.61594 15.0156 7.78158 14.8728 7.9141L9.01658 13.7704C8.95542 13.8417 8.88151 13.8952 8.79487 13.9309C8.70822 13.9666 8.61902 13.9844 8.52728 13.9844Z"
                                fill="white" />
                        </svg> {{ is_array($feature) ? ($feature['text'] ?? '') : $feature }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div> --}}

<!-- stripe payemnt modal  -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Payment for Plan: <span id="paymentPlanName"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="payment-form">
          <div class="mb-3">
            <label for="card-element">Card Details</label>
            <div id="card-element" class="form-control"></div>
          </div>
          <input type="hidden" id="selectedPlanInput">
          <button id="submit-button" type="submit" class="btn btn-primary w-100 mt-3">Pay Now</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let stripe = Stripe("{{ env('STRIPE_KEY') }}");
    let elements = stripe.elements();
    let card = elements.create('card');
    card.mount('#card-element');

    function handlePlanChoose(planData) {
        const user = @json(Auth::user());

        if (!user) {
             Swal.fire("Login Required", "Please login to choose a plan.", "warning").then(() => {
                window.location.href = "{{ route('seller.register') }}";
            });
            return;
        }

        if (user.role !== 2) {
            Swal.fire("Not Allowed", "Only Seller can select a plan.", "error");
            return;
        }

        openPaymentModal(planData);
    }

    function openPaymentModal(planDetails) {
        document.getElementById("paymentPlanName").textContent = planDetails.name.toUpperCase();
        document.getElementById("selectedPlanInput").value = JSON.stringify(planDetails);
        const modal = new bootstrap.Modal(document.getElementById("paymentModal"));
        modal.show();
    }

    const form = document.getElementById('payment-form');
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        stripe.createToken(card).then(function (result) {
            if (result.error) {
                alert(result.error.message);
            } else {
                submitPayment(result.token);
            }
        });
    });

    function submitPayment(token) {
        const selectedPlan = JSON.parse(document.getElementById("selectedPlanInput").value);

        fetch("{{ route('stripe.charge') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
            },
            body: JSON.stringify({
                stripeToken: token.id,
                plan_name: selectedPlan.name,
                plan_price: selectedPlan.price,
                plan_duration: selectedPlan.duration
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                Swal.fire("Success", "Payment successful!", "success").then(() => {
                    location.reload();
                });
            } else {
                 Swal.fire("Error", data.message || "Payment failed!", "error");
            }
        });
    }
</script>

<!-- ------------------------------------------------------------------------------------------------------------------------------ -->
{{-- <div>
    <div class="team-main" id="teams">
        <div class="team-bg">
            <span class="tl1">Our Team</span>
            <span class="tl2">Meet the visionary leaders behind Builderstreat.</span>
            <div class="container">
                <div class="row trow">
                    <div class="col-md-4 tcol">
                        <div class="name"> Javaid Latif</div>
                        <span class="title">Co-Founder & CEO </span>
                        <span class="info" style="text-align:justify;"> Brings over 30 years of entrepreneurial
                            expertise in construction and real estate development. Trained as a civil engineer, Javaid
                            is dedicated to optimizing company operations, fostering executive networking for business
                            development, and championing sustainable practices in material management. </span>
                    </div>
                    <div class="col-md-4 tcol">
                        <div class="name"> Usman Rasheed Lone</div>
                        <span class="title">Co-Founder & COO </span>
                        <span class="info" style="text-align:justify;"> Boasts a remarkable career spanning three
                            decades in operations, sales, and retail banking across diverse continents. With a Bachelor
                            of Business Administration from City University, NY, Usman has spearheaded national launches
                            for numerous companies, overseeing operations and pioneering growth strategies. </span>
                    </div>
                    <div class="col-md-4 tcol">
                        <div class="name name3"> Kashif Faisal</div>
                        <span class="title">Co-Founder & CFO </span>
                        <span class="info" style="text-align:justify;"> With over 25 years of financial operations
                            experience in the construction and banking sectors. As a Certified Chartered Management
                            Accountant, Kashif leads financial oversight, IT platform implementations, regulatory
                            compliance, and staff management at Builderstreat, ensuring the company's financial health
                            and strategic growth. </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}
<!-- --------------------------------------------------------------------------------------****************************************         -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Slick Slider JS -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.slider').slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 4000,
            dots: true,
            arrows: false,
            responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    infinite: true,
                    dots: true
                }
            }, {
                breakpoint: 600,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1
                }
            }, {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
            }]
        });
    });
</script>
<div id="testmainnne"></div>
<div>
    <div class="test-main">
        <div class="container text-center test-content">
            <div class="test-heading">
                <span class="testl1">Happy clients</span>
                <span class="testl2">Builderstreat Success Stories</span>
                <span class="testl3">Our Users' Voices Listen to the stories of those who have embraced Builderstreat
                    and witnessed the transformation in their projects. Real testimonials from real users - be inspired
                    by their journeys and envision the possibilities that await you</span>
            </div>
            <div class="row testr ">
                <div class="col col-sm-12   col-md-4 testc ">
                    <div class="person">
                        <image src="{{ asset('assets/frontend/images/p1.png') }}"></image>
                    </div>
                    <span class="test-text">"Builderstreat completely changed the game for us. Their innovative approach
                        to project management and their attention to detail made our project a success beyond our
                        expectations."</span>
                    <div class="name-rating">
                        <div class="test-det">
                            <span class="test-name">Sauqi Arief</span>
                            <span class="test-title">CEO Of Mabar</span>
                        </div>
                        <div class="rating-star">
                            <span class="rate">5.0</span>
                            <span class="stars">
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-12  col-md-4 testc ">
                    <div class="person">
                        <image src="{{ asset('assets/frontend/images/p2.png') }}"></image>
                    </div>
                    <span class="test-text">"We were skeptical at first, but after seeing the results in our first
                        project with Builderstreat, we knew we had found a partner we could trust. Their commitment to
                        quality and customer satisfaction is unmatched."</span>
                    <div class="name-rating">
                        <div class="test-det">
                            <span class="test-name">Emilia Tadashi</span>
                            <span class="test-title">Housewife</span>
                        </div>
                        <div class="rating-star">
                            <span class="rate">5.0</span>
                            <span class="stars">
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-12  col-md-4 testc ">
                    <div class="person">
                        <image src="{{ asset('assets/frontend/images/p3.png') }} "></image>
                    </div>
                    <span class="test-text">"Builderstreat not only helped us complete our project on time and on budget
                        but also offered valuable insights that improved the overall design and functionality of our
                        building. We couldn't be happier with the outcome."</span>
                    <div class="name-rating">
                        <div class="test-det">
                            <span class="test-name">Faiza Mubarak</span>
                            <span class="test-title">Succes Man</span>
                        </div>
                        <div class="rating-star">
                            <span class="rate">5.0</span>
                            <span class="stars">
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                                <image src="{{ asset('assets/frontend/images/Star.png') }}"></image>
                            </span>
                        </div>
                    </div>
                </div>
                <div id="faq"></div>
            </div>
            <!-- 
                <div class="slide"><button class="slide-btn"></button><button class="slide-btn"></button><button class="slide-btn"></button></div> -->
        </div>
    </div>
</div>
<!-- ----------------------------------------------------------------------___________________________________________________ -->
<div>
    <div class="FAQ" id="faq">
        <div class="faqleft">
            <p class="faqheading">Frequently Asked Questions</p>
            <p class="faqheadingDeatils"> Explore our FAQs for quick answers to common inquiries and concerns.</p>
        </div>
        <div class="faqright">
            <div class="ab_accordion">
                <div class="ab_accordion_section">
                    <div class="ab_accordion_header" onclick="toggleAccordion(this)">
                        <span>What is Builderstreat?</span>
                        <img class="icon" src="{{ asset('assets/frontend/images/plus.png')}}"></img>
                    </div>
                    <div class="ab_accordion_content"> Builderstreat is a technology company specializing in creating
                        solutions that expand the capabilities of the Construction and Demolition (C&D) waste recycling
                        industry. Our digital marketplace connects companies and individuals with C&D waste to other
                        parties that will either use it for a new purpose or efficiently recycle or dispose of it,
                        promoting a more sustainable construction industry. </div>
                </div>
                <div class="ab_accordion_section">
                    <div class="ab_accordion_header" onclick="toggleAccordion(this)">
                        <span>What types of materials can be exchanged on Builderstreat?</span>
                        <img class="icon" src="{{ asset('assets/frontend/images/plus.png') }}"></img>
                    </div>
                    <div class="ab_accordion_content"> Builderstreat facilitates the exchange of various materials
                        generated from construction and demolition activities, including but not limited to concrete,
                        wood, metal, plastic, glass, and asphalt. We aim to promote the reuse and recycling of these
                        materials to minimize waste and environmental impact. </div>
                </div>
                <div class="ab_accordion_section">
                    <div class="ab_accordion_header" onclick="toggleAccordion(this)">
                        <span>Is Builderstreat available in multiple countries? </span>
                        <img class="icon" src="{{ asset('assets/frontend/images/plus.png')}}"></img>
                    </div>
                    <div class="ab_accordion_content"> Now, Builderstreat operates primarily in Canada and the United
                        States. However, we have plans to expand into other regions in the future as part of our growth
                        strategy. </div>
                </div>
                <div class="ab_accordion_section">
                    <div class="ab_accordion_header" onclick="toggleAccordion(this)">
                        <span> Can Builderstreat users access customer support?</span>
                        <img class="icon" src="{{ asset('assets/frontend/images/plus.png') }}"></img>
                    </div>
                    <div class="ab_accordion_content"> Yes, Builderstreat provides customer support to assist users with
                        any questions, issues, or concerns they may have. Users can reach out to our support team
                        through the platform's messaging system or contact us via email or phone for assistance. </div>
                </div>
                <div class="ab_accordion_section">
                    <div class="ab_accordion_header" onclick="toggleAccordion(this)">
                        <span>Who can use Builderstreat?</span>
                        <img class="icon" src="{{ asset('assets/frontend/images/plus.png') }}"></img>
                    </div>
                    <div class="ab_accordion_content"> Builderstreat is designed for a wide range of users within the
                        construction industry, including large construction companies, individual contractors, waste
                        management businesses, and suppliers of recycled materials. Whether you have surplus materials
                        to sell or are looking for specific materials for your project, Builderstreat provides a
                        platform for connecting with relevant parties </div>
                </div>
                <div class="ab_accordion_section">
                    <div class="ab_accordion_header" onclick="toggleAccordion(this)">
                        <span>How does Builderstreat handle transactions and payments? </span>
                        <img class="icon" src="{{ asset('assets/frontend/images/plus.png') }}"></img>
                    </div>
                    <div class="ab_accordion_content"> Builderstreat facilitates transactions between buyers and sellers
                        on the platform. Payments are securely processed through the platform, and transaction funds are
                        held in escrow until both parties confirm completion. This ensures transparency and protects the
                        interests of all parties involved in the transaction. </div>
                </div>
                <div class="ab_accordion_section">
                    <div class="ab_accordion_header" onclick="toggleAccordion(this)">
                        <span>How can I get started with Builderstreat?</span>
                        <img class="icon" src="{{ asset('assets/frontend/images/plus.png') }}"></img>
                    </div>
                    <div class="ab_accordion_content"> To get started with Builderstreat, simply visit our website, and
                        sign up for a membership. Once registered, you can create a profile, list materials, browse
                        listings, and connect with other users on the platform to start exchanging C&D waste materials
                        efficiently and sustainably. </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
  function toggleAccordion(header) {
    header.classList.toggle('active');
    var content = header.nextElementSibling;
    var icon = header.querySelector(".icon");

    // toggle accordion body
    if (content.style.display === "block") {
        content.style.display = "none";
    } else {
        content.style.display = "block";
    }

    // toggle icon
    if (header.classList.contains("active")) {
        icon.src = "{{ asset('assets/frontend/images/minus.png') }}";
    } else {
        icon.src = "{{ asset('assets/frontend/images/plus.png') }}";
    }
}
</script>
<!-- <script>
    function toggleAccordion(header) {
        header.classList.toggle('active');
        var content = header.nextElementSibling;
        if (content.style.display === "block") {
            content.style.display = "none";
        } else {
            content.style.display = "block";
        }
    }
</script> -->
<!-- ____________________________________________________________________________________________________________________________ -->
{{--  <div>
    <div class="future-hero">
        <div class='future-header-text'>
            <div class='future-hero-text'>
                <span class='future-line1'>Builderstreat Careers</span>
                <span class='future-line2'>Be a Part of Something Big Explore career opportunities, internships, and
                    ways to join the Builderstreat team. Contribute your skills to a company that's making a significant
                    impact on the construction industry.</span>
                <a href="{{ url('buyer_register') }}" varient="primary" class='btn future-get-started'>JOIN US</a>
            </div>
        </div>
        <!-- <div class="future-shade"></div> -->
    </div>
</div> --}}
<!-- ------------------------------------------------------------------------------ -->
</div>
<!-- __------------------------------------------_________________________________________________________________________________ -->
</div>
<script>
    var slideIndex = 1;
    var slides = document.getElementsByClassName("mySlides");
    var totalSlides = slides.length;
    var dotsContainer = document.querySelector(".dot-container");
    // Generate dots dynamically
    for (var i = 0; i < Math.ceil(totalSlides / 3); i++) {
        var dot = document.createElement("span");
        dot.className = "dot";
        dot.onclick = function() {
            currentSlide(this.dataset.slideIndex);
        };
        dot.dataset.slideIndex = i + 1;
        dotsContainer.appendChild(dot);
    }
    showSlides(slideIndex);

    function plusSlides(n) {
        showSlides(slideIndex += n);
    }

    function currentSlide(n) {
        showSlides(slideIndex = n);
    }

    function showSlides(n) {
        var i;
        if (n > Math.ceil(totalSlides / 3)) {
            slideIndex = 1
        }
        if (n < 1) {
            slideIndex = Math.ceil(totalSlides / 3)
        }
        for (i = 0; i < totalSlides; i++) {
            slides[i].style.display = "none";
        }
        for (i = 0; i < dotsContainer.children.length; i++) {
            dotsContainer.children[i].className = dotsContainer.children[i].className.replace(" active", "");
        }
        var startIndex = (slideIndex - 1) * 3; // Calculate starting index of images to be shown
        var endIndex = Math.min(startIndex + 3, totalSlides);
        for (i = startIndex; i < endIndex; i++) {
            slides[i].style.display = "block";
        }
        dotsContainer.children[slideIndex - 1].className += " active";
    }
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const dropbtn = document.querySelector(".dropbtn");
        const dropdownContent = document.querySelector(".dropdown-content");
        dropbtn.addEventListener("click", function(event) {
            event.preventDefault();
            dropdownContent.style.display = (dropdownContent.style.display === "block") ? "none" : "block";
        });
        // Close the dropdown if the user clicks outside of it
        window.addEventListener("click", function(event) {
            if (!dropbtn.contains(event.target) && !dropdownContent.contains(event.target)) {
                dropdownContent.style.display = "none";
            }
        });
    });
    document.querySelectorAll('a[href^="."]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetClass = this.getAttribute('href').substring(1);
            const targetElement = document.querySelector(`.${targetClass}`);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    function toggleMenu() {
        var navLinks = document.getElementById('nav-links');
        if (navLinks) {
            navLinks.classList.toggle('show');
        }
    }
</script>
</body>
</div> @include('components.footer')