<!-- start section -->
<section class="background-position-center-top pt-4 md-pt-6 sm-pt-40px tab-3">
    <div class="container">
        <div class="row md-mb-10">
            <div class="col-12 tab-style-04">
                <!-- start tab navigation -->
                <ul class="nav nav-tabs border-0 justify-content-center fw-500 fs-19 mb-4 md-mb-6 sm-mb-5px alt-font">
                    <?php if( have_rows('tab3_repeater') ): ?>
                    <?php while( have_rows('tab3_repeater') ): the_row(); ?>
                        <li class="nav-item"><a data-bs-toggle="tab" href="#<?php the_sub_field('tab3_target'); ?>" class="nav-link <?php the_sub_field('tab3_active'); ?>"><?php the_sub_field('tab3_title'); ?><span class="tab-border bg-dark-gray"></span></a></li>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
                <!-- end tab navigation -->
                <div class="tab-content">
                    <?php if( have_rows('tab3_content_repeater') ): ?>
                    <?php while( have_rows('tab3_content_repeater') ): the_row(); ?>
                    <!-- start tab content -->
                    <div class="tab-pane fade in <?php the_sub_field('tab3_active2'); ?>" id="<?php the_sub_field('tab3_target2'); ?>">
                       <div class="row">
                        <?php if( have_rows('tab3_content_repeater2') ): ?>
                        <?php while( have_rows('tab3_content_repeater2') ): the_row(); ?>
                           <!-- start features box item -->
                            <div class="col-<?php the_sub_field('column_width'); ?> icon-with-text-style-01 mb-50px sm-mb-40px">
                                <div class="feature-box feature-box-left-icon last-paragraph-no-margin">
                                    <div class="feature-box-icon">
                                        <?php $elementImg1 = get_sub_field('tab3_image'); ?>
                                        <img src="<?php echo $elementImg1; ?>">
                                    </div>
                                    <div class="feature-box-content">
                                        <span class="d-inline-block text-dark-gray fw-600 mb-5px"><?php the_sub_field('tab3_title1'); ?></span>
                                        <p class="w-80 xl-w-90"><?php the_sub_field('tab3_text'); ?></p>
                                    </div>
                                </div>
                            </div>
                            <!-- end features box item -->
                            <?php endwhile; ?>
                            <?php endif; ?>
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