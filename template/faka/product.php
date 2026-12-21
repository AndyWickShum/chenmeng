<?php
if (!defined('IN_CRONLITE')) {
    exit();
}

$tid  = intval(daddslashes($_GET['tid']));
$tool = $DB->get_row("select * from pre_tools where tid=:tid limit 1", [':tid' => $tid]);
if (!$tool) {
    include_once TEMPLATE_ROOT . $conf['template'] . '/404.php';
    exit;
}
$class = $DB->get_row("select * from pre_class where cid=:cid limit 1", [':cid' => $tool['cid']]);

function escapeToHex($string, $encoding = 'UTF-8')
{
    $return = '';
    for ($x = 0; $x < mb_strlen($string, $encoding); $x++) {
        $str = mb_substr($string, $x, 1, $encoding);
        if (strlen($str) > 1) {
            // 多字节字符
            $return .= '%u' . strtoupper(bin2hex(mb_convert_encoding($str, 'UCS-2', $encoding)));
        } else {
            $return .= '%' . strtoupper(bin2hex($str));
        }
    }
    return $return;
}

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
if (isset($_SESSION['gift_id']) && isset($_SESSION['gift_tid']) && $_SESSION['gift_tid'] == $tool['tid']) {
    $price = $conf["cjmoney"] ? $conf["cjmoney"] : 0;
} elseif ($sitezid > 1 && isset($price_obj) && $isLogin2 == 1) {
    if ($userrow['power'] == 0 && $conf['user_level'] == 1) {
        $price = $tool['cost'];
    } else {
        if ($price_obj->getToolDel($tid) == 1) {
            include_once TEMPLATE_ROOT . $conf['template'] . '/404.php';
            exit;
        }
        $price = $price_obj->getBuyPrice($tid);
    }
} elseif ($sitezid > 1 && $is_fenzhan == true) {
    if ($price_obj->getToolDel($tid) == 1) {
        include_once TEMPLATE_ROOT . $conf['template'] . '/404.php';
        exit;
    }
    $price = $price_obj->getToolPrice($tool['tid']);
} else {
    $price = $tool['price'];
}

if (empty($tool['shopimg'])) {
    $tool['shopimg'] = 'assets/img/Product/default.png';
}

if ($tool['is_curl'] == 4) {
    $isfaka        = 1;
    $tool['input'] = getFakaInput();
} else {
    $isfaka = 0;
}

if ($conf['template_faka_product_bgimg'] > 0) {
    $bgimg = '/assets/faka/img/bj' . $conf['template_faka_product_bgimg'] . '.jpg';
} else {
    $bgimg = '/assets/faka/img/bj0.jpg';
}
$text_color = '';
switch ($conf['template_faka_product_color']) {
    case '1':
        $text_color = '#fff';
        break;
    case '2':
        $text_color = '#0887f7';
        break;
    case '3':
        $text_color = '#0cbd13';
        break;
    case '4':
        $text_color = '#bb1fec';
        break;
    case '5':
        $text_color = '#fb0a0a';
        break;
    default:
        $text_color = '#000';
        break;
}

$tidOption = '<option cid="' . $tool['cid'] . '" price="' . $price . '" desc="' . escapeToHex($tool['desc']) . '" alert="' . escapeToHex($tool['alert']) . '" close_alert="' . escapeToHex($tool['close_alert']) . '"  inputname="' . $tool['input'] . '" inputsname="' . $tool['inputs'] . '" multi="' . $tool['multi'] . '" isfaka="' . $isfaka . '" count="' . $tool['value'] . '" active="' . $tool['active'] . '" prices="' . $tool['prices'] . '" max="' . $tool['max'] . '" min="' . $tool['min'] . '" name="' . $tool['name'] . '" value="' . $tid . '" selected>' . $tool['name'] . '</option>';
?>
<style type="text/css">
@media screen AND (max-width: 992px) {
    .container{
        padding-right: 5px;
        padding-left: 5px;
        width: 100%;
        margin:0 auto;
    }
}
</style>
<div class="pcoded-main-container">
<div class="container">
    <div class="main-body">
        <div class="page-wrapper" style=" padding: 0px; padding-top: 8px;">
            <div class="page-body radius8">
                <div class="row">
                    <div class="col-md-12">
                        <!-- Product detail page start -->
                        <div class="card product-detail-page">
                              <div data-affix="true" class="theme-box affix-top" style=""><div class="article-author main-bg theme-box radius8 main-shadow relative">
<div class="avatar-img-bg" style="background-image:url(<?php echo $bgimg ?>) "><img class="hide fit-cover ls-is-cached lazyloaded" data-src="<?php echo $bgimg ?>" src="<?php echo $bgimg ?>"></div>
    <ul class="list-inline avatar-info radius8">
<li>
<div class="avatar-icon"><img alt=" <?php echo $tool['name'] ?>" src="<?php echo $tool['shopimg'] ?>" data-src="<?php echo $tool['shopimg'] ?>" class="avatar avatar-96 ls-is-cached lazyloaded" height="96" width="96"></div>
</li>
<li>
<dl>

<dt class="avatar-name clearfix">
<h4 class="pro-desc" style="color: <?php echo $text_color ?>"><svg class="Zi Zi--Live" fill="currentColor" viewBox="0 0 24 24" width="20" height="50"></svg> <?php echo $tool['name'] ?></h4>
<a href="javascript:;" class="focus-color em09 ml10 follow signin-loader" data-pid="1"></a> </dt>
<dt class="author-desc muted-3-color em09">
<div class="yiyan"><div class="cn"> <div class="index-priceBlock text-center">
                                        <span class="yuanjia hide"></span>
                                        <div class="index-price">
                                            <span class="qian"><i class="fa fa-cny"></i>
                                            <?=$price?>元
                                            </span>
                                        </div></div></div> </dt>
                                        <dt class="author-desc muted-3-color em09">
                                         </dt>
