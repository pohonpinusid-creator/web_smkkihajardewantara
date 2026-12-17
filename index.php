<?php get_header(); ?>
<div class="judul-halaman"><div class="wrap"><h1><?php echo is_home() ? 'Berita' : wp_strip_all_tags( get_the_archive_title() ); ?></h1></div></div>
<div class="konten">
  <div class="wrap lebar">
    <?php if ( have_posts() ) : ?>
      <div class="daftar">
        <?php while ( have_posts() ) : the_post(); ?>
          <article class="kartu">
            <?php if ( has_post_thumbnail() ) the_post_thumbnail( 'medium_large' ); else echo '<img src="' . kihajar_img( 'upacara.jpg' ) . '" alt="">'; ?>
            <div class="isi">
              <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
              <p><?php echo esc_html( get_the_excerpt() ); ?></p>
            </div>
          </article>
        <?php endwhile; ?>
      </div>
      <div class="paging"><?php the_posts_pagination( array( 'prev_text' => 'Sebelumnya', 'next_text' => 'Berikutnya' ) ); ?></div>
    <?php else : ?>
      <div class="kosong"><p>Belum ada tulisan.</p></div>
    <?php endif; ?>
  </div>
</div>
<?php get_footer(); ?>
