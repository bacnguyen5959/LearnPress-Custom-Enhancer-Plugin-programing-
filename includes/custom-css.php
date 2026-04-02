<?php
/**
 * Module: Custom CSS – Tùy biến màu nút Enroll và Finish Course
 * Nạp file CSS riêng css/brand-buttons.css qua wp_enqueue_style().
 */

// Chặn truy cập trực tiếp
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Móc hàm enqueue vào wp_enqueue_scripts để nạp file CSS ngoài
add_action( 'wp_enqueue_scripts', 'lpst_enqueue_brand_button_css' );

/**
 * Đăng ký và nạp file CSS thương hiệu ra frontend.
 * Dùng wp_enqueue_style() thay vì inline <style> để:
 *  – Tận dụng cache trình duyệt (file .css được cache riêng).
 *  – Dễ ghi đè bằng child theme hoặc plugin khác.
 *  – Tuân thủ chuẩn WordPress asset management.
 */
function lpst_enqueue_brand_button_css() {
    wp_enqueue_style(
        'lpst-brand-buttons',               // Handle duy nhất để tránh load trùng
        LPST_URL . 'css/brand-buttons.css', // Đường dẫn tuyệt đối tới file CSS
        array(),                            // Không phụ thuộc stylesheet nào
        '1.0.0'                             // Version – giúp bust cache khi cập nhật
    );
}