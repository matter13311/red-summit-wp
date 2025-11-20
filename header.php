<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package red_and_black
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
	<!-- Tailwind CDN (play.tailwindcss.com) – works instantly, no build step -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          primary: '#2563eb',
        }
      }
    }
  }
</script>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'red-and-black' ); ?></a>

<header class="bg-white shadow-sm border-b">
  <div class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
    <a href="<?php echo home_url('/'); ?>" class="text-2xl font-bold text-primary">
      <?php bloginfo('name'); ?>
    </a>
      <?php
      wp_nav_menu(array(
        'theme_location'  => 'primary',
        'container'       => false,
        'menu_class'      => 'flex space-x-10',
        'fallback_cb'     => false,
        'depth'           => 1,
      ));
      ?>

    <!-- Mobile menu button (optional) -->
    <button class="md:hidden">Menu</button>
  </div>
</header>
