<?php
/**
 * newsmag-blog functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package newsmag-context-blog
 */

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */


function newsmag_context_blog_remove_parent_function() {
	remove_action( 'after_setup_theme', 'context_blog_custom_header_setup' );
}
add_action( 'after_setup_theme', 'newsmag_context_blog_remove_parent_function', 2 );

// Below code is for changeing theme info

function newsmag_context_blog_config_modify( $config ) {
    $config['page_name'] = esc_html__( 'Newsmag Context Blog setup', 'newsmag-context-blog' );
	/* translators: theme version */
	$config['welcome_title'] = sprintf( esc_html__( 'Welcome to %s - ', 'newsmag-context-blog' ), 'NewsMag context blog' );
	/* translators: 1: theme name */
	$config['welcome_content']  = ('');
	$config['quick_links']  = array(
		'theme_url'         => array(
			'text' => esc_html__( 'Theme Details', 'newsmag-context-blog' ),
			'url'  => esc_url( 'https://www.postmagthemes.com/downloads/newsmag-context-blog-a-free-wordpress-theme/' ),
		),
		'demo_url'          => array(
			'text' => esc_html__( 'View Demo', 'newsmag-context-blog' ),
			'url'  => esc_url( 'https://contextblog.postmagthemes.com/NewsMagContextBlog' ),
		),
		'demo_url_pro'          => array(
			'text' => esc_html__( 'View Demo Premium', 'newsmag-context-blog' ),
			'url'  => esc_url( 'https://contextblog.postmagthemes.com/contextblogpro' ),
		),
		'documentation_url' => array(
			'text' => esc_html__( 'View documentation', 'newsmag-context-blog' ),
			'url'  => esc_url( 'https://www.postmagthemes.com/docs/documentation-of-free-context-blog-wp-theme-and-pro/' ),
		),
		'pro_url'           => array(
			'text' => esc_html__( 'Buy Premium version', 'newsmag-context-blog' ),
			'url'  => esc_url( 'https://www.postmagthemes.com/downloads/context-blog-pro-wordpress-theme' ),

		),
	);
	$config['tabs']  = array( 
		'recommended_actions' => esc_html__( 'Recommended Actions', 'newsmag-context-blog' ),
		'support'             => esc_html__( 'Support', 'newsmag-context-blog' ), );
	$config['getting_started']  = ('');

    return $config;
}
add_filter( 'context_blog_about_filter', 'newsmag_context_blog_config_modify' );

