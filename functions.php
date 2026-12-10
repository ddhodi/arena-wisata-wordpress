<?php
/**
 * Fresh Consultant — functions.php
 *
 * Theme setup, assets, menus, Custom Post Type "pelatihan", taxonomies,
 * meta boxes, Customizer settings, AJAX registration handler and demo seeder.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_VERSION', '1.1.16' );
define( 'FC_DIR', get_template_directory() );
define( 'FC_URI', get_template_directory_uri() );

/* ---------------------------------------------------------------------------
 * Theme setup
 * ------------------------------------------------------------------------ */
function fc_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 64,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );

	add_image_size( 'fc-card', 360, 360, true );
	add_image_size( 'fc-hero', 1200, 800, true );

	register_nav_menus( array(
		'primary' => __( 'Menu Utama', 'fresh-consultant' ),
		'footer'  => __( 'Menu Footer', 'fresh-consultant' ),
	) );

	load_theme_textdomain( 'fresh-consultant', FC_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'fc_setup' );

/* ---------------------------------------------------------------------------
 * Assets
 * ------------------------------------------------------------------------ */
function fc_enqueue_assets() {
	// Google Fonts: Plus Jakarta Sans (system sans-serif fallback in CSS).
	wp_enqueue_style(
		'fc-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'fc-main', FC_URI . '/assets/css/main.css', array( 'fc-fonts' ), FC_VERSION );
	wp_enqueue_script( 'fc-main', FC_URI . '/assets/js/main.js', array(), FC_VERSION, true );

	// Data for the AJAX registration form.
	wp_localize_script( 'fc-main', 'fcAjax', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'fc_register_nonce' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );

/* ---------------------------------------------------------------------------
 * Custom Post Type: Pelatihan
 * ------------------------------------------------------------------------ */
function fc_register_pelatihan_cpt() {
	$labels = array(
		'name'               => __( 'Pelatihan', 'fresh-consultant' ),
		'singular_name'      => __( 'Pelatihan', 'fresh-consultant' ),
		'menu_name'          => __( 'Pelatihan', 'fresh-consultant' ),
		'add_new'            => __( 'Tambah Pelatihan', 'fresh-consultant' ),
		'add_new_item'       => __( 'Tambah Pelatihan Baru', 'fresh-consultant' ),
		'edit_item'          => __( 'Edit Pelatihan', 'fresh-consultant' ),
		'new_item'           => __( 'Pelatihan Baru', 'fresh-consultant' ),
		'view_item'          => __( 'Lihat Pelatihan', 'fresh-consultant' ),
		'all_items'          => __( 'Semua Pelatihan', 'fresh-consultant' ),
		'search_items'       => __( 'Cari Pelatihan', 'fresh-consultant' ),
		'not_found'          => __( 'Tidak ada pelatihan.', 'fresh-consultant' ),
		'not_found_in_trash' => __( 'Tidak ada pelatihan di tempat sampah.', 'fresh-consultant' ),
	);

	register_post_type( 'pelatihan', array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'has_archive'        => true,
		'rewrite'            => array( 'slug' => 'pelatihan' ),
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-welcome-learn-more',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
	) );

	// Kategori (mis. K3 & Safety, Manajemen, dll).
	register_taxonomy( 'kategori_pelatihan', 'pelatihan', array(
		'labels'            => array(
			'name'          => __( 'Kategori Pelatihan', 'fresh-consultant' ),
			'singular_name' => __( 'Kategori', 'fresh-consultant' ),
		),
		'hierarchical'      => true,
		'public'            => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'kategori-pelatihan' ),
	) );

	// Metode (Online / Tatap Muka).
	register_taxonomy( 'metode_pelatihan', 'pelatihan', array(
		'labels'            => array(
			'name'          => __( 'Metode', 'fresh-consultant' ),
			'singular_name' => __( 'Metode', 'fresh-consultant' ),
		),
		'hierarchical'      => true,
		'public'            => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'metode-pelatihan' ),
	) );

	// Sertifikasi (Sertifikasi / Non Sertifikasi) — dipakai untuk 2 section di beranda.
	register_taxonomy( 'sertifikasi_pelatihan', 'pelatihan', array(
		'labels'            => array(
			'name'          => __( 'Sertifikasi', 'fresh-consultant' ),
			'singular_name' => __( 'Sertifikasi', 'fresh-consultant' ),
		),
		'hierarchical'      => true,
		'public'            => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'sertifikasi-pelatihan' ),
	) );

	// Lokasi (Yogyakarta, Jakarta, ...).
	register_taxonomy( 'lokasi_pelatihan', 'pelatihan', array(
		'labels'            => array(
			'name'          => __( 'Lokasi', 'fresh-consultant' ),
			'singular_name' => __( 'Lokasi', 'fresh-consultant' ),
		),
		'hierarchical'      => true,
		'public'            => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'lokasi-pelatihan' ),
	) );
}
add_action( 'init', 'fc_register_pelatihan_cpt' );

/**
 * CPT privat untuk menampung submission form pendaftaran (hanya admin).
 */
function fc_register_pendaftaran_cpt() {
	register_post_type( 'pendaftaran', array(
		'labels'       => array(
			'name'          => __( 'Pendaftaran', 'fresh-consultant' ),
			'singular_name' => __( 'Pendaftaran', 'fresh-consultant' ),
			'all_items'     => __( 'Semua Pendaftaran', 'fresh-consultant' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'menu_icon'    => 'dashicons-clipboard',
		'supports'     => array( 'title' ),
		'capabilities' => array(
			'create_posts' => 'manage_options',
		),
		'map_meta_cap' => true,
	) );
}
add_action( 'init', 'fc_register_pendaftaran_cpt' );

/* ---------------------------------------------------------------------------
 * Admin: kolom daftar Pendaftaran + kotak detail di layar edit
 * ------------------------------------------------------------------------ */
/**
 * Daftar Pendaftaran di wp-admin sebelumnya hanya menampilkan kolom Judul
 * dan Tanggal — data form (perusahaan, email, No HP, pesan) memang tersimpan
 * sebagai post meta, tapi tidak terlihat tanpa membuka tiap entri. Kolom di
 * bawah menampilkannya langsung di tabel daftar.
 */
function fc_pendaftaran_columns( $columns ) {
	return array(
		'cb'         => $columns['cb'],
		'title'      => $columns['title'],
		'perusahaan' => __( 'Nama Perusahaan', 'fresh-consultant' ),
		'email'      => __( 'Email', 'fresh-consultant' ),
		'no_hp'      => __( 'No HP', 'fresh-consultant' ),
		'pesan'      => __( 'Pesan', 'fresh-consultant' ),
		'date'       => $columns['date'],
	);
}
add_filter( 'manage_pendaftaran_posts_columns', 'fc_pendaftaran_columns' );

function fc_pendaftaran_custom_column( $column, $post_id ) {
	$value = get_post_meta( $post_id, '_fc_' . $column, true );
	if ( '' === $value ) {
		echo '—';
		return;
	}
	switch ( $column ) {
		case 'email':
			echo '<a href="' . esc_url( 'mailto:' . $value ) . '">' . esc_html( $value ) . '</a>';
			break;
		case 'no_hp':
			echo '<a href="' . esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $value ) ) . '">' . esc_html( $value ) . '</a>';
			break;
		case 'pesan':
			echo esc_html( fc_limit_words( $value, 8 ) );
			break;
		default:
			echo esc_html( $value );
			break;
	}
}
add_action( 'manage_pendaftaran_posts_custom_column', 'fc_pendaftaran_custom_column', 10, 2 );

