<!-- start page title -->  
<section class="page-title-button-style ipad-top-space-margin big-section pb-0 cover-background overflow-hidden" style="padding-top: <?php the_sub_field('title_padding'); ?>px"> 
    <div class="container position-relative h-100"> 
        <div class="row align-items-center justify-content-center">
            <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 position-relative text-center page-title-extra-small" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                 <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-10px">
                    <?php $tagline = get_sub_field('title_tagline'); ?>
                    <?php if($tagline) { ?>
                        <?php echo $tagline; ?>
                    <?php } ?>
                </div>
                <?php $title = get_sub_field('title_title'); ?>
                <?php if($title) { ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px mb-0"><?php echo $title; ?></div>
                <?php } ?>
                <?php $text = get_sub_field('title_text'); ?>
                <?php if($text) { ?>
                <p class="w-95 lg-w-100"><?php echo $text; ?></p>
                <?php } ?>
            </div>
        </div>  
    </div>
</section>
<!-- end page title -->  