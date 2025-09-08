<?php get_header(); ?>

 <!-- start section -->
<section class="small-screen ipad-top-space-margin sm-mb-50px bg-solitude-blue studije-slucaja-hero" data-parallax-background-ratio="0.5"></section>
<!-- end section -->
<!-- start section -->
<section class="p-0">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 overlap-section text-center">
                <div class="p-10 box-shadow-extra-large border-radius-4px bg-white text-center">
                    <?php $tagline = get_field('karijera_tagline'); ?>
                    <?php if($tagline) { ?>
                    <div class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                    <?php } ?>
                    <h3 class="alt-font text-dark-gray fw-600 ls-minus-1px mb-15px"><?php the_title(); ?></h3>
                    <div class="lg-20px mb-30px">
                        <?php $text = get_field('karijera_text2'); ?>
                        <?php if($text) { ?>
                        <p class="w-95 lg-w-100"><?php echo $text; ?></p>
                        <?php } ?>
                    </div>
                    
                    <a href="#modal-popup3" class="btn btn-large btn-dark-gray popup-with-move-anim btn-hover-animation-switch btn-round-edge btn-box-shadow me-30px no-margin-2">
                        <span> 
                            <span class="btn-text"><?php the_field('kar_url_text'); ?></span>
                            <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                            <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                        </span>
                    </a>
                    <?php $karLink1 = get_field('kar_url1'); ?>
                    <?php if($karLink1) { ?>
                    <a href="<?php echo $karLink1; ?>" class="btn btn-link btn-hover-animation-switch btn-extra-large text-dark-gray fw-600 p-0">
                        <span>
                            <span class="btn-text"><?php the_field('kar_url_text1'); ?></span>
                            <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                            <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                        </span> 
                    </a>
                     <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end section -->

<?php get_template_part("builder"); ?>


<?php get_footer(); ?>