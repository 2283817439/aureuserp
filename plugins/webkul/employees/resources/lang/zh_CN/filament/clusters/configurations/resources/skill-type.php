<?php

return [
    'title' => '技能类型',

    'navigation' => [
        'title' => '技能类型',
        'group' => '员工',
    ],

    'form' => [
        'sections' => [
            'fields' => [
                'name'             => '名称',
                'name-placeholder' => '输入技能类型名称',
                'color'            => '颜色',
                'status'           => '状态',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'id'         => 'ID',
            'name'       => '技能类型',
            'status'     => '状态',
            'color'      => '颜色',
            'skills'     => '技能',
            'levels'     => '等级',
            'created-by' => '创建人',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'filters' => [
            'skill-levels' => '技能等级',
            'skills'       => '技能',
            'created-by'   => '创建人',
            'status'       => '状态',
            'updated-at'   => '更新时间',
            'created-at'   => '创建时间',
        ],

        'groups' => [
            'name'       => '技能类型',
            'color'      => '颜色',
            'status'     => '状态',
            'created-by' => '创建人',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '技能类型已恢复',
                    'body'  => '技能类型已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '技能类型已删除',
                    'body'  => '技能类型已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '技能类型已恢复',
                    'body'  => '这些技能类型已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '技能类型已删除',
                    'body'  => '这些技能类型已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '技能类型已强制删除',
                    'body'  => '这些技能类型已成功强制删除。',
                ],
            ],
        ],

        'empty-state-actions' => [
            'create' => [
                'notification' => [
                    'title' => '技能类型',
                    'body'  => '这些技能类型已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'entries' => [
                'name'   => '技能类型',
                'color'  => '颜色',
                'status' => '状态',
            ],
        ],
    ],
];
