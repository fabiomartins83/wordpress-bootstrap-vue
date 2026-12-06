<?php
function newsmag_context_blog_home_gridColumn_enable() {   
			$section_number   = 10;
			$category         = get_theme_mod( 'context_blog_grid_column_' . __( 'category', 'newsmag-context-blog' ), 1 );
			$meta             = get_theme_mod( 'context_blog_grid_column_' . __( 'meta', 'newsmag-context-blog' ), 0 );
			$date             = get_theme_mod( 'context_blog_grid_column_' . __( 'date', 'newsmag-context-blog' ), 0 );
			$comment          = get_theme_mod( 'context_blog_grid_column_' . __( 'comment', 'newsmag-context-blog' ), 0 );
			$excerpt          = get_theme_mod( 'context_blog_grid_column_' . __( 'excerpt', 'newsmag-context-blog' ), 0 );;
			$word_count 	 = get_theme_mod( 'context_blog_grid_column_' . __( 'word', 'newsmag-context-blog' ), 1 );;
			$readmore         = get_theme_mod( 'context_blog_grid_column_readmore', 0 );
			$modal            = get_theme_mod( 'context_blog_modal_popup_enable', 1 );
			$post_by_duration = get_theme_mod( 'context_blog_grid_column_by_duration', 0 );
			$word_count 	 = get_theme_mod( 'context_blog_grid_column_word_count',1 );
			
			$post_no		  =  4;
			$category_name	  = get_theme_mod( 'context_blog_grid_column_category_name',0 );
			$orderby		  = get_theme_mod( 'context_blog_grid_column_order', 'date' );

			$args['posts_per_page']      = absint($post_no);
			$args['ignore_sticky_posts'] = 1;
			$args['cat']       = esc_attr( $category_name ) ;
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
				esc_attr( $orderby ) => 'DSC',
				'date' => 'DSC',
			);
			$args['paged']       = get_query_var('paged');
			$blogsloop       = new WP_Query( $args );
			if ( $blogsloop->have_posts() ) : ?> 
				<section class="home-section grid-column-blog news-style1">
					<div class="container" id="support_more-gridColumn">
						<?php if ( get_theme_mod( 'context_blog_home_grid_column_title' ) ) :
							?> <h2 class="main-title text-center" ><?php echo esc_html( get_theme_mod( 'context_blog_home_grid_column_title' ) ); ?></h2> <?php
						endif; ?>
							<div class="rows grid-column-block" id='gridColumn' >
								<div class ="row">
								<?php
								$delay = 1;
								while ( $blogsloop->have_posts() ) :
									$blogsloop->the_post();
									
									?><div class= "col-lg-3 col-md-6 col-sm-6 fade-in fade-in-delay-<?php echo $delay?>"> <?php
									context_blog_content_core( $section_number, $category, $meta, $date, $comment, $excerpt, $readmore, $modal, $word_count );
									?></div><?php
									$delay = $delay + 1;
								endwhile;
									wp_reset_postdata();
								?></div>
							</div><?php
						if(get_theme_mod( 'context_blog_grid_column_number_of_display', 3 ) > $post_no ) :
							if($blogsloop->found_posts > $post_no):?>
								<div class="row">
									<div class = "col-lg-12 col-md-6">
											<a id="myBtns" href="#" class="loadmorebtn-cust" title="Show More" 
											data-category_name="<?php echo esc_attr( $category_name );?>" 
											data-post_no="<?php echo absint( $post_no );?>" 
											data-orderby="<?php echo esc_attr( $orderby ) ;?>"
											>
											<?php
												echo '<div class="pagination-number font-italic btn-text"><p>';
												esc_html_e('More stories','newsmag-context-blog'); 
											?></p></div> 

											</a>
										
									</div>
								</div>
							<?php endif;  
						endif;
						?>
					</div>
				</section>
			<?php endif;
}
newsmag_context_blog_home_gridColumn_enable();
