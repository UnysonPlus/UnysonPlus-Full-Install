<?php if (!defined('FW')) {
	die('Forbidden');
}

$options = array(
    'tab_layout' => array(
        'title'   => __('Layout', 'fw'),
        'type'    => 'tab',
        'options' => array(
            'is_fullwidth' => array(
                'label' => __('Full Width', 'fw'),
                'type'  => 'switch',
            ),
            'background_color' => array(
                'label' => __('Background Color', 'fw'),
                'desc'  => __('Please select the background color', 'fw'),
                'type'  => 'color-picker',
            ),
            'background_image' => array(
                'label'   => __('Background Image', 'fw'),
                'desc'    => __('Please select the background image', 'fw'),
                'type'    => 'background-image',
                'choices' => array(
                    // In future you can set predefined images
                ),
            ),
            'video' => array(
                'label' => __('Background Video', 'fw'),
                'desc'  => __('Insert Video URL to embed this video', 'fw'),
                'type'  => 'text',
            ),
        ),
    ),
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
);
