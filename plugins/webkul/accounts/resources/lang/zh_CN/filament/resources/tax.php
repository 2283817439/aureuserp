<?php

return [
    'form' => [
        'sections' => [
            'fields' => [
                'name'                         => '名称',
                'tax-type'                     => '税类型',
                'tax-computation'              => '税额计算',
                'tax-scope'                    => '税的适用范围',
                'status'                       => '状态',
                'amount'                       => '金额',
                'formula'                      => '公式',
                'formula-helper-text'          => '仅限算术：数字、+ - * / ( )、函数 :functions 以及以下变量：:variables',
                'children-taxes'               => '子税项',
                'children-taxes-helper-text'   => '此税的金额为其子税之和。',
                'children-taxes-type-mismatch' => '子税必须为 :type 税类型或无税类型。以下不符合：:taxes',
            ],

            'repeater' => [
                'invoice-repartition-lines' => [
                    'label' => '发票分摊行',
                ],

                'refund-repartition-lines' => [
                    'label' => '退款分摊行',
                ],

                'fields' => [
                    'type'           => '类型',
                    'factor-percent' => '系数 %',
                    'account'        => '科目',
                ],
            ],

            'field-set' => [
                'advanced-options' => [
                    'title' => '高级选项',

                    'fields' => [
                        'invoice-label'       => '发票标签',
                        'tax-group'           => '税组',
                        'country'             => '国家',
                        'include-in-price'    => '已包含在价格中',
                        'include-base-amount' => '影响后续税种的计税基数',
                        'is-base-affected'    => '计税基数受此前税种影响',
                    ],
                ],

                'fields' => [
                    'description' => '描述',
                    'legal-notes' => '法律声明',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'                   => '名称',
            'amount-type'            => '金额类型',
            'company'                => '公司',
            'tax-group'              => '税组',
            'country'                => '国家',
            'tax-type'               => '税类型',
            'tax-scope'              => '税的适用范围',
            'amount-type'            => '金额类型',
            'invoice-label'          => '发票标签',
            'tax-exigibility'        => '纳税义务发生时点',
            'price-include-override' => '含税价覆盖',
            'amount'                 => '金额',
            'status'                 => '状态',
            'include-base-amount'    => '包含基础金额',
            'is-base-affected'       => '基础金额是否受影响',
        ],

        'groups' => [
            'name'         => '名称',
            'company'      => '公司',
            'tax-group'    => '税组',
            'country'      => '国家',
            'created-by'   => '创建人',
            'type-tax-use' => '税务用途类型',
            'tax-scope'    => '税的适用范围',
            'amount-type'  => '金额类型',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '税已删除',
                        'body'  => '税已成功删除。',
                    ],

                    'error' => [
                        'title' => '税无法删除',
                        'body'  => '该税正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '税已删除',
                        'body'  => '这些税已成功删除。',
                    ],

                    'error' => [
                        'title' => '税无法删除',
                        'body'  => '这些税正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'pages' => [
            'create' => [
                'notifications' => [
                    'invalid-repartition-lines' => [
                        'title' => '无效的分摊行',
                    ],
                ],
            ],

            'edit' => [
                'notifications' => [
                    'invalid-repartition-lines' => [
                        'title' => '无效的分摊行',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'entries' => [
                'name'            => '名称',
                'tax-type'        => '税类型',
                'tax-computation' => '税额计算',
                'tax-scope'       => '税的适用范围',
                'status'          => '状态',
                'amount'          => '金额',
                'formula'         => '公式',
                'children-taxes'  => '子税项',
            ],

            'field-set' => [
                'advanced-options' => [
                    'title' => '高级选项',

                    'entries' => [
                        'invoice-label'       => '发票标签',
                        'tax-group'           => '税组',
                        'country'             => '国家',
                        'include-in-price'    => '包含在价格中',
                        'include-base-amount' => '包含基础金额',
                        'is-base-affected'    => '基础金额是否受影响',
                    ],
                ],

                'description-and-legal-notes' => [
                    'title'   => '描述与发票法律说明',
                    'entries' => [
                        'description' => '描述',
                        'legal-notes' => '法律声明',
                    ],
                ],
            ],
        ],
    ],

];
