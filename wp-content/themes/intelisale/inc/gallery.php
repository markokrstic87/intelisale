<!-- start section -->
<section class="pt-0 pb-0">
    <div class="container">
        <div class="row">
            <div class="col">
                <ul class="image-gallery-style-03 gallery-wrapper grid grid-2col xxl-grid-2col xl-grid-2col lg-grid-2col md-grid-1col sm-grid-1col xs-grid-1col gutter-extra-large">
                    <li class="grid-sizer"></li>
                    <?php if( have_rows('gallery_repeater') ): ?>
                    <?php while( have_rows('gallery_repeater') ): the_row(); ?>
                    <!-- start gallery item -->
                    <li class="grid-item transition-inner-all">
                        <div class="gallery-box overflow-hidden">
                            <?php $gallery = get_sub_field('gallery_image'); ?>
                            <a href="<?php echo $gallery; ?>" data-group="lightbox-group-gallery-item-3" title="Lightbox gallery image title">
                                <div class="position-relative gallery-image bg-base-color">
                                    <img src="<?php echo $gallery; ?>" alt="" />
                                    <div class="d-flex align-items-center justify-content-center position-absolute top-0px left-0px w-100 h-100 gallery-hover move-bottom-top">
                                        <i class="feather icon-feather-search icon-very-medium text-white"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </li>
                    <!-- end gallery item -->
                    <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- end section -->