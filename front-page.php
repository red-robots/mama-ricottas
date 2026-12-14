<?php
get_header(); ?>
<div id="primary" class="full-content-area clear">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php  
			$intro_title = get_field('intro_title');
			$intro_text = get_field('intro_text');
			$title_row2 = get_field('title_row2');
			$text_row2 = get_field('text_row2');
			$foodimages = get_field('images_row2');
			$title_row3 = get_field('title_row3');
			$text_row3 = get_field('text_row3');
		?>

		<?php if ($intro_title || $intro_text) { ?>
		<?php
			// Accessibility (no visual change): the Intro Title field holds its own
			// heading (an <h1>). Inside <h2 class="stitle"> the browser closes the
			// <h2> before the <h1>, leaving an empty <h2> (kept for spacing, hidden
			// from screen readers). The intro heading also names this section.
			$intro_has_heading = $intro_title && preg_match( '/<h[1-6][\s>]/i', $intro_title );
			if ( $intro_has_heading && ! preg_match( '/<h[1-6][^>]*\sid=/i', $intro_title ) ) {
				$intro_title = preg_replace( '/<h([1-6])([\s>])/i', '<h$1 id="home-intro-title"$2', $intro_title, 1 );
			}
			$row1_label = $intro_has_heading
				? ' aria-labelledby="home-intro-title"'
				: ( $intro_title ? ' aria-labelledby="home-row1-title"' : ' aria-label="Introduction"' );
		?>
		<section class="section text-center clear row1"<?php echo $row1_label; ?>>
			<div class="icondiv"><span class="grape"><i class="mr-grape"></i></span></div>
			<div class="medwrap">
				<?php if ($intro_has_heading) { ?>
				<h2 class="stitle" aria-hidden="true"></h2><?php echo $intro_title ?>
				<?php } elseif ($intro_title) { ?>
				<h2 class="stitle" id="home-row1-title"><?php echo $intro_title ?></h2>
				<?php } ?>
				<?php if ($intro_text) { ?>
				<div class="stext"><?php echo $intro_text ?></div>
				<?php } ?>
			</div>
		</section>	
		<?php } ?>

		<?php if ($title_row2 || $text_row2) { ?>
		<section class="section clear row2"<?php echo $title_row2 ? ' aria-labelledby="home-row2-title"' : ' aria-label="Our food"'; ?>>
			<div class="flexrow clear">
				<div class="flexbox col1">
					<div class="inside">
						<?php if ($title_row2) { ?>
						<h2 class="stitle" id="home-row2-title"><?php echo $title_row2 ?></h2>
						<?php } ?>
						<?php if ($text_row2) { ?>
						<div class="stext"><?php echo $text_row2 ?></div>
						<?php } ?>
					</div>
				</div>
				<div class="flexbox col2">
					<?php if ($foodimages) { ?>
						<div class="foodimages">
							<ul class="slides">
								<?php foreach ($foodimages as $img) { ?>
								<li class="food-img">
									<div class="imgdiv" style="background-image:url('<?php echo $img['url'] ?>')"></div>
									<img class="px" src="<?php echo get_bloginfo("template_url")?>/images/px.png" alt="" aria-hidden="true"></li>	
								<?php } ?>
							</ul>
						</div>
					<?php } ?>
				</div>
			</div>
		</section>	
		<?php } ?>

		<?php if ($title_row3 || $text_row3) { ?>
		<section class="section text-center clear row3"<?php echo $title_row3 ? ' aria-labelledby="home-row3-title"' : ' aria-label="Atmosphere"'; ?>>
			<div class="icondiv"><span class="fire"><i class="mr-fire"></i></span></div>
			<div class="medwrap">
				<?php if ($title_row3) { ?>
				<h2 class="stitle" id="home-row3-title"><?php echo $title_row3 ?></h2>
				<?php } ?>
				<?php if ($text_row3) { ?>
				<div class="stext"><?php echo $text_row3 ?></div>
				<?php } ?>
			</div>
		</section>	
		<?php } ?>

	<?php endwhile; ?>
</div><!-- #primary -->
<?php
get_footer();
