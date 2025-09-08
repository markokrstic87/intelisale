<!-- start section -->
        <section class="pt-0 pb-0 position-relative">
            <img src="images/demo-data-analysis-bg-07.png" class="position-absolute top-10 right-0px z-index-minus-1" data-bottom-top="transform: translateY(150px)" data-top-bottom="transform: translateY(-150px)" alt="">
            <div class="container"> 
                <div class="row mb-3 justify-content-center">
                    <div class="col-lg-6 text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <?php $tagline = get_sub_field('karijera_listing_tagline'); ?>
                        <?php if($tagline) { ?>
                        <div class="bg-base-color fw-600 text-white text-uppercase ps-20px pe-20px fs-12 border-radius-100px d-inline-block mb-15px"><?php echo $tagline; ?></div>
                        <?php } ?>
                        <div class="fw-700 alt-font text-dark-gray ls-minus-1px"><?php the_sub_field('karijera_listing_naslov'); ?></div>
                        <?php $text = get_sub_field('karijera_listing_podnaslov'); ?>
                        <?php if($text) { ?>
                        <p class="w-95 lg-w-100"><?php echo $text; ?></p>
                        <?php } ?>
                    </div>
                </div>
                <?php
                    $related_products = get_sub_field('relation_karijera');
                    if( $related_products ):
                ?>
                <div class="row row-cols-1 row-cols-lg-3 row-cols-md-2 justify-content-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <?php foreach( $related_products as $related_product ): 
                        $title = get_the_title( $related_product->ID );
                        $excerpt = get_the_excerpt( $related_product->ID);
                        $permalink = get_permalink( $related_product->ID );
                    ?>
                    <!-- start review item -->
                    <div class="col review-style-01 mb-30px d-flex">
                        <div class="d-flex flex-column text-center justify-content-between box-shadow-quadruple-large box-shadow-quadruple-large-hover border-radius-6px bg-white overflow-hidden">
                            <div class="position-relative">
                                <div class="text-center bg-golden-yellow text-white fs-15 lh-32 border-radius-22px d-inline-block ps-15px pe-15px position-absolute right-20px top-20px lg-right-10px lg-top-10px md-right-20px md-top-20px">
                                    
                                </div>
                            </div>
                            <div class="ps-50px pe-50px pt-40px pb-35px lg-p-30px last-paragraph-no-margin">
                                <a href="<?php echo $permalink; ?>"><h6 class="alt-font fw-700 text-dark-gray mb-10px position-relative"><?php echo $title; ?></h6></a>
                                <p><?php echo $excerpt; ?></p>
                            </div>
                            <div class="border-top border-color-extra-medium-gray p-15px">
                               <a href="<?php echo $permalink; ?>" class="btn btn-link btn-hover-animation-switch btn-large text-dark-gray fw-700">
                                    <span>
                                        <span class="btn-text"><?php _e('Detaljnije', 'Intelisale'); ?></span>
                                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                    </span> 
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- end review item -->
                    <?php endforeach; ?>    
                </div>
                <?php endif; ?>
            </div>
        </section>
        <!-- end section -->