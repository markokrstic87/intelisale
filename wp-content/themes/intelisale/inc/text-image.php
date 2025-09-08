  <!-- start section --> 
        <section id="<?php the_sub_field('text_image_section'); ?>" class="position-relative pb-0" style="padding-top: <?php the_sub_field('text_image_padding'); ?>px">
            <img src="<?php echo bloginfo('template_url'); ?>/images/demo-data-analysis-bg-08.png" class="position-absolute top-50px lg-top-120px left-0px lg-w-50" data-bottom-top="transform: translateY(150px)" data-top-bottom="transform: translateY(-150px)" alt=""/>
            <div class="container position-relative">
                <div class="row align-items-center mb-4 sm-mb-25px">
                    <div class="col-xl-5 col-lg-6 offset-xl-1" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                         <?php $tagline = get_sub_field('image_text_tagline2'); ?>
                         <?php if($tagline) { ?>
                        <div class="bg-base-color-new fw-600 lh-18 text-white text-uppercase pt-5px pb-5px ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-25px">
                            <?php echo $tagline; ?>
                        </div>
                        <?php } ?>
                        <div class="fw-700 alt-font text-dark-gray ls-minus-1px w-95"><?php the_sub_field('image_text_title2'); ?></div>
                        <?php $text = get_sub_field('image_text_text2'); ?>
                        <?php if($text) { ?>
                            <p><?php echo $text; ?></p>
                        <?php } ?>
                        <?php if( have_rows('it_repeater2') ): ?>
                        <?php while( have_rows('it_repeater2') ): the_row(); ?>
                        <div class="icon-with-text-style-08 mb-10px">
                            <div class="feature-box feature-box-left-icon-middle overflow-hidden">
                                <div class="feature-box-icon feature-box-icon-rounded w-40px h-40px bg-very-light-gray rounded-circle me-15px">
                                    <i class="fa-solid fa-check fs-14 text-dark-gray"></i> 
                                </div>
                                <div class="feature-box-content"> 
                                    <span class="text-dark-gray fw-500"><?php the_sub_field('it_list_data2'); ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php endif; ?>
                        
                         <div class="mt-35px">

                            <?php $itLink22 = get_sub_field('it_link22'); ?>
                            <?php if($itLink22) { ?>
                            <a href="<?php echo $itLink22; ?>" class="btn btn-large btn-dark-gray btn-hover-animation-switch btn-round-edge btn-box-shadow btn-icon-left me-30px"  target="_blank">
                                <span> 
                                    <span class="btn-text"><?php the_sub_field('it_url_text22'); ?></span>
                                    <span class="btn-icon"><i class="feather icon-feather-youtube"></i></span>
                                    <span class="btn-icon"><i class="feather icon-feather-youtube"></i></span>
                                </span>
                            </a>
                            <?php } ?>

                            <?php $itLink23 = get_sub_field('it_link_23'); ?>
                            <?php if($itLink23) { ?>
                            <a href="<?php echo $itLink23; ?>" class="btn btn-link btn-hover-animation-switch btn-extra-large text-dark-gray btn-icon-left align-middle p-0 xs-mt-20px xs-mb-20px">
                                <span>
                                    <span class="btn-text"><?php the_sub_field('it_link_23_text'); ?></span>
                                    <span class="btn-icon"><i class="feather icon-feather-briefcase"></i></span>
                                    <span class="btn-icon"><i class="feather icon-feather-briefcase"></i></span>
                                </span> 
                            </a>
                            <?php } ?>

                        </div>
                    </div> 
                    <div class="col-xl-6 col-lg-6 text-center text-lg-start md-mb-30px" data-anime='{ "translate": [0, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'> 
                        <?php $img = get_sub_field('text_img_1'); ?>
                        <?php if($img) { ?>
                            <img src="<?php echo $img; ?>" class="md-w-70 sm-w-100" data-bottom-top="transform: translateY(-50px)" data-top-bottom="transform: translateY(50px)" alt="">
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row position-relative">
                    <div class="col swiper text-cente" data-slider-options='{ "slidesPerView": "auto", "spaceBetween":0, "centeredSlides": true, "speed": 10000, "loop": true, "pagination": { "el": ".slider-four-slide-pagination-2", "clickable": false }, "allowTouchMove": false, "autoplay": { "delay":1, "disableOnInteraction": false }, "navigation": { "nextEl": ".slider-four-slide-next-2", "prevEl": ".slider-four-slide-prev-2" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "effect": "slide" }'>
                        <div class="swiper-wrapper swiper-width-auto pb-60px sm-pb-30px marquee-slide">
                            <?php if( have_rows('movement_repeater') ): ?>
                            <?php while( have_rows('movement_repeater') ): the_row(); ?>
                            <!-- start client item -->
                            <div class="swiper-slide">
                                <div class="fs-120 lh-120 alt-font text-outline text-outline-color-extra-medium-gray fw-700"><span class="w-20px h-20px border border-radius-100 border-2 border-color-extra-medium-gray d-inline-block align-middle ms-50px me-50px sm-ms-30px sm-me-30px"></span><?php the_sub_field('movement_data'); ?></div>
                            </div>
                            <!-- end client item --> 
                            <?php endwhile; ?>
                            <?php endif; ?>
                            
                        </div> 
                    </div>  
                </div> 
            </div>
        </section>
        <!-- end section -->