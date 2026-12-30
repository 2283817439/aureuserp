<?php

return [
    'model-label'        => '客户',
    'plural-model-label' => '客户',

    'navigation' => [
        'title' => '客户',
    ],

    'table' => [
        'columns' => [
            'name'        => '名称',
            'phone'       => '电话',
            'email'       => '电子邮箱',
            'salesperson' => '销售员',
            'city'        => '城市',
            'country'     => '国家',
            'company'     => '公司',
        ],
    ],

    'grid' => [
        'opportunities' => '{1} :count 个商机|[0,*] :count 个商机',
        'sale-orders'   => '{1} :count 张销售订单|[0,*] :count 张销售订单',
    ],

    'board' => [
        'unauthorized' => '此客户无法移到该列。',
    ],

    'actions' => [
        'merge' => [
            'label'              => '合并',
            'heading'            => '合并客户',
            'description'        => '与被合并客户关联的所有内容（商机、订单、子联系人、消息……）将移至您保留的客户。其空字段将由其他客户填充，其他客户将被归档。',
            'submit'             => '合并客户',
            'destination'        => '要保留的客户',
            'destination-helper' => '其他所选客户将合并到此客户中。',
            'invalid'            => '请至少选择两位您有权编辑和归档的客户。',
            'notification'       => '已将 :count 位客户合并到 :name。',
            'log'                => '已合并客户：:names',
        ],

        'vcard' => [
            'label' => '下载（vCard）',
        ],

        'portal' => [
            'label'        => '授予门户访问权限',
            'description'  => '每位留有邮箱地址的所选客户都会收到设置门户密码的邀请。',
            'notification' => '已向 :granted 位客户授予门户访问权限，跳过 :skipped 位（无邮箱、已有访问权限、邮箱已被使用或无访问权限）。',
        ],
    ],

    'infolist' => [
        'sections' => [
            'overview' => '概览',
        ],

        'fields' => [
            'opportunities' => '商机',
            'sale-orders'   => '销售订单',
        ],
    ],
];
