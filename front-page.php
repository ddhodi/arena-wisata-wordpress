<?php
/**
 * Front page — halaman listing pelatihan (Desain 1.1).
 * Hero + pencarian + filter, lalu section "Sertifikasi" dan "Non Sertifikasi".
 *
 * @package Fresh_Consultant
 */

get_header();

$hero_eyebrow = get_theme_mod( 'fc_hero_eyebrow', __( 'Program Pelatihan', 'fresh-consultant' ) );
$hero_title   = get_theme_mod( 'fc_hero_title', __( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant' ) );
// Pecah judul menjadi 2 baris persis seperti desain ("...Siapkan" / "Diri untuk...").
// Hanya berlaku bila judul default dipakai; judul Customizer lain tetap tampil natural.
$hero_title_html = str_replace( 'Siapkan ', 'Siapkan<br> ', esc_html( $hero_title ) );

$is_filtered = false;
foreach ( array( 's', 'kategori', 'metode', 'sertifikasi', 'lokasi', 'urutkan' ) as $param ) {
	if ( ! empty( $_GET[ $param ] ) && 'semua' !== sanitize_text_field( wp_unslash( $_GET[ $param ] ) ) ) {
		$is_filtered = true;
		break;
	}
}
?>

<main id="main" class="fc-main">
	<section class="fc-hero">
		<img class="fc-hero__bg" src="<?php echo esc_url( FC_URI . '/assets/images/hero-home.jpg' ); ?>" alt="" fetchpriority="high">
		<div class="fc-hero__overlay"></div>
		<div class="fc-container fc-hero__content reveal">
			<div class="fc-hero__text">
				<p class="fc-hero__eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></p>
				<h1 class="fc-hero__title"><span class="fc-hero__bar" aria-hidden="true"></span><?php echo $hero_title_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sudah di-escape di atas, hanya <br> yang disisipkan. ?></h1>
			</div>
		</div>
	</section>

	<section class="fc-search-section">
		<div class="fc-container">
			<form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-search-form reveal" role="search">
				<label class="screen-reader-text" for="fc-search-q"><?php esc_html_e( 'Cari pelatihan atau kompetensi', 'fresh-consultant' ); ?></label>
				<div class="fc-search-form__input">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.5" y2="16.5"/></svg>
					<input type="search" id="fc-search-q" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>">
				</div>
				<button type="submit" class="fc-btn fc-btn--primary"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
			</form>

			<form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-filters">
				<?php if ( get_search_query() ) : ?>
					<input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
				<?php endif; ?>
				<?php
				fc_filter_options( 'kategori_pelatihan', 'kategori', __( 'Kategori', 'fresh-consultant' ) );
				fc_filter_options( 'metode_pelatihan', 'metode', __( 'Metode', 'fresh-consultant' ) );
				fc_filter_options( 'sertifikasi_pelatihan', 'sertifikasi', __( 'Sertifikasi', 'fresh-consultant' ) );
				fc_filter_options( 'lokasi_pelatihan', 'lokasi', __( 'Lokasi', 'fresh-consultant' ) );
				?>
				<label class="fc-filter"><span class="screen-reader-text"><?php esc_html_e( 'Urutkan', 'fresh-consultant' ); ?></span>
					<select name="urutkan" aria-label="<?php esc_attr_e( 'Urutkan', 'fresh-consultant' ); ?>">
						<option value="semua"><?php esc_html_e( 'Urutkan', 'fresh-consultant' ); ?></option>
						<option value="terbaru" <?php selected( isset( $_GET['urutkan'] ) ? sanitize_text_field( wp_unslash( $_GET['urutkan'] ) ) : '', 'terbaru' ); ?>><?php esc_html_e( 'Terbaru', 'fresh-consultant' ); ?></option>
						<option value="terlama" <?php selected( isset( $_GET['urutkan'] ) ? sanitize_text_field( wp_unslash( $_GET['urutkan'] ) ) : '', 'terlama' ); ?>><?php esc_html_e( 'Terlama', 'fresh-consultant' ); ?></option>
						<option value="judul-az" <?php selected( isset( $_GET['urutkan'] ) ? sanitize_text_field( wp_unslash( $_GET['urutkan'] ) ) : '', 'judul-az' ); ?>><?php esc_html_e( 'Judul A-Z', 'fresh-consultant' ); ?></option>
						<option value="judul-za" <?php selected( isset( $_GET['urutkan'] ) ? sanitize_text_field( wp_unslash( $_GET['urutkan'] ) ) : '', 'judul-za' ); ?>><?php esc_html_e( 'Judul Z-A', 'fresh-consultant' ); ?></option>
					</select>
				</label>
				<button type="submit" class="fc-btn fc-btn--primary fc-filters__apply"><?php esc_html_e( 'Terapkan Filter', 'fresh-consultant' ); ?></button>
				<?php if ( $is_filtered ) : ?>
					<a class="fc-btn fc-btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Reset', 'fresh-consultant' ); ?></a>
				<?php endif; ?>
			</form>
		</div>
	</section>

	<?php if ( $is_filtered ) : ?>
		<?php $results = fc_get_pelatihan_query( array( 'posts_per_page' => 9 ) ); ?>
		<section class="fc-section">
			<div class="fc-container">
				<h2 class="fc-section__title"><?php esc_html_e( 'Hasil Pencarian', 'fresh-consultant' ); ?></h2>
				<p class="fc-section__count">
					<?php
					/* translators: %d: jumlah pelatihan ditemukan */
					printf( esc_html__( '%d pelatihan ditemukan.', 'fresh-consultant' ), (int) $results->found_posts );
					?>
				</p>
				<?php if ( $results->have_posts() ) : ?>
					<div class="fc-grid">
						<?php while ( $results->have_posts() ) : $results->the_post(); ?>
							<?php get_template_part( 'template-parts/content', 'pelatihan-card' ); ?>
						<?php endwhile; ?>
					</div>
					<?php fc_pagination( $results ); ?>
				<?php else : ?>
					<p><?php esc_html_e( 'Tidak ada pelatihan yang cocok dengan pencarian Anda. Coba kata kunci atau filter lain.', 'fresh-consultant' ); ?></p>
				<?php endif; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		</section>
	<?php else : ?>
		<?php
		// Halaman aktif tiap section (param independen agar tidak saling reset).
		$sert_page    = isset( $_GET['sert_page'] ) ? max( 1, absint( wp_unslash( $_GET['sert_page'] ) ) ) : 1;
		$nonsert_page = isset( $_GET['nonsert_page'] ) ? max( 1, absint( wp_unslash( $_GET['nonsert_page'] ) ) ) : 1;

		$sections = array(
			'sertifikasi'     => array(
				'title' => __( 'Sertifikasi', 'fresh-consultant' ),
				'class' => 'fc-section',
				'page'  => $sert_page,
				'param' => 'sert_page',
			),
			'non-sertifikasi' => array(
				'title' => __( 'Non Sertifikasi', 'fresh-consultant' ),
				'class' => 'fc-section fc-section--tinted',
				'page'  => $nonsert_page,
				'param' => 'nonsert_page',
			),
		);
		foreach ( $sections as $slug => $section ) :
			$query_args = array(
				'post_type'      => 'pelatihan',
				'post_status'    => 'publish',
				'posts_per_page' => 12,
				'paged'          => $section['page'],
				'tax_query'      => array(
					array(
						'taxonomy' => 'sertifikasi_pelatihan',
						'field'    => 'slug',
						'terms'    => $slug,
					),
				),
			);
			if ( 'sertifikasi' === $slug ) {
				// Pelatihan unggulan (TKBT, meta _fc_featured = 1) selalu jadi
				// kartu pertama di halaman 1; sisanya urut tanggal terbaru.
				// Jaring pengaman: flag custom 'fc_tkbt_first' mengaktifkan
				// filter posts_orderby yang menaruh judul TKBT persis di
				// urutan pertama walau meta _fc_featured hilang sekalipun.
				$query_args['fc_tkbt_first'] = true;
				$query_args['meta_query'] = array(
					'relation'           => 'OR',
					'fc_featured_clause' => array(
						'key'     => '_fc_featured',
						'compare' => 'EXISTS',
					),
					array(
						'key'     => '_fc_featured',
						'compare' => 'NOT EXISTS',
					),
				);
				$query_args['orderby'] = array(
					'fc_featured_clause' => 'DESC',
					'date'               => 'DESC',
				);
			}
			$query = new WP_Query( $query_args );
			?>
			<section id="<?php echo esc_attr( $slug ); ?>" class="<?php echo esc_attr( $section['class'] ); ?>">
				<div class="fc-container">
					<h2 class="fc-section__title"><?php echo esc_html( $section['title'] ); ?></h2>
					<?php if ( $query->have_posts() ) : ?>
						<div class="fc-grid">
							<?php while ( $query->have_posts() ) : $query->the_post(); ?>
								<?php get_template_part( 'template-parts/content', 'pelatihan-card' ); ?>
							<?php endwhile; ?>
						</div>
						<?php fc_section_pagination( $query, $section['param'], $section['page'], $slug ); ?>
						<p class="fc-section__more">
							<a class="fc-btn fc-btn--ghost" href="<?php echo esc_url( add_query_arg( 'sertifikasi', $slug, get_post_type_archive_link( 'pelatihan' ) ) ); ?>">
								<?php esc_html_e( 'Lihat Semua Pelatihan', 'fresh-consultant' ); ?> &rsaquo;
							</a>
						</p>
					<?php else : ?>
						<p><?php esc_html_e( 'Belum ada pelatihan pada kategori ini.', 'fresh-consultant' ); ?></p>
					<?php endif; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			</section>
		<?php endforeach; ?>
	<?php endif; ?>
</main>

<?php
get_footer();
