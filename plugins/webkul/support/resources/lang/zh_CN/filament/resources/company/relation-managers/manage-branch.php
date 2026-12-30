<?php

return [
    'form' => [
        'tabs' => [
            'general-information' => [
                'title' => '通用信息',

                'sections' => [
                    'branch-information' => [
                        'title' => '分支机构信息',

                        'fields' => [
                            'company-name'                => '公司名称',
                            'registration-number'         => '注册号',
                            'tax-id'                      => '税号',
                            'tax-id-tooltip'              => '税号是您公司的唯一标识符。',
                            'color'                       => '颜色',
                            'company-id'                  => '公司 ID',
                            'company-id-tooltip'          => '公司 ID 是您公司的唯一标识符。',
                        ],
                    ],

                    'branding' => [
                        'title'  => '品牌',
                        'fields' => [
                            'branch-logo' => '分支机构标志',
                        ],
                    ],
                ],
            ],

            'address-information' => [
                'title' => '地址信息',

                'sections' => [
                    'address-information' => [
                        'title' => '地址信息',

                        'fields' => [
                            'street1'                => '地址第 1 行',
                            'street2'                => '地址第 2 行',
                            'city'                   => '城市',
                            'zip'                    => '邮政编码',
                            'country'                => '国家',
                            'country-currency-name'  => '货币名称',
                            'country-phone-code'     => '电话区号',
                            'country-code'           => '代码',
                            'country-name'           => '国家名称',
                            'country-state-required' => '州/省必填',
                            'country-zip-required'   => '邮编必填',
                            'country-create'         => '创建国家',
                            'state'                  => '状态',
                            'state-name'             => '州/省名称',
                            'state-code'             => '州/省代码',
                            'zip-code'               => '邮政编码',
                            'state-create'           => '创建州/省',
                        ],
                    ],

                    'additional-information' => [
                        'title' => '附加信息',

                        'fields' => [
                            'default-currency'        => '默认货币',
                            'currency-name'           => '货币名称',
                            'currency-full-name'      => '货币全称',
                            'currency-symbol'         => '货币符号',
                            'currency-iso-numeric'    => '货币 ISO 数字代码',
                            'currency-decimal-places' => '货币小数位数',
                            'currency-rounding'       => '货币舍入',
                            'currency-status'         => '货币状态',
                            'currency-create'         => '创建货币',
                            'company-foundation-date' => '公司成立日期',
                            'status'                  => '状态',
                        ],
                    ],
                ],
            ],

            'contact-information' => [
                'title' => '联系信息',

                'sections' => [
                    'contact-information' => [
                        'title' => '联系信息',

                        'fields' => [
                            'email-address' => '电子邮箱地址',
                            'phone-number'  => '电话号码',
                            'mobile-number' => '电话号码',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'logo'                 => '标志',
            'company-name'         => '分支机构名称',
            'branches'             => '分支机构',
            'email'                => '电子邮箱',
            'city'                 => '城市',
            'country'              => '国家',
            'currency'             => '货币',
            'status'               => '状态',
            'created-at'           => '创建时间',
            'updated-at'           => '更新时间',
        ],

        'groups' => [
            'company-name' => '分支机构名称',
            'city'         => '城市',
            'country'      => '国家',
            'state'        => '状态',
            'email'        => '电子邮箱',
            'phone'        => '电话',
            'currency'     => '货币',
            'created-at'   => '创建时间',
            'updated-at'   => '更新时间',
        ],

        'filters' => [
            'trashed' => '已移入回收站',
            'status'  => '状态',
            'country' => '国家',
        ],

        'header-actions' => [
            'create' => [
                'notification' => [
                    'title' => '分支机构已创建',
                    'body'  => '分支机构已成功创建。',
                ],
            ],
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '分支机构已更新',
                    'body'  => '分支机构已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '分支机构已删除',
                    'body'  => '分支机构已成功删除。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '分支机构已恢复',
                    'body'  => '分支机构已成功恢复。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '分支机构已恢复',
                    'body'  => '分支机构已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '分支机构已删除',
                    'body'  => '分支机构已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '分支机构已彻底删除',
                    'body'  => '分支机构已成功强制删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'tabs' => [
            'general-information' => [
                'title' => '通用信息',

                'sections' => [
                    'branch-information' => [
                        'title' => '分支机构信息',

                        'entries' => [
                            'company-name'                => '公司名称',
                            'registration-number'         => '注册号',
                            'tax-id'                      => '税号',
                            'registration-number-tooltip' => '税号是您公司的唯一标识符。',
                            'color'                       => '颜色',
                        ],
                    ],

                    'branding' => [
                        'title'   => '品牌',
                        'entries' => [
                            'branch-logo' => '分支机构标志',
                        ],
                    ],
                ],
            ],

            'address-information' => [
                'title' => '地址信息',

                'sections' => [
                    'address-information' => [
                        'title' => '地址信息',

                        'entries' => [
                            'street1'                => '地址第 1 行',
                            'street2'                => '地址第 2 行',
                            'city'                   => '城市',
                            'zip'                    => '邮政编码',
                            'country'                => '国家',
                            'country-currency-name'  => '货币名称',
                            'country-phone-code'     => '电话区号',
                            'country-code'           => '代码',
                            'country-name'           => '国家名称',
                            'country-state-required' => '州/省必填',
                            'country-zip-required'   => '邮编必填',
                            'country-create'         => '创建国家',
                            'state'                  => '状态',
                            'state-name'             => '州/省名称',
                            'state-code'             => '州/省代码',
                            'zip-code'               => '邮政编码',
                            'state-create'           => '创建州/省',
                        ],
                    ],

                    'additional-information' => [
                        'title' => '附加信息',

                        'entries' => [
                            'default-currency'        => '默认货币',
                            'currency-name'           => '货币名称',
                            'currency-full-name'      => '货币全称',
                            'currency-symbol'         => '货币符号',
                            'currency-iso-numeric'    => '货币 ISO 数字代码',
                            'currency-decimal-places' => '货币小数位数',
                            'currency-rounding'       => '货币舍入',
                            'currency-status'         => '货币状态',
                            'currency-create'         => '创建货币',
                            'company-foundation-date' => '公司成立日期',
                            'status'                  => '状态',
                        ],
                    ],
                ],
            ],

            'contact-information' => [
                'title' => '联系信息',

                'sections' => [
                    'contact-information' => [
                        'title' => '联系信息',

                        'entries' => [
                            'email-address' => '电子邮箱地址',
                            'phone-number'  => '电话号码',
                            'mobile-number' => '电话号码',
                        ],
                    ],
                ],
            ],
        ],
    ],
];
