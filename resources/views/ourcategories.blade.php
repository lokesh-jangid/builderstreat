@include('components.header')

<style>
h5.cat-heading {
    color: #6e7e1d;
    font-size: 18px;
    font-weight: 600;
    text-align: center;
}

h2.cat-heading-h2 {
    color: #030302;
    font-size: 30px;
    font-weight: 600;
    text-align: center;
}

.cat-h6-wrapper {
    text-align: center;
    /* Centers the content inside */
}

.cat-heading-h6 {
    color: #6e7e1d;
    font-size: 15px;
    font-weight: 500;
    margin: 0px auto 20px;
    display: inline-block;
    /* Shrinks to text width */
    border-bottom: 1px solid green;
}



.step-box {
    width: 100%;
    display: block;
    position: relative;
    margin-bottom: 0px;
    z-index: 1;
}

.rated p {
    width: 361px;
    font-family: 'Montserrat';
    font-style: normal;
    font-weight: 400;
    font-size: 16px;
    line-height: 180%;
    letter-spacing: 0.0015em;
    color: #646464;
    margin-left: 20px;
}

.rated h2 {
    font-family: 'Ubuntu';
    font-style: normal;
    font-weight: 700;
    font-size: 40px;
    line-height: 60px;
    /* identical to box height, or 150% */
    letter-spacing: -0.5px;
    text-transform: capitalize;
    margin-left: -21%;
    color: #000000;
}
</style>
<div class="main-content">
    <section class="content-section cate-sec white-space-bottom" data-background=""
        style="margin-top:120px;margin-bottom:70px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-left category ">
                        <h5 class="cat-heading">OUR CATEGORIES</h5>
                        <h2 class="cat-heading-h2">Most Popular Categories</h2>
                        <div class="cat-h6-wrapper">
                            <h6 class="cat-heading-h6">C&D Waste</h6>
                        </div>
                    </div>
                    <!-- end section-title -->
                </div>
                <!-- end col-7 -->
                <!-- end col-5 -->
                <div class="col-lg-4">
                    <div class="step-box">
                        <figure class="image"><img src="{{ url('assets/frontend/images/card_2.png') }}" alt="Image"
                                class=" cat-images">
                        </figure>
                        <!-- end content -->
                    </div>
                    <!-- end step-box -->
                </div>
                <!-- end col-4 -->
                <div class="col-lg-4">
                    <div class="step-box">
                        <figure class="image"><img src="{{ url('assets/frontend/images/card_3.png') }}" alt="Image"
                                class=" cat-images">
                        </figure>
                        <!-- end content -->
                    </div>
                    <!-- end step-box -->
                </div>
                <!-- end col-4 -->
                <div class="col-lg-4">
                    <div class="step-box">
                        <figure class="image"><img src="{{ url('assets/frontend/images/card_4.png') }}" alt="Image"
                                class=" cat-images">
                        </figure>
                        <!-- end content -->
                    </div>
                    <!-- end step-box -->
                </div>
                <!-- end col-4 -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </section>



</div>

@include('components.footer')

<script src="{{ url('js/jquery.min.js') }}"></script>
<script src="{{ url('js/bootstrap.min.js') }}"></script>
<script src="{{ url('js/swiper.min.js') }}"></script>
<script src="{{ url('js/fancybox.min.js') }}"></script>
<script src="{{ url('js/odometer.min.js') }}"></script>
<script src="{{ url('js/isotope.min.js') }}"></script>
<script src="{{ url('js/scripts.js') }}"></script>
<script src="{{ url('js/buyer.js') }}"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>

<script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"
    integrity="sha512-XtmMtDEcNz2j7ekrtHvOVR4iwwaD6o/FUJe6+Zq+HgcCsk3kj4uSQQR8weQ2QVj1o0Pk6PwYLohm206ZzNfubg=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
    integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- Argon JS -->
<!-- <script src="https://builderstreat.ca/js/argon.js?v=1.0.0"></script> -->

<script>
$(document).ready(function() {
    //      $('.center-slider').slick({
    //        slidesToShow: 3,
    //        slidesToScroll: 1,
    //        centerMode: true,
    //        arrows: true,
    //        dots: false,
    //        speed: 300,
    ////        centerPadding: '20px',
    //        infinite: true,
    //        autoplaySpeed: 5000,
    //        autoplay: true
    //      });

    $('.my-slider').slick({
        dots: true,
        infinite: true,
        speed: 300,
        slidesToShow: 3,


    });




    //
    //            $('.center-slider').slick({
    //    dots: true,
    //    infinite: true,
    //    speed: 300,
    //    slidesToShow: 3,
    //    centerMode: true,
    //
    // });
});
</script>

<script>
$(document).ready(function() {

    $('.items').slick({
        dots: true,
        arrows: false,
        infinite: true,
        speed: 800,
        autoplay: true,
        autoplaySpeed: 2000,
        slidesToShow: 3,
        slidesToScroll: 4,
        responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 3,
                    infinite: true,
                    dots: true
                }
            },
            {
                breakpoint: 600,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
            }

        ]
    });
});
</script>
</body>

</html>