<!-- start section -->
<section id="number-2" class="position-relative half-section pt-0">
    <div class="container">
        <div class="row justify-content-center mb-1">
            <div class="col-lg-6 text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <?php $tagline = get_sub_field('ni2_tagline'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                <?php } ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('ni2_title'); ?></div>
                <?php $text = get_sub_field('ni2_main_text'); ?>
                <?php if($text) { ?>
                    <p class="w-95 lg-w-100"><?php echo $text; ?></p>
                <?php } ?>
            </div>
        </div>
        <div class="row row-cols-auto row-cols-xl-4 row-cols-sm-2 position-relative" data-anime='{ "el": "childs", "translateX": [50, 0], "opacity": [0,1], "duration": 600, "delay":100, "staggervalue": 150, "easing": "easeOutQuad" }'>

            <?php if( have_rows('ni2_repeater') ): ?>
            <?php while( have_rows('ni2_repeater') ): the_row(); ?>
            <!-- start features box item -->
            <div class="col align-self-start xs-mb-40px">
                <div class="feature-box text-start ps-30px pe-30px sm-ps-20px sm-pe-20px">
                    <div class="feature-box-icon position-absolute left-0px top-0px">
                        <h1 class="alt-font fs-110 text-outline text-outline-width-1px text-outline-color-dark-gray fw-800 ls-minus-1px opacity-2 mb-0"><?php the_sub_field('ni2_number'); ?></h1>
                    </div>
                    <div class="feature-box-content last-paragraph-no-margin pt-30 lg-pt-60px sm-pt-40px">
                        <span class="alt-font text-dark-gray fs-20 d-inline-block fw-600 mb-10px"><?php the_sub_field('ni2_subtitle'); ?></span>
                        <p><?php the_sub_field('ni2_text'); ?></p>
                    </div>
                </div>
            </div>
            <!-- end features box item -->
            <?php endwhile; ?>
            <?php endif; ?>

        </div>
    </div>
    <div class="container-fluid">
        <div class="row position-relative mt-3">
            <div class="col swiper swiper-width-auto text-cente" data-slider-options='{ "slidesPerView": "auto", "spaceBetween":0, "centeredSlides": true, "speed": 10000, "loop": true, "pagination": { "el": ".slider-four-slide-pagination-2", "clickable": false }, "allowTouchMove": false, "autoplay": { "delay":1, "disableOnInteraction": false }, "navigation": { "nextEl": ".slider-four-slide-next-2", "prevEl": ".slider-four-slide-prev-2" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "effect": "slide" }'>
                <div class="swiper-wrapper pb-20px marquee-slide">
                    <?php if( have_rows('ni2_repeater2') ): ?>
                    <?php while( have_rows('ni2_repeater2') ): the_row(); ?>
                    <!-- start client item -->
                    <div class="swiper-slide">
                        <div class="fs-120 lh-120 alt-font text-outline text-outline-color-extra-medium-gray fw-700"><span class="w-20px h-20px border border-radius-100 border-color-extra-medium-gray d-inline-block align-middle ms-50px me-50px sm-ms-30px sm-me-30px"></span><?php the_sub_field('ni2_text2'); ?></div>
                    </div>
                    <!-- end client item --> 
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div> 
            </div>  
        </div> 
    </div>
</section>
<!-- end section -->