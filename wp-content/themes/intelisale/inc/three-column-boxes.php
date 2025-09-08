<!-- start section -->
        <section id="three-column-boxes" class="position-relative pt-0 half-section overflow-hidden">
            <img src="<?php echo bloginfo('template_url'); ?>/images/demo-data-analysis-bg-06.png" class="position-absolute top-0px left-0px" data-bottom-top="transform: translateY(150px)" data-top-bottom="transform: translateY(-150px)" alt=""/>
            <img src="<?php echo bloginfo('template_url'); ?>/images/demo-data-analysis-bg-07.png" class="position-absolute top-10 right-0px" data-bottom-top="transform: translateY(150px)" data-top-bottom="transform: translateY(-150px)" alt=""/>
            <div class="container position-relative z-index-1"> 
                <div class="row row-cols-1 row-cols-lg-3 row-cols-md-2 justify-content-center mb-3" data-anime='{ "el": "childs", "translateX": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>

                    <?php if( have_rows('tcb_repeater') ): ?>
                    <?php while( have_rows('tcb_repeater') ): the_row(); ?>
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all mb-30px">
                        <?php $tcbLink = get_sub_field('tcb_link'); ?>
                        <a href="<?php echo $tcbLink; ?>">
                            <div class="feature-box <?php the_sub_field('tcb_bcg'); ?> text-start justify-content-start h-100 border-radius-6px p-16 lg-p-10">
                                <div class="feature-box-icon mb-25px"> 
                                    <?php $tcbImg = get_sub_field('tcb_image'); ?>
                                    <img src="<?php echo $tcbImg; ?>" alt="">
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="d-inline-block text-dark-gray fw-600 fs-20 alt-font mb-5px"><?php the_sub_field('tcb_title'); ?></span>
                                    <p><?php the_sub_field('tcb_text'); ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- end features box item -->
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div> 
            </div>
        </section>
        <!-- end section -->