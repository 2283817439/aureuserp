<?php

return [
    'plugin-groups' => [
        'Account' => '账户',
        'Accounting' => '会计',
        'Analytic' => '数据分析',
        'Barcode' => '条码',
        'Blog' => '博客',
        'Chatter' => '动态讨论',
        'Contact' => '联系人',
        'Crm' => '客户关系',
        'Employee' => '员工',
        'Field' => '自定义字段',
        'FullCalendar' => '日历',
        'Inventory' => '库存',
        'Invoice' => '发票',
        'Maintenance' => '维护',
        'Manufacturing' => '生产制造',
        'Partner' => '合作伙伴',
        'Payment' => '付款',
        'PluginManager' => '插件管理器',
        'PointOfSale' => '收银台',
        'Product' => '产品',
        'Project' => '项目',
        'Purchase' => '采购',
        'Recruitment' => '招聘',
        'Sale' => '销售',
        'Security' => '安全',
        'Support' => '支持',
        'TableViews' => '表格视图',
        'TimeOff' => '休假',
        'Timesheet' => '工时表',
        'Website' => '网站',
    ],

    'permission-descriptions' => [
        'view_any'         => '列出并浏览所有记录。',
        'view'             => '详细查看单条记录。',
        'create'           => '创建新记录。',
        'update'           => '编辑并保存现有记录。',
        'delete'           => '删除单条记录。',
        'delete_any'       => '一次删除多条记录。',
        'force_delete'     => '永久删除一条记录。',
        'force_delete_any' => '永久删除多条记录。',
        'restore'          => '恢复一条已归档记录。',
        'restore_any'      => '恢复多条已归档记录。',
        'reorder'          => '更改记录的排序顺序。',
    ],

    'form' => [
        'fields' => [
            'web'     => '网络',
            'sanctum' => 'Sanctum',
        ],
    ],

    'notification' => [
        'system-role-delete' => [
            'title' => '系统角色无法删除',
            'body'  => '这是系统角色，无法删除。',
        ],
    ],

    'table' => [
        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '角色已删除',
                    'body'  => '角色已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '角色已删除',
                    'body'  => '所选角色已成功删除。',
                ],
            ],
        ],
    ],
];
