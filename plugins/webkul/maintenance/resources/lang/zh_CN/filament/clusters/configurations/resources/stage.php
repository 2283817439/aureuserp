<?php

return [
    'navigation' => [
        'title' => '阶段',
    ],

    'form' => [
        'fields' => [
            'name' => '名称',
            'done' => '已完成',
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'done'       => '已完成',
            'created-at' => '创建时间',
        ],

        'groups' => [
            'done'       => '已完成',
            'created-at' => '创建时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '阶段已更新',
                    'body'  => '阶段已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '阶段已删除',
                    'body'  => '阶段已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '阶段已删除',
                    'body'  => '这些阶段已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用信息',

                'entries' => [
                    'name' => '名称',
                    'done' => '已完成',
                ],
            ],
        ],
    ],
];
