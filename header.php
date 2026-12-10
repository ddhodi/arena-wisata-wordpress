<?php
/**
 * Header — Fresh Consultant.
 * Di beranda (front page) header transparan di atas hero; di halaman dalam, solid putih.
 *
 * @package Fresh_Consultant
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Lewati ke konten', 'fresh-consultant' ); ?></a>

<header class="fc-header<?php echo is_front_page() ? ' fc-header--transparent' : ''; ?>" id="site-header">
	<div class="fc-container fc-header__inner">
		<div class="fc-logo">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php elseif ( file_exists( FC_DIR . '/assets/images/logo.png' ) ) : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-logo__link" rel="home">
					<img src="<?php echo esc_url( FC_URI . '/assets/images/logo.png' ); ?>" alt="FRESH Consultant" class="fc-logo__img" width="276" height="152">
					<img src="<?php echo esc_url( FC_URI . '/assets/images/logo-white.png' ); ?>" alt="FRESH Consultant" class="fc-logo__img fc-logo__img--white" width="276" height="152">
				</a>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-logo__text" rel="home">
					<span class="fc-logo__fresh">FRESH</span>
					<span class="fc-logo__consultant"><?php esc_html_e( 'Consultant', 'fresh-consultant' ); ?></span>
				</a>
			<?php endif; ?>
		</div>

		<button class="fc-menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="primary-menu" aria-label="<?php esc_attr_e( 'Buka menu', 'fresh-consultant' ); ?>">
			<span></span><span></span><span></span>
		</button>

		<nav class="fc-nav" id="primary-menu" aria-label="<?php esc_attr_e( 'Menu utama', 'fresh-consultant' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'fc-nav__list',
				'fallback_cb'    => 'fc_fallback_menu',
			) );
			?>
			<div class="fc-nav__actions">
				<button class="fc-search-toggle" id="search-toggle" aria-label="<?php esc_attr_e( 'Cari pelatihan', 'fresh-consultant' ); ?>" aria-expanded="false">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.5" y2="16.5"/></svg>
				</button>
				<?php
				$daftar_page = get_page_by_path( 'pendaftaran-pelatihan' );
				$daftar_url  = $daftar_page ? get_permalink( $daftar_page ) : home_url( '/pendaftaran-pelatihan/' );
				?>
				<a class="fc-btn fc-btn--primary fc-nav__cta" href="<?php echo esc_url( $daftar_url ); ?>">
					<?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?>
				</a>
			</div>
		</nav>
	</div>

	<div class="fc-searchbar" id="site-searchbar" hidden>
		<div class="fc-container">
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-searchbar__form">
				<label class="screen-reader-text" for="site-search-input"><?php esc_html_e( 'Cari pelatihan', 'fresh-consultant' ); ?></label>
				<input type="search" id="site-search-input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>">
				<input type="hidden" name="post_type" value="pelatihan">
				<button type="submit" class="fc-btn fc-btn--primary"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
			</form>
		</div>
	</div>
</header>

<?php
/**
 * Fallback menu kalau admin belum mengatur menu (sesuai desain).
 */
function fc_fallback_menu() {
	$items = array(
		home_url( '/' )                    => __( 'Beranda', 'fresh-consultant' ),
		home_url( '/tentang-kami/' )       => __( 'Tentang Kami', 'fresh-consultant' ),
		get_post_type_archive_link( 'pelatihan' ) => __( 'Pelatihan', 'fresh-consultant' ),
		home_url( '/artikel/' )           => __( 'Artikel', 'fresh-consultant' ),
		home_url( '/aktivitas/' )         => __( 'Aktivitas', 'fresh-consultant' ),
		home_url( '/kontak/' )            => __( 'Kontak', 'fresh-consultant' ),
	);
	echo '<ul class="fc-nav__list">';
	foreach ( $items as $url => $label ) {
		printf(
			'<li class="menu-item%s"><a href="%s">%s</a></li>',
			( home_url( '/' ) === $url && is_front_page() ) ? ' current-menu-item' : '',
			esc_url( $url ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}