/**
 * Kotak detail read-only di layar edit Pendaftaran: menampilkan SEMUA field
 * yang dikirim form (tanpa input, supaya tidak bisa teredit tidak sengaja).
 */
function fc_add_pendaftaran_meta_box() {
	add_meta_box(
		'fc_pendaftaran_detail',
		__( 'Detail Pendaftaran', 'fresh-consultant' ),
		'fc_render_pendaftaran_meta_box',
		'pendaftaran',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'fc_add_pendaftaran_meta_box' );

function fc_render_pendaftaran_meta_box( $post ) {
	$fields = array(
		'_fc_nama'       => __( 'Nama Lengkap', 'fresh-consultant' ),
		'_fc_perusahaan' => __( 'Nama Perusahaan', 'fresh-consultant' ),
		'_fc_email'      => __( 'Email', 'fresh-consultant' ),
		'_fc_no_hp'      => __( 'No HP', 'fresh-consultant' ),
		'_fc_judul'      => __( 'Judul Pelatihan', 'fresh-consultant' ),
		'_fc_jumlah'     => __( 'Jumlah Peserta', 'fresh-consultant' ),
		'_fc_pesan'      => __( 'Pesan', 'fresh-consultant' ),
	);
	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $key => $label ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>';
		if ( '' === $value ) {
			echo '—';
		} elseif ( '_fc_email' === $key ) {
			echo '<a href="' . esc_url( 'mailto:' . $value ) . '">' . esc_html( $value ) . '</a>';
		} elseif ( '_fc_no_hp' === $key ) {
			echo '<a href="' . esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $value ) ) . '">' . esc_html( $value ) . '</a>';
		} elseif ( '_fc_pesan' === $key ) {
			echo nl2br( esc_html( $value ) );
		} else {
			echo esc_html( $value );
		}
		echo '</td></tr>';
	}
	echo '<tr><th scope="row">' . esc_html__( 'Tanggal Kirim', 'fresh-consultant' ) . '</th><td>' . esc_html( get_the_date( '', $post ) . ' ' . get_the_time( '', $post ) ) . '</td></tr>';
	echo '</tbody></table>';
	echo '<p class="description">' . esc_html__( 'Data ini hanya untuk dibaca — dikirim melalui formulir pendaftaran di situs.', 'fresh-consultant' ) . '</p>';
}

/* ---------------------------------------------------------------------------
 * Meta box: detail pelatihan
 * ------------------------------------------------------------------------ */
function fc_pelatihan_meta_fields() {
	return array(
		'_fc_tanggal'        => __( 'Tanggal (teks, mis. 12 September 2026)', 'fresh-consultant' ),
		'_fc_tanggal_jadwal' => __( 'Tanggal jadwal (mis. 12 - 16 Agustus 2026)', 'fresh-consultant' ),
		'_fc_tempat'         => __( 'Tempat', 'fresh-consultant' ),
		'_fc_kota'           => __( 'Kota', 'fresh-consultant' ),
		'_fc_badge'          => __( 'Badge (mis. Online)', 'fresh-consultant' ),
		'_fc_sertifikat'     => __( 'Teks badge sertifikat (mis. Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi))', 'fresh-consultant' ),
	);
}

function fc_add_pelatihan_meta_box() {
	add_meta_box(
		'fc_pelatihan_detail',
		__( 'Detail Pelatihan', 'fresh-consultant' ),
		'fc_render_pelatihan_meta_box',
		'pelatihan',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'fc_add_pelatihan_meta_box' );

function fc_render_pelatihan_meta_box( $post ) {
	wp_nonce_field( 'fc_pelatihan_meta', 'fc_pelatihan_meta_nonce' );
	foreach ( fc_pelatihan_meta_fields() as $key => $label ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<p><label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br>';
		echo '<input type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" class="widefat"></p>';
	}
}

function fc_save_pelatihan_meta( $post_id ) {
	if ( ! isset( $_POST['fc_pelatihan_meta_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_pelatihan_meta_nonce'] ) ), 'fc_pelatihan_meta' )
	) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( fc_pelatihan_meta_fields() as $key => $label ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan_meta' );

/* ---------------------------------------------------------------------------
 * Helpers
 * ------------------------------------------------------------------------ */

/** Ambil meta pelatihan dengan fallback aman. */
function fc_meta( $post_id, $key, $default = '' ) {
	$value = get_post_meta( $post_id, $key, true );
	return '' !== $value ? $value : $default;
}

/** Istilah pertama sebuah taksonomi untuk satu post (atau string kosong). */
function fc_first_term_name( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return '';
	}
	return $terms[0]->name;
}

/**
 * Batasi teks ke N kata pertama, tambah " ..." bila terpotong.
 *
 * CATATAN 5-vs-7 kata: permintaan awal menyebut "maksimal 5 kata pertama",
 * tetapi contoh yang diberikan — "Pembinaan dan Sertifikasi Tenaga Kerja
 * Bangunan Tinggi ..." — dihitung adalah 7 kata (Pembinaan-1 dan-2
 * Sertifikasi-3 Tenaga-4 Kerja-5 Bangunan-6 Tinggi-7), dan desain 1.1
 * sendiri juga memotong judul itu tepat setelah kata "Tinggi". Jadi batas
 * default adalah 7 kata agar sesuai contoh dan desain. Ubah dalam satu
 * tempat lewat filter 'fc_card_title_words'.
 */
function fc_limit_words( $text, $limit = null ) {
	if ( null === $limit ) {
		$limit = (int) apply_filters( 'fc_card_title_words', 7 );
	}
	$limit = max( 1, $limit );
	$text  = trim( wp_strip_all_tags( (string) $text ) );
	if ( '' === $text ) {
		return '';
	}
	$words = preg_split( '/\s+/u', $text );
	if ( count( $words ) <= $limit ) {
		return $text;
	}
	return implode( ' ', array_slice( $words, 0, $limit ) ) . ' ...';
}

/**
 * Query pelatihan untuk listing + filter (dipakai front-page & archive).
 * Mendukung: kata kunci (s), kategori, metode, sertifikasi, lokasi, urutan.
 */
