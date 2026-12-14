	</div><!-- #content -->

	<?php
		$reservation_title = get_field('reservation_title','option');
		$reservation_link = get_field('reservation_link','option');

		$social[] = array('facebook','fab fa-facebook-square','Facebook');
		$social[] = array('instagram','fab fa-instagram','Instagram');
		$social[] = array('twitter','fab fa-twitter-square','Twitter');
		$social_links = array();
		foreach($social as $s) {
			$field = $s[0];
			$val = get_field($field,'option');
			$icon = $s[1];
			if($val) {
				$social_links[$field] = array($val,$icon,$s[2]);
			}
		}

		$footer_text = get_field('partners_text','option');
		$partners = get_field('partners_list','option');

		$address = get_field('address','option');
		$phone = get_field('phone','option');
		$hours = get_field('hours','option');
	?>
	<footer id="colophon" class="site-footer1" role="contentinfo">
		<?php if ($reservation_title && $reservation_link) { ?>
		<div class="foottop clear">
			<div class="wrapper text-center">
				<a class="fbtn" href="<?php echo $reservation_link ?>" target="_blank" rel="noopener"><span class="mr-calendar" aria-hidden="true"></span><?php echo $reservation_title ?><span class="screen-reader-text new-tab-note"> (opens in a new tab)</span></a>
			</div>
		</div>
		<?php } ?>

		<div class="footbottom clear">
			<div class="wrapper">

				<div class="foot-contact-info">
					<div class="midwrap">
						<?php if ($social_links) { ?>
						<div class="social-media-col col3 clear">
							<div class="vertical-middle">
								<span class="sp span1">FOLLOW US</span>
								<span class="sp span2">
									<?php foreach ($social_links as $k=>$e) { ?>
										<a class="<?php echo $k ?>" href="<?php echo $e[0] ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( "Mama Ricotta's on " . $e[2] . ' (opens in a new tab)' ); ?>"><i class="<?php echo $e[1] ?>" aria-hidden="true"></i></a>
									<?php } ?>
								</span>
							</div>
						</div>	
						<?php } ?>

						<?php if ($address || $phone) { ?>
						<div class="foot-address col3">
							<address>
								<?php
  $google_maps_url = 'https://www.google.com/maps?q=Mama+Ricotta%27s,+601+S+Kings+Dr+AA,+Charlotte,+NC+28204';
?>
<a href="<?php echo esc_url($google_maps_url); ?>" target="_blank" rel="noopener noreferrer">
  <?php echo $address; ?><span class="screen-reader-text new-tab-note"> (opens in a new tab)</span>
</a>
								<?php if ($phone) { ?>
								<div class="phone"><a href="tel:<?php echo format_phone_number($phone); ?>"><?php echo $phone ?></a></div>
								<?php } ?>
							</address>
						</div>
						<?php } ?>

						<?php if ($hours) { ?>
						<div class="foot-hours col3">
							<?php echo $hours; ?>
						</div>
						<?php } ?>
					</div>
				</div>
				

				<?php if ($footer_text) { ?>
				<div class="footer-text text-center clear"><?php echo $footer_text ?></div>
				<?php } ?>

				<?php if ($partners) { ?>
				<div class="section-partners fullwrap">
					<div class="flexrow">
						<?php foreach ($partners as $p) { 
						$a_id = $p['ID'];
						$attachment_link = get_field("attachment_link",$a_id); 
						?>
						<div class="info">
							<?php if ($attachment_link) { ?>
								<a href="<?php echo $attachment_link ?>" target="_blank" rel="noopener"><img src="<?php echo $p['url'] ?>" alt="<?php echo esc_attr( $p['title'] ) ?>" /><span class="screen-reader-text new-tab-note"> (opens in a new tab)</span></a>
							<?php } else { ?>
								<img src="<?php echo $p['url'] ?>" alt="<?php echo esc_attr( $p['title'] ) ?>" />
							<?php } ?>
						</div>	
						<?php } ?>
					</div>
				</div>
				<?php } ?>
				<div class="siteby">Designed by <a href="https://bellaworksweb.com" target="_blank" rel="noopener">BW<span class="screen-reader-text new-tab-note"> (opens in a new tab)</span></a></div>
			</div>
		</div>

	</footer><!-- #colophon -->
</div><!-- #page -->
<script type="text/javascript">
		
	</script>

<?php if ( is_front_page() ) { ?>
	<script type="text/javascript">
	// 	jQuery(document).ready(function ($) {
	// // Popup
			
	// 	});
	</script>
<script type="text/javascript">




/* Video Controls */
window.onload = function() {
	// popuup
	//$.colorbox({inline:true, href:".ajax"});
	// Video
	var video = document.getElementById("video");
	document.getElementById('video').play();

	// Buttons
	var playButton = document.getElementById("play-pause");
	var fullScreenButton = document.getElementById("full-screen");


	// Event listener for the play/pause button
	playButton.addEventListener("click", function() {
	  if (video.paused == true) {
	    // Play the video
	    video.play();

	    // Update the button text to 'Pause'
	    playButton.innerHTML = "Pause";
	    playButton.classList.add("pause");
	    playButton.classList.remove("play");
	  } else {
	    // Pause the video
	    video.pause();

	    // Update the button text to 'Play'
	    playButton.innerHTML = "Play";
	    playButton.classList.add("play");
	    playButton.classList.remove("pause");
	  }
	});

	// Event listener for the full-screen button
	fullScreenButton.addEventListener("click", function() {
	  if (video.requestFullscreen) {
	    video.requestFullscreen();
	  } else if (video.mozRequestFullScreen) {
	    video.mozRequestFullScreen(); // Firefox
	  } else if (video.webkitRequestFullscreen) {
	    video.webkitRequestFullscreen(); // Chrome and Safari
	  }
	});
}
</script>	
<?php } ?>

<?php wp_footer();
$active = get_field('turn_on_popup', 'option');
if( $active[0] == 'turnon' && is_front_page() ) {
?>
<?php if(is_front_page()) { ?>
	<script type="text/javascript">
		jQuery(document).ready(function ($) {
			// Popup
			// Accessibility: name the dialog, mark it modal, and put focus
			// somewhere sensible after it closes (it opens on load, so there
			// is no earlier focus to return to). No visual change.
			$.colorbox({
				inline: true,
				href: ".ajax",
				returnFocus: false,
				onComplete: function () {
					$('#colorbox').attr({ 'aria-modal': 'true', 'aria-label': 'Special offer' });
				},
				onClosed: function () {
					var page = document.getElementById('page');
					if (page) {
						page.setAttribute('tabindex', '-1');
						page.focus({ preventScroll: true });
					}
				}
			});
		});
	</script>
<?php }} ?>

</body>
</html>
