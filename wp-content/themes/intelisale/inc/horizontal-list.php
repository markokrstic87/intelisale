 <!-- start section -->
<section class="overflow-hidden big-section">
    <div class="container"> 
         <div class="row mb-3 justify-content-center">
            <div class="col-lg-6 text-center">
                <?php $tagline = get_sub_field('horizontal_list_tagline'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                <?php } ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('horizontal_list_naslov'); ?></div>
                <?php $text = get_sub_field('horizontal_list_podnaslov'); ?>
                <?php if($text) { ?>
                <p class="lg-w-100 text-dark-gray"><?php echo $text; ?></p>
                <?php } ?>
            </div>
        </div>
        <div class="row">
            <div class="col-12" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>

                <?php if( have_rows('horizontal_list_repeater') ): ?>
                <?php while( have_rows('horizontal_list_repeater') ): the_row(); ?>
                <div class="row g-0 align-items-center text-center text-sm-start">
                    <div class="col-12">
                        <div class="separator-line-5px w-100 bg-medium-gray opacity-3 bg-sliding-line"></div>
                    </div>
                    <div class="col-sm-1 text-center xs-mt-20px">
                        <span class="text-dark-gray fs-16 ls-minus-1px fw-600"><?php the_sub_field('h_l_number'); ?></span>
                    </div>
                    <div class="col-sm-3 offset-sm-1"> 
                        <span class="fw-600 text-dark-gray fs-22 ls-minus-05px"><?php the_sub_field('h_l_title'); ?></span>
                    </div>
                    <div class="col-sm-7 p-35px sm-p-25px xs-p-20px xs-pt-10px last-paragraph-no-margin">
                        <p class="w-95 sm-w-100"><?php the_sub_field('h_l_text'); ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<!-- end section -->