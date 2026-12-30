<?php

return [
    'global-search' => [
        'email' => '电子邮箱',
        'phone' => '电话',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'company'    => '公司',
                    'avatar'     => '头像',
                    'tax-id'     => '税号',
                    'job-title'  => '职位名称',
                    'phone'      => '电话',
                    'mobile'     => '手机',
                    'email'      => '电子邮箱',
                    'website'    => '网站',
                    'title'      => '标题',
                    'name'       => '名称',
                    'short-name' => '简称',
                    'tags'       => '标签',
                    'color'      => '颜色',
                ],

                'address' => [
                    'title' => '地址',

                    'fields' => [
                        'street1'  => '地址第 1 行',
                        'street2'  => '地址第 2 行',
                        'city'     => '城市',
                        'zip'      => '邮编',
                        'state'    => '状态',
                        'country'  => '国家',
                        'name'     => '名称',
                        'code'     => '代码',
                    ],
                ],
            ],
        ],

        'tabs' => [
            'sales-purchase' => [
                'title' => '销售与采购',

                'fields' => [
                    'responsible'           => '负责人',
                    'responsible-hint-text' => '这是负责此客户的内部销售人员',
                    'company-id'            => '公司 ID',
                    'company-id-hint-text'  => '公司的注册号，如与税号不同则使用。在同一国家的全部合作伙伴中必须唯一。',
                    'reference'             => '编号',
                    'industry'              => '行业',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'parent'     => '上级',
            'work-email' => '工作邮箱',
            'work-phone' => '工作电话',
            'tags'       => '标签',

            'status' => [
                'active'   => '启用',
                'archived' => '已归档',
            ],
        ],

        'groups' => [
            'account-type' => '科目类型',
            'parent'       => '上级',
            'title'        => '标题',
            'job-title'    => '职位名称',
            'industry'     => '行业',
        ],

        'filters' => [
            'account-type'     => '科目类型',
            'name'             => '名称',
            'email'            => '电子邮箱',
            'parent'           => '上级',
            'title'            => '标题',
            'tax-id'           => '税号',
            'phone'            => '电话',
            'mobile'           => '手机',
            'job-title'        => '职位名称',
            'website'          => '网站',
            'company-registry' => '公司登记',
            'responsible'      => '负责人',
            'reference'        => '编号',
            'parent'           => '上级',
            'creator'          => '创建人',
            'company'          => '公司',
            'industry'         => '行业',
            'industry'         => '行业',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '联系人已更新',
                    'body'  => '联系人已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '联系人已恢复',
                    'body'  => '联系人已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '联系人已删除',
                    'body'  => '联系人已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '联系人已彻底删除',
                        'body'  => '联系人已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '联系人无法删除',
                        'body'  => '联系人因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '联系人已恢复',
                    'body'  => '联系人已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '联系人已删除',
                    'body'  => '联系人已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '联系人已彻底删除',
                        'body'  => '联系人已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '联系人无法删除',
                        'body'  => '联系人因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'company'    => '公司',
                    'avatar'     => '头像',
                    'tax-id'     => '税号',
                    'job-title'  => '职位名称',
                    'phone'      => '电话',
                    'mobile'     => '手机',
                    'email'      => '电子邮箱',
                    'website'    => '网站',
                    'title'      => '标题',
                    'name'       => '名称',
                    'short-name' => '简称',
                    'tags'       => '标签',
                ],

                'address' => [
                    'title' => '地址',

                    'fields' => [
                        'street1'  => '地址第 1 行',
                        'street2'  => '地址第 2 行',
                        'city'     => '城市',
                        'zip'      => '邮编',
                        'state'    => '状态',
                        'country'  => '国家',
                        'name'     => '名称',
                        'code'     => '代码',
                    ],
                ],
            ],
        ],

        'tabs' => [
            'sales-purchase' => [
                'title' => '销售与采购',

                'fields' => [
                    'responsible'           => '负责人',
                    'responsible-hint-text' => '这是负责此客户的内部销售人员',
                    'company-id'            => '公司 ID',
                    'company-id-hint-text'  => '公司的注册编号。如果与税号不同，请使用此编号。它在同一国家/地区的所有合作伙伴中必须唯一',
                    'reference'             => '编号',
                    'industry'              => '行业',
                ],
            ],
        ],
    ],
];
