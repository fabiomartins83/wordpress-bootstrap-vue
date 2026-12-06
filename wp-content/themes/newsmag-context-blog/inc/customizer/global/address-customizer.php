<?php 
$wp_customize->add_section(
	'context_blog_address_section',
	array(
		'panel'    => 'context_blog_global_settings_panel',
		'title'    => __( 'Address section', 'newsmag-context-blog' ),
		'priority' => 2,
	)
);

/** Top Header address info */
    $wp_customize->add_setting( 
      new context_blog_Repeater_Setting( 
        $wp_customize, 
        'address_info_items', 
        array(
          'default' => array(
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
          ),
          'sanitize_callback' => array( 'context_blog_Repeater_Setting', 'sanitize_repeater_setting' ),
        ) 
      ) 
    );

    $wp_customize->add_control(
      new context_blog_Control_Repeater(
        $wp_customize,
        'address_info_items',
        array(
          'section' => 'context_blog_address_section',              
          'label'   => __( 'Top Header Contact items', 'newsmag-context-blog' ),
          'fields'  => array(
            'icon' => array(
              'type'        => 'font',
              'label'       => __( 'Font Awesome Icon', 'newsmag-context-blog' ),
              'description' => __( 'Example: fas fa-map-pin', 'newsmag-context-blog' ),

            ),
            'title' => array(
              'type'        => 'text',
              'label'       => __( 'Title', 'newsmag-context-blog' ),
            )
          ),
          'row_label' => array(
            'type' => 'field',
            'value' => __( 'Contact', 'newsmag-context-blog' ),
            'field' => 'title'
          )                        
        )
      )
    );
