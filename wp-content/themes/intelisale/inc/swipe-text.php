<section class="bg-gradient-very-light-gray pb-0">
    <div class="container-fluid overlap-section">
        <div class="row position-relative mb-4 md-mb-5">
            <div class="col swiper swiper-width-auto text-center pb-30px md-pb-20px feather-shadow" data-slider-options='{ "slidesPerView": "auto", "spaceBetween":50, "speed": 10000, "loop": true, "pagination": { "el": ".slider-four-slide-pagination-2", "clickable": false }, "allowTouchMove": false, "autoplay": { "delay":0, "disableOnInteraction": false }, "navigation": { "nextEl": ".slider-four-slide-next-2", "prevEl": ".slider-four-slide-prev-2" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "effect": "slide" }'>
                <div class="swiper-wrapper marquee-slide">
                    <?php if( have_rows('swipe_repeater') ): ?>
                    <?php while( have_rows('swipe_repeater') ): the_row(); ?>
                    <!-- start client item -->
                    <div class="swiper-slide">
                        <div class="fs-150 lg-fs-130 md-fs-110 sm-fs-90 <?php the_sub_field('swiper_class'); ?> fw-600 ls-minus-5px"><?php the_sub_field('swiper_text'); ?></div>
                    </div>
                    <!-- end client item -->
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div> 
            </div>  
        </div>
    </div>
</section>
<!-- end section -->