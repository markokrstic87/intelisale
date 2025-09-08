<!-- start section -->
<section class="pb-0 pt-0">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 md-mb-20px sm-mb-0" data-anime='{ "el": "childs", "translateY": [15, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'> 
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px w-95"><?php the_sub_field('tf_title'); ?></div>
                 <?php $text = get_sub_field('tf_subhead'); ?>
                <?php if($text) { ?>
                <p class="lg-w-100"><?php echo $text; ?></p>
                <?php } ?>
            </div>
            <div class="col-lg-7" data-anime='{ "el": "childs", "translateY": [15, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <?php if( have_rows('tf_repeater') ): ?>
                <?php while( have_rows('tf_repeater') ): the_row(); ?>
                <div class="row">
                    <div class="col-md-5">
                        <div class="d-inline-block text-dark-gray fw-600 fs-20 alt-font mb-5px"><?php the_sub_field('tf_subtitle'); ?></div>
                    </div>
                    <div class="col-md-7 last-paragraph-no-margin">
                        <p><?php the_sub_field('tf_text'); ?></p>
                    </div>
                </div>
                <div class="separator-line-1px border-bottom border-color-extra-medium-gray mt-35px mb-35px"></div>
                <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<!-- end section -->