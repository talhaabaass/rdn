<?php
/**
 * Plugin Name: RDN Website (Retail Distribution Network)
 * Description: Full professional RDN homepage. Activate it and your Home page shows the RDN site. Works with Yoast/Rank Math for SEO title and meta.
 * Version: 1.0
 */
if ( ! defined( 'ABSPATH' ) ) exit;

register_activation_hook( __FILE__, function () {
	$id = wp_insert_post( array(
		'post_title'  => 'Home',
		'post_name'   => 'home',
		'post_status' => 'publish',
		'post_type'   => 'page',
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $id );
	}
} );

add_filter( 'template_include', function ( $template ) {
	if ( is_front_page() && ! is_admin() ) {
		return plugin_dir_path( __FILE__ ) . 'template.php';
	}
	return $template;
}, 99 );
