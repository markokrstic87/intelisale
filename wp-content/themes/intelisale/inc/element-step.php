<!-- start section -->
<section class="bg-solitude-blue big-section" id="down-section">
    <div class="container">
        <div class="row align-items-center justify-content-center text-center text-lg-start element-head" data-anime='{ "el": "childs", "translateX": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 100, "easing": "easeOutQuad" }'>
            <div class="col-6 md-mb-50px xs-mb-30px">
                <?php $tagline = get_sub_field('element_tagline'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                <?php } ?>
                <div class="fw-600 text-dark-gray ls-minus-2px mb-0"><?php the_sub_field('element_title'); ?></div>
                <?php $text = get_sub_field('element_podnaslov'); ?>
                <?php if($text) { ?>
                <p class="lg-w-100 text-dark-gray"><?php echo $text; ?></p>
                <?php } ?>
            </div>
           
            <div class="col-6 last-paragraph-no-margin text-sm-end">
                <?php $elemLink = get_sub_field('elem_url'); ?>
                <?php if($elemLink) { ?>
                <a href="<?php echo $elemLink; ?>" class="btn btn-large btn-dark-gray btn-hover-animation-switch btn-round-edge btn-box-shadow me-30px no-margin">
                    <span> 
                        <span class="btn-text"><?php the_sub_field('elem_url_text'); ?></span>
                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                    </span>
                </a>
                <?php } ?>
                <?php $elemLink1 = get_sub_field('elem_url1'); ?>
                <?php if($elemLink1) { ?>
                <a href="<?php echo $elemLink1; ?>" class="btn btn-link btn-hover-animation-switch btn-extra-large text-dark-gray fw-600 p-0">
                    <span> 
                        <span class="btn-text"><?php the_sub_field('elem_url_text1'); ?></span>
                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                    </span>
                </a>
                <?php } ?>
            </div>
        </div>
        <div class="row row-cols-1 row-cols-lg-4 row-cols-sm-2 mt-6 md-mt-50px row-element" data-anime='{ "el": "childs", "translateX": [-50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 100, "easing": "easeOutQuad" }'>
            <?php if( have_rows('element_repeater') ): ?>
            <?php while( have_rows('element_repeater') ): the_row(); ?>
            <!-- start process step item -->
            <div class="col text-center process-step-style-02 hover-box last-paragraph-no-margin md-mb-50px">
                <?php $elementImg = get_sub_field('element_image') ?>
                <img src="<?php echo $elementImg; ?>" class=" mb-20px">
                <span class="d-block text-dark-gray mb-5px fs-20 fw-600"><?php the_sub_field('element_title2'); ?></span>
                <p class="d-inline-block w-70 lg-w-85"><?php the_sub_field('element_text2'); ?></p>
            </div>
            <!-- end process step item -->
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- end section -->