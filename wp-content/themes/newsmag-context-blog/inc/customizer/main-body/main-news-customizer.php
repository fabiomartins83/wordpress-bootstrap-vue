<?php
		
$wp_customize->add_section(
	'context_blog_home_mainnews_section',
	array(
		'panel'    => 'context_blog_home_settings_panel',
		'title'    => __( 'Main news section', 'newsmag-context-blog' ),
		'priority' => 1,
	)
);

$wp_customize->add_setting(
	'context_blog_image_section8',
	array(
		'default'           => '',
		'sanitize_callback' => 'esc_url',
	)
);

$wp_customize->add_control(
	'context_blog_image_section8',
	array(
		'type'        => 'Image',
		'section'     => 'context_blog_home_mainnews_section',
		'input_attrs' => array(
			'src' => esc_url( get_stylesheet_directory_uri() . '/images/main_news.jpg' ),
		),
	)
);

$wp_customize->add_setting(
	'context_blog_mainnews_enable_homepage',
	array(
		'default'           => 1,
		'sanitize_callback' => 'context_blog_sanitize_checkbox',
	)
);

$wp_customize->add_control(
	'context_blog_mainnews_enable_homepage',
	array(
		'section' => 'context_blog_home_mainnews_section',
		'label'   => __( 'Enable this section on the homepage', 'newsmag-context-blog' ),
		'type'    => 'checkbox',
	)
);

$wp_customize->add_setting(
	'context_blog_mainnews_enable_blogpage',
	array(
		'default'           => 1,
		'sanitize_callback' => 'context_blog_sanitize_checkbox',
	)
);

$wp_customize->add_control(
	'context_blog_mainnews_enable_blogpage',
	array(
		'section' => 'context_blog_home_mainnews_section',
		'label'   => __( 'Enable this section on the blog page', 'newsmag-context-blog' ),
		'type'    => 'checkbox',
	)
);

	// 					Left news slider settings 						//


$wp_customize->add_setting( 'context_blog_leftnews_settings', array(
	'sanitize_callback' => 'sanitize_text_field',
  ) );

  $wp_customize->add_control( 
	new context_blog_Customizer_Title(
	  $wp_customize,
	  'context_blog_leftnews_settings',
	  array(
		  'label' => __('Left news slider settings', 'newsmag-context-blog'),
		  'section' => 'context_blog_home_mainnews_section',
	  )
  ));


$wp_customize->add_setting(
	'context_blog_home_leftnews_title',
	array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	)
);

$wp_customize->add_control(
	'context_blog_home_leftnews_title',
	array(
		'label'    => __( 'Title', 'newsmag-context-blog' ),
		'section'  => 'context_blog_home_mainnews_section',
		'type'     => 'text',
	)
);

$wp_customize->add_setting(
	'context_blog_leftnews_order',
	array(

		'default'           => 'date',
		'sanitize_callback' => 'context_blog_sanitize_select',
	)
);