</dl>

</li>
</ul>
                            <div class="card-block">
                                <div class="row">
                                    <div class="col-lg-12 col-xs-12 product-detail" id="product-detail">
                                        <form action="?" method="post" id="myForm">
                                            <select name="cid" id="cid" class="form-control hide">
                                                <option value="<?php echo $class['cid'] ?>" selected><?php echo $class['name'] ?></option>
                                            </select>
                                            <select name="tid" id="tid" type="product" class="form-control hide" default="<?php echo $tid; ?>">
                                                <?php echo $tidOption; ?>
                                            </select>
                                        <div class="row">
                                            <div id="substitute_information" class="col-xl-12 col-sm-12">
                                                                                            </div>
                                            <div class="col-xl-12 col-sm-12">
                                                <h4 class="sub-title" style="margin-bottom: 10px;padding-bottom: 5px;">购买信息</h4>
                                                <div class="form-group" id="display_price" style="display: none;">
                                                    <div class="input-group">
                                                        <div class="input-group-addon">订单金额</div>
                                                        <input id="need" name="need" class="form-control" type="text" disabled/>
                                                        <?php if ($conf['cmkj_open'] == 1) {?>
                                                        <a href="/kjshop.php" class="input-group-addon">我要砍价</a>
                                                        <?php }?>
                                                    </div>
                                                </div>
                                                <div class="form-group" id="display_left" style="display: none;">
                                                    <div class="input-group">
                                                        <div class="input-group-addon">商品库存</div>
                                                         <input id="leftcount" name="leftcount" class="form-control" type="number" value="0"/>
                                                    </div>
                                                </div>
                                                <div class="form-group" id="display_num" >
                                                    <div class="input-group">
                                                    <div class="input-group-addon">下单份数</div>
                                                    <span class="input-group-btn"><input id="num_min" type="button" class="btn btn-info btn-sm" style="border-radius: 0px;" value="━"></span>
                                                    <input id="num" name="num" class="form-control" type="number" min="1" value="1"/>
                                                    <span class="input-group-btn"><input id="num_add" type="button" class="btn btn-info btn-sm" style="border-radius: 0px;" value="✚"></span>
                                                    <span class="input-group-btn"><a href="#numAlert" target="_blank" data-toggle="modal" class="btn btn-warning btn-sm">说明</a></span>
                                                </div>
                                                </div>
                                                <div id="inputsname"></div>
                                                <?php if ($tool['desc'] != "") {echo '<div class="quote_q" id="alert_content" data-color="#045bc1" style="--quote-color:#045bc1;padding: 5px 8px;">' . $tool['desc'] . '</div>';}?>
                                                <div class="btn-group btn-group-justified form-group">
                                                    <a href="./" class="btn btn-block btn-info" style="float: none">重新选购</a>
                                                    <?php if ($conf['zz_shoppingcart'] == 1) {?>
                                                    <a class="btn btn-block btn-success" type="button" id="submit_cart_shop" style="float: none">加购物车</a>
                                                    <a id="submit_buy" class="btn btn-block btn-primary" style="width: 1%;float: none">立即购买</a>
                                                    <?php } else {?>
                                                    <a id="submit_buy" class="btn btn-block btn-primary" style="width: 3%;float: none">立即购买</a>
                                                    <?php }?>
                                                </div>
                                                <?php if ($conf['shop_batch'] == 1 && $isLogin2 == 1 && file_exists(TEMPLATE_ROOT . 'default/batch.inc.php')) {include_once TEMPLATE_ROOT . 'default/batch.inc.php';}?>
                                                <?php if ($conf['shop_batch'] == 2 && file_exists(TEMPLATE_ROOT . 'default/batch.inc.php')) {include_once TEMPLATE_ROOT . 'default/batch.inc.php';}?>
                                                <div class="panel-body border-t" style="padding: 12px 1px" id="alert_cart" style="display:none;"><i class="fa fa-shopping-cart"></i>&nbsp;当前购物车共<b id="cart_count">0</b>个订单<a class="btn btn-xs btn-danger pull-right" href="javascript:openCart()">购物车列表</a></div>
                                                <br>
                                                <?php if ($isLogin2 != 1 && $conf['zz_tjreg_open'] == 1) {?>
                                                <div class="panel-body border-t" style="padding: 12px 1px;font-size: 1rem"><i class="fa fa-gift"></i> 注册下单更优惠，签到领现金！<a class="btn btn-xs btn-danger pull-right" href="<?php echo $cdnserver ?>user/reg.php" style="background-color: #FFCC33; border-color: #FFCC33;">点击注册</a></div>
                                                <?php }?>
                                            </div>
                                        </div>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- Product detail page end -->
                    </div>
                </div>
                <!-- Nav tabs card end-->
            </div>
        </div>
    </div>
</div>

            </div>
        </div>
<style>
    #product-detail img {
        max-width: 100%;
        max-height: 100%;
    }
    /*修改遮罩背景颜色*/
    .layui-layer-shade {
        background-color: rgb(255, 255, 255) !important;
    }
</style>

<?php include_once 'footer.php';?>