<?php

return [
    'navigation' => [
        'title' => '包裹类型',
        'group' => '出库单',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',

                'fields' => [
                    'name'       => '名称',
                    'barcode'    => '条码',
                    'company'    => '公司',
                    'weight'     => '重量',
                    'max-weight' => '最大重量',

                    'fieldsets' => [
                        'size' => [
                            'title' => '尺寸',

                            'fields' => [
                                'length' => '长度',
                                'width'  => '宽度',
                                'height' => '高度',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'barcode'    => '条码',
            'weight'     => '重量',
            'max-weight' => '最大重量',
            'width'      => '宽度',
            'height'     => '高度',
            'length'     => '长度',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'groups' => [
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '包装类型已删除',
                    'body'  => '包装类型已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '包装类型已删除',
                    'body'  => '包装类型已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title'   => '通用信息',
                'entries' => [
                    'name'      => '名称',
                    'fieldsets' => [
                        'size' => [
                            'title'   => '包裹尺寸',
                            'entries' => [
                                'length' => '长度',
                                'width'  => '宽度',
                                'height' => '高度',
                            ],
                        ],
                    ],
                    'weight'     => '基准重量',
                    'max-weight' => '最大重量',
                    'barcode'    => '条码',
                    'company'    => '公司',
                    'created-at' => '创建时间',
                    'updated-at' => '最后更新',
                ],
            ],

            'record-information' => [
                'title' => '记录信息',

                'entries' => [
                    'created-by'   => '创建人',
                    'created-at'   => '创建时间',
                    'last-updated' => '最后更新',
                ],
            ],
        ],
    ],
];
