<?php
/**
 * Title: Hero Featured News
 * Slug: news-block-theme/hero-featured-news
 * Categories: news-block-theme
 * Description: A featured top story card with image, category, headline, and excerpt.
 */
?>
<!-- wp:query {"queryId":20,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide"} -->
<div class="wp-block-query alignwide">
	<!-- wp:post-template -->
		<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"2rem"},"padding":{"top":"1.5rem","right":"1.5rem","bottom":"1.5rem","left":"1.5rem"}},"border":{"color":"var:preset|color|border","width":"1px","radius":"8px"}},"backgroundColor":"surface"} -->
		<div class="wp-block-columns are-vertically-aligned-center has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:8px;padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
			<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
			<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"6px"}}} /-->
			</div>
			<!-- /wp:column -->
			<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
			<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
				<!-- wp:post-terms {"term":"category"} /-->
				<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"x-large"} /-->
				<!-- wp:post-excerpt {"moreText":"<?php esc_attr_e( 'Read full story', 'news-block-theme' ); ?>","excerptLength":28} /-->
				<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"},"fontSize":"small","style":{"color":{"text":"var:preset|color|muted"}}} -->
				<div class="wp-block-group has-small-font-size" style="color:var(--wp--preset--color--muted)">
					<!-- wp:post-author-name {"isLink":true} /-->
					<!-- wp:post-date /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->
	<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
