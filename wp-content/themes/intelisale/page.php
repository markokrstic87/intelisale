<?php get_header(); ?>


<!-- start section -->
<section class="pb-0 pt-10">
    <div class="container intelisale-page">
        <div class="row justify-content-center">
            <div class="col-lg-9 dropcap-style-01" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
            <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
            	<h2 class="alt-font text-dark-gray fw-700 ls-minus-2px mb-20px"><?php the_title(); ?></h2>
                <?php the_content(); ?>
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- end section -->

<?php get_footer(); ?>