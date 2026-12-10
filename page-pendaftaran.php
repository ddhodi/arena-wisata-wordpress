<?php
/**
 * Template Name: Pendaftaran Pelatihan
 * Description: Formulir pendaftaran 3 langkah (Desain 1.3).
 *
 * @package Fresh_Consultant
 */

get_header();
?>

<main id="main" class="fc-main">
	<section class="fc-register-page">
		<div class="fc-container fc-register-page__grid">
			<aside class="fc-register-page__side">
				<h1><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?></h1>
				<p><?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh-consultant' ); ?></p>
				<figure class="fc-register-page__photo">
					<img src="<?php echo esc_url( FC_URI . '/assets/images/registration-worker.jpg' ); ?>" alt="<?php esc_html_e( 'Peserta pelatihan menggunakan tablet', 'fresh-consultant' ); ?>" loading="lazy">
				</figure>
			</aside>

			<div class="fc-register-page__form-wrap">
				<form class="fc-form fc-form--steps fc-form--ajax" id="fc-register-steps" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" novalidate>
					<?php wp_nonce_field( 'fc_register_nonce', 'fc_register_nonce' ); ?>
					<h2><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?></h2>

					<div class="fc-steps-progress" role="progressbar" aria-valuemin="1" aria-valuemax="3" aria-valuenow="1" aria-label="<?php esc_attr_e( 'Progres pendaftaran', 'fresh-consultant' ); ?>">
						<span class="fc-steps-progress__bar is-active" data-step-bar="1"></span>
						<span class="fc-steps-progress__bar" data-step-bar="2"></span>
						<span class="fc-steps-progress__bar" data-step-bar="3"></span>
					</div>
					<div class="fc-steps-meta">
						<span class="fc-steps-meta__current"><?php esc_html_e( 'Langkah 1 dari 3', 'fresh-consultant' ); ?></span>
						<span class="fc-steps-meta__label"><?php esc_html_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?></span>
					</div>

					<div class="fc-form__notice" role="status" aria-live="polite" hidden></div>

					<!-- Langkah 1: Kebutuhan Pelatihan -->
					<fieldset class="fc-step is-active" data-step="1">
						<legend class="fc-step__title"><?php esc_html_e( 'Informasi Pelatihan', 'fresh-consultant' ); ?></legend>
						<div class="fc-form__row">
							<div class="fc-field">
								<label for="fc-s1-judul"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?></label>
								<input type="text" id="fc-s1-judul" name="judul" placeholder="<?php esc_attr_e( 'Masukan judul pelatihan', 'fresh-consultant' ); ?>" value="<?php echo isset( $_GET['pelatihan'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['pelatihan'] ) ) ) : ''; ?>">
								<span class="fc-field__error" hidden></span>
							</div>
							<div class="fc-field">
								<label for="fc-s1-jumlah"><?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?></label>
								<input type="text" id="fc-s1-jumlah" name="jumlah" placeholder="<?php esc_attr_e( 'Contoh : 10 Peserta', 'fresh-consultant' ); ?>" inputmode="numeric">
								<span class="fc-field__error" hidden></span>
							</div>
						</div>
						<div class="fc-field">
							<label for="fc-s1-perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
							<input type="text" id="fc-s1-perusahaan" name="perusahaan" placeholder="<?php esc_attr_e( 'Masukan nama perusahaan', 'fresh-consultant' ); ?>" required autocomplete="organization">
							<span class="fc-field__error" hidden></span>
						</div>
						<div class="fc-step__actions">
							<button type="button" class="fc-btn fc-btn--primary fc-step__next" data-next="2">
								<?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?> &rsaquo;
							</button>
						</div>
					</fieldset>

					<!-- Langkah 2: Data Diri -->
					<fieldset class="fc-step" data-step="2" hidden>
						<legend class="fc-step__title"><?php esc_html_e( 'Data Diri', 'fresh-consultant' ); ?></legend>
						<div class="fc-field">
							<label for="fc-s2-nama"><?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
							<input type="text" id="fc-s2-nama" name="nama" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh-consultant' ); ?>" required autocomplete="name">
							<span class="fc-field__error" hidden></span>
						</div>
						<div class="fc-form__row">
							<div class="fc-field">
								<label for="fc-s2-email"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
								<input type="email" id="fc-s2-email" name="email" placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'fresh-consultant' ); ?>" required autocomplete="email">
								<span class="fc-field__error" hidden></span>
							</div>
							<div class="fc-field">
								<label for="fc-s2-hp"><?php esc_html_e( 'No Hp', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
								<input type="tel" id="fc-s2-hp" name="no_hp" placeholder="<?php esc_attr_e( 'Masukkan nomor HP Anda', 'fresh-consultant' ); ?>" required autocomplete="tel">
								<span class="fc-field__error" hidden></span>
							</div>
						</div>
						<div class="fc-step__actions">
							<button type="button" class="fc-btn fc-btn--ghost fc-step__back" data-back="1">&lsaquo; <?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></button>
							<button type="button" class="fc-btn fc-btn--primary fc-step__next" data-next="3">
								<?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?> &rsaquo;
							</button>
						</div>
					</fieldset>

					<!-- Langkah 3: Konfirmasi -->
					<fieldset class="fc-step" data-step="3" hidden>
						<legend class="fc-step__title"><?php esc_html_e( 'Konfirmasi Pendaftaran', 'fresh-consultant' ); ?></legend>
						<dl class="fc-review" id="fc-review"></dl>
						<div class="fc-field">
							<label for="fc-s3-pesan"><?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?></label>
							<textarea id="fc-s3-pesan" name="pesan" rows="3" placeholder="<?php esc_attr_e( 'Tulis pesan Anda (opsional)', 'fresh-consultant' ); ?>"></textarea>
							<span class="fc-field__error" hidden></span>
						</div>
						<div class="fc-step__actions">
							<button type="button" class="fc-btn fc-btn--ghost fc-step__back" data-back="2">&lsaquo; <?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></button>
							<button type="submit" class="fc-btn fc-btn--primary fc-form__submit">
								<span class="fc-form__submit-label"><?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?></span>
							</button>
						</div>
					</fieldset>
				</form>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
