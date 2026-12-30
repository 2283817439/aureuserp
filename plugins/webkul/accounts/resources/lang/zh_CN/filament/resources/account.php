<?php

return [
    'global-search' => [
        'code' => '代码',
        'type' => '类型',
    ],

    'form' => [
        'sections' => [
            'fields' => [
                'code'                   => '代码',
                'account-name'           => '科目名称',
                'accounting'             => '会计',
                'account-type'           => '科目类型',
                'parent-account'         => '上级科目',
                'parent-account-helper'  => '选择现有账户以将其设为子账户。',
                'default-taxes'          => '默认税',
                'tags'                   => '标签',
                'journals'               => '日记账',
                'journals-helper'        => '根据所选账户类型自动建议。您可以覆盖此选择。',
                'currency'               => '货币',
                'deprecated'             => '已弃用',
                'reconcile'              => '允许对账',
                'non-trade'              => '非贸易',
                'companies'              => '公司',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'code'           => '代码',
            'account-name'   => '科目名称',
            'account-type'   => '科目',
            'parent-account' => '上级科目',
            'currency'       => '货币',
            'journals'       => '日记账',
            'reconcile'      => '允许对账',
        ],

        'grouping' => [
            'account-type' => '科目类型',
        ],

        'filters' => [
            'account-type'     => '科目类型',
            'parent-account'   => '上级科目',
            'allow-reconcile'  => '允许对账',
            'currency'         => '货币',
            'account-journals' => '日记账',
            'non-trade'        => '非贸易',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '账户已更新',
                    'body'  => '账户已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '账户已删除',
                        'body'  => '账户已成功删除。',
                    ],

                    'error' => [
                        'title' => '账户删除失败',
                        'body'  => '该账户因有关联的日记账明细而无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '账户已删除',
                        'body'  => '账户已成功删除。',
                    ],

                    'error' => [
                        'title' => '账户删除失败',
                        'body'  => '这些账户因有关联的日记账明细而无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'entries' => [
                'code'           => '代码',
                'account-name'   => '科目名称',
                'accounting'     => '会计',
                'account-type'   => '科目类型',
                'parent-account' => '上级科目',
                'sub-accounts'   => '子账户',
                'default-taxes'  => '默认税',
                'tags'           => '标签',
                'journals'       => '日记账',
                'currency'       => '货币',
                'deprecated'     => '已弃用',
                'reconcile'      => '对账',
                'non-trade'      => '非贸易',
            ],
        ],
    ],
];
