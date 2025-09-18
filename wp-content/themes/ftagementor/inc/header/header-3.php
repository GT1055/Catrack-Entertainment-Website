<?php
/**
 * Default header template
 *
 * @package ftagementor
 */

$ftagementor_opt = ftagementor_get_opt();

// Start Header Width Check
$ftagementor_header_width = isset($ftagementor_opt['ftagementor_header_full_width']) ? $ftagementor_opt['ftagementor_header_full_width'] : '';
$ftagementor_page_header_width = get_post_meta( get_the_id(),'_ftagementor_header_full_width',true );
$header_width = '';
// Check page options
if ( isset( $ftagementor_page_header_width ) && !empty( $ftagementor_page_header_width ) ){
	if ( 'yes' === $ftagementor_page_header_width ) {
		$header_width = 'container-fluid';
	} else{
		$header_width = 'container';
	}
} else {
	// Check theme options
	if ( '' != $ftagementor_header_width && true == $ftagementor_header_width ) {
		$header_width = 'container-fluid';
	} else {
		$header_width = 'container';
	}
} // End Header Width Check

// Header Sticky Class
$header_classes[] = '';
$ftagementor_header_sticky = isset($ftagementor_opt['ftagementor_header_sticky']) ? $ftagementor_opt['ftagementor_header_sticky'] : '';
if (isset($ftagementor_header_sticky) && true == $ftagementor_header_sticky) {
	$header_classes[] = 'header-sticky';
}

// Header Transparent Class
$page_header_transparent = get_post_meta( get_the_id(), '_ftagementor_page_header_transparent', true );
$header_transparent = isset( $ftagementor_opt['ftagementor_header_transparent'] ) ? $ftagementor_opt['ftagementor_header_transparent'] : '';

if( $page_header_transparent == 'yes' ){
	$header_classes[] = 'header-transparent';
}elseif($page_header_transparent == 'no' ){
		
}else{
	if ( isset( $header_transparent ) && true == $header_transparent) {
		$header_classes[] = 'header-transparent';
	}
}

/**
* Select Menu
*/
$ftagementor_selected_menu = '';
$ftagementor_page_select_menu = get_post_meta( get_the_id(),'_ftagementor_select_menu', true );
$ftagementor_select_menu = isset($ftagementor_opt['ftagementor_select_menu']) ? $ftagementor_opt['ftagementor_select_menu'] : '';

if( !empty( $ftagementor_page_select_menu ) && '0' != $ftagementor_page_select_menu ){
	$ftagementor_selected_menu = $ftagementor_page_select_menu;
} else {
	if ( '' != $ftagementor_select_menu ) {
		$ftagementor_selected_menu = $ftagementor_select_menu;
	}
}

?>

