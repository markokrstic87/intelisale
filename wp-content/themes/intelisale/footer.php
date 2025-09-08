<!-- start footer -->
<footer>
    <div class="container">
        <div class="row justify-content-around">
            <!-- start footer column -->
            <div class="col-auto mobile-full-width"> 
            	<?php ?>
                <a href="<?php bloginfo('url'); ?>" class="footer-logo">
                	<?php $logoF = get_field('logo_footer', 'options'); ?>
                	<img src="<?php echo $logoF; ?>" data-at2x="<?php echo $logoF; ?>" alt="">
                </a>
            </div>
            <!-- end footer column -->
            <!-- start footer column -->
            <div class="col-auto menu-wrapper"> 
            	<?php
					$afrF = array( 
					    'theme_location' => 'footer-menu-1', 
					    'container_class' => '',
					    'menu_class'=> 'footer-navbar fs-18 alt-font fw-600',
					    'container' => false,
					);
					wp_nav_menu( $afrF );
				?>
            </div>
            <div class="col-auto menu-wrapper"> 
                <?php
                    $afrF2 = array( 
                        'theme_location' => 'footer-menu-2', 
                        'container_class' => '',
                        'menu_class'=> 'footer-navbar fs-18 alt-font fw-600',
                        'container' => false,
                    );
                    wp_nav_menu( $afrF2 );
                ?>
            </div>
            <div class="col-auto menu-wrapper"> 
                <?php
                    $afrF3 = array( 
                        'theme_location' => 'footer-menu-3', 
                        'container_class' => '',
                        'menu_class'=> 'footer-navbar fs-18 alt-font fw-600',
                        'container' => false,
                    );
                    wp_nav_menu( $afrF3 );
                ?>
            </div>
            <div class="col-auto menu-wrapper"> 
                <?php
                    $afrF4 = array( 
                        'theme_location' => 'footer-menu-4', 
                        'container_class' => '',
                        'menu_class'=> 'footer-navbar fs-18 alt-font fw-600',
                        'container' => false,
                    );
                    wp_nav_menu( $afrF4 );
                ?>
            </div>
            <div class="col-auto menu-wrapper"> 
                <?php
                    $afrF5 = array( 
                        'theme_location' => 'footer-menu-5', 
                        'container_class' => '',
                        'menu_class'=> 'footer-navbar fs-18 alt-font fw-600',
                        'container' => false,
                    );
                    wp_nav_menu( $afrF5 );
                ?>
            </div>
            <div class="col-auto menu-wrapper"> 
                <?php
                    $afrF6 = array( 
                        'theme_location' => 'footer-menu-6', 
                        'container_class' => '',
                        'menu_class'=> 'footer-navbar fs-18 alt-font fw-600',
                        'container' => false,
                    );
                    wp_nav_menu( $afrF6 );
                ?>
            </div>
            <div class="col-auto menu-wrapper"> 
                <?php
                    $afrF7 = array( 
                        'theme_location' => 'footer-menu-7', 
                        'container_class' => '',
                        'menu_class'=> 'footer-navbar fs-18 alt-font fw-600',
                        'container' => false,
                    );
                    wp_nav_menu( $afrF7 );
                ?>
            </div>
            <!-- end footer column -->                  
        </div>
        <div class="row justify-content-center align-items-center pt-30px">
            <!-- start footer divider -->
            <div class="col-12 mb-30px">
                <div class="divider-style-03 divider-style-03-01 border-1 border-color-extra-medium-gray"></div>
            </div>
            <!-- end footer divider -->
            <!-- start footer column -->
            <div class="col-lg-7 col-md-8 fs-14 lh-24 text-center text-md-start last-paragraph-no-margin sm-mb-20px"><p><?php _e('Ovaj sajt je zaštićen reCAPTCHA algoritmom i njegovim korišćenjem prihvatate', 'Intelisale') ?> <a href="<?php the_permalink(42); ?>" class="text-decoration-line-bottom text-dark-gray"><?php _e('uslove korišćenja', 'Intelisale'); ?></a> <?php _e('kao i', 'Intelisale'); ?> <a href="<?php the_permalink(44); ?>" class="text-decoration-line-bottom text-dark-gray"><?php _e('politiku privatnosti', 'Intelisale'); ?></a> <?php _e('koju primenjujemo. Molimo da ne koristite ovaj veb sajt ukoliko se ne slažete sa uslovima korišćenja.', 'Intelisale'); ?></p></div>
            <!-- end footer column -->
            <!-- start footer column -->
            <div class="col-lg-5 col-md-4 text-end elements-social social-icon-style-08 text-center text-md-end">
                <ul class="medium-icon dark d-inline-block">
                    <li><a class="facebook" href="https://www.facebook.com/Intelisale/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                    <li><a class="instagram" href="https://www.instagram.com/intelisale/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>  
                    <li><a class="twitter" href="https://twitter.com/Intelisale" target="_blank"><i class="fa-brands fa-x-twitter"></i></a></li> 
                    <li><a class="linkedin" href="https://www.linkedin.com/company/intelisale" target="_blank"><i class="fa-brands fa-linkedin"></i></a></li>
                    <li><a class="youtube" href="https://www.youtube.com/channel/UCmxYBZBK0Mn5SXOmOgWWoHw" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>
                    <li><a class="joberty" href="https://www.joberty.com/sr/it-company/367/intelisale/overview" target="_blank"><img  style="width: 17px;height: 20px;" src="<?php echo bloginfo('template_url'); ?>/images/joberty-icon.svg"></a></li>
                </ul>
            </div>
            <!-- end footer column -->
        </div>
    </div>
</footer>
<!-- end footer -->
<!-- start scroll progress -->
<div class="scroll-progress d-none d-xxl-block">
    <a href="#" class="scroll-top" aria-label="scroll">
        <span class="scroll-text">Vozi Miško</span><span class="scroll-line"><span class="scroll-point"></span></span>
    </a>
</div>
<!-- end scroll progress -->
<?php wp_footer(); ?>
</body>
</html>