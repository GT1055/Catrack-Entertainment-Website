<?php
namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class HTinstragram_Elementor_Widget_Instagram extends Widget_Base {

    public function get_name() {
        return 'htinstagram-instagram-addons';
    }
    
    public function get_title() {
        return __( 'HT Instagram', 'ht-instagram' );
    }

    public function get_icon() {
        return 'eicon-photo-library';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    public function get_style_depends() {
        return [ 'slick' ];
    }

    public function get_script_depends() {
        return [ 'slick','ht-instagramFeed','ht-active' ];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'instagram_content',
            [
                'label' => __( 'Instagram', 'ht-instagram' ),
            ]
        );

            $this->add_control(
                'instagram_style',
                [
                    'label' => __( 'Style', 'ht-instagram' ),
                    'type' => Controls_Manager::SELECT,
                    'default' => '1',
                    'options' => [
                        '1'   => __( 'Style One', 'ht-instagram' ),
                        '2'   => __( 'Style Two', 'ht-instagram' ),
                    ],
                ]
            );

            $this->add_control(
                'username',
                [
                    'label'         => __( 'Instagram UserName', 'ht-instagram' ),
                    'type'          => Controls_Manager::TEXT,
                    'placeholder'   => __( 'portfolio.devitems', 'ht-instagram' ),
                    'label_block'   =>true,
                ]
            );

            $this->add_control(
                'limit',
                [
                    'label' => __( 'Item Limit', 'ht-instagram' ),
                    'type' => Controls_Manager::NUMBER,
                    'min' => 1,
                    'max' => 200,
                    'step' => 1,
                    'default' => 8,
                    'separator'=>'before',
                ]
            );

            $this->add_responsive_control(
                'instagram_column',
                [
                    'label' => __( 'Column', 'ht-instagram' ),
                    'type' => Controls_Manager::SELECT,
                    'description'   => wp_kses_post( 'If the slider is off, Then it will work.', 'ht-instagram' ),
                    'prefix_class' => 'htfeedinstagram-column%s-',
                    'default' => '4',
                    'required' => true,
                    'device_args' => [
                        Controls_Stack::RESPONSIVE_TABLET => [
                            'required' => false,
                        ],
                        Controls_Stack::RESPONSIVE_MOBILE => [
                            'required' => false,
                        ],
                    ],
                    'min_affected_device' => [
                        Controls_Stack::RESPONSIVE_DESKTOP => Controls_Stack::RESPONSIVE_TABLET,
                        Controls_Stack::RESPONSIVE_TABLET => Controls_Stack::RESPONSIVE_TABLET,
                    ],
                    'options' => [
                        '1'   => __( '1 Column', 'ht-instagram' ),
                        '2'   => __( '2 Column', 'ht-instagram' ),
                        '3'   => __( '3 Column', 'ht-instagram' ),
                        '4'   => __( '4 Column', 'ht-instagram' ),
                        '5'   => __( '5 Column', 'ht-instagram' ),
                        '6'   => __( '6 Column', 'ht-instagram' ),
                    ],
                ]
            );

            $this->add_control(
                'instagram_image_size',
                [
                    'label' => __( 'Image Size', 'ht-instagram' ),
                    'type' => Controls_Manager::SELECT,
                    'default' => '480',
                    'options' => [
                        '150'   => __( '150', 'ht-instagram' ),
                        '240'   => __( '240', 'ht-instagram' ),
                        '320'   => __( '320', 'ht-instagram' ),
                        '480'   => __( '480', 'ht-instagram' ),
                        '640'   => __( '640', 'ht-instagram' ),
                    ],
                ]
            );

            $this->add_control(
                'lazy_load',
                [
                    'label'         => __( 'Lazy  Load', 'ht-instagram' ),
                    'type'          => Controls_Manager::SWITCHER,
                    'label_on'      => __( 'Show', 'ht-instagram' ),
                    'label_off'     => __( 'Hide', 'ht-instagram' ),
                    'return_value'  => 'yes',
                    'default'       => 'no',
                ]
            );

            $this->add_control(
                'show_like',
                [
                    'label'         => __( 'Show Like', 'ht-instagram' ),
                    'type'          => Controls_Manager::SWITCHER,
                    'label_on'      => __( 'Show', 'ht-instagram' ),
                    'label_off'     => __( 'Hide', 'ht-instagram' ),
                    'return_value'  => 'yes',
                    'default'       => 'yes',
                ]
            );

            $this->add_control(
                'show_comment',
                [
                    'label'         => __( 'Show Comment', 'ht-instagram' ),
                    'type'          => Controls_Manager::SWITCHER,
                    'label_on'      => __( 'Show', 'ht-instagram' ),
                    'label_off'     => __( 'Hide', 'ht-instagram' ),
                    'return_value'  => 'yes',
                    'default'       => 'yes',
                ]
            );

            $this->add_control(
                'show_light_box',
                [
                    'label'         => __( 'Show Light Box', 'ht-instagram' ),
                    'type'          => Controls_Manager::SWITCHER,
                    'label_on'      => __( 'Show', 'ht-instagram' ),
                    'label_off'     => __( 'Hide', 'ht-instagram' ),
                    'return_value'  => 'yes',
                    'default'       => 'yes',
                ]
            );

            $this->add_control(
                'show_follow_button',
                [
                    'label'         => __( 'Show Follow Button', 'ht-instagram' ),
                    'type'          => Controls_Manager::SWITCHER,
                    'label_on'      => __( 'Show', 'ht-instagram' ),
                    'label_off'     => __( 'Hide', 'ht-instagram' ),
                    'return_value'  => 'yes',
                    'default'       => 'yes',
                ]
            );

            $this->add_control(
                'slider_on',
                [
                    'label'         => __( 'Slider', 'ht-instagram' ),
                    'type'          => Controls_Manager::SWITCHER,
                    'label_on'      => __( 'On', 'ht-instagram' ),
                    'label_off'     => __( 'Off', 'ht-instagram' ),
                    'return_value'  => 'yes',
                    'default'       => 'no',
                ]
            );

            $this->add_control(
                'commentlike_pos',
                [
                    'label' => __( 'Like Comment Position', 'ht-instagram' ),
                    'type' => Controls_Manager::SELECT,
                    'default' => 'top',
                    'label_block' => true,
                    'options' => [
                        'top'     => __( 'Top', 'ht-instagram' ),
                        'middle'  => __( 'Middle', 'ht-instagram' ),
                        'bottom'  => __( 'Bottom', 'ht-instagram' ),
                    ],
                ]
            );

            $this->add_control(
                'zoomicon_type',
                [
                    'label' => esc_html__('Zoom Icon Type','ht-instagram'),
                    'type' =>Controls_Manager::CHOOSE,
                    'options' =>[
                        'img' =>[
                            'title' =>__('Image','ht-instagram'),
                            'icon' =>'fa fa-picture-o',
                        ],
                        'icon' =>[
                            'title' =>__('Icon','ht-instagram'),
                            'icon' =>'fa fa-info',
                        ]
                    ],
                    'default' =>'img',
                    'condition' =>[
                        'show_light_box' =>'yes',
                    ],
                ]
            );

            $this->add_control(
                'zoom_image',
                [
                    'label' => __('Image','ht-instagram'),
                    'type'=>Controls_Manager::MEDIA,
                    'dynamic' => [
                        'active' => true,
                    ],
                    'condition' => [
                        'show_light_box' =>'yes',
                        'zoomicon_type' => 'img',
                    ]
                ]
            );

            $this->add_group_control(
                Group_Control_Image_Size::get_type(),
                [
                    'name' => 'zoom_imagesize',
                    'default' => 'large',
                    'separator' => 'none',
                    'condition' => [
                        'show_light_box' =>'yes',
                        'zoomicon_type' => 'img',
                    ]
                ]
            );

            $this->add_control(
                'zoom_icon',
                [
                    'label' =>__('Zoom Icon','ht-instagram'),
                    'type'=>Controls_Manager::ICONS,
                    'default' => [
                        'value'=>'fas fa-plus',
                        'library' => 'solid',
                    ],
                    'condition' => [
                        'show_light_box' =>'yes',
                        'zoomicon_type' => 'icon',
                    ]
                ]
            );

            $this->add_control(
                'comment_icon',
                [
                    'label' =>__('Comment Icon','ht-instagram'),
                    'type'=>Controls_Manager::ICONS,
                    'default' => [
                        'value'=>'far fa-comment',
                        'library' => 'solid',
                    ],
                    'condition' => [
                        'show_comment' =>'yes',
                    ]
                ]
            );

            $this->add_control(
                'like_icon',
                [
                    'label' =>__('Like Icon','ht-instagram'),
                    'type'=>Controls_Manager::ICONS,
                    'default' => [
                        'value'=>'far fa-heart',
                        'library' => 'solid',
                    ],
                    'condition' => [
                        'show_like' =>'yes',
                    ]
                ]
            );

            $this->add_control(
                'flow_button_icon',
                [
                    'label' =>__('Flow Button Icon','ht-instagram'),
                    'type'=>Controls_Manager::ICONS,
                    'default' => [
                        'value'=>'fab fa-instagram',
                        'library' => 'solid',
                    ],
                    'condition' => [
                        'show_follow_button' =>'yes',
                    ]
                ]
            );            

            $this->add_control(
                'flow_button_txt',
                [
                    'label' => __( 'Flow Button Prefix', 'ht-instagram' ),
                    'type' => Controls_Manager::TEXT,
                    'default' => __( 'Follow @', 'ht-instagram' ),
                    'condition' => [
                        'show_follow_button' =>'yes',
                    ]
                ]
            );
             $this->add_control(
                'gutter_space',
                [
                    'label' => __( 'Gutter Space', 'ht-instagram' ),
                    'type' => Controls_Manager::SLIDER,
                    'default' => [
                        'size' => 5,
                        'unit' => 'px',
                    ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 500,
                        ],
                    ],
                ]
            );
        
        $this->end_controls_section();

        // Slider setting
        $this->start_controls_section(
            'instagram_slider_option',
            [
                'label' => esc_html__( 'Slider Option', 'ht-instagram' ),
                'condition' => [
                    'slider_on' => 'yes',
                ]
            ]
        );

            $this->add_control(
                'slitems',
                [
                    'label' => esc_html__( 'Slider Items', 'ht-instagram' ),
                    'type' => Controls_Manager::NUMBER,
                    'min' => 1,
                    'max' => 100,
                    'step' => 1,
                    'default' => 8,
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'slrows',
                [
                    'label' => esc_html__( 'Slider Row', 'ht-instagram' ),
                    'type' => Controls_Manager::NUMBER,
                    'min' => 1,
                    'max' => 50,
                    'step' => 1,
                    'default' => 2,
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'slarrows',
                [
                    'label' => esc_html__( 'Slider Arrow', 'ht-instagram' ),
                    'type' => Controls_Manager::SWITCHER,
                    'return_value' => 'yes',
                    'default' => 'yes',
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'slprevicon',
                [
                    'label' => __( 'Previous icon', 'ht-instagram' ),
                    'type' => Controls_Manager::ICONS,
                    'default' => [
                        'value'=>'fas fa-angle-left',
                        'library' => 'solid',
                    ],
                    'condition' => [
                        'slider_on' => 'yes',
                        'slarrows' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'slnexticon',
                [
                    'label' => __( 'Next icon', 'ht-instagram' ),
                    'type' => Controls_Manager::ICONS,
                    'default' => [
                        'value'=>'fas fa-angle-right',
                        'library' => 'solid',
                    ],
                    'condition' => [
                        'slider_on' => 'yes',
                        'slarrows' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'sldots',
                [
                    'label' => esc_html__( 'Slider dots', 'ht-instagram' ),
                    'type' => Controls_Manager::SWITCHER,
                    'return_value' => 'yes',
                    'default' => 'no',
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'slpause_on_hover',
                [
                    'type' => Controls_Manager::SWITCHER,
                    'label_off' => __('No', 'ht-instagram'),
                    'label_on' => __('Yes', 'ht-instagram'),
                    'return_value' => 'yes',
                    'default' => 'yes',
                    'label' => __('Pause on Hover?', 'ht-instagram'),
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'slcentermode',
                [
                    'label' => esc_html__( 'Center Mode', 'ht-instagram' ),
                    'type' => Controls_Manager::SWITCHER,
                    'return_value' => 'yes',
                    'default' => 'no',
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'slcenterpadding',
                [
                    'label' => esc_html__( 'Center padding', 'ht-instagram' ),
                    'type' => Controls_Manager::NUMBER,
                    'min' => 0,
                    'max' => 500,
                    'step' => 1,
                    'default' => 50,
                    'condition' => [
                        'slider_on' => 'yes',
                        'slcentermode' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'slautolay',
                [
                    'label' => esc_html__( 'Slider auto play', 'ht-instagram' ),
                    'type' => Controls_Manager::SWITCHER,
                    'return_value' => 'yes',
                    'separator' => 'before',
                    'default' => 'no',
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'slautoplay_speed',
                [
                    'label' => __('Autoplay speed', 'ht-instagram'),
                    'type' => Controls_Manager::NUMBER,
                    'default' => 3000,
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );


            $this->add_control(
                'slanimation_speed',
                [
                    'label' => __('Autoplay animation speed', 'ht-instagram'),
                    'type' => Controls_Manager::NUMBER,
                    'default' => 300,
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'slscroll_columns',
                [
                    'label' => __('Slider item to scroll', 'ht-instagram'),
                    'type' => Controls_Manager::NUMBER,
                    'min' => 1,
                    'max' => 10,
                    'step' => 1,
                    'default' => 1,
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'heading_tablet',
                [
                    'label' => __( 'Tablet', 'ht-instagram' ),
                    'type' => Controls_Manager::HEADING,
                    'separator' => 'after',
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'sltablet_display_columns',
                [
                    'label' => __('Slider Items', 'ht-instagram'),
                    'type' => Controls_Manager::NUMBER,
                    'min' => 1,
                    'max' => 8,
                    'step' => 1,
                    'default' => 1,
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'sltablet_scroll_columns',
                [
                    'label' => __('Slider item to scroll', 'ht-instagram'),
                    'type' => Controls_Manager::NUMBER,
                    'min' => 1,
                    'max' => 8,
                    'step' => 1,
                    'default' => 1,
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'sltablet_width',
                [
                    'label' => __('Tablet Resolution', 'ht-instagram'),
                    'description' => __('The resolution to tablet.', 'ht-instagram'),
                    'type' => Controls_Manager::NUMBER,
                    'default' => 750,
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'heading_mobile',
                [
                    'label' => __( 'Mobile Phone', 'ht-instagram' ),
                    'type' => Controls_Manager::HEADING,
                    'separator' => 'after',
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'slmobile_display_columns',
                [
                    'label' => __('Slider Items', 'ht-instagram'),
                    'type' => Controls_Manager::NUMBER,
                    'min' => 1,
                    'max' => 4,
                    'step' => 1,
                    'default' => 1,
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'slmobile_scroll_columns',
                [
                    'label' => __('Slider item to scroll', 'ht-instagram'),
                    'type' => Controls_Manager::NUMBER,
                    'min' => 1,
                    'max' => 4,
                    'step' => 1,
                    'default' => 1,
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

            $this->add_control(
                'slmobile_width',
                [
                    'label' => __('Mobile Resolution', 'ht-instagram'),
                    'description' => __('The resolution to mobile.', 'ht-instagram'),
                    'type' => Controls_Manager::NUMBER,
                    'default' => 480,
                    'condition' => [
                        'slider_on' => 'yes',
                    ]
                ]
            );

        $this->end_controls_section(); // Slider Option end

        // Item Style
        $this->start_controls_section(
            'htinsta_instagram_item_style_section',
            [
                'label' => __( 'Item', 'ht-instagram' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
            
            $this->add_group_control(
                Group_Control_Background::get_type(),
                [
                    'name' => 'instagram_item_background',
                    'label' => __( 'Background', 'ht-instagram' ),
                    'types' => [ 'classic', 'gradient' ],
                    'selector' => '{{WRAPPER}} .htinsta-instragram ul li',
                ]
            );

            $this->add_responsive_control(
                'instagram_item_margin',
                [
                    'label' => __( 'Margin', 'ht-instagram' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%', 'em' ],
                    'selectors' => [
                        '{{WRAPPER}} .htinsta-instragram ul.ht-instagram-instagram-list' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                    'separator' =>'before',
                ]
            );

            $this->add_responsive_control(
                'instagram_item_padding',
                [
                    'label' => __( 'Padding', 'ht-instagram' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%', 'em' ],
                    'selectors' => [
                        '{{WRAPPER}} .htinsta-instragram ul.ht-instagram-instagram-list li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_group_control(
                Group_Control_Border::get_type(),
                [
                    'name' => 'instagram_item_border',
                    'label' => __( 'Border', 'ht-instagram' ),
                    'selector' => '{{WRAPPER}} .htinsta-instragram ul li',
                ]
            );

            $this->add_responsive_control(
                'instagram_item_border_radius',
                [
                    'label' => esc_html__( 'Border Radius', 'ht-instagram' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'selectors' => [
                        '{{WRAPPER}} .htinsta-instragram ul li' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                    ],
                ]
            );

            $this->add_control(
                'instagram_item_overlay_color',
                [
                    'label' => __( 'Overlay Color', 'ht-instagram' ),
                    'type' => Controls_Manager::COLOR,
                    'scheme' => [
                        'type' => Scheme_Color::get_type(),
                        'value' => Scheme_Color::COLOR_1,
                    ],
                    'default' => 'rgba(0, 0, 0, 0.7)',
                    'selectors' => [
                        '{{WRAPPER}} .htinsta-instragram ul li .instagram-clip::before' => 'background-color: {{VALUE}};',
                    ],
                ]
            );

        $this->end_controls_section(); // Item Style end

        // Zoom icon Style
        $this->start_controls_section(
            'instagram_instagram_icon_style_section',
            [
                'label' => __( 'Zoom Icon', 'ht-instagram' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' =>[
                    'show_light_box' =>'yes',
                    'zoomicon_type'=>'icon',
                    'zoom_icon!'=>'',
                ]
            ]
        );

            $this->add_control(
                'icon_size',
                [
                    'label' => __( 'Font Size', 'ht-instagram' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%' ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 100,
                            'step' => 1,
                        ],
                        '%' => [
                            'min' => 0,
                            'max' => 100,
                        ],
                    ],
                    'default' => [
                        'unit' => 'px',
                        'size' => 24,
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .instagram-btn .zoom_icon' => 'font-size: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_control(
                'instagram_icon_color',
                [
                    'label' => __( 'Color', 'ht-instagram' ),
                    'type' => Controls_Manager::COLOR,
                    'scheme' => [
                        'type' => Scheme_Color::get_type(),
                        'value' => Scheme_Color::COLOR_1,
                    ],
                    'default' => '#ffffff',
                    'selectors' => [
                        '{{WRAPPER}} .instagram-btn .zoom_icon' => 'color: {{VALUE}};',
                    ],
                ]
            );

            $this->add_group_control(
                Group_Control_Background::get_type(),
                [
                    'name' => 'instagram_icon_background',
                    'label' => __( 'Background', 'ht-instagram' ),
                    'types' => [ 'classic', 'gradient' ],
                    'selector' => '{{WRAPPER}} .htinsta-instragram ul.ht-instagram-instagram-list .zoom_icon',
                ]
            );

            $this->add_responsive_control(
                'instagram_icon_padding',
                [
                    'label' => __( 'Padding', 'ht-instagram' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%', 'em' ],
                    'selectors' => [
                        '{{WRAPPER}} .htinsta-instragram ul.ht-instagram-instagram-list .zoom_icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_group_control(
                Group_Control_Border::get_type(),
                [
                    'name' => 'instagram_icon_border',
                    'label' => __( 'Border', 'ht-instagram' ),
                    'selector' => '{{WRAPPER}} .htinsta-instragram ul.ht-instagram-instagram-list .zoom_icon',
                ]
            );

            $this->add_responsive_control(
                'instagram_icon_border_radius',
                [
                    'label' => esc_html__( 'Border Radius', 'ht-instagram' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'selectors' => [
                        '{{WRAPPER}} .htinsta-instragram ul.ht-instagram-instagram-list .zoom_icon' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                    ],
                ]
            );

        $this->end_controls_section(); // Zoom icon Style end

        // Like Comment
        $this->start_controls_section(
            'htinstagram_commentlike_style_section',
            [
                'label' => __( 'Comment & Like', 'ht-instagram' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

            $this->add_group_control(
                Group_Control_Background::get_type(),
                [
                    'name' => 'instagram_commentlike_background',
                    'label' => __( 'Background', 'ht-instagram' ),
                    'types' => [ 'classic', 'gradient' ],
                    'selector' => '{{WRAPPER}} .instagram-like-comment',
                ]
            );

            $this->add_responsive_control(
                'instagram_commentlike_padding',
                [
                    'label' => __( 'Padding', 'ht-instagram' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%', 'em' ],
                    'selectors' => [
                        '{{WRAPPER}} .instagram-like-comment' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_group_control(
                Group_Control_Border::get_type(),
                [
                    'name' => 'instagram_commentlike_border',
                    'label' => __( 'Border', 'ht-instagram' ),
                    'selector' => '{{WRAPPER}} .instagram-like-comment',
                ]
            );

            $this->add_responsive_control(
                'instagram_commentlike_border_radius',
                [
                    'label' => esc_html__( 'Border Radius', 'ht-instagram' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'selectors' => [
                        '{{WRAPPER}} .instagram-like-comment' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                    ],
                ]
            );

            $this->add_control(
                'commentlike_size',
                [
                    'label' => __( 'Font Size', 'ht-instagram' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%' ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 100,
                            'step' => 1,
                        ],
                        '%' => [
                            'min' => 0,
                            'max' => 100,
                        ],
                    ],
                    'default' => [
                        'unit' => 'px',
                        'size' => 16,
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .instagram-like-comment span' => 'font-size: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_control(
                'instagram_commentlike_color',
                [
                    'label' => __( 'Color', 'ht-instagram' ),
                    'type' => Controls_Manager::COLOR,
                    'scheme' => [
                        'type' => Scheme_Color::get_type(),
                        'value' => Scheme_Color::COLOR_1,
                    ],
                    'default' => '#ffffff',
                    'selectors' => [
                        '{{WRAPPER}} .instagram-like-comment span' => 'color: {{VALUE}};',
                    ],
                ]
            );
        
        $this->end_controls_section(); // Like Comment

        // Follow Button
        $this->start_controls_section(
            'htinstagram_follow_style_section',
            [
                'label' => __( 'Follow Button', 'ht-instagram' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' =>[
                    'show_follow_button' =>'yes',
                ]
            ]
        );

             $this->add_group_control(
                Group_Control_Typography::get_type(),
                [
                    'name' => 'htinstagram_follow_typography',
                    'scheme' => Scheme_Typography::TYPOGRAPHY_1,
                    'selector' => '{{WRAPPER}} a.instagram_follow_btn span',
                ]
            );

            $this->add_group_control(
                Group_Control_Background::get_type(),
                [
                    'name' => 'htinstagram_follow_background',
                    'label' => __( 'Background', 'ht-instagram' ),
                    'types' => [ 'classic', 'gradient' ],
                    'selector' => '{{WRAPPER}} a.instagram_follow_btn',
                ]
            );

            $this->add_responsive_control(
                'htinstagram_follow_padding',
                [
                    'label' => __( 'Padding', 'ht-instagram' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%', 'em' ],
                    'selectors' => [
                        '{{WRAPPER}} a.instagram_follow_btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            
            $this->add_group_control(
                Group_Control_Border::get_type(),
                [
                    'name' => 'htinstagram_follow_border',
                    'label' => __( 'Border', 'ht-instagram' ),
                    'selector' => '{{WRAPPER}} a.instagram_follow_btn',
                ]
            );

            $this->add_responsive_control(
                'htinstagram_follow_border_radius',
                [
                    'label' => esc_html__( 'Border Radius', 'ht-instagram' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'selectors' => [
                        '{{WRAPPER}} a.instagram_follow_btn' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                    ],
                ]
            );

            $this->add_control(
                'htinstagram_follow_icon_size',
                [
                    'label' => __( 'Icon Font Size', 'ht-instagram' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%' ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 100,
                            'step' => 1,
                        ],
                        '%' => [
                            'min' => 0,
                            'max' => 100,
                        ],
                    ],
                    'default' => [
                        'unit' => 'px',
                        'size' => 16,
                    ],
                    'selectors' => [
                        '{{WRAPPER}} a.instagram_follow_btn i' => 'font-size: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_control(
                'htinstagram_follow_icon_color',
                [
                    'label' => __( 'Icon Color', 'ht-instagram' ),
                    'type' => Controls_Manager::COLOR,
                    'scheme' => [
                        'type' => Scheme_Color::get_type(),
                        'value' => Scheme_Color::COLOR_1,
                    ],
                    'default' => '#ffffff',
                    'selectors' => [
                        '{{WRAPPER}} a.instagram_follow_btn i' => 'color: {{VALUE}};',
                    ],
                ]
            );

            $this->add_group_control(
                Group_Control_Background::get_type(),
                [
                    'name' => 'htinstagram_follow_icon_background',
                    'label' => __( 'Background', 'ht-instagram' ),
                    'types' => [ 'classic', 'gradient' ],
                    'selector' => '{{WRAPPER}} a.instagram_follow_btn i',
                ]
            );
        
        $this->end_controls_section(); // Like Comment


        // Style instagram arrow style start
        $this->start_controls_section(
            'ht-instagram_instagram_arrow_style',
            [
                'label'     => __( 'Arrow', 'ht-instagram' ),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' =>[
                    'slider_on' => 'yes',
                    'slarrows'  => 'yes',
                ],
            ]
        );
            
            $this->start_controls_tabs( 'instagram_arrow_style_tabs' );

                // Normal tab Start
                $this->start_controls_tab(
                    'instagram_arrow_style_normal_tab',
                    [
                        'label' => __( 'Normal', 'ht-instagram' ),
                    ]
                );

                    $this->add_control(
                        'ht-instagram_instagram_arrow_color',
                        [
                            'label' => __( 'Color', 'ht-instagram' ),
                            'type' => Controls_Manager::COLOR,
                            'scheme' => [
                                'type' => Scheme_Color::get_type(),
                                'value' => Scheme_Color::COLOR_1,
                            ],
                            'default' => '#ffffff',
                            'selectors' => [
                                '{{WRAPPER}} .ht-instagram-instragram .slick-arrow' => 'color: {{VALUE}};',
                            ],
                        ]
                    );

                    $this->add_control(
                        'ht-instagram_instagram_arrow_fontsize',
                        [
                            'label' => __( 'Font Size', 'ht-instagram' ),
                            'type' => Controls_Manager::SLIDER,
                            'size_units' => [ 'px', '%' ],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 100,
                                    'step' => 1,
                                ],
                                '%' => [
                                    'min' => 0,
                                    'max' => 100,
                                ],
                            ],
                            'default' => [
                                'unit' => 'px',
                                'size' => 20,
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .ht-instagram-instragram .slick-arrow' => 'font-size: {{SIZE}}{{UNIT}};',
                            ],
                        ]
                    );

                    $this->add_group_control(
                        Group_Control_Background::get_type(),
                        [
                            'name' => 'instagram_arrow_background',
                            'label' => __( 'Background', 'ht-instagram' ),
                            'types' => [ 'classic', 'gradient' ],
                            'selector' => '{{WRAPPER}} .ht-instagram-instragram .slick-arrow',
                        ]
                    );

                    $this->add_group_control(
                        Group_Control_Border::get_type(),
                        [
                            'name' => 'ht-instagram_instagram_arrow_border',
                            'label' => __( 'Border', 'ht-instagram' ),
                            'selector' => '{{WRAPPER}} .ht-instagram-instragram .slick-arrow',
                        ]
                    );

                    $this->add_responsive_control(
                        'ht-instagram_instagram_arrow_border_radius',
                        [
                            'label' => esc_html__( 'Border Radius', 'ht-instagram' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'selectors' => [
                                '{{WRAPPER}} .ht-instagram-instragram .slick-arrow' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                            ],
                        ]
                    );

                    $this->add_control(
                        'ht-instagram_instagram_arrow_height',
                        [
                            'label' => __( 'Height', 'ht-instagram' ),
                            'type' => Controls_Manager::SLIDER,
                            'size_units' => [ 'px', '%' ],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 1000,
                                    'step' => 1,
                                ],
                                '%' => [
                                    'min' => 0,
                                    'max' => 100,
                                ],
                            ],
                            'default' => [
                                'unit' => 'px',
                                'size' => 30,
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .ht-instagram-instragram .slick-arrow' => 'height: {{SIZE}}{{UNIT}};',
                            ],
                        ]
                    );

                    $this->add_control(
                        'ht-instagram_instagram_arrow_width',
                        [
                            'label' => __( 'Width', 'ht-instagram' ),
                            'type' => Controls_Manager::SLIDER,
                            'size_units' => [ 'px', '%' ],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 1000,
                                    'step' => 1,
                                ],
                                '%' => [
                                    'min' => 0,
                                    'max' => 100,
                                ],
                            ],
                            'default' => [
                                'unit' => 'px',
                                'size' => 30,
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .ht-instagram-instragram .slick-arrow' => 'width: {{SIZE}}{{UNIT}};',
                            ],
                        ]
                    );

                    $this->add_responsive_control(
                        'ht-instagram_instagram_arrow_padding',
                        [
                            'label' => __( 'Padding', 'ht-instagram' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'size_units' => [ 'px', '%', 'em' ],
                            'selectors' => [
                                '{{WRAPPER}} .ht-instagram-instragram .slick-arrow' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ],
                            'separator' =>'before',
                        ]
                    );

                $this->end_controls_tab(); // Normal tab end

                // Hover tab Start
                $this->start_controls_tab(
                    'instagram_arrow_style_hover_tab',
                    [
                        'label' => __( 'Hover', 'ht-instagram' ),
                    ]
                );

                    $this->add_control(
                        'ht-instagram_instagram_arrow_hover_color',
                        [
                            'label' => __( 'Color', 'ht-instagram' ),
                            'type' => Controls_Manager::COLOR,
                            'scheme' => [
                                'type' => Scheme_Color::get_type(),
                                'value' => Scheme_Color::COLOR_1,
                            ],
                            'default' => '#ffffff',
                            'selectors' => [
                                '{{WRAPPER}} .ht-instagram-instragram .slick-arrow:hover' => 'color: {{VALUE}};',
                            ],
                        ]
                    );

                    $this->add_group_control(
                        Group_Control_Background::get_type(),
                        [
                            'name' => 'instagram_arrow_hover_background',
                            'label' => __( 'Background', 'ht-instagram' ),
                            'types' => [ 'classic', 'gradient' ],
                            'selector' => '{{WRAPPER}} .ht-instagram-instragram .slick-arrow:hover',
                        ]
                    );

                    $this->add_group_control(
                        Group_Control_Border::get_type(),
                        [
                            'name' => 'ht-instagram_instagram_arrow_hover_border',
                            'label' => __( 'Border', 'ht-instagram' ),
                            'selector' => '{{WRAPPER}} .ht-instagram-instragram .slick-arrow:hover',
                        ]
                    );

                    $this->add_responsive_control(
                        'ht-instagram_instagram_arrow_hover_border_radius',
                        [
                            'label' => esc_html__( 'Border Radius', 'ht-instagram' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'selectors' => [
                                '{{WRAPPER}} .ht-instagram-instragram .slick-arrow:hover' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                            ],
                        ]
                    );

                $this->end_controls_tab(); // Hover tab end

            $this->end_controls_tabs();

        $this->end_controls_section(); // Style instagram arrow style end


        // Style instagram Dots style start
        $this->start_controls_section(
            'ht-instagram_instagram_dots_style',
            [
                'label'     => __( 'Pagination', 'ht-instagram' ),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' =>[
                    'slider_on' => 'yes',
                    'sldots'  => 'yes',
                ],
            ]
        );
            
            $this->start_controls_tabs( 'instagram_dots_style_tabs' );

                // Normal tab Start
                $this->start_controls_tab(
                    'instagram_dots_style_normal_tab',
                    [
                        'label' => __( 'Normal', 'ht-instagram' ),
                    ]
                );

                    $this->add_group_control(
                        Group_Control_Background::get_type(),
                        [
                            'name' => 'instagram_dots_background',
                            'label' => __( 'Background', 'ht-instagram' ),
                            'types' => [ 'classic', 'gradient' ],
                            'selector' => '{{WRAPPER}} .ht-instagram-instragram .slick-dots li',
                        ]
                    );

                    $this->add_group_control(
                        Group_Control_Border::get_type(),
                        [
                            'name' => 'ht-instagram_instagram_dots_border',
                            'label' => __( 'Border', 'ht-instagram' ),
                            'selector' => '{{WRAPPER}} .ht-instagram-instragram .slick-dots li',
                        ]
                    );

                    $this->add_responsive_control(
                        'ht-instagram_instagram_dots_border_radius',
                        [
                            'label' => esc_html__( 'Border Radius', 'ht-instagram' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'selectors' => [
                                '{{WRAPPER}} .ht-instagram-instragram .slick-dots li' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                            ],
                        ]
                    );

                    $this->add_control(
                        'ht-instagram_instagram_dots_height',
                        [
                            'label' => __( 'Height', 'ht-instagram' ),
                            'type' => Controls_Manager::SLIDER,
                            'size_units' => [ 'px', '%' ],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 1000,
                                    'step' => 1,
                                ],
                                '%' => [
                                    'min' => 0,
                                    'max' => 100,
                                ],
                            ],
                            'default' => [
                                'unit' => 'px',
                                'size' => 15,
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .ht-instagram-instragram .slick-dots li' => 'height: {{SIZE}}{{UNIT}};',
                            ],
                        ]
                    );

                    $this->add_control(
                        'ht-instagram_instagram_dots_width',
                        [
                            'label' => __( 'Width', 'ht-instagram' ),
                            'type' => Controls_Manager::SLIDER,
                            'size_units' => [ 'px', '%' ],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 1000,
                                    'step' => 1,
                                ],
                                '%' => [
                                    'min' => 0,
                                    'max' => 100,
                                ],
                            ],
                            'default' => [
                                'unit' => 'px',
                                'size' => 15,
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .ht-instagram-instragram .slick-dots li' => 'width: {{SIZE}}{{UNIT}} !important;',
                            ],
                        ]
                    );

                $this->end_controls_tab(); // Normal tab end

                // Hover tab Start
                $this->start_controls_tab(
                    'instagram_dots_style_hover_tab',
                    [
                        'label' => __( 'Active', 'ht-instagram' ),
                    ]
                );

                    $this->add_group_control(
                        Group_Control_Background::get_type(),
                        [
                            'name' => 'instagram_dots_hover_background',
                            'label' => __( 'Background', 'ht-instagram' ),
                            'types' => [ 'classic', 'gradient' ],
                            'selector' => '{{WRAPPER}} .ht-instagram-instragram .slick-dots li.slick-active',
                        ]
                    );

                    $this->add_group_control(
                        Group_Control_Border::get_type(),
                        [
                            'name' => 'ht-instagram_instagram_dots_hover_border',
                            'label' => __( 'Border', 'ht-instagram' ),
                            'selector' => '{{WRAPPER}} .ht-instagram-instragram .slick-dots li.slick-active',
                        ]
                    );

                    $this->add_responsive_control(
                        'ht-instagram_instagram_dots_hover_border_radius',
                        [
                            'label' => esc_html__( 'Border Radius', 'ht-instagram' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'selectors' => [
                                '{{WRAPPER}} .ht-instagram-instragram .slick-dots li.slick-active' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                            ],
                        ]
                    );

                $this->end_controls_tab(); // Hover tab end

            $this->end_controls_tabs();

        $this->end_controls_section(); // Style instagram dots style end

    }

    protected function render( $instance = [] ) {

        $settings   = $this->get_settings_for_display();
        $id         = $this->get_id();

        $this->add_render_attribute( 'htinsta_instragram', 'class', 'htinsta-instragram' );
        $this->add_render_attribute( 'htinsta_instragram', 'class', 'htinsta-style-'.$settings['instagram_style'] );
        $imagesize = (int)$settings['instagram_image_size'];

        $limit      = !empty( $settings['limit'] ) ? $settings['limit'] : 8;
        $username   = !empty( $settings['username'] ) ? $settings['username'] : 'portfolio.devitems';
        $profile_link  = 'https://www.instagram.com/'.$username;

        
        if( $settings['slider_on'] == 'yes' ){
            
            $slider_settings = [
                'arrows' => ('yes' === $settings['slarrows']),
                'arrow_prev_txt' => HTInstagram_Icon_manager::render_icon( $settings['slprevicon'], [ 'aria-hidden' => 'true' ] ),
                'arrow_next_txt' => HTInstagram_Icon_manager::render_icon( $settings['slnexticon'], [ 'aria-hidden' => 'true' ] ),
                'dots' => ('yes' === $settings['sldots']),
                'autoplay' => ('yes' === $settings['slautolay']),
                'autoplay_speed' => absint($settings['slautoplay_speed']),
                'animation_speed' => absint($settings['slanimation_speed']),
                'pause_on_hover' => ('yes' === $settings['slpause_on_hover']),
                'center_mode' => ( 'yes' === $settings['slcentermode']),
                'center_padding' => absint($settings['slcenterpadding']),
            ];

            $slider_responsive_settings = [
                'display_columns' => $settings['slitems'],
                'scroll_columns' => $settings['slscroll_columns'],
                'tablet_width' => $settings['sltablet_width'],
                'tablet_display_columns' => $settings['sltablet_display_columns'],
                'tablet_scroll_columns' => $settings['sltablet_scroll_columns'],
                'mobile_width' => $settings['slmobile_width'],
                'mobile_display_columns' => $settings['slmobile_display_columns'],
                'mobile_scroll_columns' => $settings['slmobile_scroll_columns'],

            ];

            $slider_settings = array_merge( $slider_settings, $slider_responsive_settings );
        }else{
            $slider_settings = [];
        }
       
        ?>
            <div <?php echo $this->get_render_attribute_string('htinsta_instragram'); ?>  >

                <div id="ht-instagram-instagram-list-<?php echo $id; ?>"></div>

                <?php 
                    if( $settings['show_follow_button'] == 'yes' ): 
                        $flowtxt = $settings['flow_button_txt'].' '.$username;
                ?>
                    <a class="instagram_follow_btn" href="<?php echo esc_url( $profile_link ); ?>" target="_blank">
                        <?php echo HTInstagram_Icon_manager::render_icon( $settings['flow_button_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                        <span><?php echo esc_html__( $flowtxt, 'ht-instagram' );?></span>
                    </a>
                <?php endif; ?>

            </div>

            <?php
                $zoo_image = '';
                if( !empty( $settings['zoom_image'] ) && $settings['zoomicon_type'] == 'img' ){
                    $zoo_image = Group_Control_Image_Size::get_attachment_image_html( $settings, 'zoom_imagesize', 'zoom_image' );
                }else{
                    $zoo_image = sprintf('<span class="zoom_icon">%1$s</span>', HTInstagram_Icon_manager::render_icon( $settings['zoom_icon'], [ 'aria-hidden' => 'true' ] ) );
                }
            ?>            


            <script type="text/javascript">
                ;jQuery(document).ready(function($) {
                'use strict';

                    var limit       = <?php echo $limit; ?>,
                        id          = '<?php echo $id; ?>',
                        username    = '<?php echo $username; ?>',
                        img_size    = <?php echo $imagesize; ?>,
                        slider_on   = '<?php echo $settings['slider_on']; ?>';

                    // Meta Option
                    var comment  = '<?php echo $settings['show_comment']; ?>',
                        like     = '<?php echo $settings['show_like']; ?>',
                        lightbox = '<?php echo $settings['show_light_box']; ?>',
                        like_icon = '<?php echo HTInstagram_Icon_manager::render_icon( $settings['like_icon'], [ 'aria-hidden' => 'true' ] ); ?>',
                        comment_icon = '<?php echo HTInstagram_Icon_manager::render_icon( $settings['comment_icon'], [ 'aria-hidden' => 'true' ] ); ?>',
                        zoo_image = '<?php echo $zoo_image; ?>',
                        lazy_load = '<?php echo $settings['lazy_load']; ?>';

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
                        var html = "<ul class='ht-instagram-instagram-list'>";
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

                            html += '<li>';
                                html += "<a href='" + url + "' rel='noopener' target='_blank'>";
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
                                prevArrow: '<button class="ht-instagram-carosul-prev">'+arrow_prev_txt+'</button>',
                                nextArrow: '<button class="ht-instagram-carosul-next">'+arrow_next_txt+'</button>',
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
    }
}

Plugin::instance()->widgets_manager->register_widget_type( new HTinstragram_Elementor_Widget_Instagram() );