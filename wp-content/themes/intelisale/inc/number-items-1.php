<!-- start section -->
<section class="position-relative overflow-hidden pb-4 pt-0">
    <img src="<?php echo bloginfo('template_url'); ?>/images/demo-data-analysis-bg-07.png" class="position-absolute top-minus-100px lg-top-0px right-0px lg-w-25" data-bottom-top="transform: translateY(150px)" data-top-bottom="transform: translateY(-150px)" alt=""/> 
   
    <div class="container position-relative">
       
        <div class="row justify-content-center mb-1" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
            <div class="col-lg-6 text-center position-relative">
                <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php the_sub_field('ni1_tagline'); ?></div>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('ni1_title'); ?></div>
                <?php $text = get_sub_field('ni1_podnaslov'); ?>
                <?php if($text) { ?>
                <p class="w-95 lg-w-100"><?php echo $text; ?></p>
                <?php } ?>
            </div>
        </div>
        <div class="row row-cols-1 row-cols-lg-4 row-cols-md-2 justify-content-center position-relative" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
            <?php if( have_rows('ni1_repeater') ): ?>
            <?php while( have_rows('ni1_repeater') ): the_row(); ?>
            <!-- start process step item -->
            <div class="col process-step-style-10 last-paragraph-no-margin ps-5 pe-5 pt-6 pb-6 position-relative lg-ps-4 lg-pe-4 lg-pt-8 sm-pt-60px">
                <div class="process-step-icon-box position-absolute top-0px left-20px xs-left-10px">
                    <div class="number d-inline-block fs-110 fw-700 text-gradient-orange-sky-blue"><?php the_sub_field('ni1_number'); ?></div>
                </div>
                <h6 class="alt-font fw-700 text-dark-gray mb-10px position-relative"><?php the_sub_field('ni1_subtitle'); ?></h6>
                <p class="w-85 xl-w-100"><?php the_sub_field('ni1_text'); ?></p>
            </div>
            <!-- end process step item --> 
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- end section -->