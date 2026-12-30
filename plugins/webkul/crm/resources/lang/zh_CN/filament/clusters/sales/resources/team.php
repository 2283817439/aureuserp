<?php

return [
    'model-label'        => '销售团队',
    'plural-model-label' => '销售团队',

    'navigation' => [
        'title' => '团队',
    ],

    'table' => [
        'columns' => [
            'name'    => '销售团队',
            'members' => '成员',
            'company' => '公司',
        ],

        'filters' => [
            'team-leader' => '团队负责人',
            'created-at'  => '创建时间',
        ],

        'actions' => [
            'pipeline' => [
                'label' => '销售管道',
            ],
        ],
    ],

    'grid' => [
        'quotations'         => '{1} :count 张报价单|[0,*] :count 张报价单',
        'configuration'      => '配置',
        'menu'               => '团队菜单',
        'open-opportunities' => '{1} :count 个未结商机|[0,*] :count 个未结商机',
        'orders-to-invoice'  => '{1} :count 个待开票订单|[0,*] :count 个待开票订单',
        'chart'              => '每周新增商机',
        'sample-data'        => '示例数据',
        'new'                => '新建',
        'invoiced-month'     => '本月已开票',
        'of-target'          => '已开票 :invoiced/:target',
    ],

    'grid-menu' => [
        'leads'         => '线索',
        'opportunities' => '商机',
        'quotations'    => '报价单',
        'sales-orders'  => '销售订单',
        'color'         => '颜色',
    ],
];
