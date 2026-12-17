<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?php echo kihajar_img( 'logo.jpg' ); ?>">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#isi">Lewati ke konten</a>
<header class="site-header">
  <div class="wrap">
    <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <img src="<?php echo kihajar_img( 'logo.jpg' ); ?>" alt="Logo SMK Ki Hajar Dewantara">
      <div><strong>SMK Ki Hajar Dewantara</strong><span>Kotapinang</span></div>
    </a>
    <button class="menu-btn" aria-expanded="false" aria-controls="menu-utama">Menu</button>
    <nav class="nav" id="menu-utama" aria-label="Menu utama">
      <?php wp_nav_menu( array(
        'theme_location' => 'primary',
        'container'      => false,
        'fallback_cb'    => 'kihajar_menu_cadangan',
      ) ); ?>
    </nav>
  </div>
</header>
<main id="isi">
