<?php

return [
    'navigation' => [
        'title' => '标签',
        'group' => '博客',
    ],

    'form' => [
        'name'  => '名称',
        'color' => '颜色',
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'color'      => '颜色',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '标签已更新',
                    'body'  => '标签已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '标签已恢复',
                    'body'  => '标签已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '标签已删除',
                    'body'  => '标签已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '标签已强制删除',
                    'body'  => '标签已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '标签已恢复',
                    'body'  => '标签已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '标签已删除',
                    'body'  => '标签已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '标签已强制删除',
                    'body'  => '标签已成功强制删除。',
                ],
            ],
        ],
    ],
];
