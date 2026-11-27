<?php
/**
 * @package unitone-woocommerce-integrator
 * @author inc2734
 * @license GPL-2.0+
 */

/**
 * Remove default WooCommerce page title.
 */
add_filter( 'woocommerce_show_page_title', '__return_false' );

add_filter(
	'render_block_context',
	static function ( $context, $block, $parent_block ) {
		// Query and Product Templates render each item in a synthetic core/null block.
		if ( 'core/null' === ( $parent_block->name ?? null ) || ! empty( $parent_block->context['unitone/woocommerce-query-item'] ) ) {
			$context['unitone/woocommerce-query-item'] = true;
		}
		return $context;
	},
	10,
	3
);

/**
 * Set WooCommerce page title.
 */
add_filter(
	'render_block_core/post-title',
	function ( $block_content, $block, $instance ) {
		if ( ! is_shop() && ! is_product_category() && ! is_product_tag() ) {
			return $block_content;
		}

		if ( isset( $instance->context['queryId'] ) || ! empty( $instance->context['unitone/woocommerce-query-item'] ) ) {
			return $block_content;
		}

		$attributes = $block['attrs'];
		if ( ! empty( $attributes['__woocommerceNamespace'] ) ) {
			return $block_content;
		}

		$classes = preg_split( '/\s+/', $attributes['className'] ?? '' );
		// Saved versions of the archive header may only identify their title by its heading level.
		if ( ! in_array( 'unitone-woocommerce-archive-title', $classes, true ) && 1 !== ( $attributes['level'] ?? null ) ) {
			return $block_content;
		}

		return preg_replace_callback(
			'|>.*<|s',
			static function () {
				return '>' . esc_html( woocommerce_page_title( false ) ) . '<';
			},
			$block_content,
			1
		);
	},
	10,
	3
);
