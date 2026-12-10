<?php
/**
 * Search — hasil pencarian pelatihan (dipakai semua form pencarian tema).
 *
 * @package Fresh_Consultant
 */

get_header();

$results = fc_get_pelatihan_query( array( 'posts_per_page' => 9 ) );
?>

<main id="main" class="fc-main">
	<section class="fc-page-hero fc-page-hero--small">
		<div class="fc-container">
			<h1>
				<?php
				/* translators: %s: kata kunci pencarian */
				printf( esc_html__( 'Hasil pencarian: %s', 'fresh-consultant' ), esc_html( get_search_query() ) );
				?>
			</h1>
			<p>
				<?php
				/* translators: %d: jumlah pelatihan ditemukan */
				printf( esc_html__( '%d pelatihan ditemukan.', 'fresh-consultant' ), (int) $results->found_posts );
				?>
			</p>
		</div>
	</section>

	<section class="fc-section">
		<div class="fc-container">
			<?php if ( $results->have_posts() ) : ?>
				<div class="fc-grid">
					<?php while ( $results->have_posts() ) : $results->the_post(); ?>
						<?php get_template_part( 'template-parts/content', 'pelatihan-card' ); ?>
					<?php endwhile; ?>
				</div>
				<?php fc_pagination( $results ); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Tidak ada pelatihan yang cocok dengan pencarian Anda. Coba kata kunci lain.', 'fresh-consultant' ); ?></p>
				<p><a class="fc-btn fc-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant' ); ?></a></p>
			<?php endif; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</section>
</main>

<?php
get_footer();
