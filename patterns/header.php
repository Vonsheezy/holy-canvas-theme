<?php
/**
 * Title: Header
 * Slug: holy-canvas/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Site header with site title and navigation.
 *
 * @package WordPress
 * @subpackage Holy Canvas
 * @since Holy Canvas 1.0
 */
?>
<!-- wp:group {"metadata":{"name":"Holy Canvas Header"},"className":"holy-canvas-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group holy-canvas-header" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"className":"holy-canvas-header-row","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group holy-canvas-header-row">
        <!-- wp:group {"align":"wide","className":"holy-canvas-header-row-left","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
        <div class="wp-block-group alignwide holy-canvas-header-row-left" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)">
            <!-- wp:navigation {"ref":14,"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} /-->
            <!-- wp:site-logo {"width":165,"shouldSyncIcon":true} /-->
            <!-- wp:navigation {"ref":15,"overlayBackgroundColor":"base","overlayTextColor":"contrast","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} /--></div>
        <!-- /wp:group -->

        <!-- wp:buttons {"metadata":{"categories":["Button"],"patternName":"holy-canvas/holy-green-button","name":"Holy Green Button"},"style":{"spacing":{"padding":{"right":"0","left":"0","top":"0","bottom":"0"},"margin":{"top":"0","bottom":"0"},"blockGap":{"top":"0","left":"0"}},"layout":{"selfStretch":"fit","flexSize":null},"typography":{"fontSize":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
        <div class="wp-block-buttons has-custom-font-size" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;font-size:1rem">
            <!-- wp:button {"style":{"border":{"radius":"2px","color":"#1f1f1f","width":"2px"},"color":{"background":"#0cce6b","text":"#1f1f1f"},"elements":{"link":{"color":{"text":"#1f1f1f"}}},"spacing":{"padding":{"left":"var:preset|spacing|50","right":"var:preset|spacing|50","top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"typography":{"fontStyle":"normal","fontWeight":"500","textTransform":"uppercase","fontSize":"1rem"}},"fontFamily":"open-sans"} -->
            <div class="wp-block-button">
                <a class="wp-block-button__link has-text-color has-background has-link-color has-border-color has-open-sans-font-family has-custom-font-size wp-element-button" style="border-color:#1f1f1f;border-width:2px;border-radius:2px;color:#1f1f1f;background-color:#0cce6b;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--50);font-size:1rem;font-style:normal;font-weight:500;text-transform:uppercase">Download Holy Kit</a>
            </div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->