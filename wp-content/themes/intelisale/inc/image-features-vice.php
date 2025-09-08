 <!-- start section --> 
<section class="position-relative pt-4">
    <img src="<?php echo bloginfo('template_url'); ?>/images/demo-data-analysis-bg-06.png" class="position-absolute top-20 left-0px" data-bottom-top="transform: translateY(150px)" data-top-bottom="transform: translateY(-150px)" alt=""/>
    <div class="container position-relative">
        <div class="row align-items-center image-features-box">
            <div class="col-xl-5 col-lg-6 offset-xl-1" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <?php $tagline = get_sub_field('image_f_tagline1'); ?>
                <?php if($tagline) { ?>
                    <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-20px"><?php echo $tagline; ?></div>
                <?php } ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('image_f_title1'); ?></div>
                <?php $fetatText1 = get_sub_field('image_f_text1'); ?>
                <?php if($fetatText1) { ?>
                <p class="mb-35px"><?php echo $fetatText1; ?></p>
                <?php } ?>
                <?php $featSubtitle1 = get_sub_field('image_f_subtitle1'); ?>
                <?php if($featSubtitle1) { ?>
                <div class="feature-box feature-box-left-icon bg-chablis-red border-radius-4px w-95 xl-w-100 mb-35px ps-30px pe-30px pt-20px pb-20px">
                    <div class="feature-box-icon me-10px">
                        <?php $featIcon1 = get_sub_field('image_f_icon1'); ?>
                        <img src="<?php echo $featIcon1; ?>" alt="">
                    </div>
                    <div class="feature-box-content">
                        <span class="alt-font text-dark-gray fw-500 fs-18"><?php echo $featSubtitle1; ?></span>
                    </div>
                </div>
                <?php } ?>
                <div class="row align-items-center text-center text-sm-start">
                    <div class="col-sm-auto xs-mb-5px">
                        <h3 class="alt-font fw-600 text-dark-gray mb-0 d-inline-block align-middle me-10px lg-fs-32"><?php the_sub_field('image_f_text11') ?></h3>
                    </div>
                    <div class="col-sm border-start border-2 border-color-dark-gray ps-25px ms-10px xs-border-start-0 lg-ms-0 lg-ps-15px">
                        <p class="m-0 lh-24 text-dark-gray fw-500"><?php the_sub_field('image_f_text21') ?></p>
                    </div>
                    <div class="col-sm border-start border-2 border-color-dark-gray ps-25px ms-10px xs-border-start-0 lg-ms-0 lg-ps-15px">
                        <p class="m-0 lh-24 text-dark-gray fw-500"><?php the_sub_field('image_f_text31') ?></p>
                    </div>
                </div>
            </div> 
            <div class="col-lg-6 position-relative atropos md-mb-12" data-atropos>   
                <div class="atropos-scale">
                    <div class="atropos-rotate">
                        <div class="atropos-inner text-center overflow-visible">
                            <?php $featimg11 = get_sub_field('image_f_img1'); ?>
                            <div data-atropos-offset="-5" class="position-absolute left-0px right-0px lg-w-90 animation-zoom">
                                <img src="<?php echo $featimg11; ?>" alt="">
                            </div>
                             <?php $featimg21 = get_sub_field('image_f_im21'); ?>
                            <img data-atropos-offset="5" class="position-relative z-index-9" src="<?php echo $featimg21; ?>" alt="">
                        </div> 
                    </div>
                </div>  
            </div>
        </div> 
    </div>
</section>
<!-- end section -->