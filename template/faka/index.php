<?php
if (!defined('IN_CRONLITE')) {
    exit();
}

if (!file_exists(TEMPLATE_ROOT . 'faka/head.php')) {
    sysmsg("该模板缺少核心菜单支持库head.php文件，请换一个模板！");
}
if (!file_exists(TEMPLATE_ROOT . 'faka/query.php')) {
    sysmsg("该模板缺少核心查单支持库query.php文件，请换一个模板！");
}
if (!file_exists(TEMPLATE_ROOT . 'faka/product.php')) {
    sysmsg("该模板缺少核心下单支持库product.php文件，请换一个模板！");
}

include TEMPLATE_ROOT . 'faka/head.php';

if ($_GET['query'] || $_GET['act'] == 'query' || $_GET['buyok']) {include_once TEMPLATE_ROOT . 'faka/query.php';exit(0);}
;
if ($_GET['product'] || $_GET['act'] == 'product') {require_once TEMPLATE_ROOT . 'faka/product.php';exit(0);}
;
if ($isLogin2 == 1) {
    $price_obj = new \core\Price($userrow['zid'], $userrow);
    $cookiesid = $userrow['zid'];
    if ($userrow['power'] > 0) {
        $siterow = $userrow;
    }

    $sitezid = $userrow['zid'];
} elseif ($is_fenzhan == true) {
    $price_obj = new \core\Price($siterow['zid'], $siterow);
    $sitezid   = $siterow['zid'];
} else {
    $price_obj = new \core\Price(1);
    $sitezid   = 1;
}

if (defined('HTTPS_ROOT') && HTTPS_ROOT) {
    $hosturl = 'https://' . $_SERVER['HTTP_HOST'] . '/';
} else {
    $hosturl = 'http://' . $_SERVER['HTTP_HOST'] . '/';
}

if ($isLogin2) {
    $rs = $DB->query("SELECT * from pre_class where `active`=1 and (upcid is NULL or upcid<1) order by sort asc");
} else {
    $rs = $DB->query("SELECT * from pre_class where `islogin`=0 AND `active`=1 and (upcid is NULL or upcid<1) order by sort asc");
}
$classList = [];
if ($rs) {
    $classList = $rs->fetchAll();
}

function display_type($tool)
{
    global $DB, $conf;
    $info = [];
    if ($tool['is_curl'] == 2) {
        $type = !empty($conf['faka_label_auto']) ? $conf['faka_label_auto'] : '自动代充';
        $info = ['type' => '<span class="daichong">' . $type . '</span>', 'stock' => '库存:不限量'];
    } else if ($tool['is_curl'] == 4) {
        $have = $DB->count("SELECT count(*) FROM `pre_faka` where tid=:tid and orderid<1", [':tid' => $tool['tid']]);
        $type = !empty($conf['faka_label_faka']) ? $conf['faka_label_faka'] : '自动**';
        $info = ['type' => '<span class="faka">' . $type . '</span>', 'stock' => '库存:' . $have . '个'];
    } else {
        $type = !empty($conf['faka_label_private']) ? $conf['faka_label_private'] : '手动发货';
        $info = ['type' => '<span class="shoudon">' . $type . '</span>', 'stock' => '库存:不限量'];
    }

    if ($tool['active'] != 1) {
        $info['stock'] = '<span style="color:#FF5722">商品已下架</span>';
    }
    return $info;
}

$defaultimg = $cdnserver . 'assets/img/Product/default.png';

if ($is_mb === true) {
    include_once TEMPLATE_ROOT . 'faka/wapindex.php';
} else {
    include_once TEMPLATE_ROOT . 'faka/pcindex.php';
}

include_once TEMPLATE_ROOT . 'faka/footer.php';
