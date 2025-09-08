<!-- start section -->
<section id="accordion-section" class="bg-gradient-very-ghost-white pb-0">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 position-relative text-center text-lg-start">
                <?php $timeline = get_sub_field('accordion_timeline'); ?>
                <?php if($timeline) { ?>
                <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-20px"><?php echo $timeline; ?></div>
                <?php } ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px w-50 mb-10px lg-w-100"><?php the_sub_field('accordion_title'); ?></div>
                <div class="row align-items-center g-0">
                    <div class="w-100 sm-mt-5px d-flex align-items-center justify-content-center justify-content-lg-start">
                        <?php $accImg1 = get_sub_field('accordion_image_1'); ?>
                        <img src="<?php echo $accImg1; ?>" alt="">
                        <span class="alt-font fw-500 lh-26 fs-18 position-relative text-start"><?php the_sub_field('accordion_text_1'); ?><span class="fw-700 text-dark-gray d-block"><?php the_sub_field('accordion_text_2'); ?></span></span>
                    </div>
                </div>
                <?php $accImg2 = get_sub_field('accordion_image_2'); ?>
                <img src="<?php echo $accImg2; ?>" class="position-absolute right-50px top-minus-180px animation-float xl-w-45 d-none d-lg-block" alt=""/>
            </div>
            <div class="col-lg-6">
                <div class="accordion accordion-style-02" id="accordion-style-02" data-active-icon="icon-feather-minus" data-inactive-icon="icon-feather-plus">

                    <?php if( have_rows('accordion_repeater') ): ?>
                    <?php while( have_rows('accordion_repeater') ): the_row(); ?>
                    <!-- start accordion item -->
                    <div class="accordion-item <?php the_sub_field('accordion_active'); ?>">
                        <div class="accordion-header border-bottom border-color-extra-medium-gray">
                            <a href="#" data-bs-toggle="collapse" data-bs-target="#<?php the_sub_field('accordion_target'); ?>" aria-expanded="false" data-bs-parent="#<?php the_sub_field('accordion_target'); ?>">
                                <div class="accordion-title mb-0 position-relative text-dark-gray">
                                    <i class="feather icon-feather-minus"></i><span class="fs-18 alt-font fw-600"><?php the_sub_field('accordion_subtitle'); ?></span>
                                </div>
                            </a>
                        </div>
                        <div id="<?php the_sub_field('accordion_target'); ?>" class="accordion-collapse collapse <?php the_sub_field('accordion_active2'); ?>" data-bs-parent="#<?php the_sub_field('accordion_target'); ?>">
                            <div class="accordion-body last-paragraph-no-margin border-bottom border-color-light-medium-gray">
                                <p><?php the_sub_field('accordion_text'); ?></p>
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