$wp_customize->add_control(
	'context_blog_leftnews_order',
	array(
		'label'   => __( 'Select chronological order', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mainnews_section',
		'type'    => 'select',
		'choices' => array(
			'date'          => __( 'Recent publish date', 'newsmag-context-blog' ),
			'comment_count' => __( 'Comment count', 'newsmag-context-blog' ),
			'rand'          => __( 'Random', 'newsmag-context-blog' ),

		),

	)
);

$wp_customize->add_setting(
	'context_blog_leftnews_by_duration',
	array(

		'default'           => 0,
		'sanitize_callback' => 'context_blog_sanitize_select',
	)
);

$wp_customize->add_control(
	'context_blog_leftnews_by_duration',
	array(
		'label'   => __( 'Select periodic option', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mainnews_section',
		'type'    => 'select',
		'choices' => array(
			0 => __( 'Regular', 'newsmag-context-blog' ),
			1 => __( 'Weekly', 'newsmag-context-blog' ),
			2 => __( 'Monthly', 'newsmag-context-blog' ),
		),
	)
);

require get_template_directory() . '/inc/dropdown-category.php';

$wp_customize->add_setting(
	'context_blog_leftnews_category_name',
	array(
		'default'           => 0,
		'sanitize_callback' => 'sanitize_text_field',
	)
);

$wp_customize->add_control(
	new context_blog_My_Dropdown_Category_Control(
		$wp_customize,
		'context_blog_leftnews_category_name',
		array(
			'label'   => __( 'Select category', 'newsmag-context-blog' ),
			'section' => 'context_blog_home_mainnews_section',
		)
	)
);
$wp_customize->add_setting(
	'context_blog_leftnews_number_of_display',
	array(
		'default'           => 5,
		'sanitize_callback' => 'absint',
	)
);

$wp_customize->add_control(
	'context_blog_leftnews_number_of_display',
	array(
		'label'   => __( 'Maximum number of posts to show', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mainnews_section',
		'type'    => 'number',
	)
);

$context_blog_post_taxonomy_arrays = array( __( 'meta', 'newsmag-context-blog' ), __( 'date', 'newsmag-context-blog' ), __( 'comment', 'newsmag-context-blog' ),__( 'word', 'newsmag-context-blog' ) );
foreach ( $context_blog_post_taxonomy_arrays as  $context_blog_post_taxonomy ) {

	$wp_customize->add_setting(
		'context_blog_leftnews_'.$context_blog_post_taxonomy, array(
		'default'               => 1 ,
		'sanitize_callback' => 'context_blog_sanitize_checkbox'
		) 
	);
	
	$wp_customize->add_control(
	'context_blog_leftnews_' . $context_blog_post_taxonomy,
	array(
		/* translators: %s: Label */
		'label'   => sprintf( __( 'Show %s', 'newsmag-context-blog' ), $context_blog_post_taxonomy ),
		'section' => 'context_blog_home_mainnews_section',
		'type'    => 'checkbox',
	)
	);
}


// 					right news slider settings 						//

$wp_customize->add_setting( 'context_blog_rightnews_settings', array(
	'sanitize_callback' => 'sanitize_text_field',
  ) );

  $wp_customize->add_control( 
	new context_blog_Customizer_Title(
	  $wp_customize,
	  'context_blog_rightnews_settings',
	  array(
		  'label' => __('Right news slider settings', 'newsmag-context-blog'),
		  'section' => 'context_blog_home_mainnews_section',
	  )
  ));


$wp_customize->add_setting(
	'context_blog_home_rightnews_title',
	array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	)
);

$wp_customize->add_control(
	'context_blog_home_rightnews_title',
	array(
		'label'    => __( 'Title', 'newsmag-context-blog' ),
		'section'  => 'context_blog_home_mainnews_section',
		'type'     => 'text',
	)
);

$wp_customize->add_setting(
	'context_blog_rightnews_order',
	array(

		'default'           => 'date',
		'sanitize_callback' => 'context_blog_sanitize_select',
	)
);

$wp_customize->add_control(
	'context_blog_rightnews_order',
	array(
		'label'   => __( 'Select chronological order', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mainnews_section',
		'type'    => 'select',
		'choices' => array(
			'date'          => __( 'Recent publish date', 'newsmag-context-blog' ),
			'comment_count' => __( 'Comment count', 'newsmag-context-blog' ),
			'rand'          => __( 'Random', 'newsmag-context-blog' ),

		),

	)
);

$wp_customize->add_setting(
	'context_blog_rightnews_by_duration',
	array(

		'default'           => 0,
		'sanitize_callback' => 'context_blog_sanitize_select',
	)
);

$wp_customize->add_control(
	'context_blog_rightnews_by_duration',
	array(
		'label'   => __( 'Select periodic option', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mainnews_section',
		'type'    => 'select',
		'choices' => array(
			0 => __( 'Regular', 'newsmag-context-blog' ),
			1 => __( 'Weekly', 'newsmag-context-blog' ),
			2 => __( 'Monthly', 'newsmag-context-blog' ),
		),
	)
);

require get_template_directory() . '/inc/dropdown-category.php';

$wp_customize->add_setting(
	'context_blog_rightnews_category_name',
	array(
		'default'           => 0,
		'sanitize_callback' => 'sanitize_text_field',
	)
);

$wp_customize->add_control(
	new context_blog_My_Dropdown_Category_Control(
		$wp_customize,
		'context_blog_rightnews_category_name',
		array(
			'label'   => __( 'Select category', 'newsmag-context-blog' ),
			'section' => 'context_blog_home_mainnews_section',
		)
	)
);
$wp_customize->add_setting(
	'context_blog_rightnews_number_of_display',
	array(
		'default'           => 5,
		'sanitize_callback' => 'absint',
	)
);

$wp_customize->add_control(
	'context_blog_rightnews_number_of_display',
	array(
		'label'   => __( 'Maximum number of posts to show', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mainnews_section',
		'type'    => 'number',
	)
);

$context_blog_post_taxonomy_arrays = array( __( 'meta', 'newsmag-context-blog' ), __( 'date', 'newsmag-context-blog' ), __( 'comment', 'newsmag-context-blog' ),__( 'word', 'newsmag-context-blog' ) );
foreach ( $context_blog_post_taxonomy_arrays as  $context_blog_post_taxonomy ) {
	$wp_customize->add_setting(
		'context_blog_rightnews_'.$context_blog_post_taxonomy, array(
		'default'               => 1 ,
		'sanitize_callback' => 'context_blog_sanitize_checkbox'
		) 
	);
	$wp_customize->add_control(
	'context_blog_rightnews_' . $context_blog_post_taxonomy,
	array(
		/* translators: %s: Label */
		'label'   => sprintf( __( 'Show %s', 'newsmag-context-blog' ), $context_blog_post_taxonomy ),
		'section' => 'context_blog_home_mainnews_section',
		'type'    => 'checkbox',
	)
	);
}

// 					center news slider settings 						//

$wp_customize->add_setting( 'context_blog_centernews_settings', array(
	'sanitize_callback' => 'sanitize_text_field',
  ) );

  $wp_customize->add_control( 
	new context_blog_Customizer_Title(
	  $wp_customize,
	  'context_blog_centernews_settings',
	  array(
		  'label' => __('Center news slider settings', 'newsmag-context-blog'),
		  'section' => 'context_blog_home_mainnews_section',
	  )
  ));

$wp_customize->add_setting(
	'context_blog_home_centernews_title',
	array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	)
);

$wp_customize->add_control(
	'context_blog_home_centernews_title',
	array(
		'label'    => __( 'Title', 'newsmag-context-blog' ),
		'section'  => 'context_blog_home_mainnews_section',
		'type'     => 'text',
	)
);

$wp_customize->add_setting(
	'context_blog_centernews_select_post_selection',
	array(

		'default'           => 0,
		'sanitize_callback' => 'sanitize_text_field',
	)
);

$wp_customize->add_control(
	'context_blog_centernews_select_post_selection',
	array(
		'label'   => __( 'Select the post', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mainnews_section',
		'type'    => 'radio',
		'choices' => array(
			0 => __( 'by configuration 1', 'newsmag-context-blog' ),
			1 => __( 'by configuration 2', 'newsmag-context-blog' ),
			2 => __( 'by configuration 3', 'newsmag-context-blog' ),
		),
	)
);

$wp_customize->add_setting(
	'context_blog_centernews_order',
	array(

		'default'           => 'date',
		'sanitize_callback' => 'context_blog_sanitize_select',
	)
);

$wp_customize->add_control(
	'context_blog_centernews_order',
	array(
		'label'   => __( 'Select chronological order', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mainnews_section',
		'type'    => 'select',
		'choices' => array(
			'date'          => __( 'Recent publish date', 'newsmag-context-blog' ),
			'comment_count' => __( 'Comment count', 'newsmag-context-blog' ),
			'rand'          => __( 'Random', 'newsmag-context-blog' ),

		),

	)
);

$wp_customize->add_setting(
	'context_blog_centernews_by_duration',
	array(

		'default'           => 0,
		'sanitize_callback' => 'context_blog_sanitize_select',
	)
);

$wp_customize->add_control(
	'context_blog_centernews_by_duration',
	array(
		'label'   => __( 'Select periodic option', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mainnews_section',
		'type'    => 'select',
		'choices' => array(
			0 => __( 'Regular', 'newsmag-context-blog' ),
			1 => __( 'Weekly', 'newsmag-context-blog' ),
			2 => __( 'Monthly', 'newsmag-context-blog' ),
		),
	)
);

require get_template_directory() . '/inc/dropdown-category.php';

$wp_customize->add_setting(
	'context_blog_centernews_category_name',
	array(
		'default'           => 0,
		'sanitize_callback' => 'sanitize_text_field',
	)
);

$wp_customize->add_control(
	new context_blog_My_Dropdown_Category_Control(
		$wp_customize,
		'context_blog_centernews_category_name',
		array(
			'label'   => __( 'Select category', 'newsmag-context-blog' ),
			'section' => 'context_blog_home_mainnews_section',
		)
	)
);
$wp_customize->add_setting(
	'context_blog_centernews_number_of_display',
	array(
		'default'           => 2,
		'sanitize_callback' => 'absint',
	)
);

$wp_customize->add_control(
	'context_blog_centernews_number_of_display',
	array(
		'label'   => __( 'Maximum number of posts to show', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mainnews_section',
		'type'    => 'number',
	)
);


require get_stylesheet_directory() . '/inc/dropdown-post.php';
$wp_customize->add_setting(
	'context_blog_centernews_post_checkbox',
	array(
		'default'           => '',
		'sanitize_callback' => 'newsmag_context_blog_sanitize_post_ids',
	)
);

$wp_customize->add_control( new WP_Customize_Newsmag_Context_Blog_Posts_Checkbox_Control( $wp_customize, 
	'context_blog_centernews_post_checkbox',
	array(
		'label'   => __( 'Select the post', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mainnews_section',
		'type' => 'checkbox-multiple',
	))
);

$context_blog_centernews_post_arrays = array( 'list1','list2', 'list3', 'list4');
foreach ( $context_blog_centernews_post_arrays as  $context_blog_centernews_post ) {
	$wp_customize->add_setting(
	'context_blog_centernews_post_' . $context_blog_centernews_post,
		array(
			'default'           => '',
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control( new WP_Customize_Newsmag_Context_Blog_Latest_Posts_Dropdown_Control( $wp_customize, 'context_blog_centernews_post_'. $context_blog_centernews_post,
		array(
			/* translators: %s: Label */
			'section' => 'context_blog_home_mainnews_section',
			'type'    => 'select',
		))
	);
}

$context_blog_post_taxonomy_arrays = array(  __( 'category', 'newsmag-context-blog' ), __( 'meta', 'newsmag-context-blog' ), __( 'date', 'newsmag-context-blog' ), __( 'comment', 'newsmag-context-blog' ),__( 'word', 'newsmag-context-blog' ));
foreach ( $context_blog_post_taxonomy_arrays as  $context_blog_post_taxonomy ) {
	
	$wp_customize->add_setting(
		'context_blog_centernews_'.$context_blog_post_taxonomy, array(
		'default'               => 1 ,
		'sanitize_callback' => 'context_blog_sanitize_checkbox'
		) 
	);

	$wp_customize->add_control(
	'context_blog_centernews_' . $context_blog_post_taxonomy,
		array(
			/* translators: %s: Label */
			'label'   => sprintf( __( 'Show %s', 'newsmag-context-blog' ), $context_blog_post_taxonomy ),
			'section' => 'context_blog_home_mainnews_section',
			'type'    => 'checkbox',
		)
	);
};
