<!-- start section -->
<section id="two-column-boxes" class="pb-0 position-relative" style="padding-top: <?php the_sub_field('tcb_padding'); ?>px">
    <img src="<?php echo bloginfo('template_url'); ?>/images/demo-data-analysis-bg-06.png" class="position-absolute top-20 left-0px" data-bottom-top="transform: translateY(150px)" data-top-bottom="transform: translateY(-150px)" alt=""/>
    <img src="<?php echo bloginfo('template_url'); ?>/images/demo-data-analysis-bg-07.png" class="position-absolute top-10 right-0px lg-w-30 lg-bottom-0px" data-bottom-top="transform: translateY(150px)" data-top-bottom="transform: translateY(-150px)" alt=""/>
    <div class="container">
        <div class="row justify-content-center mb-2 position-relative" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
            <div class="col-xxl-6 col-xl-7 col-lg-8 col-md-9 text-center">
                <?php $tagline = get_sub_field('ttc_tagline'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                <?php } ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('ttc_title_1'); ?></div>
                <?php $text = get_sub_field('ttc_title_1_podnaslov'); ?>
                <?php if($text) { ?>
                <p class="w-95 lg-w-100"><?php echo $text; ?></p>
                <?php } ?>
            </div>
        </div>
        <div class="row ttc-row justify-content-center mb-2" data-anime='{ "el": "childs", "perspective": [1200,1200], "translateY": [30, 0], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>

            <?php if( have_rows('ttc_repeater') ): ?>
            <?php while( have_rows('ttc_repeater') ): the_row(); ?>
            <!-- start features box item -->
            <div class="col-<?php the_sub_field('ttc_width'); ?> icon-with-text-style-02 transition-inner-all mb-30px d-flex">
                <div class="feature-box feature-box-left-icon text-start <?php the_sub_field('ttc_bcg_color'); ?> border-radius-4px ps-10 pe-10 pt-8 pb-8 overflow-hidden last-paragraph-no-margin xs-pe-5 xs-ps-5 w-100">
                    <div class="feature-box-icon">
                        <?php $ttcIcon = get_sub_field('ttc_icon'); ?>
                        <img src="<?php echo $ttcIcon; ?>" alt=""/>
                    </div>
                    <div class="feature-box-content">
                        <span class="d-inline-block alt-font text-dark-gray fs-20 fw-600 mb-5px"><?php the_sub_field('ttc_subtitle'); ?></span>
                        <p class="xl-w-100"><?php the_sub_field('ttc_text'); ?></p>
                    </div>
                </div>  
            </div>
            <!-- end features box item -->      
            <?php endwhile; ?>
            <?php endif; ?>
                  
        </div>
        <?php $ttcT2 = get_sub_field('ttc_text_2'); ?>
        <?php if($ttcT2) { ?>
        <div class="row justify-content-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
            <div class="col-auto text-center">
                <div class="d-inline-block">
                    <?php $ttcI2 = get_sub_field('ttc_img_2'); ?>
                    <img src="<?php echo $ttcI2; ?>" alt="">
                </div>
                <div class="d-inline-block text-dark-gray fs-22 alt-font fw-500"><?php echo $ttcT2; ?></div>
            </div>
        </div>
        <?php } ?>
    </div>
</section>
<!-- end section -->