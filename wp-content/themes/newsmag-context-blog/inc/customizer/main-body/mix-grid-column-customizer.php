<?php

$wp_customize->add_section(
	'context_blog_home_mix_grid_column_section',
	array(
		'panel'    => 'context_blog_home_settings_panel',
		'title'    => __( 'Mix grid column section', 'newsmag-context-blog' ),
		'priority' => 1,
	)
);

$wp_customize->add_setting(
	'context_blog_image_section_mix_grid',
	array(
		'default'           => '',
		'sanitize_callback' => 'esc_url',
	)
);

$wp_customize->add_control(
	'context_blog_image_section_mix_grid',
	array(
		'type'        => 'Image',
		'section'     => 'context_blog_home_mix_grid_column_section',
		'input_attrs' => array(
			'src' => esc_url( get_stylesheet_directory_uri() . '/images/mix_grid_column.jpg' ),
		),
	)
);

$wp_customize->add_setting(
	'context_blog_mix_grid_column_enable_homepage',
	array(
		'default'           => 1,
		'sanitize_callback' => 'context_blog_sanitize_checkbox',
	)
);

$wp_customize->add_control(
	'context_blog_mix_grid_column_enable_homepage',
	array(
		'section' => 'context_blog_home_mix_grid_column_section',
		'label'   => __( 'Enable this section on the homepage', 'newsmag-context-blog' ),
		'type'    => 'checkbox',
	)
);

$wp_customize->add_setting(
	'context_blog_mix_grid_column_enable_blogpage',
	array(
		'default'           => 1,
		'sanitize_callback' => 'context_blog_sanitize_checkbox',
	)
);

$wp_customize->add_control(
	'context_blog_mix_grid_column_enable_blogpage',
	array(
		'section' => 'context_blog_home_mix_grid_column_section',
		'label'   => __( 'Enable this section on the blog page', 'newsmag-context-blog' ),
		'type'    => 'checkbox',
	)
);

$wp_customize->add_setting(
	'context_blog_home_mix_grid_column_title',
	array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	)
);

$wp_customize->add_control(
	'context_blog_home_mix_grid_column_title',
	array(
		'label'    => __( 'Title', 'newsmag-context-blog' ),
		'section'  => 'context_blog_home_mix_grid_column_section',
		'type'     => 'text',
		'settings' => 'context_blog_home_mix_grid_column_title',
	)
);

$wp_customize->add_setting(
	'context_blog_mix_grid_column_order',
	array(

		'default'           => 'date',
		'sanitize_callback' => 'context_blog_sanitize_select',
	)
);

$wp_customize->add_control(
	'context_blog_mix_grid_column_order',
	array(
		'label'   => __( 'Select chronological order', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mix_grid_column_section',
		'type'    => 'select',
		'choices' => array(
			'date'          => __( 'Recent publish date', 'newsmag-context-blog' ),
			'comment_count' => __( 'Comment count', 'newsmag-context-blog' ),
			'rand'          => __( 'Random', 'newsmag-context-blog' ),

		),

	)
);

$wp_customize->add_setting(
	'context_blog_mix_grid_column_by_duration',
	array(

		'default'           => 0,
		'sanitize_callback' => 'context_blog_sanitize_select',
	)
);

$wp_customize->add_control(
	'context_blog_mix_grid_column_by_duration',
	array(
		'label'   => __( 'Select periodic option', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mix_grid_column_section',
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
	'context_blog_mix_grid_column_category_name',
	array(
		'default'           => 0,
		'sanitize_callback' => 'sanitize_text_field',
	)
);

$wp_customize->add_control(
	new context_blog_My_Dropdown_Category_Control(
		$wp_customize,
		'context_blog_mix_grid_column_category_name',
		array(
			'label'   => __( 'Select category', 'newsmag-context-blog' ),
			'section' => 'context_blog_home_mix_grid_column_section',
		)
	)
);

$wp_customize->add_setting(
	'context_blog_mix_grid_column_excerpt_limit',
	array(
		'default'           => 22,
		'sanitize_callback' => 'absint',
	)
);

$wp_customize->add_control(
	'context_blog_mix_grid_column_excerpt_limit',
	array(
		'label'       => esc_html__( 'Excerpt Length', 'newsmag-context-blog' ),
		'description' => esc_html__( 'Excerpt Length determines the no of words in short description.', 'newsmag-context-blog' ),
		'section'     => 'context_blog_home_mix_grid_column_section',
		'type'        => 'number',
	)
);

$context_blog_post_taxonomy_arrays = array( __( 'category', 'newsmag-context-blog' ), __( 'meta', 'newsmag-context-blog' ), __( 'date', 'newsmag-context-blog' ), __( 'comment', 'newsmag-context-blog' ),__( 'word', 'newsmag-context-blog' ), __( 'excerpt', 'newsmag-context-blog' ));
foreach ( $context_blog_post_taxonomy_arrays as  $context_blog_post_taxonomy ) {
	$context_blog_post_taxonomy_defaultA = array(__( 'excerpt', 'context-blog' ));
	if (in_array($context_blog_post_taxonomy, $context_blog_post_taxonomy_defaultA) ): 
		$wp_customize->add_setting(
			'context_blog_mix_grid_column_' . $context_blog_post_taxonomy,
			array(
				'default'           => 0,
				'sanitize_callback' => 'context_blog_sanitize_checkbox',
			)
		);
	else :
		$wp_customize->add_setting(
			'context_blog_mix_grid_column_' . $context_blog_post_taxonomy,
			array(
				'default'           => 1,
				'sanitize_callback' => 'context_blog_sanitize_checkbox',
			)
		);
	endif;

	$wp_customize->add_control(
	'context_blog_mix_grid_column_' . $context_blog_post_taxonomy,
	array(
		/* translators: %s: Label */
		'label'   => sprintf( __( 'Show %s', 'newsmag-context-blog' ), $context_blog_post_taxonomy ),
		'section' => 'context_blog_home_mix_grid_column_section',
		'type'    => 'checkbox',
	)
	);
}


$wp_customize->add_setting(
	'context_blog_mix_grid_column_readmore',
	array(
		'default'           => 0,
		'sanitize_callback' => 'context_blog_sanitize_checkbox',
	)
);

$wp_customize->add_control(
	'context_blog_mix_grid_column_readmore',
	array(
		'section' => 'context_blog_home_mix_grid_column_section',
		'label'   => __( 'Show read more', 'newsmag-context-blog' ),
		'type'    => 'checkbox',
	)
);


$wp_customize->add_setting(
	'context_blog_mix_grid_column_layout',
	array(

		'default'           => 1,
		'sanitize_callback' => 'context_blog_sanitize_select',
	)
);

$wp_customize->add_control(
	'context_blog_mix_grid_column_layout',
	array(
		'label'   => __( 'Select layout design', 'newsmag-context-blog' ),
		'section' => 'context_blog_home_mix_grid_column_section',
		'type'    => 'select',
		'choices' => array(
			1 => __( 'Layout 1', 'newsmag-context-blog' ),
			2 => __( 'Layout 2', 'newsmag-context-blog' ),
		),
	)
);