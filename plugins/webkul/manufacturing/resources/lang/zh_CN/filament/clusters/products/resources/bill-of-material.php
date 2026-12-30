<?php

return [
    'navigation' => [
        'title' => '物料清单',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',
                'fields' => [
                    'reference'             => '编号',
                    'reference-placeholder' => '例如 BOM-001',
                    'product'               => '产品',
                    'product-variant'       => '产品变体',
                    'quantity'              => '数量',
                    'uom'                   => '计量单位',
                    'operation-type'        => '作业类型',
                    'company'               => '公司',
                    'type'                  => '物料清单类型',
                ],
            ],
            'miscellaneous' => [
                'title'  => '其他',
                'fields' => [
                    'kit-information'                         => '套件信息',
                    'kit-information-content'                 => '套件物料清单用于将组件分组以便调拨或销售，而不是通过生产订单生产。',
                    'manufacturing-lead-time'                 => '生产提前期',
                    'days-to-prepare-manufacturing-order'     => '准备生产订单所需天数',
                    'days-suffix'                             => '天',
                ],
            ],
        ],
        'tabs' => [
            'components' => [
                'title'      => '组件',
                'add-action' => '添加一行',
                'columns'    => [
                    'component'              => '组件',
                    'apply-on-variants'      => '应用于变体',
                    'consumed-in-operation'  => '在工序中消耗',
                    'highlight-consumption'  => '突出显示消耗',
                    'quantity'               => '数量',
                    'uom'                    => '产品计量单位',
                ],
                'validation' => [
                    'component-different-from-product' => '组件必须与所生产的产品不同。',
                ],
                'create-form' => [
                    'fields' => [
                        'name'            => '名称',
                        'type'            => '类型',
                        'category'        => '类别',
                        'company'         => '公司',
                        'uom'             => '计量单位',
                        'uom-placeholder' => '计量单位',
                    ],
                ],
            ],
            'operations' => [
                'title'      => '作业',
                'add-action' => '添加一行',
                'actions'    => [
                    'edit'                 => '编辑工序',
                    'copy-existing'        => '复制现有工序',
                    'copy-existing-fields' => [
                        'operation' => '操作',
                    ],
                ],
                'columns'    => [
                    'operation'        => '操作',
                    'work-center'      => '工作中心',
                    'time-mode'        => '时长计算方式',
                    'time-mode-batch'  => '按上次计算',
                    'company'          => '公司',
                    'apply-on-variants'=> '应用于变体',
                    'duration'         => '时长（分钟）',
                ],
            ],
            'by-products' => [
                'title'      => '副产品',
                'add-action' => '添加一行',
                'columns'    => [
                    'product'   => '副产品',
                    'quantity'  => '数量',
                    'uom'       => '计量单位',
                    'operation' => '在工序中生产',
                ],
            ],
            'miscellaneous' => [
                'title'  => '其他',
                'fields' => [
                    'ready-to-produce'       => '生产就绪度',
                    'routing'                => '路线',
                    'consumption'            => '灵活消耗',
                    'operation-dependencies' => '工序依赖',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'reference'  => '编号',
            'product'    => '产品',
            'quantity'   => '数量',
            'uom'        => '计量单位',
            'type'       => 'BOM 类型',
            'company'    => '公司',
            'deleted-at' => '删除时间',
            'updated-at' => '更新时间',
        ],
        'filters' => [
            'product' => '产品',
            'type'    => 'BOM 类型',
            'company' => '公司',
        ],
        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '物料清单已恢复',
                    'body'  => '物料清单已成功恢复。',
                ],
            ],
            'delete' => [
                'notification' => [
                    'title' => '物料清单已归档',
                    'body'  => '物料清单已成功归档。',
                ],
            ],
            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '物料清单已删除',
                        'body'  => '物料清单已永久删除。',
                    ],
                    'error' => [
                        'title' => '物料清单无法删除',
                        'body'  => '物料清单因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],
        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '物料清单已恢复',
                    'body'  => '所选物料清单已成功恢复。',
                ],
            ],
            'delete' => [
                'notification' => [
                    'title' => '物料清单已归档',
                    'body'  => '所选物料清单已成功归档。',
                ],
            ],
            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '物料清单已删除',
                        'body'  => '所选物料清单已永久删除。',
                    ],
                    'error' => [
                        'title' => '物料清单无法删除',
                        'body'  => '一个或多个所选物料清单正在使用中。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title'   => '通用信息',
                'entries' => [
                    'reference'      => '编号',
                    'product'        => '产品',
                    'product-variant'=> '产品变体',
                    'quantity'       => '数量',
                    'uom'            => '计量单位',
                    'operation-type' => '作业类型',
                    'company'        => '公司',
                    'type'           => '物料清单类型',
                ],
            ],
            'record-information' => [
                'title'   => '记录信息',
                'entries' => [
                    'created-by'   => '创建人',
                    'created-at'   => '创建时间',
                    'last-updated' => '最后更新',
                ],
            ],
        ],
        'tabs' => [
            'components' => [
                'title'   => '组件',
                'entries' => [
                    'component' => '组件',
                    'operation' => '操作',
                    'quantity'  => '数量',
                    'uom'       => '产品计量单位',
                ],
            ],
            'operations' => [
                'title'   => '作业',
                'entries' => [
                    'operation'   => '操作',
                    'work-center' => '工作中心',
                    'time-mode'   => '时长计算方式',
                    'duration'    => '时长（分钟）',
                ],
            ],
            'by-products' => [
                'title'   => '副产品',
                'entries' => [
                    'product'   => '副产品',
                    'quantity'  => '数量',
                    'uom'       => '计量单位',
                    'operation' => '在工序中生产',
                ],
            ],
            'miscellaneous' => [
                'title'   => '其他',
                'entries' => [
                    'kit-information'                         => '套件信息',
                    'kit-information-content'                 => '套件物料清单用于将组件分组以便调拨或销售，而不是通过生产订单生产。',
                    'ready-to-produce'                        => '生产就绪度',
                    'routing'                                 => '路线',
                    'consumption'                             => '灵活消耗',
                    'operation-dependencies'                  => '工序依赖',
                    'manufacturing-lead-time'                 => '生产提前期',
                    'days-to-prepare-manufacturing-order'     => '准备生产订单所需天数',
                    'days-suffix'                             => '天',
                ],
            ],
        ],
    ],
];
