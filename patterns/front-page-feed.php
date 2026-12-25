<?php
/**
 * Title: Front Page News Feed with Sidebar
 * Slug: news-block-theme/front-page-feed
 * Categories: news-block-theme
 * Inserter: no
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"left":"1.5rem","right":"1.5rem","bottom":"2rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-right:1.5rem;padding-bottom:2rem;padding-left:1.5rem">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"2.5rem"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"68%"} -->
		<div class="wp-block-column" style="flex-basis:68%">
			<!-- wp:heading {"level":2,"fontSize":"x-large","style":{"spacing":{"margin":{"bottom":"1.25rem"}}}} -->
			<h2 class="wp-block-heading has-x-large-font-size" style="margin-bottom:1.25rem"><?php esc_html_e( 'More Latest News', 'news-block-theme' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:query {"queryId":11,"query":{"perPage":6,"pages":0,"offset":4,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"news-feed-cards"} -->
			<div class="wp-block-query news-feed-cards">
				<!-- wp:post-template {"layout":{"type":"grid","columnCount":2}} -->
					<!-- wp:group {"style":{"spacing":{"blockGap":"0.6rem","padding":{"top":"1rem","right":"1rem","bottom":"1.25rem","left":"1rem"}},"border":{"color":"var:preset|color|border","width":"1px","radius":"8px"}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
					<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:8px;padding-top:1rem;padding-right:1rem;padding-bottom:1.25rem;padding-left:1rem">
						<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->
						<!-- wp:post-terms {"term":"category"} /-->
						<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->
						<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"},"fontSize":"x-small","style":{"color":{"text":"var:preset|color|muted"}}} -->
						<div class="wp-block-group has-x-small-font-size" style="color:var(--wp--preset--color--muted)">
							<!-- wp:post-author-name {"isLink":true} /-->
							<!-- wp:post-date /-->
						</div>
						<!-- /wp:group -->
						<!-- wp:post-excerpt {"moreText":"<?php esc_attr_e( 'Read more', 'news-block-theme' ); ?>","excerptLength":18} /-->
					</div>
					<!-- /wp:group -->
				<!-- /wp:post-template -->

				<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"},"style":{"spacing":{"margin":{"top":"2rem"}}}} -->
					<!-- wp:query-pagination-previous /-->
					<!-- wp:query-pagination-numbers /-->
					<!-- wp:query-pagination-next /-->
				<!-- /wp:query-pagination -->
			</div>
			<!-- /wp:query -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"32%"} -->
		<div class="wp-block-column" style="flex-basis:32%">
			<!-- wp:template-part {"slug":"sidebar","tagName":"aside"} /-->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
