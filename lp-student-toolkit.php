<?php
/**
 * Plugin Name: LP Student Toolkit
 * Plugin URI:  https://github.com/example/lp-student-toolkit
 * Description: Thanh thông báo học viên mới, shortcode thống kê khóa học, custom CSS nút Enroll cho LearnPress.
 * Version:     1.0.0
 * Author:      Student Dev
 * License:     GPL-2.0+
 * Text Domain: lp-student-toolkit
 */

// Chặn truy cập trực tiếp vào file plugin
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Định nghĩa hằng số đường dẫn plugin để dùng ở nhiều nơi
define( 'LPST_PATH', plugin_dir_path( __FILE__ ) );
define( 'LPST_URL',  plugin_dir_url( __FILE__ ) );

// Nạp các module con của plugin
require_once LPST_PATH . 'includes/notification-bar.php';
require_once LPST_PATH . 'includes/course-info-shortcode.php';
require_once LPST_PATH . 'includes/custom-css.php';
