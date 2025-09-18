<?php

/*=======================================================
*    Register Custom Taxonomy
* =======================================================*/
if ( ! function_exists('ftagementor_custom_taxonomy') ) {
	function ftagementor_custom_taxonomy() {
global $hatech_config;

//Service taxonomy 
		$labels = array(
			'name'                       => _x( 'Categories', 'Taxonomy General Name', 'ftagementor' ),
			'singular_name'              => _x( 'Category', 'Taxonomy Singular Name', 'ftagementor' ),
			'menu_name'                  => __( 'Categories', 'ftagementor' ),
			'all_items'                  => __( 'All Items', 'ftagementor' ),
			'parent_item'                => __( 'Parent Item', 'ftagementor' ),
			'parent_item_colon'          => __( 'Parent Item:', 'ftagementor' ),
			'new_item_name'              => __( 'New Item Name', 'ftagementor' ),
			'add_new_item'               => __( 'Add New Item', 'ftagementor' ),
			'edit_item'                  => __( 'Edit Item', 'ftagementor' ),
			'update_item'                => __( 'Update Item', 'ftagementor' ),
			'view_item'                  => __( 'View Item', 'ftagementor' ),
			'separate_items_with_commas' => __( 'Separate items with commas', 'ftagementor' ),
			'add_or_remove_items'        => __( 'Add or remove items', 'ftagementor' ),
			'choose_from_most_used'      => __( 'Choose from the most used', 'ftagementor' ),
			'popular_items'              => __( 'Popular Items', 'ftagementor' ),
			'search_items'               => __( 'Search Items', 'ftagementor' ),
			'not_found'                  => __( 'Not Found', 'ftagementor' ),
			'no_terms'                   => __( 'No items', 'ftagementor' ),
			'items_list'                 => __( 'Items list', 'ftagementor' ),
			'items_list_navigation'      => __( 'Items list navigation', 'ftagementor' ),
		);
		$args = array(
			'labels'                     => $labels,
			'hierarchical'               => true,
			'public'                     => true,
			'show_ui'                    => true,
			'show_admin_column'          => true,
			'show_in_nav_menus'          => true,
			'show_tagcloud'              => true,
		);
		register_taxonomy( 'service_cat', array( 'services' ), $args );

//Gallery taxonomy 
		$labels = array(
			'name'                       => _x( 'Categories', 'Taxonomy General Name', 'ftagementor' ),
			'singular_name'              => _x( 'Category', 'Taxonomy Singular Name', 'ftagementor' ),
			'menu_name'                  => __( 'Categories', 'ftagementor' ),
			'all_items'                  => __( 'All Items', 'ftagementor' ),
			'parent_item'                => __( 'Parent Item', 'ftagementor' ),
			'parent_item_colon'          => __( 'Parent Item:', 'ftagementor' ),
			'new_item_name'              => __( 'New Item Name', 'ftagementor' ),
			'add_new_item'               => __( 'Add New Item', 'ftagementor' ),
			'edit_item'                  => __( 'Edit Item', 'ftagementor' ),
			'update_item'                => __( 'Update Item', 'ftagementor' ),
			'view_item'                  => __( 'View Item', 'ftagementor' ),
			'separate_items_with_commas' => __( 'Separate items with commas', 'ftagementor' ),
			'add_or_remove_items'        => __( 'Add or remove items', 'ftagementor' ),
			'choose_from_most_used'      => __( 'Choose from the most used', 'ftagementor' ),
			'popular_items'              => __( 'Popular Items', 'ftagementor' ),
			'search_items'               => __( 'Search Items', 'ftagementor' ),
			'not_found'                  => __( 'Not Found', 'ftagementor' ),
			'no_terms'                   => __( 'No items', 'ftagementor' ),
			'items_list'                 => __( 'Items list', 'ftagementor' ),
			'items_list_navigation'      => __( 'Items list navigation', 'ftagementor' ),
		);
		$args = array(
			'labels'                     => $labels,
			'hierarchical'               => true,
			'public'                     => true,
			'show_ui'                    => true,
			'show_admin_column'          => true,
			'show_in_nav_menus'          => true,
			'show_tagcloud'              => true,
		);
		register_taxonomy( 'gallery_cat', array( 'gallery' ), $args );

//Portfolio taxonomy 
		$labels = array(
			'name'                       => _x( 'Categories', 'Taxonomy General Name', 'ftagementor' ),
			'singular_name'              => _x( 'Category', 'Taxonomy Singular Name', 'ftagementor' ),
			'menu_name'                  => __( 'Categories', 'ftagementor' ),
			'all_items'                  => __( 'All Items', 'ftagementor' ),
			'parent_item'                => __( 'Parent Item', 'ftagementor' ),
			'parent_item_colon'          => __( 'Parent Item:', 'ftagementor' ),
			'new_item_name'              => __( 'New Item Name', 'ftagementor' ),
			'add_new_item'               => __( 'Add New Item', 'ftagementor' ),
			'edit_item'                  => __( 'Edit Item', 'ftagementor' ),
			'update_item'                => __( 'Update Item', 'ftagementor' ),
			'view_item'                  => __( 'View Item', 'ftagementor' ),
			'separate_items_with_commas' => __( 'Separate items with commas', 'ftagementor' ),
			'add_or_remove_items'        => __( 'Add or remove items', 'ftagementor' ),
			'choose_from_most_used'      => __( 'Choose from the most used', 'ftagementor' ),
			'popular_items'              => __( 'Popular Items', 'ftagementor' ),
			'search_items'               => __( 'Search Items', 'ftagementor' ),
			'not_found'                  => __( 'Not Found', 'ftagementor' ),
			'no_terms'                   => __( 'No items', 'ftagementor' ),
			'items_list'                 => __( 'Items list', 'ftagementor' ),
			'items_list_navigation'      => __( 'Items list navigation', 'ftagementor' ),
		);

		$permalinks = get_option('hastech_permalink_settings');
    	if(!$permalinks) $permalinks = array();
		$permalinks['ftagem_portfolio_taxonomy_base'] = empty($permalinks['ftagem_portfolio_taxonomy_base']) ? __('ftagem_portfolio_cat', 'text_domain') : $permalinks['portfolio_taxonomy_base'];





		
		$args = array(
			'labels'                     => $labels,
			'hierarchical'               => true,
			'public'                     => true,
			'show_ui'                    => true,
			'show_admin_column'          => true,
			'show_in_nav_menus'          => true,
			'show_tagcloud'              => true,
			"query_var" 				 => true,
			"rewrite" 					 => array('slug'=>_x($permalinks['ftagem_portfolio_taxonomy_base'],'URL slug','text_domain'), 'with_front'=>true),
		);
		$hatech_config['custom_taxonomy']['ftagem_portfolio']['ftagem_portfolio_cat']['args'] = $args;
		register_taxonomy( 'ftagem_portfolio_cat', array( 'ftagem_portfolio' ), $args );


        // taxonomy team    
		$labels = array(
			'name' => _x('Team Categories', 'ftagementor'),
			'singular_name' => _x('Team Category', 'ftagementor'),
			'search_items' => esc_html__('Search Category'),
			'all_items' => esc_html__('All Category'),
			'parent_item' => esc_html__('Parent Category'),
			'parent_item_colon' => esc_html__('Parent Category:'),
			'edit_item' => esc_html__('Edit Category'),
			'update_item' => esc_html__('Update Category'),
			'add_new_item' => esc_html__('Add New Category'),
			'new_item_name' => esc_html__('New Category Name'),
			'menu_name' => esc_html__('Team Category')
			);
		$args   = array(
			'hierarchical' => true,
			'labels' => $labels,
			'show_ui' => true,
			'show_admin_column' => true,
			'query_var' => true,
			'rewrite' => array(
				'slug' => 'team_cat'
				)
			);
        // Taxonomy Team
		register_taxonomy('team_cat', 'teams', $args);

	}
	add_action( 'init', 'ftagementor_custom_taxonomy');
}








