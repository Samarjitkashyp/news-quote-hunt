<?php
/**
 * Title: Newsroom Dark Footer
 * Slug: news-block-theme/footer-newsroom
 * Categories: news-block-theme-headers
 * Inserter: no
 */
?>
<!-- wp:group {"className":"news-footer-wrap","style":{"border":{"top":{"color":"var:preset|color|primary","width":"4px"}},"spacing":{"padding":{"top":"3.5rem","bottom":"2rem","left":"1.5rem","right":"1.5rem"},"margin":{"top":"3rem"}},"color":{"background":"var:preset|color|surface-alt","text":"var:preset|color|base"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group news-footer-wrap has-text-color has-background" style="border-top-color:var(--wp--preset--color--primary);border-top-width:4px;color:var(--wp--preset--color--base);background-color:var(--wp--preset--color--surface-alt);margin-top:3rem;padding-top:3.5rem;padding-right:1.5rem;padding-bottom:2rem;padding-left:1.5rem">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"2.5rem","top":"2rem"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"34%"} -->
		<div class="wp-block-column" style="flex-basis:34%">
			<!-- wp:site-title {"level":3,"fontSize":"x-large","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}}}} /-->
			<!-- wp:paragraph {"fontSize":"small","style":{"color":{"text":"#94a3b8"},"spacing":{"margin":{"top":"0.85rem","bottom":"1rem"}}}} -->
			<p class="has-small-font-size" style="color:#94a3b8;margin-top:0.85rem;margin-bottom:1rem"><?php esc_html_e( 'Independent journalism, breaking news, and in-depth analysis across global editions.', 'news-block-theme' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"x-small","style":{"color":{"text":"#cbd5e1"},"typography":{"fontWeight":"600","letterSpacing":"0.04em","textTransform":"uppercase"}}} -->
			<p class="has-x-small-font-size" style="color:#cbd5e1;font-weight:600;letter-spacing:0.04em;text-transform:uppercase"><?php esc_html_e( 'Trusted Global Newsroom', 'news-block-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:heading {"level":4,"fontSize":"small","style":{"color":{"text":"var:preset|color|base"},"typography":{"textTransform":"uppercase","letterSpacing":"0.06em"},"spacing":{"margin":{"bottom":"0.85rem"}}}} -->
			<h4 class="wp-block-heading has-text-color has-small-font-size" style="color:var(--wp--preset--color--base);margin-bottom:0.85rem;letter-spacing:0.06em;text-transform:uppercase"><?php esc_html_e( 'News Sections', 'news-block-theme' ); ?></h4>
			<!-- /wp:heading -->
			<!-- wp:categories {"showHierarchy":false,"showPostCounts":true,"style":{"elements":{"link":{"color":{"text":"#cbd5e1"}}}}} /-->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"20%"} -->
		<div class="wp-block-column" style="flex-basis:20%">
			<!-- wp:heading {"level":4,"fontSize":"small","style":{"color":{"text":"var:preset|color|base"},"typography":{"textTransform":"uppercase","letterSpacing":"0.06em"},"spacing":{"margin":{"bottom":"0.85rem"}}}} -->
			<h4 class="wp-block-heading has-text-color has-small-font-size" style="color:var(--wp--preset--color--base);margin-bottom:0.85rem;letter-spacing:0.06em;text-transform:uppercase"><?php esc_html_e( 'Quick Links', 'news-block-theme' ); ?></h4>
			<!-- /wp:heading -->
			<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} /-->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"24%"} -->
		<div class="wp-block-column" style="flex-basis:24%">
			<!-- wp:heading {"level":4,"fontSize":"small","style":{"color":{"text":"var:preset|color|base"},"typography":{"textTransform":"uppercase","letterSpacing":"0.06em"},"spacing":{"margin":{"bottom":"0.85rem"}}}} -->
			<h4 class="wp-block-heading has-text-color has-small-font-size" style="color:var(--wp--preset--color--base);margin-bottom:0.85rem;letter-spacing:0.06em;text-transform:uppercase"><?php esc_html_e( 'Search Archive', 'news-block-theme' ); ?></h4>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"fontSize":"x-small","style":{"color":{"text":"#94a3b8"},"spacing":{"margin":{"bottom":"0.75rem"}}}} -->
			<p class="has-x-small-font-size" style="color:#94a3b8;margin-bottom:0.75rem"><?php esc_html_e( 'Find reports, investigations, and stories across all topics.', 'news-block-theme' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'news-block-theme' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search archive...', 'news-block-theme' ); ?>","buttonText":"<?php esc_attr_e( 'Go', 'news-block-theme' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true} /-->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:separator {"align":"wide","className":"is-style-wide","style":{"spacing":{"margin":{"top":"2.5rem","bottom":"1.25rem"}},"color":{"background":"#263040"}}} -->
	<hr class="wp-block-separator alignwide has-text-color has-alpha-channel-opacity has-background is-style-wide" style="background-color:#263040;color:#263040;margin-top:2.5rem;margin-bottom:1.25rem"/>
	<!-- /wp:separator -->

	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group">
			<!-- wp:site-title {"level":0,"fontSize":"small","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}}}} /-->
			<!-- wp:paragraph {"fontSize":"small","style":{"color":{"text":"#94a3b8"}}} -->
			<p class="has-small-font-size" style="color:#94a3b8"><?php esc_html_e( '— All rights reserved.', 'news-block-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"fontSize":"x-small","style":{"color":{"text":"#94a3b8"}}} -->
		<p class="has-x-small-font-size" style="color:#94a3b8"><a href="#top" style="color:#cbd5e1;text-decoration:none"><?php esc_html_e( 'Back to Top ↑', 'news-block-theme' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
