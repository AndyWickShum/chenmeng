<?php
if (!defined('IN_CRONLITE')) {
    exit();
}
use \core\Price as Price;

if ($isLogin2 == 1) {
    $price_obj = new Price($userrow['zid'], $userrow);
} elseif ($is_fenzhan == true) {
    $price_obj = new Price($siterow['zid'], $siterow);
} else {
    $price_obj = new Price(1);
}

$html   = '';
$kw     = isset($_GET['kw']) ? input('get.kw', 1) : null;
$is_sub = false;
if (!empty($kw)) {
    $html = '<div class="seachbox"><p>包含内容<span>' . $kw . '</span>的搜索结果如下</p></div>';
    $rs   = $DB->query("SELECT * FROM `pre_tools` WHERE active=1 AND close='0' AND `name` LIKE :kw ORDER BY `tid` DESC", ['%' . $kw . '%']);
    $rows = array();
    if ($rs) {
        $rows = $DB->fetchAll($rs);
    }
    $classInfo = [];
} elseif (!empty($_GET['cid'])) {
    $cid = intval(input('get.cid', 1));
    if ($DB->count("SELECT * FROM `pre_class` WHERE `active`=1 AND `upcid`='{$cid}'") > 0) {
        $sql    = "SELECT *,(SELECT count(*) FROM `pre_tools` AS B WHERE A.`cid`=B.`cid`) AS num FROM `pre_class` AS A WHERE active=1 AND upcid='{$cid}' ORDER BY `sort` ASC";
        $rs     = $DB->query($sql);
        $rows   = array();
        $is_sub = true;
        if ($rs) {
            $rows = $DB->fetchAll($rs);
        }
        $classInfo = [];
    } else {
        $sql  = "SELECT * FROM cmy_tools WHERE active=1 AND close='0' AND (`cid` = {$cid} OR {$cid} IN (`cids`)) ORDER BY `sort` ASC";
        $rs   = $DB->query($sql);
        $rows = array();
        if ($rs) {
            $rows = $DB->fetchAll($rs);
        }
        $classInfo = $DB->get_row("SELECT * FROM `pre_class` WHERE `cid` ='{$cid}' LIMIT 1");
    }
}

$stock_count = 0;
if (isset($price_obj)) {
    foreach ($rows as $key => $tool) {
        $stock       = 0;
        $stock_count = $DB->count("SELECT count(*) FROM cmy_stock where tid= ?", [$tool['tid']]);
        if ($tool['specs_id'] > 0 && $stock_count > 0) {
            $stock_row      = $DB->get_row("SELECT * FROM cmy_stock where tid= ? ORDER BY `value` ASC LIMIT 1", [$tool['tid']]);
            $tool['price1'] = $stock_row['price1'];
            $tool['prid']   = $stock_row['prid'];
            $stock          = $DB->count("SELECT sum(stock) FROM `pre_stock` where tid= ?", [$tool['tid']]);
        }

        $price_obj->setToolInfo($tool['tid'], $tool);
        if ($isLogin2 == 1) {
            $tool['price'] = $price_obj->getBuyPrice($tool['tid']);
        } else {
            $tool['price'] = $price_obj->getToolPrice($tool['tid']);
        }
        if ($stock) {
            $tool['stock'] = $stock;
        }
        $rows[$key] = $tool;
    }

}
$defaultImg = $weburl . 'assets/img/Product/default.png';
$title      = '分类商品查看';

include_once TEMPLATE_ROOT . 'mall/head.php';

echo <<<'html'
</head>
<body>
<div class="headerbox">
    <div class="header">
        <div class="headerflex">
            <div class="headerL">
                <a onclick="javascript:history.back(-1)" class="goback">
                    <i class="fa fa-angle-left"></i>
                </a>
            </div>
            <div class="headerC0">
                <div class="ssdiv">
                    <input type="text" id="content" placeholder="输入商品关键词~再回车" onkeydown="if(event.keyCode==13){$(\'#submitSeach\').click()}">
                    <a id="submitSeach"><i class="fa fa-search"></i></a>
                </div>
            </div>
        </div>

    </div>
