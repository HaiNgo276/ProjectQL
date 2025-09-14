<?php
return [
    'image' => [
        'disk' => 'public',
        'max_size' => 1 * 2014,
        'allowed_mime_types' => [
            'jpeg',
            'jpg',
            'png',
            'webg',
            'svg',
            'gif'
        ],
        'base_path' => 'uploads',
        'pipeLines' => [
            'default' => [
                'generate_filename' => [
                    'enabled' => true
                ],
                'resize' => [
                    'enabled' => false
                ],
                'optimize' => [
                    'enabled' => true,
                    'quality' => 90
                ],
                // 'encode' => [
                //     'enabled' => true
                // ],
                'storage' => [
                    'enabled' => true
                ]
            ]
        ]
    ],
    'media' => [],
    'file' => []

];