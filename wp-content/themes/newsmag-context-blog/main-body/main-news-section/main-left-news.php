<?php
function newsmag_context_blog_banner_leftnews_enable() {
	global $context_blog_count_post;

	$section_number   = 6;
	$category         = 0;
	$meta             = get_theme_mod( 'context_blog_leftnews_' . __( 'meta', 'newsmag-context-blog' ), 1 );
	$date             = get_theme_mod( 'context_blog_leftnews_' . __( 'date', 'newsmag-context-blog' ), 1 );
	$comment          = get_theme_mod( 'context_blog_leftnews_' . __( 'comment', 'newsmag-context-blog' ), 1 );
	$word_count 	 = get_theme_mod( 'context_blog_leftnews_' . __( 'word', 'newsmag-context-blog' ), 1 );
	$excerpt          = 0;
	$readmore         = 0;
	$modal            = 0;
	$post_by_duration = get_theme_mod( 'context_blog_leftnews_by_duration', 0 );
	
	$args['posts_per_page']      = absint( get_theme_mod( 'context_blog_leftnews_number_of_display', 5 ) );
	$args['ignore_sticky_posts'] = 1;
	$args['cat']       = esc_attr( get_theme_mod( 'context_blog_leftnews_category_name',0 ) ) ;
	if ( $post_by_duration && $post_by_duration == 1 ) {
		$args['date_query'][] = array(
			'column' => 'post_date',
			'after'  => '1 week ago',
		);
	}

	if ( $post_by_duration && $post_by_duration == 2 ) {
		$args['date_query'][] = array(
			'column' => 'post_date',
			'after'  => '1 month ago',
		);
	}

	$args['orderby'] = array(
		esc_attr( get_theme_mod( 'context_blog_leftnews_order', 'date' ) ) => 'DSC',
		'date' => 'DSC',
	);
	$blogsloop       = new WP_Query( $args );
	$context_blog_count_post = 1;
		?>
		<div class="col-lg-3 col-md-4 left-news-slider-blog list-view">
			<?php if ( get_theme_mod( 'context_blog_home_leftnews_title' ) ) :
				?> <div><h2 class="main-title text-center" ><?php echo esc_html( get_theme_mod( 'context_blog_home_leftnews_title' ) ); ?></h2></div><?php
			endif; ?>
			<div class="left-news-slider-block news-slider-block" > <?php
				if ( $blogsloop->have_posts() ) :
					while ( $blogsloop->have_posts() ) :
						$blogsloop->the_post();
						context_blog_content_core( $section_number, $category, $meta, $date, $comment, $excerpt, $readmore, $modal, $word_count );
					endwhile;
				endif; 
				wp_reset_postdata();

				?>
			</div>
		</div>
	<?php
	
}
newsmag_context_blog_banner_leftnews_enable();
