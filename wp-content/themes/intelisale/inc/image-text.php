<!-- start section --> 
<section id="image-text" class="position-relative pb-0" style="padding-top: <?php the_sub_field('image_text_padding'); ?>px">
    <img src="<?php echo bloginfo('template_url'); ?>/images/demo-data-analysis-bg-08.png" class="position-absolute top-50px lg-top-120px left-0px lg-w-50" data-bottom-top="transform: translateY(150px)" data-top-bottom="transform: translateY(-150px)" alt=""/>
    <div class="container position-relative">
        <div class="row justify-content-center align-items-center mb-4 sm-mb-25px h-100">
            
            <div class="col-xl-7 col-lg-6 text-center text-lg-start md-mb-30px position-relative atropos" data-atropos>  
                <div class="atropos-scale">
                    <div class="atropos-rotate">
                        <div class="atropos-inner text-center w-100 overflow-visible">
                            <div data-atropos-offset="-5" class="position-relative">
                                <?php $img1 = get_sub_field('image_text_img_1'); ?>
                                <?php if($img1) { ?>
                                    <img src="<?php echo $img1; ?>" alt="">
                                <?php } ?>
                            </div>
                            <?php $img2 = get_sub_field('image_text_img_2'); ?>
                            <?php if($img2) { ?>
                                <img data-atropos-offset="5" class="position-absolute z-index-9" style="max-width:126%; top:-25px; left:-23px;" src="<?php echo $img2; ?>" alt="">
                            <?php } ?>
                        </div> 
                    </div>
                </div>   
                <figcaption class="position-absolute bottom-90px xs-bottom-50px right-0px transform-3d xs-w-80 z-index-9">
                    <?php $img3 = get_sub_field('image_text_img_3'); ?>
                     <?php if($img3) { ?>
                        <img src="<?php echo $img3; ?>" class="animation-float" alt="">
                    <?php } ?>
                </figcaption>
            </div>
			
            <div class="col-xl-4 col-lg-5 col-md-6 sm-mb-40px offset-xl-1" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-25px">
                    <?php $tagline = get_sub_field('image_text_tagline'); ?>
                    <?php if($tagline) { ?>
                        <?php echo $tagline; ?>
                    <?php } ?>
                    </div>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('image_text_title'); ?></div>
                <?php $text = get_sub_field('image_text_text'); ?>
                <?php if($text) { ?>
                    <p><?php echo $text; ?></p>
                <?php } ?>
                <?php if( have_rows('it_repeater') ): ?>
                <?php while( have_rows('it_repeater') ): the_row(); ?>
                <div class="icon-with-text-style-08 mb-10px">
                    <div class="feature-box feature-box-left-icon-middle overflow-hidden">
                        <div class="feature-box-icon feature-box-icon-rounded w-40px h-40px bg-very-light-gray rounded-circle me-15px">
                            <i class="fa-solid fa-check fs-14 text-dark-gray"></i> 
                        </div>
                        <div class="feature-box-content"> 
                            <span class="text-dark-gray fw-500"><?php the_sub_field('it_list_data'); ?></span>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php endif; ?>

                    <?php $itLink = get_sub_field('it_link'); ?>
                    <?php if($itLink) { ?>
                    <a href="<?php echo $itLink; ?>" class="btn btn-large btn-dark-gray btn-hover-animation-switch btn-round-edge btn-box-shadow btn-icon-left me-30px mt-35px"  target="_blank">
                        <span> 
                            <span class="btn-text"><?php the_sub_field('it_url_text'); ?></span>
                            <span class="btn-icon"><i class="feather icon-feather-youtube"></i></span>
                            <span class="btn-icon"><i class="feather icon-feather-youtube"></i></span>
                        </span>
                    </a>
                    <?php } ?>

                    <?php $itLink2 = get_sub_field('it_link_2'); ?>
                    <?php if($itLink2) { ?>
                    <a href="<?php echo $itLink2; ?>" class="btn btn-link btn-hover-animation-switch btn-extra-large text-dark-gray btn-icon-left align-middle p-0 xs-mt-20px xs-mb-20px">
                        <span>
                            <span class="btn-text"><?php the_sub_field('it_link_2_text'); ?></span>
                            <span class="btn-icon"><i class="feather icon-feather-briefcase"></i></span>
                            <span class="btn-icon"><i class="feather icon-feather-briefcase"></i></span>
                        </span> 
                    </a>
                    <?php } ?>

                
            </div> 
        </div>
    </div>

</section>
<!-- end section -->