/*=======================================================
*    permalink setting.
* =======================================================*/
if(!function_exists('hastech_permalink_settings_init'))
{
	function hastech_permalink_settings_init()
	{
		global $hatech_config;
		if(!empty($hatech_config['custom_post']))
		{
			foreach($hatech_config['custom_post'] as $cpt => $cpt_args)
			{
			    add_settings_section('hastech_permalink',  __('Portfolio Permalink Settings', 'text_domain'), 'hastech_permalink_settings', 'permalink');
			}
		}
	}
	add_action('admin_init', 'hastech_permalink_settings_init');
}
 
 
if(!function_exists('hastech_permalink_settings'))
{
	function hastech_permalink_settings()
	{
		global $hatech_config;
		if(!empty($hatech_config['custom_post']))
		{
			foreach($hatech_config['custom_post'] as $cpt => $cpt_args)
			{			
				echo wpautop(__('These settings change the permalinks used for the', 'text_domain') . ' ' . strtolower($cpt_args['args']['labels']['name']) . __('.', 'text_domain'));

				$permalinks = get_option('hastech_permalink_settings');
				if(!$permalinks) $permalinks = array();

				$permalinks[$cpt.'_permalink_base'] = empty($permalinks[$cpt.'_permalink_base']) ? $cpt_args['args']['rewrite']['slug'] : $permalinks[$cpt.'_permalink_base'];

				if(!empty($hatech_config['custom_taxonomy'][$cpt]))
				{
					foreach($hatech_config['custom_taxonomy'][$cpt] as $tax => $tax_args)
					{
						$permalinks[$tax.'_taxonomy_base'] = empty($permalinks[$tax.'_taxonomy_base']) ? $tax_args['args']['rewrite']['slug'] : $permalinks[$tax.'_taxonomy_base'];
					}
				}
				?>

				<table class="form-table">
				    <tbody>
				    <tr>
				        <th><?php echo __('Single ', 'text_domain').$cpt_args['args']['labels']['name'] . ' ' . __('Base', 'text_domain'); ?></th>
				        <td>
				        	<?php $option_id = $cpt.'_permalink_base'; ?>
				            <input name="<?php echo $option_id; ?>" id="<?php echo $option_id; ?>" type="text" value="<?php echo esc_attr($permalinks[$option_id]); ?>" class="regular-text code"> <span class="description"><?php _e( 'Enter a custom base to use. A base must be set or WordPress will use default instead.', 'text_domain' ); ?></span>
				        </td>
				    </tr>

			<?php
				if(!empty($hatech_config['custom_taxonomy'][$cpt]))
				{
					foreach($hatech_config['custom_taxonomy'][$cpt] as $tax => $tax_args)
					{
				?>
					    <tr>
					        <th><?php echo __('Portfolio Category', 'text_domain')  . ' ' . __('Base', 'text_domain'); ?></th>
					        <td>
					        	<?php $option_id = $tax.'_taxonomy_base'; ?>
					            <input name="<?php echo $option_id; ?>" id="<?php echo $option_id; ?>" type="text" value="<?php echo esc_attr($permalinks[$option_id]); ?>" class="regular-text code"> <span class="description"><?php _e( 'Enter a custom base to use. A base must be set or WordPress will use default instead.', 'text_domain' ); ?></span>
					        </td>
					    </tr>
				<?php
					}
				}
			?>
				    </tbody>
				</table>
				
				<?php
			}
		}
	}
}


if(!function_exists('hastech_permalink_settings_save'))
{ 
	function hastech_permalink_settings_save()
	{
		global $hatech_config;
		$permalinks = get_option('hastech_permalink_settings');
		if(!$permalinks) $permalinks = array();

		if(!empty($hatech_config['custom_post']))
		{
			foreach($hatech_config['custom_post'] as $cpt => $cpt_args)
			{
				$option_id = $cpt.'_permalink_base';

			    // We need to save the options ourselves; settings api does not trigger save for the permalinks page
			    if(isset($_POST[$option_id]))
			    {
		        	$permalinks[$option_id] = untrailingslashit(esc_html($_POST[$option_id]));
			    }

				if(!empty($hatech_config['custom_taxonomy'][$cpt]))
				{
				    foreach($hatech_config['custom_taxonomy'][$cpt] as $tax => $tax_args)
					{
						$option_id = $tax.'_taxonomy_base';

						if(isset($_POST[$option_id]))
			    		{
							$permalinks[$option_id] = untrailingslashit(esc_html($_POST[$option_id]));
						}
					}
				}
			}

			update_option('hastech_permalink_settings', $permalinks);
		}
	}
	add_action('admin_init', 'hastech_permalink_settings_save');
}