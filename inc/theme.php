<?php
/**
 * Custom theme functions.
 *
 * 
 *
 * @package ACStarter
 */

/*-------------------------------------
	Custom client login, link and title.
---------------------------------------*/
function my_login_logo() { 
  $custom_logo_id = get_theme_mod( 'custom_logo' );
  $logoImg = wp_get_attachment_image_src($custom_logo_id,'large');
  $logo_url = ($logoImg) ? $logoImg[0] : '';
  if($custom_logo_id) { ?>
  <style type="text/css">
    body.login {
      background: #f6ebdd;
    }
    .login #login_error, .login .message, .login .success,
    body.login form {
      box-shadow: none!important;
    }
    body.login div#login h1 a {
      <?php if($logo_url) { ?>
        background-image: url(<?php echo $logo_url; ?>);
      <?php } ?> 
      background-size: contain;
      width: 100%;
      height: 75px;
    }
    .login #backtoblog, .login #nav {
      text-align: center;
    }
    .login #backtoblog a:hover, .login #nav a:hover, .login h1 a:hover {
      color: #940b0b!important;
    }
  </style>
<?php }
}
add_action( 'login_enqueue_scripts', 'my_login_logo' );

// Change Link
function loginpage_custom_link() {
	return the_permalink();
}
add_filter('login_headerurl','loginpage_custom_link');


/*-------------------------------------
	Adds Options page for ACF.
---------------------------------------*/
if( function_exists('acf_add_options_page') ) {acf_add_options_page();}

/*-------------------------------------
  Hide Front End Admin Menu Bar
---------------------------------------*/
if ( ! current_user_can( 'manage_options' ) ) {
    show_admin_bar( false );
}
 /*-------------------------------------
  Move Yoast to the Bottom
---------------------------------------*/
function yoasttobottom() {
  return 'low';
}
add_filter( 'wpseo_metabox_prio', 'yoasttobottom');
/*-------------------------------------
  Custom WYSIWYG Styles

  If you are using the Plugin: MRW Web Design Simple TinyMCE

  Keep this commented out to keep from getting duplicate "Format" dropdowns

---------------------------------------*/
// function acc_custom_styles($buttons) {
//   array_unshift($buttons, 'styleselect');
//   return $buttons;
// }
// add_filter('mce_buttons_2', 'acc_custom_styles');


/*
* Callback function to filter the MCE settings


  But always use this to get the custom formats

*/
 
function my_mce_before_init_insert_formats( $init_array ) {  
 
// Define the style_formats array
 
  $style_formats = array(  
    // Each array child is a format with it's own settings
    
    // A block element
    array(  
      'title' => 'Block Color',  
      'block' => 'span',  
      'classes' => 'custom-color-block',
      'wrapper' => true,
      
    ),
    // inline color
    array(  
      'title' => 'Custom Color',  
      'inline' => 'span',  
      'classes' => 'custom-color',
      'wrapper' => true,
      
    ),
     array(
        'title' => 'Header 2',
        'format' => 'h2',
        //'icon' => 'bold'
    ),
    array(
        'title' => 'Header 3',
        'format' => 'h3'
    ),
    array(
        'title' => 'Paragraph',
        'format' => 'p'
    )
  );  
  // Insert the array, JSON ENCODED, into 'style_formats'
  $init_array['style_formats'] = json_encode( $style_formats );  
  
  return $init_array;  
  
} 
// Attach callback to 'tiny_mce_before_init' 
add_filter( 'tiny_mce_before_init', 'my_mce_before_init_insert_formats' ); 
// Add styles to WYSIWYG in your theme's editor-style.css file
function my_theme_add_editor_styles() {
    add_editor_style( 'editor-style.css' );
}
add_action( 'init', 'my_theme_add_editor_styles' );
/*-------------------------------------
  Change Admin Labels
---------------------------------------*/
function change_post_menu_label() {
    global $menu;
    global $submenu;
    $menu[5][0] = 'News';
    $submenu['edit.php'][5][0] = 'News';
    $submenu['edit.php'][10][0] = 'Add News Item';
    //$submenu['edit.php'][15][0] = 'Status'; // Change name for categories
    //$submenu['edit.php'][16][0] = 'Labels'; // Change name for tags
    echo '';
}

