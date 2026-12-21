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
$is_gift = false;
if (!empty($_GET['tid'])) {
    $tid  = input('get.tid');
    $tool = $DB->get_row("SELECT * FROM `pre_tools` WHERE tid=:tid", [':tid' => $tid]);
    if (!$tool) {
        @showErrPage("该商品不存在，请联系网站客服确认后再试");
    } elseif ($tool['active'] != 1) {
        @showErrPage("该商品已下架，请联系网站客服确认后再试");
    }
    $is_stock = false;
    if (isset($_SESSION['gift_id']) && $_SESSION['gift_tid'] == $tool['tid']) {
        $is_gift       = true;
        $tool['price'] = $conf["cjmoney"] > 0 ? sprintf('%.2f', $conf["cjmoney"]) : 0;
    } else {

        if ($tool['prid'] == 0 && $tool['specs_id'] > 0) {
            $specs       = $DB->get_row("SELECT * FROM `pre_specs` WHERE `id`= ? LIMIT 1", [$tool['specs_id']]);
            $stock_count = $DB->count("SELECT count(*) FROM `pre_stock` where tid= ? ORDER BY `value` ASC", [$tid]);
            $options     = [];
            if ($stock_count > 0) {
                $stockrs = $DB->query("SELECT * FROM `pre_stock` where tid= ? ORDER BY `value` ASC", [$tid]);
                if ($stockrs) {
                    $rows = $DB->fetchAll($stockrs);
                    $i    = 0;
                    foreach ($rows as $key => $row) {
                        if ($i === 0) {
                            $tool['price1'] = $row['price1'];
                            $tool['prid']   = $row['prid'];
                            $price_obj->setToolInfo($tool['tid'], $tool);
                            $price_obj->setStockInfo($tool['tid'], $stock_row);
                            if ($isLogin2 == 1) {
                                $tool['price'] = $price_obj->getBuyPrice($tool['tid']);
                            } else {
                                $tool['price'] = $price_obj->getToolPrice($tool['tid']);
                            }
                        }
                        $options[$key] = $row;
                        $i++;
                    }
                }
                $tool['specs']   = $specs;
                $tool['options'] = $options;
                $tool['attach']  = $specs['attach'];
                $is_stock        = true;
            } else {
                @showErrPage("该商品价格定义错误，请联系网站客服处理！");
            }

        } else {
            $price_obj->setToolInfo($tool['tid'], $tool);
            if ($isLogin2 == 1) {
                $tool['price'] = $price_obj->getBuyPrice($tool['tid']);
            } else {
                $tool['price'] = $price_obj->getToolPrice($tool['tid']);
            }
        }
        if ($tool['attr_id'] > 0) {
            $is_stock  = true;
            $attribute = $DB->get_row("SELECT * FROM `pre_attribute` WHERE id=:id", [':id' => $tool['attr_id']]);
            if ($attribute) {
                $tool['attribute'] = $attribute;
            }
        }

        if (!$is_stock && $tool['is_curl'] == 4) {
            $tool['input'] = getFakaInput();
        }
    }

    $sale = 999;
    if ($conf['template_mall_sale'] == 1 || $conf['template_sale'] == 1) {
        $sale = $tool['sale'];
    }
    $tjrs   = $DB->query("SELECT * FROM `pre_tools` WHERE `active`=1 and `close`='0' ORDER BY RAND() LIMIT 10");
    $cmy_tj = array();
    if ($tjrs) {
        $tjrs_rows = $DB->fetchAll($tjrs);
        foreach ($tjrs_rows as $key => $v) {
            if (isset($price_obj)) {
                $price_obj->setToolInfo($v['tid'], $v);
                $v['price'] = $price_obj->getToolPrice($v['tid']);
            }
            $cmy_tj[] = $v;
        }
        reset($cmy_tj);
    }
    $classInfo = $DB->get_row("SELECT * FROM `pre_class` WHERE `cid` ='{$tool['cid']}' LIMIT 1");
} else {
    @showErrPage("参数错误，该商品不存在！<a >返回上一页</a>");
}

$cookiesid  = $isLogin2 == 1 ? $userrow['zid'] : $cookiesid;
$cart_count = $DB->count("SELECT count(*) FROM cmy_cart WHERE `userid`= ?  AND status=0 ORDER BY id ASC", [$cookiesid]);

$defaultImg = $weburl . 'assets/img/Product/default.png';

$title = $tool['name'];

include_once TEMPLATE_ROOT . 'mall/head.php';

