<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Google Fonts: Nunito (alle gewichten) -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@100;200;300;400;500;600;700;800;900;1000&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <!-- Topmenu -->
        <?php 
            $home_id = get_option('page_on_front'); 

            $topbar_text  = get_field('topbar_tekst', $home_id);
            $topbar_phone = get_field('topbar_telefoon', $home_id);
            $topbar_email = get_field('topbar_email', $home_id);
        ?>

        <div class="topbar">
            <div class="container">
                <div class="text-topbar">
                    <?php echo esc_html($topbar_text ?: 'Welkom bij Leuverink'); ?>
                </div>
                
                <?php if ($topbar_phone) : ?>
                    <div class="phone-topbar">
                        <a href="tel:<?php echo esc_attr(str_replace(' ', '', $topbar_phone)); ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center;">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/phone-call-white-icon.svg" alt="Telefoon" class="phone-icon">
                            <?php echo esc_html($topbar_phone); ?>
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ($topbar_email) : ?>
                    <div class="email-topbar">
                        <a href="mailto:<?php echo antispambot($topbar_email); ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center;">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/email-envelope-white-icon.svg" alt="Email" class="email-icon">
                            <?php echo esc_html($topbar_email); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <!-- Mainmenu -->
        <header class="site-header">
            <div class="container">
                <div class="main-menu" uk-width-1-6>
                    <div class="site-logo">
                        <a href="/">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/leuverink_logo.svg" alt="<?php bloginfo('name'); ?>">
                        </a>
                    </div>
                    <div class="right-menu">
                        <nav id="primary-menu">
                            <?php 
                                wp_nav_menu( array( 
                                    'theme_location' => 'primary',
                                    'container'      => false,
                                    'menu_class'     => 'nav-list',
                                    'walker'         => new Leuverink_Chevron_Walker()
                                ) );
                            ?>
                        </nav>
                        <button class="menu-toggle" aria-expanded="false" aria-label="Menu" aria-controls="primary-menu">
                            <span class="icon icon-menu" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu-icon lucide-menu"><path d="M4 5h16"/><path d="M4 12h16"/><path d="M4 19h16"/></svg>
                            </span>
                            <span class="icon icon-close" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x-icon lucide-x"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                            </span>
                        </button>
                        <div class="search-toggle-wrapper">
                            <?php get_search_form(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <div class="nav-backdrop" aria-hidden="true"></div>
    <main>