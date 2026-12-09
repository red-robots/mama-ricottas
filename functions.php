<?php
/**
 * ACStarter functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package ACStarter
 */

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/theme-setup.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/scripts.php';

/**
 * Custom Post Types.
 */
require get_template_directory() . '/inc/post-types.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * Post Pagination
 */
require get_template_directory() . '/inc/pagination.php';

/**
 * Social
 */
require get_template_directory() . '/inc/social-media-links.php';

/**
 * Theme Specific additions.
 */
require get_template_directory() . '/inc/theme.php';

/**
 * Block & Disable All New User Registrations & Comments Completely.
 * Description:  This simple plugin blocks all users from being able to register no matter what, 
 *				 this also blocks comments from being able to be inserted into the database.
 */
require get_template_directory() . '/inc/block-all-registration-and-comments.php';

/**
 * Customizer additions.
 */
// require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
require get_template_directory() . '/inc/jetpack.php';

function add_json_address_markup_schema()
{
	echo '<script type="application/ld+json">
	{
	  "@context": "https://schema.org",
	  "@type": "LocalBusiness",
	  "name": "Mama Ricottas",
	  "image": "https://www.mamaricottas.com/site/wp-content/uploads/2019/07/logo.png",
	  "url": "https://www.mamaricottas.com/",
	  "telephone": "704-343-0148",
	  "address": {
		"@type": "PostalAddress",
		"streetAddress": "601 S Kings Dr AA",
		"addressLocality": "",
		"addressRegion": "Charlotte, NC",
		"postalCode": "28204",
		"addressCountry": "US"
	  }
	}
	</script>';
}

add_action('wp_head','add_json_address_markup_schema');
function custom_blog_cards_shortcode() {
    ob_start();

    $paged = ( get_query_var('paged') ) ? get_query_var('paged') : 1;

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 6,
        'paged'          => $paged,
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        echo '<div class="custom-blog-cards-row">';

        while ($query->have_posts()) {
            $query->the_post();

            $thumb_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
            $title     = get_the_title();
            $excerpt   = wp_trim_words(get_the_excerpt(), 10, '...');
            $author    = get_the_author();
            $date      = get_the_date('M d, Y');

            echo '<div class="custom-blog-card">';
                if ($thumb_url) {
                    echo '<div class="card-image">
                            <img src="' . esc_url($thumb_url) . '" alt="' . esc_attr($title) . '">
                          </div>';
                }
                echo '<div class="card-content">';
                    echo '<h3 class="card-title"><a href="' . get_permalink() . '">' . esc_html($title) . '</a></h3>';
                    echo '<p class="card-excerpt">' . esc_html($excerpt) . '</p>';
                    echo '<div class="card-meta">By ' . esc_html($author) . ' on ' . esc_html($date) . '</div>';
                echo '</div>';
            echo '</div>';
        }

        echo '</div>';

        // INLINE PAGINATION STYLES (ONLY PAGINATION)
        echo '
        <style>
            .custom-pagination {
                margin-top: 40px;
                text-align: center;
            }

            .custom-pagination .page-numbers {
                display: inline-flex;
                gap: 10px;
                list-style: none;
                padding: 0;
                margin: 0;
            }

            .custom-pagination .page-numbers li {
                margin: 0;
            }

            .custom-pagination a,
            .custom-pagination span {
                padding: 8px 14px;
                border: 1px solid #ddd;
                text-decoration: none;
                font-size: 14px;
                line-height: 1;
            }

            .custom-pagination .current {
                background: rgb(75, 56, 50);
                color: #fff;
                border-color: #000;
            }

            .custom-pagination a:hover {
                background: #f5f5f5;
            }
        </style>
        ';

        // Pagination output
        $pagination = paginate_links(array(
            'total'   => $query->max_num_pages,
            'current' => $paged,
            'type'    => 'list',
        ));

        if ($pagination) {
            echo '<div class="custom-pagination">' . $pagination . '</div>';
        }
    }

    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('custom_blog_cards', 'custom_blog_cards_shortcode');
