<?php

return [
    'navigation' => [
        'title' => '生产订单',
        'group' => '作业',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',
                'fields' => [
                    'product'                => '产品',
                    'quantity'               => '数量',
                    'uom'                    => '计量单位',
                    'bill-of-material'       => '物料清单',
                    'scheduled-date'         => '计划日期',
                    'scheduled-end'          => '计划结束',
                    'responsible'            => '负责人',
                    'to-produce'             => '待生产',
                    'to-produce-placeholder' => '图片预览',
                    'uom-placeholder'        => '计量单位',
                ],
            ],
        ],
        'tabs' => [
            'components' => [
                'title'        => '组件',
                'add-action'   => '添加一行',
                'process-note' => '组件将在构建生产制造流程时生成。',
                'columns'      => [
                    'component'          => '产品',
                    'from'               => '从',
                    'to-consume'         => '待消耗',
                    'to-consume-tooltip' => '可用数量不足',
                    'quantity'           => '数量',
                    'uom'                => '计量单位',
                    'forecast'           => '预测',
                ],
            ],
            'work-orders' => [
                'title'        => '工单',
                'add-action'   => '添加一行',
                'process-note' => '配置生产流程后，将生成工单。',
                'columns'      => [
                    'operation'          => '操作',
                    'work-center'        => '工作中心',
                    'product'            => '产品',
                    'quantity-remaining' => '剩余数量',
                    'quantity-produced'  => '已生产数量',
                    'start'              => '开始',
                    'end'                => '结束',
                    'expected-duration'  => '预期时长',
                    'real-duration'      => '实际时长',
                    'status'             => '状态',
                    'lot-serial'         => '批次/序列号',
                ],
                'actions'      => [
                    'open-work-order' => [
                        'tooltip' => '打开工单',
                    ],

                    'done' => [
                        'label' => '已完成',
                    ],
                ],
            ],
            'by-products' => [
                'title'        => '副产品',
                'process-note' => '副产品将在构建生产制造流程时生成。',
                'columns'      => [
                    'product'    => '产品',
                    'to'         => '至',
                    'to-produce' => '待生产',
                    'uom'        => '计量单位',
                ],
            ],
            'miscellaneous' => [
                'title'  => '其他',
                'fields' => [
                    'operation-type'             => '作业类型',
                    'source'                     => '来源',
                    'finished-products-location' => '成品库位',
                    'company'                    => '公司',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'reference'              => '编号',
            'start'                  => '开始',
            'end'                    => '结束',
            'deadline'               => '截止日期',
            'product'                => '产品',
            'lot-serial-number'      => '批次/序列号',
            'bill-of-material'       => '物料清单',
            'source'                 => '来源',
            'responsible'            => '负责人',
            'mo-readiness'           => '生产订单就绪程度',
            'component-status'       => '组件状态',
            'quantity'               => '数量',
            'uom'                    => '计量单位',
            'consumption-efficiency' => '消耗效率',
            'expected-duration'      => '预期时长',
            'real-duration'          => '实际时长',
            'company'                => '公司',
            'state'                  => '状态',
        ],
        'groups' => [
            'state'            => '状态',
            'product'          => '产品',
            'bill-of-material' => '物料清单',
            'responsible'      => '负责人',
            'deadline'         => '截止日期',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '生产订单已删除',
                    'body'  => '生产订单已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '生产订单已删除',
                    'body'  => '所选生产订单已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title'   => '通用',
                'entries' => [
                    'product'                  => '产品',
                    'scheduled-date'           => '计划日期',
                    'responsible'              => '负责人',
                    'quantity'                 => '数量',
                    'uom'                      => '计量单位',
                    'bill-of-material'         => '物料清单',
                    'operation-type'           => '作业类型',
                    'consumption-efficiency'   => '消耗效率',
                ],
            ],
        ],
        'tabs' => [
            'components' => [
                'title'        => '组件',
                'process-note' => '配置生产制造流程后即可使用组件。',
                'columns'      => [
                    'component' => '组件',
                    'quantity'  => '数量',
                    'uom'       => '计量单位',
                ],
            ],
            'work-orders' => [
                'title'        => '工单',
                'process-note' => '配置生产流程后，工单将可用。',
                'columns'      => [
                    'operation'          => '操作',
                    'work-center'        => '工作中心',
                    'product'            => '产品',
                    'quantity-remaining' => '剩余数量',
                    'expected-duration'  => '预期时长',
                    'real-duration'      => '实际时长',
                    'lot-serial'         => '批次/序列号',
                    'start'              => '开始',
                    'end'                => '结束',
                ],
            ],
            'by-products' => [
                'title'        => '副产品',
                'process-note' => '配置生产制造流程后即可使用副产品。',
                'columns'      => [
                    'product'    => '产品',
                    'to'         => '至',
                    'to-produce' => '待生产',
                    'uom'        => '计量单位',
                ],
            ],
            'miscellaneous' => [
                'title'   => '其他',
                'entries' => [
                    'operation-type'             => '作业类型',
                    'source'                     => '来源',
                    'finished-products-location' => '成品库位',
                    'company'                    => '公司',
                ],
            ],
        ],
    ],

    'pages' => [
        'shared' => [
            'header-actions' => [
                'confirm' => [
                    'label'        => '确认',
                    'notification' => [
                        'title' => '生产订单已确认',
                    ],
                ],

                'cancel' => [
                    'label'        => '取消',
                    'notification' => [
                        'title' => '生产订单已取消',
                    ],
                ],
            ],
        ],
    ],
];
