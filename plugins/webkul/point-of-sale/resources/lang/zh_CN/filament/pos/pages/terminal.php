<?php

return [
    'common' => [
        'ok'      => '确定',
        'close'   => '关闭',
        'cancel'  => '取消',
        'save'    => '保存',
        'saving'  => '保存中…',
        'discard' => '放弃',
        'clear'   => '清除',
        'apply'   => '应用',
        'open'    => '打开',
        'resume'  => '简历',
        'confirm' => '确认',
        'back'    => '返回',
        'print'   => '打印',
        'new'     => '新建',
        'more'    => '+ 另外 :count 个',
    ],

    'nav' => [
        'home'      => '首页',
        'orders'    => '订单',
        'registers' => '登记簿',
    ],

    'picker' => [
        'title'       => '登记簿',
        'open'        => '开班',
        'resume'      => '简历',
        'discard'     => '放弃会话',
        'open-by'     => '由 :name 打开',
        'closed'      => '已关闭',
        'opening'     => '正在打开…',
        'back-office' => '后台',
        'logout'      => '退出登录',
        'offline'     => '请连接网络以打开收银机。',
        'failed'      => '无法连接服务器。请重试。',

        'discard-confirm' => [
            'heading' => '放弃此会话？',
            'confirm' => '放弃',
        ],

        'empty' => [
            'heading'     => '没有可用的收银台',
            'description' => '在后台创建一个启用的收银台以开始销售。',
        ],
    ],

    'history' => [
        'heading'       => '订单',
        'back'          => '返回',
        'search'        => '按订单、收据、客户或桌号搜索',
        'empty'         => '没有符合该搜索条件的订单。',
        'select-order'  => '选择订单以查看其详情。',
        'walk-in'       => '散客',
        'invoice'       => '发票',
        'invoiced'      => '已开票',
        'print-invoice' => '打印发票',
        'cancel'        => '取消订单',
        'print'         => '打印收据',
        'details'       => '详情',
        'refund'        => '退款',
        'refund-prompt' => '选择要退款的产品并设置数量。',
        'to-refund'     => '待退款',
        'refundable'    => '可退款：:qty',
        'taxes'         => '税',
        'total'         => '合计',
        'paid'          => '已付款',
        'lines'         => '明细行',
        'payments'      => '付款',
        'prev'          => '上一项',
        'next'          => '下一步',
        'page'          => '第 :page 页，共 :total 页',
        'unreachable'   => '无法连接服务器。请检查连接后重试。',
        'failed'        => '请求失败（:status）。',

        'invoice-customer' => [
            'heading'        => '需要客户才能开票',
            'question'       => '是否打开客户列表以选择客户？',
            'select-heading' => '选择要开票的客户',
        ],

        'columns' => [
            'date'     => '日期',
            'receipt'  => '入库单',
            'order'    => '订单',
            'customer' => '客户',
            'cashier'  => '收银员',
            'tracking' => '追踪',
            'table'    => '表格',
            'total'    => '合计',
            'status'   => '状态',
        ],

        'status' => [
            'active'   => '启用',
            'draft'    => '进行中',
            'paid'     => '已付款',
            'done'     => '已过账',
            'invoiced' => '已开票',
            'canceled' => '已取消',
        ],
    ],

    'parked' => [
        'walk-in'         => '散客',
        'items'           => '{1} :count 项|[2,*] :count 项',
        'count'           => '已挂单 :count 个',
        'view-all'        => '查看全部',
        'heading'         => '暂存订单',
        'search'          => '按名称、编号或产品搜索订单',
        'no-match'        => '没有符合该搜索条件的订单。',
        'parked-ago'      => '已暂存 :time',
        'discard'         => '放弃订单',
        'discard-confirm' => [
            'heading'     => '放弃暂存订单？',
            'description' => '其明细行将丢失。此操作无法撤销。',
        ],

        'empty' => [
            'heading'     => '无暂存订单',
            'description' => '您暂存的订单将在此处等待。',
        ],
    ],

    'opening-control' => [
        'heading'                  => '期初控制',
        'cash'                     => '开业现金',
        'previous-closing-balance' => '上一会话结账余额：:amount',
        'note'                     => '开班备注',
        'placeholder'              => '添加开班备注…',
        'confirm'                  => '开班',
        'cancel'                   => '取消',
    ],

    'tabs' => [
        'new'      => '新建订单',
        'all'      => '全部订单',
        'view-all' => '查看全部',
    ],

    'menu' => [
        'label'          => '菜单',
        'orders'         => '订单',
        'cash-in-out'    => '现金存入/取出',
        'create-product' => '创建产品',
        'back-office'    => '后台',
        'close-register' => '关闭收银班次',
        'install'        => '安装应用',
        'theme'          => '切换主题',
        'logout'         => '退出登录',
    ],

    'cash-movement' => [
        'heading' => '现金存入/取出',
        'in'      => '现金存入',
        'out'     => '现金取出',
        'amount'  => '金额',
        'reason'  => '原因',
        'confirm' => '记录移动',
        'close'   => '关闭',

        'notification' => [
            'title' => '现金变动已记录',

            'body' => [
                'in'  => '已向收银抽屉添加 :amount。',
                'out' => '已从收银抽屉取出 :amount。',
            ],
        ],
    ],

    'closing' => [
        'copy'                     => '复制预期金额',
        'heading'                  => '关闭收银机',
        'expected'                 => '钱箱中预期金额',
        'counted'                  => '已盘点',
        'note'                     => '关账备注',
        'confirm'                  => '关闭收银班次',
        'back'                     => '返回收银台',
        'method'                   => '付款方式',
        'total'                    => '合计',
        'opening'                  => '期初',
        'payments'                 => '现金付款',
        'moves'                    => '现金存入/取出',
        'cash-in'                  => '现金存入 :number',
        'cash-out'                 => '现金取出 :number',
        'orders'                   => ':quantity 个订单',
        'difference'               => '差异',
        'count'                    => '现金盘点',
        'clear'                    => '清除',
        'discard'                  => '放弃',
        'daily-sale'               => '每日销售',
        'opening-note'             => '开班备注',
        'authorized-diff'          => '最大允许差异：:amount',
        'authorized-diff-exceeded' => '差异超出允许限额。只有经理才能关闭此收银机。',
        'unbalanced'               => '结账分录不平衡，差额为 :amount。经理必须选择平衡账户才能结账。',
    ],

    'draft-orders' => [
        'heading'       => '错误',
        'message'       => '当订单仍为草稿时，您无法关闭收银台。',
        'review-orders' => '审核订单',
        'cancel-orders' => '取消订单',
    ],

    'product-form' => [
        'heading'             => '新建产品',
        'name'                => '产品名称',
        'name-placeholder'    => '例如 Cheese Burger',
        'barcode'             => '条码',
        'barcode-placeholder' => '例如 1234567890',
        'tracking'            => '跟踪库存',
        'price'               => '销售价格',
        'taxes'               => '销售税',
        'tax-included'        => '（= :amount，含税）',
        'category'            => '收银台类别',
        'unsaleable'          => '不可销售',

        'notification' => [
            'title' => '产品已创建',
        ],

        'error' => [
            'failed'  => '无法创建产品（:status）',
            'offline' => '创建产品需要网络连接。',
        ],
    ],

    'product-info' => [
        'heading'          => '产品信息',
        'inventory'        => '库存',
        'available'        => '在本收银机可用',
        'negative-warning' => '仍允许销售；库存将变为负数，后台将显示缺口。',
        'financials'       => '财务',
        'price'            => '价格',
        'cost'             => '成本',
        'margin'           => '毛利',
        'order'            => '按此顺序',
        'quantity'         => '数量',
        'total-price'      => '价格合计',
        'total-margin'     => '利润合计',
        'add'              => '添加到订单',
    ],

    'customers' => [
        'heading'      => '选择客户',
        'search'       => '搜索客户',
        'no-match'     => '没有客户符合该搜索。离线时只能搜索会话开始时已加载的客户。',
        'clear'        => '移除客户',
        'badge-new'    => '新建',

        'create' => [
            'label'   => '新建客户',
            'heading' => '新建客户',
            'created' => ':name 已添加并选中。',

            'fields' => [
                'name'  => '名称',
                'email' => '电子邮箱',
                'phone' => '电话',
            ],
        ],
    ],

    'variants' => [
        'heading'     => '属性选择',
        'confirm'     => '添加',
        'unavailable' => '此组合不存在。',
    ],

    'lots' => [
        'heading'        => '需要批次/序列号',
        'placeholder'    => '序列号/批次号',
        'add'            => '添加',
        'remove'         => '移除编号',
        'missing'        => '设置批次/序列号',
        'none-available' => '所选产品没有序列号/批次号，且不允许从收银台应用创建。',

        'warning' => [
            'heading' => '部分序列号/批次号缺失',
            'body'    => '您正在销售带序列号/批次号的产品，但其中一些尚未设置。\\n是否仍要继续？',
            'proceed' => '确定',
        ],
    ],

    'notes' => [
        'internal'    => '内部备注',
        'kitchen'     => '厨房备注',
        'heading'     => '添加内部备注',
        'empty'       => '未配置备注模板。',
        'hint'        => '先选择一行，然后选择备注。',
        'placeholder' => '为此行添加备注',
    ],

    'money-details' => [
        'label'            => '硬币/纸币',
        'opening-heading'  => '开业详情：',
        'closing-heading'  => '关账详情：',
        'total'            => '合计：:total',
        'confirm'          => '确认',
        'close'            => '关闭',
        'increase'         => '添加一个',
        'decrease'         => '移除一项',
    ],

    'cart' => [
        'discount' => ':percentage% 折扣',
        'subtotal' => '小计',
        'tax'      => '税',
        'rounding' => '舍入',
        'total'    => '合计',
        'remove'   => '移除 :product',

        'empty' => [
            'description' => '扫描或点选产品开始',
        ],
    ],

    'catalogue' => [
        'search'          => '搜索产品',
        'create-product'  => '创建产品',
        'info'            => ':product 的产品信息',
        'info-depleted'   => ':product 的产品信息，无可用信息',
    ],

    'numpad' => [
        'qty'       => '数量',
        'price'     => '价格',
        'backspace' => '退格',
        'clear'     => 'C',
    ],

    'payment' => [
        'ship-later'                            => '稍后发货',
        'ship-later-heading'                    => '选择发货日期',
        'ship-later-error-heading'              => '配送地址不正确',
        'ship-later-no-customer'                => '在稍后发货此订单前，请先选择客户。',
        'ship-later-no-address'                 => '所选客户需要地址。',
        'select-method'                         => '请选择付款方式',
        'invoice'                               => '发票',
        'change'                                => '更改',
        'remove'                                => '移除 :method 付款',
        'validate'                              => '验证',
        'max-value-title'                       => '已达到最大值',
        'max-value-body'                        => '如果未配置现金支付方式，金额不能高于应付金额。',
        'customer-required-title'               => '必须选择客户',
        'customer-required-body-terminal'       => '确认此订单前请先选择客户；此终端要求选择客户。',
        'customer-required-body-payment-method' => '确认此订单前请先选择客户；所选支付方式要求选择客户。',
        'customer-required-body-invoice'        => '确认此订单生成发票前请先选择客户。',
        'incomplete-title'                      => '需要付款方式',
        'incomplete-body'                       => '确认此订单前请选择可覆盖合计金额的支付方式。',
    ],

    'floor' => [
        'back'      => '楼层',
        'table'     => '桌台 :table',
        'no-table'  => '无餐桌',
        'empty'     => '此楼层尚无餐桌。请在后台添加。',
        'no-floors' => '没有可用楼层。添加新楼层开始使用。',
        'seats'     => '{1} :count 个席位|[2,*] :count 个席位',
        'orders'    => '{1} :count 个订单|[2,*] :count 个订单',
        'guests'    => '{1} :count 位客人|[2,*] :count 位客人',
    ],

    'guests' => [
        'label'     => '访客',
        'heading'   => '客人数量',
        'increase'  => '添加客人',
        'decrease'  => '移除一位客人',
        'per-guest' => '每位客人 :amount',
    ],

    'split' => [
        'label'    => '拆分',
        'heading'  => '拆分账单',
        'hint'     => '点选一行将一件商品移至新账单。再次点选可移动更多。',
        'new-bill' => '新建供应商账单',
        'confirm'  => '拆分订单',
    ],

    'bill' => [
        'label'   => '供应商账单',
        'heading' => '账单打印',
    ],

    'takeaway' => [
        'badge'       => '外带',
        'to-takeaway' => '切换为外带',
        'to-dine-in'  => '切换为堂食',
    ],

    'order-name' => [
        'label'       => '编辑订单名称',
        'heading'     => '编辑订单名称',
        'placeholder' => '例如 18:45 John 4P',
    ],

    'tip' => [
        'label'  => '小费',
        'add'    => '添加小费',
        'change' => '更改小费',
        'remove' => '移除小费',
    ],

    'global-discount' => [
        'label'   => '折扣',
        'heading' => '折扣百分比',
        'apply'   => '应用',
        'hint'    => '替换订单上已有的任何折扣。',
    ],

    'booking' => [
        'book'    => '预订餐桌',
        'release' => '释放餐桌',
    ],

    'transfer' => [
        'label'        => '调拨 / 合并',
        'prompt'       => '选择要转移 :order 的餐桌',
        'has-payments' => '此订单有付款记录。合并到另一张餐桌前请先移除付款。',
    ],

    'table-selector' => [
        'label'       => '表格',
        'heading'     => '餐桌选择器',
        'hint'        => '请输入桌号，或为无桌订单输入名称。',
        'placeholder' => '餐桌编号或名称',
        'jump'        => '跳转',
    ],

    'session-closed' => [
        'heading' => '收银机已关闭',
        'body'    => '此收银机已从另一个窗口或设备关闭。此设备上的未结订单未发送；请重新打开收银机以继续。',
        'back'    => '返回收银机列表',
    ],

    'floor-plan' => [
        'edit'                 => '编辑计划',
        'switch-view'          => '切换楼层视图',
        'view-map'             => '地图视图',
        'view-grid'            => '网格视图',
        'floor-name'           => '楼层名称',
        'background'           => '楼层背景',
        'no-colour'            => '无颜色',
        'add-table'            => '添加餐桌',
        'add-floor'            => '添加楼层',
        'delete-floor'         => '删除楼层',
        'confirm-delete-floor' => '确认删除',
        'table-number'         => '表格',
        'fewer-seats'          => '减少席位',
        'more-seats'           => '增加席位',
        'make-square'          => '设为方形',
        'make-round'           => '设为圆形',
        'duplicate'            => '复制',
        'delete-table'         => '删除餐桌',
        'hint'                 => '拖动餐桌可移动，拖动边角手柄可调整大小，点按餐桌可编辑。',
        'new-floor'            => '楼层 :number',
        'failed'               => '无法保存平面图（:status）。',
        'add-image'            => '添加图片',
        'change-image'         => '更换图片',
        'remove-image'         => '移除图片',
        'zoom-in'              => '放大',
        'zoom-out'             => '缩小',
        'fit'                  => '适应屏幕',
        'unreachable'          => '无法连接服务器。请检查连接后重试。',

        'colours' => [
            'red'        => '红色',
            'orange'     => '橙色',
            'yellow'     => '黄色',
            'green'      => '绿色',
            'teal'       => '蓝绿',
            'blue'       => '蓝色',
            'violet'     => '紫罗兰色',
            'pink'       => '粉色',
            'stone'      => '石色',
            'white'      => '白色',
            'light-grey' => '浅灰色',
            'cream'      => '奶油色',
            'mint'       => '薄荷色',
            'sky'        => '天蓝',
            'lavender'   => '薰衣草色',
            'blush'      => '腮红粉',
            'warm-grey'  => '暖灰色',
        ],
    ],

    'receipt' => [
        'phone'      => '电话：',
        'served-by'  => '收银员：:cashier',
        'lot-number' => '批次号 :numbers',
        'untaxed'    => '不含税金额',
        'rounding'   => '舍入',
        'total'      => '合计',
        'change'     => '更改',
        'order'      => '订单 :order',
        'new-order'  => '新建订单',
        'guests'     => '{1} :count 位客人|[2,*] :count 位客人',
    ],

    'install' => [
        'installed'   => '此收银机已作为应用安装在此设备上。',
        'unavailable' => '此浏览器无法安装收银机。需要通过 HTTPS 使用 Chrome 或 Edge。',
        'label'       => '安装应用',
    ],

    'scanner' => [
        'unsupported'   => '此浏览器无法使用摄像头扫描。请改用连接的条码扫描枪。',
        'hardware-hint' => '外接条码扫描枪无需打开此项即可在收银台各处使用。',
        'heading'       => '扫描条码',
        'start'         => '用相机扫描',
        'stop'          => '停止',
    ],

    'drafts' => [
        'not-shared' => '此订单未与其他收银台共享',
        'rejected'   => '服务器拒绝了此订单。',
    ],

    'kitchen' => [
        'order'        => '订单',
        'new'          => '新建',
        'cancelled'    => '已取消',
        'note-changed' => '备注已更改',
        'dine-in'      => '堂食',
        'takeaway'     => '外带',
        'to-takeaway'  => '堂食 → 外带',
        'to-dine-in'   => '外带 → 堂食',
        'by'           => '由 :name',
        'table'        => '桌台 :table',
        'order-note'   => '订单备注',
        'offline'      => '发送到厨房需要网络连接。',
        'nothing'      => '没有新内容要发送到厨房。',
    ],

    'rejected' => [
        'settled-heading' => '已在其他收银台付款',
        'failed-heading'  => '此订单未保存',
        'order'           => '订单 :order',
        'table'           => '桌台 :table',
        'settled-body'    => ':order 已在另一台收银机付款。此销售未记录。',
        'give-back'       => '退还 :amount 给客户。',
        'failed-body'     => '无法在服务器上保存 :order。',
        'returned'        => '已退还金额',
        'dismiss'         => '关闭',
    ],

    'offline' => [
        'banner'              => '离线 — 销售继续进行，连接恢复后同步',
        'waiting'             => '有 :count 个订单等待同步',
        'rejected'            => '服务器拒绝了 :count 个订单',
        'storage-unavailable' => '本地存储不可用 — 请重新加载后再接受更多订单',
        'retry'               => '重试',
        'lost-heading'        => '连接已断开',
        'lost-body'           => '在连接恢复之前，收银台将以受限功能运行。',
        'continue'            => '以受限功能继续',
    ],

    'actions' => [
        'customer' => '客户',
        'note'     => '备注',
        'payment'  => '付款',
        'heading'  => '操作',
        'label'    => '操作',

        'cancel-order' => [
            'label'   => '取消订单',
            'confirm' => '确认',
            'hint'    => '其明细行将丢失。此操作无法撤销。',
            'failed'  => '无法取消订单（:status）。',
            'offline' => '取消此订单需要网络连接。',
        ],
    ],

    'price-lists' => [
        'label'   => '价格表',
        'heading' => '选择价目表',
        'default' => '默认价格',
    ],

    'notification' => [
        'success' => [
            'title' => '订单已完成',
            'body'  => '订单 :order 已结算。',
        ],

        'queued' => [
            'title' => '订单已离线排队',
            'body'  => '有 :count 个订单将在连接恢复时同步。',
        ],
    ],
];
