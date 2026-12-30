<?php

return [
    'navigation' => [
        'title' => '活动计划',
    ],

    'form' => [
        'name'   => '名称',
        'status' => '状态',
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'status'     => '状态',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'groups' => [
            'name'       => '名称',
            'status'     => '状态',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '活动计划已恢复',
                    'body'  => '活动计划已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '活动计划已删除',
                    'body'  => '活动计划已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '活动计划已强制删除',
                    'body'  => '活动计划已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '活动计划已恢复',
                    'body'  => '活动计划已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '活动计划已删除',
                    'body'  => '活动计划已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '活动计划已强制删除',
                    'body'  => '活动计划已成功强制删除。',
                ],
            ],
        ],

        'empty-state' => [
            'create' => [
                'notification' => [
                    'title' => '活动计划已创建',
                    'body'  => '活动计划已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'name'   => '名称',
        'status' => '状态',
    ],
];
