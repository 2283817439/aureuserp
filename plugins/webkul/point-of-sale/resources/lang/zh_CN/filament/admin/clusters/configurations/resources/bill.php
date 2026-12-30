<?php

return [
    'navigation' => [
        'title' => '硬币/纸币',
        'group' => '收银台',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'name'                           => '名称',
                    'value'                          => '硬币/纸币面额',
                    'is-for-all-configs'             => '适用于所有收银台',
                    'is-for-all-configs-helper-text' => '如勾选，此硬币/纸币将在所有收银台可用。',
                    'configs'                        => '收银台',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'               => '名称',
            'value'              => '硬币/纸币面额',
            'is-for-all-configs' => '适用于所有收银台',
            'configs'            => '收银台',
            'company'            => '公司',
        ],
    ],
];
