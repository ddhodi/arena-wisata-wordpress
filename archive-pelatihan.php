<?php
/**
 * Arsip pelatihan — listing lengkap dengan pencarian & filter + pagination.
 *
 * @package Fresh_Consultant
 */

get_header();

$is_filtered = false;
foreach ( array( 's', 'kategori', 'metode', 'sertifikasi', 'lokasi', 'urutkan' ) as $param ) {
	if ( ! empty( $_GET[ $param ] ) && 'semua' !== sanitize_text_field( wp_unslash( $_GET[ $param ] ) ) ) {
		$is_filtered = true;
		break;
	}
}
$results = fc_get_pelatihan_query( array( 'posts_per_page' => 9 ) );
?>

<main id="main" class="fc-main">
	<section class="fc-page-hero fc-page-hero--small">
		<div class="fc-container">
			<h1><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant' ); ?></h1>
			<p><?php esc_html_e( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant' ); ?></p>
		</div>
	</section>

	<section class="fc-search-section">
		<div class="fc-container">
			<form method="get" action="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>" class="fc-search-form" role="search">
				<div class="fc-search-form__input">
					<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>" aria-label="<?php esc_attr_e( 'Cari pelatihan', 'fresh-consultant' ); ?>">
				</div>
				<button type="submit" class="fc-btn fc-btn--primary"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
			</form>
			<form method="get" action="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>" class="fc-filters">
				<?php if ( get_search_query() ) : ?>
					<input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
				<?php endif; ?>
				<?php
				fc_filter_options( 'kategori_pelatihan', 'kategori', __( 'Kategori', 'fresh-consultant' ) );
				fc_filter_options( 'metode_pelatihan', 'metode', __( 'Metode', 'fresh-consultant' ) );
				fc_filter_options( 'sertifikasi_pelatihan', 'sertifikasi', __( 'Sertifikasi', 'fresh-consultant' ) );
				fc_filter_options( 'lokasi_pelatihan', 'lokasi', __( 'Lokasi', 'fresh-consultant' ) );
				?>
				<button type="submit" class="fc-btn fc-btn--primary fc-filters__apply"><?php esc_html_e( 'Terapkan Filter', 'fresh-consultant' ); ?></button>
				<?php if ( $is_filtered ) : ?>
					<a class="fc-btn fc-btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Reset', 'fresh-consultant' ); ?></a>
				<?php endif; ?>
			</form>
		</div>
	</section>

	<section class="fc-section">
		<div class="fc-container">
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
				<p><?php esc_html_e( 'Tidak ada pelatihan yang cocok. Coba kata kunci atau filter lain.', 'fresh-consultant' ); ?></p>
			<?php endif; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</section>
</main>

<?php
get_footer();
