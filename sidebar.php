<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package foodking
 */

if ( class_exists( 'WooCommerce' ) ) {
	if( is_woocommerce() ) {
		$sidebar = 'shop';
	}elseif ( is_product() ) {
		$sidebar = 'shop';
	}else {
		$sidebar = 'sidebar-1';
	}
} else{
	$sidebar = 'sidebar-1';
}

if ( ! is_active_sidebar( $sidebar ) ) { 
	return;
}
?>

<?php if ( class_exists( 'WooCommerce' ) ) {
	if( is_woocommerce() ) { ?>
		<div class="shop-sidebar main-sidebar">
	<?php } elseif ( is_product() ) { ?>
		<div class="shop-sidebar main-sidebar">
	<?php
	} else { ?>
		<div class=" main-sidebar">
	<?php
	}
} else { ?>
	<div class="main-sidebar">
<?php } ?>
		<?php dynamic_sidebar( $sidebar );?>
	</div>
