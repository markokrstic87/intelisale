<!-- start section -->
<section class="ps-2 pe-2">
    <div class="container-fluid"> 
        <div class="row">
            <div class="col sm-p-0">
                <div class="justified-gallery image-gallery-style-06" data-justified-options='{ "rowHeight": 500, "maxRowHeight": false, "captions": false, "margins": 15, "waitThumbnailsLoad": true }' data-anime='{ "el": "childs", "translateY": [0, 0],"opacity": [0,1], "duration": 500, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <?php if( have_rows('gallery2_repeater') ): ?>
                    <?php while( have_rows('gallery2_repeater') ): the_row(); ?>
                    <!-- start gallery item -->
                    <div class="gallery-box transition-inner-all">
                        <?php $gallery2 = get_sub_field('gallery2_image'); ?>
                        <a href="<?php echo $gallery2; ?>" data-group="lightbox-group-gallery-item-6" title="">
                            <div class="position-relative bg-dark-gray">
                                <img src="<?php echo $gallery2; ?>" alt="" />
                                <div class="d-flex align-items-center flex-column justify-content-end h-100 w-100 gallery-hover p-45px">
                                    <i class="icon feather icon-feather-search icon-very-medium text-white absolute-middle-center"></i>
                                    <span class="gallery-title text-white fs-18"><?php the_sub_field('gallery_text'); ?></span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- end gallery item -->
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end section -->