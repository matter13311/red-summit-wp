<?php
/**
 * Front Page – Full custom homepage
 */

get_header(); ?>

<main class="min-h-screen">
    <?php
    // Load each section – order is controlled here
    get_template_part('template-parts/hero');
    ?>
</main>

<?php get_footer(); ?>