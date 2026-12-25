<?php
/**
 * Title: Dark Editorial Spotlight Band
 * Slug: news-block-theme/news-spotlight-dark
 * Categories: news-block-theme
 * Description: High-contrast dark section for Special Reports, Videos, or In-Depth Investigations.
 */
?>
<!-- wp:group {"className":"news-spotlight-band","style":{"spacing":{"padding":{"top":"3rem","bottom":"3rem","left":"1.5rem","right":"1.5rem"}},"color":{"background":"var:preset|color|surface-alt","text":"var:preset|color|base"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group news-spotlight-band has-text-color has-background" style="color:var(--wp--preset--color--base);background-color:var(--wp--preset--color--surface-alt);padding-top:3rem;padding-right:1.5rem;padding-bottom:3rem;padding-left:1.5rem">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"},"style":{"spacing":{"margin":{"bottom":"1.5rem"}}}} -->
	<div class="wp-block-group alignwide" style="margin-bottom:1.5rem">
		<!-- wp:heading {"level":2,"fontSize":"x-large","style":{"color":{"text":"var:preset|color|base"}}} -->
		<h2 class="wp-block-heading has-text-color has-x-large-font-size" style="color:var(--wp--preset--color--base)"><?php esc_html_e( 'Special Reports &amp; In-Depth', 'news-block-theme' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"queryId":40,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide"} -->
	<div class="wp-block-query alignwide">
		<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"0.65rem","padding":{"top":"1rem","right":"1rem","bottom":"1.25rem","left":"1rem"}},"color":{"background":"var:preset|color|surface-card-dark"},"border":{"radius":"8px"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-background" style="background-color:var(--wp--preset--color--surface-card-dark);border-radius:8px;padding-top:1rem;padding-right:1rem;padding-bottom:1.25rem;padding-left:1rem">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->
				<!-- wp:post-terms {"term":"category"} /-->
				<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}}}} /-->
				<!-- wp:post-date {"fontSize":"x-small","style":{"color":{"text":"#94a3b8"}}} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
