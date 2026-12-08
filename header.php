<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container header-inner">
        <!-- Logo -->
        <div class="site-branding">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo-text">
                    FRESH<span>Consultant</span>
                </a>
            <?php endif; ?>
        </div>

        <!-- Menu utama -->
        <nav class="main-nav" id="main-nav" aria-label="Menu utama">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-list',
                'fallback_cb'    => false,
            ) );
            ?>
        </nav>

        <!-- Aksi kanan: search + CTA -->
        <div class="header-actions">
            <button class="search-toggle" aria-label="Cari">🔍</button>
            <a href="#" class="btn btn-primary">Hubungi Kami</a>
            <button class="nav-toggle" aria-label="Buka menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
