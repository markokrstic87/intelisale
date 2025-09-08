<!-- start section --> 
<section class="bg-solitude-blue two-column-list-section">
    <div class="container">
        <div class="row position-relative justify-content-center justify-content-lg-start">
            <?php if( have_rows('tcl_main_repeater') ): ?>
            <?php while( have_rows('tcl_main_repeater') ): the_row(); ?>
            <div class="col-6 md-ps-15px" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                 <?php $tagline = get_sub_field('tcl_tagline'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                <?php } ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('tcl_title'); ?></div>
                 <?php $text = get_sub_field('tcl_text'); ?>
                <?php if($text) { ?>
                <p class="w-85 sm-w-100 text-dark-gray"><?php echo $text; ?></p>
                <?php } ?>
                <ul class="p-0 list-style-01 fw-500 mb-40px">
                    <?php if( have_rows('tcl_repeater') ): ?>
                    <?php while( have_rows('tcl_repeater') ): the_row(); ?>
                    <?php $tclLink = get_sub_field('tcl_link'); ?>
                    <li class="border-color-transparent-dark-light pt-10px pb-10px text-dark-gray two-column-list"><a href="<?php echo $tclLink; ?>"><?php the_sub_field('tcl_data'); ?></a>
                        <span class="transition"><i class="fa-solid fa-arrow-right"></i></span>
                    </li>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>  
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- end section -->