<header  class="header-default main-header clearfix <?php echo esc_attr(join( ' ', $header_classes )); ?>">
	<div class="header-area">
		<div class="header_style_3 <?php echo esc_attr( $header_width ); ?>">
			<div class="row">
					
					<?php 
						$ftagementor_logo_position = isset($ftagementor_opt['ftagementor_logo_position']) ? $ftagementor_opt['ftagementor_logo_position'] : '';
						$ftagementor_logo_position_value = '';
						if (isset( $ftagementor_logo_position )) {
							$ftagementor_logo_position_value = $ftagementor_logo_position;
						}


						 $ftagementor_fallback_logo = get_template_directory_uri() . '/images/logo.png';				 
                        $page_logo  = get_post_meta(get_the_id(),'_ftagementor_page_logo',true);
                        $page_logo_sticky  = get_post_meta(get_the_id(),'_ftagementor_page_logo_sticky',true);
                        $page_logo_mobile  = get_post_meta(get_the_id(),'_ftagementor_page_logo_mobile',true);

                        $ftagementor_option_logo = ftagementor_get_theme_option('ftagementor_head_logo', 'url', $ftagementor_fallback_logo);

                        // Sticky Logo
                        $ftagementor_option_logo_sticky = ftagementor_get_theme_option('ftagementor_head_logo_sticky', 'url', $ftagementor_option_logo);

                        // Sticky Logo
                        $ftagementor_option_logo_mobile = ftagementor_get_theme_option('ftagementor_head_logo_mobile', 'url', $ftagementor_option_logo);


                        if(!empty($page_logo )){
                        	$ftagementor_default_logo = $page_logo;
                        }else{
                        	$ftagementor_default_logo  = $ftagementor_option_logo;
                        }

                        if(!empty($page_logo_sticky )){
                        	$ftagementor_option_logo_sticky = $page_logo_sticky;
                        }else{
                        	$ftagementor_option_logo_sticky  = $ftagementor_option_logo_sticky;
                        }

                        if(!empty($page_logo_mobile )){
                        	$ftagementor_option_logo_mobile = $page_logo_mobile;
                        }else{
                        	$ftagementor_option_logo_mobile  = $ftagementor_option_logo_mobile;
                        }


                        $ftagementor_default_ratina_logo = ftagementor_get_theme_option('ftagementor_retina_default_logo', 'url', $ftagementor_default_logo);

					?>

				<div class="col d-lg-block d-md-none d-sm-none d-none">
					<div class="primary-nav-wrap nav-horizontal default-menu default-style-one">
						<nav>
							<?php
								wp_nav_menu(array(
									'theme_location' => 'primary',
									'menu' 			 => $ftagementor_selected_menu,
									'container'      => false,
								));
							?>
						</nav>
					</div>
				</div>
				<!-- End Logo Wrapper -->
				<!-- Start Primary Menu Wrapper -->				
				<div class="col col-md-auto">
					<div class="header-menu-wrap logo-<?php echo esc_attr( $ftagementor_logo_position_value ); ?> ">
						<div class="site-title">
							
							<?php if ( isset( $ftagementor_opt['ftagementor_logo_type'] ) ): ?>
								<a href="<?php echo esc_url( home_url('/')); ?>" title="<?php echo esc_attr( get_bloginfo('name')); ?>" rel="home" >

									<?php if ( 'image' == $ftagementor_opt['ftagementor_logo_type'] ): ?>
										

										<img class="ftage_dft_logo" src="<?php echo esc_url( $ftagementor_default_logo ); ?>" data-at2x="<?php echo esc_url( $ftagementor_default_ratina_logo ); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
										
										<img class="ftage_stc_logo" src="<?php echo esc_url( $ftagementor_option_logo_sticky ); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">

										<img class="ftage_mbl_logo" src="<?php echo esc_url( $ftagementor_option_logo_mobile ); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">


									<?php else: ?>

										<?php if ( 'text' == $ftagementor_opt['ftagementor_logo_type'] ): ?>
											
											<?php echo esc_html( $ftagementor_opt['ftagementor_logo_text'] ); ?>

										<?php endif ?>
										
									<?php endif ?>

								</a>
							<?php else: ?>
								
								<h3>
									<a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home">
										<?php if( isset($ftagementor_opt['ftagementor_logo_text']) ? $ftagementor_opt['ftagementor_logo_text'] : '' ) { 
												echo esc_html( $ftagementor_opt['ftagementor_logo_text'] ); 
											} else { 
												bloginfo( 'name' );
											} 
										?>
									</a>
								</h3>

								<?php $description = get_bloginfo( 'description', 'display' );

									if ( $description || is_customize_preview() ) { ?> 

										<p class="site-description"><?php echo esc_html( $description ); ?> </p> 

									<?php } ?>

							<?php endif ?>

						</div>
					</div>					
				</div>
				

			<?php if( !empty( $ftagementor_opt['ftagementor_about_more_text'] ) ): ?>

				<div class="col d-lg-block d-md-block d-sm-none d-none">
					<div class="pro-mre-btn text-right">
						<a href="<?php echo esc_url( $ftagementor_opt['ftagementor_about_more_link'] ); ?>"><?php echo esc_html( $ftagementor_opt['ftagementor_about_more_text'] ); ?></a>
					</div>
				</div>
				<?php endif;?>


					
			</div>
			<!-- Mobile Menu  -->
			<div class="mobile-menu"></div>
		</div>
	</div>	
</header>
