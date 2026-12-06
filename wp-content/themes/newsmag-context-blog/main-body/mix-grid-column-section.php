<?php
function newsmag_context_blog_home_mixgridColumn_enable() {   

$section_number   = 14;
$category         = get_theme_mod( 'context_blog_mix_grid_column_' . __( 'category', 'newsmag-context-blog' ), 1 );
$meta             = get_theme_mod( 'context_blog_mix_grid_column_' . __( 'meta', 'newsmag-context-blog' ), 1 );
$date             = get_theme_mod( 'context_blog_mix_grid_column_' . __( 'date', 'newsmag-context-blog' ), 1 );
$comment          = get_theme_mod( 'context_blog_mix_grid_column_' . __( 'comment', 'newsmag-context-blog' ), 1 );
$word_count 	 = get_theme_mod( 'context_blog_mix_grid_column_' . __( 'word', 'newsmag-context-blog' ), 1 );
$excerpt          = get_theme_mod( 'context_blog_mix_grid_column_' . __( 'excerpt', 'newsmag-context-blog' ), 0 );;
$readmore         = get_theme_mod( 'context_blog_mix_grid_column_readmore', 0 );
$modal            = get_theme_mod( 'context_blog_modal_popup_enable', 1 );
$post_by_duration = get_theme_mod( 'context_blog_mix_grid_column_by_duration', 0 );

if (get_theme_mod('context_blog_mix_grid_column_layout', 1 ) == 1 ): 
	$post_no		  =  7;
elseif (get_theme_mod('context_blog_mix_grid_column_layout', 1 ) == 2 ):
	$post_no		  =  6;
endif;

$category_name	  = get_theme_mod( 'context_blog_mix_grid_column_category_name',0 );
$orderby		  = get_theme_mod( 'context_blog_mix_grid_column_order', 'date' );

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

$blogsloop       = new WP_Query( $args );
if ( $blogsloop->have_posts() ) : ?> 
	<section class="home-section mix-grid-column-blog news-style1">
		<div class="container" >
			<?php if ( get_theme_mod( 'context_blog_home_mix_grid_column_title' ) ) :
				?> <h2 class="main-title text-center" ><?php echo esc_html( get_theme_mod( 'context_blog_home_mix_grid_column_title' ) ); ?></h2> <?php
			endif; 

			// added to show category dropdown //

			// Get saved category (could be ID or slug)
			$selected_category = get_theme_mod('context_blog_mix_grid_column_category_name',0);
			// Convert slug to ID if necessary
			if ( $selected_category && ! is_numeric( $selected_category ) ) {
				$term = get_category_by_slug( $selected_category );
				if ( $term ) {
					$selected_category = $term->term_id;
				} else {
					$selected_category = 0;
				}
			}

			$categories = get_categories( array(
				'hide_empty' => false,
			) );
			?>
		
			<select id="catDropdown">
				<?php foreach ( $categories as $cat ) : ?>
					<option 
						value="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"
						<?php selected( $cat->term_id, $selected_category ); ?>>
						<?php echo esc_html( $cat->name ); ?>
					</option>
				<?php endforeach; ?>
			</select>

			<div class="mix-grid-column-block"  >
				<div class ="row">
				<?php
				$delay = 1;
				$post_count = 1;
				while ( $blogsloop->have_posts() ) :
					$blogsloop->the_post();

					// start left main column change the value of col-lg-5 to change the width
					if ($post_count == 1) :
						?><div class= "post-left col-lg-5 col-md-12 col-sm-12 fade-in fade-in-delay-<?php echo $delay?>"> <?php
							context_blog_content_core( $section_number, $category, $meta, $date, $comment, $excerpt, $readmore, $modal, $word_count );
						?></div>									
					<?php endif;

					// start right main column
					if ($post_count > 1) :
						if (get_theme_mod('context_blog_mix_grid_column_layout', 1 ) == 1 ): 
							if ($post_count == 2 ) : ?> <div class = "post-right col-lg-7 col-md-12 col-sm-12 fade-in fade-in-delay-<?php echo $delay?>"><?php endif; // this starting div is for opening col-lg-6 of right main column
								if ($post_count == 2 || $post_count == 5 ) : ?> <div class="row"><?php endif; // this start divs are for opening small post inside right main column
									?><div class= "col-lg-4 col-md-4 col-sm-4  upper-right lower-right fade-in fade-in-delay-<?php echo $delay?>"> <?php
									$readmore = 0;
									$meta = 0;
									$category = 0;
									$excerpt = 0;
									$word_count = 0;
									context_blog_content_core( $section_number, $category, $meta, $date, $comment, $excerpt, $readmore, $modal, $word_count ); ?>
									</div>
								<?php if ($post_count == 4 || $post_count == 7) : ?> </div><?php endif; // this end divs are for closing small post inside right main column
							if ($post_count == 7 ) : ?></div><?php endif; // this end div is for closing col-lg-7 of right main column
						endif;

						if (get_theme_mod('context_blog_mix_grid_column_layout', 1 ) == 2 ): 
							if ($post_count == 2 ) : ?> <div class = "post-right col-lg-7 col-md-12 col-sm-12 fade-in fade-in-delay-<?php echo $delay?>"><?php endif; // this starting div is for opening col-lg-6 of right main column
								if ($post_count == 2 || $post_count == 5 ) : ?> <div class="row"><?php endif; // this start divs are for opening small post inside right main column
									?><div class= "<?php if ( $post_count < 5) : echo 'col-lg-4 col-md-4 upper-right' ; else : echo 'col-lg-6 col-md-6 col-sm-6 lower-right'; endif; ?> fade-in fade-in-delay-<?php echo $delay?>"> <?php
									$readmore = 0;
									$meta = 0;
									$category = 0;
									$excerpt = 0;
									$word_count = 0;
									context_blog_content_core( $section_number, $category, $meta, $date, $comment, $excerpt, $readmore, $modal, $word_count ); ?>
									</div>
								<?php if ($post_count == 4 || $post_count == 6) : ?> </div><?php endif; // this end divs are for closing small post inside right main column d
							if ($post_count == 6 ) : ?></div><?php endif; // this end div is for closing col-lg-7 of right main column
						endif;

					endif;
					?><?php
					$delay = $delay + 1;
					$post_count = $post_count + 1;
				endwhile;
					wp_reset_postdata();
				?></div>
			</div><?php
			
			?>
		</div>
	</section>
<?php endif;
}
newsmag_context_blog_home_mixgridColumn_enable();
