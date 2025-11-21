<?php
/**
 * Title: Footer
 * Slug: holy-canvas/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: Footer columns with logo, title, tagline and links.
 *
 * @package WordPress
 * @subpackage Holy Canvas
 * @since Holy Canvas 1.0
 */
?>
<!-- wp:group {"metadata":{"name":"Holy Canvas Footer"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}},"dimensions":{"minHeight":""}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide  holy-canvas-footer" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"align":"wide","style":{"dimensions":{"minHeight":"100px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
    <div class="wp-block-group alignwide" style="min-height:100px">
        <!-- wp:paragraph -->
        <p><?php esc_html_e('Powered by Holy Canvas WordPress Theme', 'holy-canvas');?></p>
        <!-- /wp:paragraph -->

        <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"#1f1f1f"}}}}} -->
        <p class="has-link-color">
            <?php
            printf(
                    /* translators: Site By Vonsheezy. %s: Vonsheezy site link. */
                    esc_html__( 'Site By %s', 'holy-canvas' ),
                    '<a href="' . esc_url( __( 'https://vonsheezy.com/', 'holy-canvas' ) ) . '" rel="nofollow">Vonsheezy</a> <span style="color:red;font-family: system-ui;">♥</span>'
            );
            ?>
        </p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->
