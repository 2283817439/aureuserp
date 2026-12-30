<?php

return [
    'title' => '入/出',

    'tabs' => [
        'todo'     => '待办',
        'done'     => '已完成',
        'incoming' => '入站',
        'outgoing' => '发件',
        'internal' => '内部',
    ],

    'table' => [
        'columns' => [
            'date'                 => '日期',
            'reference'            => '编号',
            'product'              => '产品',
            'package'              => '包装',
            'lot'                  => '批次 / 序列号',
            'source-location'      => '源库位',
            'destination-location' => '目标库位',
            'quantity'             => '数量',
            'unit'                 => '单位',
            'state'                => '状态',
            'done-by'              => '完成人',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '库存移动已删除',
                    'body'  => '库存移动已成功删除。',
                ],
            ],
        ],
    ],
];
