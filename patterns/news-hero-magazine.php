<?php
/**
 * Title: 3-Column Magazine Newsroom Hero
 * Slug: news-block-theme/news-hero-magazine
 * Categories: news-block-theme
 * Description: Big-company newsroom hero with Left Headlines, Center Lead Story, and Right Editor's Picks.
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"left":"1.5rem","right":"1.5rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-right:1.5rem;padding-left:1.5rem">
	<!-- wp:columns {"align":"wide","className":"news-hero-columns","style":{"spacing":{"blockGap":{"left":"2rem","top":"1.5rem"},"padding":{"bottom":"2rem"}},"border":{"bottom":{"color":"var:preset|color|border","width":"2px"}}}} -->
	<div class="wp-block-columns alignwide news-hero-columns" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:2px;padding-bottom:2rem">
		<!-- wp:column {"width":"25%"} -->
		<div class="wp-block-column" style="flex-basis:25%">
			<!-- wp:heading {"level":3,"fontSize":"small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.06em"},"color":{"text":"var:preset|color|primary"},"spacing":{"margin":{"bottom":"0.85rem"}}}} -->
			<h3 class="wp-block-heading has-text-color has-small-font-size" style="color:var(--wp--preset--color--primary);margin-bottom:0.85rem;letter-spacing:0.06em;text-transform:uppercase"><?php esc_html_e( 'Latest Wire', 'news-block-theme' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:query {"queryId":30,"query":{"perPage":4,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"news-headline-list"} -->
			<div class="wp-block-query news-headline-list">
				<!-- wp:post-template -->
					<!-- wp:post-terms {"term":"category"} /-->
					<!-- wp:post-title {"level":4,"isLink":true,"fontSize":"medium"} /-->
					<!-- wp:post-date {"fontSize":"x-small","style":{"color":{"text":"var:preset|color|muted"}}} /-->
				<!-- /wp:post-template -->
			</div>
			<!-- /wp:query -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"50%","className":"news-hero-lead"} -->
		<div class="wp-block-column news-hero-lead" style="flex-basis:50%">
			<!-- wp:query {"queryId":31,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false}} -->
			<div class="wp-block-query">
				<!-- wp:post-template -->
					<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"constrained"}} -->
					<div class="wp-block-group">
						<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->
						<!-- wp:post-terms {"term":"category"} /-->
						<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"xx-large"} /-->
						<!-- wp:post-excerpt {"moreText":"<?php esc_attr_e( 'Read full story', 'news-block-theme' ); ?>","excerptLength":28} /-->
						<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"},"fontSize":"x-small","style":{"color":{"text":"var:preset|color|muted"}}} -->
						<div class="wp-block-group has-x-small-font-size" style="color:var(--wp--preset--color--muted)">
							<!-- wp:post-author-name {"isLink":true} /-->
							<!-- wp:post-date /-->
						</div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:group -->
				<!-- /wp:post-template -->
			</div>
			<!-- /wp:query -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"25%"} -->
		<div class="wp-block-column" style="flex-basis:25%">
			<!-- wp:heading {"level":3,"fontSize":"small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.06em"},"color":{"text":"var:preset|color|contrast"},"spacing":{"margin":{"bottom":"0.85rem"}}}} -->
			<h3 class="wp-block-heading has-text-color has-small-font-size" style="color:var(--wp--preset--color--contrast);margin-bottom:0.85rem;letter-spacing:0.06em;text-transform:uppercase"><?php esc_html_e( 'Trending Now', 'news-block-theme' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:query {"queryId":32,"query":{"perPage":4,"pages":0,"offset":5,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"news-headline-list news-trending-numbered"} -->
			<div class="wp-block-query news-headline-list news-trending-numbered">
				<!-- wp:post-template -->
					<!-- wp:post-terms {"term":"category"} /-->
					<!-- wp:post-title {"level":4,"isLink":true,"fontSize":"medium"} /-->
					<!-- wp:post-date {"fontSize":"x-small","style":{"color":{"text":"var:preset|color|muted"}}} /-->
				<!-- /wp:post-template -->
			</div>
			<!-- /wp:query -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
