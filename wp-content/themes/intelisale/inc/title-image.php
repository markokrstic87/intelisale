<!-- start section -->
<section class="pb-50 pt-0 position-relative">
    <img src="<?php echo bloginfo('template_url'); ?>/images/demo-data-analysis-bg-06.png" class="position-absolute top-20 left-0px" data-bottom-top="transform: translateY(150px)" data-top-bottom="transform: translateY(-150px)" alt=""/>
    <img src="<?php echo bloginfo('template_url'); ?>/images/demo-data-analysis-bg-07.png" class="position-absolute top-10 right-0px lg-w-30 lg-bottom-0px" data-bottom-top="transform: translateY(150px)" data-top-bottom="transform: translateY(-150px)" alt=""/>
    <div class="container">
        <div class="row justify-content-center mb-2" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
            <div class="col-xxl-6 col-xl-7 col-lg-8 col-md-9 text-center position-relative">
                <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php the_sub_field('title_image_tagline'); ?></div>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('title_image_title'); ?></div>
                <?php $text = get_sub_field('title_image_podnaslov'); ?>
                <?php if($text) { ?>
                <p class="w-95 lg-w-100"><?php echo $text; ?></p>
                <?php } ?>
            </div>
        </div>
        <div class="row justify-content-center mb-2" data-anime='{ "el": "childs", "perspective": [1200,1200], "translateY": [30, 0], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                 <div class="col-xl-12 col-lg-12 text-center md-mb-30px" data-anime='{ "translate": [0, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'> 
                   <?php $tiImg = get_sub_field('title_image_img'); ?>
                <img src="<?php echo $tiImg; ?>" class="position-relative md-w-70 sm-w-100" data-bottom-top="transform: translateY(-50px)" data-top-bottom="transform: translateY(50px)" alt="">
            </div>           
        </div>
    </div>
</section>
<!-- end section -->