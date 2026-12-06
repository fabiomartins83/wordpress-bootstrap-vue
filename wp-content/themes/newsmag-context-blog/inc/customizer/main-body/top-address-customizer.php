<?php 
$wp_customize->add_section(
	'context_blog_address_section_top',
	array(
		'panel'    => 'context_blog_home_settings_panel',
		'title'    => __( 'Top address section', 'newsmag-context-blog' ),
		'priority' => 1,
	)
);

$wp_customize->add_setting(
	'context_blog_image_top_address',
	array(
		'default'           => '',
		'sanitize_callback' => 'esc_url',
	)
);

$wp_customize->add_control(
	'context_blog_image_top_address',
	array(
		'type'        => 'Image',
		'section'     => 'context_blog_address_section_top',
		'input_attrs' => array(
			'src' => esc_url( get_stylesheet_directory_uri() . '/images/top_Address.jpg' ),
		),
	)
);

$wp_customize->add_setting(
	'context_blog_address_enable_top',
	array(
		'default'           => 1,
		'sanitize_callback' => 'context_blog_sanitize_checkbox',
	)
);

$wp_customize->add_control(
	'context_blog_address_enable_top',
	array(
		'section' => 'context_blog_address_section_top',
		'label'   => __( 'Show on the top of the header', 'newsmag-context-blog' ),
		'type'    => 'checkbox',
	)
);