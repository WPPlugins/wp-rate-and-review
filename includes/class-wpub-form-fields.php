<?php
/**
 *  Form Fields

 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if ( ! class_exists( 'WPUB_Form_Fields' ) ) {


	class WPUB_Form_Fields {
		
		// Form name
		public $form_name = null;
		// Form ID
		public $form_id = null;
		
		public $form_action = '';

		protected $form_method = 'post';		
		
		public function __construct($app_name) {

			$this->form_name = $app_name.'_save_form';
			$this->form_id = $app_name.'_save_form';

		}

		public function set_form_method( $method ) {
			$this->form_method = $method;
		}

		public function set_form_action( $action ) {
			$this->form_action = $action;
		}

		/**
		 * Form header getter.
		 *
		 * @return html Generate form header html.
		 */
		public function get_form_header() {
			$this->form_action = admin_url('admin-post.php');
			$form_header = '<form enctype="multipart/form-data" method="' . $this->form_method . '" action="' . esc_url( $this->form_action ) . '" ';			
			if ( isset( $this->form_name ) && ! empty( $this->form_name ) ) {
				$form_header .= ' name="' . esc_attr( $this->form_name ) . '" '; }
			if ( isset( $this->form_id ) && ! empty( $this->form_id ) ) {
				$form_header .= ' id="' . esc_attr( $this->form_id ) . '" '; }
			$form_header .= '>';
			return $form_header;

		}
		
		/**
		 * Form footer getter.
		 *
		 * @return html Generate form footer html.
		 */
		public function get_form_footer() {

			$form_footer ='<div class="submit-button-plugin"><input type="submit" name="submit" id="submit" class="button button-primary" value="Save Changes"></div>';
			$form_footer .= '</form>';
			return $form_footer;
		}
		public function render($fields_markup) {
			$form_output = '';
			$img_logo = WCRR_IMAGES .'rate-and-revie-pro.png';
			$genralsetting = WCRR_IMAGES .'genralsetting.png';
			$tabler_star_filled = WCRR_IMAGES .'tabler_star-filled.png';
			$f7_rectangle = WCRR_IMAGES .'f7_rectangle-grid-1x2-fill.png';
			$ant = WCRR_IMAGES .'ant-design_form-outlined.png';
			$mdi_filter = WCRR_IMAGES .'mdi_filter-outline.png';
			$carbon_tag = WCRR_IMAGES .'carbon_tag.png';
			$marketeq_cloud = WCRR_IMAGES .'marketeq_cloud.png';
			$tdesign_notification = WCRR_IMAGES .'tdesign_notification.png';

			if(empty($fields_markup)){
				$form_output = 'Please add form field first!';
				
			}?>
			<div class="wpic_plugin_setting">

					<div class="wpic_setting_container">
					 <div class ="main_class">
					 <div class="wphp-sec-container">
<nav class="nav-tab-wrapper woo-nav-tab-wrapper">

		<div class="wcrr-brand">
						<div class="wcrr-brand-icon">★</div>
						<div>
							<strong>Rate &amp; Review</strong>
							<span>FREE VERSION</span>
						</div>
					</div>
			<h3 class="wphp-setting-text">Settings</h3>

			<a href ="#" id="general" class="nav-tab "><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-grid h-4 w-4" aria-hidden="true"><rect width="7" height="7" x="3" y="3" rx="1"></rect><rect width="7" height="7" x="14" y="3" rx="1"></rect><rect width="7" height="7" x="14" y="14" rx="1"></rect><rect width="7" height="7" x="3" y="14" rx="1"></rect></svg>General Settings </a>
			<a href="https://kninfotech.in/product/wp-rate-and-review-pro/" target="_blank" id="review" class="nav-tab nav-tab-active"><img class="settings-img" src ="<?php echo $tabler_star_filled; ?>">Ratings Summary<span class="wphp-pro">Pro</span></a>
			<a href="https://kninfotech.in/product/wp-rate-and-review-pro/" target="_blank" id="reviewdesign" class="nav-tab "><img class="settings-img" src ="<?php echo $f7_rectangle; ?>">Review Layout<span class="wphp-pro">Pro</span></a>
			<a href="https://kninfotech.in/product/wp-rate-and-review-pro/" target="_blank" id="reviewform" class="nav-tab "><img class="settings-img" src ="<?php echo $ant; ?>">Review Form<span class="wphp-pro">Pro</span></a>
			<a href="https://kninfotech.in/product/wp-rate-and-review-pro/" target="_blank" id="ratingfilter" class="nav-tab "><img class="settings-img" src ="<?php echo $mdi_filter; ?>">Rating Filters<span class="wphp-pro">Pro</span></a>
			<a href="https://kninfotech.in/product/wp-rate-and-review-pro/" target="_blank" id="ratingsmeta" class="nav-tab "><img class="settings-img" src ="<?php echo $carbon_tag; ?>">Ratings Meta<span class="wphp-pro">Pro</span></a>
			<a href="https://kninfotech.in/product/wp-rate-and-review-pro/" target="_blank" id="ratingsmeta" class="nav-tab "><img class="settings-img" src ="<?php echo $carbon_tag; ?>">Emoji Review<span class="wphp-pro">Pro</span></a>			
			<a href="https://kninfotech.in/product/wp-rate-and-review-pro/" target="_blank" id="customfield" class="nav-tab "><img class="settings-img" src ="<?php echo $marketeq_cloud; ?>">Custom Field<span class="wphp-pro">Pro</span></a>
			<a href="https://kninfotech.in/product/wp-rate-and-review-pro/" target="_blank" id="reminder" class="nav-tab "><img class="settings-img" src ="<?php echo $tdesign_notification; ?>">Review Notification<span class="wphp-pro">Pro</span></a>	
			<a href="https://kninfotech.in/product/wp-rate-and-review-pro/" target="_blank" id="reminder" class="nav-tab "><img class="settings-img" src ="<?php echo $tdesign_notification; ?>">Multiple Language Support<span class="wphp-pro">Pro</span></a>	
			<a href="https://kninfotech.in/product/wp-rate-and-review-pro/" target="_blank" id="reminder" class="nav-tab "><img class="settings-img" src ="<?php echo $tdesign_notification; ?>">Elementor Widget Integration<span class="wphp-pro">Pro</span></a>	
			<a href="https://kninfotech.in/product/wp-rate-and-review-pro/" target="_blank" id="reminder" class="nav-tab "><img class="settings-img" src ="<?php echo $tdesign_notification; ?>">Divi Module Integration<span class="wphp-pro">Pro</span></a>	

			<div class ="wphp-cls-price-box">
					<h4>Unlock all features
</h4>
					<p>Get review forms, filters, and notifications with Pro.

</p>
<a href="https://rateandreviewpro.com/" target="_blank" rel="noopener noreferrer" class="wr-btn wr-btn-orange"><img draggable="false" role="img" class="emoji" alt="⚡" src="https://s.w.org/images/core/emoji/17.0.2/svg/26a1.svg"> Upgrade to Pro</a>
			</div>	
		</nav>
		<h1 class="screen-reader-text">Ratings Summary</h1>
		</div>
		
			<?php
			$form_header = $this->get_form_header();
			$form_html = $form_header . $fields_markup . $this->get_form_footer();
			$form_output .= $form_html;
			$form_output = balanceTags( $form_output );
			echo $form_output;

			?>
				</div>
			</div>
			</div>
			<?php 
		}

		/**
		 * Output a text input box.
		 *
		 * @param array $field
		 */
		function wpub_wp_text_input( $field ) {
			

			
			$field['placeholder']   = isset( $field['placeholder'] ) ? $field['placeholder'] : '';
			$field['class']         = isset( $field['class'] ) ? $field['class'].' basic-text' : 'short basic-text';
			$field['style']         = isset( $field['style'] ) ? $field['style'] : '';
			$field['wrapper_class'] = isset( $field['wrapper_class'] ) ? $field['wrapper_class'] : '';
			$field['value']         = isset( $field['value'] ) ? $field['value'] : '';
			$field['name']          = isset( $field['name'] ) ? $field['name'] : $field['id'];
			$field['type']          = isset( $field['type'] ) ? $field['type'] : 'text';
			$field['desc_tip']      = isset( $field['desc_tip'] ) ? $field['desc_tip'] : false;

			$data_type              = empty( $field['data_type'] ) ? '' : $field['data_type'];

			switch ( $data_type ) {
				case 'url':
					$field['class'] .= ' wc_input_url';
					$field['value']  = esc_url( $field['value'] );
					break;

				default:
					break;
			}

			// Custom attribute handling
			$custom_attributes = array();

			if ( ! empty( $field['custom_attributes'] ) && is_array( $field['custom_attributes'] ) ) {

				foreach ( $field['custom_attributes'] as $attribute => $value ) {
					$custom_attributes[] = esc_attr( $attribute ) . '="' . esc_attr( $value ) . '"';
				}
			}

			$field['class'] = isset($field['is_color']) ? $field['class'].' wpic-color' :$field['class'];



			$form_element = '<div class="wpic-group ' . ( $field['id'] ) . '_field ' . ( $field['wrapper_class'] ) . '">';
			$form_element .= '<div class="wpic-row">';
			$form_element .= '<div class="wpic-cd-4">
								<div class="wpic-label">';
			$form_element .=  '<label for="'.esc_attr($field['name']).'">' . ( $field['label'] ) . '</label>';
			$form_element .= '</div></div>';

			$form_element .= '<div class="wpic-cd-6">';

			$form_element .= '<input type="' . esc_attr( $field['type'] ) . '" class="' . esc_attr( $field['class'] ) . '" style="' . esc_attr( $field['style'] ) . '" name="' . esc_attr( $field['name'] ) . '" id="' . esc_attr( $field['id'] ) . '" value="' . esc_attr( $field['value'] ) . '" placeholder="' . esc_attr( $field['placeholder'] ) . '" ' . implode( ' ', $custom_attributes ) . ' /> ';
			
			$form_element .= '</div>';
			if ( ! empty( $field['description'] ) && false !== $field['desc_tip'] ) {
				$form_element .= '<span class="description">' . ( $field['description'] ) . '</span>';
			}
			$form_element .= '</div>';// End of row
			$form_element .= '</div>'; // end of group

			return $form_element;
		}

		/**
		 * Output a hidden input box.
		 *
		 * @param array $field
		 */
		function wpub_wp_hidden_input( $field ) {
			
			$field['value'] = isset( $field['value'] ) ? $field['value'] : '';
			$field['class'] = isset( $field['class'] ) ? $field['class'] : '';
			$field['id'] = isset( $field['id'] ) ? $field['id'] : '';

			return '<input type="hidden" class="' . esc_attr( $field['class'] ) . '" name="' . esc_attr( $field['name'] ) . '" id="' . esc_attr( $field['id'] ) . '" value="' . esc_attr( $field['value'] ) . '" /> ';
		}

		/**
		 * Output a textarea input box.
		 *
		 * @param array $field
		 */
		function wpub_wp_textarea_input( $field ) {
			

			
			$field['placeholder']   = isset( $field['placeholder'] ) ? $field['placeholder'] : '';
			$field['class']         = isset( $field['class'] ) ? $field['class'] : 'short';
			$field['style']         = isset( $field['style'] ) ? $field['style'] : '';
			$field['wrapper_class'] = isset( $field['wrapper_class'] ) ? $field['wrapper_class'] : '';
			$field['value']         = isset( $field['value'] ) ? $field['value'] : '';
			$field['desc_tip']      = isset( $field['desc_tip'] ) ? $field['desc_tip'] : false;
			$field['name']          = isset( $field['name'] ) ? $field['name'] : $field['id'];
			$field['rows']          = isset( $field['rows'] ) ? $field['rows'] : 2;
			$field['cols']          = isset( $field['cols'] ) ? $field['cols'] : 20;

			$hide_form_field = 	 ( $field['show'] ) ? '' : 'hide';


			// Custom attribute handling
			$custom_attributes = array();

			if ( ! empty( $field['custom_attributes'] ) && is_array( $field['custom_attributes'] ) ) {

				foreach ( $field['custom_attributes'] as $attribute => $value ) {
					$custom_attributes[] = esc_attr( $attribute ) . '="' . esc_attr( $value ) . '"';
				}
			}

			$element = '';

			$element = ' <div class="wpic-group form-field '. esc_attr( $field['wrapper_class'] ) . ' '.esc_attr( $hide_form_field ).'" id="'. esc_attr( $field['id'] ) .'">';

			$element .= '<div class="wpic-row">';
			$element .= '<div class="wpic-cd-4">
								<div class="wpic-label">
				<label for="' . esc_attr( $field['id'] ) . '">' . wp_kses_post( $field['label'] ) . '</label>';

			$element .= '</div></div>';

			$element .= '<div class="wpic-cd-6">';
			$element .=  '<textarea class="' . esc_attr( $field['class'] ) . '" style="' . esc_attr( $field['style'] ) . '"  name="' . esc_attr( $field['name'] ) . '" id="' . esc_attr( $field['id'] ) . '" placeholder="' . esc_attr( $field['placeholder'] ) . '" rows="' . esc_attr( $field['rows'] ) . '" cols="' . esc_attr( $field['cols'] ) . '" ' . implode( ' ', $custom_attributes ) . '>' . esc_textarea( $field['value'] ) . '</textarea> ';
			$element .= '';

			if ( ! empty( $field['description'] ) && false === $field['desc_tip'] ) {
				$element .=  '<span class="description">' . wp_kses_post( $field['description'] ) . '</span>';
			}
			$element .= '</div></div>';// End of row
			$element .=  '</div>';
			return $element;
		}

		/**
		 * Output a checkbox input box.
		 *
		 * @param array $field
		 */
		function wpub_wp_checkbox( $field ) {
			

			
			$field['class']         = isset( $field['class'] ) ? $field['class'] : 'checkbox';
			$field['style']         = isset( $field['style'] ) ? $field['style'] : '';
			$field['wrapper_class'] = isset( $field['wrapper_class'] ) ? $field['wrapper_class'] : '';
			$field['value']         = isset( $field['value'] ) ? $field['value'] : '';
			$field['cbvalue']       = isset( $field['cbvalue'] ) ? $field['cbvalue'] : 'yes';
			$field['name']          = isset( $field['name'] ) ? $field['name'] : $field['id'];
			$field['desc_tip']      = isset( $field['desc_tip'] ) ? $field['desc_tip'] : false;
			$field['id']          = isset( $field['id'] ) ? $field['id'] : '';
			// Custom attribute handling
			$custom_attributes = array();

			if ( ! empty( $field['custom_attributes'] ) && is_array( $field['custom_attributes'] ) ) {

				foreach ( $field['custom_attributes'] as $attribute => $value ) {
					$custom_attributes[] = esc_attr( $attribute ) . '="' . esc_attr( $value ) . '"';
				}
			}

			$element = '';

			$element .=  '<div  class="wpic-group ' . esc_attr( $field['id'] ) . '_field ' . esc_attr( $field['wrapper_class'] ) . '">';
			$element .= '<div class="wpic-row">';
			$element .= '<div class="wpic-cd-4">
								<div class="wpic-label">';
			$element .=  '<label for="' . esc_attr( $field['id'] ) . '">' . wp_kses_post( $field['label'] ) . '</label>';
			$element .= '</div></div>';
			$element .= '<div class="wpic-cd-6">
				<div class="wpic_checkout_container">';

			$element .= '<input type="checkbox" class="' . esc_attr( $field['class'] ) . '" style="' . esc_attr( $field['style'] ) . '" name="' . esc_attr( $field['name'] ) . '" id="' . esc_attr( $field['id'] ) . '" value="' . esc_attr( $field['cbvalue'] ) . '" ' . checked( $field['value'], $field['cbvalue'], false ) . '  ' . implode( ' ', $custom_attributes ) . '/> 
			<span class="wpic_checkmark"></span>';
			$element .= '</div>';

			if ( ! empty( $field['description'] ) && false === $field['desc_tip'] ) {
				$element .= '<span class="description">' . wp_kses_post( $field['description'] ) . '</span>';
			}

			$element .= '</div>';
			$element .= '</div>';
			$element .= '</div>';
			return $element;
		}

		function wpub_implode_html_attributes( $raw_attributes ) {
			$attributes = array();
			foreach ( $raw_attributes as $name => $value ) {
				$attributes[] = esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
			}
			return implode( ' ', $attributes );
		}

		/**
		 * outpur separator with heading
		 */
		function wpub_wp_group($field){

			$field['class']         = isset( $field['class'] ) ? $field['class'] : 'short';
			$field['wrapper_class'] = isset( $field['wrapper_class'] ) ? $field['wrapper_class'] : '';
			$field['label']          = isset( $field['label'] ) ? $field['label'] : '';
			$element = '';

			$element .= '
			<div class="wpic-group wpic-setting-separator">
				<div class="wpic-row"> 
					<div class="wpic-cd-12 jkdfklj">
						<h3 class="wpic-black-white">'.$field['label'].'</h3>
					</div>
				</div>
			</div>';

			return $element;
		}

		/**
		 * output html content
		 */
		function wpub_wp_html($field){

			$field['class']         = isset( $field['class'] ) ? $field['class'] : 'short';
			$field['wrapper_class'] = isset( $field['wrapper_class'] ) ? $field['wrapper_class'] : '';
			$field['label']          = isset( $field['label'] ) ? $field['label'] : '';
			$field['is_full_width']          = isset( $field['is_full_width'] ) ? $field['is_full_width'] : false;
			$field['html']          = isset( $field['html'] ) ? $field['html'] : '';

			if(empty($field['html']))
				return;
				
			$element = '';

			$element .= '<div class="wpic-group">
				<div class="wpic-row"> ';
			if($field['is_full_width']){

				$element .= '<div class="wpic-cd-12">
								'.$field['html'].'
					</div>';

			}else{
				$element .= '<div class="wpic-cd-12">
						<h3 class="wpic-black-white">'.$field['label'].'</h3>
					</div>';

			}

				$element .= '</div>
			</div>';

			return $element;
		}

		/**
		 * Output a select input box.
		 *
		 * @param array $field Data about the field to render.
		 */
		function wpub_wp_select( $field ) {
			
			$field['value']         = isset( $field['value'] ) ? $field['value'] : '';
			$field     = wp_parse_args(
				$field, array(
					'class'             => 'select short',
					'style'             => '',
					'wrapper_class'     => '',
					'value'             => $field['value'],
					'name'              => $field['id'],
					'desc_tip'          => false,
					'custom_attributes' => array(),
				)
			);

			$wrapper_attributes = array(
				'class' => $field['wrapper_class'] . " form-field {$field['id']}_field",
			);


			$field_attributes          = (array) $field['custom_attributes'];
			$field_attributes['style'] = $field['style'];
			$field_attributes['id']    = $field['id'];
			$field_attributes['name']  = $field['name'];
			$field_attributes['class'] = $field['class'];
			if($field['is_select2']){

			}
			$field_attributes['class'] = ($field['is_select2']) ? $field_attributes['class'].' wpic_select2' :$field['class'];

			$tooltip     = ! empty( $field['description'] ) && false !== $field['desc_tip'] ? $field['description'] : '';
			$description = ! empty( $field['description'] ) && false === $field['desc_tip'] ? $field['description'] : '';
			

			$element = '';

			$element .=  '<div  class="wpic-group ' . esc_attr( $field['id'] ) . '_field ' . esc_attr( $field['wrapper_class'] ) . '" '.$this->wpub_implode_html_attributes( $wrapper_attributes ).'  >';
			$element .= '<div class="wpic-row">';
			$element .= '<div class="wpic-cd-4"><div class="wpic-label">';
			$element .=  '<label for="' . esc_attr( $field['id'] ) . '" >' . wp_kses_post( $field['label'] ) . '</label>';
			$element .= '</div></div>';
			$element .= '<div class="wpic-cd-6">';
			$element .= '<select '.$this->wpub_implode_html_attributes( $field_attributes ).'>';		
			foreach ( $field['options'] as $key => $value ) {
				$element .= '<option value="' . esc_attr( $key ) . '"' . wc_selected( $key, $field['value'] ) . '>' . esc_html( $value ) . '</option>';
			}
			$element .= '</select>';
			if ( $description ) : 
				$element .= '<span class="description">'.wp_kses_post( $description ).'</span>';
			endif; 
			$element .= ' </div>';
			$element .= '</div>';
			$element .= '</div>';
			return $element;

		}

	/**
	 * Output a radio input box.
	 *
	 * @param array $field
	 */
	function wpub_wp_radio( $field ) {
		

		
		$field['class']         = isset( $field['class'] ) ? $field['class'] : 'select short';
		$field['style']         = isset( $field['style'] ) ? $field['style'] : '';
		$field['wrapper_class'] = isset( $field['wrapper_class'] ) ? $field['wrapper_class'] : '';
		$field['value']         = isset( $field['value'] ) ? $field['value'] : '';
		$field['name']          = isset( $field['name'] ) ? $field['name'] : $field['id'];
		$field['desc_tip']      = isset( $field['desc_tip'] ) ? $field['desc_tip'] : false;
		



		$elements = '<div  class="wpic-group'. esc_attr( $field['wrapper_class'] ) . '" id="'.esc_attr( $field['id'] ) .'">
		<div class="wpic-row">
		<div class="wpic-cd-4"><div class="wpic-label"><label for="' . esc_attr( $field['id'] ) . '">' . wp_kses_post( $field['label'] ) . '</label></div></div>';



			$elements .=  '<div class="wpic-cd-6"><ul class="wc-radios">';

			foreach ( $field['options'] as $key => $value ) {

				$elements .=  '<li><label><input
						name="' . esc_attr( $field['name'] ) . '"
						value="' . esc_attr( $key ) . '"
						type="radio"
						class="' . esc_attr( $field['class'] ) . '"
						style="' . esc_attr( $field['style'] ) . '"
						' . checked( esc_attr( $field['value'] ), esc_attr( $key ), false ) . '
						/> ' . esc_html( $value['label'] ) . '</label>
				</li>';
			}
			$elements .=  '</ul>';

			if ( ! empty( $field['description'] ) && false === $field['desc_tip'] ) {
				$elements .=  '<span class="description">' . wp_kses_post( $field['description'] ) . '</span>';
			}

			$elements .=  '
			</div>
			</div>
			</div>';
			return $elements;
		}

	
		
	}
}










