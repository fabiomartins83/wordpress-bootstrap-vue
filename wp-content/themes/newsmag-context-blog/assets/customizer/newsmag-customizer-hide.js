/*==================================
File Name: newsmag-customizer-hide.js 
Description: allow to hide and show remaining parameters of customizer while enable and disable of section
====================================*/

jQuery(document).ready(
    function () {
        /* below function is made to repeat */
        function newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray) {
            if (jQuery(controlValueId).find('input[type=checkbox]').val() != 1) {
                jQuery.each(
                    controlContainerSelectorArray, function (index, value) {
                        jQuery(value).hide();
                    }
                );
            }

            control.container.on(
                'click', 'input[type=checkbox]', function (event) {
                    if (jQuery(this).is(":checked")) {
                        jQuery.each(
                            controlContainerSelectorArray, function (index, value) {
                                jQuery(value).show();
                            }
                        );
                    }
                    else {
                        jQuery.each(
                            controlContainerSelectorArray, function (index, value) {
                                jQuery(value).hide();
                            }
                        );
                    }

                }
            );
        }

        $newsmag_context_blog_post_taxonomy_meta = newsmagtaxonomy_translate.context_blog_meta_translate;
        $newsmag_context_blog_post_taxonomy_date = newsmagtaxonomy_translate.context_blog_date_translate;
        $newsmag_context_blog_post_taxonomy_comment = newsmagtaxonomy_translate.context_blog_comment_translate;
        $newsmag_context_blog_post_taxonomy_wordcount = newsmagtaxonomy_translate.context_blog_wordcount_translate;
        $newsmag_context_blog_post_taxonomy_category = newsmagtaxonomy_translate.context_blog_category_translate;
        $newsmag_context_blog_post_taxonomy_excerpt = newsmagtaxonomy_translate.context_blog_excerpt_translate;

        wp.customize.control(
            'context_blog_centernews_' + $newsmag_context_blog_post_taxonomy_meta, function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_centernews_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_centernews_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_centernews_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,

                ];
                jQuery('#customize-control-context_blog_centernews_' + $newsmag_context_blog_post_taxonomy_date).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_centernews_' + $newsmag_context_blog_post_taxonomy_comment).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_centernews_' + $newsmag_context_blog_post_taxonomy_wordcount).css("margin-left", "20px");

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );

        wp.customize.control(
            'context_blog_leftnews_' + $newsmag_context_blog_post_taxonomy_meta, function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_leftnews_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_leftnews_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_leftnews_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,

                ];
                jQuery('#customize-control-context_blog_leftnews_' + $newsmag_context_blog_post_taxonomy_date).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_leftnews_' + $newsmag_context_blog_post_taxonomy_comment).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_leftnews_' + $newsmag_context_blog_post_taxonomy_wordcount).css("margin-left", "20px");

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );

        wp.customize.control(
            'context_blog_rightnews_' + $newsmag_context_blog_post_taxonomy_meta, function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_rightnews_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_rightnews_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_rightnews_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,

                ];
                jQuery('#customize-control-context_blog_rightnews_' + $newsmag_context_blog_post_taxonomy_date).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_rightnews_' + $newsmag_context_blog_post_taxonomy_comment).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_rightnews_' + $newsmag_context_blog_post_taxonomy_wordcount).css("margin-left", "20px");

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );

        wp.customize.control(
            'context_blog_grid_column_' + $newsmag_context_blog_post_taxonomy_meta, function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_grid_column_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_grid_column_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_grid_column_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,

                ];
                jQuery('#customize-control-context_blog_grid_column_' + $newsmag_context_blog_post_taxonomy_date).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_grid_column_' + $newsmag_context_blog_post_taxonomy_comment).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_grid_column_' + $newsmag_context_blog_post_taxonomy_wordcount).css("margin-left", "20px");

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );

        wp.customize.control(
            'context_blog_mix_grid_column_' + $newsmag_context_blog_post_taxonomy_meta, function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_mix_grid_column_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_mix_grid_column_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_mix_grid_column_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,

                ];
                jQuery('#customize-control-context_blog_mix_grid_column_' + $newsmag_context_blog_post_taxonomy_date).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_mix_grid_column_' + $newsmag_context_blog_post_taxonomy_comment).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_mix_grid_column_' + $newsmag_context_blog_post_taxonomy_wordcount).css("margin-left", "20px");

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );

        wp.customize.control(
            'context_blog_gallery_slider_' + $newsmag_context_blog_post_taxonomy_meta, function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_gallery_slider_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_gallery_slider_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_gallery_slider_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,
                ];
                jQuery('#customize-control-context_blog_gallery_slider_' + $newsmag_context_blog_post_taxonomy_date).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_gallery_slider_' + $newsmag_context_blog_post_taxonomy_comment).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_gallery_slider_' + $newsmag_context_blog_post_taxonomy_wordcount).css("margin-left", "20px");


                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);
            }
        );

        wp.customize.control(
            'context_blog_home_main_blog_enable', function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_home_main_blog_title').selector,
                    wp.customize.control('context_blog_main_blog_excerpt_limit').selector,
                    wp.customize.control('context_blog_main_blog_' + $newsmag_context_blog_post_taxonomy_meta).selector,
                    wp.customize.control('context_blog_main_blog_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_main_blog_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_main_blog_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,

                    wp.customize.control('context_blog_main_blog_' + $newsmag_context_blog_post_taxonomy_category).selector,
                    wp.customize.control('context_blog_main_blog_' + $newsmag_context_blog_post_taxonomy_excerpt).selector,
                    wp.customize.control('context_blog_main_blog_readmore').selector,
                    wp.customize.control('context_blog_main_blog_design').selector,
                    wp.customize.control('context_blog_main_blog_excerpt_limit').selector,

                ];

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );

        wp.customize.control(
            'context_blog_main_blog_' + $newsmag_context_blog_post_taxonomy_meta, function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_main_blog_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_main_blog_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_main_blog_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,

                ];
                jQuery('#customize-control-context_blog_main_blog_' + $newsmag_context_blog_post_taxonomy_date).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_main_blog_' + $newsmag_context_blog_post_taxonomy_comment).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_main_blog_' + $newsmag_context_blog_post_taxonomy_wordcount).css("margin-left", "20px");

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );


        wp.customize.control(
            'context_blog_sidebar_fullwidth_enable', function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_sidebar_fullwidth_order').selector,
                    wp.customize.control('context_blog_sidebar_fullwidth_category_name').selector,
                    wp.customize.control('context_blog_sidebar_fullwidth_number_of_display').selector,
                    wp.customize.control('context_blog_sidebar_fullwidth_slider_' + $newsmag_context_blog_post_taxonomy_meta).selector,
                    wp.customize.control('context_blog_sidebar_fullwidth_slider_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_sidebar_fullwidth_slider_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_sidebar_fullwidth_slider_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,

                    wp.customize.control('context_blog_sidebar_fullwidth_slider_' + $newsmag_context_blog_post_taxonomy_category).selector,
                ];
                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );
        wp.customize.control(
            'context_blog_sidebar_fullwidth_slider_' + $newsmag_context_blog_post_taxonomy_meta, function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_sidebar_fullwidth_slider_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_sidebar_fullwidth_slider_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_sidebar_fullwidth_slider_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,

                ];
                jQuery('#customize-control-context_blog_sidebar_fullwidth_slider_' + $newsmag_context_blog_post_taxonomy_date).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_sidebar_fullwidth_slider_' + $newsmag_context_blog_post_taxonomy_comment).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_sidebar_fullwidth_slider_' + $newsmag_context_blog_post_taxonomy_wordcount).css("margin-left", "20px");

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );

        wp.customize.control(
            'context_blog_sidebar_about_author_enable', function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_sidebar_about_author_heading').selector,
                    wp.customize.control('context_blog_sidebar_about_author_textarea').selector,
                    wp.customize.control('context_blog_about_author_readmore_text').selector,
                    wp.customize.control('context_blog_about_author_readmore_url').selector,
                    wp.customize.control('context_blog_about_author_social_enable').selector,
                    wp.customize.control('context_blog_sidebar_about_image').selector


                ];

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );

        wp.customize.control(
            'context_blog_sidebar_stay_connected_enable', function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_stay_connected_heading').selector,

                ];

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );

        wp.customize.control(
            'context_blog_sidebar_quote_enable', function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_sidebar_quote_heading').selector,
                    wp.customize.control('context_blog_sidebar_quote_texarea').selector,

                ];

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );

        wp.customize.control(
            'context_blog_footer_first_list_post', function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_footer_news1_title').selector,
                    wp.customize.control('context_blog_footer_news1_order').selector,
                    wp.customize.control('context_blog_footer_news1_category_name').selector,
                    wp.customize.control('context_blog_footer_news1_number').selector,
                    wp.customize.control('context_blog_footer_news1_' + $newsmag_context_blog_post_taxonomy_meta).selector,
                    wp.customize.control('context_blog_footer_news1_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_footer_news1_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_footer_news1_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,
                    wp.customize.control('context_blog_footer_news1_' + $newsmag_context_blog_post_taxonomy_category).selector,
                ];

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );
        wp.customize.control(
            'context_blog_footer_news1_' + $newsmag_context_blog_post_taxonomy_meta, function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_footer_news1_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_footer_news1_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_footer_news1_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,

                ];
                jQuery('#customize-control-context_blog_footer_news1_' + $newsmag_context_blog_post_taxonomy_date).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_footer_news1_' + $newsmag_context_blog_post_taxonomy_comment).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_footer_news1_' + $newsmag_context_blog_post_taxonomy_wordcount).css("margin-left", "20px");

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );

        wp.customize.control(
            'context_blog_footer_second_list_post', function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_footer_news2_title').selector,
                    wp.customize.control('context_blog_footer_news2_order').selector,
                    wp.customize.control('context_blog_footer_news2_category_name').selector,
                    wp.customize.control('context_blog_footer_news2_number').selector,
                    wp.customize.control('context_blog_footer_news2_' + $newsmag_context_blog_post_taxonomy_meta).selector,
                    wp.customize.control('context_blog_footer_news2_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_footer_news2_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_footer_news2_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,
                    wp.customize.control('context_blog_footer_news2_' + $newsmag_context_blog_post_taxonomy_category).selector,
                ];

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );




        wp.customize.control(
            'context_blog_footer_news2_' + $newsmag_context_blog_post_taxonomy_meta, function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_footer_news2_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_footer_news2_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_footer_news2_' + $newsmag_context_blog_post_taxonomy_wordcount).selector,

                ];
                jQuery('#customize-control-context_blog_footer_news2_' + $newsmag_context_blog_post_taxonomy_date).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_footer_news2_' + $newsmag_context_blog_post_taxonomy_comment).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_footer_news2_' + $newsmag_context_blog_post_taxonomy_wordcount).css("margin-left", "20px");

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );


        wp.customize.control(
            'context_blog_singlepage_' + $newsmag_context_blog_post_taxonomy_meta, function (control) {

                var controlValueId = control.selector;
                var controlContainerSelectorArray = [
                    wp.customize.control('context_blog_singlepage_' + $newsmag_context_blog_post_taxonomy_date).selector,
                    wp.customize.control('context_blog_singlepage_' + $newsmag_context_blog_post_taxonomy_comment).selector, wp.customize.control('context_blog_singlepage_' + $newsmag_context_blog_post_taxonomy_comment).selector,
                    wp.customize.control('context_blog_singlepage_' + $newsmag_context_blog_post_taxonomy_wordcount).selector, wp.customize.control('context_blog_singlepage_' + $newsmag_context_blog_post_taxonomy_comment).selector,


                ];
                jQuery('#customize-control-context_blog_singlepage_' + $newsmag_context_blog_post_taxonomy_date).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_singlepage_' + $newsmag_context_blog_post_taxonomy_comment).css("margin-left", "20px");
                jQuery('#customize-control-context_blog_singlepage_' + $newsmag_context_blog_post_taxonomy_wordcount).css("margin-left", "20px");

                newsmag_context_blog_customizer_hide(controlValueId, control, controlContainerSelectorArray);

            }
        );

        // it is used to hide section in blog page in case setting >>reading is posts, cause in this condtion your homepage is itself blog page.
        if (phpInfo.show_on_front_value == 'posts') {
            jQuery('#customize-control-context_blog_sidebar_enable_blogpage').css('display', 'none');
            jQuery('#customize-control-context_blog_scrollnews_enable_blogpage').css('display', 'none');
            jQuery('#customize-control-context_blog_mainnews_enable_blogpage').css('display', 'none');
            jQuery('#customize-control-context_blog_grid_column_enable_blogpage').css('display', 'none');
            jQuery('#customize-control-context_blog_mix_grid_column_enable_blogpage').css('display', 'none');
            jQuery('#customize-control-context_blog_gallery_slider_enable_blogpage').css('display', 'none');
            jQuery('#customize-control-context_blog_header_image_enable_blogpage').css('display', 'none');

        };

        function newsmag_context_blog_toggleControl() {
            var scrollnews_radioValue = wp.customize('context_blog_scrollnews_select_post_selection').get();
            if (scrollnews_radioValue == 0) {
                jQuery('#customize-control-context_blog_scrollnews_order').show();
                jQuery('#customize-control-context_blog_scrollnews_by_duration').show();
                jQuery('#customize-control-context_blog_scrollnews_category_name').show();
                jQuery('#customize-control-context_blog_scrollnews_number_of_display').show();

                jQuery('#customize-control-context_blog_scrollnews_post_checkbox').hide();
                jQuery('#customize-control-context_blog_scrollnews_post_list1').hide();
                jQuery('#customize-control-context_blog_scrollnews_post_list2').hide();
                jQuery('#customize-control-context_blog_scrollnews_post_list3').hide();
                jQuery('#customize-control-context_blog_scrollnews_post_list4').hide();



            } else if (scrollnews_radioValue == 1) {
                jQuery('#customize-control-context_blog_scrollnews_order').show();
                jQuery('#customize-control-context_blog_scrollnews_by_duration').hide();
                jQuery('#customize-control-context_blog_scrollnews_category_name').hide();
                jQuery('#customize-control-context_blog_scrollnews_number_of_display').hide();

                jQuery('#customize-control-context_blog_scrollnews_post_checkbox').show();
                jQuery('#customize-control-context_blog_scrollnews_post_list1').hide();
                jQuery('#customize-control-context_blog_scrollnews_post_list2').hide();
                jQuery('#customize-control-context_blog_scrollnews_post_list3').hide();
                jQuery('#customize-control-context_blog_scrollnews_post_list4').hide();



            } else if (scrollnews_radioValue == 2) {
                jQuery('#customize-control-context_blog_scrollnews_order').hide();
                jQuery('#customize-control-context_blog_scrollnews_by_duration').hide();
                jQuery('#customize-control-context_blog_scrollnews_category_name').hide();
                jQuery('#customize-control-context_blog_scrollnews_number_of_display').hide();

                jQuery('#customize-control-context_blog_scrollnews_post_checkbox').hide();
                jQuery('#customize-control-context_blog_scrollnews_post_list1').show();
                jQuery('#customize-control-context_blog_scrollnews_post_list2').show();
                jQuery('#customize-control-context_blog_scrollnews_post_list3').show();
                jQuery('#customize-control-context_blog_scrollnews_post_list4').show();

            }

            var centernews_radioValue = wp.customize('context_blog_centernews_select_post_selection').get();
            if (centernews_radioValue == 0) {
                jQuery('#customize-control-context_blog_centernews_order').show();
                jQuery('#customize-control-context_blog_centernews_by_duration').show();
                jQuery('#customize-control-context_blog_centernews_category_name').show();
                jQuery('#customize-control-context_blog_centernews_number_of_display').show();

                jQuery('#customize-control-context_blog_centernews_post_checkbox').hide();
                jQuery('#customize-control-context_blog_centernews_post_list1').hide();
                jQuery('#customize-control-context_blog_centernews_post_list2').hide();
                jQuery('#customize-control-context_blog_centernews_post_list3').hide();
                jQuery('#customize-control-context_blog_centernews_post_list4').hide();



            } else if (centernews_radioValue == 1) {
                jQuery('#customize-control-context_blog_centernews_order').show();
                jQuery('#customize-control-context_blog_centernews_by_duration').hide();
                jQuery('#customize-control-context_blog_centernews_category_name').hide();
                jQuery('#customize-control-context_blog_centernews_number_of_display').hide();

                jQuery('#customize-control-context_blog_centernews_post_checkbox').show();
                jQuery('#customize-control-context_blog_centernews_post_list1').hide();
                jQuery('#customize-control-context_blog_centernews_post_list2').hide();
                jQuery('#customize-control-context_blog_centernews_post_list3').hide();
                jQuery('#customize-control-context_blog_centernews_post_list4').hide();



            } else if (centernews_radioValue == 2) {
                jQuery('#customize-control-context_blog_centernews_order').hide();
                jQuery('#customize-control-context_blog_centernews_by_duration').hide();
                jQuery('#customize-control-context_blog_centernews_category_name').hide();
                jQuery('#customize-control-context_blog_centernews_number_of_display').hide();

                jQuery('#customize-control-context_blog_centernews_post_checkbox').hide();
                jQuery('#customize-control-context_blog_centernews_post_list1').show();
                jQuery('#customize-control-context_blog_centernews_post_list2').show();
                jQuery('#customize-control-context_blog_centernews_post_list3').show();
                jQuery('#customize-control-context_blog_centernews_post_list4').show();

            }

        };
        newsmag_context_blog_toggleControl();
        wp.customize('context_blog_scrollnews_select_post_selection', function (setting) {
            setting.bind(newsmag_context_blog_toggleControl);
        });
        wp.customize('context_blog_centernews_select_post_selection', function (setting) {
            setting.bind(newsmag_context_blog_toggleControl);
        });
    }
);