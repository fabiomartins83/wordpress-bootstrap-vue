<?php
function newsmag_context_blog_banner_center_news_enable() {   
	$section_number   = 8;
	$category         = get_theme_mod( 'context_blog_centernews_' . __( 'category', 'newsmag-context-blog' ), 1 );
	$meta             = get_theme_mod( 'context_blog_centernews_' . __( 'meta', 'newsmag-context-blog' ), 1 );
	$date             = get_theme_mod( 'context_blog_centernews_' . __( 'date', 'newsmag-context-blog' ), 1 );
	$comment          = get_theme_mod( 'context_blog_centernews_' . __( 'comment', 'newsmag-context-blog' ), 1 );
	$word_count 	 = get_theme_mod( 'context_blog_centernews_' . __( 'word', 'newsmag-context-blog' ), 1 );
	$excerpt          = 0;
	$readmore         = 0;
	$modal            = 0;
	$post_by_duration = get_theme_mod( 'context_blog_centernews_by_duration', 0 );

	if (get_theme_mod('context_blog_centernews_select_post_selection',0) == 0 ) {

		$args['posts_per_page']      = absint( get_theme_mod( 'context_blog_centernews_number_of_display', 2 ) );
		$args['ignore_sticky_posts'] = 1;
		$args['cat']       = esc_attr( get_theme_mod( 'context_blog_centernews_category_name',0 ) ) ;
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
			esc_attr( get_theme_mod( 'context_blog_centernews_order', 'date' ) ) => 'DSC',
			'date' => 'DSC',
		);
	} elseif ( get_theme_mod('context_blog_centernews_select_post_selection',0) == 1 ) {
		if ( ! get_theme_mod( 'context_blog_centernews_post_checkbox') == null  ) {
			$selected_post_ids = get_theme_mod( 'context_blog_centernews_post_checkbox', array());
		} else {
			$selected_post_ids = array(0);
		}
		$args = array(
			'post__in'  => $selected_post_ids, // Only include selected posts
			'orderby'   => 'post__in', // Maintain the order of selection
			'post_type' => 'post',
			'ignore_sticky_posts' => 1,
		);
	} elseif ( get_theme_mod('context_blog_centernews_select_post_selection',0) == 2 ) {
		
		$selected_post_ids = array(
			get_theme_mod( 'context_blog_centernews_post_list1'),
			get_theme_mod( 'context_blog_centernews_post_list2'),
			get_theme_mod( 'context_blog_centernews_post_list3'),
			get_theme_mod( 'context_blog_centernews_post_list4')
		);
		$args = array(
			'post__in'  => $selected_post_ids, // Only include selected posts
			'orderby'   => 'post__in', // Maintain the order of selection
			'post_type' => 'post',
			'ignore_sticky_posts' => 1,
		);
	}
	$blogsloop       = new WP_Query( $args );
		?> 
		<div class="col-lg-6 col-md-8 center-news-slider-blog">
			<?php if ( get_theme_mod( 'context_blog_home_centernews_title' ) ) :
				?> <h2 class="main-title text-center" ><?php echo esc_html( get_theme_mod( 'context_blog_home_centernews_title' ) ); ?></h2> <?php
			endif;?>
			<div class="center-news-slider-block"> <?php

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
};
newsmag_context_blog_banner_center_news_enable();