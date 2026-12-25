<?php
/**
 * Title: Search Results Layout
 * Slug: news-block-theme/search-results
 * Categories: news-block-theme
 * Inserter: no
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"2rem"},"padding":{"left":"1.5rem","right":"1.5rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:2rem;padding-right:1.5rem;padding-left:1.5rem">
	<!-- wp:query-title {"type":"search","fontSize":"xx-large"} /-->
	<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'news-block-theme' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search news and topics...', 'news-block-theme' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'news-block-theme' ); ?>"} /-->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"news-search-columns","style":{"spacing":{"blockGap":{"left":"2.5rem"},"padding":{"left":"1.5rem","right":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide news-search-columns" style="padding-right:1.5rem;padding-left:1.5rem">
	<!-- wp:column {"width":"68%"} -->
	<div class="wp-block-column" style="flex-basis:68%">
		<!-- wp:query {"queryId":3,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true}} -->
		<div class="wp-block-query">
			<!-- wp:post-template -->
				<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem","padding":{"bottom":"1.25rem"}},"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"constrained"}} -->
				<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-bottom:1.25rem">
					<!-- wp:post-terms {"term":"category"} /-->
					<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"large"} /-->
					<!-- wp:post-date {"fontSize":"x-small","style":{"color":{"text":"var:preset|color|muted"}}} /-->
					<!-- wp:post-excerpt {"moreText":"<?php esc_attr_e( 'Read more', 'news-block-theme' ); ?>","excerptLength":25} /-->
				</div>
				<!-- /wp:group -->
			<!-- /wp:post-template -->

			<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"},"style":{"spacing":{"margin":{"top":"2rem"}}}} -->
				<!-- wp:query-pagination-previous /-->
				<!-- wp:query-pagination-numbers /-->
				<!-- wp:query-pagination-next /-->
			<!-- /wp:query-pagination -->

			<!-- wp:query-no-results -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Sorry, no articles matched your search. Please try another keyword.', 'news-block-theme' ); ?></p>
				<!-- /wp:paragraph -->
			<!-- /wp:query-no-results -->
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
