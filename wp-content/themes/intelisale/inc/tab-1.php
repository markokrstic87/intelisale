<!-- start section -->
<section class="p-0 position-relative">
    <img src="<?php echo bloginfo('template_url'); ?>/images/demo-data-analysis-bg-08.png" class="position-absolute top-50px left-0px lg-w-50"  data-bottom-top="transform: translateY(150px)" data-top-bottom="transform: translateY(-150px)" alt=""/>
    <!-- start marquees -->
    <div class="w-100 overflow-hidden d-block position-absolute top-minus-80px sm-top-minus-50px">
        <div class="alt-font fw-600 fs-225 ls-minus-7px text-gradient-orange-sky-blue text-nowrap opacity-3 text-center" data-bottom-top="transform: translate3d(100px, 0px, 0px);" data-top-bottom="transform: translate3d(-100px, 0px, 0px);"><?php the_sub_field('marquees_text'); ?></div> 
    </div>
    <!-- end marquees -->
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-5 col-lg-6 animation-float text-center text-lg-start" data-anime='{ "translate": [0, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <?php $tab1img = get_sub_field('tab_1_img'); ?>
                <img src="<?php echo $tab1img; ?>" class="md-w-70 sm-w-100" data-bottom-top="transform: translateY(-50px)" data-top-bottom="transform: translateY(50px)" alt="">
            </div>
            <div class="col-xl-7 col-lg-6" data-anime='{ "translate": [0, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <?php $tagline = get_sub_field('tab_1_tagline'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-20px"><?php echo $tagline; ?></div>
                <?php } ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px mb-50px sm-mb-35px"><?php the_sub_field('tab_1_title'); ?></div> 
                <div class="accordion pricing-table-style-04 mb-50px" id="accordion-style-01" data-active-icon="fa-angle-up" data-inactive-icon="fa-angle-down">
                    <?php if( have_rows('tab1_repeater') ): ?>
                    <?php while( have_rows('tab1_repeater') ): the_row(); ?>
                    <!-- start accordion item -->
                    <div class="accordion-item bg-white <?php the_sub_field('tab1_active'); ?> box-shadow-quadruple-large mb-25px">
                        <div class="accordion-header">
                            <a href="#" data-bs-toggle="collapse" data-bs-target="#<?php the_sub_field('tab1_target'); ?>" aria-expanded="true" data-bs-parent="#accordion-style-01"> 
                                <div class="accordion-title position-relative d-flex align-items-center pe-20px mb-0 text-dark-gray fw-600 fs-20 alt-font ls-05px"><?php the_sub_field('tab_1_subtitle'); ?><span class="icon-round bg-extra-medium-gray text-dark-gray w-25px h-25px"><i class="fa-solid fa-angle-up"></i></span></div>
                            </a>
                        </div>
                        <div id="<?php the_sub_field('tab1_target'); ?>" class="accordion-collapse collapse <?php the_sub_field('tab1_active2'); ?>" data-bs-parent="#accordion-style-01">
                            <div class="accordion-body last-paragraph-no-margin">
                                <p class="opacity-4 alt-font ls-05px w-80 xl-w-90"><?php the_sub_field('tab1_text'); ?></p>
                                <div class="d-sm-flex align-items-end mt-25px">
                                    <?php $tab1Logo = get_sub_field('tab1_logo'); ?>
                                    <img class="lg-w-120px" src="<?php echo $tab1Logo; ?>" alt="">
                                    <?php ?>
                                    <?php $tab1Link = get_sub_field('tab1_link'); ?>
                                    <a href="<?php echo $tab1Link; ?>" class="btn btn-transparent-white-light btn-round-edge btn-small border-1 ms-auto fw-500"><?php the_sub_field('tab1_link_text'); ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end accordion item -->
                    <?php endwhile; ?>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </div> 
</section>
<!-- end section -->