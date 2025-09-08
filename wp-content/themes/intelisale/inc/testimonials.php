<!-- start section -->
<section class="background-no-repeat background-position-center testimonials" style="padding-top: <?php the_sub_field('testimonial_padding'); ?> ;background-image: url('<?php echo bloginfo('template_url'); ?>/images/demo-it-business-testimonial-bg.png')">
    <div class="container"> 
        <div class="row justify-content-center mb-2">
            <div class="col-xxl-6 col-lg-8 col-md-9 text-center"> 
                <h3 class="text-dark-gray fw-600 ls-minus-2px"><?php the_sub_field('testimonial_title'); ?></h3>
            </div>
        </div>
        <div class="row justify-content-center align-items-center">  
            <div class="col-xl-10 position-relative">
                <div class="swiper testimonials-style-06" data-slider-options='{ "speed": 500, "autoHeight": true,"loop": true, "autoplay": { "delay": 7000, "disableOnInteraction": false }, "keyboard": { "enabled": true, "onlyInViewport": true }, "navigation": { "nextEl": ".swiper-button-next-nav", "prevEl": ".swiper-button-previous-nav", "effect": "fade" } }'>
                    <div class="swiper-wrapper">

                        <?php if( have_rows('testimonial_repeater') ): ?>
                        <?php while( have_rows('testimonial_repeater') ): the_row(); ?>
                        <!-- start testimonial item -->
                        <div class="swiper-slide">
                            <div class="row align-items-center justify-content-center">
                                <div class="col-8 col-md-4 col-sm-6 text-center md-mb-30px">
                                    <?php $testImg = get_sub_field('testimonial_image'); ?>
                                    <img src="<?php echo $testImg; ?>" alt="" class="box-shadow-extra-large border-radius-100px">
                                </div>
                                <div class="col-lg-5 col-md-7 last-paragraph-no-margin text-center text-md-start">
                                    <span class="mb-10px fw-500 d-table fs-18 lh-28 text-dark-gray"><?php the_sub_field('testimonial_text'); ?></span>
                                    <span class="fs-15 text-uppercase fw-700 text-dark-gray ls-1px"><?php the_sub_field('testimonial_subtitle'); ?></span>
                                </div>
                            </div>
                        </div>
                        <!-- end testimonial item -->
                        <?php endwhile; ?>
                        <?php endif; ?>

                    </div>
                    <!-- start slider navigation -->
                    <div class="swiper-button-previous-nav swiper-button-prev md-left-0px"><i class="feather icon-feather-arrow-left icon-extra-medium text-dark-gray"></i></div>
                    <div class="swiper-button-next-nav swiper-button-next md-right-0px"><i class="feather icon-feather-arrow-right icon-extra-medium text-dark-gray"></i></div>
                    <!-- end slider pagination -->
                </div>
            </div> 
        </div>
           <div class="row clients-style-06 mt-6 md-mt-10 sm-mt-40px justify-content-center" data-anime='{ "el": "childs", "translateX": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 250, "easing": "easeOutQuad" }'>
            <?php if( have_rows('testimonial_logo_repeater') ): ?>
            <?php while( have_rows('testimonial_logo_repeater') ): the_row(); ?>
            <!-- start client item -->
            <div class="col-3 client-box text-center mb-35px">
                <?php $testLink = get_sub_field('testimonial_link'); ?>
                <a href="<?php echo $testLink; ?>">
                <?php $testLogo = get_sub_field('testimonial_logo'); ?>
                <img src="<?php echo $testLogo; ?>" class="" alt=""></a>
            </div>
            <!-- end client item -->
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- end section -->