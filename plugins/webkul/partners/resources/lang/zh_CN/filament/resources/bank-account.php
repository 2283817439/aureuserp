<?php

return [
    'navigation' => [
        'group' => '银行',
        'title' => '银行账户',
    ],

    'form' => [
        'account-number'     => '银行账号',
        'bank'               => '银行',
        'account-holder'     => '账户持有人',
        'can-send-money'     => '可汇款',
    ],

    'table' => [
        'columns' => [
            'account-number' => '银行账号',
            'bank'           => '银行',
            'account-holder' => '账户持有人',
            'send-money'     => '可汇款',
            'created-at'     => '创建时间',
            'updated-at'     => '更新时间',
            'deleted-at'     => '删除时间',
        ],

        'filters' => [
            'bank'           => '银行',
            'account-holder' => '账户持有人',
            'creator'        => '创建人',
            'can-send-money' => '可汇款',
        ],

        'groups' => [
            'bank'               => '银行',
            'can-send-money'     => '可汇款',
            'created-at'         => '创建时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '银行账户已更新',
                    'body'  => '银行账户已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '银行账户已恢复',
                    'body'  => '银行账户已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '银行账户已删除',
                    'body'  => '银行账户已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '银行账户已强制删除',
                    'body'  => '银行账户已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '银行账户已恢复',
                    'body'  => '银行账户已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '银行账户已删除',
                    'body'  => '银行账户已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '银行账户已强制删除',
                    'body'  => '银行账户已成功强制删除。',
                ],
            ],
        ],
    ],
];
