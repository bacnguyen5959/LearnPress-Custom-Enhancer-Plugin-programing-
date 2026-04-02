<?php
/**
 * Module: Shortcode [lp_course_info id="xxx"]
 * Hiển thị số bài học, tổng thời gian và trạng thái đăng ký của khóa học.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_shortcode( 'lp_course_info', 'lpst_course_info_shortcode' );

function lpst_course_info_shortcode( $atts ) {
    $atts = shortcode_atts(
        array( 'id' => 0 ),
        $atts,
        'lp_course_info'
    );

    $course_id = absint( $atts['id'] );

    if ( ! $course_id || get_post_type( $course_id ) !== 'lp_course' ) {
        return '<p class="lpst-error">Không tìm thấy khóa học với ID đã cung cấp.</p>';
    }

    /* ── Đếm bài học qua bảng learnpress_section_items ── */
    global $wpdb;
    $lesson_count = (int) $wpdb->get_var( $wpdb->prepare(
        "SELECT COUNT(*)
         FROM {$wpdb->prefix}learnpress_section_items si
         INNER JOIN {$wpdb->prefix}learnpress_sections s ON si.section_id = s.section_id
         WHERE s.section_course_id = %d
           AND si.item_type = 'lp_lesson'",
        $course_id
    ) );

    /* ── Tổng thời gian ── */
    $duration_raw     = get_post_meta( $course_id, '_lp_duration', true );
    $duration_display = lpst_format_duration( $duration_raw );

    /* ── Trạng thái người dùng ── */
    $status_label = lpst_get_user_course_status( $course_id );

    /* ── Tên khóa học ── */
    $course_title = get_the_title( $course_id );

    /* ── Render HTML ── */
    ob_start();
    ?>
    <div class="lpst-course-info-box">
        <h4 class="lpst-course-info-title"><?php echo esc_html( $course_title ); ?></h4>
        <ul class="lpst-course-info-list">
            <li>
                <strong>Số bài học:</strong>
                <span><?php echo esc_html( $lesson_count ); ?> bài</span>
            </li>
            <li>
                <strong>Tổng thời gian:</strong>
                <span><?php echo esc_html( $duration_display ); ?></span>
            </li>
            <li>
                <strong>Trạng thái của bạn:</strong>
                <span class="lpst-status-badge"><?php echo esc_html( $status_label ); ?></span>
            </li>
        </ul>
    </div>
    <?php
    return ob_get_clean();
}

function lpst_format_duration( $duration_raw ) {
    if ( empty( $duration_raw ) ) {
        return 'Chưa xác định';
    }

    $parts   = explode( ' ', trim( $duration_raw ) );
    $value   = isset( $parts[0] ) ? intval( $parts[0] ) : 0;
    $unit    = isset( $parts[1] ) ? strtolower( $parts[1] ) : '';

    $unit_map = array(
        'week'    => 'tuần',
        'weeks'   => 'tuần',
        'day'     => 'ngày',
        'days'    => 'ngày',
        'hour'    => 'giờ',
        'hours'   => 'giờ',
        'minute'  => 'phút',
        'minutes' => 'phút',
    );

    $unit_vi = isset( $unit_map[ $unit ] ) ? $unit_map[ $unit ] : $unit;

    return $value . ' ' . $unit_vi;
}

function lpst_get_user_course_status( $course_id ) {
    if ( ! is_user_logged_in() ) {
        return 'Chưa đăng ký';
    }

    $user_id = get_current_user_id();

    if ( function_exists( 'learn_press_get_user' ) ) {
        $lp_user     = learn_press_get_user( $user_id );
        $course_data = $lp_user->get_course_data( $course_id );

        if ( $course_data ) {
            $status = $course_data->get_status();

            $status_map = array(
                'enrolled'    => 'Đã đăng ký',
                'finished'    => 'Đã hoàn thành',
                'in-progress' => 'Đang học',
                'purchased'   => 'Đã đăng ký',
                ''            => 'Đã đăng ký',
            );

            return isset( $status_map[ $status ] )
                ? $status_map[ $status ]
                : '❓ ' . $status;
        }
    }

    // Fallback
    $meta_key      = '_lp_course_' . $course_id . '_status';
    $stored_status = get_user_meta( $user_id, $meta_key, true );

    if ( $stored_status === 'finished' ) {
        return 'Đã hoàn thành';
    } elseif ( ! empty( $stored_status ) ) {
        return 'Đã đăng ký';
    }

    return 'Chưa đăng ký';
}

add_action( 'wp_enqueue_scripts', 'lpst_enqueue_shortcode_styles' );

function lpst_enqueue_shortcode_styles() {
    wp_enqueue_style(
        'lpst-course-info',
        LPST_URL . 'css/course-info.css',
        array(),
        '1.0.0'
    );
}