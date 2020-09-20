<?php 
$plugin_settings = maybe_unserialize(get_option('wcr_options_group'));
$wp_enable_rate_review = (!empty($plugin_settings['wp_enable_rate_review'])) ?'checked':''; 
$wp_pbar_bg_color = (!empty($plugin_settings['wp_pbar_bg_color'])) ?$plugin_settings['wp_pbar_bg_color']:''; 
$wp_pbar_fill_color = (!empty($plugin_settings['wp_pbar_fill_color'])) ?$plugin_settings['wp_pbar_fill_color']:''; 
$wp_selected_template = (!empty($plugin_settings['review_template'])) ?$plugin_settings['review_template']:'singlecolor'; 
$wp_progress_bar_height = (!empty($plugin_settings['wp_progress_bar_height'])) ?$plugin_settings['wp_progress_bar_height']:5; 

?>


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
							    			<label for="enable_disable"><?php echo esc_html__('Choose Template','wp-rate-and-review-products'); ?></label>
							    		</div>
							    	</div>
							    	<div class="wpic-cd-6">
							    		<div class="wpic-template-items">
							    			<?php
							    			$images_path = WCRR_Path.'assets/images/';
							    			 ?>
							    			<div class="wpic-cd-4" data-tempname="singlecolor" >
							    				<img src="<?php echo $images_path;  ?>default2.jpg" >
							    				<span><?php echo esc_html__('Single Color','wp-rate-and-review-products');  ?></span>
							    			</div>
							    			<div class="wpic-cd-4" data-tempname="multicolor">
							    				<img src="<?php echo $images_path;  ?>multicolor21.jpg" >
							    				<span><?php echo esc_html__('Multi Color','wp-rate-and-review-products');    ?></span>
							    			</div>
							    			<div class="wpic-cd-4" data-tempname="multicolor_circle">
							    				<img src="<?php echo $images_path;  ?>multicolor_with_circle.jpg" >
							    				<span><?php echo esc_html__('Multi Color With Circle','wp-rate-and-review-products');    ?></span>
							    			</div>
							    			
							    		</div>
						    		</div>
					    		</div>
					    	</div>


					    	<div class="wpic-group">
					    		<div class="wpic-row"> 
					    			<div class="wpic-cd-4">
							    		<div class="wpic-label">
							    			<label for="enable_disable"><?php echo esc_html__('Progress Bar Height','wp-rate-and-review-products'); ?></label>
							    		</div>
							    	</div>
							    	<div class="wpic-cd-4">
										<input type="number" name="wp_progress_bar_height" class="wpic-form-control" value="<?php echo $wp_progress_bar_height; ?>">
										<span class="desc"><?php echo esc_html__('Please enter only number','wp-rate-and-review-products');    ?></span>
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

					    	<input type="hidden" name="review_template" value="<?php echo $wp_selected_template;  ?>" id="review_template">
							<input type="hidden" name="wcr_nonce" value="<?php echo wp_create_nonce("wcr"); ?>"/>
							<input type="submit" name="setting-name" class="button button-primary button-large" value="Save" />
					    </form>
					</div>
			  </div>