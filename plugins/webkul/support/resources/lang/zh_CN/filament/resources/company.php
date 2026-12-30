<?php

return [
    'title' => '公司',

    'navigation' => [
        'title' => '公司',
    ],

    'global-search' => [
        'email' => '电子邮箱',
    ],

    'form' => [
        'sections' => [
            'company-information' => [
                'title'  => '公司信息',
                'fields' => [
                    'name'                  => '公司名称',
                    'registration-number'   => '注册号',
                    'company-id'            => '公司 ID',
                    'tax-id'                => '税号',
                    'tax-id-tooltip'        => '税号是您公司的唯一标识符。',
                    'website'               => '网站',
                ],
            ],

            'address-information' => [
                'title'  => '地址信息',

                'fields' => [
                    'street1'        => '地址第 1 行',
                    'street2'        => '地址第 2 行',
                    'city'           => '城市',
                    'zipcode'        => '邮政编码',
                    'country'        => '国家',
                    'currency-name'  => '货币名称',
                    'phone-code'     => '电话区号',
                    'code'           => '代码',
                    'country-name'   => '国家名称',
                    'state-required' => '州/省必填',
                    'zip-required'   => '邮编必填',
                    'create-country' => '创建国家',
                    'state'          => '状态',
                    'state-name'     => '州/省名称',
                    'state-code'     => '州/省代码',
                    'create-state'   => '创建州/省',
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
                    'company-foundation-date' => '公司成立日期',
                    'currency-create'         => '创建货币',
                    'status'                  => '状态',
                ],
            ],

            'branding' => [
                'title'  => '品牌',
                'fields' => [
                    'company-logo' => '公司标志',
                    'color'        => '颜色',
                ],
            ],

            'contact-information' => [
                'title'  => '联系信息',
                'fields' => [
                    'email'  => '电子邮箱地址',
                    'phone'  => '电话号码',
                    'mobile' => '电话号码',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'logo'                 => '标志',
            'company-name'         => '公司名称',
            'branches'             => '分支机构',
            'email'                => '电子邮箱',
            'city'                 => '城市',
            'country'              => '国家',
            'currency'             => '货币',
            'status'               => '状态',
            'created-by'           => '创建人',
            'created-at'           => '创建时间',
            'updated-at'           => '更新时间',
        ],

        'groups' => [
            'company-name' => '公司名称',
            'city'         => '城市',
            'country'      => '国家',
            'state'        => '状态',
            'email'        => '电子邮箱',
            'phone'        => '电话',
            'currency'     => '货币',
            'created-by'   => '创建人',
            'created-at'   => '创建时间',
            'updated-at'   => '更新时间',
        ],

        'filters' => [
            'status'  => '状态',
            'country' => '国家',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '公司已编辑',
                    'body'  => '公司已成功编辑。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '公司已删除',
                    'body'  => '公司已成功删除。',

                    'default-company' => [
                        'title' => '无法删除默认公司',
                        'body'  => '您无法删除当前设为默认公司的公司。',
                    ],
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '公司已恢复',
                    'body'  => '公司已成功恢复。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '公司已彻底删除',
                        'body'  => '公司已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '公司彻底删除失败',
                        'body'  => '该公司因与其他记录关联而无法强制删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '公司已恢复',
                    'body'  => '公司已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '公司已删除',
                    'body'  => '公司已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '公司已彻底删除',
                    'body'  => '公司已成功强制删除。',

                    'error' => [
                        'title' => '公司彻底删除失败',
                        'body'  => '这些公司因与其他记录关联而无法强制删除。',
                    ],
                ],
            ],
        ],

        'empty-state-actions' => [
            'create' => [
                'notification' => [
                    'title' => '公司已创建',
                    'body'  => '公司已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'company-information' => [
                'title'   => '公司信息',
                'entries' => [
                    'name'                  => '公司名称',
                    'registration-number'   => '注册号',
                    'company-id'            => '公司 ID',
                    'tax-id'                => '税号',
                    'tax-id-tooltip'        => '税号是您公司的唯一标识符。',
                    'website'               => '网站',
                ],
            ],

            'address-information' => [
                'title'  => '地址信息',

                'entries' => [
                    'street1'        => '地址第 1 行',
                    'street2'        => '地址第 2 行',
                    'city'           => '城市',
                    'zipcode'        => '邮政编码',
                    'country'        => '国家',
                    'currency-name'  => '货币名称',
                    'phone-code'     => '电话区号',
                    'code'           => '代码',
                    'country-name'   => '国家名称',
                    'state-required' => '州/省必填',
                    'zip-required'   => '邮编必填',
                    'create-country' => '创建国家',
                    'state'          => '状态',
                    'state-name'     => '州/省名称',
                    'state-code'     => '州/省代码',
                    'create-state'   => '创建州/省',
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
                    'company-foundation-date' => '公司成立日期',
                    'currency-create'         => '创建货币',
                    'status'                  => '状态',
                ],
            ],

            'branding' => [
                'title'   => '品牌',
                'entries' => [
                    'company-logo' => '公司标志',
                    'color'        => '颜色',
                ],
            ],

            'contact-information' => [
                'title'   => '联系信息',
                'entries' => [
                    'email'  => '电子邮箱地址',
                    'phone'  => '电话号码',
                    'mobile' => '电话号码',
                ],
            ],
        ],
    ],
];