function newsmag_context_blog_setup() {
	 /*
	* Make theme available for translation.
	* Translations can be filed in the /languages/ directory.
	* If you're building a theme based on newsmag-blog, use a find and replace
	* to change 'newsmag-blog' to the name of your theme in all the template files.
	*/
	load_theme_textdomain( 'newsmag-context-blog' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	add_theme_support( 'title-tag' );


	add_theme_support(
		'custom-header',
		apply_filters(
			'newsmag_context_blog_custom_header_args',
			array(
				'default-image'      => get_theme_file_uri( '/images/default-header-image-newsmag.jpg' ),
				'default-text-color' => '#404040',
				'width'              => 1440,
				'height'             => 220,
				'flex-height'        => true,
				'video'              => true,
				'wp-head-callback'   => 'context_blog_header_style',
			)
		)
	);
	register_default_headers(
		array(
			'default-image' => array(
				'url'           => get_theme_file_uri( '/images/default-header-image-newsmag.jpg'),
				'thumbnail_url' => get_theme_file_uri( '/images/default-header-image-newsmag.jpg'),
				'description'   => __( 'Default header image', 'newsmag-context-blog' ),
			),
		)
	);


}
add_action( 'after_setup_theme', 'newsmag_context_blog_setup', 1 );


function newsmag_context_blog_customizer( $wp_customize ) {
	 //Removed Section from the Parent theme
	$wp_customize->remove_section('context_blog_home_card_slider_section'); 
	$wp_customize->remove_section('context_blog_home_full_screen_slider_section');
	$wp_customize->remove_section('context_blog_introduction_section');
	require_once dirname( __FILE__ ) . '/inc/customizer/main-body/top-address-customizer.php';
	require_once dirname( __FILE__ ) . '/inc/customizer/main-body/scroll-news-customizer.php';
	require_once dirname( __FILE__ ) . '/inc/customizer/main-body/main-news-customizer.php';
	require_once dirname( __FILE__ ) . '/inc/customizer/main-body/grid-column-customizer.php';
	require_once dirname( __FILE__ ) . '/inc/customizer/main-body/mix-grid-column-customizer.php';
	require_once dirname( __FILE__ ) . '/inc/customizer/global/address-customizer.php';
	
	}
add_action( 'customize_register', 'newsmag_context_blog_customizer', 9999 );

function newsmagblog_dequeue_script1() {
	wp_dequeue_script( 'context-blog-customizer-hide' );
	wp_deregister_script('context-blog-customizer-hide');
}
add_action( 'customize_controls_enqueue_scripts', 'newsmagblog_dequeue_script1',100);


function newsmagblog_dequeue_script2() {
	wp_dequeue_script( 'context-blog-scripts' );
	wp_deregister_script('context-blog-scripts');
}
add_action( 'wp_print_scripts', 'newsmagblog_dequeue_script2',100);

function newsmagblog_editor_dequeue_script() {
	wp_dequeue_style( 'context-blog-editor-styles' );
}
add_action( 'enqueue_block_assets', 'newsmagblog_editor_dequeue_script');


function newsmag_context_blog_customize_backend_scripts() {
	wp_enqueue_script( 'newsmag-context-blog-customizer-hide', get_stylesheet_directory_uri() . '/assets/customizer/newsmag-customizer-hide.js', array( 'jquery' ), '1.1.2', true );

   $newsmagtaxonomy_translate = array(
	   'context_blog_meta_translate'     => __( 'meta', 'newsmag-context-blog' ),
	   'context_blog_date_translate'     => __( 'date', 'newsmag-context-blog' ),
	   'context_blog_comment_translate'  => __( 'comment', 'newsmag-context-blog' ),
	   'context_blog_wordcount_translate'  => __( 'word', 'newsmag-context-blog' ),
	   'context_blog_category_translate' => __( 'category', 'newsmag-context-blog' ),
	   'context_blog_excerpt_translate'  => __( 'excerpt', 'newsmag-context-blog' ),

   );
   wp_localize_script( 'newsmag-context-blog-customizer-hide', 'newsmagtaxonomy_translate', $newsmagtaxonomy_translate );
   $phpInfo = array(
	'show_on_front_value' => get_option( 'show_on_front' ),

	);
	wp_localize_script( 'newsmag-context-blog-customizer-hide', 'phpInfo', $phpInfo );

}
add_action( 'customize_controls_enqueue_scripts', 'newsmag_context_blog_customize_backend_scripts', 10 );

function newsmag_context_blog_style() {

	wp_enqueue_style( 'slic-theme', get_template_directory_uri() . '/assets/css/slick-theme.css', array(), null );
	wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.css', array(), '4.5.0' );
	wp_enqueue_style('newsmag-context-blog-style', get_template_directory_uri() . '/style.css' );
	wp_enqueue_style( 'newsmag-context-blog-style', get_stylesheet_directory_uri() . '/style.css', array(), '1.0.0' );

	wp_enqueue_style( 'newsmag-context-blog-google-fonts', 'https://fonts.googleapis.com/css?family=Josefin+Sans|Roboto|Courgette|Muli&display=swap', array(), null );

	wp_enqueue_script( 'newsmag-context-blog-js', get_stylesheet_directory_uri() . '/assets/js/script.js',  array( 'jquery' ), true );
	if ( is_front_page() || is_home() ) {
		wp_enqueue_script( 'newsmag-context-blog-frontpage', get_stylesheet_directory_uri() . '/assets/js/frontpage.js', array(), '1.0.0', $in_footer = false );

	}
	wp_enqueue_script( 'slick', get_template_directory_uri() . '/assets/js/slick.js', array( 'jquery' ), '1.9.0', true );


	wp_localize_script(
		'newsmag-context-blog-js',
		'context_object',
		array(
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
		)
	);
	wp_localize_script(
		'newsmag-context-blog-js',
		'newsmag_context_blog_localizedvalue',
		array(
			'newsmag_context_blog_sidebar_fullwidth_enable_value'     => get_theme_mod( 'context_blog_sidebar_fullwidth_enable', 1 ),
			'newsmag_context_blog_sidemenu'     => get_theme_mod( 'context_blog_sidepanel_enable', 1 ),
			// added to show category dropdown in mix grid section
			'newsmag_context_blog_categories' => array_map(function($cat) { 
				return array(
					'id' => $cat->term_id,
					'name' => $cat->name,
					'url' => get_category_link($cat->term_id),
				);
			}, get_categories(array('hide_empty' => false)))
			)
	);
	wp_enqueue_script( 'context-blog-grid-column-more', get_stylesheet_directory_uri() . '/js/grid_column_more.js', array( 'jquery' ), true,true );
	wp_localize_script( 'context-blog-grid-column-more', 'gridcolumnmore', array( 'ajaxurl' => admin_url( 'admin-ajax.php' ) ) );
}
add_action( 'wp_enqueue_scripts', 'newsmag_context_blog_style' );


function newsmagblog_editorscripts() {

	wp_enqueue_style( 'newsmag-context-blog-google-fonts', 'https://fonts.googleapis.com/css?family=Roboto|Scada&display=swap', array(), null );

	wp_register_style( 'newsmag-context-blog-editor-styles', false );

	wp_enqueue_style( 'newsmag-context-blog-editor-styles' );

	if ( ! is_singular() and ! is_home() and ! is_front_page() and ! is_archive() and ! is_search() and ! is_404() ) {

		wp_add_inline_style( 'newsmag-context-blog-editor-styles', newsmag_context_blog_color_font_css() );
	}

}
add_action( 'enqueue_block_assets', 'newsmagblog_editorscripts', 11 );

function newsmag_context_blog_color_font_css() {

	$newsmag_context_blog_posttitle_font_family   = 'Scada';
	$newsmag_context_blog_paragraph_font_family   = 'Roboto';

		$theme_css = '

			.editor-styles-wrapper h1 {
				font-family : ' . esc_attr( $newsmag_context_blog_posttitle_font_family ) . '; 
			}
			.editor-styles-wrapper *:not(.fa-regular, .far, .fas,.fab, .fa, h1,h2,h3,h4,h5,h6,
			h1>a,h2>a,h3>a,h4>a,h5>a,h6>a)  { 
				font-family : ' . esc_attr( $newsmag_context_blog_paragraph_font_family ) . '; 
				line-height: 1.8;
			}
			.editor-styles-wrapper p { 
				font-size: 14px;
			}

		';
		
		return apply_filters( 'newsmag_context_blog_color_font_css', $theme_css );
}

// address info
if( ! function_exists('newsmag_context_blog_address')):
	function newsmag_context_blog_address(){
		$defaults =  array(
			array(
				'icon' => 'fas fa-map-pin',
				'title' => __('New York','newsmag-context-blog'),
			  ),
			  array(
				'icon' => 'fas fa-phone',
				'title' => __('Toll Free 1660-6767-8909','newsmag-context-blog'),
			  ),
			  array(
				'icon' => 'fas fa-newspaper',
				'title' => __('International Paper','newsmag-context-blog'),
			  )
		);
		$contact_items = get_theme_mod( 'address_info_items', $defaults );
		if( $contact_items  ){ 
			foreach( $contact_items as $contact ){ ?>
			<div class="single-contact">
				<i class="<?php echo esc_attr($contact['icon']);?>"></i><p><?php echo esc_html($contact['title']);?></p>
			</div>	
				<?php
			}
		}
	}
endif;


function newsmag_context_blog_grid_column_more() {
	/**
    * 
    * context_blog_grid_column_more post show
    * 
    */
    // include_once(get_template_directory().'/ajax-template/grid-column-more.php');
	require_once dirname( __FILE__ ) . '/ajax-template/grid-column-more.php'; // this is how child theme file refered.

	die(); 
}
add_action('wp_ajax_nopriv_newsmag_context_blog_grid_column_more', 'newsmag_context_blog_grid_column_more');
add_action('wp_ajax_newsmag_context_blog_grid_column_more', 'newsmag_context_blog_grid_column_more');

function newsmag_context_blog_sanitize_post_ids( $values ) {
    $multi_values = !is_array( $values ) ? explode( ',', $values ) : $values;
    return !empty( $multi_values ) ? array_map( 'sanitize_text_field', $multi_values ) : array();
}

// change the theme mode of category of version 1.0.4
function newsmag_context_blog_catname_replaced() {
	$customizer_setting1 = 'context_blog_leftnews_category_name';
	$customizer_setting2 = 'context_blog_rightnews_category_name';
	$customizer_setting3 = 'context_blog_centernews_category_name';
	$customizer_setting4 = 'context_blog_scrollnews_category_name';
	$customizer_setting5 = 'context_blog_grid_column_category_name';
	$customizer_setting6 = 'context_blog_mix_grid_column_category_name';

	$customizer_settings = array($customizer_setting1,$customizer_setting2,$customizer_setting3,$customizer_setting4,$customizer_setting5,$customizer_setting6);

	for ($a = 0; $a < 6; $a++) {
		if (  ! is_numeric( get_theme_mod($customizer_settings[$a],0) ) ) {
			$categories = get_categories();
			$value_to_check = get_theme_mod( $customizer_settings[$a],0 );
			$result = "not_found";
						
				foreach ($categories as $category) {
					//here get_theme_mode category matched with the list hence replaced it wih ID.
					if ( strtolower($value_to_check) == strtolower($category->name) ) {
						set_theme_mod( $customizer_settings[$a], get_cat_ID( get_theme_mod( $customizer_settings[$a],0 )));
						$result = "found"; 
					}

				}
			
				if ( $result == "not_found" ) {
					//here get_theme_mode category did not matched with the list hence find its slug and then replaced it with id.

					$words_array = explode(' ', get_theme_mod( $customizer_settings[$a],0 ));
					// Count the number of words in the string
					$word_count = count($words_array);
					// Automatically assign each word to separate variables using a loop
					for ($i = 0; $i < $word_count; $i++) {
						${'word' . ($i + 1)} = $words_array[$i];
					}
					for ($i = 0; $i < $word_count; $i++) {
						if ($i==0) {
							$final_word_slug = $words_array[0];
						} else {
						
						$final_word_slug = $final_word_slug."-".${'word' . ($i + 1)};
						}
					}
					$cat = get_category_by_slug($final_word_slug); 
					$catID = $cat->term_id; // can not used get_cat_ID to get cat id as done above
					set_theme_mod( $customizer_settings[$a], $catID );
				}		
		}
	}
}
add_action('after_setup_theme', 'newsmag_context_blog_catname_replaced');
/**
 * Register the widget area used by this child theme's templates.
 *
 * The parent theme (Context Blog) normally registers it. It is registered
 * here only if it is not already registered, so the parent's settings are
 * kept and nothing is duplicated.
 */
function newsmag_context_blog_widgets_init() {

	if ( ! is_registered_sidebar( 'frontpage-body' ) ) {
		register_sidebar(
			array(
				'name'          => esc_html__( 'Body block section bar area', 'newsmag-context-blog' ),
				'id'            => 'frontpage-body',
				'description'   => esc_html__( 'Add widgets here.', 'newsmag-context-blog' ),
				'before_widget' => '<section id="%1$s" class="home-section %2$s"><div class="body-widgetarea">',
				'after_widget'  => '</div><div class="clearfix"></div></section>',
				'before_title'  => '<h2 class="title widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'newsmag_context_blog_widgets_init', 20 );
