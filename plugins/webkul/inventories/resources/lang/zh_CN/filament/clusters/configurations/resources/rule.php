<?php

return [
    'navigation' => [
        'title' => '规则',
        'group' => '仓库管理',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',

                'fields' => [
                    'name'                        => '名称',
                    'action'                      => '操作',
                    'operation-type'              => '作业类型',
                    'source-location'             => '源库位',
                    'destination-location'        => '目标库位',
                    'supply-method'               => '供应方式',
                    'supply-method-hint-tooltip'  => '从库存取货：产品直接从源库位的可用库存中取货。<br/>触发另一条规则：系统忽略可用库存，查找库存规则为源库位补货。<br/>从库存取货，如无库存则触发另一条规则：先从可用库存取货。如无可用库存，系统应用库存规则将产品调入源库位。',
                    'automatic-move'              => '自动移动',
                    'automatic-move-hint-tooltip' => '手动操作：在当前移动之后创建单独的库存移动。<br/>自动且不添加步骤：直接替换原始移动中的库位，不添加额外步骤。',

                    'action-information' => [
                        'pull'        => '当 <b>:sourceLocation</b> 需要产品时，会从 <b>:destinationLocation</b> 生成 :operation 以满足需求。',
                        'push'        => '当产品到达 <b>:sourceLocation</b> 时，</br>会生成 <b>:operation</b> 将它们调拨到 <b>:destinationLocation</b>。',
                        'buy'         => '当 <b>:destinationLocation</b> 需要产品时，会创建询价请求以满足需求。',
                        'manufacture' => '当 <b>:destinationLocation</b> 需要产品时，会创建生产订单以满足需求。',
                    ],
                ],
            ],

            'settings' => [
                'title'  => '设置',

                'fields' => [
                    'partner-address'              => '合作伙伴地址',
                    'partner-address-hint-tooltip' => '货物应送达的地址。可选。',
                    'lead-time'                    => '提前期（天）',
                    'lead-time-hint-tooltip'       => '预计调拨日期将使用此前置期计算。',
                ],

                'fieldsets' => [
                    'applicability' => [
                        'title'  => '适用性',

                        'fields' => [
                            'route'   => '路线',
                            'company' => '公司',
                        ],
                    ],

                    'propagation' => [
                        'title'  => '传播',

                        'fields' => [
                            'propagation-procurement-group'              => '采购组传播',
                            'propagation-procurement-group-hint-tooltip' => '如选中，取消由此规则创建的库存移动时，也会取消后续移动。',
                            'cancel-next-move'                           => '取消下一步移动',
                            'warehouse-to-propagate'                     => '要传播的仓库',
                            'warehouse-to-propagate-hint-tooltip'        => '分配给已创建库存移动或采购的仓库，可能与此规则适用的仓库不同（例如从其他仓库补货的规则）。',
                        ],
                    ],
                ],

            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'                 => '名称',
            'action'               => '操作',
            'source-location'      => '源库位',
            'destination-location' => '目标库位',
            'route'                => '路线',
            'deleted-at'           => '删除时间',
            'created-at'           => '创建时间',
            'updated-at'           => '更新时间',
        ],

        'groups' => [
            'action'               => '操作',
            'source-location'      => '源库位',
            'destination-location' => '目标库位',
            'route'                => '路线',
            'created-at'           => '创建时间',
            'updated-at'           => '更新时间',
        ],

        'filters' => [
            'action'               => '操作',
            'source-location'      => '源库位',
            'destination-location' => '目标库位',
            'route'                => '路线',
            'company'              => '公司',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '规则已更新',
                    'body'  => '规则已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '规则已恢复',
                    'body'  => '规则已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '规则已删除',
                    'body'  => '规则已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '规则已强制删除',
                        'body'  => '规则已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '规则无法删除',
                        'body'  => '该规则正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '规则已恢复',
                    'body'  => '这些规则已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '规则已删除',
                    'body'  => '这些规则已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '规则已强制删除',
                        'body'  => '这些规则已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '规则无法删除',
                        'body'  => '这些规则正在使用中，无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '规则详情',

                'description' => [
                    'pull'        => '当 <b>:sourceLocation</b> 需要产品时，会从 <b>:destinationLocation</b> 生成 <b>:operation</b> 以满足需求。',
                    'push'        => '当产品到达 <b>:sourceLocation</b> 时，会生成 <b>:operation</b> 将它们调拨到 <b>:destinationLocation</b>。',
                    'buy'         => '当 <b>:destinationLocation</b> 需要产品时，会生成采购订单来购买它们以满足需求。',
                    'manufacture' => '当 <b>:destinationLocation</b> 需要产品时，会生成生产订单来生产它们以满足需求。',
                ],

                'entries' => [
                    'name'                 => '规则名称',
                    'action'               => '操作',
                    'operation-type'       => '作业类型',
                    'source-location'      => '源库位',
                    'destination-location' => '目标库位',
                    'route'                => '路线',
                    'company'              => '公司',
                    'partner-address'      => '合作伙伴地址',
                    'lead-time'            => '提前期',
                    'action-information'   => '操作信息',
                    'lead-time-days'       => ':count 天|:count 天',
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
