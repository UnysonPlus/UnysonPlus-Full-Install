<?php if ( ! defined( 'FW' ) ) {
    die( 'Forbidden' );
}

$options = [
    'tab_content' => [
        'title'   => __('Content', 'fw'),
        'type'    => 'tab',
        'options' => [
            'title'   => [
                'type'  => 'text',
                'label' => __('Title', 'fw'),
                'desc'  => __('This can be left blank', 'fw')
            ],
            'message' => [
                'type'  => 'textarea',
                'label' => __('Content', 'fw'),
                'desc'  => __('Enter some content for this Info Box', 'fw')
            ],
            'button_label' => [
                'label' => __('Button Label', 'fw'),
                'desc'  => __('This is the text that appears on your button', 'fw'),
                'type'  => 'text',
                'value' => 'Click'
            ],
            'button_link' => [
                'label' => __('Button Link', 'fw'),
                'desc'  => __('Where should your button link to', 'fw'),
                'type'  => 'text',
                'value' => '#'
            ],
            'button_target' => [
                'type'  => 'switch',
                'label' => __('Open Link in New Window', 'fw'),
                'desc'  => __('Select here if you want to open the linked page in a new window', 'fw'),
                'right-choice' => [
                    'value' => '_blank',
                    'label' => __('Yes', 'fw'),
                ],
                'left-choice' => [
                    'value' => '_self',
                    'label' => __('No', 'fw'),
                ],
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
