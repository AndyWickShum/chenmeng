<?php
if (!defined('IN_CRONLITE')) {
    exit();
}

if ($_GET['buyok'] == 1) {include_once TEMPLATE_ROOT . 'faka2/wapquery.php';exit;}

$cssadd = '<link rel="stylesheet" href="' . $cdnserver . 'assets/faka2/css/index.css" />';
include_once TEMPLATE_ROOT . 'faka2/head2.php';

if ($isLogin2 == 1) {
    $price_obj = new \core\Price($userrow['zid'], $userrow);
} elseif ($is_fenzhan == true) {
    $price_obj = new \core\Price($siterow['zid'], $siterow);
} else {
    $price_obj = new \core\Price(1);
}
$classhide = explode(',', $siterow['class']);
if ($isLogin2) {
    $rs = $DB->query("SELECT * FROM cmy_class WHERE active=1 order by sort asc");
} else {
    $rs = $DB->query("SELECT * FROM cmy_class WHERE `islogin`=0 AND active=1 order by sort asc");
}
$shua_class = array();
while ($res = $rs->fetch()) {
    if ($is_fenzhan && in_array($res['cid'], $classhide)) {
        continue;
    }

    $shua_class[$res['cid']] = $res['name'];
}

?>
<?php if ($isLogin2 == 1) {?>
<div class="top w">
<div class="m_nav">
   <a href="./user/"><img src="<?php echo $cdnserver ?>assets/faka2/images/m-index_27.png"><span>会员中心</span></a>
   <a href="./user/#chongzhi"><img src="<?php echo $cdnserver ?>assets/faka2/images/m-index_24.png"><span>充值余额</span></a>
    <a href="./?mod=wapquery"><img src="<?php echo $cdnserver ?>assets/faka2/images/m-index_26.png"><span>订单查询</span></a>
    <a href="./user/record.php"><img src="<?php echo $cdnserver ?>assets/faka2/images/m-index_16.png"><span>消费记录</span></a>
</div></div>
<?php }?>
<div class="top w">
<div class="m_banner" >
<p><?php echo $conf['anounce'] ?></p>
</div>
</div>

<div class="search w">
<form action="?" method="get"><input type="hidden" name="mod" value="wapquery"/>
    <input name="k" type="text" class="search_input" placeholder="请输入订单号或填写的联系方式查询"><input name="submit" type="submit" class="search_submit" value="查询">
</form>
</div>

<div class="baoliao w">
    <div class="ui-tab-content">

<?php foreach ($shua_class as $cid => $classname) {
    ?>
<a class="cid<?php echo $cid ?>"><div class="menux"><div align="center"><?php echo $classname ?></div></div></a>
<?php

    if ($conf['template_faka2_noactive_close'] == 0) {
        $rs = $DB->select("SELECT * FROM cmy_tools WHERE cid=:cid and `active`=1 and close=0 order by sort asc", [':cid' => $cid]);
    } else {
        $rs = $DB->select("SELECT * FROM cmy_tools WHERE cid=:cid and close=0 order by sort asc", [':cid' => $cid]);
    }

    if (is_array($rs)) {
        foreach ($rs as $key => $res) {
            $num++;
            if (isset($price_obj)) {
                $price_obj->setToolInfo($res['tid'], $res);
                if ($is_fenzhan && $price_obj->getToolDel($res['tid']) == 1) {
                    continue;
                }

                if ($isLogin2 == 1) {
                    $price = $price_obj->getBuyPrice($res['tid']);
                } else {
                    $price = $price_obj->getToolPrice($res['tid']);
                }
            } else {
                $price = $res['price'];
            }

            if ($res['is_curl'] == 4) {
                $count = $DB->count("SELECT count(*) FROM cmy_faka WHERE tid=:tid and orderid<1", [':tid' => $res['tid']]);
                if ($count > 0) {
                    $status = '<span class="bl_type" style="background-color:#0086ee">充足</span>';
                } else {
                    $status = '<span class="bl_type" style="background-color:#6E6E6E;">缺货</span>';
                }

            } else {
                if ($res['active'] == 0) {
                    $status = '<span class="bl_type" style="background-color:#6E6E6E;">已下架</span>';
                } else {
                    $status = '<span class="bl_type" style="background-color:#0086ee">正常</span>';
                }

            }
            if ($res['is_curl'] == 1 || $res['is_curl'] == 2 || $res['is_curl'] == 4) {
                $isauto     = true;
                $label_name = !empty($conf['faka2_label_auto']) ? $conf['faka2_label_auto'] : '自动发货';
            } else {
                $isauto     = false;
                $label_name = !empty($conf['faka2_label_private']) ? $conf['faka2_label_private'] : '手动发货';
            }

            $count = $DB->count("SELECT count(*) FROM cmy_faka WHERE tid=:tid and orderid=0", [':tid' => $res['tid']]);
            echo '<a href="./?mod=buy&cid=' . $cid . '&tid=' . $res['tid'] . '" class="cid' . $cid . '"><div class="baoliao_content"><div class="bl_img" style="position:relative"><img data-original="' . ($res['shopimg'] ? $res['shopimg'] : 'assets/faka2/images/default.jpg') . '" alt="' . $res['name'] . '" class="lazy"><div style="width:100px;position:absolute;z-indent:2px;left:2px;top:55px">' . ($isauto ? '<span class="bl_type" style="opacity:.7">' . $label_name . '</span>' : '<span class="bl_type" style="background-color:#029008;filter:alpha(opacity:50); opacity:0.7;">' . $label_name . '</span>') . '</div></div><div class="bl_right"><div class="bl_title">' . $res['name'] . '</div><div class="bl_tag"><div class="bl_price" style="width: 100%;">
        ';
            if ($conf['template_sale'] == 1) {
                echo '
                    <div class="col-xs-3" style="padding:0;padding-left: 3px;">' . $status . '</div>
                    <div class="col-xs-4 bl_sale" style="padding:0;padding-left: 3px;">已售：' . $res['sale'] . '</div>
                    <div class="col-xs-5" style="padding:0;padding-left: 3px;">售价￥' . $price . '</div>
                ';
            } else {
                echo '
                    <div class="col-xs-6" style="padding:0; padding-left: 3px;">' . $status . '</div>
                    <div class="col-xs-6" style="padding:0;">售价￥' . $price . '</div>
                ';
            }
            echo '
        </div></div></div></div></a>';
        }
    }
}?>
<div class="m_user w">
<a href="#">返回顶部</a>
</div>

<div class="copyright">Copyright <?php echo date("Y") ?> <?php echo $conf['sitename'] ?>  <?php echo $conf['footer'] ?></div>
</div>
<script src="<?php echo $cdnpublic ?>jquery/1.12.4/jquery.min.js"></script>
<script src="<?php echo $cdnpublic ?>layer/3.4.0/layer.js"></script>
<script src="<?php echo $cdnpublic ?>jquery.lazyload/1.9.1/jquery.lazyload.min.js"></script>
<script src="<?php echo $cdnpublic ?>jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
<script type="text/javascript">
$(window).load(function() {
    $("#status").fadeOut();
    $("#preloader").delay(350).fadeOut("slow");
})
$(function() {
    $("img.lazy").lazyload({effect: "fadeIn"});
    if($.cookie('sec_defend_time'))$.removeCookie('sec_defend_time', { path: '/' });
});
</script>
<?php if ($conf['classblock'] == 1) {
    include TEMPLATE_ROOT . 'default/classblock.inc.php';
}
?>
</body>
</html>