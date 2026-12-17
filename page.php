<?php get_header(); while ( have_posts() ) : the_post(); ?>
<div class="judul-halaman"><div class="wrap"><h1><?php the_title(); ?></h1></div></div>
<div class="konten"><div class="wrap">
  <?php if ( has_post_thumbnail() ) the_post_thumbnail( 'large', array( 'class' => 'gambar-utama' ) ); ?>
  <?php the_content(); ?>
</div></div>
<?php endwhile; get_footer(); ?>
