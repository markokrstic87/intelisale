<?php get_header(); ?>

<!-- start page title -->  
<section class="page-title-button-style big-section ipad-top-space-margin big-section pb-0 md-pt-0 cover-background overflow-hidden" style="background-image: url('<?php echo bloginfo('template_url'); ?>/images/demo-data-analysis-title-bg.jpg')"> 
    <div class="container position-relative h-100">
        <div class="row align-items-center justify-content-center extra-small-screen">
            <div class="col-xl-5 col-lg-6 col-md-7 col-sm-9 position-relative text-center page-title-extra-small"  data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <h1 class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php _e('Kategorija', 'Intelisale'); ?></h1>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px mb-0"><h2><?php single_cat_title(); ?></h2></div>
            </div>
        </div>  
    </div>
</section>
<!-- end page title -->  


<section class="pt-0 ps-10 pe-10 xl-ps-2 xl-pe-2 sm-mx-0">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <ul class="blog-date row">

                <?php 
                $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                 $cat_id = get_query_var( 'cat' ); 
                    $args = array(
                            'post_type' => 'post',
                            'post_status' => 'publish',
                             'cat' => $cat_id,
                            'order' => 'DESC',
                            'paged'=> $paged,
                            'posts_per_page' => 9
                        );
                    $query = new WP_Query($args);
                ?>
                <?php if($query->have_posts()) : while($query->have_posts()) : $query->the_post();  ?>
                    <!-- start blog item -->
                    <li class="col-lg-4 mb-30px">
                        <div class="feature-box border-radius-10px feature-box-left-icon bg-white box-shadow-extra-large box-shadow-extra-large-hover p-11 last-paragraph-no-margin">
                            <div class="feature-box-icon">
                                <time class="text-center post-date border-radius-3px bg-dark-gray text-white text-uppercase fw-500 d-inline-block">
                                    <span class="date d-block fs-30 lh-28"><?php echo the_time(' j '); ?></span>
                                    <span class="month d-block lh-24"><?php echo the_time(' M '); ?></span>
                                </time>
                            </div>
                            <div class="feature-box-content">
                                <div class="alt-font fs-13 lh-24 text-uppercase mb-5px d-inline-block text-gradient-sky-blue-pink fw-700">
                                    <?php 
                                        $categories = get_the_category();
                                        if($categories){

                                        foreach($categories as $category) { ?>
                                                <?php $link = get_term_link($category); ?>      
                                                <?php echo '<a class="btnCategory" href="'.$link.'">' . $category->name . '</a> '; ?>
                                        <?php }

                                    } ?>

                                </div>
                                <a href="<?php the_permalink(); ?>" class="card-title text-dark-gray text-dark-gray-hover mb-10px fs-18 lh-28 fw-600 d-block"><?php the_title(); ?></a>
                                <p><?php the_excerpt(); ?></p>
                            </div>
                        </div>
                    </li>
                    <!-- end blog item -->
                    <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>
                    <?php endif;?>
                    
                    
                </ul>
            </div>
            <div class="col-12 mt-4 d-flex justify-content-center">
                <div class="b_paginations">
                    <?php
                    if (function_exists("wp_bs_pagination"))
                    { wp_bs_pagination('',1); }
                    //-------------------------------------------------------
                    ?>
                </div>
            </div> 
        </div>
    </div>
</section>
<!-- end section -->


<?php get_footer(); ?>