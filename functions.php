<?php
/**
 * Functions and hooks for Landing | Юридические услуги для соискателей
 */



if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


// Подключение стилей темы
add_action( 'wp_enqueue_scripts', 'landing_yurist_enqueue_styles' );
function landing_yurist_enqueue_styles() {
    wp_enqueue_style(
        'landing-yurist-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->get('Version')
    );
}


// Подключение JavaScript (если вдруг потом понадобится)
add_action( 'wp_enqueue_scripts', 'landing_yurist_enqueue_scripts' );
function landing_yurist_enqueue_scripts() {
    // Пример: wp_enqueue_script('landing-yurist-js', get_template_directory_uri() . '/script.js', array(), '1.0', true);
}


// Функция добавления хита в таблицу hits (с проверкой за последние 2–3 секунды)
function landing_yurist_add_hit() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'hits';
    if ( $wpdb->get_var( "SHOW TABLES LIKE '{$table_name}'" ) != $table_name ) {
        return;
    }

    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
    if ( empty( $ip_address ) ) {
        return;
    }

    // Лимит: не чаще чем 1 за 3 секунды с одного IP
    $limit_seconds = 3;

    $recent_hit = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT id FROM {$table_name}
             WHERE ip_address = %s
             AND TIMESTAMPDIFF(SECOND, hit_date, %s) < %d
             ORDER BY id DESC LIMIT 1",
            $ip_address,
            current_time( 'mysql' ),
            $limit_seconds
        ),
        ARRAY_A
    );

    if ( $recent_hit ) {
        return; // был вход за последние 3 секунды → не пишем
    }

    $wpdb->insert(
        $table_name,
        array(
            'hit_date'   => current_time( 'mysql' ),
            'ip_address' => $ip_address,
        ),
        array(
            '%s',
            '%s',
        )
    );
}


// Добавить хит при открытии front‑страницы (не админка, не AJAX)
if ( ! is_admin() && ! wp_doing_ajax() ) {
    add_action( 'wp', 'landing_yurist_add_hit' );
}


// ==== ФУНКЦИЯ ДЛЯ СЧЁТЧИКА ПЕРЕХОДОВ ====


function landing_yurist_get_hits_count() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'hits';
    if ( $wpdb->get_var( "SHOW TABLES LIKE '{$table_name}'" ) != $table_name ) {
        return 0;
    }

    $count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table_name}" );
    return $count;
}