echo <<<text1
    <link rel="stylesheet" href="{$cdnserver}assets/cmui/css/shopinput.css?{$jsver}" rel="stylesheet"/>
    <script type="text/javascript">
        //表单事件
        $(document).ready(function () {
            //选择尺寸
            $('.sizetype').click(function(){
                $("#size").css("display","block");
                $("#size").animate({bottom:"0"},500);
                $('.f_mask0').show();
                $("body").css({'height':'100%','overflow':'hidden'});
            })
            // $('.size3 a').click(function(){
            //     $('.f_mask0').hide();
            //     $('#size').animate({bottom:"-80%"},500);
            //     $("body").css({'height':'auto','overflow':''});
            // })

            $('.size1_3 a').click(function(){
                $('.f_mask0').hide();
                $('#size').animate({bottom:"-100%"},500,null,function(){
                    $("#size").css("display","none");
                });
                $("body").css({'height':'auto','overflow':''});
            })

            //
            $('.hdbox_2 ul li').click(function(){
                $('.hdbox_2 ul li').removeClass('on');
                $(this).addClass('on');
            })
            //选择商品
        })
    </script>
    <script type="text/javascript">
    //选项卡
    function setTab(name, cursel) {
        $(".Menubox ul li").removeClass("hover");
        var items = $(".con");
        for (i = 0; i < items.length; i++) {
            console.log($(items[i]).attr("id"));
            if ($(items[i]).attr("id") == "con_" + name + "_" + cursel) {
                $("#two"+cursel).addClass("hover");
                $(items[i]).show();
            } else {
                $(items[i]).hide();
            }
        }
    }
    </script>
</head>
<body style="margin: 0 auto">
<div class="hdbox">
    <div class="hdbox0">
        <div class="headflex">
            <div class="hdbox_1">
                <a onclick="javascript:history.back(-1)" class="goback">
                    <i class="fa fa-angle-left"></i>
                </a>
            </div>
            <div class="hdbox_2">
                <ul>
                    <li class="on"><a href="#m1">商品主图</a></li>
                    <li><a href="#m2" onclick="setTab('two',1,3)">图文详情</a></li>
                    <li><a href="#m3" onclick="setTab('two',3,3)">热卖推荐</a></li>
                </ul>
            </div>
            <div class="hdbox_3">

            </div>
        </div>

    </div>
</div>
<div class="hbox"></div>
<a name="m1">
text1;

echo '
    <div class="xqbox1">';
if (empty($tool['shopimg'])) {
    if (!empty($classInfo['shopimg'])) {
        $tool['shopimg'] = $classInfo['shopimg'];
    } else {
        $tool['shopimg'] = $defaultImg;
    }
}

if (!preg_match('/http/', $tool['shopimg'])) {
    $tool['shopimg'] = $weburl . ltrim($tool['shopimg'], '/');
}

echo '<img onerror="this.src=\'' . $defaultImg . '\'" src="' . $tool['shopimg'] . '" class="proimg"  width="100%">';

echo '<p class="tit">' . $tool['name'] . '</p>
        <div class="qita">
            <p class="p1">￥<font id="cprice">' . $tool['price'] . '</font> 起';
if ($is_gift) {
    echo '<span>奖品</span>';
} else {
    if ($conf['template_mall_new'] == 1 && isset($tool['addtime']) && time() - strtotime($tool['addtime']) < 259200) {
        echo '<span>新品上线</span>';
    }
}
if ($tool['is_curl'] == 2) {
    echo '<span class="info">自动代充</span>';
} elseif ($tool['is_curl'] == 4) {
    echo '<span class="success">自动**</span>';
} else {
    echo '<span class="warning">手工发货</span>';
}
echo '</p>
            <p class="p2">信誉保证' . ($conf['template_mall_sale'] == 1 ? ' | 已售:' . $sale . '份' : null) . '</p>
        </div>
    </div>
</a>
';

if (strpos($logo, 'http') === false) {
    $logo = '/' . $logo;
}

$score_1 = $conf['template_mall_score_1'];
if ($score_1 <= 0) {
    $score_1 = '4.9';
}

$score_2 = $conf['template_mall_score_2'];
if ($score_2 <= 0) {
    $score_2 = '4.9';
}

$score_3 = $conf['template_mall_score_3'];
if ($score_3 <= 0) {
    $score_3 = '4.9';
}

$sale_count = $conf['template_mall_sale_count'];
if ($sale_count <= 0) {
    $sale_count = 999;
}
$row = $CACHE->read('sale_count');
if (is_array($row) && $row['expire'] > time()) {
    $count = $row['v'];
} else {
    $count = $DB->count("SELECT sum(`value`) FROM `pre_orders`");
    $CACHE->save('sale_count', $count, time() + 1800, 'string');
}
$sale_count = $sale_count + $count;

$sale_collect = $conf['template_mall_sale_collect'];
if ($sale_collect <= 0) {
    $sale_collect = 999;
}
echo <<<text2
<div class="clear"></div>
<div class="kbox"></div>
<div class="xqbox2 sizetype">
    <div class="xqbox2L">
        <span>请填写商品属性</span>
    </div>
    <div class="xqbox2R">
        <i class="fa fa-angle-right"></i>
    </div>
