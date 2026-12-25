<?php 

$form_fields = '';
$formname= 'wcr_plugin_settting';
$plugin_settings_form = new WPUB_Form_Fields($formname);
$plugin_settings = maybe_unserialize(get_option('wcr_options_group'));

$wp_enable_rate_review = (!empty($plugin_settings['wp_enable_rate_review'])) ?$plugin_settings['wp_enable_rate_review']:''; 
$wp_enable_rating_count = (!empty($plugin_settings['wp_enable_rating_count'])) ?$plugin_settings['wp_enable_rating_count']:''; 
$wp_pbar_bg_color = (!empty($plugin_settings['wp_pbar_bg_color'])) ?$plugin_settings['wp_pbar_bg_color']:''; 
$wp_pbar_fill_color = (!empty($plugin_settings['wp_pbar_fill_color'])) ?$plugin_settings['wp_pbar_fill_color']:''; 
$wp_selected_template = (!empty($plugin_settings['review_template'])) ?$plugin_settings['review_template']:1; 
$wp_progress_bar_height = (!empty($plugin_settings['wp_progress_bar_height'])) ?$plugin_settings['wp_progress_bar_height']:15; 
$wp_image_upload = (!empty($plugin_settings['wp_image_upload'])) ?$plugin_settings['wp_image_upload']:'no'; 

$wp_review_slider = (!empty($plugin_settings['wp_review_slider'])) ?$plugin_settings['wp_review_slider']:'no'; 

$form_fields .= $plugin_settings_form->wpub_wp_group(
    array(
        'label'         =>  esc_html__( 'General Settings', 'wp-rate-and-review' ),
        'wrapper_class' => 'form-row',
        
    )
);

$form_fields .= $plugin_settings_form->wpub_wp_checkbox(
    array(
        'name' => 'wp_enable_rate_review',
        'label'=>'Enable',
        'value' =>$wp_enable_rate_review,
    )
);
$images_path = WCRR_Path.'assets/images/';

$template_slider = '					    	<div class="wpic-group">
<div class="wpic-row"> 
    <div class="wpic-cd-4">
        <div class="wpic-label">
            <label for="enable_disable">Choose Template</label>
        </div>
    </div>
    <div class="wpic-cd-6">
        <div class="wpic-template-items">
            <div class="wpic-cd-4" data-tempname="1" >
                <img src="'.$images_path.'1.png" >
                <span>1</span>
            </div>
            <div class="wpic-cd-4" data-tempname="2">
                <img src="'.$images_path.'2.png" >
                <span>2</span>
            </div>
            <div class="wpic-cd-4" data-tempname="3">
                <img src="'.$images_path.'3.png" >
                <span>3</span>
            </div>
            <div class="wpic-cd-4" data-tempname="4">
                <img src="'.$images_path.'4.png" >
                <span>4</span>
            </div>
            <div class="wpic-cd-4" data-tempname="5">
                <img src="'.$images_path.'5.png" >
                <span>5</span>
            </div>
            <div class="wpic-cd-4" data-tempname="6">
                <img src="'.$images_path.'6.png" >
                <span>6</span>
            </div>
            <div class="wpic-cd-4" data-tempname="7">
                <img src="'.$images_path.'7.png" >
                <span>7</span>
            </div>
            <div class="wpic-cd-4" data-tempname="8">
                <img src="'.$images_path.'8.png" >
                <span>8</span>
            </div>
            
        </div>
    </div>
</div>
</div>';
$form_fields .= $plugin_settings_form->wpub_wp_html(  array(

'html' =>  $template_slider,
'is_full_width'=>true
));


$next_args = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'posts_per_page'=>-1,
    'order'=>'DESC',
    'orderby'=>'ID',
    );
$next_the_query = new WP_Query( $next_args );
$selected = (!empty($plugin_settings['wphp_exclude_products']) &&  in_array($id, $plugin_settings['wphp_exclude_products']))?'selected': ''; 
$exclude_product_list = array();

if ( $next_the_query->have_posts() ) {
    while ( $next_the_query->have_posts() ) {
        $next_the_query->the_post();
        $id =  $next_the_query->post->ID;
        $title = get_the_title($id);
        $title = substr($title, 0, 40);
        $exclude_product_list[$id] =  $title;
       
    }
}
wp_reset_postdata(); 

