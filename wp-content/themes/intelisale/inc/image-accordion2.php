<!-- start section -->
<section  id="accordion-section" class="overflow-hidden" style="padding-top: <?php the_sub_field('accordion_padding2'); ?>px; padding-bottom: <?php the_sub_field('accordion_padding3'); ?>px">
    <div class="container">
		
        <div class="row justify-content-center align-items-center">
			
            <div class="col-xl-7 col-lg-6 text-center md-mb-50px sm-mb-30px" data-anime='{ "el": "childs", "opacity": [0, 1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <div class="position-relative pe-50px lg-pe-0 outside-box-left-10 md-outside-box-left-0 atropos" data-atropos>
                    <div class="atropos-scale">
                        <div class="atropos-rotate">
                            <div class="atropos-inner text-center w-100 overflow-visible">
                                <div data-atropos-offset="-5" class="position-absolute left-0px">
                                    <?php $iaImg11 = get_sub_field('ia_img11'); ?>
                                    <img src="<?php echo $iaImg11; ?>" alt="">
                                </div>
                                <?php $iaImg12 = get_sub_field('ia_img12'); ?>
                                <img data-atropos-offset="5" class="position-relative z-index-9" src="<?php echo $iaImg12; ?>" alt="">
                            </div> 
                        </div>
                    </div>
                </div>
            </div>
			
            <div class="col-xl-5 col-lg-6 col-md-11 position-relative" data-anime='{ "el": "childs", "translateX": [30, 0], "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <?php $tagline11 = get_sub_field('ia_tagline11'); ?>
                <?php if($tagline11) { ?>
                <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-20px"><?php echo $tagline11; ?></div>
                <?php } ?>
                 <div class="fw-700 alt-font text-dark-gray ls-minus-1px mb-50px sm-mb-30px"><?php the_sub_field('ia_title11'); ?></div>
                 <?php $text11 = get_sub_field('ia_subhead11'); ?>
                <?php if($text11) { ?>
                <p class="lg-w-100"><?php echo $text; ?></p>
                <?php } ?>
                <div class="accordion accordion-style-02" id="accordion-style-02" data-active-icon="fa-angle-up" data-inactive-icon="fa-angle-down">
                    <?php if( have_rows('ia_repeater11') ): ?>
                    <?php while( have_rows('ia_repeater11') ): the_row(); ?>
                    <!-- start accordion item -->
                    <div class="accordion-item <?php the_sub_field('accordion_active11'); ?>">
                        <div class="accordion-header position-relative">
                            <a href="#" data-bs-toggle="collapse" data-bs-target="#<?php the_sub_field('ia_target11'); ?>" aria-expanded="true" data-bs-parent="#accordion-style-02">
                               <div class="accordion-title fs-18 position-relative pe-0 xs-lh-28px text-dark-gray fw-600 mb-0"><span><?php the_sub_field('ia_subtitle11'); ?></span><i class="fa-solid fa-angle-down icon-small"></i></div>
                            </a>
                        </div>
                        <div id="<?php the_sub_field('ia_target11'); ?>" class="accordion-collapse collapse <?php the_sub_field('ia_active11'); ?>" data-bs-parent="#accordion-style-02">
                            <div class="accordion-body last-paragraph-no-margin">
                                <p><?php the_sub_field('ia_text11'); ?></p>
                            </div>
                        </div>
                    </div>
                    <!-- end accordion item -->
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <?php $iaLink = get_sub_field('ia_link11'); ?>
                <?php if($iaLink) { ?>
                <a href="<?php echo $iaLink; ?>" class="btn btn-extra-large btn-dark-gray btn-box-shadow btn-round-edge btn-switch-text mt-30px">
                    <span>
                        <span class="btn-double-text" data-text="<?php the_sub_field('ia_link_text11'); ?>"><?php the_sub_field('ia_link_text11'); ?></span>
                        <span><i class="fa-solid fa-arrow-right"></i></span>
                    </span>
                </a>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
<!-- end section -->