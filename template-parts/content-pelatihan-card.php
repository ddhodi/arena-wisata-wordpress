<?php
/**
 * Kartu pelatihan — dipakai di listing beranda, arsip, hasil pencarian, dan
 * "Pelatihan yang Mungkin Anda Butuhkan" di halaman detail.
 *
 * @package Fresh_Consultant
 */

$post_id  = get_the_ID();
$badge    = fc_meta( $post_id, '_fc_badge', 'Online' );
$tanggal  = fc_meta( $post_id, '_fc_tanggal', '' );
$kategori = fc_first_term_name( $post_id, 'kategori_pelatihan' );
$kota     = fc_meta( $post_id, '_fc_kota', fc_first_term_name( $post_id, 'lokasi_pelatihan' ) );

// Fallback sesuai desain bila data kosong: "K3 & Safety | Yogyakarta" dan "12 September 2026".
if ( ! $kategori && ! $kota ) {
	$kategori = 'K3 & Safety';
	$kota     = 'Yogyakarta';
}
if ( ! $tanggal ) {
	$tanggal = '12 September 2026';
}
?>
<article class="fc-card reveal">
	<a href="<?php the_permalink(); ?>" class="fc-card__link" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<div class="fc-card__thumb">
			<?php
			// Jangan percaya featured image begitu saja. Periksa attachment-nya
			// benar-benar ada DAN bukan placeholder grafis prosedural lama
			// (thumb-1/2/3.jpg, worker.jpg, hero-detail.jpg — termasuk varian
			// nama bersufiks angka seperti thumb-1-1.jpg yang dibuat
			// wp_upload_bits()). Placeholder lama adalah file yang valid,
			// jadi cek "attachment ada" saja tidak cukup — kartu lama tetap
			// menampilkan grafis lingkaran biru. Bila ragu, tampilkan foto
			// pekerja kiriman user (thumb-training.jpg). Featured image asli
			// kiriman user (nama file lain) tetap tampil apa adanya.
			$thumb_fallback = FC_URI . '/assets/images/thumb-training.jpg';
			$thumb_id       = get_post_thumbnail_id();
			$thumb_file     = $thumb_id ? get_attached_file( $thumb_id ) : '';
			$thumb_is_old   = $thumb_file && function_exists( 'fc_is_old_placeholder_thumb' ) && fc_is_old_placeholder_thumb( $thumb_file );
			$thumb_ok       = $thumb_id && get_post( $thumb_id ) && ! $thumb_is_old && wp_get_attachment_image_src( $thumb_id, 'fc-card' );
			?>
			<?php if ( $thumb_ok ) : ?>
				<?php echo wp_get_attachment_image( $thumb_id, 'fc-card', false, array( 'onerror' => "this.onerror=null;this.src='" . esc_url( $thumb_fallback ) . "';" ) ); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( $thumb_fallback ); ?>" alt="" loading="lazy" onerror="this.onerror=null;this.src='<?php echo esc_url( $thumb_fallback ); ?>';">
			<?php endif; ?>
			<?php if ( $badge ) : ?>
				<span class="fc-card__badge"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>
		</div>
		<div class="fc-card__body">
			<h3 class="fc-card__title" title="<?php echo esc_attr( get_the_title() ); ?>"><?php echo esc_html( fc_limit_words( get_the_title() ) ); ?></h3>
			<p class="fc-card__meta">
				<?php if ( $kategori ) : ?>
					<span><?php echo esc_html( $kategori ); ?></span>
				<?php endif; ?>
				<?php if ( $kategori && $kota ) : ?>
					<span aria-hidden="true"> | </span>
				<?php endif; ?>
				<?php if ( $kota ) : ?>
					<span><?php echo esc_html( $kota ); ?></span>
				<?php endif; ?>
			</p>
			<?php if ( $tanggal ) : ?>
				<p class="fc-card__date">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
					<?php echo esc_html( $tanggal ); ?>
				</p>
			<?php endif; ?>
		</div>
	</a>
</article>
