<?php
/**
 * Index — fallback untuk arsip blog / hasil pencarian umum.
 *
 * @package Fresh_Consultant
 */

get_header();
?>

<main id="main" class="fc-main">
	<section class="fc-page-hero">
		<div class="fc-container">
			<h1><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
			<p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
		</div>
	</section>

	<section class="fc-section">
		<div class="fc-container">
			<?php if ( have_posts() ) : ?>
				<div class="fc-grid">
					<?php while ( have_posts() ) : the_post(); ?>
						<article class="fc-card reveal">
							<a href="<?php the_permalink(); ?>" class="fc-card__link">
								<div class="fc-card__thumb">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'fc-card' ); ?>
									<?php endif; ?>
								</div>
								<div class="fc-card__body">
									<h3 class="fc-card__title"><?php the_title(); ?></h3>
									<p class="fc-card__meta"><?php echo esc_html( get_the_date() ); ?></p>
								</div>
							</a>
						</article>
					<?php endwhile; ?>
				</div>
				<?php fc_pagination(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Belum ada konten.', 'fresh-consultant' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
