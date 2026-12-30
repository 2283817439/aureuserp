<?php

return [
    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',

                'fields' => [
                    'name'             => '名称',
                    'name-placeholder' => '例如 Lamps',
                    'parent'           => '上级',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'        => '名称',
            'full-name'   => '全名',
            'parent-path' => '上级路径',
            'parent'      => '上级',
            'creator'     => '创建人',
            'created-at'  => '创建时间',
            'created-at'  => '创建时间',
            'updated-at'  => '更新时间',
        ],

        'groups' => [
            'parent'     => '上级',
            'creator'    => '创建人',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'filters' => [
            'parent'  => '上级',
            'creator' => '创建人',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '类别已删除',
                        'body'  => '类别已成功删除。',
                    ],

                    'error' => [
                        'title' => '类别无法删除',
                        'body'  => '该类别正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '类别已删除',
                        'body'  => '类别已成功删除。',
                    ],

                    'error' => [
                        'title' => '分类无法删除',
                        'body'  => '类别因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用信息',

                'entries' => [
                    'name'        => '名称',
                    'parent'      => '上级类别',
                    'full_name'   => '完整类别名称',
                    'parent_path' => '分类路径',
                ],
            ],

            'record-information' => [
                'title' => '记录信息',

                'entries' => [
                    'creator'    => '创建人',
                    'created_at' => '创建时间',
                    'updated_at' => '最后更新时间',
                ],
            ],
        ],
    ],
];
