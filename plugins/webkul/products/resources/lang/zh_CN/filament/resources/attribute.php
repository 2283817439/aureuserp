<?php

return [
    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',

                'fields' => [
                    'name' => '名称',
                    'type' => '类型',
                ],
            ],

            'options' => [
                'title'  => '选项',

                'fields' => [
                    'name'        => '名称',
                    'color'       => '颜色',
                    'extra-price' => '额外价格',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'        => '名称',
            'type'        => '类型',
            'deleted-at'  => '删除时间',
            'created-at'  => '创建时间',
            'updated-at'  => '更新时间',
        ],

        'groups' => [
            'type'       => '类型',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'filters' => [
            'type' => '类型',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '属性已恢复',
                    'body'  => '属性已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '属性已删除',
                    'body'  => '属性已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '属性已彻底删除',
                        'body'  => '属性已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '属性无法删除',
                        'body'  => '该属性因正被产品 : :products 使用而无法删除',
                        'more'  => '... +另外 :count 个',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '属性已恢复',
                    'body'  => '属性已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '属性已删除',
                    'body'  => '属性已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '属性已彻底删除',
                        'body'  => '属性已成功强制删除。',
                    ],

                    'partial' => [
                        'title' => '部分属性无法删除',
                        'body'  => '属性“:attributes”因正被产品 : :products 使用而无法删除',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用信息',

                'entries' => [
                    'name' => '名称',
                    'type' => '类型',
                ],
            ],

            'record-information' => [
                'title' => '记录信息',

                'entries' => [
                    'creator'    => '创建人',
                    'created_at' => '创建时间',
                    'updated_at' => '最后更新时间',
                ],
            ],
        ],
    ],
];
