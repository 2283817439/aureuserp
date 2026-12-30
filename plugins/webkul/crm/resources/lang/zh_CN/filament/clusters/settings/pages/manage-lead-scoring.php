<?php

return [
    'title'       => '管理线索评分',
    'description' => '每条未结线索和商机的赢单概率根据您的赢单和丢单历史计算。始终会使用阶段和销售团队。',

    'form' => [
        'variables'          => '同时考虑',
        'variables-helper'   => '概率考虑记录的哪些详情。',
        'start-date'         => '考虑自以下日期起创建的线索',
        'start-date-helper'  => '留空以使用全部历史记录。',
        'update'             => '更新评分概率',
        'update-description' => '保存这些选择，根据赢单与丢单历史重新学习，并重新计算所有未结记录。',
        'updated'            => '已更新 :count 条未结记录的概率。',
    ],
];
