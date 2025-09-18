<?php
namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class FtageMentor_Elementor_Widget_Image extends Widget_Base {

    public function get_name() {
        return 'ftagementor-image-carousel';
    }
    
    public function get_title() {
        return __( 'Ftage: Image Carousel', 'ftagementor' );
    }

    public function get_icon() {
        return 'fa fa-image';
    }
    public function get_categories() {
        return [ 'ftagementor' ];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'ftage_img_carousel-setting',
            [
                'label' => esc_html__( 'Image', 'ftagementor' ),
            ]
        );


        $repeater = new Repeater();

            $repeater->add_control(
                'climage',
                [
                    'label' => __( 'Image', 'ftagementor' ),
                    'type' => Controls_Manager::MEDIA,
                    'default' => [
                        'url' => Utils::get_placeholder_image_src(),
                    ],
                ]
            );

            $repeater->add_group_control(
                Group_Control_Image_Size::get_type(),
                [
                    'name' => 'climagesize',
                    'default' => 'large',
                    'separator' => 'none',
                ]
            );
            
            $repeater->add_control(
                'caruselimglink_list_link',
                [
                    'label' => __( 'Social Link', 'ftagementor' ),
                    'type' => Controls_Manager::URL,
                    'placeholder' => __( 'https://example.com', 'ftagementor' ),
                    'show_external' => true,
                    'default' => [
                        'url' => '',
                        'is_external' => true,
                        'nofollow' => true,
                    ],
                ]
            );
            $this->add_control(
                'ftage_img_carousel_list',
                [
                    'label' => __( 'Image', 'ftagementor' ),
                    'type' => Controls_Manager::REPEATER,
                    'fields' => $repeater->get_controls(),
                    'default' => [
                        [
                            'caruselimglink_list_link' => __( 'Add Image Link', 'ftagementor' ),
                        ],
                    ],
                    'title_field' => 'Add Image',
                ]
            );
            
        $this->end_controls_section();
        // content tab

        // Slider Option
        $this->start_controls_section(
            'slider_option_setting',
            [
                'label' => esc_html__( 'Slider Option', 'ftagementor' ),
            ]
        );

           $this->add_control(
                'caselautoplay',
                [
                    'label' => esc_html__( 'Auto play', 'ftagementor' ),
                    'type' => Controls_Manager::SWITCHER,
                    'return_value' => 'yes',
                    'default' => 'yes',
                ]
            );
            $this->add_control(
                'caselautoplayspeed',
                [
                    'label' => __( 'Auto play speed', 'ftagementor' ),
                    'type' => Controls_Manager::NUMBER,
                    'min' => 5,
                    'max' => 100000,
                    'step' => 100,
                    'default' => 500,
                    'condition' => [
                        'caselautoplay' => 'yes',
                    ]
                ]
            );           
            $this->add_control(
                'caselarrows',
                [
                    'label' => esc_html__( 'Arrow', 'ftagementor' ),
                    'type' => Controls_Manager::SWITCHER,
                    'return_value' => 'yes',
                    'default' => 'yes',
                ]
            );
            $this->add_control(
                'arrow_icon_next',
                [
                    'label' => __( 'Icon Next', 'ftagementor' ),
                    'type' => Controls_Manager::TEXT,
                    'default' =>'Next',
                    'condition' => [
                        'caselarrows' => 'yes',
                    ]
                ]
            );
            $this->add_control(
                'arrow_icon_prev',
                [
                    'label' => __( 'Icon Prev', 'ftagementor' ),
                    'type' => Controls_Manager::TEXT,
                    'default' =>'Prev',
                    'condition' => [
                        'caselarrows' => 'yes',
                    ]
                ]
            );

        $this->end_controls_section();

        // Style tab section
        $this->start_controls_section(
            'ftage_img_carousel_style',
            [
                'label' => __( 'Style', 'ftagementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
            $this->start_controls_tabs(
                    'ftagementor_ftage_img_carousel_carousel_style_tabs'
                );
                $this->start_controls_tab(
                    'ftagementor_ftage_img_carousel_carouse_style_normal_tab',
                    [
                        'label' => __( 'Normal', 'ftagementor' ),
                    ]
                );
                
                    $this->add_control(
                        'ftage_img_carousel_arrow_button_heading',
                        [
                            'label' => __( 'Image Box Style', 'ftagementor' ),
                            'type' => Controls_Manager::HEADING,
                        ]
                    ); 
                    $this->add_responsive_control(
                        'box_margin',
                        [
                            'label' => __( 'Margin', 'ftagementor' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'size_units' => [ 'px', '%', 'em' ],
                            'selectors' => [
                                '{{WRAPPER}} .single-ftage_img_carousel' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ],
                        ]
                    );
                    $this->add_responsive_control(
                        'box_padding',
                        [
                            'label' => __( 'Padding', 'ftagementor' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'size_units' => [ 'px', '%', 'em' ],
                            'selectors' => [
                                '{{WRAPPER}} .single-ftage_img_carousel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ],
                        ]
                    );

                    $this->add_control(
                        'slider_arrow_button_heading',
                        [
                            'label' => __( 'Arrow Button', 'ftagementor' ),
                            'type' => Controls_Manager::HEADING,
                        ]
                    );   
                    $this->add_control(
                        'carousel_nav_color',
                        [
                            'label' => __( 'COlor', 'ftagementor' ),
                            'type' => Controls_Manager::COLOR,
                            'scheme' => [
                                'type' => Scheme_Color::get_type(),
                                'value' => Scheme_Color::COLOR_1,
                            ],
                            'default' =>'#000',
                            'selectors' => [
                                '{{WRAPPER}} .owl-nav div' => 'color: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_control(
                        'carousel_nav_bg_color',
                        [
                            'label' => __( 'BG COlor', 'ftagementor' ),
                            'type' => Controls_Manager::COLOR,
                            'scheme' => [
                                'type' => Scheme_Color::get_type(),
                                'value' => Scheme_Color::COLOR_1,
                            ],
                            'default' =>'rgba(0,0,0,0)',
                            'selectors' => [
                                '{{WRAPPER}} .ftage_img_carousel-slider-active .owl-prev:before,{{WRAPPER}}  .ftage_img_carousel-slider-active .owl-next:before' => 'background: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_group_control(
                        Group_Control_Border::get_type(),
                        [
                            'name' => 'arrwo_border',
                            'label' => __( 'Border', 'ftagementor' ),
                            'selector' => '{{WRAPPER}} .ftage_img_carousel-slider-active .owl-prev:before,{{WRAPPER}}  .ftage_img_carousel-slider-active .owl-next:before',
                        ]
                    ); 
                    $this->add_control(
                        'carousel_nav_border_radius',
                        [
                            'label' => __( 'Border Radius', 'ftagementor' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'size_units' => [ 'px', '%' ],
                            'selectors' => [
                                '{{WRAPPER}} .ftage_img_carousel-slider-active .owl-prev:before,{{WRAPPER}}  .ftage_img_carousel-slider-active .owl-next:before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ],

                        ]
                    );

                    $this->add_responsive_control(
                        'carousel_navicon_width',
                        [
                            'label' => __( 'Width', 'ftagementor' ),
                            'type' => Controls_Manager::NUMBER,
                            'min' => 0,
                            'max' => 200,
                            'step' => 1,
                            'selectors' => [
                                '{{WRAPPER}} .ftage_img_carousel-slider-active .owl-prev,{{WRAPPER}}  .ftage_img_carousel-slider-active .owl-next' => 'width: {{VALUE}}px;',
                            ],
                        ]
                    );
                    $this->add_responsive_control(
                        'carousel_navicon_height',
                        [
                            'label' => __( 'Height', 'ftagementor' ),
                            'type' => Controls_Manager::NUMBER,
                            'min' => 0,
                            'max' => 200,
                            'step' => 1,
                            'selectors' => [
                                '{{WRAPPER}} .ftage_img_carousel-slider-active .owl-prev,{{WRAPPER}}  .ftage_img_carousel-slider-active .owl-next' => 'height: {{VALUE}}px;',
                            ],
                        ]
                    );

                    $this->add_group_control(
                        Group_Control_Typography::get_type(),
                        [
                            'name' => 'carousel_nav_typography',
                            'scheme' => Scheme_Typography::TYPOGRAPHY_2,
                            'selector' => '{{WRAPPER}} .ftage_img_carousel-slider-active .owl-prev,{{WRAPPER}}  .ftage_img_carousel-slider-active .owl-next',
                        ]
                    );
                    
                $this->end_controls_tab();
                $this->start_controls_tab(
                    'ftagementor_ftage_img_carousel_carouse_style_hover_tab',
                    [
                        'label' => __( 'Hover', 'ftagementor' ),
                    ]
                );
                  $this->add_control(
                        'carousel_nav_color_hover',
                        [
                            'label' => __( 'COlor', 'ftagementor' ),
                            'type' => Controls_Manager::COLOR,
                            'scheme' => [
                                'type' => Scheme_Color::get_type(),
                                'value' => Scheme_Color::COLOR_1,
                            ],
                            'default' =>'#e2a750',
                            'selectors' => [
                                '{{WRAPPER}} .owl-nav div:hover' => 'color: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_control(
                        'carousel_nav_bg_color_hover',
                        [
                            'label' => __( 'BG COlor', 'ftagementor' ),
                            'type' => Controls_Manager::COLOR,
                            'scheme' => [
                                'type' => Scheme_Color::get_type(),
                                'value' => Scheme_Color::COLOR_1,
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .ftage_img_carousel-slider-active .owl-prev:hover:before, {{WRAPPER}} .ftage_img_carousel-slider-active .owl-next:hover:before' => 'background: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_group_control(
                        Group_Control_Border::get_type(),
                        [
                            'name' => 'arrwo_border_hover',
                            'label' => __( 'Border', 'ftagementor' ),
                            'selector' => '{{WRAPPER}} .ftage_img_carousel-slider-active .owl-prev:hover:before, {{WRAPPER}} .ftage_img_carousel-slider-active .owl-next:hover:before',
                        ]
                    ); 
                    $this->add_control(
                        'carousel_nav_border_radius_hover',
                        [
                            'label' => __( 'Border Radius', 'ftagementor' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'size_units' => [ 'px', '%' ],
                            'selectors' => [
                                '{{WRAPPER}} .ftage_img_carousel-slider-active .owl-prev:hover:before, {{WRAPPER}} .ftage_img_carousel-slider-active .owl-next:hover:before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ],

                        ]
                    );
                $this->end_controls_tab();
            $this->end_controls_tabs();                
        $this->end_controls_section();


    }

    protected function render( $instance = [] ) {

        $settings = $this->get_settings_for_display();
        $caselautoplay = $settings['caselautoplay'];
        $caselarrows = $settings['caselarrows'];
        $caselautoplayspeed = $settings['caselautoplayspeed'];     
        $arrow_icon_prev        = $this->get_settings_for_display('arrow_icon_prev');
        $arrow_icon_next        = $this->get_settings_for_display('arrow_icon_next');
        $sectionid =  $this-> get_id();
        $sectionid =  'sid'.$sectionid;

        ?>
            <div class="ftage_img_carousel-slider-active owl-carousel">

                <?php foreach ( $settings['ftage_img_carousel_list'] as $item ) :    

                $target2 = $item['caruselimglink_list_link']['is_external'] ? ' target="_blank"' : '';
                $nofollow2 = $item['caruselimglink_list_link']['nofollow'] ? ' rel="nofollow"' : '';

                    ?>

           <div class="singleSlide">
                <div class="itemBg">
                        <?php
                            echo Group_Control_Image_Size::get_attachment_image_html( $item, 'climagesize', 'climage' );
                        ?>
                </div>
            </div>

                <?php endforeach; ?>

            </div>
            <script type="text/javascript">
                jQuery(document).ready(function($) {

                    var _arrows_set = <?php echo esc_js( $caselarrows ) == 'yes' ? 'true': 'false'; ?>;
                    var _autoplay_set = <?php echo esc_js( $caselautoplay ) == 'yes' ? 'true': 'false'; ?>;
                    var _autoplay_speed = <?php if( isset($caselautoplayspeed) ){ echo esc_js($caselautoplayspeed); }else{ echo esc_js(1000); }; ?>;

                    
    var heroSliderActive = $('.ftage_img_carousel-slider-active');

    heroSliderActive.owlCarousel({
        items: 1,
        loop: true,
        nav: _arrows_set,
        dots:false,
        autoplay:_autoplay_set,
        smartSpeed:_autoplay_speed,
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',
        navText: ['<?php echo $arrow_icon_prev;?>','<?php echo $arrow_icon_next ;?>']
    });


    // slider Image SRC
    var itemBg = $('.itemBg');
    $('.ftage_img_carousel-slider-active .singleSlide').each(function(){
        var itmeImg = $(this).find('.itemBg img').attr('src');
        $(this).css({
            background: 'url(' + itmeImg + ')'
        });
    });
    
    // Next Prev Image Active Botton
    function mySlideFunc(){
        $('.ftage_img_carousel-slider-active .owl-item').removeClass('next prev');
        var activeSlide = $('.ftage_img_carousel-slider-active .owl-item.active');
        activeSlide.next('.owl-item').addClass('next');
        activeSlide.prev('.owl-item').addClass('prev');
            
        var nextSlideImg = $('.owl-item.next').find('.itemBg img').attr('src');
        var prevSlideImg = $('.owl-item.prev').find('.itemBg img').attr('src');
            
        $('.ftage_img_carousel-slider-active .owl-nav .owl-prev').css({
            background: 'url(' + prevSlideImg + ')'
        })
            
        $('.ftage_img_carousel-slider-active .owl-nav .owl-next').css({
            background: 'url(' + nextSlideImg + ')'
        })
    }
    mySlideFunc();
    $(".ftage_img_carousel-slider-active").on('translated.owl.carousel', function(){
        mySlideFunc();
    });



                });

            </script>

        <?php

    }

}

Plugin::instance()->widgets_manager->register_widget_type( new FtageMentor_Elementor_Widget_Image() );

