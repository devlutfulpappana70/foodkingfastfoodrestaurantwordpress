<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 8.5.2
 */

defined( 'ABSPATH' ) || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked woocommerce_output_all_notices - 10
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>
    <?php
    /**
     * Hook: woocommerce_before_single_product_summary.
     *
     * @hooked woocommerce_show_product_sale_flash - 10
     * @hooked woocommerce_show_product_images - 20
     */
    //do_action( 'woocommerce_before_single_product_summary' );


    $attachment_ids = $product->get_gallery_image_ids();

    $reviews_enabled = get_option('woocommerce_enable_reviews');
    ?>

        <div class="row align-items-center">
            <div class="col-lg-5 col-md-12">
                <div class="product-image-items">
                <?php
                    $gallery_ids = $product->get_gallery_image_ids();
                    if (!empty($gallery_ids)) {
                        echo '<div class="woocommerce-product-gallery">';
                        woocommerce_show_product_images(); // Display default WooCommerce product gallery
                        echo '</div>';
                    } else {
                        // If no gallery images, display single image
                        ?>
                        <div class="image">
                            <img src="<?php echo get_the_post_thumbnail_url( get_the_ID(), 'foodking_product_thumb' ); ?>" alt="Image">
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <div class="col-lg-7 col-md-12">
                <div class="product-details-content">
                    <?php $rating_count = $product->get_rating_count();
                        if( $product->get_rating_count() == 0 ) { ?>
                            <div class="products-review">
                                <div class="rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                            </div>
                        <?php } else {
                            woocommerce_template_single_rating();
                        } ?>
                    <h3 class="pb-3"><?php the_title(); ?></h3>

                    <?php woocommerce_template_single_excerpt(); ?>

                    <div class="price-list d-flex align-items-center">
                        <?php woocommerce_template_loop_price(); ?>
                    </div>

                    <?php woocommerce_template_single_add_to_cart(); ?>
                    <div class="shop-button d-flex align-items-center">
                        <?php if ( class_exists( 'YITH_WCWL' ) ) { ?>
                            <?php echo preg_replace("/<img[^>]+\>/i", " ", do_shortcode('[yith_wcwl_add_to_wishlist]')); ?>
                        <?php } ?>
                    </div>

                    <div class="product_meta">
                        <?php woocommerce_template_single_meta(); ?>
                    </div>

                    <?php global $foodking_opt;
                    $is_social_share   = !empty($foodking_opt['enable_product_share']) ? $foodking_opt['enable_product_share'] : '';
                    if( $is_social_share == '1' ):
                        $share_url      = get_the_permalink();
                        $share_title    = get_the_title();
                        $share_desc     = get_the_excerpt();
                        ?>

                        <div class="products-share">
                            <ul class="social">
                                <?php if( $foodking_opt['enable_social_share_title'] != '' ): ?>
                                    <li><span><?php echo esc_html( $foodking_opt['enable_social_share_title'] ); ?></span></li>
                                <?php endif; ?>
                                <?php if( $foodking_opt['enable_product_fb'] == '1' ): ?>
                                    <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url($share_url); ?>" onclick="window.open(this.href, 'facebook-share','width=580,height=296'); return false;" class="facebook" target="_blank"><i class="bx bxl-facebook"></i></a></li>
                                <?php endif; ?>

                                <?php if( $foodking_opt['enable_product_tw'] == '1' ): ?>
                                    <li><a href="https://twitter.com/share?text=<?php echo urlencode($share_title); ?>&url=<?php echo esc_url($share_url); ?>" class="twitter" target="_blank"><i class="bx bxl-twitter"></i></a></li>
                                <?php endif; ?>

                                <?php if( $foodking_opt['enable_product_ld'] == '1' ): ?>
                                    <li><a href="https://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo esc_url($share_url); ?>&amp;title=<?php echo urlencode($share_title); ?>&amp;summary=&amp;source=<?php bloginfo('name'); ?>" onclick="window.open(this.href, 'linkedin','width=580,height=296'); return false;" class="linkedin" target="_blank"><i class="bx bxl-linkedin"></i></a></li>
                                <?php endif; ?>

                                <?php if( $foodking_opt['enable_product_wp'] == '1' ): ?>
                                    <?php if ( wp_is_mobile() != true ) : ?>
                                        <li><a href="https://api.whatsapp.com/send?phone=whatsappphonenumber&text=<?php echo esc_url($share_url); ?>" data-action="share/whatsapp/share" class="whatsapp" target="_blank"><i class='bx bxl-whatsapp'></i></a></li>
                                    <?php else : ?>
                                        <li><a href="whatsapp://send?text=<?php echo esc_url($share_url); ?>" class="whatsapp" target="_blank"><i class='bx bxl-whatsapp'></i></a></li>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if( $foodking_opt['enable_product_email'] == '1' ): ?>
                                    <li><a href="mailto:?subject=<?php echo urlencode($share_title); ?> | <?php echo urlencode($share_desc); ?>&body=<?php echo esc_url($share_url); ?>" class="email" target="_blank"><i class='bx bx-mail-send' ></i></a></li>
                                <?php endif; ?>

                                <?php if( $foodking_opt['enable_product_cp'] == '1' ): ?>
                                    <li><a class="copy" href="#" onclick="prompt('Press Ctrl + C, then Enter to copy to clipboard','<?php echo esc_url($share_url); ?>')"><i class='bx bx-copy' ></i></a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

	<?php
	/**
	 * Hook: woocommerce_after_single_product_summary.
	 *
	 * @hooked woocommerce_output_product_data_tabs - 10
	 * @hooked woocommerce_upsell_display - 15
	 * @hooked woocommerce_output_related_products - 20
	 */
    // remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
	do_action( 'woocommerce_after_single_product_summary' );

	?>
</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
