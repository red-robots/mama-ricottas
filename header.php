<?php
/**
 * The header for theme.
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package ACStarter
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="http://gmpg.org/xfn/11">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
<link href="https://fonts.googleapis.com/css?family=Damion|Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i|Raleway:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">
<script defer src="<?php bloginfo( 'template_url' ); ?>/assets/svg-with-js/js/fontawesome-all.js"></script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "Inside the Kitchen: How Pasta Restaurants Master Sauce Pairing",
  "description": ": Go behind the scenes of pasta restaurants to discover how expert chefs master sauce pairing, matching pasta shapes & flavors for the perfect Italian dish.",
  "image": "https://www.mamaricottas.com/site/wp-content/uploads/2025/09/Pasta-Restaurant-Mama-Ricottas-min.png",
  "author": {
    "@type": "Organization",
    "name": "Mama Ricottas"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Mama Ricottas",
    "logo": {
      "@type": "ImageObject",
      "url": "https://www.mamaricottas.com/site/wp-content/uploads/2019/07/logo.png"
    }
  },
  "datePublished": "2025-09-30",
  "dateModified": "2025-09-30",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://pacostacosandtequila/how-restaurants-perfect-pasta-sauce-pairings"
  }
}
</script>




<!-- 
Bellaworks one!!

	
	
<?php wp_head(); ?>

<meta name="google-site-verification" content="_OyrEGRttCyvqzfjNdOE0xOcD_4pq4dzHPL8kLs4HYc" />

</head>

<body <?php body_class(); ?>>
<!-- Gift Card popup -->
<?php 
$active = get_field('turn_on_popup', 'option');
$offer = get_field('offer', 'option');
$btnText = get_field('button_text', 'option');
$btnLink = get_field('button_link', 'option');
// echo '<pre>';
// print_r($active);
// echo '</pre>';

if( $active[0] == 'turnon' && is_front_page() ) { ?>
	<?php
	// The offer is usually just an image with no alt text, so give the link a name.
	$offer_label = trim( wp_strip_all_tags( (string) $offer ) );
	if ( ! $offer_label ) {
		$offer_label = $btnText ? wp_strip_all_tags( $btnText ) : 'Gift cards';
	}
	?>
	<div style="display: none;">
		<div class='ajax popup' >
			<a href="<?php echo $btnLink; ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $offer_label . ' (opens in a new tab)' ); ?>">
				<?php echo $offer; ?>
			</a>
		<br>
			<div class="view-btn">
				<a href="<?php echo $btnLink; ?>" target="_blank" rel="noopener"><?php echo $btnText; ?><span class="screen-reader-text new-tab-note"> (opens in a new tab)</span></a>
			</div>
		</div>
	</div>
<?php } ?>


	<!-- <div style='display:none'>
		<div id='inline_content' class="ajax popup">
			<a href="https://direct.chownow.com/order/9704/locations/13254" target="_blank">
				<img src="<?php bloginfo('template_url'); ?>/images/curbside.jpg">
			</a>
		</div>
	</div> -->


<div id="page" class="site clear">
	<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'acstarter' ); ?></a>

	<header id="masthead" class="site-header clear" role="banner">
		<div class="wrapper">

			<div class="topmenuwrap clear">
				<div class="topmenu">
					<?php wp_nav_menu( array( 'menu' => 'Top Menu', 'menu_id' => 'top-menu', 'container'=>false ) ); ?>
					<?php $order_options = get_field('order_options','option'); ?>
					<?php if ($order_options) { ?>
					<?php // Opened by the "Order Online" button in the Top Menu (see bellaworks_order_online_button() in inc/theme.php and assets/js/a11y.js). ?>
					<div class="order-options" id="order-options">
						<?php foreach ($order_options as $o) { 
							$o_link = $o['link'];
							$o_logo = $o['logo'];  
							$o_text = $o['text']; ?>
							<?php if ($o_link && $o_logo) { ?>
								<div class="orderlink">
									<a href="<?php echo $o_link ?>" target="_blank" rel="noopener">
										<img src="<?php echo $o_logo['url'] ?>" alt="<?php echo $o_text ? '' : esc_attr( $o_logo['alt'] ? $o_logo['alt'] : $o_logo['title'] ); ?>">
										<?php if ($o_text) { ?>
										<span class="text"><?php echo $o_text ?></span>	
										<?php } ?>
										<span class="screen-reader-text new-tab-note"> (opens in a new tab)</span>
									</a>
								</div>
							<?php } ?>	
						<?php } ?>
						<div class="closediv clear"><button type="button" id="close-order" class="close-order">Close</button></div>
					</div>
					<?php } ?>
				</div>
			</div>

			<?php if( get_custom_logo() ) { ?>
	            <div class="logo">
	            	<?php the_custom_logo(); ?>
	            </div>
	        <?php } else { ?>
	            <h1 class="logo">
		            <a href="<?php bloginfo('url'); ?>"><?php bloginfo('name'); ?></a>
	            </h1>
	        <?php } ?>


			<nav id="site-navigation" class="main-navigation clear" role="navigation">
				<button type="button" id="toggleMenu" class="menu-toggle" aria-controls="site-navwrap" aria-expanded="false"><span class="sr-only">MENU</span><span class="bar" aria-hidden="true"></span></button>
				<div class="navwrap clear" id="site-navwrap">
					<?php wp_nav_menu( array( 'menu' => 'Main Menu Left', 'menu_id' => 'menu-left', 'container_class'=>'menudiv mleft' ) ); ?>
					<?php wp_nav_menu( array( 'menu' => 'Main Menu Right', 'menu_id' => 'menu-right', 'container_class'=>'menudiv mright' ) ); ?>
				</div>
			</nav><!-- #site-navigation -->
	</div><!-- wrapper -->
	</header><!-- #masthead -->

	<?php get_template_part('template-parts/content','hero'); ?>

	<div id="content" class="site-content wrapper">
