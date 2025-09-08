<!-- start section -->
<section id="tab-2" class="background-position-center-top pt-0 md-pt-6 sm-pt-40px" style="background-image: url('<?php echo bloginfo('template_url'); ?>/images/demo-seo-agency-vertical-line-bg.svg')">
    <div class="container">
        <div class="row md-mb-10">
            <div class="col-12 tab-style-04">
                <!-- start tab navigation -->
                <ul class="nav nav-tabs border-0 justify-content-center fw-500 fs-19 mb-4 md-mb-6 sm-mb-5px alt-font">
                    <?php if( have_rows('tab2_repeater') ): ?>
                    <?php while( have_rows('tab2_repeater') ): the_row(); ?>
                        <li class="nav-item"><a data-bs-toggle="tab" href="#<?php the_sub_field('tab2_target'); ?>" class="nav-link <?php the_sub_field('tab2_active'); ?>"><?php the_sub_field('tab2_title'); ?><span class="tab-border bg-dark-gray"></span></a></li>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
                <!-- end tab navigation -->
                <div class="tab-content">
                    <?php if( have_rows('tab2_content_repeater') ): ?>
                    <?php while( have_rows('tab2_content_repeater') ): the_row(); ?>
                    <!-- start tab content -->
                    <div class="tab-pane fade in <?php the_sub_field('tab2_active2'); ?>" id="<?php the_sub_field('tab2_target2'); ?>">
                        <div class="row align-items-center justify-content-center">
                            <div class="col-lg-7 col-md-6 sm-mb-30px">
                                <?php $tab2Img = get_sub_field('tab2_image'); ?>
                                <img src="<?php echo $tab2Img; ?>" alt="">
                            </div>
                            <div class="col-lg-5 col-md-6 ps-8 lg-ps-3 sm-ps-15px text-center text-md-start">
                            <?php $tagline = get_sub_field('tab2_tagline'); ?>
                            <?php if($tagline) { ?>
                            <div class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                            <?php } ?>
                            <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('tab2_title2'); ?></div>
                                <p class="w-80 xl-w-90 md-w-100"><?php the_sub_field('tab2_text2'); ?></p>
                                <?php $tab2Link = get_sub_field('tab2_link'); ?>
                                 <?php if($tab2Link) { ?>
                                <a href="<?php echo $tab2Link; ?>" class="btn btn-link btn-hover-animation-switch btn-large text-dark-gray fw-700">
                                    <span>
                                        <span class="btn-text"><?php the_sub_field('tab2_link_text'); ?></span>
                                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                    </span> 
                                </a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <!-- end tab content -->
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end section -->