 <!-- start section -->
<section id="slider-2" class="position-relative pt-0">
    <div class="container-fluid overflow-hidden">
        <div class="row">
            <div class="p-0 position-absolute left-0px top-100px text-end w-auto xs-w-150px" data-bottom-top="transform: translateY(-100px)" data-top-bottom="transform: translateY(100px)">
                <img src="<?php echo bloginfo('template_url'); ?>/images/demo-application-about-bg-left.png" alt="">
            </div>
        </div> 
    </div>
    <div class="container"> 
        <div class="row align-items-center justify-content-center position-relative z-index-1">
            <div class="col-5 sm-mb-40px text-center text-md-start">
                <div class="swiper slider-one-slide text-slider-style-01" data-slider-options='{ "slidesPerView": 1, "loop": true, "pagination": { "el": ".slider-one-slide-pagination", "clickable": true }, "autoplay": { "delay": 5000, "disableOnInteraction": false }, "navigation": { "nextEl": ".slider-one-slide-next-1", "prevEl": ".slider-one-slide-prev-1" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "effect": "slide" }'>
                    <div class="swiper-wrapper mb-20px lg-mb-10px">
                        <?php if( have_rows('slider2_repeater') ): ?>
                        <?php while( have_rows('slider2_repeater') ): the_row(); ?>
                        <!-- start text slider item -->
                        <div class="swiper-slide">
                            <?php $tagline = get_sub_field('slider2_tagline'); ?>
                            <?php if($tagline) { ?>
                            <div class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                            <?php } ?>
                            <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('slider2_title'); ?></div>
                            <?php $icon = get_sub_field('slider2_icon'); ?>
                            <?php if($icon) { ?>
                            <div class="pt-20px pb-20px mt-30px mb-15px icon-with-text-style-08">
                                <div class="feature-box feature-box-left-icon-middle d-inline-flex align-top">
                                    <div class="feature-box-icon me-10px">
                                        
                                        <img src="<?php echo $icon; ?>">
                                    </div>
                                    <div class="feature-box-content">
                                        <span class="fw-600 text-dark-gray d-block lh-26"><?php the_sub_field('slider2_subtitle'); ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                            <p class="md-w-90 md-w-100 mx-auto mx-md-0"><?php the_sub_field('slider2_text'); ?></p>
                            <p class="fs-13"><?php the_sub_field('slider2_text2'); ?></p>
                        </div>
                        <!-- end text slider item -->
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </div> 
                </div>
                <div class="d-flex justify-content-center justify-content-md-start">
                    <!-- start slider navigation -->
                    <div class="slider-one-slide-prev-1 icon-very-medium text-dark-gray swiper-button-prev slider-navigation-style-04 border border-1 border-color-extra-medium-gray bg-white"><i class="bi bi-arrow-left-short"></i></div>
                    <div class="slider-one-slide-next-1 icon-very-medium text-dark-gray swiper-button-next slider-navigation-style-04 border border-1 border-color-extra-medium-gray bg-white"><i class="bi bi-arrow-right-short"></i></div>
                    <!-- end slider navigation -->
                </div>
            </div>
            <div class="col-7 position-relative atropos" data-atropos>
                <div class="atropos-scale">
                    <div class="atropos-rotate">
                        <div class="atropos-inner text-center">
                            <div data-atropos-offset="-5" class="position-absolute left-80px lg-left-20px">
                                <?php $slider2Img1 = get_sub_field('slider2_img'); ?>
                                <img src="<?php echo $slider2Img1; ?>" alt="">
                            </div>
                            <?php $slider2Img2 = get_sub_field('slider2_img1'); ?>
                            <img data-atropos-offset="5" class="position-relative z-index-9 right-minus-50px lg-right-minus-20px xs-right-0px" src="<?php echo $slider2Img2; ?>" alt="">
                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid overflow-hidden">
        <div class="row">
            <div class="p-0 overlap-section position-absolute right-0px top-minus-100px text-end w-auto xs-w-180px" data-bottom-top="transform: translateY(100px)" data-top-bottom="transform: translateY(-100px)">
                <img src="<?php echo bloginfo('template_url'); ?>/images/demo-application-about-bg-right.png" alt="">
            </div>
        </div> 
    </div>
</section>
<!-- end section -->