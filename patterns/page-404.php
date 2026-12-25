<?php
/**
 * Title: 404 Error Content
 * Slug: news-block-theme/page-404
 * Categories: news-block-theme
 * Inserter: no
 */
?>
<!-- wp:group {"className":"news-404-wrap","style":{"spacing":{"padding":{"left":"1.5rem","right":"1.5rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group news-404-wrap" style="padding-right:1.5rem;padding-left:1.5rem">
	<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xx-large"} -->
	<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( '404 — Page Not Found', 'news-block-theme' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"color":{"text":"var:preset|color|muted"}}} -->
	<p class="has-text-align-center" style="color:var(--wp--preset--color--muted)"><?php esc_html_e( 'The article or page you are looking for could not be found. Try searching below.', 'news-block-theme' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'news-block-theme' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search news...', 'news-block-theme' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'news-block-theme' ); ?>","align":"center"} /-->

	<!-- wp:separator {"style":{"spacing":{"margin":{"top":"2.5rem","bottom":"2rem"}}}} -->
	<hr class="wp-block-separator has-alpha-channel-opacity" style="margin-top:2.5rem;margin-bottom:2rem"/>
	<!-- /wp:separator -->

	<!-- wp:heading {"level":2,"fontSize":"large"} -->
	<h2 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Recent Articles', 'news-block-theme' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:latest-posts {"postsToShow":5,"displayPostDate":true} /-->
</div>
<!-- /wp:group -->
