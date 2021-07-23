<?php
/**
 * Plugin Name: WP Rate And Review
 * Description: A WooCommerce Add-on which provides complete feature to show your rating and review with progressbar.
 * Version: 1.0.7
 * Author: K.Kumar
 * Author URI: https://profiles.wordpress.org/krishna121/
 * Text Domain: wp-rate-and-review
 * WC tested up to: 5.5.1
 * WC requires at least: 3.0
 * @package wp-rate-and-review
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! class_exists('WCRR_Rate_Review') ) {
	
	class WCRR_Rate_Review{

		public $result = array();

		function __construct(){

			if(!defined('WCRR_Path')){
				define('WCRR_Path', plugin_dir_url( __FILE__ ));
			}

			$check_wooEnable = $this->wcrr_check_woo_enable();
			if($check_wooEnable){
				$this->wcrr_setup_plugin();
			}else{
				add_action( 'admin_notices', array( $this, 'wcrr_required_woocommerce' ) );
			}
		}

		function wcrr_check_woo_enable(){

			$enable= false;
			$enable = in_array( 'woocommerce/woocommerce.php', get_option( 'active_plugins' ) );
			if ( ! function_exists( 'is_plugin_active_for_network' ) ) {
				require_once( ABSPATH . '/wp-admin/includes/plugin.php' );
			}

			if(is_multisite()){
				$enable = (is_plugin_active_for_network( 'woocommerce/woocommerce.php' ) ) ? true : false;
			}
			return $enable;

		}

		function wcrr_required_woocommerce(){

			?>
				<div class="notice notice-error">
				<p><?php esc_html_e( 'WooCommerce is required for WP Rate and Review  plugin. Please install and configure woocommerce first.', 'wp-rate-and-review' ); ?></p>
				</div>
			<?php
		}

		function wcrr_setup_plugin(){

			add_action( 'wp_ajax_nopriv_wcrr_ajax_call', array($this,'wcrr_ajax_call' ));
			add_action( 'wp_ajax_wcrr_ajax_call', array($this,'wcrr_ajax_call' ));


			if(is_admin()){
				$this->wcrr_backend_hook();
			}else{
				$this->wcrr_frontend_hook();
			}
			
		}

		function wcrr_ajax_call(){

			if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) { 
				
	    		if (isset($_POST['nonce']) && !wp_verify_nonce( $_POST['nonce'], 'wcrr_nonce_value' ) )
	       		die ( 'Busted!');

				$ajax_handler = isset($_POST['ajax_handler']) ? $_POST['ajax_handler'] :'';
				$response = $this->$ajax_handler($_POST);
				echo  json_encode($response);
				exit;
			}
	}

		function wcrr_frontend_hook(){
			add_filter( 'comments_template', array( $this, 'wcrr_enhance_review_rating' ) );
		    add_action( 'wp_enqueue_scripts', array($this,'wcrr_theme_name_scripts' ));
		    add_shortcode('wp_rate_review', array($this,'wcrr_review_markup_via_shortcode'));
		   add_filter( 'woocommerce_my_account_my_orders_actions', array($this,'wcrr_show_review_actions' ),10,2);

		    
		}

		function wcrr_backend_hook(){
			add_action( 'admin_menu', array($this,'wcrr_plugin_menu' ));
		    add_action( 'admin_enqueue_scripts', array($this,'wcrr_enqueue_admin_script' ));
		    add_action( 'admin_init', array($this,'wcrr_plugin_settings' ));
		}

		function wcrr_show_review_actions($actions,$order){

			$order_status = $order->get_status();
			if($order_status=='completed'){

				$actions['review'] = array(
				'url'=>get_home_url(),
				'name'=>esc_html__('Review','wp-rate-and-review')

				);

			}
			return $actions;
		}

		function wcrr_theme_name_scripts(){

			wp_enqueue_style( 'wpic-wcprogressbar-css', plugin_dir_url( __FILE__ ).'assets/css/wphp-progressbar.css');
			$plugin_settings = maybe_unserialize(get_option('wcr_options_group'));
	    	$wp_pbar_bg_color = (!empty($plugin_settings['wp_pbar_bg_color'])) ?$plugin_settings['wp_pbar_bg_color']:''; 
	    	$wp_pbar_fill_color = (!empty($plugin_settings['wp_pbar_fill_color'])) ?$plugin_settings['wp_pbar_fill_color']:'';
	    	$wp_progress_bar_height = (!empty($plugin_settings['wp_progress_bar_height'])) ?$plugin_settings['wp_progress_bar_height']:5; 

	    	$selected_tempalte = (!empty($plugin_settings['review_template'])) ?$plugin_settings['review_template']:'singlecolor';


			$custom_css = "
                .w3-light-grey{background-color: {$wp_pbar_bg_color} !important;}
				.w3-grey{background-color: {$wp_pbar_fill_color} !important;}
				.wcrr-star-rating span::before{
						color: {$wp_pbar_fill_color} ;
					}
					.wcrr_average_star strong:before{
						color: {$wp_pbar_fill_color} ;
					}
					.wcrr_rating_wrapper .wcrr_average_star::before{
						color: {$wp_pbar_fill_color} ;
					}
					.wcrr_average_star::before{
						color:{$wp_pbar_bg_color};
					}
					.wcrrp_product_review_wrapper .w3-grey{
						height:{$wp_progress_bar_height}px;
					}";
			if($selected_tempalte=='multicolor'){

				$five_star_fill_color = apply_filters('wcrr_five_star_fill_color','#81EC00');

				$custom_css .="	.rating_number5 .w3-grey{background-color:".$five_star_fill_color."  !important;}";
				$custom_css .="	.wcrr_rating_wrapper.rating_number5 .wcrr_average_star::before{color:".$five_star_fill_color." !important;}";
				$custom_css .="	.wcrr_average_star .wcrr_av_score5:before{color:".$five_star_fill_color." !important;}";

				$four_star_fill_color = apply_filters('wcrr_four_star_fill_color','#81EC00');

				$custom_css .="	.rating_number4 .w3-grey{background-color:".$four_star_fill_color." !important;}";
				$custom_css .="	.wcrr_rating_wrapper.rating_number4 .wcrr_average_star::before{color: ".$four_star_fill_color." !important;}";
				$custom_css .="	.wcrr_average_star .wcrr_av_score4:before{color: ".$four_star_fill_color." !important;}";

				$three_star_fill_color = apply_filters('wcrr_three_star_fill_color','#81EC00');
				$custom_css .="	.rating_number3 .w3-grey{background-color:".$three_star_fill_color." !important;}";
				$custom_css .="	.wcrr_rating_wrapper.rating_number3 .wcrr_average_star::before{color: ".$three_star_fill_color." !important;}";
				$custom_css .="	.wcrr_average_star .wcrr_av_score3:before{color:".$three_star_fill_color." !important;}";

				$two_star_fill_color = apply_filters('wcrr_two_star_fill_color','#FFF568');
				$custom_css .="	.rating_number2 .w3-grey{background-color: ".$two_star_fill_color." !important;}";
				$custom_css .="	.wcrr_rating_wrapper.rating_number2 .wcrr_average_star::before{color: ".$two_star_fill_color." !important;}";
				$custom_css .="	.wcrr_average_star .wcrr_av_score2:before{color: ".$two_star_fill_color." !important;}";

				$one_star_fill_color = apply_filters('wcrr_one_star_fill_color','#FF00FF');
				$custom_css .="	.rating_number1 .w3-grey{background-color: ".$one_star_fill_color." !important;}";
				$custom_css .="	.wcrr_rating_wrapper.rating_number1 .wcrr_average_star::before{color: ".$one_star_fill_color." !important;}";
				$custom_css .="	.wcrr_average_star .wcrr_av_score1:before{color: ".$one_star_fill_color." !important;}";


			}

        	wp_add_inline_style( 'wpic-wcprogressbar-css', $custom_css );
		}

		function wcrr_plugin_menu(){

			add_menu_page( 
				__('WP Rate And Review ', 'wp-rate-and-review' ),
				__('WP Rate And Review','wp-rate-and-review'),
				'manage_options',
				'wp_rate_overview',
				array($this,'wcrr_plugin_overview'),
	      		'dashicons-welcome-widgets-menus');


			add_submenu_page( 'wp_rate_overview',
			 __('Settings','wp-rate-and-review'), 
			 __('Settings','wp-rate-and-review'),
	    	'manage_options',
	    	'wcr_rate_review_settings',
	    	array($this,'wcrr_setting_page'));
		}

		function wcrr_plugin_settings(){


		   $settings = array();
		   register_setting( 'wcr_options_group','wcr_options_group');

		   if(isset($_POST) && isset($_POST['action']) && ( sanitize_text_field( wp_unslash($_POST['action']))=="rating-form")  ){
		   	
		   	if ( isset( $_POST['wcr_nonce'] ) ) {
				$nonce = sanitize_text_field( wp_unslash( $_POST['wcr_nonce'] ) );
			}
	  		$checknonce = wp_verify_nonce($nonce,'wcr');
		  		if($checknonce){
		  			$error=false;
		  			if(!$error){ 

		  				$settings['wp_enable_rate_review'] = (!empty( $_POST['wp_enable_rate_review'])) ? sanitize_text_field( wp_unslash( $_POST['wp_enable_rate_review'] ) ) : '';
		  				$settings['wphp_exclude_products'] = (!empty($_POST['wphp_exclude_products'])) ? (array)$_POST['wphp_exclude_products'] :array();
		  				$settings['wp_pbar_bg_color'] = (!empty($_POST['wp_pbar_bg_color'])) ? sanitize_text_field( wp_unslash( $_POST['wp_pbar_bg_color'] ) ) : '';  
		  				$settings['wp_pbar_fill_color'] = (!empty($_POST['wp_pbar_fill_color'])) ? sanitize_text_field( wp_unslash( $_POST['wp_pbar_fill_color'] ) ) : '';  
		  				$settings['review_template'] = (!empty($_POST['review_template'])) ? sanitize_text_field( wp_unslash( $_POST['review_template'] ) ) : '';  
		  				$settings['wp_progress_bar_height'] = (!empty($_POST['wp_progress_bar_height'])) ? sanitize_text_field( wp_unslash( $_POST['wp_progress_bar_height'] ) ) : '';  
		  				update_option('wcr_options_group',$settings);
		  				$this->result['success'] = esc_html__('Settings Saved Successfully.','wp-rate-and-review');
		  			}
		  		}else{
		  			wp_die('Cheating');
		  		}
		   }
		}

	   function wcrr_enqueue_admin_script($hook){

	   	 if($hook=='toplevel_page_wp_rate_overview' || $hook=='wp-rate-and-review_page_wcr_rate_review_settings'){
	   	 		$plugin_settings = maybe_unserialize(get_option('wcr_options_group'));

	   			wp_enqueue_style( 'wp-color-picker' ); 
				wp_enqueue_style( 'wpic-slick-css', plugin_dir_url( __FILE__ ).'/assets/css/slick.css');
				wp_enqueue_style( 'wpic-admin-css', plugin_dir_url( __FILE__ ).'/assets/css/wpic-admin.css',array(),rand(10,100));
				wp_enqueue_style( 'select2-min-css', plugin_dir_url( __FILE__ ).'/assets/css/select2.min.css');
				wp_enqueue_script( 'select2-min-js', plugin_dir_url( __FILE__ ).'/assets/js/select2.min.js');
				wp_enqueue_script( 'silk-min-js', plugin_dir_url( __FILE__ ).'/assets/js/slick.min.js');
				wp_enqueue_script( 'wpic-admin-js', plugin_dir_url( __FILE__ ).'/assets/js/wpic-admin.js',array( 'wp-color-picker' ), rand(10,100), true);

				wp_localize_script( 'wpic-admin-js', 'wcrr_ajax_obj', array(
					'ajax_url' => admin_url('admin-ajax.php'),
					'nonce'=> wp_create_nonce('wcrr_nonce_value'),
					'active_template'=>$plugin_settings['review_template']				
				));

	   	 } 

		}

		function wcrr_update_template_name($data){
			$plugin_settings = maybe_unserialize(get_option('wcr_options_group'));
			$plugin_settings['review_template'] = $data['tempname'];

			update_option('wcr_options_group',serialize($plugin_settings));
			return $data;
		}

		function wcrr_plugin_overview(){
			ob_start();
			require_once(plugin_dir_path( __FILE__ )."/include/view/welcome.php");
			$welcome = ob_get_contents();
			ob_clean();
			echo $welcome;
		}


		function wcrr_setting_page(){

	    	if(!empty($this->result) && array_key_exists('error',$this->result) ){
	    			echo "<div class='error notice is-dismissible'><p><strong>".$this->result['error']."</strong></p><button type='button' class='notice-dismiss'><span class='screen-reader-text'>Dismiss this notice.</span></button></div>";
	    	}else if(!empty($this->result) &&  array_key_exists('success',$this->result)){
	    			echo "<div class='updated published'><p>".$this->result['success']."</p></div>";
	    	}
	    	$plugin_setting_markup = '';
	    	ob_start(); 
	    	require_once(plugin_dir_path( __FILE__ )."/include/settings/settings.php");
			$plugin_setting_markup .= ob_get_contents();
			ob_clean();
			echo $plugin_setting_markup;
		}

		function wcrr_review_markup_via_shortcode($atts){
			$html='';
			$atts = shortcode_atts( array(
					'product_id' => '',
				), $atts );

			$product_id = isset($atts['product_id']) ? $atts['product_id'] : null;
			if($product_id){
				$html=$this->wcrr_prepare_review_markup($product_id);
			}
			return $html;
		}

		function wcrr_get_number_ratings($rating_number,$product_id){

			global $wpdb;

			$no_of_ratings = $wpdb->get_var(
				$wpdb->prepare(
				
			    "SELECT COUNT(*) FROM $wpdb->commentmeta
				LEFT JOIN $wpdb->comments ON $wpdb->commentmeta.comment_id = $wpdb->comments.comment_ID
				WHERE meta_key = 'rating'
				AND comment_post_ID = %d
				AND comment_approved = '1'
				AND meta_value = %d
			", $product_id,$rating_number)
			);

			return $no_of_ratings;
		}


		function wcrr_prepare_review_markup($product_id){

				$plugin_settings = maybe_unserialize(get_option('wcr_options_group'));

				if(empty($plugin_settings['wp_enable_rate_review']))
				 	return;

			   if(!empty($plugin_settings['wphp_exclude_products']) && in_array($post->ID, $plugin_settings['wphp_exclude_products']))	
			   	  return;

			   	$product = new WC_Product($product_id);

		    	$wp_pbar_bg_color = (!empty($plugin_settings['wp_pbar_bg_color'])) ?$plugin_settings['wp_pbar_bg_color']:''; 
		    	$wp_pbar_fill_color = (!empty($plugin_settings['wp_pbar_fill_color'])) ?$plugin_settings['wp_pbar_fill_color']:''; 
		    	$wp_progress_bar_height = (!empty($plugin_settings['wp_progress_bar_height'])) ?$plugin_settings['wp_progress_bar_height']:5; 
		    	$selected_tempalte = (!empty($plugin_settings['review_template'])) ?$plugin_settings['review_template']:'singlecolor'; 
				$total_review_count = $product->get_review_count();
				$rating_count = $product->get_rating_count();
				$average      = $product->get_average_rating();
				
				$html='';
				if($rating_count){ 

					$average_percentage  = $average*20;
					$complete_number= floor($average);
					$html.='<div class="wcrrp_product_review_wrapper '.$selected_tempalte.' ">
								<h1>'.esc_html__('Reviews & Ratings','wp-rate-and-review').'</h1>
									<div class="wcrr_average_review_rating">';

									if(($selected_tempalte=='multicolor_circle')){

											$totalWidth = 284;
											$new_width = ($average_percentage / 100) * $totalWidth;
										$html.='<div class="star_rating_point">
								            <span>'.$average.'</span>
								            <svg viewBox="0 0 100 100">
								                <circle cx="50" cy="50" r="45" id="gray"></circle>
								                <circle cx="50" cy="50" r="45" id="circle_fill" class="c_fill" style="stroke-dasharray: '.$new_width.', 284;"></circle>
								            </svg>
								        </div>

								        <div class="prd_ratings"><span class="star"><span style="width:'.$average_percentage.'px"></span></span></div></div>';

									}else{


										$html.='<div class="wcrr_total_avrage_rating">
											<span>'.$average.'</span>
											<span class="wcrr_average_star">
												<strong class=wcrr_av_score'.$selected_tempalte.' style="width:100%">1</strong>
											</span>
										</div>
										<div class="wcrr_rating_review_summary">
											<span>'.$rating_count.' Ratings</span>
											<span> & </span>
											<span>'.$total_review_count.' Reviews</span>
										</div>
									</div>';


									}





									$html.='<div class="wcrr_total_review_rating">';
									for ($i=5; $i >= 1; $i--) { 
										$no_of_ratings_for_star = $this->wcrr_get_number_ratings($i,$product_id);
										$html.='<div class="wcrr_rating_wrapper rating_number'.$i.'"><em>'.$i.' </em>';
										$html.='<div style="float:left;width:10%;display:inline-block;"><span class="wcrr_average_star"></span></div>';
										$width = ($no_of_ratings_for_star/$rating_count)*100;
											$html.='<div class="w3-light-grey">
											  <div class="w3-grey" style="width:'.$width.'%"></div>
											</div>';
										$html.='<span class="no_of_ratings_for_star">'.$no_of_ratings_for_star.'</span>';
										$html.='</div>';
									}
					$html.='</div></div>';
				}
				return $html;
		}
		
		function wcrr_enhance_review_rating($html){

				global $product,$post;

				$is_product_single = ($post->post_type =='product' && is_single()) ? true : false;

				if(!$is_product_single)
					return;

				echo do_shortcode('[wp_rate_review product_id="'.$post->ID.'"]');

		}

	}
	return new WCRR_Rate_Review();

}