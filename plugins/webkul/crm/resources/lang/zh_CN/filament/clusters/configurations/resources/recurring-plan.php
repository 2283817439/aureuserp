<?php

return [
    'model-label'        => '周期性计划',
    'plural-model-label' => '周期性计划',

    'navigation' => [
        'title' => '周期性计划',
    ],

    'header-actions' => [
        'create' => '新建周期计划',
    ],

    'form' => [
        'name'             => '计划名称',
        'name-placeholder' => '例如 Monthly',
        'months'           => '月数',
        'months-helper'    => '经常性收入覆盖的月数（按月 = 1，按年 = 12）。',
    ],

    'table' => [
        'columns' => [
            'name'          => '计划',
            'months'        => '月',
            'opportunities' => '商机',
        ],
    ],

    'tabs' => [
        'active'   => '启用',
        'archived' => '已归档',
    ],

    'notifications' => [
        'created'  => '周期计划已创建',
        'updated'  => '周期计划已更新',
        'restored' => '周期计划已恢复',
        'deleted'  => '周期计划已删除',
    ],

    'opportunity' => [
        'recurring-revenue' => '周期性收入',
        'plan'              => '周期性计划',
        'mrr'               => '月度经常性收入',
    ],
];
