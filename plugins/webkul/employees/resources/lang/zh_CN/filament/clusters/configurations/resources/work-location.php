<?php

return [
    'title' => '工作地点',

    'navigation' => [
        'title' => '工作地点',
        'group' => '员工',
    ],

    'form' => [
        'name'            => '名称',
        'company'         => '公司',
        'location-type'   => '库位类型',
        'location-number' => '库位编号',
        'status'          => '状态',
    ],

    'table' => [
        'columns' => [
            'id'              => 'ID',
            'name'            => '名称',
            'status'          => '状态',
            'company'         => '公司',
            'location-type'   => '库位类型',
            'location-number' => '库位编号',
            'deleted-at'      => '删除时间',
            'created-by'      => '创建人',
            'created-at'      => '创建时间',
            'updated-at'      => '更新时间',
        ],

        'filters' => [
            'name'            => '名称',
            'status'          => '状态',
            'created-by'      => '创建人',
            'company'         => '公司',
            'location-number' => '库位编号',
            'location-type'   => '库位类型',
            'updated-at'      => '更新时间',
            'created-at'      => '创建时间',
        ],

        'groups' => [
            'name'          => '名称',
            'status'        => '状态',
            'location-type' => '库位类型',
            'company'       => '公司',
            'created-by'    => '创建人',
            'created-at'    => '创建时间',
            'updated-at'    => '更新时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '工作地点已更新',
                    'body'  => '工作地点已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '工作地点已恢复',
                    'body'  => '工作地点已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '工作地点已删除',
                    'body'  => '工作地点已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '工作地点已强制删除',
                    'body'  => '工作地点已成功强制删除。',
                ],
            ],

            'empty-state' => [
                'notification' => [
                    'title' => '工作地点已创建',
                    'body'  => '工作地点已成功创建。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '工作地点已删除',
                    'body'  => '这些工作地点已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '工作地点已强制删除',
                    'body'  => '这些工作地点已成功强制删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'name'            => '名称',
        'company'         => '公司',
        'location-type'   => '库位类型',
        'location-number' => '库位编号',
        'status'          => '状态',
    ],
];
