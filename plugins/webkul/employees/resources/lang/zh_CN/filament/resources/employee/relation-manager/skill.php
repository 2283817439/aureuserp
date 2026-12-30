<?php

return [
    'form' => [
        'sections' => [
            'fields' => [
                'skill-type'  => '技能类型',
                'skill'       => '技能',
                'skill-level' => '技能等级',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'skill-type'    => '技能类型',
            'skill'         => '技能',
            'skill-level'   => '技能等级',
            'level-percent' => '等级百分比',
            'created-by'    => '创建人',
            'user'          => '用户',
            'created-at'    => '创建时间',
        ],

        'groups' => [
            'skill-type' => '技能类型',
        ],

        'header-actions' => [
            'add-skill' => '添加技能',
        ],

        'filters' => [
            'activity-type'   => '活动类型',
            'activity-status' => '活动状态',
            'has-delay'       => '存在延迟',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '技能已更新',
                    'body'  => '技能已成功更新。',
                ],
            ],

            'create' => [
                'notification' => [
                    'title' => '技能已创建',
                    'body'  => '技能已成功创建。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '技能已删除',
                    'body'  => '技能已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '技能已删除',
                    'body'  => '技能已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'skill-type'    => '技能类型',
            'skill'         => '技能',
            'skill-level'   => '技能等级',
            'level-percent' => '等级百分比',
        ],
    ],
];
