<?php
function newsmag_context_blog_grid_more() {   

$section_number   = 11;
$category         = get_theme_mod( 'context_blog_grid_column_' . __( 'category', 'newsmag-context-blog' ), 1 );
$meta             = 0;
$date             = 0;
$comment          = 0;
$excerpt          = 0;
$readmore         = 0;
$modal            = 0;
$word_count 	= 0;
$post_by_duration = get_theme_mod( 'context_blog_grid_column_by_duration', 0 );

$args['posts_per_page']      = get_theme_mod( 'context_blog_grid_column_number_of_display', 4 );
$args['ignore_sticky_posts'] = 1;
$args['cat']       = esc_attr( $_REQUEST['category_name'] ) ;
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
$args['orderby'] =  array( esc_attr( $_REQUEST['orderby'] ) => 'DSC', 'date' => 'DSC');

$query_morepage = new WP_Query( $args );

ob_start();
if( $query_morepage->have_posts() ) :
	$delayaos = 200;
	?>
	<div id="Showmore_post_modal" role="dialog" aria-modal="true" data-lenis-prevent>
		<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<button class="close">&times;</button>
				<div class="grid"><?php
					while( $query_morepage->have_posts() ): $query_morepage->the_post();
					?>
						<div> <?php
							context_blog_content_core( $section_number, $category, $meta, $date, $comment, $excerpt, $readmore, $modal, $word_count  )
						?></div><?php
					$delayaos = $delayaos + 200;
					endwhile; 
				?></div>
			</div>
		</div>
		</div>
	</div>
	<?php
endif;

wp_reset_postdata();

$result = ob_get_contents();

ob_end_clean();

$return = [
    'html'          => $result,
	'page'          => isset($_REQUEST['paged']) ? $_REQUEST['paged'] : 1,
	'maxpage'		=> $query_morepage->max_num_pages,
];

return wp_send_json( $return );

};
newsmag_context_blog_grid_more();