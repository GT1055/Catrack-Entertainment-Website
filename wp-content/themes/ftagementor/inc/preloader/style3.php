<?php
/**
 * Preloader Style 3
 */
 
$ftagementor_opt = ftagementor_get_opt();
$ftagementor_preloader_logo = isset($ftagementor_opt['ftagementor_preloader_photo']) ? $ftagementor_opt['ftagementor_preloader_photo']['url'] : '';
?>
<div id="loading2"  class="loading-init">
	<div id="loading2-center">
		<div id="loading2-center-absolute">
			<img src="<?php echo esc_url( $ftagementor_preloader_logo ); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
		</div>
	</div>
</div>