<?php
/**
 * Module: Notification Bar – Thanh thông báo "Học viên mới"
 * Hiển thị ở đầu trang khóa học của LearnPress.
 */

// Chặn truy cập trực tiếp
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Móc hàm vào action wp_head để chèn CSS inline cho thanh thông báo
add_action( 'wp_head', 'lpst_notification_bar_styles' );

/**
 * Chèn CSS inline cho thanh thông báo vào <head>.
 */
function lpst_notification_bar_styles() {
    // Chỉ chèn CSS khi đang ở trang khóa học LearnPress (post type lp_course)
    if ( ! is_singular( 'lp_course' ) ) {
        return;
    }
    ?>
    <style id="lpst-notification-bar-css">
        /* Thanh thông báo cố định phía trên cùng */
        #lpst-notification-bar {
            background: linear-gradient( 135deg, #ff6b35, #f7c59f );
            color: #fff;
            text-align: center;
            padding: 10px 20px;
            font-size: 15px;
            font-weight: 500;
            letter-spacing: 0.3px;
            position: relative;
            z-index: 9999;
            box-shadow: 0 2px 6px rgba(0,0,0,.15);
        }

        /* Nút đóng thanh thông báo */
        #lpst-notification-bar .lpst-close-btn {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            line-height: 1;
        }
    </style>
    <?php
}

// Móc hàm render HTML thanh thông báo vào wp_body_open (WordPress 5.2+)
add_action( 'wp_body_open', 'lpst_render_notification_bar' );

/**
 * Xuất HTML của thanh thông báo ngay sau thẻ <body>.
 * Nội dung thay đổi tùy theo trạng thái đăng nhập của người dùng.
 */
function lpst_render_notification_bar() {
    // Chỉ hiển thị trên trang khóa học
    if ( ! is_singular( 'lp_course' ) ) {
        return;
    }

    // Xây dựng nội dung thông báo dựa trên trạng thái đăng nhập
    if ( is_user_logged_in() ) {
        // Lấy tên hiển thị của người dùng hiện tại
        $current_user = wp_get_current_user();
        $display_name = esc_html( $current_user->display_name );
        $message      = sprintf(
            'Chào <strong>%s</strong>, bạn đã sẵn sàng bắt đầu bài học hôm nay chưa? ',
            $display_name
        );
    } else {
        // Người dùng chưa đăng nhập
        $message = ' <a href="' . esc_url( wp_login_url( get_permalink() ) ) . '" style="color:#fff;text-decoration:underline;">Đăng nhập</a> để lưu tiến độ học tập!';
    }

    // Xuất HTML thanh thông báo
    ?>
    <div id="lpst-notification-bar" role="alert" aria-live="polite">
        <?php echo wp_kses_post( $message ); ?>
        <button class="lpst-close-btn" onclick="this.parentElement.style.display='none'" aria-label="Đóng thông báo">&times;</button>
    </div>
    <?php
}
