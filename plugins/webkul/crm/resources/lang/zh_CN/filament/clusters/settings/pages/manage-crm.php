<?php

return [
    'title' => '管理 CRM',

    'actions' => [
        'assign-now' => [
            'label'        => '立即分配',
            'description'  => '立即按分配规则将未分配线索分配给销售团队和销售员。',
            'notification' => '已将 :teams 条线索分配给销售团队、:salespeople 条分配给销售员。',
        ],
    ],

    'form' => [
        'use-leads' => [
            'label'  => '线索资格认定',
            'helper' => '在创建商机前添加资格审核步骤。',
        ],

        'recurring-revenues' => [
            'label'  => '周期性收入计划',
            'helper' => '为商机定义周期性计划与收入。',
        ],

        'multi-teams' => [
            'label'  => '属于多个团队的销售人员',
            'helper' => '将销售员分配到多个销售团队。',
        ],

        'auto-assignment' => [
            'label'        => '线索自动分配',
            'helper'       => '根据规则定期分配线索。所有销售团队默认使用此设置，除非另有指定。',
            'running'      => '运行中',
            'manual'       => '手动',
            'auto'         => '重复',
            'repeat-every' => '重复间隔',
            'unit'         => '单位',
            'next-run'     => '下次运行：:date',

            'units' => [
                'minutes' => '分钟',
                'hours'   => '小时',
                'days'    => '天',
                'weeks'   => '周',
            ],
        ],
    ],
];
