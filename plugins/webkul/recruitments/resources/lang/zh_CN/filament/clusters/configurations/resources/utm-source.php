<?php

return [
    'title' => '来源',

    'navigation' => [
        'title' => '来源',
        'group' => 'UTM',
    ],

    'groups' => [
        'status'     => '状态',
        'created-by' => '创建人',
        'created-at' => '创建时间',
        'updated-at' => '更新时间',
    ],

    'form' => [
        'fields' => [
            'name'             => '名称',
            'name-placeholder' => '输入来源名称',
            'status'           => '状态',
        ],
    ],

    'table' => [
        'columns' => [
            'id'         => 'ID',
            'name'       => '名称',
            'status'     => '状态',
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
                    'title' => '来源已更新',
                    'body'  => '来源已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '来源已删除',
                    'body'  => '来源已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '来源已删除',
                    'body'  => '这些来源已成功删除。',
                ],
            ],
        ],

        'empty-state-action' => [
            'create' => [
                'notification' => [
                    'title' => '来源已创建',
                    'body'  => '来源已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'name' => '名称',
    ],
];