</div>
<div class="clear"></div>
<div class="hbox"></div>
<div class="likebox">
html;

echo $html;
echo '<ul>';

foreach ($rows as $key => $tool) {
    if ($tool['shopimg'] == '') {
        if (!empty($classInfo['shopimg'])) {
            $tool['shopimg'] = $classInfo['shopimg'];

        } else {
            $tool['shopimg'] = $defaultImg;
        }
    }
    if (!preg_match('/http/', $tool['shopimg'])) {
        $tool['shopimg'] = $weburl . $tool['shopimg'];
    }
    if ($is_sub === true) {
        echo '<li>
          <p class="proimg">
                <a href="' . @getCateUrl($tool['cid']) . '">';
        echo '<img onerror="this.src=\'' . $defaultImg . '\'" src="' . $tool['shopimg'] . '" class="proimg">';
        echo '
                </a>
            </p>
            <p class="tit">' . $tool['name'] . '</p>
            <div class="num">
                包含<span>' . $tool['num'] . '</span>个商品
            </div>
            <div class="btn">
                <a href="' . @getCateUrl($tool['cid']) . '">查看商品</a>
            </div>
        </li>
        ';
    } else {
        echo '<li>
            <p class="proimg">
                <a href="' . @getDetailUrl($tool['tid']) . '">';
        echo '<img onerror="this.src=\'' . $defaultImg . '\'" src="' . $tool['shopimg'] . '" class="proimg">';
        echo '
                </a>
            </p>
            <div class="tit">' . $tool['name'] . '</div>
            <div class="stock-box row ' . ($conf['template_sale'] == 1 ? '' : 'hide') . '" style="margin-right: 0; margin-left: 0;">
                <div class="col-xs-6 sale">已售:' . $tool['sale'] . '</div>
                <div class="col-xs-6 stock">
                ';
        if ($tool['stock_open'] == 1 && $stock_count == 0) {
            $stock = $tool['stock'];
        } else {
            if ($tool['stock'] || $stock_count > 0) {
                $stock = $tool['stock'];
            } else {
                $stock = '不限';
            }
        }
        if (is_numeric($stock)) {
            if ($stock > 6) {
                echo '<span class="stock-info">剩:' . $stock . '</span>';
            } else {
                echo '<span class="stock-warning">剩:' . $stock . '</span>';
            }
        } else {
            echo '<span class="stock-info">剩:' . $stock . '</span>';
        }
        echo '</div>
            <div class="col-xs-6 type">';
        if ($tool['is_curl'] == 2) {
            echo '<span class="info">代充</span>';
        } elseif ($tool['is_curl'] == 4) {
            echo '<span class="success">**</span>';
        } else {
            echo '<span class="warning">人工</span>';
        }

        echo ' </div>
            </div>
            <div class="price">
                <b>￥' . $tool['price'] . '</b>
            ' . ($conf['template_mall_old'] == 1 ? '<span>' . @getOldPrice($tool['price'], $tool['tid']) . '</span>' : '') . '
                <a href="' . @getDetailUrl($tool['tid']) . '">
                    <i class="fa fa-shopping-cart shop-cart"></i>
                </a>
            </div>
        </li>
        ';
    }
}

if (count($rows) == 0) {
    echo '<li class="noShopInfo"><h3>哇哦~ 该分类下一个商品也木有</h3></li>';
}

echo '</ul>
</div>';

echo '<div class="fbox"></div>
<div class="footbox">
    <div class="footer">
        ' . $footer_html . '
    </div>
</div>
</body>
<script src="' . $cdnpublic . 'layer/2.3/layer.js"></script>
<script>
    $("#submitSeach").on("click",function(){
        var content = $("#content").val();
        if ("" == content) {
            layer.msg("皮~你还没有输入搜索关键词哦");
            return false;
        }
        var url = "./?act=seach&kw=" + content;
        window.location.href = url;
    });
</script>
</html>';
