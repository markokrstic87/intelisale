<?php

/* 

Template Name: Contact

*/

get_header(); ?>


<!-- 
<?php $contactCover = get_field('contact_cover'); ?>
<section class="cover-background page-title-big-typography ipad-top-space-margin xs-py-0" style="background-image: url(<?php echo $contactCover; ?>)" data-anime='{ "opacity": [0, 1], "easing": "easeOutQuad" }'>
    <div class="container">
        <div class="row align-items-center extra-small-screen">
            <div class="col-9 col-lg-4 col-sm-6 position-relative page-title-extra-small" data-anime='{ "el": "childs", "opacity": [0, 1], "translateX": [-50, 0], "duration": 800, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
               <?php $tagline = get_field('contact_cover_tagline'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-20px"><?php echo $tagline; ?></div>
                <?php } ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px mb-50px sm-mb-35px"><?php the_field('contact_cover_title'); ?></div> 
            </div>
        </div>
    </div>
</section>
 -->

<!-- start section -->
<section class="overflow-hidden pt-12">
    <div class="container">
        <div class="row mb-7 sm-mb-45px"> 
            <div class="col-xxl-5 col-lg-6 md-mb-50px" data-anime='{ "el": "childs", "translateX": [-50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'> 
               <div class="bg-base-color-new tagline fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-20px"><?php the_field('contact_tagline'); ?></div>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px mb-50px sm-mb-35px"><?php the_field('contact_title'); ?></div> 
                <!-- start features box item -->
                <div class="icon-with-text-style-01 mb-10 md-mb-35px">
                    <div class="feature-box feature-box-left-icon last-paragraph-no-margin">
                        <div class="feature-box-icon me-25px">
                        	<?php $cImg1 = get_field('contact_icon1'); ?>
                            <img src="<?php echo $cImg1; ?>" alt="">
                        </div>
                        <div class="feature-box-content last-paragraph-no-margin">
                            <span class="d-block text-dark-gray fw-600 fs-18 ls-minus-05px mb-5px"><?php the_field('contact_subtitle1'); ?></span>
                            <p class="w-60 md-w-100"><?php the_field('contact_text1'); ?></p>
                            <?php $conLink = get_field('slider_link'); ?>
                                <a href="<?php echo $conLink; ?>" target="_blank" class="btn btn-medium btn-dark-gray btn-hover-animation-switch btn-round-edge btn-box-shadow mt-15px">
                                    <span> 
                                        <span class="btn-text"><?php the_field('google_maps'); ?></span>
                                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                                    </span>
                                </a>
                        </div>
                    </div>
                </div>
                <!-- end features box item -->
                <!-- start features box item 
                <div class="icon-with-text-style-01 mb-10 md-mb-35px">
                    <div class="feature-box feature-box-left-icon last-paragraph-no-margin">
                        <div class="feature-box-icon me-25px">
                        	<?php $cImg2 = get_field('contact_icon2'); ?>
                            <img src="<?php echo $cImg2; ?>" alt="">
                        </div>
                        <div class="feature-box-content">
                            <span class="d-block text-dark-gray fw-600 fs-18 ls-minus-05px mb-5px"><?php the_field('contact_subtitle2'); ?></span>
                            <div class="w-100 d-block">
                            	<?php $cTel = get_field('c_tel'); ?>
                                <span class="d-block"><span class="phone-show"><?php _e('Prikaži broj'); ?></span> <a class="phone-hide" href="tel:<?php echo $cTel; ?>"><?php echo $cTel; ?></a></span>
                            </div>
                        </div>
                    </div>
                </div>
                end features box item -->
                <!-- start features box item -->
                <div class="icon-with-text-style-01">
                    <div class="feature-box feature-box-left-icon last-paragraph-no-margin">
                        <div class="feature-box-icon me-25px">
                        	<?php $cImg3 = get_field('contact_icon3'); ?>
                            <img src="<?php echo $cImg3; ?>" alt="">
                        </div>
                        <div class="feature-box-content">
                            <span class="d-block text-dark-gray fw-600 fs-18 ls-minus-05px mb-5px"><?php the_field('contact_subtitle3'); ?></span>
                            <div class="w-100 d-block">
                            	<?php $cMail = get_field('c_mail'); ?>
                                <span class="email-show"><?php _e('Prikaži email'); ?></span>
                                <a class="email-hide" href="mailto:<?php echo $cMail; ?>"><?php echo $cMail; ?></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end features box item -->
            </div> 
            <div class="col-lg-6 offset-xxl-1" data-anime='{ "el": "childs", "translateX": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'> 
                <div class="contact-form-style-03 position-relative border-radius-10px bg-white p-14 lg-p-10 box-shadow-double-large overflow-hidden last-paragraph-no-margin">
                    <?php $getString = get_sub_field('contact_form_string'); ?>
                    <h2 class="fw-700 text-dark-gray mb-30px sm-mb-20px fancy-text-style-4 ls-minus-2px"><?php the_field('contact_form_title'); ?> 
                    <?php if($getString) { ?> 
                        <span data-fancy-text='{ "effect": "rotate", "string": [<?php echo $getString; ?>] }'></span> 
                        <?php } ?>
                    </h2> 

                    <?php the_field('contact_form'); ?>

                    <div class="position-absolute bottom-0px right-minus-30px fs-350 lh-100 fw-900 text-base-color">&lt;</div>
                </div>
            </div>
        </div> 

         <div class="row justify-content-center mb-50px mx-0">
            <div class="col-12 position-relative text-center bg-dark-gray p-40px border-radius-6px position-relative overflow-hidden lg-p-30px">
                <h5 class="alt-font d-block d-xl-inline-block align-middle text-white mb-0 fw-600 lg-me-0 lg-mb-20px"><?php the_field('cta2_title'); ?></h5>
                <p class="lg-w-100 text-white"><?php the_field('cta2_subtitle'); ?></p>
                <a href="#modal-popup3" class="btn btn-extra-large btn-round-edge popup-with-move-anim btn-white btn-box-shadow text-transform-none"><?php the_field('cta2_link_text'); ?>
                <span class="bg-white text-white"><i class="fa-solid fa-arrow-right text-dark-gray"></i></span></a>
                 <div class="bg-gradient-flamingo-amethyst-green h-6px w-100 position-absolute left-0px bottom-0px"></div>
                <!-- start modal pop-up -->
                <div id="modal-popup3" class="zoom-anim-dialog mfp-hide col-xl-6 col-lg-6 col-md-7 col-11 mx-auto bg-white text-center modal-popup-main pb-30px pt-70px ps-50px pe-50px">
                    <?php the_field('popup_form'); ?>
                </div> 
                <!-- end modal pop-up --> 
               
            </div>                    
        </div>

        <div class="row align-items-center justify-content-center">
            <div class="col-md-auto text-center text-md-end sm-mb-20px" data-anime='{ "translateX": [-50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
                <h6 class="text-dark-gray fw-600 mb-0 ls-minus-1px"><?php the_field('social_title'); ?> </h6>
            </div>
            <div class="col-2 d-none d-lg-inline-block" data-anime='{ "translateX": [0, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
                <span class="w-100 h-1px bg-dark-gray opacity-2 d-flex mx-auto"></span>
            </div>
            <div class="col-md-auto elements-social social-icon-style-04 text-center text-md-start ps-lg-0" data-anime='{ "translateX": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
                <ul class="large-icon dark mobile-icons">
                	<?php $fb = get_field('fb_link'); ?>
                    <li class="m-0"><a class="facebook" href="<?php echo $fb; ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i><span></span></a></li>
                    <?php $tw = get_field('tw_link'); ?>
                    <li class="m-0"><a class="twitter" href="<?php echo $tw; ?>" target="_blank"><i class="fa-brands fa-x-twitter"></i><span></span></a></li>
                    <?php $in = get_field('in_link'); ?>
                    <li class="m-0"><a class="instagram" href="<?php echo $in; ?>" target="_blank"><i class="fa-brands fa-instagram"></i><span></span></a></li>
                    <?php $li = get_field('li_link'); ?>
                    <li class="m-0"><a class="linkedin" href="<?php echo $li; ?>" target="_blank"><i class="fa-brands fa-linkedin-in"></i><span></span></a></li>
                    <?php $you = get_field('you_link'); ?>
                    <li class="m-0"><a class="youtube" href="<?php echo $you; ?>" target="_blank"><i class="fa-brands fa-youtube"></i><span></span></a></li>
                    <?php $job = get_field('joberty_link'); ?>
                    <li class="m-0"><a class="joberty" href="<?php echo $job; ?>" target="_blank"><img style="width: 27px;height: 24px;" src="<?php echo bloginfo('template_url'); ?>/images/joberty-icon.svg"></i><span></span></a></li>
                </ul>                  
            </div>
        </div>
    </div>
</section>
<!-- end section -->



<?php get_footer(); ?>