function change_post_object_label() {
        global $wp_post_types;
        $labels = &$wp_post_types['post']->labels;
        $labels->name = 'News';
        $labels->singular_name = 'News Item';
        $labels->add_new = 'Add News Item';
        $labels->add_new_item = 'Add News Item';
        $labels->edit_item = 'Edit News Item';
        $labels->new_item = 'News Item';
        $labels->view_item = 'View News Item';
        $labels->search_items = 'Search News';
        $labels->not_found = 'No News found';
        $labels->not_found_in_trash = 'No News found in Trash';
    }
add_action( 'init', 'change_post_object_label' );
add_action( 'admin_menu', 'change_post_menu_label' );

/*-------------------------------------
  Add a last and first menu class option
---------------------------------------*/

function ac_first_and_last_menu_class($items) {
  foreach($items as $k => $v){
    $parent[$v->menu_item_parent][] = $v;
  }
  foreach($parent as $k => $v){
    $v[0]->classes[] = 'first';
    $v[count($v)-1]->classes[] = 'last';
  }
  return $items;
}
add_filter('wp_nav_menu_objects', 'ac_first_and_last_menu_class');
/*-------------------------------------



 Limit File Size in Media Uploader




---------------------------------------*/
define('WPISL_DEBUG', false);

require_once ('wpisl-options.php');

class WP_Image_Size_Limit {

  public function __construct()  {  
      add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array($this, 'add_plugin_links') );
      add_filter('wp_handle_upload_prefilter', array($this, 'error_message'));
  }  

  public function add_plugin_links( $links ) {
    return array_merge(
      array(
        'settings' => '<a href="' . get_bloginfo( 'wpurl' ) . '/wp-admin/options-media.php?settings-updated=true#wpisl-limit">Settings</a>'
      ),
      $links
    );
  }

  public function get_limit() {
    $option = get_option('wpisl_options');

    if ( isset($option['img_upload_limit']) ){
      $limit = $option['img_upload_limit'];
    } else {
      $limit = $this->wp_limit();
    }

    return $limit;
  }

  public function output_limit() {
    $limit = $this->get_limit();
    $limit_output = $limit;
    $mblimit = $limit / 1000;


    if ( $limit >= 1000 ) {
      $limit_output = $mblimit;
    }

    return $limit_output;
  }

  public function wp_limit() {
    $output = wp_max_upload_size();
    $output = round($output);
    $output = $output / 1000000; //convert to megabytes
    $output = round($output);
    $output = $output * 1000; // convert to kilobytes

    return $output;

  }

  public function limit_unit() {
    $limit = $this->get_limit();

    if ( $limit < 1000 ) {
      return 'KB';
    }
    else {
      return 'MB';
    }

  }

  public function error_message($file) {
    $size = $file['size'];
    $size = $size / 1024;
    $type = $file['type'];
    $is_image = strpos($type, 'image');
    $limit = $this->get_limit();
    $limit_output = $this->output_limit();
    $unit = $this->limit_unit();

    if ( ( $size > $limit ) && ($is_image !== false) ) {
       $file['error'] = 'Image files must be smaller than '.$limit_output.$unit;
       if (WPISL_DEBUG) {
        $file['error'] .= ' [ filesize = '.$size.', limit ='.$limit.' ]';
       }
    }
    return $file;
  }

  public function load_styles() {
    $limit = $this->get_limit();
    $limit_output = $this->output_limit();
    $mblimit = $limit / 1000;
    $wplimit = $this->wp_limit();
    $unit = $this->limit_unit();


    ?>
    <!-- .Custom Max Upload Size -->
    <style type="text/css">
    .after-file-upload {
      display: none;
    }
    <?php if ( $limit < $wplimit ) : ?>
    .upload-flash-bypass:after {
      content: 'Maximum image size: <?php echo $limit_output . $unit; ?>.';
      display: block;
      margin: 15px 0;
    }
    <?php endif; ?>

    </style>
    <!-- END Custom Max Upload Size -->
    <?php
  }


}
$WP_Image_Size_Limit = new WP_Image_Size_Limit;
add_action('admin_head', array($WP_Image_Size_Limit, 'load_styles'));
/*-------------------------------------
  Accessibility: new-tab notice on menu items
  Menu items set to "Open link in a new tab" get a screen-reader note.
  (assets/js/a11y.js covers any other target="_blank" link.)
---------------------------------------*/
function bellaworks_menu_new_tab_note( $title, $item, $args = null, $depth = 0 ) {
  if ( isset( $item->target ) && '_blank' === $item->target && false === strpos( $title, 'new-tab-note' ) ) {
    $title .= '<span class="screen-reader-text new-tab-note"> (opens in a new tab)</span>';
  }
  return $title;
}
add_filter( 'nav_menu_item_title', 'bellaworks_menu_new_tab_note', 10, 4 );