function fc_get_pelatihan_query( $args = array() ) {
	$defaults = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 9,
		'paged'          => max( 1, get_query_var( 'paged', 1 ) ),
	);
	$query_args = wp_parse_args( $args, $defaults );

	$tax_query = array();
	$tax_map   = array(
		'kategori'    => 'kategori_pelatihan',
		'metode'      => 'metode_pelatihan',
		'sertifikasi' => 'sertifikasi_pelatihan',
		'lokasi'      => 'lokasi_pelatihan',
	);
	foreach ( $tax_map as $param => $taxonomy ) {
		if ( ! empty( $_GET[ $param ] ) ) {
			$slug = sanitize_text_field( wp_unslash( $_GET[ $param ] ) );
			if ( 'semua' !== $slug ) {
				$tax_query[] = array(
					'taxonomy' => $taxonomy,
					'field'    => 'slug',
					'terms'    => $slug,
				);
			}
		}
	}
	if ( count( $tax_query ) > 1 ) {
		$tax_query['relation'] = 'AND';
	}
	if ( ! empty( $tax_query ) ) {
		$query_args['tax_query'] = $tax_query;
	}

	if ( ! empty( $_GET['s'] ) ) {
		$query_args['s'] = sanitize_text_field( wp_unslash( $_GET['s'] ) );
	}

	if ( ! empty( $_GET['urutkan'] ) ) {
		$order = sanitize_text_field( wp_unslash( $_GET['urutkan'] ) );
		if ( 'terlama' === $order ) {
			$query_args['order'] = 'ASC';
		} elseif ( 'judul-az' === $order ) {
			$query_args['orderby'] = 'title';
			$query_args['order']   = 'ASC';
		} elseif ( 'judul-za' === $order ) {
			$query_args['orderby'] = 'title';
			$query_args['order']   = 'DESC';
		}
	}

	return new WP_Query( $query_args );
}

/** Opsi <select> filter dari sebuah taksonomi (dipakai di form filter). */
function fc_filter_options( $taxonomy, $param, $label ) {
	$terms    = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false ) );
	$selected = isset( $_GET[ $param ] ) ? sanitize_text_field( wp_unslash( $_GET[ $param ] ) ) : '';
	echo '<label class="fc-filter"><span class="screen-reader-text">' . esc_html( $label ) . '</span>';
	echo '<select name="' . esc_attr( $param ) . '" aria-label="' . esc_attr( $label ) . '">';
	echo '<option value="semua">' . esc_html( $label ) . '</option>';
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			printf(
				'<option value="%s" %s>%s</option>',
				esc_attr( $term->slug ),
				selected( $selected, $term->slug, false ),
				esc_html( $term->name )
			);
		}
	}
	echo '</select></label>';
}

/* ---------------------------------------------------------------------------
 * Customizer: hero, kontak
 * ------------------------------------------------------------------------ */
