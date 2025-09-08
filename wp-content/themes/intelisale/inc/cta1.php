<!-- start section -->
<section class="big-section position-relative">
    <div id="particles-style-01" class="h-100 position-absolute left-0px top-0 w-100 z-index-minus-1" data-particle="true" data-particle-options='{"particles": {"number": {"value": 25,"density": {"enable": true,"value_area": 2000}},"color": {"value": ["#ffc700", "#232323"]},"shape": {"type": "circle","stroke":{"width":0,"color":"#000000"}},"opacity": {"value": 1,"random": false,"anim": {"enable": false,"speed": 1,"sync": false}},"size": {"value": 8,"random": true,"anim": {"enable": false,"sync": true}},"line_linked":{"enable":false,"distance":0,"color":"#ffffff","opacity":0.4,"width":1},"move": {"enable": true,"speed":1,"direction": "right","random": false,"straight": false}},"interactivity": {"detect_on": "canvas","events": {"onhover": {"enable": false,"mode": "repulse"},"onclick": {"enable": false,"mode": "push"},"resize": true}},"retina_detect": false}'></div> 
    <div class="container position-relative">
       <!-- <div class="position-absolute bottom-150px lg-bottom-50px z-index-minus-2 d-none d-lg-block"><img src="<?php echo bloginfo('template_url'); ?>/images/demo-ebook-shape-02.webp" data-bottom-top="transform: rotate(10deg) translateX(50px)" data-top-bottom="transform:rotate(-10deg) translateX(-50px)" alt=""/></div>
        <div class="position-absolute top-minus-150px right-50px z-index-minus-2 d-none d-lg-block"><img src="<?php echo bloginfo('template_url'); ?>/images/demo-ebook-shape-03.webp" data-bottom-top="transform: rotate(20deg) translateY(50px)" data-top-bottom="transform:rotate(-20deg) translateY(-50px)" alt=""/></div>-->
        <div class="row justify-content-center">
            <div class="col-12 col-xl-8 text-center mb-3">
                 <?php $tagline = get_sub_field('cta1_tagline'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                <?php } ?>
                <div class="text-dark-gray fw-600 ls-minus-2px mb-0px"><?php the_sub_field('cta1_title'); ?></div>
                <?php $text = get_sub_field('cta1_text'); ?>
                <?php if($text) { ?>
                <p class="w-95 lg-w-100 mb-40px"><?php echo $text; ?></p>
                <?php } ?>
                <?php $ctaLink1 = get_sub_field('cta_link_1'); ?>
                <a href="<?php echo $ctaLink1; ?>" class="btn btn-large btn-dark-gray btn-hover-animation-switch btn-round-edge btn-box-shadow me-30px">
                    <span> 
                        <span class="btn-text"><?php the_sub_field('cta_link_1_text'); ?></span>
                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                    </span>
                </a>
                <?php $ctaLink2 = get_sub_field('cta_link_2'); ?>
                <?php if($ctaLink2) { ?>
                <a href="<?php echo $ctaLink2; ?>" class="btn btn-link btn-hover-animation-switch btn-extra-large text-dark-gray fw-600 p-0">
                    <span> 
                        <span class="btn-text"><?php the_sub_field('cta_link_2_text'); ?></span>
                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                    </span>
                </a>
                <?php } ?>
            </div>                    
        </div>
    </div>
</section>
<!-- end section -->