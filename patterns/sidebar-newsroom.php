<?php
/**
 * Title: Newsroom Sidebar
 * Slug: news-block-theme/sidebar-newsroom
 * Categories: news-block-theme
 * Inserter: no
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"1.5rem","right":"1.5rem","bottom":"1.5rem","left":"1.5rem"},"blockGap":"1.5rem"},"border":{"color":"var:preset|color|border","width":"1px","radius":"6px"}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:6px;padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
	<!-- wp:group {"layout":{"type":"constrained"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":3,"fontSize":"large"} -->
		<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Search News', 'news-block-theme' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'news-block-theme' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search articles...', 'news-block-theme' ); ?>","buttonText":"<?php esc_attr_e( 'Go', 'news-block-theme' ); ?>"} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:separator /-->

	<!-- wp:group {"layout":{"type":"constrained"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":3,"fontSize":"large"} -->
		<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Categories', 'news-block-theme' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:categories {"showPostCounts":true} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:separator /-->

	<!-- wp:group {"layout":{"type":"constrained"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":3,"fontSize":"large"} -->
		<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Latest Stories', 'news-block-theme' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:latest-posts {"postsToShow":5,"displayPostDate":true} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