function fc_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'fc_hero', array(
		'title'    => __( 'Hero Beranda', 'fresh-consultant' ),
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'fc_hero_eyebrow', array(
		'default'           => __( 'Program Pelatihan', 'fresh-consultant' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'fc_hero_eyebrow', array(
		'label'   => __( 'Eyebrow hero', 'fresh-consultant' ),
		'section' => 'fc_hero',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'fc_hero_title', array(
		'default'           => __( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'fc_hero_title', array(
		'label'   => __( 'Judul hero', 'fresh-consultant' ),
		'section' => 'fc_hero',
		'type'    => 'text',
	) );

	$wp_customize->add_section( 'fc_kontak', array(
		'title'    => __( 'Kontak Perusahaan', 'fresh-consultant' ),
		'priority' => 31,
	) );

	$kontak = array(
		'fc_phone'   => array( __( 'Telepon', 'fresh-consultant' ), '(0274) 422-1986' ),
		'fc_email'   => array( __( 'Email', 'fresh-consultant' ), 'fresh_consultant@yahoo.com' ),
		'fc_address' => array( __( 'Alamat', 'fresh-consultant' ), 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162' ),
	);
	foreach ( $kontak as $setting => $data ) {
		list( $label, $default ) = $data;
		$wp_customize->add_setting( $setting, array(
			'default'           => $default,
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( $setting, array(
			'label'   => $label,
			'section' => 'fc_kontak',
			'type'    => 'text',
		) );
	}
}
add_action( 'customize_register', 'fc_customize_register' );

/* ---------------------------------------------------------------------------
 * AJAX: form pendaftaran (dipakai single-pelatihan + halaman pendaftaran)
 * ------------------------------------------------------------------------ */
function fc_handle_register() {
	check_ajax_referer( 'fc_register_nonce', 'nonce' );

	$fields = array(
		'nama'        => 'nama_lengkap',
		'perusahaan'  => 'nama_perusahaan',
		'email'       => 'email',
		'no_hp'       => 'no_hp',
		'judul'       => 'judul_pelatihan',
		'pesan'       => 'pesan',
		'jumlah'      => 'jumlah_peserta',
	);
	$data   = array();
	$errors = array();

	foreach ( $fields as $post_key => $label ) {
		$raw = isset( $_POST[ $post_key ] ) ? wp_unslash( $_POST[ $post_key ] ) : '';
		$data[ $post_key ] = ( 'email' === $post_key )
			? sanitize_email( $raw )
			: sanitize_text_field( $raw );
	}

	// Validasi wajib.
	$required = array( 'nama', 'perusahaan', 'email', 'no_hp', 'judul' );
	foreach ( $required as $key ) {
		if ( '' === $data[ $key ] ) {
			$errors[ $key ] = __( 'Field ini wajib diisi.', 'fresh-consultant' );
		}
	}
	if ( '' !== $data['email'] && ! is_email( $data['email'] ) ) {
		$errors['email'] = __( 'Format email tidak valid.', 'fresh-consultant' );
	}
	if ( '' !== $data['no_hp'] && ! preg_match( '/^[0-9+\-\s()]{8,20}$/', $data['no_hp'] ) ) {
		$errors['no_hp'] = __( 'Nomor HP tidak valid (8-20 digit).', 'fresh-consultant' );
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error( array(
			'message' => __( 'Mohon periksa kembali isian Anda.', 'fresh-consultant' ),
			'errors'  => $errors,
		) );
	}

	// Simpan sebagai post privat "pendaftaran" agar admin bisa melihatnya.
	$post_id = wp_insert_post( array(
		'post_type'   => 'pendaftaran',
		'post_title'  => $data['nama'] . ' — ' . $data['judul'],
		'post_status' => 'private',
	) );

	// Kalau penyimpanan gagal, JANGAN kirim email atau pesan sukses — beri
	// tahu user supaya mencoba lagi (sebelumnya insert yang gagal tetap
	// mengirim email + pesan sukses).
	if ( ! $post_id || is_wp_error( $post_id ) ) {
		wp_send_json_error( array(
			'message' => __( 'Pendaftaran gagal disimpan. Silakan coba lagi.', 'fresh-consultant' ),
		) );
	}

	foreach ( $data as $key => $value ) {
		update_post_meta( $post_id, '_fc_' . $key, $value );
	}

	// Kirim email ke admin (opsional, gagal kirim tidak menggagalkan submit).
	$admin_email = get_option( 'admin_email' );
	$subject     = sprintf( __( 'Pendaftaran Pelatihan Baru: %s', 'fresh-consultant' ), $data['judul'] );
	$body        = sprintf(
		"Nama Lengkap: %s\nPerusahaan: %s\nEmail: %s\nNo HP: %s\nJudul Pelatihan: %s\nJumlah Peserta: %s\nPesan: %s\n",
		$data['nama'],
		$data['perusahaan'],
		$data['email'],
		$data['no_hp'],
		$data['judul'],
		$data['jumlah'],
		$data['pesan']
	);
	wp_mail( $admin_email, $subject, $body );

	wp_send_json_success( array(
		'message' => __( 'Pendaftaran Anda berhasil dikirim. Tim kami akan segera menghubungi Anda.', 'fresh-consultant' ),
	) );
}
add_action( 'wp_ajax_fc_register', 'fc_handle_register' );
add_action( 'wp_ajax_nopriv_fc_register', 'fc_handle_register' );

/* ---------------------------------------------------------------------------
 * Demo content seeder (sekali, saat tema diaktifkan)
 * ------------------------------------------------------------------------ */
/**
 * Hitung jumlah post demo dengan triple (judul, tanggal, kota) + term tertentu.
 *
 * Dipakai seeder agar tidak pernah membuat duplikat: generator demo hanya
 * punya 5 tanggal × 4 kota = 20 kombinasi, dan untuk target 60 tiap
 * kombinasi muncul maksimal 3x — slot yang kombinasinya sudah penuh
 * dilewati saat top-up.
 */
function fc_demo_triple_count( $title, $date, $city, $term_slug ) {
	global $wpdb;
	return (int) $wpdb->get_var( $wpdb->prepare(
		"SELECT COUNT(*) FROM {$wpdb->posts} p
		INNER JOIN {$wpdb->postmeta} m1 ON m1.post_id = p.ID AND m1.meta_key = '_fc_tanggal' AND m1.meta_value = %s
		INNER JOIN {$wpdb->postmeta} m2 ON m2.post_id = p.ID AND m2.meta_key = '_fc_kota' AND m2.meta_value = %s
		INNER JOIN {$wpdb->term_relationships} tr ON tr.object_id = p.ID
		INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id AND tt.taxonomy = 'sertifikasi_pelatihan'
		INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id AND t.slug = %s
		WHERE p.post_type = 'pelatihan' AND p.post_status = 'publish' AND p.post_title = %s",
		$date,
		$city,
		$term_slug,
		$title
	) );
}

/**
 * Hapus satu post demo beserta thumbnail-nya bila attachment tidak dipakai
 * post lain (menghindari _thumbnail_id menggantung).
 */
function fc_delete_demo_post( $post_id ) {
	global $wpdb;
	$thumb_id = get_post_thumbnail_id( $post_id );
	wp_delete_post( $post_id, true );
	if ( $thumb_id ) {
		$still_used = (int) $wpdb->get_var( $wpdb->prepare(
			"SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = '_thumbnail_id' AND meta_value = %d",
			$thumb_id
		) );
		if ( 0 === $still_used ) {
			wp_delete_attachment( $thumb_id, true );
		}
	}
}

/**
 * Apakah sebuah file attachment adalah placeholder grafis prosedural lama
 * (thumb-1/2/3.jpg, worker.jpg, hero-detail.jpg) yang harus diganti foto
 * pekerja kiriman user (thumb-training.jpg)?
 *
 * PENTING: namanya dicocokkan dengan regex, bukan perbandingan persis —
 * `wp_upload_bits()` (dipakai `fc_attach_theme_image()`) menambahkan
 * sufiks angka bila nama file sudah ada di uploads, sehingga attachment
 * placeholder lama di instalasi user kebanyakan bernama `thumb-1-1.jpg`,
 * `thumb-2-3.jpg`, dst. Cek persis `in_array( basename, [thumb-1.jpg,
 * ...] )` di migrasi v1.1.0 melewatkan semua varian bersufiks itu — itulah
 * kenapa kartu-kartu lama tetap menampilkan grafis lingkaran biru walau
 * migrasi v1.1.0 dan v1.1.2 sudah berjalan.
 *
 * @param string|false $file Path file attachment (hasil get_attached_file()).
 * @return bool True bila file adalah placeholder lama.
 */
function fc_is_old_placeholder_thumb( $file ) {
	if ( ! $file ) {
		return false;
	}
	return (bool) preg_match( '/^(thumb-[123]|worker|hero-detail)(-\d+)?\.(jpg|jpeg|png)$/i', basename( $file ) );
}

/**
 * Migrasi satu kali v1.1.2 — dijalankan sekali saat versi tema berubah,
 * sebelum top-up seeder, supaya top-up menghitung dari data yang bersih.
 *
 * 1. Dedupe: hapus duplikat post demo (judul + tanggal + kota + term sama).
 *    Tiap grup dipertahankan maksimal 3 post tertua (1 untuk TKBT yang
 *    judulnya unik) — 3 adalah jumlah maksimum tiap kombinasi menurut
 *    generator untuk target 60. Setelah itu tiap term dipangkas ke tepat
 *    60 post (hapus "Pelatihan Ahli K3 Umum" terbaru yang berlebih, TKBT
 *    tidak pernah dihapus). Hanya 2 judul demo yang disentuh; pelatihan
 *    asli milik user tidak pernah dihapus.
 * 2. Pin TKBT: post TKBT diberi meta _fc_featured = 1 agar selalu jadi
 *    kartu pertama di halaman 1 section Sertifikasi.
 * 3. Perbaiki thumbnail: post pelatihan yang _thumbnail_id-nya menggantung
 *    (attachment tidak ada / file tidak ada di disk) dibersihkan lalu
 *    dipasangi ulang thumb-training.jpg; post tanpa thumbnail sama sekali
 *    juga dipasangi. Bila pemasangan gagal, meta dibiarkan kosong supaya
 *    fallback template (thumb-training.jpg) yang tampil.
 *
 * Idempotent: bila proses terpotong sebelum flag tersimpan, migrasi akan
 * diulang pada kunjungan wp-admin berikutnya tanpa efek samping.
 */
function fc_migrate_1_1_2() {
	if ( get_option( 'fc_migration_112_done' ) ) {
		return;
	}

	global $wpdb;
	$tkbt_title = 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI';
	$demo_title = 'Pelatihan Ahli K3 Umum';

	// 1a. Dedupe post demo per grup (judul, tanggal, kota, term).
	$rows = $wpdb->get_results( $wpdb->prepare(
		"SELECT p.ID AS id, p.post_title AS title, p.post_date AS post_date,
			MAX(CASE WHEN pm.meta_key = '_fc_tanggal' THEN pm.meta_value END) AS tanggal,
			MAX(CASE WHEN pm.meta_key = '_fc_kota' THEN pm.meta_value END) AS kota,
			t.slug AS term_slug
		FROM {$wpdb->posts} p
		LEFT JOIN {$wpdb->postmeta} pm ON pm.post_id = p.ID AND pm.meta_key IN ('_fc_tanggal', '_fc_kota')
		LEFT JOIN {$wpdb->term_relationships} tr ON tr.object_id = p.ID
		LEFT JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id AND tt.taxonomy = 'sertifikasi_pelatihan'
		LEFT JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
		WHERE p.post_type = 'pelatihan' AND p.post_status = 'publish'
			AND p.post_title IN (%s, %s)
		GROUP BY p.ID
		ORDER BY p.post_date ASC, p.ID ASC",
		$demo_title,
		$tkbt_title
	) );
	if ( is_array( $rows ) ) {
		$groups = array();
		foreach ( $rows as $row ) {
			$key = $row->title . '|' . (string) $row->tanggal . '|' . (string) $row->kota . '|' . (string) $row->term_slug;
			$groups[ $key ][] = (int) $row->id;
		}
		foreach ( $groups as $key => $ids ) {
			$is_tkbt = ( 0 === strpos( $key, $tkbt_title ) );
			$keep    = $is_tkbt ? 1 : 3;
			foreach ( array_slice( $ids, $keep ) as $del_id ) {
				fc_delete_demo_post( $del_id );
			}
		}
	}

	// 1b. Pangkas tiap term ke tepat 60 post (hapus Ahli K3 Umum terbaru yang berlebih).
	foreach ( array( 'sertifikasi', 'non-sertifikasi' ) as $tslug ) {
		$total = (int) $wpdb->get_var( $wpdb->prepare(
			"SELECT COUNT(*) FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->term_relationships} tr ON tr.object_id = p.ID
			INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id AND tt.taxonomy = 'sertifikasi_pelatihan'
			INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id AND t.slug = %s
			WHERE p.post_type = 'pelatihan' AND p.post_status = 'publish'",
			$tslug
		) );
		$over = $total - 60;
		if ( $over > 0 ) {
			$newest = $wpdb->get_col( $wpdb->prepare(
				"SELECT p.ID FROM {$wpdb->posts} p
				INNER JOIN {$wpdb->term_relationships} tr ON tr.object_id = p.ID
				INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id AND tt.taxonomy = 'sertifikasi_pelatihan'
				INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id AND t.slug = %s
				WHERE p.post_type = 'pelatihan' AND p.post_status = 'publish'
					AND p.post_title = %s
				ORDER BY p.post_date DESC, p.ID DESC LIMIT %d",
				$tslug,
				$demo_title,
				$over
			) );
			foreach ( $newest as $del_id ) {
				fc_delete_demo_post( (int) $del_id );
			}
		}
	}

	// 2. Pin TKBT sebagai pelatihan unggulan.
	$tkbt = get_page_by_title( $tkbt_title, OBJECT, 'pelatihan' );
	if ( $tkbt ) {
		update_post_meta( $tkbt->ID, '_fc_featured', 1 );
	}

	// 3. Perbaiki thumbnail semua post pelatihan.
	$all_ids = get_posts( array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	) );
	foreach ( $all_ids as $pid ) {
		$thumb_id = get_post_thumbnail_id( $pid );
		if ( $thumb_id ) {
			$file = get_attached_file( $thumb_id );
			if ( ! get_post( $thumb_id ) || ! $file || ! file_exists( $file ) ) {
				delete_post_thumbnail( $pid );
				$thumb_id = 0;
			}
		}
		if ( ! $thumb_id ) {
			fc_attach_theme_image( $pid, FC_DIR . '/assets/images/thumb-training.jpg' );
		}
	}

	update_option( 'fc_migration_112_done', 1 );
}

/**
 * Migrasi satu kali v1.1.5 — ganti SEMUA thumbnail placeholder lama yang
 * masih tersisa pada post demo dengan foto pekerja kiriman user.
 *
 * Root cause yang diperbaiki: migrasi v1.1.0 hanya mengenali nama file
 * persis `thumb-1.jpg` / `thumb-2.jpg` / `thumb-3.jpg`, padahal
 * `wp_upload_bits()` menambahkan sufiks angka (`thumb-1-1.jpg`,
 * `thumb-2-3.jpg`, ...) sehingga sebagian besar attachment placeholder
 * lama lolos dari penggantian. Migrasi v1.1.2 langkah 3 pun hanya
 * memperbaiki thumbnail yang *menggantung* (attachment/file tidak ada),
 * sementara placeholder bersufiks adalah file yang valid — jadi ikut
 * lolos, dan template ikut menampilkannya karena attachment-nya memang
 * ada. Polanya cocok dengan laporan user: kartu-kartu awal (post baru,
 * thumb-training.jpg) benar, kartu lama di halaman 2–5 masih grafis biru.
 *
 * Perilaku: untuk tiap post demo (hanya 2 judul demo — pelatihan asli
 * milik user TIDAK disentuh), bila `_thumbnail_id` menunjuk attachment
 * placeholder lama (dicek `fc_is_old_placeholder_thumb()`, termasuk
 * varian bersufiks), attachment rusak, atau file tidak ada di disk,
 * thumbnail dibersihkan lalu dipasangi ulang `thumb-training.jpg`.
 * Post tanpa thumbnail sama sekali juga dipasangi. Bila pemasangan
 * gagal, meta dibiarkan kosong supaya fallback template yang tampil.
 *
 * Idempotent: dijaga flag `fc_migration_115_done`; bila terpotong,
 * pengulangan aman.
 */
function fc_migrate_1_1_5() {
	if ( get_option( 'fc_migration_115_done' ) ) {
		return;
	}

	global $wpdb;
	$demo_titles = array(
		'Pelatihan Ahli K3 Umum',
		'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
	);

	$ids = get_posts( array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	) );
	// Saring berdasarkan judul (hanya post demo yang disentuh).
	foreach ( $ids as $pid ) {
		$post = get_post( $pid );
		if ( ! $post || ! in_array( $post->post_title, $demo_titles, true ) ) {
			continue;
		}
		$thumb_id = get_post_thumbnail_id( $pid );
		$needs_fix = false;
		if ( $thumb_id ) {
			$file = get_attached_file( $thumb_id );
			if ( ! get_post( $thumb_id ) || ! $file || ! file_exists( $file ) || fc_is_old_placeholder_thumb( $file ) ) {
				$needs_fix = true;
			}
		} else {
			$needs_fix = true;
		}
		if ( ! $needs_fix ) {
			continue;
		}
		if ( $thumb_id ) {
			// Hapus attachment lama bila tidak dipakai post lain, supaya
			// tidak ada _thumbnail_id menggantung yang tertinggal.
			$users = (int) $wpdb->get_var( $wpdb->prepare(
				"SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = '_thumbnail_id' AND meta_value = %d",
				$thumb_id
			) );
			if ( $users <= 1 ) {
				wp_delete_attachment( $thumb_id, true );
			} else {
				delete_post_thumbnail( $pid );
			}
		}
		fc_attach_theme_image( $pid, FC_DIR . '/assets/images/thumb-training.jpg' );
	}

	update_option( 'fc_migration_115_done', 1 );
}

/**
 * Migrasi satu kali v1.1.6 — jamin TKBT selalu pertama di halaman 1
 * section Sertifikasi, apa pun keadaan flag-nya di instalasi user.
 *
 * Kenapa diperlukan: pinning v1.1.2 mengandalkan meta `_fc_featured` yang
 * dipasang migrasi v1.1.2 / seeder saat TKBT dibuat. Bila instalasi user
 * tidak pernah menjalankan migrasi itu (mis. tema di-update dengan cara
 * mengganti file manual tanpa kunjungan wp-admin sesudahnya, atau judul
 * TKBT sempat diubah di wp-admin sehingga `get_page_by_title()` dengan
 * judul persis tidak menemukannya), flag tidak ada dan TKBT kembali
 * tenggelam diurut tanggal DESC.
 *
 * 1. Cari TKBT berdasarkan judul persis; bila tidak ketemu, cari dengan
 *    LIKE '%Tenaga Kerja Bangunan Tinggi (TKBT)%' (menangkap judul yang
 *    sempat diedit). Pasang `_fc_featured = 1` pada semua yang cocok.
 * 2. Hapus `_fc_featured` dari semua post pelatihan LAIN, supaya tidak
 *    ada post lain yang bisa menyalip TKBT di urutan featured (di antara
 *    post ber-flag, urutan lanjutannya tanggal DESC, dan TKBT adalah post
 *    tertua — jadi flag nyasar di post lain pun bisa menggesernya).
 * 3. Jaring pengaman terakhir ada di query: filter `posts_orderby`
 *    (`fc_tkbt_first_orderby`) menaruh judul TKBT persis di urutan
 *    pertama walau flag hilang sekalipun.
 *
 * Idempotent: dijaga flag `fc_migration_116_done`; bila terpotong,
 * pengulangan aman. Hanya post pelatihan yang disentuh.
 */
function fc_migrate_1_1_6() {
	if ( get_option( 'fc_migration_116_done' ) ) {
		return;
	}

	global $wpdb;
	$tkbt_title = 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI';

	// 1. Cari TKBT: judul persis dulu, fallback LIKE bila judul sempat diedit.
	$tkbt_ids = array();
	$tkbt     = get_page_by_title( $tkbt_title, OBJECT, 'pelatihan' );
	if ( $tkbt ) {
		$tkbt_ids[] = (int) $tkbt->ID;
	} else {
		$like  = '%' . $wpdb->esc_like( 'Tenaga Kerja Bangunan Tinggi (TKBT)' ) . '%';
		$found = $wpdb->get_col( $wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'pelatihan' AND post_status = 'publish' AND post_title LIKE %s",
			$like
		) );
		foreach ( (array) $found as $fid ) {
			$tkbt_ids[] = (int) $fid;
		}
	}

	// 2. Hapus flag dari semua post pelatihan, lalu pasang kembali ke TKBT.
	$wpdb->query(
		"DELETE pm FROM {$wpdb->postmeta} pm
		INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
		WHERE pm.meta_key = '_fc_featured' AND p.post_type = 'pelatihan'"
	);
	foreach ( $tkbt_ids as $tid ) {
		update_post_meta( $tid, '_fc_featured', 1 );
	}

	update_option( 'fc_migration_116_done', 1 );
}

/**
 * Demo content seeder — idempotent dan bisa "top-up".
 *
 * Target: 60 pelatihan Sertifikasi + 60 Non Sertifikasi (120 total) agar
 * pagination per section di beranda benar-benar 1-5 (12 kartu/halaman
 * = 5 halaman per section, sesuai desain). Dijalankan saat tema diaktifkan
 * DAN saat versi seeder tertinggal (mis. instalasi v1.0.4 sudah punya 60
 * pelatihan — update tema ke v1.1.0 akan menambah sisanya otomatis).
 * Sejak v1.1.0 semua demo memakai foto asli kiriman user
 * (thumb-training.jpg); featured image placeholder lama (thumb-1/2/3.jpg)
 * pada post demo yang sudah ada diganti otomatis ke foto tersebut.
 * Sejak v1.1.2: top-up memakai kunci transient (anti dobel-jalan paralel)
 * dan cek triple (judul+tanggal+kota, max 3x per kombinasi) sebelum menyisip,
 * sehingga seeder tidak bisa lagi membuat duplikat walau terpicu dua kali;
 * migrasi satu kali v1.1.2 membersihkan duplikat lama, mem-pin TKBT, dan
 * memperbaiki thumbnail yang menggantung.
 */
function fc_seed_demo_content() {
	global $wpdb;

	// Kunci anti dobel-jalan: admin_init bisa terpanggil paralel (AJAX/heartbeat)
	// saat versi masih tertinggal; tanpa kunci, dua proses bisa menghitung dan
	// menyisip batch yang sama secara bersamaan.
	if ( get_transient( 'fc_seeding_lock' ) ) {
		return;
	}
	set_transient( 'fc_seeding_lock', 1, 5 * MINUTE_IN_SECONDS );

	// Migrasi satu kali v1.1.2 (dedupe demo, pin TKBT, perbaiki thumbnail) —
	// jalan dulu supaya top-up menghitung dari data yang sudah bersih.
	fc_migrate_1_1_2();
	// Migrasi satu kali v1.1.5 — ganti thumbnail placeholder lama yang
	// masih tersisa (termasuk varian nama bersufiks angka) dengan foto
	// pekerja kiriman user, sebelum top-up menghitung jumlah post.
	fc_migrate_1_1_5();
	// Migrasi satu kali v1.1.6 — jamin TKBT ter-pin pertama di halaman 1
	// Sertifikasi (pasang ulang flag, bersihkan flag nyasar di post lain).
	fc_migrate_1_1_6();

	// Pastikan term taksonomi ada.
	$terms = array(
		'kategori_pelatihan'    => array( 'K3 & Safety' ),
		'metode_pelatihan'      => array( 'Online', 'Tatap Muka' ),
		'sertifikasi_pelatihan' => array( 'Sertifikasi', 'Non Sertifikasi' ),
		'lokasi_pelatihan'      => array( 'Yogyakarta', 'Jakarta', 'Surabaya', 'Bandung' ),
	);
	$term_ids = array();
	foreach ( $terms as $taxonomy => $names ) {
		foreach ( $names as $name ) {
			$term = term_exists( $name, $taxonomy );
			if ( ! $term ) {
				$term = wp_insert_term( $name, $taxonomy );
			}
			if ( ! is_wp_error( $term ) ) {
				$term_ids[ $taxonomy ][ $name ] = (int) $term['term_id'];
			}
		}
	}

	// Pastikan pelatihan unggulan TKBT Tingkat 2 selalu ada (satu saja).
	$tkbt_title = 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI';
	$tkbt       = get_page_by_title( $tkbt_title, OBJECT, 'pelatihan' );
	if ( ! $tkbt ) {
		$tkbt_id = wp_insert_post( array(
			'post_type'    => 'pelatihan',
			'post_title'   => $tkbt_title,
			'post_status'  => 'publish',
			'post_content' => __( 'Pelatihan ini dirancang untuk membekali peserta dengan pengetahuan dan keterampilan bekerja dengan aman dalam setiap situasi kerja, termasuk bekerja di ketinggian, sesuai standar K3 yang berlaku.', 'fresh-consultant' ),
			'post_excerpt' => __( 'Pelatihan K3 & Safety di Yogyakarta.', 'fresh-consultant' ),
		) );
		if ( ! is_wp_error( $tkbt_id ) && $tkbt_id ) {
			wp_set_object_terms( $tkbt_id, array( $term_ids['kategori_pelatihan']['K3 & Safety'] ), 'kategori_pelatihan' );
			wp_set_object_terms( $tkbt_id, array( $term_ids['metode_pelatihan']['Online'] ), 'metode_pelatihan' );
			wp_set_object_terms( $tkbt_id, array( $term_ids['sertifikasi_pelatihan']['Sertifikasi'] ), 'sertifikasi_pelatihan' );
			wp_set_object_terms( $tkbt_id, array( $term_ids['lokasi_pelatihan']['Yogyakarta'] ), 'lokasi_pelatihan' );
			update_post_meta( $tkbt_id, '_fc_tanggal', '12 September 2026' );
			update_post_meta( $tkbt_id, '_fc_tanggal_jadwal', '12 - 16 Agustus 2026' );
			update_post_meta( $tkbt_id, '_fc_tempat', '-' );
			update_post_meta( $tkbt_id, '_fc_kota', 'Yogyakarta' );
			update_post_meta( $tkbt_id, '_fc_badge', 'Online' );
			update_post_meta( $tkbt_id, '_fc_featured', 1 );
			update_post_meta( $tkbt_id, '_fc_sertifikat', 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)' );
			fc_attach_theme_image( $tkbt_id, FC_DIR . '/assets/images/thumb-training.jpg' );
		}
	}

	// Ganti featured image placeholder lama (thumb-1/2/3.jpg, worker.jpg,
	// hero-detail.jpg — termasuk varian nama bersufiks angka seperti
	// thumb-1-1.jpg yang dibuat wp_upload_bits()) pada post demo yang
	// sudah ada dengan foto asli kiriman user (thumb-training.jpg).
	// Cek memakai fc_is_old_placeholder_thumb(): perbandingan nama persis
	// melewatkan varian bersufiks, itu yang membuat kartu lama tetap
	// menampilkan grafis biru di v1.1.0–v1.1.4.
	$demo_ids   = get_posts( array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	) );
	foreach ( $demo_ids as $demo_id ) {
		$thumb_id = get_post_thumbnail_id( $demo_id );
		if ( ! $thumb_id ) {
			continue;
		}
		$file = get_attached_file( $thumb_id );
		if ( $file && fc_is_old_placeholder_thumb( $file ) ) {
			// Jangan hapus attachment bila masih dipakai post lain — kalau tidak,
			// post lain itu akan tertinggal dengan _thumbnail_id menggantung.
			$users = (int) $wpdb->get_var( $wpdb->prepare(
				"SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = '_thumbnail_id' AND meta_value = %d",
				$thumb_id
			) );
			if ( $users <= 1 ) {
				wp_delete_attachment( $thumb_id, true );
			} else {
				delete_post_thumbnail( $demo_id );
			}
			fc_attach_theme_image( $demo_id, FC_DIR . '/assets/images/thumb-training.jpg' );
		}
	}

	// Top-up tiap kelompok sertifikasi sampai 60 item.
	$targets = array(
		'Sertifikasi'     => 60,
		'Non Sertifikasi' => 60,
	);
	$dates   = array( '12 September 2026', '19 September 2026', '26 September 2026', '3 Oktober 2026', '10 Oktober 2026' );
	$cities  = array( 'Yogyakarta', 'Jakarta', 'Surabaya', 'Bandung' );

	foreach ( $targets as $term_name => $target ) {
		$existing_ids = get_posts( array(
			'post_type'      => 'pelatihan',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'tax_query'      => array(
				array(
					'taxonomy' => 'sertifikasi_pelatihan',
					'field'    => 'slug',
					'terms'    => sanitize_title( $term_name ),
				),
			),
		) );
		$count = count( $existing_ids );

		// Sisip sampai target, tapi lewati slot yang triple-nya (judul+tanggal+
		// kota) sudah penuh — max 3x per kombinasi untuk target 60. Ini yang
		// mencegah duplikat bila seeder terpicu dua kali / terpotong di tengah.
		$slot  = $count;
		$guard = 0;
		while ( $count < $target && $guard < 400 ) {
			$guard++;
			$date = $dates[ $slot % count( $dates ) ];
			$city = $cities[ $slot % count( $cities ) ];
			$slot++;
			if ( fc_demo_triple_count( 'Pelatihan Ahli K3 Umum', $date, $city, sanitize_title( $term_name ) ) >= 3 ) {
				continue;
			}
			$post_id = wp_insert_post( array(
				'post_type'    => 'pelatihan',
				'post_title'   => 'Pelatihan Ahli K3 Umum',
				'post_status'  => 'publish',
				'post_content' => __( 'Pelatihan ini dirancang untuk membekali peserta dengan pengetahuan dan keterampilan bekerja dengan aman dalam setiap situasi kerja, termasuk bekerja di ketinggian, sesuai standar K3 yang berlaku.', 'fresh-consultant' ),
				'post_excerpt' => __( 'Pelatihan K3 & Safety.', 'fresh-consultant' ),
			) );
			if ( is_wp_error( $post_id ) || ! $post_id ) {
				continue;
			}

			wp_set_object_terms( $post_id, array( $term_ids['kategori_pelatihan']['K3 & Safety'] ), 'kategori_pelatihan' );
			wp_set_object_terms( $post_id, array( $term_ids['metode_pelatihan']['Online'] ), 'metode_pelatihan' );
			wp_set_object_terms( $post_id, array( $term_ids['sertifikasi_pelatihan'][ $term_name ] ), 'sertifikasi_pelatihan' );
			wp_set_object_terms( $post_id, array( $term_ids['lokasi_pelatihan'][ $city ] ), 'lokasi_pelatihan' );

			update_post_meta( $post_id, '_fc_tanggal', $date );
			update_post_meta( $post_id, '_fc_tanggal_jadwal', '12 - 16 Agustus 2026' );
			update_post_meta( $post_id, '_fc_tempat', '-' );
			update_post_meta( $post_id, '_fc_kota', $city );
			update_post_meta( $post_id, '_fc_badge', 'Online' );
			update_post_meta( $post_id, '_fc_sertifikat', 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)' );

			$thumb = 'thumb-training.jpg';
			fc_attach_theme_image( $post_id, FC_DIR . '/assets/images/' . $thumb );
			$count++;
		}
	}

	// Buat halaman Pendaftaran (template page-pendaftaran.php) kalau belum ada.
	$page = get_page_by_path( 'pendaftaran-pelatihan' );
	if ( ! $page ) {
		wp_insert_post( array(
			'post_type'     => 'page',
			'post_title'    => __( 'Pendaftaran Pelatihan', 'fresh-consultant' ),
			'post_name'     => 'pendaftaran-pelatihan',
			'post_status'   => 'publish',
			'post_content'  => '',
			'page_template' => 'page-pendaftaran.php',
		) );
	}

	update_option( 'fc_seed_version', FC_VERSION );
	delete_transient( 'fc_seeding_lock' );
}
add_action( 'after_switch_theme', 'fc_seed_demo_content' );

/**
 * Top-up seeder saat versi tertinggal (mis. update dari v1.0.4 ke v1.1.0
 * pada instalasi yang sudah punya 60 pelatihan demo).
 */
function fc_maybe_seed_demo_content() {
	if ( get_option( 'fc_seed_version' ) !== FC_VERSION ) {
		fc_seed_demo_content();
	}
}
add_action( 'admin_init', 'fc_maybe_seed_demo_content' );

/**
 * Salin gambar dari folder tema ke media library dan jadikan featured image.
 * Mengembalikan attachment ID atau 0.
 */
function fc_attach_theme_image( $post_id, $file_path ) {
	if ( ! file_exists( $file_path ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$upload = wp_upload_bits( basename( $file_path ), null, file_get_contents( $file_path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( $upload['error'] ) {
		return 0;
	}
	$attachment = array(
		'post_mime_type' => $upload['type'],
		'post_title'     => sanitize_file_name( basename( $file_path ) ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	);
	$attach_id  = wp_insert_attachment( $attachment, $upload['file'], $post_id );
	if ( ! is_wp_error( $attach_id ) ) {
		$attach_data = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
		wp_update_attachment_metadata( $attach_id, $attach_data );
		set_post_thumbnail( $post_id, $attach_id );
		return $attach_id;
	}
	return 0;
}

/**
 * Jaring pengaman urutan TKBT di query Sertifikasi (filter `posts_orderby`).
 *
 * Hanya aktif bila query membawa flag custom `fc_tkbt_first` (dipakai query
 * section Sertifikasi di front-page.php). Filter ini menaruh post dengan
 * judul TKBT persis di urutan pertama lewat
 * `CASE WHEN post_title = ... THEN 0 ELSE 1 END`, apa pun keadaan meta
 * `_fc_featured` — jadi TKBT tetap pertama walau flag-nya hilang (mis.
 * migrasi tidak pernah jalan, atau judul sempat diubah lalu flag tidak
 * ikut). Ini murni pengurutan: tidak mengubah jumlah post per halaman
 * maupun jumlah halaman, dan tidak memengaruhi query lain.
 */
function fc_tkbt_first_orderby( $orderby, $query ) {
	if ( ! $query instanceof WP_Query || ! $query->get( 'fc_tkbt_first' ) ) {
		return $orderby;
	}
	global $wpdb;
	$title = 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI';
	$case  = $wpdb->prepare( "CASE WHEN {$wpdb->posts}.post_title = %s THEN 0 ELSE 1 END ASC", $title );
	return $case . ( $orderby ? ', ' . $orderby : '' );
}
add_filter( 'posts_orderby', 'fc_tkbt_first_orderby', 10, 2 );

/* ---------------------------------------------------------------------------
 * Pagination per section di beranda (dipakai front-page.php)
 * ------------------------------------------------------------------------ */
/**
 * Pagination untuk satu section beranda (Sertifikasi / Non Sertifikasi).
 * Setiap section punya param halaman sendiri (sert_page / nonsert_page)
 * sehingga mengklik halaman di satu section tidak mereset section lain:
 * param section lain dipertahankan di URL karena hanya param section ini
 * yang diganti saat membangun base URL. Setiap link pagination juga diberi
 * fragment `#sertifikasi` / `#non-sertifikasi` (param $fragment) supaya
 * setelah reload browser mendarat kembali di section yang sama, bukan di
 * atas halaman — section-nya sendiri punya id yang cocok dan
 * `scroll-margin-top` di CSS.
 *
 * @param WP_Query $query    Query section (sudah dipaginasikan).
 * @param string   $param    Nama param GET halaman section ini.
 * @param int      $current  Halaman aktif section ini.
 * @param string   $fragment Fragment anchor section (mis. 'sertifikasi'), '' = tanpa fragment.
 */
function fc_section_pagination( $query, $param, $current, $fragment = '' ) {
	$total = (int) $query->max_num_pages;
	if ( $total <= 1 ) {
		return;
	}
	$current = max( 1, (int) $current );

	// URL saat ini tanpa param halaman section ini (param section lain tetap ada).
	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	$base_url    = remove_query_arg( $param, home_url( $request_uri ) );
	$separator   = ( false === strpos( $base_url, '?' ) ) ? '?' : '&';
	$base        = $base_url . $separator . $param . '=%#%';

	// Fragment anchor ditambahkan apa adanya ke tiap link oleh
	// paginate_links(), jadi pastikan diawali '#'.
	$fragment = $fragment ? '#' . ltrim( $fragment, '#' ) : '';

	echo '<nav class="fc-pagination" aria-label="' . esc_attr__( 'Navigasi halaman', 'fresh-consultant' ) . '">';
	echo paginate_links( array(
		'base'         => $base,
		'format'       => '',
		'total'        => $total,
		'current'      => $current,
		'prev_text'    => '&lsaquo;',
		'next_text'    => '&rsaquo;',
		'type'         => 'list',
		'mid_size'     => 2,
		'end_size'     => 1,
		'add_fragment' => $fragment,
	) );
	echo '</nav>';
}

/* ---------------------------------------------------------------------------
 * Pagination helper (dipakai listing & archive)
 * ------------------------------------------------------------------------ */
function fc_pagination( $query = null ) {
	if ( ! $query ) {
		global $wp_query;
		$query = $wp_query;
	}
	$total = (int) $query->max_num_pages;
	if ( $total <= 1 ) {
		return;
	}
	$current = max( 1, (int) $query->get( 'paged', 1 ) );
	echo '<nav class="fc-pagination" aria-label="' . esc_attr__( 'Navigasi halaman', 'fresh-consultant' ) . '">';
	echo paginate_links( array(
		'total'     => $total,
		'current'   => $current,
		'prev_text' => '&lsaquo;',
		'next_text' => '&rsaquo;',
		'type'      => 'list',
	) );
	echo '</nav>';
}
