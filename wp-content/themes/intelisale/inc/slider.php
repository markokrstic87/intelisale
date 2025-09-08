 <!-- start section -->
<section class="position-relative overflow-hidden p-0">
    <div class="container">
        <div class="row">
            <div class="col-12 position-relative" data-anime='{ "translate": [0, 0], "opacity": [0,1], "duration": 1500, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <div class="outside-box-right-40 sm-outside-box-right-0">
                    <div class="swiper" data-slider-options='{ "slidesPerView": 1, "spaceBetween": 30, "loop": true, "autoplay": { "delay": 5000, "disableOnInteraction": false },  "pagination": { "el": ".slider-three-slide-pagination", "clickable": true, "dynamicBullets": false }, "keyboard": { "enabled": true, "onlyInViewport": true }, "breakpoints": { "992": { "slidesPerView": 2 }, "768": { "slidesPerView": 2 }, "320": { "slidesPerView": 1 } }, "effect": "slide" }'>
                        <div class="swiper-wrapper pt-20px">
                            <?php if( have_rows('slider_repeater') ): ?>
                            <?php while( have_rows('slider_repeater') ): the_row(); ?>
                            <!-- start slider item --> 
                            <div class="swiper-slide">
                                <div class="p-11 bg-gradient-very-ghost-white position-relative slider-box-mobile overflow-hidden border-radius-6px xl-p-8">
                                    <?php $sliderImg = get_sub_field('slider_image'); ?>
                                    <img src="<?php echo $sliderImg; ?>" class="position-absolute slider-image-relative right-0px top-0px lg-w-60 lg-right-minus-70px xs-position-relative xs-w-100 xs-right-minus-0px xs-top-minus-0px" alt="">
                                    <div class="w-45 position-relative lg-w-65 xs-w-100 xs-mt-minus-40px">
                                        <div class="bg-white fw-700 text-dark-gray text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px box-shadow-medium-bottom"><?php the_sub_field('slider_tagline'); ?></div>
                                        <h3 class="alt-font mb-15px text-dark-gray fw-700 ls-minus-1px"><?php the_sub_field('slider_title'); ?></h3>
                                        <p class="w-95"><?php the_sub_field('slider_text'); ?></p>
                                        <?php $sliderLink = get_sub_field('slider_link'); ?>
                                        <?php if($sliderLink) { ?>
                                            <a href="<?php echo $sliderLink; ?>" class="btn btn-medium btn-dark-gray btn-hover-animation-switch btn-round-edge btn-box-shadow">
                                                <span> 
                                                    <span class="btn-text"><?php the_sub_field('slider_link_text'); ?></span>
                                                    <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                                                    <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                                                </span>
                                            </a>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                            <!-- end slider item -->
                            <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <!-- start slider pagination -->
                <!--<div class="swiper-pagination slider-three-slide-pagination swiper-pagination-style-2 swiper-pagination-clickable swiper-pagination-bullets"></div>-->
                <!-- end slider pagination --> 
            </div>
        </div>
    </div>
</section>
<!-- end section -->