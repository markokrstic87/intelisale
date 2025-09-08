 <!-- start section -->
 <?php $heroBcg = get_sub_field('hero_inner_bcg_image'); ?>
<section class="p-0 cover-background full-screen ipad-top-space-margin md-h-auto position-relative md-pb-70px hero-inner-sekcija" style="background-color: <?php echo $heroBcg; ?>">
    <!--<div id="particles-style-01" class="h-100 position-absolute left-0px top-0 w-100" data-particle="true" data-particle-options='{"particles": {"number": {"value": 12,"density": {"enable": true,"value_area": 2000}},"color": {"value": ["#8f76f5", "#a65cef", "#c74ad2", "#e754a4", "#ff6472"]},"shape": {"type": "circle","stroke":{"width":0,"color":"#000000"}},"opacity": {"value": 0.3,"random": false,"anim": {"enable": false,"speed": 1,"sync": false}},"size": {"value": 8,"random": true,"anim": {"enable": false,"sync": true}},"line_linked":{"enable":false,"distance":0,"color":"#ffffff","opacity":0.4,"width":1},"move": {"enable": true,"speed":1,"direction": "right","random": false,"straight": false}},"interactivity": {"detect_on": "canvas","events": {"onhover": {"enable": false,"mode": "repulse"},"onclick": {"enable": false,"mode": "push"},"resize": true}},"retina_detect": false}'></div> -->
    <div class="container h-100 position-relative z-index-9">
        <div class="row align-items-center h-100 justify-content-center">
            <div class="col-lg-6 col-md-10 text-center position-relative md-mb-50px" data-anime='{ "el": "childs", "opacity": [0, 1], "translateY": [80, 0], "staggervalue": 200, "duration": 900, "easing": "easeOutCirc" }'> 
                    <div class="text-end w-100 ms-auto animation-float position-relative z-index-9">
                        <?php $heroImg1 = get_sub_field('hero_image'); ?>
                        <img src="<?php echo $heroImg1; ?>" alt="">
                    </div>
                <div class="position-absolute left-0px bottom-0px top-0px">
                     <?php $heroImg2 = get_sub_field('hero_image1'); ?>
                    <img src="<?php echo $heroImg2; ?>" class="border-radius-18px" alt="">
                </div>
            </div>
            <div class="col-xl-5 ps-0 md-ps-15px col-lg-6 col-md-9 position-relative text-center text-lg-start" data-anime='{ "el": "childs", "translateY": [50, 0], "perspective": [1200,1200], "scale": [1.1, 1], "rotateY": [50, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <div class="hero-inner-padding-left">
                    <?php $tagline = get_sub_field('hero_inner_tagline'); ?>
                    <?php if($tagline) { ?>
                    <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-20px"><?php echo $tagline; ?></div>
                    <?php } ?>
                    <div class="fw-700 alt-font text-dark-gray ls-minus-1px mb-50px sm-mb-30px"><?php the_sub_field('hero_inner_title'); ?></div>
                    <span class="fs-19 w-90 xs-w-100 d-block lh-32 mb-35px mx-auto mx-lg-0 text-dark-gray opacity-8"><?php the_sub_field('hero_inner_text'); ?></span>
                    
                       <?php $heroLink = get_sub_field('hero_inner_url'); ?>
                        <?php if($heroLink) { ?>
                        <a href="<?php echo $heroLink; ?>" class="btn btn-extra-large btn-dark-gray btn-hover-animation-switch btn-round-edge btn-box-shadow btn-icon-left mb-25px inner-link nav-link">
                            <span> 
                                <span class="btn-text"><?php the_sub_field('hero_inner_url_text'); ?></span>
                                <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                                <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                            </span>
                        </a>
                        <?php } ?>
                        <?php $heroLink2 = get_sub_field('hero_inner_link'); ?>
                        <?php if($heroLink2) { ?>
                        <a href="<?php echo $heroLink2; ?>" class="btn btn-extra-large btn-dark-gray btn-hover-animation-switch btn-round-edge btn-box-shadow btn-icon-left ms-35px">
                            <span>
                                <span class="btn-text"><?php the_sub_field('hero_inner_link_text'); ?></span>
                                <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                                <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                            </span> 
                        </a>
                        <?php } ?>
                </div>
            </div>  
        </div>
    </div>
    <!-- start marquees -->
    <div class="marquees-text fw-800 fs-250 md-fs-200 ls-minus-10px text-dark-gray text-nowrap position-absolute bottom-130px opacity-1 text-center"><?php the_sub_field('hero_inner_marquees'); ?></div> 
    <!-- end marquees -->
</section>
<!-- end section -->