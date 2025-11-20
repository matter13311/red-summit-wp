<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package red_and_black
 */
get_header();
?>

<main id="primary" class="site-main py-12">
    <div class="max-w-4xl mx-auto px-6">

        <!-- Page Title -->
        <h1 class="text-4xl font-bold text-gray-900 mb-8">
            <?php the_title(); ?>
        </h1>

        <!-- Page Content (what you type in the editor) -->
        <div class="prose prose-lg max-w-none">
            <?php the_content(); ?>
        </div>

    </div>
</main>

<?php
get_footer();
