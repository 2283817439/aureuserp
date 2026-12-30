<?php

return [
    'navigation' => [
        'title' => '团队',
    ],

    'form' => [
        'name'    => '名称',
        'company' => '公司',
        'users'   => '团队成员',
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'company'    => '公司',
            'users'      => '团队成员',
            'created-at' => '创建时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '团队已更新',
                    'body'  => '团队已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '团队已恢复',
                    'body'  => '团队已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '团队已删除',
                    'body'  => '团队已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '团队已强制删除',
                        'body'  => '团队已成功强制删除。',
                    ],
                    'error' => [
                        'title' => '团队无法强制删除',
                        'body'  => '该团队正在使用中，无法强制删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '团队已恢复',
                    'body'  => '这些团队已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '团队已删除',
                    'body'  => '这些团队已成功删除。',
                ],
            ],
        ],
    ],
];
