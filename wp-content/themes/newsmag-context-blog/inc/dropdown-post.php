<?php
// Define the custom control class for the checkboxes

if ( ! class_exists( 'WP_Customize_Newsmag_Context_Blog_Posts_Checkbox_Control' ) ) {
    class WP_Customize_Newsmag_Context_Blog_Posts_Checkbox_Control extends WP_Customize_Control {
        public function enqueue() {
            wp_enqueue_script( 'newsmag-context-blog-customize-controls', trailingslashit( get_template_directory_uri() ) . 'js/customize-controls.js', array( 'jquery' ) );
        }

        public function render_content() {
            // Get the latest posts
            $args = array(
                'numberposts' => -1, // Number of latest posts to display
                'post_status' => 'publish',
            );
            $args['orderby'] = array(
                'date' => 'DSC',
            );
            $latest_posts = get_posts( $args );

            if ( ! empty( $latest_posts ) ) {
                ?>
                <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
                <ul>
                    <?php
                    foreach ( $latest_posts as $post ) {
                        $post_id = $post->ID;
                        $checked = in_array( $post_id, (array) $this->value() ) ? 'checked' : '';
                        $multi_values = !is_array( $this->value() ) ? explode( ',', $this->value() ) : $this->value(); ?>
                        <li>
                            <label>
                                <input type="checkbox" value="<?php echo esc_attr( $post_id ); ?>" <?php checked( in_array( $post->ID , $multi_values ) ) ?> />
                                <?php echo esc_html( $post->post_title ); ?>
                            </label>
                        </li>
                        <?php
                    }
                    ?>
                </ul>
                <input type="hidden" <?php $this->link(); ?> value="<?php echo esc_attr( implode( ',', $multi_values ) ); ?>" />

            <?php }
        }
    }
    if ( ! class_exists( 'WP_Customize_Newsmag_Context_Blog_Latest_Posts_Dropdown_Control' ) ) {

    class WP_Customize_Newsmag_Context_Blog_Latest_Posts_Dropdown_Control extends WP_Customize_Control {
        public function render_content() {
            // Get the latest posts
            $args = array(
                'numberposts' => -1, // Number of latest posts to display
                'post_status' => 'publish',
            );
            $args['orderby'] = array(
                'date' => 'DSC',
            );
            $latest_posts = get_posts( $args );

            if ( ! empty( $latest_posts ) ) {
                ?>
                <label>
                    <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
                    <select <?php $this->link(); ?>>
                        <option value=""><?php _e( 'Select the post', 'newsmag-context-blog' ); ?></option>
                        <?php
                        foreach ( $latest_posts as $post ) {
                            echo '<option value="' . esc_attr( $post->ID ) . '" ' . selected( $this->value(), $post->ID, false ) . '>' . esc_html( $post->post_title ) . '</option>';
                        }
                        ?>
                    </select>
                </label>
            <?php }
        }
    }
    }
}