function bellaworks_menu_new_tab_rel( $atts, $item, $args = null, $depth = 0 ) {
  if ( isset( $atts['target'] ) && '_blank' === $atts['target'] ) {
    $rel = isset( $atts['rel'] ) ? $atts['rel'] : '';
    if ( ! preg_match( '/\bnoopener\b/', $rel ) ) {
      $atts['rel'] = trim( $rel . ' noopener' );
    }
  }
  return $atts;
}
add_filter( 'nav_menu_link_attributes', 'bellaworks_menu_new_tab_rel', 10, 4 );

/*-------------------------------------
  Accessibility: "Order Online" is a button, not a link to "#"
  The Top Menu item with URL "#" only opens the order options list in
  header.php (#order-options), so output a real button that says whether
  the list is open. a11y.js does the opening/closing.
---------------------------------------*/
function bellaworks_order_online_button( $item_output, $item, $depth, $args ) {
  if ( 0 !== (int) $depth || ! isset( $args->menu_id ) || 'top-menu' !== $args->menu_id ) {
    return $item_output;
  }
  if ( '#' !== trim( (string) $item->url ) || false === stripos( $item->title, 'order' ) ) {
    return $item_output;
  }
  if ( ! function_exists( 'get_field' ) || ! get_field( 'order_options', 'option' ) ) {
    return $item_output;
  }
  return sprintf(
    '<button type="button" id="order-online-toggle" class="order-toggle" aria-expanded="false" aria-controls="order-options">%s</button>',
    esc_html( $item->title )
  );
}
add_filter( 'walker_nav_menu_start_el', 'bellaworks_order_online_button', 10, 4 );

/*-------------------------------------
  Accessibility: empty headings.
  Editors have used empty headings (<h2>&nbsp;</h2>, <h2><strong><br></strong></h2>)
  as spacers. Screen readers announce them as blank headings. Keep them for
  the spacing, but hide them from assistive tech so nothing looks different.
---------------------------------------*/
function bellaworks_hide_empty_headings( $content ) {
	if ( false === stripos( $content, '<h' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'#<h([1-6])(\s[^>]*)?>((?:\s|&nbsp;|&\#160;|\xC2\xA0|<br\s*/?>|</?(?:strong|b|em|i|span)(?:\s[^>]*)?>)*)</h\1>#i',
		function ( $m ) {
			$attrs = isset( $m[2] ) ? $m[2] : '';
			if ( false !== stripos( $attrs, 'aria-hidden' ) ) {
				return $m[0];
			}
			return '<h' . $m[1] . $attrs . ' aria-hidden="true">' . $m[3] . '</h' . $m[1] . '>';
		},
		$content
	);
}
add_filter( 'the_content', 'bellaworks_hide_empty_headings', 20 );

/*-------------------------------------
  Accessibility: heading levels in page content.
  Templates print the page title as the <h1>. Some content then starts at
  <h3> (Contact: "Hours", "Stay in Touch"; Blog: the [custom_blog_cards]
  post titles), skipping level 2. When the content has no (visible-to-AT)
  <h1>/<h2>, announce
  its h3-h6 one level up (aria-level only, so nothing changes visually).
---------------------------------------*/
function bellaworks_content_heading_levels( $content ) {
	if ( false === stripos( $content, '<h' ) || preg_match( '/<h[12](?=[\s>])(?![^>]*aria-hidden)/i', $content ) ) {
		return $content;
	}
	return preg_replace_callback(
		'#<h([3-6])(\s[^>]*)?>#i',
		function ( $m ) {
			$attrs = isset( $m[2] ) ? $m[2] : '';
			if ( false !== stripos( $attrs, 'aria-level' ) || false !== stripos( $attrs, 'aria-hidden' ) ) {
				return $m[0];
			}
			return '<h' . $m[1] . $attrs . ' aria-level="' . ( (int) $m[1] - 1 ) . '">';
		},
		$content
	);
}
add_filter( 'the_content', 'bellaworks_content_heading_levels', 21 );
