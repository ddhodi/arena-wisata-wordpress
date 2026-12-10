<?php
/**
 * Footer — Fresh Consultant.
 *
 * @package Fresh_Consultant
 */

$phone   = get_theme_mod( 'fc_phone', '(0274) 422-1986' );
$email   = get_theme_mod( 'fc_email', 'fresh_consultant@yahoo.com' );
$address = get_theme_mod( 'fc_address', 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162' );
?>
<footer class="fc-footer">
	<div class="fc-container fc-footer__grid">
		<div class="fc-footer__brand">
			<?php if ( file_exists( FC_DIR . '/assets/images/logo-white.png' ) ) : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-logo__link" rel="home">
					<img src="<?php echo esc_url( FC_URI . '/assets/images/logo-white.png' ); ?>" alt="FRESH Consultant" class="fc-logo__img fc-logo__img--footer" width="276" height="152">
				</a>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-logo__text fc-logo__text--footer" rel="home">
					<span class="fc-logo__fresh">FRESH</span>
					<span class="fc-logo__consultant"><?php esc_html_e( 'Consultant', 'fresh-consultant' ); ?></span>
				</a>
			<?php endif; ?>
			<p class="fc-footer__company"><?php esc_html_e( 'PT FRESH GALANG MANDIRI', 'fresh-consultant' ); ?></p>
			<p class="fc-footer__address"><?php echo esc_html( $address ); ?></p>

			<div class="fc-footer__badges">
				<div class="fc-footer__badge-group">
					<span class="fc-footer__badge-label"><?php esc_html_e( 'Terdaftar di', 'fresh-consultant' ); ?></span>
					<span class="fc-badge-chip fc-badge-chip--alpk3"><img src="<?php echo esc_url( FC_URI . '/assets/images/badge-alpk3.png' ); ?>" alt="ALPK3 INDONESIA" width="450" height="102" loading="lazy"></span>
				</div>
				<div class="fc-footer__badge-group">
					<span class="fc-footer__badge-label"><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></span>
					<span class="fc-footer__badge-logos">
						<span class="fc-badge-chip fc-badge-chip--iso"><img src="<?php echo esc_url( FC_URI . '/assets/images/badge-iso-9001.png' ); ?>" alt="ISO 9001:2015" width="190" height="190" loading="lazy"></span>
						<span class="fc-badge-chip fc-badge-chip--iso"><img src="<?php echo esc_url( FC_URI . '/assets/images/badge-iso-45001.png' ); ?>" alt="ISO 45001:2018" width="288" height="289" loading="lazy"></span>
					</span>
				</div>
			</div>
		</div>

		<div class="fc-footer__nav">
			<h3 class="fc-footer__heading"><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h3>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'fc-footer__list',
				'fallback_cb'    => 'fc_fallback_menu_footer',
			) );
			?>
		</div>

		<div class="fc-footer__help">
			<h3 class="fc-footer__heading"><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h3>
			<div class="fc-footer__help-item">
				<span class="fc-footer__help-icon" aria-hidden="true">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
				</span>
				<span class="fc-footer__help-text">
					<strong><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></strong>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
				</span>
			</div>
			<div class="fc-footer__help-item">
				<span class="fc-footer__help-icon" aria-hidden="true">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
				</span>
				<span class="fc-footer__help-text">
					<strong><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></strong>
					<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
				</span>
			</div>
		</div>
	</div>

	<div class="fc-footer__bottom">
		<div class="fc-container fc-footer__bottom-inner">
			<p><?php printf( esc_html__( 'Copyright %d. PT FRESH GALANG MANDIRI', 'fresh-consultant' ), (int) gmdate( 'Y' ) ); ?></p>
			<div class="fc-social" aria-label="<?php esc_attr_e( 'Media sosial', 'fresh-consultant' ); ?>">
				<a href="#" aria-label="LinkedIn">in</a>
				<a href="#" aria-label="Instagram"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg></a>
				<a href="#" aria-label="Facebook"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
				<a href="#" aria-label="YouTube"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg></a>
				<a href="#" aria-label="TikTok"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg></a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

<?php
/** Fallback menu footer. */
function fc_fallback_menu_footer() {
	$items = array(
		__( 'Beranda', 'fresh-consultant' )     => home_url( '/' ),
		__( 'Tentang Kami', 'fresh-consultant' ) => home_url( '/tentang-kami/' ),
		__( 'Kontak', 'fresh-consultant' )       => home_url( '/kontak/' ),
		__( 'Artikel', 'fresh-consultant' )      => home_url( '/artikel/' ),
		__( 'Aktivitas', 'fresh-consultant' )    => home_url( '/aktivitas/' ),
	);
	echo '<ul class="fc-footer__list">';
	foreach ( $items as $label => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
