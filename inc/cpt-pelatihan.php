<?php
/**
 * CPT & Taksonomi: Pelatihan
 * Menangani data pelatihan (Sertifikasi & Non Sertifikasi)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Register Custom Post Type "pelatihan"
 */
function fresh_register_cpt_pelatihan() {
    $labels = array(
        'name'               => 'Pelatihan',
        'singular_name'      => 'Pelatihan',
        'add_new'            => 'Tambah Pelatihan',
        'add_new_item'       => 'Tambah Pelatihan Baru',
        'edit_item'          => 'Edit Pelatihan',
        'all_items'          => 'Semua Pelatihan',
        'search_items'       => 'Cari Pelatihan',
        'not_found'          => 'Belum ada pelatihan',
    );

    register_post_type( 'pelatihan', array(
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-welcome-learn-more',
        'rewrite'      => array( 'slug' => 'pelatihan' ),
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest' => true, // supaya kompatibel dengan Gutenberg
    ) );
}
add_action( 'init', 'fresh_register_cpt_pelatihan' );

/**
 * 2. Register Taksonomi (dipakai untuk filter di halaman arsip)
 */
function fresh_register_taxonomies() {

    // Tipe: Sertifikasi / Non Sertifikasi
    register_taxonomy( 'tipe_pelatihan', 'pelatihan', array(
        'labels' => array(
            'name'          => 'Tipe Pelatihan',
            'singular_name' => 'Tipe Pelatihan',
        ),
        'hierarchical' => true, // seperti kategori
        'show_in_rest' => true,
    ) );

    // Kategori / kompetensi (mis. K3 & Safety)
    register_taxonomy( 'kategori_pelatihan', 'pelatihan', array(
        'labels' => array(
            'name'          => 'Kategori',
            'singular_name' => 'Kategori',
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
    ) );

    // Lokasi / Kota (Yogyakarta, Jakarta, dst)
    register_taxonomy( 'lokasi_pelatihan', 'pelatihan', array(
        'labels' => array(
            'name'          => 'Lokasi',
            'singular_name' => 'Lokasi',
        ),
        'hierarchical' => false,
        'show_in_rest' => true,
    ) );

    // Metode pelatihan (Online / Offline / Hybrid)
    register_taxonomy( 'metode_pelatihan', 'pelatihan', array(
        'labels' => array(
            'name'          => 'Metode',
            'singular_name' => 'Metode',
        ),
        'hierarchical' => false,
        'show_in_rest' => true,
    ) );
}
add_action( 'init', 'fresh_register_taxonomies' );

/**
 * 3. Meta box: data tambahan pelatihan
 *    (tanggal, badge, modul, persyaratan, fasilitas, training method, jadwal)
 */
function fresh_add_pelatihan_meta_box() {
    add_meta_box(
        'fresh_pelatihan_details',
        'Detail Pelatihan',
        'fresh_pelatihan_meta_box_html',
        'pelatihan',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'fresh_add_pelatihan_meta_box' );

/**
 * Tampilan form meta box di admin
 */
function fresh_pelatihan_meta_box_html( $post ) {
    wp_nonce_field( 'fresh_pelatihan_save_meta', 'fresh_pelatihan_meta_nonce' );

    $tanggal_mulai   = get_post_meta( $post->ID, '_fresh_tanggal_mulai', true );
    $tanggal_selesai = get_post_meta( $post->ID, '_fresh_tanggal_selesai', true );
    $badge_sertifikat = get_post_meta( $post->ID, '_fresh_badge_sertifikat', true );
    $modul           = get_post_meta( $post->ID, '_fresh_modul', true );       // JSON: [{grup, items[]}...]
    $persyaratan     = get_post_meta( $post->ID, '_fresh_persyaratan', true ); // satu per baris
    $fasilitas       = get_post_meta( $post->ID, '_fresh_fasilitas', true );   // satu per baris
    $metode_training = get_post_meta( $post->ID, '_fresh_training_method', true ); // satu per baris
    $jadwal          = get_post_meta( $post->ID, '_fresh_jadwal', true );      // JSON: [{tanggal, tempat, kota}...]
    ?>
    <style>
        .fresh-meta-table { width: 100%; }
        .fresh-meta-table th { text-align: left; padding: 8px 0; width: 200px; }
        .fresh-meta-table td { padding: 8px 0; }
        .fresh-meta-table input[type="text"],
        .fresh-meta-table input[type="date"] { width: 100%; }
        .fresh-meta-table textarea { width: 100%; min-height: 90px; }
        .fresh-meta-hint { color: #666; font-style: italic; }
    </style>

    <table class="fresh-meta-table">
        <tr>
            <th><label for="fresh_tanggal_mulai">Tanggal Mulai</label></th>
            <td><input type="date" id="fresh_tanggal_mulai" name="fresh_tanggal_mulai" value="<?php echo esc_attr( $tanggal_mulai ); ?>"></td>
        </tr>
        <tr>
            <th><label for="fresh_tanggal_selesai">Tanggal Selesai</label></th>
            <td><input type="date" id="fresh_tanggal_selesai" name="fresh_tanggal_selesai" value="<?php echo esc_attr( $tanggal_selesai ); ?>"></td>
        </tr>
        <tr>
            <th><label for="fresh_badge_sertifikat">Badge Sertifikat</label></th>
            <td>
                <input type="text" id="fresh_badge_sertifikat" name="fresh_badge_sertifikat" value="<?php echo esc_attr( $badge_sertifikat ); ?>" placeholder="Contoh: Termasuk Sertifikat Kompetensi BNSP">
                <p class="fresh-meta-hint">Kosongkan jika tidak termasuk sertifikat.</p>
            </td>
        </tr>
        <tr>
            <th><label for="fresh_persyaratan">Persyaratan Peserta</label></th>
            <td>
                <textarea id="fresh_persyaratan" name="fresh_persyaratan"><?php echo esc_textarea( $persyaratan ); ?></textarea>
                <p class="fresh-meta-hint">Satu persyaratan per baris.</p>
            </td>
        </tr>
        <tr>
            <th><label for="fresh_fasilitas">Fasilitas</label></th>
            <td>
                <textarea id="fresh_fasilitas" name="fresh_fasilitas"><?php echo esc_textarea( $fasilitas ); ?></textarea>
                <p class="fresh-meta-hint">Satu fasilitas per baris. Contoh: Training Kit, Sertifikat, Lunch.</p>
            </td>
        </tr>
        <tr>
            <th><label for="fresh_training_method">Training Method</label></th>
            <td>
                <textarea id="fresh_training_method" name="fresh_training_method"><?php echo esc_textarea( $metode_training ); ?></textarea>
                <p class="fresh-meta-hint">Satu metode per baris. Contoh: Pre Test, Presentation, Discussion.</p>
            </td>
        </tr>
        <tr>
            <th><label for="fresh_modul">Modul yang Dipelajari</label></th>
            <td>
                <textarea id="fresh_modul" name="fresh_modul" placeholder='[{"grup":"Kelompok Dasar","items":["Item 1","Item 2"]}]'><?php echo esc_textarea( $modul ); ?></textarea>
                <p class="fresh-meta-hint">Format JSON: array of objects dengan "grup" (nama kelompok) dan "items" (array modul).</p>
            </td>
        </tr>
        <tr>
            <th><label for="fresh_jadwal">Jadwal Pelatihan Tersedia</label></th>
            <td>
                <textarea id="fresh_jadwal" name="fresh_jadwal" placeholder='[{"tanggal":"12 - 16 Agustus 2026","tempat":"-","kota":"Yogyakarta"}]'><?php echo esc_textarea( $jadwal ); ?></textarea>
                <p class="fresh-meta-hint">Format JSON: array of objects dengan "tanggal", "tempat", "kota".</p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Simpan meta box
 */
function fresh_save_pelatihan_meta( $post_id ) {
    if ( ! isset( $_POST['fresh_pelatihan_meta_nonce'] ) ||
         ! wp_verify_nonce( $_POST['fresh_pelatihan_meta_nonce'], 'fresh_pelatihan_save_meta' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields_text = array( 'fresh_tanggal_mulai', 'fresh_tanggal_selesai', 'fresh_badge_sertifikat', 'fresh_persyaratan', 'fresh_fasilitas', 'fresh_training_method' );
    foreach ( $fields_text as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, '_' . $field, sanitize_textarea_field( wp_unslash( $_POST[ $field ] ) ) );
        }
    }

    // Field JSON (modul & jadwal) - validasi JSON sebelum disimpan
    foreach ( array( 'fresh_modul', 'fresh_jadwal' ) as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            $raw  = wp_unslash( $_POST[ $field ] );
            $json = json_decode( $raw, true );
            if ( json_last_error() === JSON_ERROR_NONE ) {
                update_post_meta( $post_id, '_' . $field, wp_json_encode( $json ) );
            } else {
                update_post_meta( $post_id, '_' . $field, sanitize_textarea_field( $raw ) );
            }
        }
    }
}
add_action( 'save_post_pelatihan', 'fresh_save_pelatihan_meta' );

/**
 * 4. Helper: ambil meta pelatihan dengan format rapi
 */
function fresh_get_pelatihan_meta( $post_id, $key ) {
    $value = get_post_meta( $post_id, '_' . $key, true );
    return $value ? $value : '';
}

/**
 * 5. Helper: format tanggal pelatihan (mis. "12 - 16 Agustus 2026")
 */
function fresh_format_tanggal_pelatihan( $post_id ) {
    $mulai   = fresh_get_pelatihan_meta( $post_id, 'fresh_tanggal_mulai' );
    $selesai = fresh_get_pelatihan_meta( $post_id, 'fresh_tanggal_selesai' );

    if ( ! $mulai ) {
        return '';
    }

    $bulan_id = array( 1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                       'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember' );

    $t1 = strtotime( $mulai );
    $hasil = date( 'j', $t1 ) . ' ' . $bulan_id[ (int) date( 'n', $t1 ) ] . ' ' . date( 'Y', $t1 );

    if ( $selesai && $selesai !== $mulai ) {
        $t2 = strtotime( $selesai );
        if ( date( 'm-Y', $t1 ) === date( 'm-Y', $t2 ) ) {
            // Bulan & tahun sama: "12 - 16 Agustus 2026"
            $hasil = date( 'j', $t1 ) . ' - ' . date( 'j', $t2 ) . ' ' . $bulan_id[ (int) date( 'n', $t2 ) ] . ' ' . date( 'Y', $t2 );
        } else {
            $hasil = date( 'j', $t1 ) . ' ' . $bulan_id[ (int) date( 'n', $t1 ) ] . ' - ' .
                     date( 'j', $t2 ) . ' ' . $bulan_id[ (int) date( 'n', $t2 ) ] . ' ' . date( 'Y', $t2 );
        }
    }

    return $hasil;
}
