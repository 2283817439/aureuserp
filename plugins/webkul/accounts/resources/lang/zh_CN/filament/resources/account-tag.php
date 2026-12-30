<?php

return [
    'form' => [
        'fields' => [
            'color'         => '颜色',
            'country'       => '国家',
            'applicability' => '适用性',
            'name'          => '名称',
            'status'        => '状态',
            'tax-negate'    => '税项取反',
        ],
    ],

    'table' => [
        'columns' => [
            'color'         => '颜色',
            'country'       => '国家',
            'created-by'    => '创建人',
            'applicability' => '适用性',
            'name'          => '名称',
            'status'        => '状态',
            'tax-negate'    => '税项取反',
            'created-at'    => '创建时间',
            'updated-at'    => '更新时间',
            'deleted-at'    => '删除时间',
        ],

        'filters' => [
            'bank'           => '银行',
            'account-holder' => '账户持有人',
            'creator'        => '创建人',
            'can-send-money' => '可汇款',
        ],

        'groups' => [
            'country'       => '国家',
            'created-by'    => '创建人',
            'applicability' => '适用性',
            'name'          => '名称',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '账户标签已更新',
                    'body'  => '账户标签已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '账户标签已删除',
                    'body'  => '账户标签已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '账户标签已删除',
                    'body'  => '账户标签已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'color'         => '颜色',
            'country'       => '国家',
            'applicability' => '适用性',
            'name'          => '名称',
            'status'        => '状态',
            'tax-negate'    => '税项取反',
        ],
    ],
];
