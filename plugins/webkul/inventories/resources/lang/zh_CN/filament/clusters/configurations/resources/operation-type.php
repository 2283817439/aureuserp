<?php

return [
    'navigation' => [
        'title' => '作业类型',
        'group' => '仓库管理',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'fields' => [
                    'operator-type'             => '作业类型',
                    'operator-type-placeholder' => '例如 Receptions',
                ],
            ],

            'applicable-on' => [
                'title'       => '适用于',
                'description' => '选择可选择此路线的场所。',

                'fields' => [
                ],
            ],
        ],

        'tabs' => [
            'general' => [
                'title'  => '通用',

                'fields' => [
                    'operator-type'                      => '作业类型',
                    'sequence-prefix'                    => '序列前缀',
                    'generate-shipping-labels'           => '生成运输标签',
                    'warehouse'                          => '仓库',
                    'show-reception-report'              => '确认时显示收货报告',
                    'show-reception-report-hint-tooltip' => '如选中，只要有待分配的移动，系统将在验证后自动显示收货报告。',
                    'company'                            => '公司',
                    'return-type'                        => '退货类型',
                    'create-backorder'                   => '创建延期交货单',
                    'move-type'                          => '移动类型',
                    'move-type-hint-tooltip'             => '除非源单据另有定义，否则这将作为此操作类型的默认拣货策略。',
                ],

                'fieldsets' => [
                    'lots' => [
                        'title'  => '批次/序列号',

                        'fields' => [
                            'create-new'                => '新建',
                            'create-new-hint-tooltip'   => '如选中，系统将假定您要创建新的批次/序列号，并允许您在文本字段中输入。',
                            'use-existing'              => '使用现有',
                            'use-existing-hint-tooltip' => '如选中，您可以选择批次/序列号，也可以不分配任何批次/序列号。这样可以在无批次或对所用批次无限制的情况下创建库存。',
                        ],
                    ],

                    'locations' => [
                        'title'  => '库位',

                        'fields' => [
                            'source-location'                   => '源库位',
                            'source-location-hint-tooltip'      => '手动创建此操作时，这用作默认源库位。不过，之后可以更改，路线也可能分配不同的默认库位。',
                            'destination-location'              => '目标库位',
                            'destination-location-hint-tooltip' => '这是手动创建操作的默认目标库位。不过，之后可以修改，路线也可能分配不同的默认库位。',
                        ],
                    ],

                    'packages' => [
                        'title'  => '包装',

                        'fields' => [
                            'show-entire-package'              => '移动整个包裹',
                            'show-entire-package-hint-tooltip' => '如选中，您可以移动整个包裹。',
                        ],
                    ],
                ],
            ],

            'hardware' => [
                'title'  => '硬件',

                'fieldsets' => [
                    'print-on-validation' => [
                        'title'  => '验证时打印',

                        'fields' => [
                            'delivery-slip'              => '交货单',
                            'delivery-slip-hint-tooltip' => '如选中，系统将在拣货验证后自动打印出库单。',

                            'return-slip'              => '退货单',
                            'return-slip-hint-tooltip' => '如选中，系统将在拣货验证后自动打印退货单。',

                            'product-labels'              => '产品标签',
                            'product-labels-hint-tooltip' => '如选中，系统将在拣货验证后自动打印产品标签。',

                            'lots-labels'              => '批次/序列号标签',
                            'lots-labels-hint-tooltip' => '如选中，系统将在拣货验证后自动打印批次/序列号标签。',

                            'reception-report'              => '收货报告',
                            'reception-report-hint-tooltip' => '如选中，系统将在拣货验证后且包含已分配移动时自动打印收货报告。',

                            'reception-report-labels'              => '收货报告标签',
                            'reception-report-labels-hint-tooltip' => '如选中，系统将在拣货验证后自动打印收货报告标签。',

                            'package-content'              => '包裹内容',
                            'package-content-hint-tooltip' => '如选中，系统将在拣货验证后自动打印包裹详情及其内容。',
                        ],
                    ],

                    'print-on-pack' => [
                        'title'  => '在“放入包裹”时打印',

                        'fields' => [
                            'package-label'              => '包裹标签',
                            'package-label-hint-tooltip' => '如选中，使用「装入包裹」按钮时，系统将自动打印包裹标签。',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'warehouse'  => '仓库',
            'company'    => '公司',
            'deleted-at' => '删除时间',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'groups' => [
            'type'       => '类型',
            'warehouse'  => '仓库',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'filters' => [
            'type'      => '类型',
            'warehouse' => '仓库',
            'company'   => '公司',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '作业类型已恢复',
                    'body'  => '作业类型已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '工序类型已删除',
                    'body'  => '工序类型已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '作业类型已永久删除',
                        'body'  => '作业类型已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '作业类型无法删除',
                        'body'  => '作业类型因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '作业类型已恢复',
                    'body'  => '作业类型已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '作业类型已删除',
                    'body'  => '作业类型已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '作业类型已永久删除',
                        'body'  => '作业类型已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '作业类型无法删除',
                        'body'  => '作业类型因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],

        'empty-actions' => [
            'create' => [
                'label' => '创建作业类型',
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用信息',

                'entries' => [
                    'name' => '名称',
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

        'tabs' => [
            'general' => [
                'title' => '通用',

                'entries' => [
                    'type'                       => '作业类型',
                    'sequence_code'              => '序列代码',
                    'print_label'                => '打印标签',
                    'warehouse'                  => '仓库',
                    'reservation_method'         => '预留方式',
                    'auto_show_reception_report' => '自动显示收货报告',
                    'company'                    => '公司',
                    'return_operation_type'      => '退货工序类型',
                    'create_backorder'           => '创建延期交货单',
                    'move_type'                  => '移动类型',
                ],

                'fieldsets' => [
                    'lots' => [
                        'title' => '批次',

                        'entries' => [
                            'use_create_lots'   => '使用创建批次',
                            'use_existing_lots' => '使用现有批次',
                        ],
                    ],

                    'locations' => [
                        'title' => '库位',

                        'entries' => [
                            'source_location'      => '源库位',
                            'destination_location' => '目标库位',
                        ],
                    ],
                ],
            ],
            'hardware' => [
                'title' => '硬件',

                'fieldsets' => [
                    'print_on_validation' => [
                        'title' => '验证时打印',

                        'entries' => [
                            'auto_print_delivery_slip'           => '自动打印出库单',
                            'auto_print_return_slip'             => '自动打印退货单',
                            'auto_print_product_labels'          => '自动打印产品标签',
                            'auto_print_lot_labels'              => '自动打印批次标签',
                            'auto_print_reception_report'        => '自动打印收货报告',
                            'auto_print_reception_report_labels' => '自动打印收货报告标签',
                            'auto_print_packages'                => '自动打印包裹',
                        ],
                    ],

                    'print_on_pack' => [
                        'title' => '打包时打印',

                        'entries' => [
                            'auto_print_package_label' => '自动打印包裹标签',
                        ],
                    ],
                ],
            ],
        ],
    ],
];
