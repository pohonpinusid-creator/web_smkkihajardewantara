<?php
// Dipakai otomatis oleh halaman dengan alamat /berita/
get_header();
$paged = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );
$q = new WP_Query( array( 'posts_per_page' => 9, 'paged' => $paged, 'ignore_sticky_posts' => true ) );
?>
<div class="judul-halaman"><div class="wrap"><h1>Berita</h1></div></div>
<div class="konten"><div class="wrap lebar">
<?php if ( $q->have_posts() ) : ?>
  <div class="daftar">
  <?php while ( $q->have_posts() ) : $q->the_post(); ?>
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
  <div class="paging"><?php echo paginate_links( array( 'total' => $q->max_num_pages, 'current' => $paged, 'prev_text' => 'Sebelumnya', 'next_text' => 'Berikutnya' ) ); ?></div>
  <?php wp_reset_postdata(); ?>
<?php else : ?>
  <div class="kosong"><p>Belum ada berita.</p></div>
<?php endif; ?>
</div></div>
<?php get_footer(); ?>
