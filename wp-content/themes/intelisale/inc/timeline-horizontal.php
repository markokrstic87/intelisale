<!-- start section -->   
<section class="overflow-hidden position-relative">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xl-10 text-center position-relative sm-mb-40px" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-10px">
                    <?php $tagline = get_sub_field('timeline_tagline'); ?>
                    <?php if($tagline) { ?>
                        <?php echo $tagline; ?>
                    <?php } ?>
                </div>
                <?php $title = get_sub_field('timeline__title'); ?>
                <?php if($title) { ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px mb-0"><?php echo $title; ?></div>
                <?php } ?>
                <?php $text = get_sub_field('timeline__text'); ?>
                <?php if($text) { ?>
                <p class="w-95 lg-w-100"><?php echo $text; ?></p>
                <?php } ?>                     
            </div>
        </div>
        <div class="mt-4">
            <div class="row row-cols-1 justify-content-center">
                <!-- start carousal -->
                <div class="col p-0 position-relative swiper-light-pagination" data-anime='{ "translateY": [0, 0], "opacity": [0,1], "duration": 1000, "delay": 50, "staggervalue": 150, "easing": "easeOutQuad" }'>
                    <div class="swiper light" data-slider-options='{ "slidesPerView": 5, "spaceBetween": 0, "loopedSlides": true, "autoplay": { "delay": 3000, "disableOnInteraction": false }, "keyboard": { "enabled": true, "onlyInViewport": true }, "breakpoints": { "1600": { "slidesPerView": 6 }, "992": { "slidesPerView": 4, "spaceBetween": 0  }, "768": { "slidesPerView": 3, "spaceBetween": 0 }, "576": { "slidesPerView": 3, "spaceBetween": 0 }, "320": { "slidesPerView": 1, "spaceBetween": 0 } }, "effect": "slide" }'>
                        <div class="swiper-wrapper text-center">
							<?php if( have_rows('timeline_repeater') ): ?>
							<?php while( have_rows('timeline_repeater') ): the_row(); ?>
                            <!-- start carousal item -->
                            <div class="swiper-slide"> 
                                <div class="overflow-hidden position-relative">
                                	<?php $aboutSImg = get_sub_field('about_slider_image'); ?>
                                    <img class="border-radius-100 w-60" src="<?php echo $aboutSImg; ?>" alt=""> 
                                </div>
                                <div class="mt-25px process-step-style-06 text-center last-paragraph-no-margin hover-box md-mb-50px">
                                    <h4 class="d-block text-dark-gray mb-0 fw-700 ls-minus-2px mt-40px"><?php the_sub_field('about_slider_number'); ?></h4>
                                    <div class="process-step-icon-box position-relative mt-25px mb-25px">
                                        <span class="progress-step-separator bg-lavender-violet w-100 separator-line-1px"></span>
                                        <div class="step-box d-flex align-items-center justify-content-center bg-base-color-new border-radius-100 mx-auto w-30px h-30px">
                                            <span class="w-8px h-8px bg-white border-radius-100"></span>
                                        </div>
                                    </div>
                                    <p class="d-block w-60 text-center m-auto"><?php the_sub_field('about_slider_text'); ?></p>
                                </div>  
                            </div>
                            <!-- end carousal item -->
							<?php endwhile; ?>
							<?php endif; ?>
                                                           
                        </div>
                    </div>
                </div>
                <!-- end carousal -->
            </div>
        </div>
    </div>
</section>
<!-- end section -->            