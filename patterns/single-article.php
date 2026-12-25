<?php
/**
 * Title: Single Article Layout
 * Slug: news-block-theme/single-article
 * Categories: news-block-theme
 * Inserter: no
 */
?>
<!-- wp:columns {"align":"wide","className":"news-single-columns","style":{"spacing":{"blockGap":{"left":"2.5rem"},"padding":{"left":"1.5rem","right":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide news-single-columns" style="padding-right:1.5rem;padding-left:1.5rem">
	<!-- wp:column {"width":"68%"} -->
	<div class="wp-block-column" style="flex-basis:68%">
		<!-- wp:group {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group">
			<!-- wp:post-terms {"term":"category"} /-->
			<!-- wp:post-title {"level":1,"fontSize":"xx-large"} /-->
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"},"fontSize":"small","style":{"color":{"text":"var:preset|color|muted"}}} -->
			<div class="wp-block-group has-small-font-size" style="color:var(--wp--preset--color--muted)">
				<!-- wp:avatar {"size":32,"style":{"border":{"radius":"16px"}}} /-->
				<!-- wp:post-author-name {"isLink":true} /-->
				<!-- wp:post-date /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:post-featured-image {"aspectRatio":"16/9","style":{"border":{"radius":"6px"}}} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:post-content {"layout":{"type":"constrained"},"style":{"spacing":{"margin":{"top":"1.5rem","bottom":"2rem"}}}} /-->

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"1rem","bottom":"1rem"}},"border":{"top":{"color":"var:preset|color|border","width":"1px"},"bottom":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:1rem;padding-bottom:1rem">
			<!-- wp:post-terms {"term":"post_tag","prefix":"<?php esc_attr_e( 'Topics: ', 'news-block-theme' ); ?>"} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"news-author-box","style":{"spacing":{"padding":{"top":"1.25rem","right":"1.25rem","bottom":"1.25rem","left":"1.25rem"},"margin":{"top":"1.5rem"}},"border":{"color":"var:preset|color|border","width":"1px","radius":"6px"}},"backgroundColor":"surface","layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group news-author-box has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:6px;margin-top:1.5rem;padding-top:1.25rem;padding-right:1.25rem;padding-bottom:1.25rem;padding-left:1.25rem">
			<!-- wp:avatar {"size":56,"style":{"border":{"radius":"28px"}}} /-->
			<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group">
				<!-- wp:post-author-name {"isLink":true,"fontSize":"medium"} /-->
				<!-- wp:post-author-biography {"fontSize":"small"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"news-post-nav","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"},"style":{"spacing":{"margin":{"top":"1.5rem","bottom":"2rem"},"blockGap":"1rem"}}} -->
		<div class="wp-block-group news-post-nav" style="margin-top:1.5rem;margin-bottom:2rem">
			<!-- wp:post-navigation-link {"type":"previous","label":"<?php esc_attr_e( '← Previous Story', 'news-block-theme' ); ?>"} /-->
			<!-- wp:post-navigation-link {"label":"<?php esc_attr_e( 'Next Story →', 'news-block-theme' ); ?>"} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:comments -->
		<div class="wp-block-comments">
			<!-- wp:comments-title /-->
			<!-- wp:comment-template -->
				<!-- wp:columns -->
				<div class="wp-block-columns">
					<!-- wp:column {"width":"40px"} -->
					<div class="wp-block-column" style="flex-basis:40px">
						<!-- wp:avatar {"size":40,"style":{"border":{"radius":"20px"}}} /-->
					</div>
					<!-- /wp:column -->
					<!-- wp:column -->
					<div class="wp-block-column">
						<!-- wp:comment-author-name {"fontSize":"small"} /-->
						<!-- wp:comment-date {"fontSize":"x-small"} /-->
						<!-- wp:comment-content /-->
						<!-- wp:comment-reply-link {"fontSize":"small"} /-->
					</div>
					<!-- /wp:column -->
				</div>
				<!-- /wp:columns -->
			<!-- /wp:comment-template -->
			<!-- wp:comments-pagination -->
				<!-- wp:comments-pagination-previous /-->
				<!-- wp:comments-pagination-numbers /-->
				<!-- wp:comments-pagination-next /-->
			<!-- /wp:comments-pagination -->
			<!-- wp:post-comments-form /-->
		</div>
		<!-- /wp:comments -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"32%"} -->
	<div class="wp-block-column" style="flex-basis:32%">
		<!-- wp:template-part {"slug":"sidebar","tagName":"aside"} /-->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
