<!-- start section -->
<section class="big-section bg-solitude-blue">
    <div class="container">
        <div class="row justify-content-center mb-3">
            <div class="col-XL-7 col-lg-8 text-center">
               <?php $tagline = get_sub_field('element_icon_tagline'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                <?php } ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('element_icon_naslov'); ?></div>
                 <?php $text = get_sub_field('element_icon_podnaslov'); ?>
                <?php if($text) { ?>
                <p class="lg-w-100 text-dark-gray"><?php echo $text; ?></p>
                <?php } ?>
            </div>
        </div>
        <div class="row row-cols-1 row-cols-lg-3 row-cols-md-2 justify-content-center">
            <?php if( have_rows('element_icon_repeater') ): ?>
            <?php while( have_rows('element_icon_repeater') ): the_row(); ?>
            <!-- start features box item -->
            <div class="col icon-with-text-style-01 mb-50px sm-mb-40px">
                <div class="feature-box feature-box-left-icon last-paragraph-no-margin">
                    <div class="feature-box-icon">
                        <?php $elementImg1 = get_sub_field('element_icon_image'); ?>
                        <img src="<?php echo $elementImg1; ?>">
                    </div>
                    <div class="feature-box-content">
                        <span class="d-inline-block text-dark-gray fw-600 mb-5px"><?php the_sub_field('element_icon_title'); ?></span>
                        <p class="w-80 xl-w-90"><?php the_sub_field('element_icon_text'); ?></p>
                    </div>
                </div>
            </div>
            <!-- end features box item -->
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- end section -->