<?php
/**
 * Astra Child Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Astra Child
 * @since 1.0.0
 */

/**
 * Define Constants
 */
define( 'CHILD_THEME_ASTRA_CHILD_VERSION', '1.0.0' );

/**
 * Enqueue styles
 */
function child_enqueue_styles() {

	wp_enqueue_style( 'astra-child-theme-css', get_stylesheet_directory_uri() . '/style.css', array('astra-theme-css'), CHILD_THEME_ASTRA_CHILD_VERSION, 'all' );

}

add_action( 'wp_enqueue_scripts', 'child_enqueue_styles', 15 );

add_action('wp_enqueue_scripts', function() {
    $file = get_stylesheet_directory() . '/css/main.css';
    if(file_exists($file)){
        wp_enqueue_style('test-main-css', get_stylesheet_directory_uri() . '/css/main.css', array(), filemtime($file));
       
    } 
}, 20);



/**
 *  Register a custom post type called "News" 
*/

function news_cpt(){
	 // Define labels for the News CPT 
	$labels = array(
		'name' => 'News',
		'singular_name' => 'News',
		'menu_name' => 'News',
		'name_admin_bar' => 'News',
		'add_new' => 'Add News',
		'add_new_item' => 'Add New News',
		'new_item'=> 'New News',
		'edit_item' => 'Edit News',
		'view_item' => 'View News',
		'all_items' => 'All News',
		'search_items' => 'Search News',
		'not_found' => 'No News found',
		'not_found_in_trash' => 'No News found in Trash',
	);

	// Arguments for registering the News CPT
	$args = array(
		'labels' => $labels,
		'public' => true,
		'has_archive' => true,
		'menu_icon' => 'dashicons-megaphone',
		'show_in_menu' => true,
		'supports' => array('title', 'editor', 'thumbnail'),
		'taxonomies'  => array('category'),
	);

	// Register the News custom post type
	register_post_type('news', $args);
}

// Hook into WordPress 'init' action to register the News CPT
add_action('init', 'news_cpt');


/**
 * Shortcode to display News posts as cards
*/

function news_shortcode($atts) {
	// Set default shortcode attributes
	$atts = shortcode_atts(
		array(
			'posts_per_page' => 20,
			'category'       => '',
		),
		$atts,
		'news_card'
	);

	 // Query arguments for fetching News posts
	$args = array(
		'post_type'      => 'news',
		'posts_per_page' => $atts['posts_per_page'],
		'post__not_in'   => array( get_the_ID() ), 
	);


	// Execute the query

	$query = new WP_Query( $args );
	ob_start();

	if ( $query->have_posts() ) {
		echo '<div class="news-cards">';
		while ( $query->have_posts() ) {
			$query->the_post();

			 // Get the first category name for display
			$categories = get_the_category();
			$cat_name   = ! empty( $categories ) ? $categories[0]->name : '';
			?>
			 <!-- Single News Card -->
			<div class="news-card">
				<div class="news-card-image">
					<?php if ( $cat_name ) : ?>
						<span class="news-card-category"><?php echo esc_html( $cat_name ); ?></span>
					<?php endif; ?>

					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'large' ); ?>
					<?php endif; ?>
				</div>

				<div class="news-card-content">
					<h2 class="news-card-title"><?php the_title(); ?></h2>
					<p class="news-card-excerpt"><?php echo wp_trim_words( get_the_content(), 20 ); ?></p>

					<div class="news-card-footer">
						<span class="news-card-date"><?php echo get_the_date(); ?></span>
						<a href="<?php the_permalink(); ?>" class="news-card-read-more">Lorem ipsum → </a>
					</div>
				</div>
			</div> 
			
			<?php
		}
		echo '</div>';
	} else {
		// Display message if no news posts found
		echo '<p>No news found</p>';
	}

// Reset global post data after custom query
	wp_reset_postdata();

	// Return the buffered output
	return ob_get_clean();
}

// Register the [news] shortcode
add_shortcode( 'news', 'news_shortcode' );
