<?php get_header(); ?>

 <!-- start page title -->
<section class="pb-0 ipad-top-space-margin md-pt-0">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12 col-xl-6 col-lg-8 text-center position-relative page-title-double-large">
                <div class="d-flex flex-column justify-content-center extra-very-small-screen">
                    <h1 class="text-dark-gray alt-font ls-minus-1px fw-700"><?php _e('Blog', 'Intelisale'); ?></h1>
                    <h2 class="text-dark-gray d-inline-block fw-400 ls-0px w-80 xs-w-100 mx-auto"><?php _e('Donec nec justo eget felis facilisis fermentum. Aliquam porttitor mauris sit amet orci.', 'Intelisale'); ?></h2>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end page title -->
<!-- start section -->
<section class="pt-0 ps-10 pe-10 xl-ps-2 xl-pe-2 sm-mx-0 blog-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <ul class="blog-date row">

                <?php 
				$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
					$args = array(
							'post_type' => 'post',
							'post_status' => 'publish',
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