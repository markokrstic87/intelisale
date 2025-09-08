<!-- start section -->
<section class="pt-0 pb-0 overlap-height position-relative overflow-hidden"> 
    <div class="container overlap-gap-section">
        <div class="row align-items-center justify-content-md-center">
            <div class="col-lg-6 col-md-10 position-relative md-mb-50px sm-mb-40px"> 
                <figure class="position-relative m-0 text-center" data-anime='{ "effect": "slide", "color": "#fff2ef", "direction":"lr", "easing": "easeOutQuad", "delay":50}'>
                    <?php $icImage = get_sub_field('ic_image'); ?>
                    <img src="<?php echo $icImage; ?>" alt="">
                    <figcaption class="position-absolute bottom-90px left-0px" data-anime='{ "translateY": [-50, 0], "opacity": [0,1], "duration": 800, "delay": 1000, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <?php $icImage1 = get_sub_field('ic_image1'); ?>
                        <img src="<?php echo $icImage1; ?>" class="animation-float box-shadow-quadruple-large border-radius-6px" alt="">
                    </figcaption>
                </figure>
            </div>
            <div class="col-lg-5 offset-lg-1 col-md-12" data-anime='{ "el": "childs", "translateX": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'> 
               <?php $tagline = get_sub_field('ic_tagline'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                <?php } ?>
                <?php $getString = get_sub_field('ic_string'); ?>
                <h3 class="fw-700 text-dark-gray ls-minus-1px fancy-text-style-4"><?php the_sub_field('ic_title'); ?> 
                <?php if($getString) { ?>
                <span data-fancy-text='{ "effect": "rubber-band", "direction": "left", "string": [<?php echo $getString; ?>] }'></span>
                <?php } ?>
                </h3>
                <?php $text = get_sub_field('ic_subhead'); ?>
                <?php if($text) { ?>
                <p class="w-95 lg-w-100"><?php echo $text; ?></p>
                <?php } ?>
                <div class="row mb-9">
                     <?php if( have_rows('ic_repeater') ): ?>
                    <?php while( have_rows('ic_repeater') ): the_row(); ?>
                    <div class="col-12 icon-with-text-style-01 mb-30px">
                        <div class="feature-box feature-box-left-icon last-paragraph-no-margin">
                            <div class="feature-box-content">
                                <span class="d-inline-block text-dark-gray fw-600 mb-5px fs-18 ls-minus-05px"><?php the_sub_field('ic_subtitle'); ?></span>
                                <p class="w-80 lg-w-100"><?php the_sub_field('ic_text'); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div> 
                <?php $icLink = get_sub_field('ic_url'); ?>
                <?php if($icLink) { ?>
                <a href="<?php echo $icLink; ?>" class="btn btn-large btn-dark-gray btn-hover-animation-switch btn-round-edge btn-box-shadow me-30px">
                    <span> 
                        <span class="btn-text"><?php the_sub_field('ic_url_text'); ?></span>
                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                    </span>
                </a>
                 <?php } ?>
                <?php $icLink1 = get_sub_field('ic_url1'); ?>
                <?php if($icLink1) { ?>
                <a href="<?php echo $icLink1; ?>" class="btn btn-link btn-hover-animation-switch btn-extra-large text-dark-gray fw-600 p-0">
                    <span>
                        <span class="btn-text"><?php the_sub_field('ic_url_text1'); ?></span>
                        <span class="btn-icon"><i class="bi bi-caret-right-fill"></i></span>
                        <span class="btn-icon"><i class="bi bi-caret-right-fill"></i></span>
                    </span> 
                </a>
                 <?php } ?>
            </div> 
        </div>
    </div>
</section>
<!-- end section -->