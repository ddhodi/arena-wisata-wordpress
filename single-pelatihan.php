<?php
/**
 * Single pelatihan — halaman detail (Desain 1.2).
 * Hero + meta strip + tab (Overview/Kurikulum/Persyaratan/Fasilitas/
 * Training Method/Jadwal) + accordion modul + jadwal + pelatihan terkait
 * + form pendaftaran sticky di sidebar.
 *
 * @package Fresh_Consultant
 */

get_header();

while ( have_posts() ) :
	the_post();
	$post_id   = get_the_ID();
	$badge     = fc_meta( $post_id, '_fc_badge', 'Online' );
	$sertifikat = fc_meta( $post_id, '_fc_sertifikat', '' );
	$tanggal   = fc_meta( $post_id, '_fc_tanggal', '' );
	$metode    = fc_first_term_name( $post_id, 'metode_pelatihan' );
	$kota      = fc_meta( $post_id, '_fc_kota', fc_first_term_name( $post_id, 'lokasi_pelatihan' ) );
	$jadwal    = fc_meta( $post_id, '_fc_tanggal_jadwal', '' );
	$tempat    = fc_meta( $post_id, '_fc_tempat', '-' );

	// Data konten detail (default sesuai desain TKBT; bisa diubah lewat filter).
	$modul = apply_filters( 'fc_modul_pelatihan', array(
		array(
			'kelompok' => __( 'Kelompok Dasar', 'fresh-consultant' ),
			'items'    => array(
				__( 'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)', 'fresh-consultant' ),
			),
		),
		array(
			'kelompok' => __( 'Kelompok Dasar', 'fresh-consultant' ),
			'items'    => array(
				__( 'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)', 'fresh-consultant' ),
				__( 'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)', 'fresh-consultant' ),
				__( 'Prinsip Penerapan Faktor Jatuh (1JP)', 'fresh-consultant' ),
				__( 'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)', 'fresh-consultant' ),
				__( 'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Struktur Miring (1JP)', 'fresh-consultant' ),
				__( 'Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)', 'fresh-consultant' ),
			),
		),
		array(
			'kelompok' => __( 'Kelompok Penunjang', 'fresh-consultant' ),
			'items'    => array(
				__( 'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)', 'fresh-consultant' ),
			),
		),
	), $post_id );

	$syarat = apply_filters( 'fc_syarat_pelatihan', array(
		__( 'Berpendidikan sekurang-kurangnya berpendidikan SD', 'fresh-consultant' ),
		__( 'Berbadan sehat', 'fresh-consultant' ),
		__( 'Berkelakuan baik', 'fresh-consultant' ),
		__( 'Bekerja penuh di instansi yang bersangkutan', 'fresh-consultant' ),
	), $post_id );

	$fasilitas = apply_filters( 'fc_fasilitas_pelatihan', array(
		__( 'Training Kit', 'fresh-consultant' ),
		__( 'Handout', 'fresh-consultant' ),
		__( 'Sertifikat', 'fresh-consultant' ),
		__( '1x Makan Siang & 2x Coffee Break', 'fresh-consultant' ),
		__( 'Souvenir', 'fresh-consultant' ),
	), $post_id );

	$metode_list = apply_filters( 'fc_metode_list_pelatihan', array(
		__( 'Pre Test', 'fresh-consultant' ),
		__( 'Presentation', 'fresh-consultant' ),
		__( 'Discussion', 'fresh-consultant' ),
		__( 'Case Study', 'fresh-consultant' ),
		__( 'Post Test', 'fresh-consultant' ),
		__( 'Evaluation', 'fresh-consultant' ),
	), $post_id );
	?>

	<main id="main" class="fc-main">
		<section class="fc-detail-hero">
			<div class="fc-container fc-detail-hero__grid">
				<div class="fc-detail-hero__text reveal">
					<h1><?php the_title(); ?></h1>
					<?php if ( $sertifikat ) : ?>
						<p class="fc-detail-hero__badge">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 11.1V12a10 10 0 1 1-5.9-9.1"/><polyline points="22 4 12 14 9 11"/></svg>
							<?php echo esc_html( $sertifikat ); ?>
						</p>
					<?php endif; ?>
					<a href="#fc-register" class="fc-btn fc-btn--primary"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></a>
				</div>
				<div class="fc-detail-hero__media reveal">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'fc-hero' ); ?>
					<?php else : ?>
						<img src="<?php echo esc_url( FC_URI . '/assets/images/hero-detail.jpg' ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
					<?php endif; ?>
				</div>
			</div>
		</section>

		<section class="fc-meta-strip">
			<div class="fc-container fc-meta-strip__inner">
				<?php if ( $tanggal ) : ?>
					<span class="fc-meta-strip__item">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
						<?php echo esc_html( $tanggal ); ?>
					</span>
				<?php endif; ?>
				<?php if ( $metode ) : ?>
					<span class="fc-meta-strip__item">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
						<?php echo esc_html( 'Tatap Muka' === $metode ? __( 'Tatap Muka (Offline)', 'fresh-consultant' ) : $metode ); ?>
					</span>
				<?php endif; ?>
				<?php if ( $kota ) : ?>
					<span class="fc-meta-strip__item">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
						<?php echo esc_html( $kota ); ?>
					</span>
				<?php endif; ?>
			</div>
		</section>

		<div class="fc-container fc-detail-layout">
			<div class="fc-detail-content">
				<nav class="fc-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Bagian pelatihan', 'fresh-consultant' ); ?>">
					<?php
					$tabs = array(
						'overview'    => __( 'Overview', 'fresh-consultant' ),
						'kurikulum'   => __( 'Kurikulum', 'fresh-consultant' ),
						'persyaratan' => __( 'Persyaratan', 'fresh-consultant' ),
						'fasilitas'   => __( 'Fasilitas', 'fresh-consultant' ),
						'method'      => __( 'Training Method', 'fresh-consultant' ),
						'jadwal'      => __( 'Jadwal', 'fresh-consultant' ),
					);
					$first = true;
					foreach ( $tabs as $id => $label ) :
						?>
						<button class="fc-tabs__btn<?php echo $first ? ' is-active' : ''; ?>" role="tab" id="tab-<?php echo esc_attr( $id ); ?>" aria-controls="panel-<?php echo esc_attr( $id ); ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr( $id ); ?>">
							<?php echo esc_html( $label ); ?>
						</button>
						<?php $first = false; endforeach; ?>
				</nav>

				<section class="fc-tab-panel is-active" id="panel-overview" role="tabpanel" aria-labelledby="tab-overview">
					<h2><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
					<div class="fc-richtext">
						<?php the_content(); ?>
					</div>
				</section>

				<section class="fc-tab-panel" id="panel-kurikulum" role="tabpanel" aria-labelledby="tab-kurikulum" hidden>
					<h2><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant' ); ?></h2>
					<div class="fc-accordion">
						<?php foreach ( $modul as $index => $group ) : ?>
							<div class="fc-accordion__item">
								<button class="fc-accordion__header" aria-expanded="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-controls="modul-<?php echo esc_attr( $index ); ?>">
									<span><?php echo esc_html( $group['kelompok'] ); ?></span>
									<span class="fc-accordion__chevron" aria-hidden="true">&lsaquo;</span>
								</button>
								<div class="fc-accordion__body" id="modul-<?php echo esc_attr( $index ); ?>" <?php echo 0 === $index ? '' : 'hidden'; ?>>
									<ul class="fc-checklist">
										<?php foreach ( $group['items'] as $item ) : ?>
											<li><?php echo esc_html( $item ); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</section>

				<section class="fc-tab-panel" id="panel-persyaratan" role="tabpanel" aria-labelledby="tab-persyaratan" hidden>
					<h2><?php esc_html_e( 'Persyaratan Peserta', 'fresh-consultant' ); ?></h2>
					<ul class="fc-checklist fc-checklist--card">
						<?php foreach ( $syarat as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
				</section>

				<section class="fc-tab-panel" id="panel-fasilitas" role="tabpanel" aria-labelledby="tab-fasilitas" hidden>
					<h2><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></h2>
					<ul class="fc-checklist fc-checklist--card">
						<?php foreach ( $fasilitas as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
				</section>

				<section class="fc-tab-panel" id="panel-method" role="tabpanel" aria-labelledby="tab-method" hidden>
					<h2><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></h2>
					<ul class="fc-checklist fc-checklist--card">
						<?php foreach ( $metode_list as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
				</section>

				<section class="fc-tab-panel" id="panel-jadwal" role="tabpanel" aria-labelledby="tab-jadwal" hidden>
					<h2><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
					<table class="fc-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
								<th><?php esc_html_e( 'Tempat', 'fresh-consultant' ); ?></th>
								<th><?php esc_html_e( 'Kota', 'fresh-consultant' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td><?php echo esc_html( $jadwal ? $jadwal : __( 'Jadwal menyusul', 'fresh-consultant' ) ); ?></td>
								<td><?php echo esc_html( $tempat ); ?></td>
								<td><?php echo esc_html( $kota ); ?></td>
							</tr>
						</tbody>
					</table>
				</section>

				<?php
				$related = new WP_Query( array(
					'post_type'      => 'pelatihan',
					'post_status'    => 'publish',
					'posts_per_page' => 3,
					'post__not_in'   => array( $post_id ),
					'orderby'        => 'rand',
				) );
				if ( $related->have_posts() ) :
					?>
					<section class="fc-related">
						<h2><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?></h2>
						<div class="fc-grid fc-grid--3">
							<?php while ( $related->have_posts() ) : $related->the_post(); ?>
								<?php get_template_part( 'template-parts/content', 'pelatihan-card' ); ?>
							<?php endwhile; ?>
						</div>
					</section>
					<?php
					wp_reset_postdata();
				endif;
				?>
			</div>

			<aside class="fc-detail-sidebar">
				<form class="fc-form fc-form--card fc-form--ajax" id="fc-register" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" novalidate>
					<?php wp_nonce_field( 'fc_register_nonce', 'fc_register_nonce' ); ?>
					<div class="fc-form__notice" role="status" aria-live="polite" hidden></div>

					<div class="fc-field">
						<label for="fc-nama"><?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
						<input type="text" id="fc-nama" name="nama" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh-consultant' ); ?>" required autocomplete="name">
						<span class="fc-field__error" hidden></span>
					</div>

					<div class="fc-field">
						<label for="fc-perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
						<input type="text" id="fc-perusahaan" name="perusahaan" placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>" required autocomplete="organization">
						<span class="fc-field__error" hidden></span>
					</div>

					<div class="fc-field">
						<label for="fc-email"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
						<input type="email" id="fc-email" name="email" placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'fresh-consultant' ); ?>" required autocomplete="email">
						<span class="fc-field__error" hidden></span>
					</div>

					<div class="fc-field">
						<label for="fc-no-hp"><?php esc_html_e( 'No Hp', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
						<input type="tel" id="fc-no-hp" name="no_hp" placeholder="<?php esc_attr_e( 'Masukkan nomor HP Anda', 'fresh-consultant' ); ?>" required autocomplete="tel">
						<span class="fc-field__error" hidden></span>
					</div>

					<div class="fc-field">
						<label for="fc-judul"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
						<input type="text" id="fc-judul" name="judul" value="<?php echo esc_attr( get_the_title() ); ?>" placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh-consultant' ); ?>" required>
						<span class="fc-field__error" hidden></span>
					</div>

					<div class="fc-field">
						<label for="fc-pesan"><?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
						<textarea id="fc-pesan" name="pesan" rows="3" placeholder="<?php esc_attr_e( 'Tulis pesan Anda', 'fresh-consultant' ); ?>" required></textarea>
						<span class="fc-field__error" hidden></span>
					</div>

					<button type="submit" class="fc-btn fc-btn--primary fc-btn--block fc-form__submit">
						<span class="fc-form__submit-label"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></span>
					</button>
				</form>
			</aside>
		</div>
	</main>

<?php endwhile; ?>

<?php
get_footer();
