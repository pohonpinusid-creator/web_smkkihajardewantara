<?php get_header(); $info = kihajar_info(); ?>

<section class="hero">
  <div class="wrap">
    <div class="hero-teks">
      <span class="motto"><?php echo esc_html( $info['motto'] ); ?></span>
      <h1>SMK Ki Hajar Dewantara Kotapinang</h1>
      <p class="lead">Sekolah menengah kejuruan di Kotapinang yang membekali siswa dengan keterampilan, disiplin, dan karakter untuk dunia kerja.</p>
      <a class="tombol utama" href="#profil">Kenali sekolah kami</a>
      <a class="tombol kedua" href="#kontak">Hubungi sekolah</a>
    </div>
    <div class="hero-foto">
      <img src="<?php echo kihajar_img( 'upacara.jpg' ); ?>" alt="Upacara bendera siswa SMK Ki Hajar Dewantara di halaman sekolah">
    </div>
  </div>
</section>

<section class="profil" id="profil">
  <div class="wrap">
    <img src="<?php echo kihajar_img( 'guru.jpg' ); ?>" alt="Bapak dan Ibu guru SMK Ki Hajar Dewantara berfoto bersama">
    <div>
      <h2>Tentang sekolah</h2>
      <p>SMK Ki Hajar Dewantara Kotapinang mengikuti semangat <?php echo esc_html( $info['motto'] ); ?>: guru berada di depan memberi teladan, di tengah membangun semangat, dan di belakang memberi dorongan.</p>
      <p>Tambahkan sejarah, visi, misi, dan program keahlian sekolah di halaman Profil lewat menu Halaman di dasbor WordPress.</p>
      <div class="fakta">
        <div><b>1985</b>Tahun pada logo sekolah</div>
        <div><b>Kotapinang</b>Lokasi sekolah</div>
      </div>
    </div>
  </div>
</section>

<section class="kegiatan" id="kegiatan">
  <div class="wrap">
    <h2>Kegiatan siswa</h2>
    <div class="grid">
      <figure>
        <img src="<?php echo kihajar_img( 'pasukan.jpg' ); ?>" alt="Pasukan Khusus SMK Ki Hajar Dewantara Kotapinang angkatan I">
        <figcaption>Pasukan Khusus SMK Ki Hajar Dewantara, angkatan I</figcaption>
      </figure>
      <figure>
        <img src="<?php echo kihajar_img( 'upacara.jpg' ); ?>" alt="Siswa mengikuti upacara bendera di halaman sekolah">
        <figcaption>Upacara bendera di halaman sekolah</figcaption>
      </figure>
    </div>
  </div>
</section>

<section class="berita" id="berita">
  <div class="wrap">
    <h2>Berita terbaru</h2>
    <?php $q = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) ); ?>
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
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    <?php else : ?>
      <div class="kosong"><p>Belum ada berita. Tulis berita pertama di dasbor: Tulisan, lalu Tambah Baru.</p></div>
    <?php endif; ?>
  </div>
</section>

<section class="kontak" id="kontak">
  <div class="wrap">
    <h2>Hubungi kami</h2>
    <div class="grid">
      <div><b>Alamat</b><?php echo esc_html( $info['alamat'] ); ?></div>
      <div><b>Telepon</b><?php echo esc_html( $info['telepon'] ); ?></div>
      <div><b>Email</b><?php echo esc_html( $info['email'] ); ?></div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
