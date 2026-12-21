<?php
if (!defined('IN_CRONLITE')) {
    exit();
}

if ($_GET['buyok'] == 1 && $is_mb) {include_once TEMPLATE_ROOT . 'faka2/wapquery.php';exit;} elseif ($_GET['buyok'] == 1 || $_GET['chadan'] == 1 || $_GET['mod'] == 'query') {include_once TEMPLATE_ROOT . 'faka2/query.php';exit;}
if ($is_mb || $_GET['mobile']) {include_once TEMPLATE_ROOT . 'faka2/wapindex.php';exit;}

include_once TEMPLATE_ROOT . 'faka2/head.php';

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
<br/>
<div class="topliucheng"><img src="<?php echo $cdnserver ?>assets/faka2/images/goumaizn01.png" title="">
<?php echo $conf['anounce'] ?>
</div>
<div id="bd">

<div id="bar">
<div class="bar_top">商家信息</div>
<div class="from_wz_41">
<div class="kefu">
    <a target="blank" href="http://wpa.qq.com/msgrd?v=3&amp;uin=<?php echo $conf['kfqq'] ?>&amp;Site=qq&amp;Menu=yes">
        <i class="fa fa-qq"></i>
        QQ:<?php echo $conf['kfqq'] ?>
    </a>
</div>
</div>

<div class="bar_top">手机扫码购买</div><div class="erweima">
<?php
//$qrCodeApi = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=';
$qrCodeApi = '/api.php?act=getQrCode&w=9&hashsalt=' . $addsalt . '&text=';
?>
    <img src="<?php echo $qrCodeApi ?>http://<?php echo $_SERVER['HTTP_HOST'] ?>/" style="width: 80%">
</div>
</div>

<div id="bar_r">
<div id="body_xiao">
<table style="width:100%" border="0" cellpadding="10" cellspacing="0"  >
            <thead>
                <tr >
                    <th class="indexlistlb">商品名称</th>


                     <th class="indexlistlb" style="text-align: left">售价</th>
                     <?php if ($conf['template_sale'] == 1): ?>
                     <th class="indexlistlb">销量</th>
                     <?php endif;?>
                     <th class="indexlistlb">库存</th>
                     <th class="indexlistlb">操作</th>
                </tr>
            </thead>
            <tbody>
<?php foreach ($shua_class as $cid => $classname) {
    ?>
<tr class="cid<?php echo $cid ?>"><th colspan="4" align="center" class="greencoler" ><div align="center"><font size="3"><b><?php echo $classname ?></b></font></div></th></tr>
<?php

    if ($conf['template_faka2_noactive_close'] == 0) {
        $rs = $DB->select("SELECT * FROM cmy_tools WHERE cid=:cid and `active`=1 and close=0 order by sort asc", [':cid' => $cid]);
    } else {
        $rs = $DB->select("SELECT * FROM cmy_tools WHERE cid=:cid and close=0 order by sort asc", [':cid' => $cid]);
    }

    if ($rs) {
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
                    $status = '<font color="#000CF9" size="3" title="商品库存">充足</font>';
                } else {
                    $status = '<font color="#CCCCCC" title="商品库存">缺货</font>';
                }

            } else {
                if ($res['active'] == 0) {
                    $status = '<font color="#CCCCCC" title="商品状态">已下架</font>';
                } else {
                    $status = '<font color="#000CF9" size="3" title="商品状态">正常</font>';
                }

            }
            if ($res['is_curl'] == 1 || $res['is_curl'] == 2 || $res['is_curl'] == 4) {
                $isauto     = true;
                $label_name = !empty($conf['faka2_label_auto']) ? $conf['faka2_label_auto'] : '自动';
            } else {
                $isauto     = false;
                $label_name = !empty($conf['faka2_label_private']) ? $conf['faka2_label_private'] : '手动';
            }

            echo '<tr class="cid' . $cid . '"><td align="left" class="stitle">' . ($isauto ? '<a class="label-name label-succ label-circle label-xs" title="自动发货商品，购买后自动发货">' . $label_name . '</a>' : '<a class="label-name label-warn label-circle label-xs" title="手动发货商品，购买后客服手动发货给你">' . $label_name . '</a>') . ' <font size="3" title="' . $res['name'] . '" style="margin-left: 5px;">' . $res['name'] . '</font></td><td style="text-align: left"><font color="#FF5400" size="2" title="商品售价">' . $price . '元</font></td>';
            if ($conf['template_sale'] == 1) {
                echo '<td>' . $res['sale'] . '</td>';
            }
            echo '
            <td>' . $status . '</td>
            <td>' . ($isfaka && $count == 0 || $res['close'] == 1 ? '<a class="button button-default button-rounded button-small" href="./?mod=buy&cid=' . $cid . '&tid=' . $res['tid'] . '">缺货</a>' : '<a class="button button-primary button-rounded button-small" href="./?mod=buy&cid=' . $cid . '&tid=' . $res['tid'] . '">购买</a>') . '</td></tr>
            ';
        }
    }
}?>
            </tbody>
</table>
</div>
</div></div>
<?php hook('footer_before');?>
<div id="footer">
        &copy; <?php echo date("Y") ?> <?php echo $conf['sitename'] ?>  <?php echo $conf['footer'] ?>
        <br>
        <?php echo $conf['bottom'] ?>
</div>
<script src="<?php echo $cdnpublic ?>jquery/1.12.4/jquery.min.js"></script>
<script src="<?php echo $cdnpublic ?>jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    if($.cookie('sec_defend_time'))$.removeCookie('sec_defend_time', { path: '/' });
})
</script>
<?php echo $conf['index_html_bottom'] ?>
<?php hook('footer_after');?>
</body>
</html>