$form_fields .= $plugin_settings_form->wpub_wp_select(
    array(
        'id'            => "wphp_exclude_products",
        'name'          => "wphp_exclude_products[]",
        'options'        =>$exclude_product_list,
        'label'         =>  esc_html__( 'Exclude Products to show summary', 'wp-rate-and-review' ),
        'wrapper_class' => 'form-row',
        'class' =>'wpic-form-control',
        'is_select2'=>true,
        'custom_attributes'=>array(
            'multiple'=>'multiple'
        )
        
    )
);

// $form_fields .= $plugin_settings_form->wpub_wp_checkbox(
//     array(
//         'name' => 'wp_enable_rating_count',
//         'label'=>'Enable Rating count',
//         'value' =>$wp_enable_rating_count,
//     )
// );

$default_rating_text = '{average_rating} {star_icon} <br> {number_of_rating} Ratings & {number_of_reviews} Reviews';

$form_fields .= $plugin_settings_form->wpub_wp_textarea_input(
    array(
        'name' => 'wp_rate_and_review_summary',
        'id'=>'wp_rate_and_review_summary',
        'label'=>'Summary Text',
        'value' =>(!empty($wcov_otp_config)) ?$wcov_otp_config:$default_rating_text,
        'rows'=>5,
        'cols'=>2,
        'show'=>true,
        'wrapper_class' => 'form-row',
        'description'=>'Please enter rate and review summary text. You could use following placeholders, It will replaced with corresponding values. <b> {star_icon} {average_rating} {number_of_rating} {number_of_reviews} </b> <br> Note :- It will not work in case of Multicolor with circle template.'       
    )
);

$form_fields .= $plugin_settings_form->wpub_wp_group(
    array(
        'label'         =>  esc_html__( 'UI Settings', 'wp-rate-and-review' ),
        'wrapper_class' => 'form-row',
        
    )
);

$form_fields .= $plugin_settings_form->wpub_wp_text_input(
    array(
        'type' =>'number',
        'id'            => "wp_progress_bar_height",
        'name'          => "wp_progress_bar_height",
        'value'         => $wp_progress_bar_height,
        'label'         =>  esc_html__( 'Progress Bar Height', 'wp-rate-and-review' ),
        'wrapper_class' => 'form-row',
        
    )
);

$form_fields .= $plugin_settings_form->wpub_wp_checkbox(
    array(
        'name' => 'wp_image_upload',
        'label'=>'Enable Review Image Upload',
        'value' =>$wp_image_upload,
    )
);
$form_fields .= $plugin_settings_form->wpub_wp_checkbox(
    array(
        'name' => 'wp_review_slider',
        'label'=>'Enable Manual Review Slider ',
        'value' =>$wp_review_slider,
    )
);
$form_fields .= $plugin_settings_form->wpub_wp_group(
    array(
        'label'         =>  esc_html__( 'Single Color Template', 'wp-rate-and-review' ),
        'wrapper_class' => 'form-row',
        
    )
);


$form_fields .= $plugin_settings_form->wpub_wp_text_input(
    array(
        'id'            => "wp_pbar_bg_color",
        'name'          => "wp_pbar_bg_color",
        'value'         => $wp_pbar_bg_color,
        'label'         =>  esc_html__( 'Progress Bar Background Color ', 'wp-rate-and-review' ),
        'is_color'=>true,
        'wrapper_class' => 'form-row',
        
    )
);
$form_fields .= $plugin_settings_form->wpub_wp_text_input(
    array(
        'id'            => "wp_pbar_fill_color",
        'name'          => "wp_pbar_fill_color",
        'value'         => $wp_pbar_fill_color,
        'label'         =>  esc_html__( 'Progress Bar Fill Color ', 'wp-rate-and-review' ),
        'is_color'=>true,
        'wrapper_class' => 'form-row',
        
    )
);

$form_fields .= $plugin_settings_form->wpub_wp_text_input(
    array(
        'id'            => "wp_star_fill_color",
        'name'          => "wp_star_fill_color",
        'value'         => (!empty($plugin_settings['wp_star_fill_color'])) ?$plugin_settings['wp_star_fill_color']:'',
        'label'         =>  esc_html__( 'Star Color ', 'wp-rate-and-review' ),
        'is_color'=>true,
        'wrapper_class' => 'form-row',
        
    )
);

