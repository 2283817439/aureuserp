<?php

return [
    'navigation' => [
        'title' => '行业',
    ],

    'form' => [
        'name'      => '名称',
        'full-name' => '全名',
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'full-name'  => '全名',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '行业已更新',
                    'body'  => '行业已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '行业已恢复',
                    'body'  => '行业已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '行业已删除',
                    'body'  => '行业已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '行业已强制删除',
                    'body'  => '行业已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '行业已恢复',
                    'body'  => '行业已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '行业已删除',
                    'body'  => '行业已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '行业已强制删除',
                    'body'  => '行业已成功强制删除。',
                ],
            ],
        ],
    ],
];
