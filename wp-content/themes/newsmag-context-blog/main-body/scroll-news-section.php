<?php 
function newsmag_context_blog_scroll_news() {
	$section_number = 9;
	$category = 0;
	$meta = 0;
	$date = 0;
	$comment = 0;
	$word_count = 0;
	$excerpt = 0;
	$readmore = 0; 
	$modal = 0; 
	$post_by_duration = get_theme_mod( 'context_blog_scrollnews_by_duration', 0 );
	
	if (get_theme_mod('context_blog_scrollnews_select_post_selection',0) == 0 ) {

		$args['posts_per_page']      = absint( get_theme_mod( 'context_blog_scrollnews_number_of_display', 7 ) );
		$args['ignore_sticky_posts'] = 1;
		$args['cat']       = esc_attr( get_theme_mod( 'context_blog_scrollnews_category_name',0 ) ) ;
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
			esc_attr( get_theme_mod( 'context_blog_scrollnews_order', 'date' ) ) => 'DSC',
			'date' => 'DSC',
		);
	
	} elseif ( get_theme_mod('context_blog_scrollnews_select_post_selection',0) == 1 ) {
		
		if ( ! get_theme_mod( 'context_blog_scrollnews_post_checkbox') == null  ) {
			$selected_post_ids = get_theme_mod( 'context_blog_scrollnews_post_checkbox', array());
		} else {
			$selected_post_ids = array(0);
		}
		$args = array(
			'post__in'  => $selected_post_ids, // Only include selected posts
			'orderby'   => 'post__in', // Maintain the order of selection
			'post_type' => 'post',
			'ignore_sticky_posts' => 1,
		);
	
	} elseif ( get_theme_mod('context_blog_scrollnews_select_post_selection',0) == 2 ) {
		
		$selected_post_ids = array(
			get_theme_mod( 'context_blog_scrollnews_post_list1'),
			get_theme_mod( 'context_blog_scrollnews_post_list2'),
			get_theme_mod( 'context_blog_scrollnews_post_list3'),
			get_theme_mod( 'context_blog_scrollnews_post_list4')
		);
		$args = array(
			'post__in'  => $selected_post_ids, // Only include selected posts
			'orderby'   => 'post__in', // Maintain the order of selection
			'post_type' => 'post',
			'ignore_sticky_posts' => 1,
		);
	}
	$newsloop = new WP_Query($args);
	if( $newsloop->have_posts() ) :
	?>
		<section id="scroll-news" class="scroll-news-ticker home-section">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="scroll-news-inner single-ticker">
							<?php if (get_theme_mod( 'context_blog_home_scrollnews_title' )) : ?>
								<!-- scroll-news title -->
								<div class="scroll-news-title">
									<h2 class="main-title"><?php esc_html_e( get_theme_mod( 'context_blog_home_scrollnews_title' ) );?></h2>
								</div>	
								<!-- End scroll-news title -->
							<?php endif; ?>
							<div class="scroll-news-content scroll-news-slider">
									<?php
									$newsloop = new WP_Query($args);
									while ($newsloop->have_posts()) : 
										$newsloop->the_post(); 
										context_blog_content_core( $section_number, $category, $meta, $date, $comment, $excerpt, $readmore, $modal, $word_count);
									endwhile;
									wp_reset_postdata();
									?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php 									
	endif;

}
newsmag_context_blog_scroll_news();