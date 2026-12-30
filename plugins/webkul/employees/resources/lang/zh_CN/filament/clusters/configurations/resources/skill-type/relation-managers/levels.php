<?php

return [
    'form' => [
        'name'          => '名称',
        'level'         => '等级',
        'default-level' => '默认等级',
    ],

    'table' => [
        'columns' => [
            'name'          => '名称',
            'level'         => '等级',
            'default-level' => '默认等级',
            'created-at'    => '创建时间',
            'updated-at'    => '更新时间',
        ],

        'groups' => [
            'created-at' => '创建时间',
        ],

        'filters' => [
            'deleted-records' => '已删除记录',
        ],

        'actions' => [
            'create' => [
                'notification' => [
                    'title' => '技能等级已创建',
                    'body'  => '技能等级已成功创建。',
                ],
            ],

            'edit' => [
                'notification' => [
                    'title' => '技能等级已更新',
                    'body'  => '技能等级已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '技能等级已恢复',
                    'body'  => '技能等级已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '技能等级已删除',
                    'body'  => '技能等级已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '技能等级已删除',
                    'body'  => '技能已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '技能等级已强制删除',
                    'body'  => '技能已成功强制删除。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '技能等级已强制恢复',
                    'body'  => '技能已成功强制恢复。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'name'          => '名称',
            'level'         => '等级',
            'default-level' => '默认等级',
        ],
    ],
];
