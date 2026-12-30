<?php

return [
    'title' => '属性',

    'form' => [
        'attribute' => '属性',
        'values'    => '值',
    ],

    'table' => [
        'description' => '警告：添加或删除属性将删除并重新创建现有变体，并导致其可能的自定义设置丢失。',

        'header-actions' => [
            'create' => [
                'label' => '添加属性',

                'notification' => [
                    'title' => '属性已创建',
                    'body'  => '属性已成功创建。',
                ],
            ],
        ],

        'columns' => [
            'attribute' => '属性',
            'values'    => '值',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '属性已更新',
                    'body'  => '属性已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '属性已删除',
                    'body'  => '属性已成功删除。',
                ],
            ],
        ],
    ],
];