$form_fields .= $plugin_settings_form->wpub_wp_group(
    array(
        'label'         =>  esc_html__( 'Multi Color Template', 'wp-rate-and-review' ),
        'wrapper_class' => 'form-row',
        
    )
);

for ($i=1; $i < 6; $i++) { 
    
    if ($i==1) {
        $form_fields .= $plugin_settings_form->wpub_wp_text_input(
        array(
            'id'            => "wp_pbar_fill_color".$i,
            'name'          => "wp_pbar_fill_color".$i,
            'value'         => (!empty($plugin_settings['wp_pbar_fill_color'.$i])) ?$plugin_settings['wp_pbar_fill_color'.$i]:'',
            'label'         =>  esc_html__( 'Progress Bar '.$i.' Color ', 'wp-rate-and-review' ),
            'is_color'=>true,
            'wrapper_class' => 'form-row',
             'description'=>'Applied For All Progress Bar Only In Template 1.'
            
        )
    );
    }else{
        $form_fields .= $plugin_settings_form->wpub_wp_text_input(
        array(
            'id'            => "wp_pbar_fill_color".$i,
            'name'          => "wp_pbar_fill_color".$i,
            'value'         => (!empty($plugin_settings['wp_pbar_fill_color'.$i])) ?$plugin_settings['wp_pbar_fill_color'.$i]:'',
            'label'         =>  esc_html__( 'Progress Bar '.$i.' Color ', 'wp-rate-and-review' ),
            'is_color'=>true,
            'wrapper_class' => 'form-row',
             
            
        )
    );
    }
    
    
}

for ($i=1; $i < 6; $i++) { 
    
    $form_fields .= $plugin_settings_form->wpub_wp_text_input(
        array(
            'id'            => "wp_star_fill_color".$i,
            'name'          => "wp_star_fill_color".$i,
            'value'         => (!empty($plugin_settings['wp_star_fill_color'.$i])) ?$plugin_settings['wp_star_fill_color'.$i]:'',
            'label'         =>  esc_html__( 'Star '.$i.' Color ', 'wp-rate-and-review' ),
            'is_color'=>true,
            'wrapper_class' => 'form-row',
            
        )
    );
    
}
$form_fields .= $plugin_settings_form->wpub_wp_text_input(
    array(
        'id'            => "wp_average_star_color",
        'name'          => "wp_average_star_color",
        'value'         => (!empty($plugin_settings['wp_average_star_color'])) ?$plugin_settings['wp_average_star_color']:'',
        'label'         =>  esc_html__( 'Average Star Fill Color ', 'wp-rate-and-review' ),
        'is_color'=>true,
        'wrapper_class' => 'form-row',
        
    )
);

$form_fields .= $plugin_settings_form->wpub_wp_text_input(
    array(
        'id'            => "wp_average_star_background_color",
        'name'          => "wp_average_star_background_color",
        'value'         => (!empty($plugin_settings['wp_average_star_background_color'])) ?$plugin_settings['wp_average_star_background_color']:'',
        'label'         =>  esc_html__( 'Average Star Background Color ', 'wp-rate-and-review' ),
        'is_color'=>true,
        'wrapper_class' => 'form-row',
        
    )
);

$form_fields .= $plugin_settings_form->wpub_wp_text_input(
    array(
        'id'            => "wp_circle_stroke_color",
        'name'          => "wp_circle_stroke_color",
        'value'         => (!empty($plugin_settings['wp_circle_stroke_color'])) ?$plugin_settings['wp_circle_stroke_color']:'',
        'label'         =>  esc_html__( 'Circle Stroke Color ', 'wp-rate-and-review' ),
        'is_color'=>true,
        'wrapper_class' => 'form-row',
        
    )
);

$form_fields .= $plugin_settings_form->wpub_wp_hidden_input(
    array(
        'name'          => "action",
        'value'         => 'rating-form',
    )
);
$form_fields .= $plugin_settings_form->wpub_wp_hidden_input(
    array(
        'name'          => "review_template",
        'id'            => "review_template",
        'value'         => $wp_selected_template,
    )
);


$form_fields .= $plugin_settings_form->wpub_wp_hidden_input(
    array(
        'name'          => "wcr_nonce",
        'value'         =>wp_create_nonce('wcr'),
    )
);


$plugin_settings_form->render($form_fields);

?>

