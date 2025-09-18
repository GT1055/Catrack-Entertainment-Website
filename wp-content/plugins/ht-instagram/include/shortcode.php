<?php

    function htinstagram_shortcode( $atts ) {
        extract(shortcode_atts( array(
            'id'            => ''
            ,'limit'        => 8
            ,'column'       => 4
            ,'space'        => 5
            ,'size'         => 'low_resolution'
            ,'showlike'     => 'no'
            ,'showcomment'  => 'no'
            ,'commentlike_pos'=> 'top'
            ,'showfollowbtn'=> 'yes'
            ,'followbtnpos' => 'bottom'
            ,'target'       => '_self'

            ,'slider_on'    => 'no'
            ,'slarrows'     => 'no'
            ,'slprevicon'   => 'fa fa-angle-left'
            ,'slnexticon'   => 'fa fa-angle-right'
            ,'sldots'       => 'no'
            ,'slautolay'    => 'yes'
            ,'slautoplay_speed'         => 3000
            ,'slanimation_speed'        => 300
            ,'slcentermode'             => 'no'
            ,'slcenterpadding'          => 0
            ,'slitems'                  => 4
            ,'slrows'                   => 2
            ,'slscroll_columns'         => 1
            ,'sltablet_width'           => 750
            ,'sltablet_display_columns' => 1
            ,'sltablet_scroll_columns'  => 1
            ,'slmobile_width'           => 480
            ,'slmobile_display_columns' => 1
            ,'slmobile_scroll_columns'  => 1

            ,'likecommentbg' => ''
            ,'commentlike_color' => ''
            ,'commentlike_font_size' => ''
            ,'follow_background' => ''
            ,'follow_buttoncolor' => ''
            ,'follow_button_f_s' => ''
            ,'follow_icon_color' => ''
            ,'follow_icon_background' => ''

        ), $atts ) );

        $unique_class = uniqid('instragram_style_');
        $instaclass = array( $unique_class, 'htinsta-instragram widget-htinsta-instragram', 'htinsta-column-'.$column );

        $ulclass = array();
        $ulclass['class'] = 'htinstagram-list';
        if( $slider_on == 'yes' ){

            $ulclass['class'] = 'htinstagram-carousel';

            $slider_settings = [
                'arrows' => ( 'yes' === $slarrows ),
                'arrow_prev_txt' => $slprevicon,
                'arrow_next_txt' => $slnexticon,
                'dots' => ( 'yes' === $sldots ),
                'autoplay' => ( 'yes' === $slautolay ),
                'autoplay_speed' => absint( $slautoplay_speed ),
                'animation_speed' => absint( $slanimation_speed ),
                'center_mode' => ( 'yes' === $slcentermode ),
                'center_padding' => absint( $slcenterpadding ),
            ];

            $slider_responsive_settings = [
                'rows' => $slrows,
                'display_columns' => $slitems,
                'scroll_columns' => $slscroll_columns,
                'tablet_width' => $sltablet_width,
                'tablet_display_columns' => $sltablet_display_columns,
                'tablet_scroll_columns' => $sltablet_scroll_columns,
                'mobile_width' => $slmobile_width,
                'mobile_display_columns' => $slmobile_display_columns,
                'mobile_scroll_columns' => $slmobile_scroll_columns,
            ];

            $slider_settings = array_merge( $slider_settings, $slider_responsive_settings );
        }else{
            $slider_settings = [];
        }

        // Register CSS and JS
        if( $slider_on == 'yes' ){
            wp_enqueue_style('slick');
            wp_enqueue_script('slick');
        }
        wp_enqueue_script('ht-instagramFeed');

        ob_start();
        
        if( empty( $id ) ){
            $id = uniqid('htinstagram_');
        }else{
            $id = 'htinstagram_'.$id;
        }


        $username = !empty(htinstagram_get_option( 'instagram_access_token','htinstagram_general_tabs' )) ? htinstagram_get_option( 'instagram_access_token','htinstagram_general_tabs' ) : 'portfolio.devitems';
        $imagesize = 150;
        $profile_link  = 'https://www.instagram.com/'.$username;

        $output = '';
        // custom style
        $output .= '<style>';
        $output .= ".$unique_class .instagram-like-comment{ background-color: $likecommentbg; }";
        $output .= ".$unique_class .instagram-like-comment span{ color: $commentlike_color; }";
        $output .= ".$unique_class .instagram-like-comment span{ font-size: ".$commentlike_font_size."px; }";
        $output .= ".$unique_class a.instagram_follow_btn{ background-color: $follow_background; }";
        $output .= ".$unique_class a.instagram_follow_btn{ color: $follow_buttoncolor; }";
        $output .= ".$unique_class a.instagram_follow_btn{ font-size: ".$follow_button_f_s."px; }";
        $output .= ".$unique_class a.instagram_follow_btn i{ color: $follow_icon_color; }";
        $output .= ".$unique_class a.instagram_follow_btn i{ background-color: $follow_icon_background; }";
        $output .= '</style>';

        ?>

            <div class="<?php echo implode(' ', $instaclass ); ?>" >

                <?php if( $showfollowbtn == 'yes' && $followbtnpos == 'top' ): ?>
                        <a class="instagram_follow_btn <?php echo esc_attr( $followbtnpos );?>" href="<?php echo esc_url( $profile_link ); ?>" target="_blank">
                        <i class="fa fa-instagram"></i>
                        <span><?php echo esc_html__( 'Follow @ '.$username, 'ht-instagram' );?></span>
                    </a>
                <?php endif;?>

                <div id="ht-instagram-instagram-list-<?php echo $id; ?>"></div>

                <?php 
                    if( $showfollowbtn == 'yes' ): 
                        $flowtxt = 'Follow @'.' '.$username;
                ?>
                    <?php if( $showfollowbtn == 'yes' && ( $followbtnpos == 'bottom' || $followbtnpos == 'middle' ) ): ?>
                        <a class="instagram_follow_btn" href="<?php echo esc_url( $profile_link ); ?>" target="_blank">
                            <i class="fa fa-instagram"></i><span><?php echo esc_html__( $flowtxt, 'ht-instagram' );?></span>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>

            </div>
            <script type="text/javascript">
                ;jQuery(document).ready(function($) {
                'use strict';

                    var limit       = <?php echo $limit; ?>,
                        id          = '<?php echo $id; ?>',
                        username    = '<?php echo $username; ?>',
                        img_size    = <?php echo $imagesize; ?>,
                        slider_on   = '<?php echo $slider_on; ?>';

                    // Meta Option
                    var comment  = '<?php echo $showcomment; ?>',
                        like     = '<?php echo $showlike; ?>',
                        lightbox = '<?php echo 'no'; ?>',
                        like_icon = '<?php echo '<i class="fa fa-heart-o"></i>'; ?>',
                        comment_icon = '<?php echo '<i class="fa fa-comment-o"></i>'; ?>',
                        zoo_image = '<?php echo ''; ?>',
                        lazy_load = '<?php echo 'yes'; ?>';

                    // Slider Option
                    if( slider_on == 'yes' ){
                        var slider_opt = <?php echo wp_json_encode( $slider_settings ); ?>;
                        var arrows = slider_opt['arrows'],
                            arrow_prev_txt = slider_opt['arrow_prev_txt'],
                            arrow_next_txt = slider_opt['arrow_next_txt'],
                            dots = slider_opt['dots'],
                            autoplay = slider_opt['autoplay'],
                            autoplay_speed = parseInt(slider_opt['autoplay_speed']) || 3000,
                            animation_speed = parseInt(slider_opt['animation_speed']) || 300,
                            pause_on_hover = slider_opt['pause_on_hover'],
                            center_mode = slider_opt['center_mode'],
                            center_padding = slider_opt['center_padding'] ? slider_opt['center_padding'] : '50px',
                            display_columns = parseInt(slider_opt['display_columns']) || 1,
                            scroll_columns = parseInt(slider_opt['scroll_columns']) || 1,
                            tablet_width = parseInt(slider_opt['tablet_width']) || 800,
                            tablet_display_columns = parseInt(slider_opt['tablet_display_columns']) || 1,
                            tablet_scroll_columns = parseInt(slider_opt['tablet_scroll_columns']) || 1,
                            mobile_width = parseInt(slider_opt['mobile_width']) || 480,
                            mobile_display_columns = parseInt(slider_opt['mobile_display_columns']) || 1,
                            mobile_scroll_columns = parseInt(slider_opt['mobile_scroll_columns']) || 1;
                    }

                    // Manage Image Size
                    var image_sizes = {
                        "150": 0,
                        "240": 1,
                        "320": 2,
                        "480": 3,
                        "640": 4
                    };

                    //image size
                    var image_index = typeof image_sizes[img_size] !== "undefined" ? image_sizes[img_size] : image_sizes[640];

                    // Clear localStorage data
                    var clearLocalData = 'no';
                    if( clearLocalData == 'yes' ){
                        window.localStorage.clear();
                    }

                    // Display Instagram item
                    function htInstagramDisplayFeed( data ){
                        var html = '<ul class="ht-instagram-instagram-list">';
                        var imgs = (data.edge_owner_to_timeline_media || data.edge_hashtag_to_media).edges,
                        max = ( imgs.length > limit ) ? limit : imgs.length;

                        for (var i = 0; i < max; i++) {
                            var url = "https://www.instagram.com/p/" + imgs[i].node.shortcode,
                                image, fullimage, type_resource, caption;

                            switch (imgs[i].node.__typename) {
                                case "GraphSidecar":
                                    type_resource = "sidecar"
                                    image = imgs[i].node.thumbnail_resources[image_index].src;
                                    fullimage = imgs[i].node.thumbnail_src;
                                    break;
                                case "GraphVideo":
                                    type_resource = "video";
                                    image = imgs[i].node.thumbnail_src
                                    fullimage = imgs[i].node.thumbnail_src;
                                    break;
                                default:
                                    type_resource = "image";
                                    image = imgs[i].node.thumbnail_resources[image_index].src;
                                    fullimage = imgs[i].node.thumbnail_src;
                            }

                            if (
                                typeof imgs[i].node.edge_media_to_caption.edges[0] !== "undefined" &&
                                typeof imgs[i].node.edge_media_to_caption.edges[0].node !== "undefined" &&
                                typeof imgs[i].node.edge_media_to_caption.edges[0].node.text !== "undefined" &&
                                imgs[i].node.edge_media_to_caption.edges[0].node.text !== null
                            ) {
                                caption = imgs[i].node.edge_media_to_caption.edges[0].node.text;
                            } else if (
                                typeof imgs[i].node.accessibility_caption !== "undefined" &&
                                imgs[i].node.accessibility_caption !== null
                            ) {
                                caption = imgs[i].node.accessibility_caption;
                            } else {
                                caption = (is_tag ? data.name : data.username) + " image " + i;
                            }

                            html += '<li style="<?php echo 'padding: 0 '.$space.'px; margin-bottom: '.( $space*2 ).'px;';?>" >';
                                html += "<a href='" + url + "' rel='noopener' target='<?php echo esc_attr( $target );?>'> ";
                                html += "<img" + (lazy_load == 'yes' ? " loading='lazy'" : '')  +" src='" + image + "' alt='" + caption + "' />";
                                html += "</a>";

                                if( comment == 'yes' || like == 'yes' || lightbox == 'yes' ){

                                    html += '<div class="instagram-clip"><div class="ht-instagram-content">';

                                        if( comment == 'yes' || like == 'yes' ){
                                            html += '<div class="instagram-like-comment">';
                                                if( like == 'yes' ){
                                                    html += '<span class="like">'+like_icon+imgs[i].node.edge_liked_by.count+'</span>';
                                                }
                                                if( comment == 'yes' ){
                                                    html += '<span class="comment">'+comment_icon+imgs[i].node.edge_media_to_comment.count+'</span>';
                                                }
                                            html +='</div>';
                                        }

                                        if( lightbox == 'yes' ){
                                            html += '<div class="instagram-btn">';
                                                html += '<a class="image-popup-vertical-fit" href="'+ fullimage +'">'+zoo_image+'</a>';
                                            html += '</div>';
                                        }

                                    html += '</div></div>';
                                }


                            html += '</li>';
                        }

                        html += '</ul>';
                        
                        $( "#ht-instagram-instagram-list-"+id ).html( html );
                    }
                    
                    // Instagram Feed
                    if( window.localStorage.getItem( "htinstagram_instragram_local_data_status"+id ) === 'true' ){
                        var localdata = window.localStorage.getItem( "htinstagram_instragram_local_data_"+id );
                        htInstagramDisplayFeed( JSON.parse( localdata ) );
                    }else{
                        $.instagramFeed({
                            'username': username,
                            'callback': function( data ){
                                window.localStorage.setItem( "htinstagram_instragram_local_data_"+id, JSON.stringify( data ) );
                                window.localStorage.setItem( "htinstagram_instragram_local_data_status"+id, 'true' );
                                htInstagramDisplayFeed( data );
                            }
                        });
                    }

                    if( slider_on == 'yes' ){

                        function htInstagramSlider( selector = 'ht-instagram-instagram-list' ){
                            $("#ht-instagram-instagram-list-"+id+" ." + selector).slick({
                                arrows: arrows,
                                prevArrow: '<button class="ht-instagram-carosul-prev"><i class="'+arrow_prev_txt+'"></i></button>',
                                nextArrow: '<button class="ht-instagram-carosul-next"><i class="'+arrow_next_txt+'"></i></button>',
                                dots: dots,
                                infinite: true,
                                autoplay: autoplay,
                                autoplaySpeed: autoplay_speed,
                                speed: animation_speed,
                                fade: false,
                                pauseOnHover: pause_on_hover,
                                slidesToShow: display_columns,
                                slidesToScroll: scroll_columns,
                                centerMode: center_mode,
                                centerPadding: center_padding,
                                responsive: [
                                    {
                                        breakpoint: tablet_width,
                                        settings: {
                                            slidesToShow: tablet_display_columns,
                                            slidesToScroll: tablet_scroll_columns
                                        }
                                    },
                                    {
                                        breakpoint: mobile_width,
                                        settings: {
                                            slidesToShow: mobile_display_columns,
                                            slidesToScroll: mobile_scroll_columns
                                        }
                                    }
                                ]
                            });
                        }

                        if( window.localStorage.getItem( "htinstagram_instragram_local_data_status"+id ) === 'true' ){
                            htInstagramSlider();
                        }else{
                            $("#ht-instagram-instagram-list-"+id).on("DOMNodeInserted", function (e) {
                                if ( e.target.className == 'ht-instagram-instagram-list' ) {
                                    htInstagramSlider();
                                }
                            });
                        }


                    }

                });
            </script>

        <?php

        $output .= ob_get_clean();

        return $output;
    }
    add_shortcode( 'htinstagram', 'htinstagram_shortcode' );

?>