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
                    <?php 
                        $categories = get_the_category();
                        if($categories){

                        foreach($categories as $category) { ?>
                                <?php $link = get_term_link($category); ?>      
                                <?php echo '<a class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-20px" href="'.$link.'">' . $category->name . '</a> '; ?>
                        <?php }

                    } ?>
                    <h3 class="alt-font text-dark-gray fw-600 ls-minus-1px mb-15px"><?php the_title(); ?></h3>
                    <div class="lg-20px sm-mb-0">
                        <span><?php if ( have_posts() ) : ?>
                            <?php while ( have_posts() ) : the_post(); ?><?php the_author(); ?><?php endwhile; ?>
                            <?php endif; ?> | <?php echo the_time(' d.m.Y '); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end section -->

<!-- start section -->
<section class="pb-0 pt-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 dropcap-style-01" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
            <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <?php the_content(); ?>
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- end section -->

<!-- start section -->
<section class="bg-solitude-blue position-relative sm-pb-20px"> 
    <div class="container">
        <div class="row justify-content-center mb-1">
            <div class="col-lg-7 text-center">
                <span class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-20px" data-anime='{ "translateY": [30, 0], "opacity": [0,1], "delay": 500, "staggervalue": 100, "easing": "easeOutQuad" }'><?php _e('Možda vam se dopadne', 'Intelisale'); ?></span>
                <h3 class="alt-font text-dark-gray fw-600 ls-minus-1px" data-anime='{ "el": "lines", "translateY": [30, 0], "opacity": [0,1], "delay": 500, "staggervalue": 100, "easing": "easeOutQuad" }'><?php _e('Povezani blogovi', 'Intelisale'); ?></h3>
            </div>
        </div>
        <div class="row">
            <div class="col-12 px-0">
                <ul class="row single-post-row" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <?php 
                        $args = array(
                                'post_type' => 'post',
                                'post_status' => 'publish',
                                'order' => 'DESC',
                                'posts_per_page' => 8
                            );
                        $query = new WP_Query($args);
                    ?>
                    <?php if($query->have_posts()) : while($query->have_posts()) : $query->the_post();  ?>
                    <!-- start blog item -->
                    <li class="col-lg-3">
                        <div class="card bg-transparent border-0 h-100">
                           
                            <div class="card-body px-0 pb-30px pt-30px xs-pb-15px">
                                <span class="fs-13 text-uppercase mb-5px d-block">
                                      <?php 
                                        $categories = get_the_category();
                                        if($categories){

                                        foreach($categories as $category) { ?>
                                                <?php $link = get_term_link($category); ?>      
                                                <?php echo '<a class="text-dark-gray fw-500 categories-text" href="'.$link.'">' . $category->name . '</a> '; ?>
                                        <?php }

                                    } ?>
                                <?php echo the_time(' d.m.Y '); ?></span>
                                <a href="<?php the_permalink(); ?>" class="card-title mb-0 fw-500 fs-18 lh-30 text-dark-gray d-inline-block"><?php the_title(); ?></a>
                            </div>
                        </div>
                    </li>
                    <!-- end blog item -->
                    <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>
                    <?php endif;?>
                    <!-- start blog item -->
                    
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- end section -->

<?php get_footer(); ?>