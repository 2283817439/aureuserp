<?php

return [
    'breadcrumb' => '品牌',
    'title'      => '品牌',
    'group'      => '通用',

    'navigation' => [
        'label' => '品牌',
    ],

    'form' => [
        'tabs' => [
            'colors' => '品牌颜色',
            'logo'   => '标志与网站图标',
        ],

        'sections' => [
            'colors' => [
                'title'       => '品牌颜色',
                'description' => '设置管理面板与客户面板所用的颜色。点击任意颜色的信息图标可预览保存前的效果。',
            ],
            'palettes' => [
                'title'       => '建议的配色方案',
                'description' => '从我们预设的配色方案中选择，或创建您自己的方案。',
            ],
            'logo' => [
                'title'       => '标志与网站图标',
                'description' => '覆盖管理面板和客户面板中使用的徽标和网站图标。字段留空则保留默认。',
            ],
        ],

        'fields' => [
            'light-logo'         => '浅色 Logo',
            'light-logo-helper'  => '在浅色背景上显示。替代默认标志。',
            'dark-logo'          => '深色标志',
            'dark-logo-helper'   => '启用深色模式时显示。',
            'favicon'            => '网站图标',
            'favicon-helper'     => '浏览器标签页图标。',
            'logo-height'        => 'Logo 高度',
            'logo-height-helper' => 'CSS 高度值，例如 2rem 或 40px。',
            'primary-color'      => '主要',
            'gray-color'         => '灰色',
            'danger-color'       => '危险',
            'info-color'         => '信息',
            'success-color'      => '成功',
            'warning-color'      => '警告',
        ],

        'palettes' => [
            'coral'       => '珊瑚红',
            'ocean'       => '海洋蓝',
            'forest'      => '森林绿',
            'purple'      => '紫梦',
            'modern'      => '现代灰',
            'apply'       => '使用此项',
            'custom-hint' => '需要其他颜色？使用上方取色器设置您自己的颜色。',
        ],

        'preview' => [
            'title'             => '实时预览',
            'heading'           => '颜色预览',
            'description'       => '查看所选颜色在整个应用中的效果。',
            'hint'              => '点击任一颜色的信息图标，即可实时预览所选颜色在整个应用中的效果。',
            'shade-note'        => '色阶 600（用于按钮）',
            'light'             => '浅色主题',
            'dark'              => '深色主题',
            'search'            => '搜索…',
            'primary-button'    => '主要按钮',
            'secondary-button'  => '次要按钮',
            'alert'             => '这是一条信息消息。',
            'card-title'        => '卡片标题',
            'card-body'         => '这是示例内容，用于展示所选颜色下文本和表面的效果。',
            'link'              => '查看详情',
            'input-label'       => '标题文本',
            'input-placeholder' => '输入字段',

            'nav' => [
                'dashboard' => '仪表板',
                'products'  => '产品',
                'orders'    => '订单',
                'customers' => '客户',
                'settings'  => '设置',
            ],

            'status' => [
                'success' => '成功',
                'info'    => '信息',
                'warning' => '警告',
                'danger'  => '危险',
            ],
        ],
    ],

    'actions' => [
        'reset' => [
            'label' => '恢复默认',
        ],
    ],
];
