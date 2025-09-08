<!-- start section -->
<section  id="accordion-section" class="overflow-hidden" style="padding-top: <?php the_sub_field('accordion_padding'); ?>px; padding-bottom: <?php the_sub_field('accordion_padding1'); ?>px">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-xl-7 col-lg-6 text-center md-mb-50px sm-mb-30px" data-anime='{ "el": "childs", "opacity": [0, 1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <div class="position-relative pe-50px lg-pe-0 outside-box-left-10 md-outside-box-left-0 atropos" data-atropos>
                    <div class="atropos-scale">
                        <div class="atropos-rotate">
                            <div class="atropos-inner text-center w-100 overflow-visible">
                                <div data-atropos-offset="-5" class="position-absolute left-0px">
                                    <?php $iaImg = get_sub_field('ia_img'); ?>
                                    <img src="<?php echo $iaImg; ?>" alt="">
                                </div>
                                <?php $iaImg1 = get_sub_field('ia_img1'); ?>
                                <img data-atropos-offset="5" class="position-relative z-index-9" src="<?php echo $iaImg1; ?>" alt="">
                            </div> 
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5 col-lg-6 col-md-11 position-relative" data-anime='{ "el": "childs", "translateX": [30, 0], "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <?php $tagline = get_sub_field('ia_tagline'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-20px"><?php echo $tagline; ?></div>
                <?php } ?>
                 <div class="fw-700 alt-font text-dark-gray ls-minus-1px mb-50px sm-mb-30px"><?php the_sub_field('ia_title'); ?></div>
                 <?php $text = get_sub_field('ia_subhead'); ?>
                <?php if($text) { ?>
                <p class="lg-w-100"><?php echo $text; ?></p>
                <?php } ?>
                <div class="accordion accordion-style-04" id="accordion-style-04" data-active-icon="fa-angle-up" data-inactive-icon="fa-angle-down">
                    <?php if( have_rows('ia_repeater') ): ?>
                    <?php while( have_rows('ia_repeater') ): the_row(); ?>
                    <!-- start accordion item -->
                    <div class="accordion-item <?php the_sub_field('accordion_active'); ?>">
                        <div class="accordion-header position-relative">
                            <a href="#" data-bs-toggle="collapse" data-bs-target="#<?php the_sub_field('ia_target'); ?>" aria-expanded="true" data-bs-parent="#accordion-style-04">
                               <div class="accordion-title fs-18 position-relative pe-0 xs-lh-28px text-dark-gray fw-600 mb-0"><span><?php the_sub_field('ia_subtitle'); ?></span><i class="fa-solid fa-angle-down icon-small"></i></div>
                            </a>
                        </div>
                        <div id="<?php the_sub_field('ia_target'); ?>" class="accordion-collapse collapse <?php the_sub_field('ia_active'); ?>" data-bs-parent="#accordion-style-04">
                            <div class="accordion-body last-paragraph-no-margin">
                                <p><?php the_sub_field('ia_text'); ?></p>
                            </div>
                        </div>
                    </div>
                    <!-- end accordion item -->
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <?php $iaLink = get_sub_field('ia_link'); ?>
                <?php if($iaLink) { ?>
                <a href="<?php echo $iaLink; ?>" class="btn btn-extra-large btn-dark-gray btn-box-shadow btn-round-edge btn-switch-text mt-30px">
                    <span>
                        <span class="btn-double-text" data-text="<?php the_sub_field('ia_link_text'); ?>"><?php the_sub_field('ia_link_text'); ?></span>
                        <span><i class="fa-solid fa-arrow-right"></i></span>
                    </span>
                </a>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
<!-- end section -->