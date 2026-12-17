<?php
/**
 * Fungsi tema SMK Ki Hajar Dewantara.
 */

/* Data kontak sekolah: ubah di sini, lalu simpan. */
function kihajar_info() {
	return array(
		'nama'    => 'SMK Ki Hajar Dewantara Kotapinang',
		'motto'   => 'Tut Wuri Handayani',
		'alamat'  => 'Isi alamat sekolah di functions.php',
		'telepon' => 'Isi nomor telepon',
		'email'   => 'Isi email sekolah',
	);
}

function kihajar_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption' ) );
	register_nav_menus( array( 'primary' => 'Menu Utama' ) );
}
add_action( 'after_setup_theme', 'kihajar_setup' );

function kihajar_assets() {
	wp_enqueue_style(
		'kihajar-fonts',
		'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Source+Sans+3:wght@400;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'kihajar-style', get_stylesheet_uri(), array( 'kihajar-fonts' ), '1.0' );
	wp_enqueue_script( 'kihajar-menu', get_template_directory_uri() . '/assets/menu.js', array(), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'kihajar_assets' );

function kihajar_img( $file ) {
	return esc_url( get_template_directory_uri() . '/assets/img/' . $file );
}

/* Menu cadangan bila Menu Utama belum dibuat: tampilkan semua halaman. */
function kihajar_menu_cadangan() {
	echo '<ul>';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Beranda</a></li>';
	wp_list_pages( array( 'title_li' => '', 'sort_column' => 'menu_order, post_title' ) );
	echo '</ul>';
}

function kihajar_excerpt_length() { return 24; }
add_filter( 'excerpt_length', 'kihajar_excerpt_length' );
function kihajar_excerpt_more() { return '…'; }
add_filter( 'excerpt_more', 'kihajar_excerpt_more' );
