<?php
/**
 * Plugin Name: WP Rate And Review
 * Description: A WooCommerce Add-on which provides complete feature to show your rating and review with progressbar.
 * Version: 1.0.3
 * Author: K.Kumar
 * Author URI: https://profiles.wordpress.org/krishna121/
 * Text Domain: wp-rate-and-review-products
 * @package wp-rate-and-review-products
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! class_exists('WCRR_Rate_Review') ) {
	
	class WCRR_Rate_Review{

		public $result = array();

		function __construct(){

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
				<p><?php esc_html_e( 'WooCommerce is required for WP Rate and Review  plugin. Please install and configure woocommerce first.', 'wp-rate-and-review-products' ); ?></p>
				</div>
			<?php
		}

		function wcrr_setup_plugin(){

			if(is_admin()){
				$this->wcrr_backend_hook();
			}else{
				$this->wcrr_frontend_hook();
			}
			
		}

		function wcrr_frontend_hook(){
			add_filter( 'comments_template', array( $this, 'wcrr_enhance_review_rating' ) );
		    add_action( 'wp_enqueue_scripts', array($this,'wcrr_theme_name_scripts' ));
		    add_shortcode('wp_rate_review', array($this,'wcrr_review_markup_via_shortcode'));
		}

		function wcrr_backend_hook(){
			add_action( 'admin_menu', array($this,'wcrr_plugin_menu' ));
		    add_action( 'admin_enqueue_scripts', array($this,'wcrr_enqueue_admin_script' ));
		    add_action( 'admin_init', array($this,'wcrr_plugin_settings' ));
		}

		function wcrr_theme_name_scripts(){

			wp_enqueue_style( 'wpic-wcprogressbar-css', plugin_dir_url( __FILE__ ).'assets/css/wphp-progressbar.css');
			$plugin_settings = maybe_unserialize(get_option('wcr_options_group'));
	    	$wp_pbar_bg_color = (!empty($plugin_settings['wp_pbar_bg_color'])) ?$plugin_settings['wp_pbar_bg_color']:''; 
	    	$wp_pbar_fill_color = (!empty($plugin_settings['wp_pbar_fill_color'])) ?$plugin_settings['wp_pbar_fill_color']:'';
			$custom_css = "
                .w3-light-grey{background-color: {$wp_pbar_bg_color} !important;}
				.w3-grey{background-color: {$wp_pbar_fill_color} !important;}";
        	wp_add_inline_style( 'wpic-wcprogressbar-css', $custom_css );
		}

		function wcrr_plugin_menu(){

			add_menu_page( 
				__('WP Rate And Review ', 'wp-rate-and-review-products' ),
				__('WP Rate And Review','wp-rate-and-review-products'),
				'manage_options',
				'wp_rate_overview',
				array($this,'wcrr_plugin_overview'),
	      		'dashicons-welcome-widgets-menus');


			add_submenu_page( 'wp_rate_overview',
			 __('Settings','wp-rate-and-review-products'), 
			 __('Settings','wp-rate-and-review-products'),
	    	'manage_options',
	    	'wcr_rate_review_settings',
	    	array($this,'wcrr_setting_page'));
		}

		function wcrr_plugin_settings(){

		   $settings = array();
		   register_setting( 'wcr_options_group','wcr_options_group');
		   if(isset($_POST) && isset($_POST['setting-name']) && ( sanitize_text_field( wp_unslash($_POST['setting-name']))=="Save")  ){
		   	
		   	if ( isset( $_POST['wcr_nonce'] ) ) {
				$nonce = sanitize_text_field( wp_unslash( $_POST['wcr_nonce'] ) );
			}
	  		$checknonce = wp_verify_nonce($nonce,'wcr');
	  		if($checknonce){
	  			$error=false;
	  			if(!$error){ 

	  				$settings['wp_enable_rate_review'] = (!empty( $_POST['wp_enable_rate_review'])) ? sanitize_text_field( wp_unslash( $_POST['wp_enable_rate_review'] ) ) : '';
	  				$settings['wp_enable_number_rating'] = (!empty( $_POST['wp_enable_number_rating'])) ? sanitize_text_field( wp_unslash( $_POST['wp_enable_number_rating'] ) ) : '';
	  				$settings['wp_enable_progress_bar'] = (!empty( $_POST['wp_enable_progress_bar'])) ? sanitize_text_field( wp_unslash( $_POST['wp_enable_progress_bar'] ) ) : '';

	  				$settings['wphp_exclude_products'] = (!empty($_POST['wphp_exclude_products'])) ? (array)$_POST['wphp_exclude_products'] :array();


	  				$settings['wp_pbar_bg_color'] = (!empty($_POST['wp_pbar_bg_color'])) ? sanitize_text_field( wp_unslash( $_POST['wp_pbar_bg_color'] ) ) : '';  
	  				$settings['wp_pbar_fill_color'] = (!empty($_POST['wp_pbar_fill_color'])) ? sanitize_text_field( wp_unslash( $_POST['wp_pbar_fill_color'] ) ) : '';  
	  				update_option('wcr_options_group',$settings);
	  				$this->result['success'] = esc_html__('Settings Saved Successfully.','wp-rate-and-review-products');
	  			}
	  		}
		   }
		}

	   function wcrr_enqueue_admin_script($hook){

	   	 if($hook=='toplevel_page_wp_rate_overview' || $hook=='wp-rate-and-review_page_wcr_rate_review_settings'){

	   			wp_enqueue_style( 'wp-color-picker' ); 
	   			wp_enqueue_scripts( 'wp-color-picker' ); 
				wp_enqueue_style( 'wpic-admin-css', plugin_dir_url( __FILE__ ).'/assets/css/wpic-admin.css');
				wp_enqueue_style( 'select2-min-css', plugin_dir_url( __FILE__ ).'/assets/css/select2.min.css');
				wp_enqueue_script( 'select2-min-js', plugin_dir_url( __FILE__ ).'/assets/js/select2.min.js');
				wp_enqueue_script( 'wpic-admin-js', plugin_dir_url( __FILE__ ).'/assets/js/wpic-admin.js',array( 'wp-color-picker' ), false, true);

	   	 } 

		}

		function wcrr_plugin_overview(){
			ob_start();
			require_once(plugin_dir_path( __FILE__ )."/include/view/welcome.php");
			$welcome = ob_get_contents();
			ob_clean();
			echo $welcome;
		}


		function wcrr_setting_page(){

			$plugin_settings = maybe_unserialize(get_option('wcr_options_group'));
	    	if(!empty($this->result) && array_key_exists('error',$this->result) ){
	    			echo "<div class='error notice is-dismissible'><p><strong>".$this->result['error']."</strong></p><button type='button' class='notice-dismiss'><span class='screen-reader-text'>Dismiss this notice.</span></button></div>";

	    	}else if(!empty($this->result) &&  array_key_exists('success',$this->result)){
	    			echo "<div class='updated published'><p>".$this->result['success']."</p></div>";
	    	}

	    	$wp_enable_number_rating = (!empty($plugin_settings['wp_enable_number_rating'])) ?'checked':''; 
	    	$wp_enable_rate_review = (!empty($plugin_settings['wp_enable_rate_review'])) ?'checked':''; 
	    	$wp_enable_progress_bar = (!empty($plugin_settings['wp_enable_progress_bar'])) ?'checked':''; 
	    	$wp_pbar_bg_color = (!empty($plugin_settings['wp_pbar_bg_color'])) ?$plugin_settings['wp_pbar_bg_color']:''; 
	    	$wp_pbar_fill_color = (!empty($plugin_settings['wp_pbar_fill_color'])) ?$plugin_settings['wp_pbar_fill_color']:''; 

	    	ob_start(); ?>
			  <div class="wpic_plugin_setting">
			  		<div class="wpic_setting_container">
				    	<h2 class="wpic-plugin-header"> <?php echo esc_html__('WP Rate And Review Settings','wp-rate-and-review-products'); ?> </h2>
					    <form method="post" action="" id="wcr_plugin_settting">
					    	
					    	<div class="wpic-group">
					    		<div class="wpic-row"> 
					    			<div class="wpic-cd-4">
							    		<div class="wpic-label">
							    			<label for="enable_disable"><?php echo esc_html__('Enable','wp-rate-and-review-products'); ?></label>
							    		</div>
							    	</div>
							    	<div class="wpic-cd-8">
						    			<div class="wpic_checkout_container">
										    <input type="checkbox" name="wp_enable_rate_review" class="wpic-form-control " <?php echo $wp_enable_rate_review; ?>   >
										    <span class="wpic_checkmark"></span>
										</div>
							    	</div>
					    		</div>
					    	</div>	


					    	<div class="wpic-group">
					    		<div class="wpic-row"> 
					    			<div class="wpic-cd-4">
							    		<div class="wpic-label">
							    			<label for="enable_disable"><?php echo esc_html__('Show Number of Ratings','wp-rate-and-review-products'); ?></label>
							    		</div>
							    	</div>
							    	<div class="wpic-cd-8">
						    			<div class="wpic_checkout_container">
										    <input type="checkbox" name="wp_enable_number_rating" class="wpic-form-control" <?php echo $wp_enable_number_rating; ?>>
										    <span class="wpic_checkmark"></span>
										</div>
							    	</div>
					    		</div>
					    	</div>

					    	<div class="wpic-group">
					    		<div class="wpic-row"> 
					    			<div class="wpic-cd-4">
							    		<div class="wpic-label">
							    			<label for="enable_disable"><?php echo esc_html__('Show Progress Bar ','wp-rate-and-review-products'); ?></label>
							    		</div>
							    	</div>
							    	<div class="wpic-cd-8">
						    			<div class="wpic_checkout_container">
										    <input type="checkbox" name="wp_enable_progress_bar" class="wpic-form-control" <?php echo $wp_enable_progress_bar; ?>    >
										    <span class="wpic_checkmark"></span>
										</div>
							    	</div>
					    		</div>
					    	</div>	


					    	<div class="wpic-group">
					    		<div class="wpic-row"> 
					    			<div class="wpic-cd-4">
							    		<div class="wpic-label">
							    			<label for="enable_disable"><?php echo esc_html__('Progress Bar Background Color ','wp-rate-and-review-products'); ?></label>
							    		</div>
							    	</div>
							    	<div class="wpic-cd-8">
						    			<div class="wpic_color_container">
										    <input type="color" name="wp_pbar_bg_color" class="wpic-form-control wpic-color" value="<?php echo $wp_pbar_bg_color; ?>"    >
										</div>
							    	</div>
					    		</div>
					    	</div>	


					    	<div class="wpic-group">
					    		<div class="wpic-row"> 
					    			<div class="wpic-cd-4">
							    		<div class="wpic-label">
							    			<label for="enable_disable"><?php echo esc_html__('Progress Bar Fill Color ','wp-rate-and-review-products'); ?></label>
							    		</div>
							    	</div>
							    	<div class="wpic-cd-8">
						    			<div class="wpic_color_container">
										    <input type="color" name="wp_pbar_fill_color" class="wpic-form-control wpic-color" value="<?php echo $wp_pbar_fill_color; ?>"    >
										</div>
							    	</div>
					    		</div>
					    	</div>	

					    	<div class="wpic-group">
					    		<div class="wpic-row"> 
					    			<div class="wpic-cd-4">
							    		<div class="wpic-label">
							    			<label><?php echo esc_html__('Exclude Products to show summary','wp-rate-and-review-products'); ?> </label>
							    		</div>
							    	</div>
							    	<div class="wpic-cd-4">
							    		<select name="wphp_exclude_products[]" class="wpic_select2 wpic-form-control" multiple="multiple">
							    		<?php 
							    		$next_args = array(
								                'post_type' => 'product',
								                'post_status' => 'publish',
								                'posts_per_page'=>-1,
								                'order'=>'DESC',
								                'orderby'=>'ID',
								                );
										$next_the_query = new WP_Query( $next_args );
										if ( $next_the_query->have_posts() ) {
										    while ( $next_the_query->have_posts() ) {
										        $next_the_query->the_post();
										        $id =  $next_the_query->post->ID;
										        $title = get_the_title($id);
										        $title = substr($title, 0, 40);
										        $selected = (in_array($id, $plugin_settings['wphp_exclude_products']))?'selected': ''; ?>
										        <option <?php echo $selected; ?> value="<?php echo $id; ?>"><?php echo $title; ?></option>
										        <?php
										    }
										}
										wp_reset_postdata(); ?> 
							    		</select>
							    	</div>
					    		</div>
				    	</div>


							<input type="hidden" name="wcr_nonce" value="<?php echo wp_create_nonce("wcr"); ?>"/>
							<input type="submit" name="setting-name" class="button button-primary button-large" value="Save" />
					    </form>
					</div>
			  </div>
			<?php
			$plugin_setting_markup = ob_get_contents();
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
				$wp_enable_progress_bar = (!empty($plugin_settings['wp_enable_progress_bar'])) ? true:false; 
		    	$wp_enable_number_rating = (!empty($plugin_settings['wp_enable_number_rating'])) ? true:false; 

				if(empty($plugin_settings['wp_enable_rate_review']))
				 	return;

				if(!($wp_enable_progress_bar) && !($wp_enable_number_rating) )
		    		return;


			   if(!empty($plugin_settings['wphp_exclude_products']) && in_array($post->ID, $plugin_settings['wphp_exclude_products']))	
			   	  return;

			   	$product = new WC_Product($product_id);

		    	$wp_pbar_bg_color = (!empty($plugin_settings['wp_pbar_bg_color'])) ?$plugin_settings['wp_pbar_bg_color']:''; 
		    	$wp_pbar_fill_color = (!empty($plugin_settings['wp_pbar_fill_color'])) ?$plugin_settings['wp_pbar_fill_color']:''; 
		    	
				$total_review_count = $product->get_review_count();
				$rating_count = $product->get_rating_count();
				$average      = $product->get_average_rating();


				$html='';
				if($rating_count){ 
					$html.='<div class="wcrrp_product_review_wrapper">
								<h1>'.esc_html__('Ratings & Reviews','wp-rate-and-review-products').'</h1>
									<div class="wcrr_average_review_rating">
										<div>'.$average.'</div>
										<span>'.$rating_count.' Ratings</span>
										<span> & </span>
										<span>'.$total_review_count.' Reviews</span>
									</div>
									<div class="wcrr_total_review_rating">';
									for ($i=5; $i >= 1; $i--) { 
										$no_of_ratings_for_star = $this->wcrr_get_number_ratings($i,$product_id);
										$html.='<div class="wcrr_rating_wrapper"><em>'.$i.esc_html__(' *','wp-rate-and-review-products').' </em>';
										$width = ($no_of_ratings_for_star/$rating_count)*100;
										if($wp_enable_progress_bar){ 
											$html.='<div class="w3-light-grey">
											  <div class="w3-grey" style="width:'.$width.'%"></div>
											</div>';
										}
										if($wp_enable_number_rating){
											$html.='<span class="no_of_ratings_for_star">'.$no_of_ratings_for_star.'</span>';

										} 
										$html.='</div><br>';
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