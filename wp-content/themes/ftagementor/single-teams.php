<?php
/**
 * Template Name: Team  Single Page
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package ftagementor
 */

get_header();?>
<div class="page-wrapper clear">
	<?php
		while ( have_posts() ) : the_post();

	?>

            <section class="ftagementor-team-details">
                <div class="container">
                    <div class="row">
                    	<div class="col-md-5 col-lg-4">
	                        <div class="tab-img2">
	                            <?php 
									if(has_post_thumbnail() ){
									the_post_thumbnail( 'ftagementor_blog_single_image', array( 'class' => 'img-responsive' ) );
									}?>
	                        </div>
                        </div>
                        <div class="col-md-7 col-lg-8">
	                        <div class="team-details-all fix">
	                            <div class="team-details-top">
	                                <div class="team-details-text">
	                                    <h1><?php echo  get_the_title(); ?></h1>
	
                                		<?php  $help_teamdeg  = get_post_meta( get_the_ID(),'_ftagementor_teamdeg', true );

		                                if( !empty($help_teamdeg) ){?>
		                                    <h3>
		                                        <?php echo esc_html( $help_teamdeg ); ?>
		                                    </h3>
		                                <?php } ?>	                                    
	                                    <?php the_content(); ?>
	                                </div>
	                                <div class="team-icon">
	                                    <ul>
				                            <?php   
				                            $help_teamsicon  = get_post_meta( get_the_ID(),'_ftagementor_teamsicon', true );
				                            foreach( (array) $help_teamsicon as $ticonskey => $ticons ){
				                                $ticons1 = $ticons2 ='';
				                                if ( isset( $ticons['_ftagementor_turl'] ) ) {
				                                    $ticons1 =  $ticons['_ftagementor_turl']; 
				                                }
				                                if ( isset( $ticons['_ftagementor_ticon'] ) ) {
				                                    $ticons2 =  $ticons['_ftagementor_ticon'];    
				                                }?>

				                                <li><a href="<?php echo esc_attr( $ticons1 ) ;?>"><i class="<?php echo  esc_html( $ticons2 );?>"></i></a></li>
				                                <?php } ?>

				                                </ul>  
	                                    </ul>
	                                </div>
	                            </div>
	                        </div>
						</div>
                    </div>
                </div>
            </section>

			<?php
		endwhile; // End of the loop.
	?>
</div><!-- #primary -->
<?php
get_footer();