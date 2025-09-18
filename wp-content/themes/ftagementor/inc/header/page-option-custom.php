<?php
/**
 * Custom header template
 *
 * @package ftagementor
 */
$page_select_header_template = ( !empty( get_post_meta( get_the_id(),'_ftagementor_select_header_template',true ) ) ) ? get_post_meta(get_the_id(),'_ftagementor_select_header_template',true) : ' ' ;

/**
* Header sticky enable
*/
$ftagementor_page_header_sticky = ( !empty( get_post_meta( $page_select_header_template, '_ftagementor_header_sticky', true ) ) ) ? get_post_meta( $page_select_header_template, '_ftagementor_header_sticky', true ) : '' ;
$header_classes[] = '';
if ( '' != $ftagementor_page_header_sticky && 'no' != $ftagementor_page_header_sticky ) { 
	$header_classes[] = 'header-sticky'; 
} 

/**
* Header Transparent
*/
$header_transparent_enable = ( !empty( get_post_meta( $page_select_header_template, '_ftagementor_header_transparent', true ) ) ) ? get_post_meta( $page_select_header_template, '_ftagementor_header_transparent', true ) : '' ;	
if ( '' != $header_transparent_enable && 'no' != $header_transparent_enable ) { 
	$header_classes[] = 'header-transparent'; 
} 

?>

<header class="header-wrapper clearfix <?php echo esc_attr(join( ' ', $header_classes )) ?>"> 

	<?php


if( \Elementor\Plugin::$instance->db->is_built_with_elementor( $page_select_header_template ) ){
	echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $page_select_header_template );
}elseif( $page_select_header_template !=" " ){

		$args = array(
			'post_type' 		=>'ftagementor_header' , 
			'posts_per_page'	=> 1,
			'p'					=> $page_select_header_template,
		);
  
	   $query = new Wp_Query( $args );
	   while($query->have_posts()){

	    $query->the_post();
	   the_content();
   }

}else{

	   echo '<h3> <center>Please Create Custom Header Template/ Select Custom Header</center></h3>';
   }

 ?>


</header>
