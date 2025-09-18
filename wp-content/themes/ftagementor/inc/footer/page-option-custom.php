<?php
/**
 * Custom Footer template
 *
 * @package ftagementor
 */
$footer_template = get_post_meta( get_the_id(),'_ftagementor_select_footer_template',true );
$page_select_footer_template = !empty($footer_template)  ? $footer_template : ' ' ;


/**
* Enable Footer Fixed effect
*/
$fixed_footer = get_post_meta( $page_select_footer_template, '_ftagementor_fixed_footer_enable', true );
$foo_fixed_enable = !empty($fixed_footer) ? $fixed_footer : '' ;


$footer_classes[] = '';

if ( '' != $foo_fixed_enable && 'no' != $foo_fixed_enable ) { $footer_classes[] = 'fixed-footer-enable'; } ?>

<footer class="footer-wrapper <?php echo esc_attr(join( ' ', $footer_classes )); ?>">
	<?php 

if( \Elementor\Plugin::$instance->db->is_built_with_elementor( $page_select_footer_template ) ){
	echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $page_select_footer_template );
	
}elseif( $ftagementor_select_footer_template_id !=" " ){

		$args = array(
			'post_type' 		=>'ftagementor_footer' , 
			'posts_per_page'	=> 1,
			'p'					=> $page_select_footer_template,
		);
  
	   $query = new Wp_Query( $args );
	   while($query->have_posts()){

	    $query->the_post();
	   the_content();
   }

}else{

	   echo '<h3> <center>Please Create Custom Footer Template/ Select Custom footer</center></h3>';
}

?>
</footer>