<?php

return [
    'permission-descriptions' => [
        'view_any'         => '列出并浏览所有记录。',
        'view'             => '详细查看单条记录。',
        'create'           => '创建新记录。',
        'update'           => '编辑并保存现有记录。',
        'delete'           => '删除单条记录。',
        'delete_any'       => '一次删除多条记录。',
        'force_delete'     => '永久删除一条记录。',
        'force_delete_any' => '永久删除多条记录。',
        'restore'          => '恢复一条已归档记录。',
        'restore_any'      => '恢复多条已归档记录。',
        'reorder'          => '更改记录的排序顺序。',
    ],

    'form' => [
        'fields' => [
            'web'     => '网络',
            'sanctum' => 'Sanctum',
        ],
    ],

    'notification' => [
        'system-role-delete' => [
            'title' => '系统角色无法删除',
            'body'  => '这是系统角色，无法删除。',
        ],
    ],

    'table' => [
        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '角色已删除',
                    'body'  => '角色已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '角色已删除',
                    'body'  => '所选角色已成功删除。',
                ],
            ],
        ],
    ],
];
