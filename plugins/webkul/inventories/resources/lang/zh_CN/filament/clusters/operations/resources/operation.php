<?php

return [
    'navigation' => [
        'title' => '产品',
        'group' => '库存',
    ],

    'global-search' => [
        'partner' => '合作伙伴',
        'origin'  => '来源',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'receive-from'         => '收货自',
                    'contact'              => '联系人',
                    'delivery-address'     => '交货地址',
                    'operation-type'       => '作业类型',
                    'source-location'      => '源库位',
                    'destination-location' => '目标库位',
                ],
            ],

            'additional-fields' => [
                'title' => '附加信息',
            ],
        ],

        'tabs' => [
            'operations' => [
                'title' => '作业',

                'columns' => [
                    'product'                    => '产品',
                    'final-location'             => '最终库位',
                    'description'                => '描述',
                    'scheduled-at'               => '计划时间',
                    'deadline'                   => '截止日期',
                    'packaging'                  => '包装',
                    'demand'                     => '需求',
                    'quantity'                   => '数量',
                    'insufficient-stock-tooltip' => '可用数量不足',
                    'unit'                       => '单位',
                    'picked'                     => '已拣货',
                ],

                'actions' => [
                    'open-product' => [
                        'tooltip' => '打开产品',
                    ],
                ],

                'fields' => [
                    'product'        => '产品',
                    'final-location' => '最终库位',
                    'description'    => '描述',
                    'scheduled-at'   => '计划时间',
                    'deadline'       => '截止日期',
                    'packaging'      => '包装',
                    'demand'         => '需求',
                    'quantity'       => '数量',
                    'unit'           => '单位',
                    'picked'         => '已拣货',

                    'lines' => [
                        'modal-heading'             => '管理库存移动',
                        'modal-submit-action-label' => '保存',
                        'add-line'                  => '添加明细行',

                        'actions' => [
                            'generate' => '生成序列号/批次',
                            'import'   => '导入序列号/批次',
                        ],

                        'fields' => [
                            'lot'                => '批次/序列号',
                            'pick-from'          => '拣货自',
                            'location'           => '存入',
                            'package'            => '目标包裹',
                            'quantity'           => '数量',
                            'uom'                => '计量单位',
                            'first-lot'          => '首个批次号',
                            'quantity-per-lot'   => '每批次数量',
                            'quantity-received'  => '已收货数量',
                            'keep-current-lines' => '保留当前行',
                            'serials'            => '批次/序列号',
                            'serials-helper'     => '每行一个批次/序列号。',
                        ],
                    ],
                ],
            ],

            'additional' => [
                'title' => '附加',

                'fields' => [
                    'responsible'                  => '负责人',
                    'shipping-policy'              => '发货政策',
                    'shipping-policy-hint-tooltip' => '它定义货物应部分交付还是一次性全部交付。',
                    'scheduled-at'                 => '计划时间',
                    'scheduled-at-hint-tooltip'    => '处理货物第一部分的计划时间。手动在此设置值将将其用作所有库存移动的预计日期。',
                    'source-document'              => '源单据',
                    'source-document-hint-tooltip' => '单据编号',
                ],
            ],

            'note' => [
                'title' => '备注',

                'fields' => [

                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'favorite'        => '收藏',
            'reference'       => '编号',
            'from'            => '从',
            'to'              => '至',
            'contact'         => '联系人',
            'responsible'     => '负责人',
            'scheduled-at'    => '计划时间',
            'deadline'        => '截止日期',
            'closed-at'       => '关闭时间',
            'source-document' => '源单据',
            'operation-type'  => '作业类型',
            'company'         => '公司',
            'state'           => '状态',
            'deleted-at'      => '删除时间',
            'created-at'      => '创建时间',
            'updated-at'      => '更新时间',
        ],

        'groups' => [
            'state'           => '状态',
            'source-document' => '源单据',
            'operation-type'  => '作业类型',
            'scheduled-at'    => '安排时间',
            'created-at'      => '创建时间',
        ],

        'filters' => [
            'operation-type'       => '作业类型',
            'name'                 => '名称',
            'state'                => '状态',
            'partner'              => '合作伙伴',
            'responsible'          => '负责人',
            'owner'                => '所有者',
            'source-location'      => '源库位',
            'destination-location' => '目标库位',
            'deadline'             => '截止日期',
            'scheduled-at'         => '计划时间',
            'closed-at'            => '关闭时间',
            'created-at'           => '创建时间',
            'updated-at'           => '更新时间',
            'company'              => '公司',
            'creator'              => '创建人',
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title'   => '通用信息',
                'entries' => [
                    'contact'              => '联系人',
                    'operation-type'       => '作业类型',
                    'source-location'      => '源库位',
                    'destination-location' => '目标库位',
                ],
            ],
        ],

        'tabs' => [
            'operations' => [
                'title'   => '作业',
                'entries' => [
                    'product'        => '产品',
                    'final-location' => '最终库位',
                    'description'    => '描述',
                    'scheduled-at'   => '计划时间',
                    'deadline'       => '截止日期',
                    'packaging'      => '包装',
                    'demand'         => '需求',
                    'quantity'       => '数量',
                    'unit'           => '单位',
                    'picked'         => '已拣货',
                ],
            ],
            'additional' => [
                'title'   => '附加信息',
                'entries' => [
                    'responsible'     => '负责人',
                    'shipping-policy' => '发货政策',
                    'scheduled-at'    => '计划时间',
                    'source-document' => '源单据',
                ],
            ],
            'note' => [
                'title' => '备注',
            ],
        ],
    ],

    'tabs' => [
        'todo'        => '待办',
        'my'          => '我的调拨',
        'starred'     => '已星标',
        'draft'       => '草稿',
        'waiting'     => '等待中',
        'ready'       => '就绪',
        'late'        => '迟到',
        'done'        => '已完成',
        'canceled'    => '已取消',
        'back-orders' => '延期交货单',
    ],

    'notifications' => [
        'uom-precision-warning' => [
            'title' => '计量单位精度警告',
            'body'  => '您使用的计量单位小于用于库存此产品的计量单位。这可能导致预留数量出现舍入问题。请考虑使用最小计量单位进行库存估价，或降低基本单位的舍入精度。',
        ],
    ],
];
