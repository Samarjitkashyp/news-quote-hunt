<?php
/**
 * Title: Newsroom Editorial Header
 * Slug: news-block-theme/header-masthead
 * Categories: news-block-theme-headers
 * Inserter: no
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:group {"style":{"spacing":{"padding":{"top":"0.5rem","bottom":"0.5rem","left":"1.5rem","right":"1.5rem"}},"color":{"background":"var:preset|color|surface-alt","text":"var:preset|color|base"}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-text-color has-background" style="color:var(--wp--preset--color--base);background-color:var(--wp--preset--color--surface-alt);padding-top:0.5rem;padding-right:1.5rem;padding-bottom:0.5rem;padding-left:1.5rem">
		<!-- wp:group {"align":"wide","className":"news-breaking-row","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group alignwide news-breaking-row">
			<!-- wp:group {"className":"news-breaking-left","layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group news-breaking-left">
				<!-- wp:paragraph {"className":"news-breaking-badge","style":{"color":{"background":"var:preset|color|primary","text":"var:preset|color|base"}},"fontSize":"x-small"} -->
				<p class="news-breaking-badge has-text-color has-background has-x-small-font-size" style="color:var(--wp--preset--color--base);background-color:var(--wp--preset--color--primary)"><?php esc_html_e( 'BREAKING', 'news-block-theme' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:group {"className":"news-breaking-marquee","layout":{"type":"default"}} -->
				<div class="wp-block-group news-breaking-marquee">
					<!-- wp:query {"queryId":90,"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false}} -->
					<div class="wp-block-query">
						<!-- wp:post-template {"className":"news-breaking-track"} -->
							<!-- wp:post-title {"level":0,"isLink":true,"fontSize":"small","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}}}} /-->
						<!-- /wp:post-template -->
					</div>
					<!-- /wp:query -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:social-links {"iconColor":"base","iconColorValue":"#ffffff","size":"has-small-icon-size","className":"is-style-logos-only news-header-social","layout":{"type":"flex","justifyContent":"right"}} -->
			<ul class="wp-block-social-links has-small-icon-size has-icon-color is-style-logos-only news-header-social">
				<!-- wp:social-link {"url":"https://facebook.com","service":"facebook"} /-->
				<!-- wp:social-link {"url":"https://instagram.com","service":"instagram"} /-->
				<!-- wp:social-link {"url":"https://linkedin.com","service":"linkedin"} /-->
				<!-- wp:social-link {"url":"https://x.com","service":"x"} /-->
				<!-- wp:social-link {"url":"https://youtube.com","service":"youtube"} /-->
			</ul>
			<!-- /wp:social-links -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"top":"1.1rem","bottom":"1.1rem","left":"1.5rem","right":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:1.1rem;padding-right:1.5rem;padding-bottom:1.1rem;padding-left:1.5rem">
		<!-- wp:group {"align":"wide","className":"news-masthead-row","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group alignwide news-masthead-row">
			<!-- wp:group {"className":"news-masthead-brand","layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group news-masthead-brand">
				<!-- wp:site-logo {"width":44} /-->
				<!-- wp:group {"style":{"spacing":{"blockGap":"0.1rem"}},"layout":{"type":"constrained"}} -->
				<div class="wp-block-group">
					<!-- wp:site-title {"level":1,"fontSize":"x-large"} /-->
					<!-- wp:site-tagline {"fontSize":"x-small","style":{"color":{"text":"var:preset|color|muted"}}} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"news-masthead-actions","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"right"}} -->
			<div class="wp-block-group news-masthead-actions">
				<!-- wp:navigation {"layout":{"type":"flex","justifyContent":"right"}} /-->
				<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'news-block-theme' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search news...', 'news-block-theme' ); ?>","width":210,"widthUnit":"px","buttonText":"<?php esc_attr_e( 'Search', 'news-block-theme' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"style":{"border":{"radius":"4px"}}} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
