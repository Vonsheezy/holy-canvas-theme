<?php
/**
 * Title: Holy Banner Image
 * Slug: holy-canvas/holy-banner-image
 * Categories: Banner
 * Block Types: core/template-part/holy-banner-image
 * Description: Holy Banner Image.
 *
 * @package WordPress
 * @subpackage Holy Canvas
 * @since Holy Canvas 1.0
 */
?>
<!-- wp:group {"metadata":{"categories":["Banner"],"patternName":"holy-canvas/holy-banner-image","name":"Holy Banner Image"},"className":"holy-banner-image-wrapper","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group holy-banner-image-wrapper" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
        <!-- wp:image {"id":71,"sizeSlug":"large","linkDestination":"none","align":"full"} -->
        <figure class="wp-block-image alignfull size-large">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/header-img.png" alt="Header image" class="wp-image-71"/>
        </figure>
        <!-- /wp:image -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->