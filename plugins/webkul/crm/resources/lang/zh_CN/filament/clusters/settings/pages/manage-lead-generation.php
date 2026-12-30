<?php

return [
    'title'       => '管理线索生成',
    'description' => '根据网站访客创建线索。',

    'form' => [
        'visits-to-leads'   => '访客转线索',
        'helper'            => '根据符合「访客转线索」规则的网站访问创建线索。',
        'no-rules'          => '尚无生效规则：添加规则前，访问不会创建线索。',
        'manage-rules'      => '管理规则',
        'active-rules'      => ':count 条有效规则。',
        'website-missing'   => '请安装 Website 插件以使用此设置。',
        'generate-existing' => '为现有访客创建线索',
        'generate-help'     => '将现行规则应用于 :count 名尚无线索的访客已访问的页面。',
        'generated'         => '已从现有访客创建 :count 条线索。',
    ],
];
