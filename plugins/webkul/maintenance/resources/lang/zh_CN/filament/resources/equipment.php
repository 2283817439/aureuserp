<?php

return [
    'navigation' => [
        'title' => '设备',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用信息',
                'fields' => [
                    'name' => '名称',
                    'note' => '描述',
                ],
            ],

            'settings' => [
                'title'  => '设置',
                'fields' => [
                    'category'   => '设备类别',
                    'team'       => '维护团队',
                    'company'    => '公司',
                    'technician' => '技术人员',
                    'owner'      => '所有者',
                    'location'   => '用于库位',
                ],
            ],

            'product-information' => [
                'title'  => '产品信息',
                'fields' => [
                    'partner'                     => '供应商',
                    'partner-ref'                 => '供应商编号',
                    'model'                       => '型号',
                    'serial-no'                   => '序列号',
                    'effective-date'              => '生效日期',
                    'effective-date-hint-tooltip' => '用作计算平均故障间隔时间的起点。',
                    'cost'                        => '成本',
                    'warranty-date'               => '保修到期日',
                ],
            ],

            'maintenance' => [
                'title'  => '维护',
                'fields' => [
                    'expected-mtbf' => '预期平均故障间隔时间',
                ],
                'suffixes' => [
                    'days' => '天',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '设备名称',
            'owner'      => '所有者',
            'serial-no'  => '序列号',
            'category'   => '设备类别',
            'technician' => '技术人员',
            'company'    => '公司',
            'created-at' => '创建时间',
        ],

        'filters' => [
            'category'   => '设备类别',
            'team'       => '维护团队',
            'technician' => '技术人员',
        ],

        'groups' => [
            'category'   => '设备类别',
            'owner'      => '所有者',
            'technician' => '技术人员',
            'vendor'     => '供应商',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '设备已更新',
                    'body'  => '设备已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '设备已恢复',
                    'body'  => '设备已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '设备已归档',
                    'body'  => '设备已成功归档。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '设备已删除',
                        'body'  => '设备已永久删除。',
                    ],

                    'error' => [
                        'title' => '设备无法删除',
                        'body'  => '此设备被其他记录引用。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '设备已恢复',
                    'body'  => '所选设备已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '设备已归档',
                    'body'  => '所选设备已成功归档。',
                ],
            ],
        ],

        'empty-state' => [
            'create' => [
                'notification' => [
                    'title' => '设备已创建',
                    'body'  => '设备已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title'   => '通用信息',
                'entries' => [
                    'name' => '名称',
                    'note' => '描述',
                ],
            ],

            'settings' => [
                'title'   => '设置',
                'entries' => [
                    'category'   => '设备类别',
                    'team'       => '维护团队',
                    'company'    => '公司',
                    'technician' => '技术人员',
                    'owner'      => '所有者',
                    'location'   => '用于库位',
                ],
            ],

            'product-information' => [
                'title'   => '产品信息',
                'entries' => [
                    'partner'        => '供应商',
                    'partner-ref'    => '供应商编号',
                    'model'          => '型号',
                    'serial-no'      => '序列号',
                    'effective-date' => '生效日期',
                    'cost'           => '成本',
                    'warranty-date'  => '保修到期日',
                ],
            ],

            'maintenance' => [
                'title'   => '维护',
                'entries' => [
                    'expected-mtbf'          => '预期平均故障间隔时间',
                    'maintenance-count'      => '维护数量',
                    'maintenance-open-count' => '未结维护数量',
                    'assigned-at'            => '分配日期',
                    'scraped-at'             => '报废日期',
                ],
                'suffixes' => [
                    'days' => '天',
                ],
            ],
        ],
    ],
];
