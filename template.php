<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$html = file_get_contents( plugin_dir_path( __FILE__ ) . 'page.html' );
// Pull the page's own head styles/body so the theme cannot interfere.
echo $html;
