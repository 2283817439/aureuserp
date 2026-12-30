<?php

return [
    'title' => '管理作业',

    'form' => [
        'enable-work-orders' => [
            'label'       => '工单',
            'helper-text' => '在指定工作中心执行工序。',
            'link-text'   => '配置工作中心',
        ],

        'enable-work-order-dependencies' => [
            'label'       => '工单依赖关系',
            'helper-text' => '设置工单的处理顺序。在每个物料清单的「其他」选项卡中启用此功能。',
        ],

        'enable-byproducts' => [
            'label'       => '副产品',
            'helper-text' => '生产过程中生成副产品（A + B → C + D）。',
        ],
    ],
];