</div>
<div class="clear"></div>
<div class="kbox"></div>
<div class="xqdp">
    <div class="xqdp_1">
        <div class="xqdp1_1">
            <div class="dpimg"><img src="{$logo}"></div>
            <div class="dptxt">
                <p class="p1">{$conf['sitename']}</p>
                <p class="p2">总销量：{$sale_count}+ 收藏数：{$sale_collect}+</p>
            </div>
        </div>

    </div>
    <div class="dpdengji">
        <ul>
            <li>
                <div class="v1">描述相符<span>{$score_1}</span></div>
                <div class="v2">高</div>
            </li>
            <li>
                <div class="v1">质量满意<span>{$score_2}</span></div>
                <div class="v2">高</div>
            </li>
            <li>
                <div class="v1">价格合理<span>{$score_3}</span></div>
                <div class="v2">高</div>
            </li>
        </ul>
    </div>
</div>
<div class="clear"></div>
<div class="kbox"></div>
<div class="clear"></div>
text2;

echo <<<text3
<a name="m2"><div class="kbox"></div></a>
<div class="xqtab">
    <div class="Menubox">
        <ul>
            <li class="hover" onclick="setTab('two',1)" id="two1">图文详情</li>
            <li class="" id="two2">&nbsp;</li>
            <li class="" onclick="setTab('two',3)" id="two3">热卖推荐</li>
        </ul>
    </div>
    <div class="Contentbox">
text3;

echo '
        <div id="con_two_1" class="con" style="padding: 15px 5px; min-height: 180px;margin-bottom: 50px;">
            ' . $tool['desc'] . '
        </div>
        <div style="display:none" class="con" id="con_two_2">

        </div>
        <div style="display:none;margin-bottom: 3rem;" class="con" name="m3" id="con_two_3">
            <div class="likebox bort">
                <ul>';
foreach ($cmy_tj as $key => $item) {
    echo '<li>
          <p class="proimg">
                <a href="' . @getDetailUrl($item['tid']) . '">';
    if (empty($item['shopimg'])) {
        $item['shopimg'] = $defaultImg;
    }
    echo '<img onerror="this.src=\'' . $defaultImg . '\'" src="' . $item['shopimg'] . '" class="proimg">';
    echo '
                </a>
            </p>
            <p class="tit">' . $item['name'] . '</p>
            <p class="price">
                <b>￥' . $item['price'] . '</b>
            ' . ($conf['template_mall_old'] == 1 ? '<span>' . @getOldPrice($item['price'], $item['tid']) . '</span>' : '') . '
                <a href="' . @getDetailUrl($item['tid']) . '"><i class="fa fa-shopping-cart shop-cart"></i></a>
            </p>
        </li>
    ';
}

echo '          </ul>
            </div>
        </div>
';

echo '
    </div>
</div>
';

echo <<<text4
<div class="clear"></div>
<div class="xqbotbox">
    <div class="xqbotbox0">
        <div class="xqbotboxL">
            <ul>
                <li>
                    <a href="http://wpa.qq.com/msgrd?v=3&uin={$conf['kfqq']}&site=qq&menu=yes">
                        <p class="icon"><img src="{$cdnserver}assets/template/mall/img/xqf1.png"></p>
                        <p>客服</p>
                    </a>
                </li>
                <li>
                    <a href="{$weburl}">
                        <p class="icon"><img src="{$cdnserver}assets/template/mall/img/xqf2.png"></p>
                        <p>首页</p>
                    </a>
                </li>
            </ul>
        </div>
        <div class="xqbotboxR">
            <a class="a2 sizetype">立即购买</a>
        </div>
    </div>
</div>
text4;

hook('footer_before');

echo '
<script type="text/javascript" src="' . $cdnpublic . 'jquery.lazyload/1.9.1/jquery.lazyload.min.js"></script>
<script type="text/javascript" src="' . $cdnpublic . 'jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
<script type="text/javascript" src="' . $cdnpublic . 'distpicker/2.0.3/distpicker.min.js"></script>
<script type="text/javascript" src="' . $cdnpublic . 'layer/3.4.0/layer.js"></script>
<script type="text/javascript">
var isModal=' . (empty($conf['modal']) ? 'false' : 'true') . ';
var homepage=true;
var hashsalt=' . $addsalt_js . ';
$(function() {
    $("img.lazy").lazyload({effect: "fadeIn"});
});
</script>';
echo '
<div class="xzsize">
    <div class="xzsize0">
        <div class="f_mask0"></div>
        <div id="size">';
include TEMPLATE_ROOT . '/mall/shop.php';

echo '
        </div>
    </div>
</div>';
hook('footer_after');
echo '
</body>
</html>
';
