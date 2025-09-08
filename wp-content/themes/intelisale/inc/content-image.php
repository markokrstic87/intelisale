 <!-- start section -->  
<section class="background-position-center-top overflow-hidden pt-0" style="background-image: url('<?php echo bloginfo('template_url'); ?>/images/demo-seo-agency-vertical-line-bg.svg')">
    <div class="container position-relative">
        <div class="row align-items-center"> 
            <div class="col-xl-5 col-lg-6 md-mb-50px text-center text-lg-start" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'> 
                <?php $tagline = get_sub_field('ci_tagline'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-20px"><?php echo $tagline; ?></div>
                <?php } ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('ci_title'); ?></div>
                <?php $text = get_sub_field('ci_subhead'); ?>
                <?php if($text) { ?>
                <p class="w-95 lg-w-100"><?php echo $text; ?></p>
                <?php } ?>
                <?php if( have_rows('ci_repeater') ): ?>
                <?php while( have_rows('ci_repeater') ): the_row(); ?>
                <span class="d-inline-block alt-font fw-600 fs-20 text-dark-gray mb-5px"><?php the_sub_field('ci_subtitle'); ?></span>
                <p class="w-80 md-w-100"><?php the_sub_field('ci_text'); ?></p>
                <?php endwhile; ?>
                <?php endif; ?>
                <?php $ciLink = get_sub_field('ci_link'); ?>
                <?php if($ciLink) { ?>
                <a href="<?php echo $ciLink; ?>" class="btn btn-extra-large btn-dark-gray btn-hover-animation-switch btn-round-edge btn-box-shadow btn-icon-left me-25px" target="_blank">
                    <span> 
                        <span class="btn-text"><?php the_sub_field('ci_link_text'); ?></span>
                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    </span>
                </a>
                <?php } ?>
            </div>
            <div class="col-xl-6 offset-xl-1 col-lg-6 position-relative" data-anime='{ "el": "childs", "translateX": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'> 
                <div class="outside-box-right-25 md-me-0">
                    <?php $ciImg = get_sub_field('ci_img'); ?>
                    <img src="<?php echo $ciImg; ?>" alt="">
                </div>
            </div>
        </div> 
    </div>
</section>
<!-- end section -->  