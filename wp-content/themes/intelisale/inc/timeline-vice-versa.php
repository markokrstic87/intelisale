<!-- start section --> 
<section class="position-relative pt-0 overflow-hidden">
    <img src="<?php echo bloginfo('template_url'); ?>/images/demo-data-analysis-bg-06.png" class="position-absolute top-20 left-0px" data-bottom-top="transform: translateY(150px)" data-top-bottom="transform: translateY(-150px)" alt=""/>
  
    <div class="container position-relative">
        <div class="row align-items-center justify-content-center">
            
            <div class="col-xl-5 col-lg-6 offset-xl-1" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <?php $timelineTag1 = get_sub_field('timeline_tagline1'); ?>
                <?php if($timelineTag1) { ?>
                <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-25px"><?php echo $timelineTag1; ?></div>
                <?php } ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px mb-30px sm-mb-30px"><?php the_sub_field('timeline_title1'); ?></div>
                <?php $text = get_sub_field('timeline_subhead1'); ?>
                <?php if($text) { ?>
                <p class="w-95 lg-w-100"><?php echo $text; ?></p>
                <?php } ?>
                <div class="row row-cols-1" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 800, "staggervalue": 300, "easing": "easeOutQuad" }'>

                    <?php if( have_rows('timeline_repeater1') ): ?>
                    <?php while( have_rows('timeline_repeater1') ): the_row(); ?>
                    <!-- start process step item -->
                    <div class="col-12 process-step-style-05 position-relative hover-box">
                        <div class="process-step-item d-flex">
                            <div class="process-step-icon-wrap position-relative">
                                <div class="process-step-icon d-flex justify-content-center align-items-center mx-auto rounded-circle h-65px w-65px fs-16 bg-very-light-gray fw-700 alt-font position-relative">
                                    <span class="number position-relative z-index-1 text-dark-gray"><?php the_sub_field('timeline_number1'); ?></span>
                                    <div class="box-overlay bg-dark-gray rounded-circle"></div>
                                </div> 
                                <span class="progress-step-separator bg-dark-gray opacity-1"></span>
                            </div>
                            <div class="process-content ps-30px last-paragraph-no-margin mb-40px">
                                <span class="d-block fw-600 text-dark-gray mb-5px fs-19 alt-font"><?php the_sub_field('timeline_subtitle1'); ?></span>
                                <p class="w-100"><?php the_sub_field('timeline_text1'); ?></p>
                            </div>
                        </div> 
                    </div>
                    <!-- end process step item --> 
                    <?php endwhile; ?>
                    <?php endif; ?>

                </div> 
            </div>
            <div class="col-lg-6 text-center text-lg-start md-mb-30px">
                <?php $timelineImg1 = get_sub_field('timeline_image1'); ?>
                <img src="<?php echo $timelineImg1; ?>" class="md-w-70 sm-w-100" data-bottom-top="transform: translateY(-20px)" data-top-bottom="transform: translateY(20px)" alt="">
            </div>
        </div> 
    </div>
</section>
<!-- end section -->