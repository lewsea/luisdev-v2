<?php
/**
 * Title: Code and notes
 * Slug: luisdev/code-and-notes
 * Categories: luisdev-blog, text
 * Block Types: core/post-content
 * Description: A code sample with a concise explanation beside it on wide screens.
 */
?>

<!-- wp:group {"className":"blog-code-notes","layout":{"type":"constrained","contentSize":"72rem"}} -->
<div class="wp-block-group blog-code-notes">
    <!-- wp:columns {"verticalAlignment":"top","className":"blog-code-notes__grid"} -->
    <div class="wp-block-columns are-vertically-aligned-top blog-code-notes__grid">
        <!-- wp:column {"width":"62%"} -->
        <div class="wp-block-column" style="flex-basis:62%">
            <!-- wp:code -->
            <pre class="wp-block-code"><code>// Add the smallest useful code example here.</code></pre>
            <!-- /wp:code -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"width":"38%"} -->
        <div class="wp-block-column" style="flex-basis:38%">
            <!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading">Why this works</h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>Explain the trade-off, constraint, or mechanism behind the example.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->
</div>
<!-- /wp:group -->
