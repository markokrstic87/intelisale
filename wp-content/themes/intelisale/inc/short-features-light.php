<!-- start section -->
<section class="bg-solitude-blue">
    <div class="container">
         <div class="row justify-content-center mb-5 sm-mb-30px">
            <div class="col-xl-10 col-lg-10 col-md-10 text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <?php $tagline = get_sub_field('short_tagline2'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                <?php } ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('short_main_title2'); ?></div>
                 <?php $text = get_sub_field('short_subtitle2'); ?>
                <?php if($text) { ?>
                <p class="lg-w-100 text-dark-gray"><?php echo $text; ?></p>
                <?php } ?>
            </div>
        </div>
        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-0" data-anime='{ "el": "childs", "translateY": [15, 0], "opacity": [0,1], "duration": 300, "delay":0, "staggervalue": 100, "easing": "easeOutQuad" }'>
            <?php if( have_rows('short_repeater2') ): ?>
            <?php while( have_rows('short_repeater2') ): the_row(); ?>
            <!-- start features box item -->
            <div class="col icon-with-text-style-04 transition-inner-all">
                <?php $link = get_sub_field('short_link2'); ?>
                <a href="<?php echo $link; ?>">
                    <div class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border border-1 border-color-transparent-white-light border-color-transparent-on-hover">
                        <div class="feature-box-icon feature-box-icon-2">
                            <?php $shortImg = get_sub_field('short_image2'); ?><img src="<?php echo $shortImg; ?>">
                        </div>
                        <?php $shTitle2 = get_sub_field('short_title2'); ?>
						<?php if($shTitle2) { ?>
                        <div class="feature-box-content mt-20px">
                            <span class="d-inline-block text-white fw-600 fs-14 lh-20 text-uppercase"><?php echo $shTitle2; ?></span> 
                        </div>
						<?php } ?> 
                        <div class="feature-box-overlay bg-base-color"></div>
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