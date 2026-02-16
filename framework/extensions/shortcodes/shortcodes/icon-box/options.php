<?php if ( ! defined( 'FW' ) ) {
    die( 'Forbidden' );
}

$options = [
    'tab_content' => [
        'title'   => __('Content', 'fw'),
        'type'    => 'tab',
        'options' => [
            'style' => [
                'type'    => 'select',
                'label'   => __('Box Style', 'fw'),
                'choices' => [
                    'iconbox-1' => __('Icon above title', 'fw'),
                    'iconbox-2' => __('Icon inline with title', 'fw'),
                    'iconbox-3' => __('Icon left, text stacked', 'fw'),
                    'iconbox-4' => __('Icon right, text stacked', 'fw'),
                    'iconbox-5' => __('Icon in circle badge', 'fw'),
                    'iconbox-6' => __('Hover card style', 'fw'),
                    'iconbox-7' => __('Horizontal card with icon', 'fw'),
                ],
            ],

            'icon' => [
                'type'         => 'icon-v2',
                'label'        => __('Icon', 'fw'),
                'preview_size' => 'medium',
                'modal_size'   => 'medium',
            ],

            'title' => [
                'type'  => 'text',
                'label' => __('Title', 'fw'),
            ],

            'content' => [
                'type'  => 'textarea',
                'label' => __('Content', 'fw'),
                'desc'  => __('Enter the desired content', 'fw'),
            ],
        ],
    ],

    'tab_advanced' => [
        'title'   => __('Advanced', 'fw'),
        'type'    => 'tab',
        'options' => [
            'advanced_settings' => [
                'type'    => 'group',
                'options' => array_merge(
                    sc_get_advanced_tab(),
                    [
                        'icon_class' => [
                            'label' => __('Icon Class', 'fw'),
                            'desc'  => false,
                            'type'  => 'text',
                        ],
                        'title_class' => [
                            'label' => __('Title Class', 'fw'),
                            'desc'  => false,
                            'type'  => 'text',
                        ],
                        'content_class' => [
                            'label' => __('Content Class', 'fw'),
                            'desc'  => false,
                            'type'  => 'text',
                        ],
                    ]
                ),
            ],
        ],
    ],
];
