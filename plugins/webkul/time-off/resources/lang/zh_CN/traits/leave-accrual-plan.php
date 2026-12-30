<?php

return [
    'form' => [
        'fields' => [
            'accrual-amount'              => '计提金额',
            'accrual-value-type'          => '计提值类型',
            'accrual-frequency'           => '计提频率',
            'accrual-day'                 => '累积日',
            'day-of-month'                => '每月第几天',
            'first-day-of-month'          => '每月第一天',
            'second-day-of-month'         => '每月第二个日期',
            'first-period-month'          => '首期月',
            'first-period-day'            => '首期日',
            'second-period-month'         => '第二周期月份',
            'second-period-day'           => '第二周期日',
            'first-period-year'           => '首期年',
            'cap-accrued-time'            => '限制累积时间上限',
            'days'                        => '天',
            'start-count'                 => '开始盘点',
            'start-type'                  => '开始类型',
            'action-with-unused-accruals' => '未使用累积额的处理方式',
            'milestone-cap'               => '里程碑上限',
            'maximum-leave-yearly'        => '每年最大休假天数',
            'accrual-validity'            => '累积有效期',
            'accrual-validity-count'      => '累积有效期数量',
            'accrual-validity-type'       => '累积有效期类型',
            'advanced-accrual-settings'   => '高级累积设置',
            'after-allocation-start'      => '分配开始日期之后',
            'to-date'                     => '截至日期',
        ],
    ],

    'table' => [
        'columns' => [
            'accrual-amount'     => '计提金额',
            'accrual-value-type' => '计提值类型',
            'frequency'          => '频率',
            'maximum-leave-days' => '最大休假天数',
        ],

        'groups' => [
            'accrual-amount'       => '计提金额',
            'accrual-value-type'   => '计提值类型',
            'frequency'            => '频率',
            'maximum-leave-days'   => '最大休假天数',
        ],

        'filters' => [
            'accrual-frequency'           => '计提频率',
            'start-type'                  => '开始类型',
            'cap-accrued-time'            => '计提休假上限',
            'action-with-unused-accruals' => '未使用累计额的处理',
            'accrual-amount'              => '计提金额',
            'accrual-frequency'           => '计提频率',
            'start-type'                  => '开始类型',
            'created-at'                  => '创建时间',
            'updated-at'                  => '更新时间',
        ],

        'header-actions' => [
            'created' => [
                'title' => '新建休假累计计划',

                'notification' => [
                    'title' => '休假累积计划已创建',
                    'body'  => '休假计提计划已成功创建。',
                ],
            ],
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '休假累积计划已更新',
                    'body'  => '休假计提计划已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '休假累积计划已删除',
                    'body'  => '休假计提计划已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [

            'delete' => [
                'notification' => [
                    'title' => '休假累积计划已删除',
                    'body'  => '休假计提计划已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'accrual-amount'              => '计提金额',
            'accrual-value-type'          => '计提值类型',
            'accrual-frequency'           => '计提频率',
            'accrual-day'                 => '累积日',
            'day-of-month'                => '每月第几天',
            'first-day-of-month'          => '每月第一天',
            'second-day-of-month'         => '每月第二个日期',
            'first-period-month'          => '首期月',
            'first-period-day'            => '首期日',
            'second-period-month'         => '第二周期月份',
            'second-period-day'           => '第二周期日',
            'first-period-year'           => '首期年',
            'cap-accrued-time'            => '限制累积时间上限',
            'days'                        => '天',
            'start-count'                 => '开始盘点',
            'start-type'                  => '开始类型',
            'action-with-unused-accruals' => '未使用累积额的处理方式',
            'milestone-cap'               => '里程碑上限',
            'maximum-leave-yearly'        => '每年最大休假天数',
            'accrual-validity'            => '累积有效期',
            'accrual-validity-count'      => '累积有效期数量',
            'accrual-validity-type'       => '累积有效期类型',
            'advanced-accrual-settings'   => '高级累积设置',
            'after-allocation-start'      => '分配开始日期之后',
        ],
    ],
];
