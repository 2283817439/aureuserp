<?php

return [
    'model-label'        => '等级',
    'plural-model-label' => '等级',

    'navigation' => [
        'title' => '等级',
        'group' => '成员',
    ],

    'header-actions' => [
        'create' => '新建级别',
    ],

    'form' => [
        'name'          => '名称',
        'weight'        => '级别权重',
        'weight-helper' => '该级别的合作伙伴获得线索的可能性。0 表示无线索。',
    ],

    'table' => [
        'columns' => [
            'name'     => '名称',
            'weight'   => '级别权重',
            'partners' => '联系人',
        ],
    ],

    'tabs' => [
        'active'   => '启用',
        'archived' => '已归档',
    ],

    'notifications' => [
        'created'  => '级别已创建',
        'updated'  => '级别已更新',
        'restored' => '级别已恢复',
        'deleted'  => '级别已删除',
    ],

    'contact' => [
        'section'       => '合作伙伴级别',
        'level'         => '等级',
        'weight'        => '级别权重',
        'weight-helper' => '留空以使用该级别的权重。',
    ],
];
