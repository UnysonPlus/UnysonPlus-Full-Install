<?php if ( ! defined( 'FW' ) ) {
    die( 'Forbidden' );
}

$options = [
    'tab_content' => [
        'title'   => __('Content', 'fw'),
        'type'    => 'tab',
        'options' => [
            'tabs' => [
                'type'          => 'addable-popup',
                'label'         => __( 'Tabs', 'fw' ),
                'popup-title'   => __( 'Add/Edit Tabs', 'fw' ),
                'desc'          => __( 'Create your tabs', 'fw' ),
                'template'      => '{{=tab_title}}',
                'popup-options' => [
                    'tab_title'   => [
                        'type'  => 'text',
                        'label' => __('Title', 'fw')
                    ],
                    'tab_content' => [
                        'type'  => 'textarea',
                        'label' => __('Content', 'fw')
                    ]
                ]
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
                        /* 'title_extra' => [
                            'type'  => 'text',
                            'label' => __('Some Title', 'fw'),
                            'desc'  => __('Write some heading title content', 'fw'),
                        ],
                        'title_extra_2' => [
                            'type'  => 'text',
                            'label' => __('Some Title2', 'fw'),
                            'desc'  => __('Write some heading title content', 'fw'),
                        ],*/
                    ]
                ),
            ],
        ],
    ],
];
