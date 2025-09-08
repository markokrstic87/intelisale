<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title(''); ?></title>
    <?php wp_head(); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
</head>
<body class="overflow-x-hidden">

<!-- start header top bar -->
<div class="top-bar-dark bg-gradient-flamingo-amethyst-green disable-fixed cookieConsentContainer" id="cookieConsentContainer">
    <div class="container-fluid">
        <div class="row h-42px align-items-center m-0">
            <div class="col-12 text-center justify-content-center">
                <div class="cookieDesc fs-14 text-white"><?php the_field('f_cookie_text', 'options'); ?> <a href="<?php the_permalink(44); ?>" class="btn btn-link-gradient btn-small text-white thin"><?php the_field('f_cookie_link_text', 'options'); ?><span class="bg-white opacity-4"></span></a>
                    <div class="cookieLink">
                        <a class="cookieBoxok btn btn-link-gradient btn-small text-white thin"><?php the_field('f_cookie_link', 'options'); ?><i class="feather icon-feather-arrow-right"></i><span class="bg-white opacity-4"></span></a>
                    </div>
                </div>
            </div> 
        </div>
    </div>
</div>
    <!-- end header top bar -->
<!-- start header --> 
<header class="header-with-topbar">
    <!-- start navigation -->
    <nav class="intelisale-navbar border-bottom border-color-transparent-dark-very-light">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-2">
                    <?php $logo = get_field('logo_header', 'options'); ?>
                    <a class="navbar-brand" href="<?php bloginfo('url'); ?>">
                        <img src="<?php echo $logo; ?>" data-at2x="<?php echo $logo; ?>" alt="" class="default-logo">
                        <img src="<?php echo $logo; ?>" data-at2x="<?php echo $logo; ?>" alt="" class="alt-logo">
                        <img src="<?php echo $logo; ?>" data-at2x="<?php echo $logo; ?>" alt="" class="mobile-logo">
                    </a>
                </div>
                <div class="col-7">
                    <div class="navbar-container">
                        <?php
                            $args = array( 
                                'theme_location' => 'primary-menu', 
                                'container_class' => '',
                                'menu_class'=> 'navbar-nav alt-font',
                                'container' => false,
                            );
                            wp_nav_menu( $args );
                        ?>
                    </div>
                </div>
                <div class="col-3 ms-auto d-sm-flex justify-content-end">
                    <div class="header-icon">
                        <div class="header-button position-relative z-index-1000 ms-25px">
                            <?php $headerLink = get_field('link_header', 'options'); ?>
                            <a href="<?php echo $headerLink; ?>" class="btn btn-small btn-white btn-hover-animation-switch btn-round-edge btn-box-shadow fw-700 ls-0px btn-icon-left">
                                <span> 
                                    <span class="btn-text"><?php the_field('link_header_text', 'options'); ?></span>
                                    <span class="btn-icon"><i class="feather icon-feather-mail"></i></span>
                                    <span class="btn-icon"><i class="feather icon-feather-mail"></i></span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <!-- end navigation -->
</header>
<!-- end header --> 

<div class="mobile-header show-on-mobile">
    <div class="container-fluid">
        <div class="logo-box">
            <?php $logo = get_field('logo_header', 'options'); ?>
            <a class="navbar-brand" href="<?php bloginfo('url'); ?>">
                <img src="<?php echo $logo; ?>" data-at2x="<?php echo $logo; ?>" alt="" class="mobile-logo">
            </a>
        </div>
    </div>
      <div class="nav-box">
        <div class="mobile-navigation-container">
            <div class="hamburger-menu">
                <div class="bar"></div>
            </div>
            <div class="mobile-navigation-overlay">
                <div class="mobile-navigation-wraper">
                    <?php
                        $args = array( 
                            'theme_location' => 'mobile-menu', 
                            'container_class' => '',
                            'menu_class'=> 'navbar-nav alt-font',
                            'container' => false,
                        );
                        wp_nav_menu( $args );
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>