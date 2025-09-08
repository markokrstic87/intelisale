<!-- start section -->
<section id="one-testimonial" class="bg-white big-section pt-0">
    <div class="container">
        <div class="row justify-content-center mb-6 md-mb-4">
            <div class="col-xl-5 col-lg-6 col-md-12 md-mb-50px sm-mb-40px text-center text-lg-start">
                <h3 class="fw-700 mb-0 text-dark-gray ls-minus-1px" data-anime='{ "el": "lines", "translateY": [30, 0], "opacity": [0,1], "delay": 0, "staggervalue": 250, "easing": "easeOutQuad" }'><?php the_sub_field('one_text_title'); ?></h3>
            </div>
            <div class="col-lg-6 offset-xl-1 text-center text-lg-start">
                <div class="row align-items-center justify-content-center justify-content-lg-start">
                    <!-- start counter item -->
                    <div class="col-sm-6 last-paragraph-no-margin counter-style-04 md-mb-35px">
                        <h2 class="vertical-counter d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-10px" data-text="%" data-to="<?php the_sub_field('one_text_number'); ?>"><sup class="text-jade top-minus-5px"><i class="bi bi-arrow-up icon-medium"></i></sup></h2>
                        <span class="fs-19 fw-600 ls-minus-05px text-dark-gray d-block" data-anime='{ "el": "lines", "translateY": [30, 0], "opacity": [0,1], "delay": 0, "staggervalue": 250, "easing": "easeOutQuad" }'><?php the_sub_field('one_text_title1'); ?></span>
                        <p class="w-85 sm-w-100 md-mx-auto" data-anime='{ "el": "lines", "translateY": [30, 0], "opacity": [0,1], "delay": 0, "staggervalue": 250, "easing": "easeOutQuad" }'><?php the_sub_field('one_text_text1'); ?></p>
                    </div>
                    <!-- end counter item -->
                    <!-- start counter item -->
                    <div class="col-sm-6 last-paragraph-no-margin counter-style-04 md-mb-35px">
                        <h2 class="vertical-counter d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-10px" data-text="%" data-to="<?php the_sub_field('one_text_number2'); ?>"><sup class="text-jade top-minus-5px"><i class="bi bi-arrow-up icon-medium"></i></sup></h2>
                        <span class="fs-19 fw-600 ls-minus-05px text-dark-gray d-block" data-anime='{ "el": "lines", "translateY": [30, 0], "opacity": [0,1], "delay": 0, "staggervalue": 250, "easing": "easeOutQuad" }'><?php the_sub_field('one_text_title2'); ?></span>
                        <p class="w-85 sm-w-100 md-mx-auto" data-anime='{ "el": "lines", "translateY": [30, 0], "opacity": [0,1], "delay": 0, "staggervalue": 250, "easing": "easeOutQuad" }'><?php the_sub_field('one_text_text2'); ?></p>
                    </div>
                    <!-- end counter item -->
                </div>
            </div>
        </div>
        <div class="row m-0 align-items-center justify-content-center border border-color-extra-medium-gray border-radius-100px md-border-radius-6px ps-10px pe-10px box-shadow-quadruple-large" data-anime='{ "scale": [1.1, 1], "opacity": [0,1], "duration": 800, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>                    
            <div class="col-md-10">
                <div class="swiper slider-one-slide testimonials-style-09" data-slider-options='{ "slidesPerView": 1, "loop": true, "autoplay": { "delay": 4000, "disableOnInteraction": false }, "navigation": { "nextEl": ".slider-one-slide-next-1", "prevEl": ".slider-one-slide-prev-1" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "effect": "slide" }'>
                    <div class="swiper-wrapper">
                        <?php if( have_rows('one_test_repeater') ): ?>
                        <?php while( have_rows('one_test_repeater') ): the_row(); ?>
                        <!-- start text slider item -->
                        <div class="swiper-slide">
                            <div class="row align-items-center pt-25px pb-25px"> 
                                <div class="col-lg-8 d-lg-flex align-items-center text-center text-lg-start">
                                    <?php $oneImg = get_sub_field('one_test_img'); ?>
                                    <?php if($oneImg) { ?>
                                        <img src="<?php echo $oneImg; ?>" class="rounded-circle w-100px h-100px md-mb-35px" alt="">  
                                    <?php } ?>
                                    <span class="d-block ps-40px md-ps-0 md-mx-auto position-relative">
                                    <?php if($oneImg) { ?>
                                        <img src="<?php echo bloginfo('template_url'); ?>/images/demo-accounting-home-quote-img.png" class="position-absolute left-minus-25px top-minus-15px lg-top-minus-5px md-top-minus-50px w-40px md-left-0px md-right-0px md-mx-auto" alt="">
                                    <?php } ?>
                                    <?php the_sub_field('one_test_text'); ?></span>
                                </div>
                                <div class="col-lg-1 d-none d-lg-inline-block">
                                    <div class="separator-line w-1px md-w-100 h-60px md-h-1px bg-extra-medium-gray mx-auto"></div>
                                </div>
                                <div class="col-lg-3 text-center text-lg-start md-mt-15px">
                                    <span class="fs-19 ls-minus-05px fw-600 text-dark-gray d-block lh-28"><?php the_sub_field('one_test_name'); ?></span>
                                    <div><?php the_sub_field('one_test_titula'); ?></div>
                                </div>
                            </div>
                        </div>
                        <!-- end text slider item -->
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div> 
            <div class="col-lg-2 md-mb-25px">
                <div class="d-flex justify-content-center">
                    <!-- start slider navigation
                    <div class="slider-one-slide-prev-1 swiper-button-prev slider-navigation-style-04 bg-very-light-gray"><i class="fa-solid fa-arrow-left icon-small text-dark-gray"></i></div>
                    <div class="slider-one-slide-next-1 swiper-button-next slider-navigation-style-04 bg-very-light-gray"><i class="fa-solid fa-arrow-right icon-small text-dark-gray"></i></div>
                    end slider navigation -->
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end section -->