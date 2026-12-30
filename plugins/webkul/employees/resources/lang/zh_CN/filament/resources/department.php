<?php

return [
    'title' => '部门',

    'navigation' => [
        'title' => '部门',
    ],

    'global-search' => [
        'department-manager' => '经理',
        'company'            => '公司',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用信息',

                'fields' => [
                    'name'                => '名称',
                    'manager'             => '经理',
                    'parent-department'   => '上级部门',
                    'manager-placeholder' => '选择经理',
                    'company'             => '公司',
                    'company-placeholder' => '选择公司',
                    'color'               => '颜色',
                ],
            ],

            'additional' => [
                'title'       => '附加信息',
                'description' => '关于此部门的其他信息。',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'         => '名称',
            'manager-name' => '经理',
            'company-name' => '公司',
        ],

        'groups' => [
            'name'       => '名称',
            'manager'    => '经理',
            'company'    => '公司',
            'updated-at' => '更新时间',
            'created-at' => '创建时间',
        ],

        'filters' => [
            'name'         => '名称',
            'manager-name' => '经理',
            'company-name' => '公司',
            'updated-at'   => '更新时间',
            'created-at'   => '创建时间',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '部门已恢复',
                    'body'  => '部门已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '部门已删除',
                    'body'  => '部门已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '部门已彻底删除',
                    'body'  => '部门已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '部门已恢复',
                    'body'  => '部门已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '部门已删除',
                    'body'  => '部门已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '部门已彻底删除',
                    'body'  => '部门已成功强制删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'entries' => [
                    'name'            => '名称',
                    'manager'         => '经理',
                    'company'         => '公司',
                    'color'           => '颜色',
                    'hierarchy-title' => '部门组织',
                ],
            ],
        ],
    ],
];
