 <!-- start section -->
<section id="down-section" class="reference pt-0">
    <div class="container"> 
        <div class="row clients-style-04" data-anime='{"el": "childs", "translateY": [0, 0], "opacity": [0,1], "duration": 800, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
            <?php if( have_rows('reference_repeater') ): ?>
            <?php while( have_rows('reference_repeater') ): the_row(); ?>
            <!-- start client item -->
            <div class="col-<?php the_sub_field('reference_column'); ?> reference-border text-center border-color-light-medium-gray transition-inner-all pt-7 pb-7 ps-5 pe-5 sm-pt-12 sm-pb-12">
                <div class="client-box">
                    <?php $reLink = get_sub_field('re_url'); ?>
                     <?php $reImg = get_sub_field('re_img'); ?>
                    <a href="<?php echo $reLink; ?>" target="_blank"><img src="<?php echo $reImg; ?>" class="" alt="" /></a>
                </div>
            </div>
            <!-- end client item -->
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- end section -->