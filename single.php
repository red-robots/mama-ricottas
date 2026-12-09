<?php
/**
 * The template for displaying all single posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package ACStarter
 */

get_header(); ?>

	<div id="primary" class="content-area">
		<main id="main" class="site-main" role="main">

		<?php while ( have_posts() ) : the_post(); ?>

				<div class="fullwidth clear">
					<header class="entry-header" style="padding-top: 40px;">
						<h1 class="entry-title"><?php the_title(); ?></h1>
					</header>

					<?php 
						$photo = get_the_post_thumbnail(); 
					?>

					<?php if ( $photo ) { ?>
					<div class="feat-image">
						<?php echo the_post_thumbnail('large'); ?>
					</div>
					<?php } ?>

<!-- 					<div class="entry-content <?php //echo ($photo) ? 'half':'full';?>"> -->
					<div class="entry-content full">
						<?php the_content(); ?>
					</div>
				</div>

			<?php endwhile; ?>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
get_sidebar();
get_footer();
