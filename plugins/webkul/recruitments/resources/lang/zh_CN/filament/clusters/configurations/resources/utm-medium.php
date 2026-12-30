<?php

return [
    'title' => '媒介',

    'navigation' => [
        'title' => '媒介',
        'group' => 'UTM',
    ],

    'form' => [
        'fields' => [
            'name'             => '名称',
            'name-placeholder' => '输入媒介名称',
        ],
    ],

    'table' => [
        'columns' => [
            'id'         => 'ID',
            'name'       => '名称',
            'created-by' => '创建人',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'filters' => [
            'name'       => '名称',
            'created-by' => '创建人',
            'updated-at' => '更新时间',
            'created-at' => '创建时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '媒介已更新',
                    'body'  => '媒介已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '媒介已删除',
                    'body'  => '媒介已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '媒介已删除',
                    'body'  => '媒介已成功删除。',
                ],
            ],
        ],

        'empty-state-action' => [
            'create' => [
                'notification' => [
                    'title' => '媒介已创建',
                    'body'  => '媒介已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'name' => '名称',
    ],
];
