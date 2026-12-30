<?php

return [
    'navigation' => [
        'title' => '类别',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用信息',

                'fields' => [
                    'name'       => '名称',
                    'technician' => '负责人',
                    'company'    => '公司',
                    'note'       => '备注',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'technician' => '负责人',
            'company'    => '公司',
            'created-at' => '创建时间',
        ],

        'groups' => [
            'technician' => '负责人',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '类别已更新',
                    'body'  => '类别已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '类别已删除',
                    'body'  => '类别已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '类别已删除',
                    'body'  => '类别已成功删除。',
                ],
            ],
        ],

        'empty-state' => [
            'create' => [
                'notification' => [
                    'title' => '类别已创建',
                    'body'  => '类别已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用信息',

                'entries' => [
                    'name'       => '名称',
                    'technician' => '负责人',
                    'company'    => '公司',
                    'note'       => '备注',
                ],
            ],
        ],
    ],
];
