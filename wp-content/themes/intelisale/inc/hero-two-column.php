<!-- start section -->
<section id="hero-two-column" class="bg-gradient-very-light-gray position-relative z-index-0 border-radius-6px lg-border-radius-0px overflow-hidden"> 
    <div class="container">
        <div class="row justify-content-center mb-3">
            <div class="col-xl-7 text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php the_sub_field('hero_column_tagline'); ?></div>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('hero_column_title'); ?></div>
                <?php $text = get_sub_field('hero_column_podnaslov'); ?>
                <?php if($text) { ?>
                <p class="w-95 lg-w-100"><?php echo $text; ?></p>
                <?php } ?>
            </div>
        </div>
        <div class="row g-4 justify-content-center transition-inner-all" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>

            <?php if( have_rows('hero_column_repeater') ): ?>
            <?php while( have_rows('hero_column_repeater') ): the_row(); ?>
            <!-- start interactive banner item -->
            <div class="col-6 interactive-banner-style-02 hover-box dark-hover md-mb-30px">
                <div class="h-100 text-center position-relative border-radius-6px box-shadow-quadruple-large overflow-hidden">
                    <figure class="m-0">
                        <?php $herocImg = get_sub_field('hero_column_image'); ?>
                            <img src="<?php echo $herocImg; ?>" alt="" />
                        <figcaption class="w-100 position-absolute bottom-0px bg-white">
                            <div class="position-relative z-index-2 p-40px pt-25px pb-15px border-bottom border-dark-opacity">
                                <!--<i class="features-icon line-icon-Archery-2 d-block icon-extra-large"></i>-->
                               <a class="fw-600 d-inline-block mb-5px text-dark-gray fs-20"><?php the_sub_field('hero_column_title2'); ?></a>
                                <p class="w-90 lg-w-100 fs-16 mx-auto mb-15px lg-mb-10px text-light-opacity"><?php the_sub_field('hero_column_text'); ?></p>
                            </div>
                            <?php $hercLink = get_sub_field('hero_column_link'); ?>
                            <?php if($hercLink) { ?>
                            <a href="<?php echo $hercLink; ?>" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase p-20px z-index-1 inner-link nav-link">
                                <span>
                                    <span class="btn-text"><?php the_sub_field('hero_column_text_link'); ?></span>
                                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                </span> 
                            </a>
                            <?php } ?>
                            <div class="box-overlay bg-base-color"></div>
                        </figcaption>
                    </figure>
                </div>
            </div>
            <!-- end interactive banner item -->
             <?php endwhile; ?>
            <?php endif; ?>
            
        </div>
        
    </div>
</section>
<!-- end section -->