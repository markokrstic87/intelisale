<?php get_header(); ?>

<!-- start section -->
<section class="small-screen ipad-top-space-margin sm-mb-50px bg-solitude-blue studije-slucaja-hero" data-parallax-background-ratio="0.5"></section>
<!-- end section -->
<!-- start section -->
<section class="p-0">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 overlap-section text-center">
                <div class="row p-10 box-shadow-extra-large align-items-center border-radius-4px bg-white studije-slucaja-head">
                    <div class="col-6">
                        <div class="text-lg-start">
                            <?php 
                                $categories = get_the_category();
                                if($categories){

                                foreach($categories as $category) { ?>
                                        <?php $link = get_term_link($category); ?>      
                                        <?php echo '<a class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-20px" href="'.$link.'">' . $category->name . '</a> '; ?>
                                <?php }

                            } ?>
                            <h2 class="alt-font text-dark-gray fw-600 ls-minus-1px mb-15px"><?php the_title(); ?></h2>
                            <div class="lg-20px sm-mb-0">
                               <?php $text = get_field('karijera_listing_podnaslov'); ?>
                                <?php if($text) { ?>
                                <p class="w-95 lg-w-100"><?php echo $text; ?></p>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 text-sm-end">
                        <?php 
                            $thumbnail_id = get_post_thumbnail_id();
                            $thumbnail_url = wp_get_attachment_image_src($thumbnail_id, 'thumbnail-size', true);
                        ?>
                        <img style="width: 250px;" src="<?php echo $thumbnail_url[0]; ?>">
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</section>
<!-- end section -->

<?php get_template_part("builder"); ?>

<?php get_footer(); ?>