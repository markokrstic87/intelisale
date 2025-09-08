<?php 

/* 

Template Name: Studije slucaja

*/

get_header(); ?>


<!-- start section -->
<section class="big-section bg-gradient-very-light-gray pb-0 pt-12 studije-slucaja-section">
    <div class="container">

        <div class="row align-items-end justify-content-center mb-5 md-mb-40px text-center text-md-start">    

            <div class="col-xl-5 col-lg-6 col-md-10 md-mb-20px text-center text-lg-start" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
               <?php $tagline = get_field('studije_tagline'); ?>
                <?php if($tagline) { ?>
                <div class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                <?php } ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_field('studije_naslov'); ?></div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-10 offset-xl-1 text-center text-lg-start last-paragraph-no-margin">
                <p class="w-90 xl-w-100"><?php the_field('studije_text'); ?></p>
            </div>

        </div>

        <div class="row" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
             <?php 
                $args = array(
                        'post_type' => 'studije-slucaja',
                        'post_status' => 'publish',
                        'order' => 'DESC',
                        'posts_per_page' => -1
                    );
                $query = new WP_Query($args);
            ?>
            <?php if($query->have_posts()) : while($query->have_posts()) : $query->the_post();  ?>
            <!-- start features box item -->
            <div class="col-6 icon-with-text-style-02 transition-inner-all mb-30px case-study-item position-relative d-flex">
                <a class="position-absolute top-0px bottom-0px right-0px left-0px" href="<?php the_permalink(); ?>">
                <div class="feature-box feature-box-left-icon-middle text-start hover-box dark-hover bg-ghost-white border-radius-8px p-9 overflow-hidden last-paragraph-no-margin" style="width: 100%;">
                    <div class="feature-box-icon">
                        <?php 
                            $thumbnail_id = get_post_thumbnail_id();
                            $thumbnail_url = wp_get_attachment_image_src($thumbnail_id, 'thumbnail-size', true);
                        ?>
                        <a href="<?php the_permalink(); ?>"><img src="<?php echo $thumbnail_url[0]; ?>"></a>
                    </div>
                    <div class="feature-box-content">
                         <a href="<?php the_permalink(); ?>">
                            <span class="d-inline-block fs-20 text-dark-gray fw-500 mb-5px"><?php the_title(); ?></span>
                            <div class="text-dark-opacity"><?php the_excerpt(); ?></div>
                         </a>
                    </div>
                    <div class="feature-box-overlay bg-cornflower-blue"></div>
                </div> 
                </a> 
            </div>
            <!-- end features box item -->    
            <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php endif;?>
                    
        </div>
    </div>
</section>
<!-- end section -->


<?php get_footer(); ?>