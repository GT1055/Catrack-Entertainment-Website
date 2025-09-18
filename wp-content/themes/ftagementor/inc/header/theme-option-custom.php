<?php
/**
* Custom header template
*
* @package ftagementor
*/

$ftagementor_opt = ftagementor_get_opt();
$ftagementor_select_header_template_id = ( !empty($ftagementor_opt['ftagementor_select_header_template']) ) ? $ftagementor_opt['ftagementor_select_header_template'] : ' ' ;

/**
* Header sticky enable
*/
$ftagementor_page_header_sticky = ( !empty( get_post_meta( $ftagementor_select_header_template_id, '_ftagementor_header_sticky', true ) ) ) ? get_post_meta( $ftagementor_select_header_template_id, '_ftagementor_header_sticky', true ) : '' ;
$header_classes[] = '';
if ( '' != $ftagementor_page_header_sticky && 'no' != $ftagementor_page_header_sticky ) { 
	$header_classes[] = 'header-sticky'; 
} 

/**
* Header Transparent
*/
$header_transparent_enable = ( !empty( get_post_meta( $ftagementor_select_header_template_id, '_ftagementor_header_transparent', true ) ) ) ? get_post_meta( $ftagementor_select_header_template_id, '_ftagementor_header_transparent', true ) : '' ;	
if ( '' != $header_transparent_enable && 'no' != $header_transparent_enable ) { 
	$header_classes[] = 'header-transparent'; 
}

?>
<header class="header-wrapper clearfix <?php echo esc_attr(join( ' ', $header_classes )) ?>"> 
	<?php 

if( \Elementor\Plugin::$instance->db->is_built_with_elementor( $ftagementor_select_header_template_id ) ){
	echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $ftagementor_select_header_template_id );
}elseif( $ftagementor_select_header_template_id !=" " ){

		$args = array(
			'post_type' 		=>'ftagementor_header' , 
			'posts_per_page'	=> 1,
			'p'					=> $ftagementor_select_header_template_id,
		);
  
	   $query = new Wp_Query( $args );
	   while($query->have_posts()){

	    $query->the_post();
	   the_content();
   }

}else{

	   echo '<h3> <center>Please Create Custom Header Template/ Select Custom header</center></h3>';
}

?>
</header>
