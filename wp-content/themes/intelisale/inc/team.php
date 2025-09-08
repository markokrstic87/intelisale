<!-- start section -->
<section class="bg-very-light-gray">
    <div class="container">
        <div class="row mb-5">
            <div class="col-xl-12 text-center">
                <div class="bg-base-color-new fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-10px">
                    <?php $tagline = get_sub_field('tim_tagline'); ?>
                    <?php if($tagline) { ?>
                        <?php echo $tagline; ?>
                    <?php } ?>
                </div>
                <?php $title = get_sub_field('tim_title'); ?>
                <?php if($title) { ?>
                <div class="fw-700 alt-font text-dark-gray ls-minus-1px mb-0"><?php echo $title; ?></div>
                <?php } ?>
            </div>
        </div> 
        <div class="row row-cols-1 row-cols-lg-6 row-cols-sm-2 justify-content-center">
            <?php if( have_rows('tim_repeater') ): ?>
            <?php while( have_rows('tim_repeater') ): the_row(); ?>
            <!-- start team member item --> 
            <div class="col text-center team-style-11 mb-30px last-paragraph-no-margin">
                <?php $timImg = get_sub_field('tim_img'); ?>
                <img src="<?php echo $timImg; ?>" class="mb-10px d-block mx-auto rounded-circle" alt="" />
                <span class="d-inline-block fs-19 fw-700 alt-font text-dark-gray"><?php the_sub_field('tim_ime'); ?></span>
                <p><?php the_sub_field('tim_pozicija'); ?></p> 
            </div>
            <!-- end team member item --> 
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- end section -->