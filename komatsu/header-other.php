<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since 1.0
 * @version 1.0
 */

?><!DOCTYPE html>
<html lang="ja">
<head>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MTTH2PM');</script>
<!-- End Google Tag Manager -->
<!-- End Global site tag -->
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="viewport" content="width=device-width">
<link rel="icon" type="image/x-icon" href="<?php echo get_template_directory_uri(); ?>/assets/common/img/favicons/favicon.ico">
<link rel="apple-touch-icon" sizes="180x180" href="<?php echo get_template_directory_uri(); ?>/assets/common/img/favicons/apple-touch-icon-180x180.png">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/common/css/common.css?20200120" type="text/css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/common/css/other.css" type="text/css">
<?php wp_head(); ?>
</head>
