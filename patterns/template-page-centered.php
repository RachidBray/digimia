<?php
/**
 * Title: Page, centered
 * Slug: digimia/template-page-centered
 * Description: The default page layout: the title and text in a centered reading column, with wide and full-width blocks spreading wider, so page designs keep their full-width sections.
 * Categories: digimia/pages
 * Keywords: page, centered
 * Viewport Width: 1500
 * Template Types: page
 * Inserter: false
 */
?>
<!-- wp:template-part {"slug":"header","tagName":"header","area":"header"} /-->

<!-- wp:group {"tagName":"main","metadata":{"name":"Content"},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<main class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0"><!-- wp:group {"metadata":{"name":"Page header"},"className":"digimia-page-header","style":{"spacing":{"blockGap":"var:preset|spacing|x-large"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group digimia-page-header"><!-- wp:post-title {"level":1,"fontSize":"xx-large"} /-->

<!-- wp:post-featured-image {"aspectRatio":"16/9","style":{"border":{"radius":"var(--wp--custom--radius--lg)"}}} /--></div>
<!-- /wp:group -->

<!-- wp:post-content {"className":"digimia-page-content","layout":{"type":"constrained"}} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer","area":"footer"} /-->
