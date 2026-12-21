<?php
if (!defined('IN_CRONLITE')) {
    exit();
}

if ($isLogin2 == 1) {
    $price_obj = new \core\Price($userrow['zid'], $userrow);
} elseif ($is_fenzhan == true) {
    $price_obj = new \core\Price($siterow['zid'], $siterow);
} else {
    $price_obj = new \core\Price(1);
}

$tid  = intval($_GET['tid']);
$tool = $DB->get_row("select * from pre_tools where tid=:tid limit 1", [':tid' => $tid]);
if (!$tool) {
    sysmsg('当前商品不存在');
}

if ($tool['active'] != 1) {
    sysmsg('当前商品已下架！');
}
if (isset($price_obj)) {
    $price_obj->setToolInfo($tool['tid'], $tool);
    if ($price_obj->getToolDel($tool['tid']) == 1) {
        sysmsg('当前商品已下架，停止下单！');
    }

    $price = $price_obj->getToolPrice($tool['tid']);
} else {
    $price = $tool['price'];
}

if ($tool['is_curl'] == 4) {
    $count     = $DB->count("SELECT count(*) FROM pre_faka WHERE tid=:tid and orderid<1", [':tid' => $tid]);
    $fakainput = getFakaInput();
    if ($fakainput != 'hide') {
        $tool['input'] = $fakainput;
    } else {
        $tool['input'] = null;
    }

    $isfaka = 1;
} else {
    $isfaka = 0;
}
if ($tool['is_curl'] == 1 || $tool['is_curl'] == 2 || $tool['is_curl'] == 4) {
    $isauto = true;
} else {
    $isauto = false;
}

include_once TEMPLATE_ROOT . 'faka2/head2.php';

?>
<link rel="stylesheet" href="<?php echo $cdnserver ?>assets/faka2/css/buy.css" />
<!--填写收货地址-->
<div class="modal fade" id="city_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">填写收货地址</h4>
            </div>
            <div class="modal-body">
                <div class="panel-body">
                    <div id="AddressContent" data-toggle="distpicker">
                        <div class="from bl_view_title">
                            <div class="from_wz_3">选择省份</div>
                            <select class="form-control" id="province"><option>省份加载中</option></select>
                        </div>
                        <div class="from bl_view_title">
                            <div class="from_wz_3">选择市区</div>
                            <select class="form-control" id="city"><option>市区加载中</option></select>
                        </div>
                        <div class="from bl_view_title">
                            <div class="from_wz_3">选择县镇</div>
                            <select class="form-control" id="district"><option>县镇加载中</option></select>
                        </div>
                    </div>
                    <div class="from bl_view_title">
                        <div class="from_wz_3">详细街道</div>
                        <input id="street" class="form-control" type="text" value=""/>
                    </div>
                    <div class="from form-group">
                        <br>
                        <a class="btn btn-success btn-rounded" id="submit_address" onclick="keyAddress()">提交地址</a>
                        <a class="btn btn-primary btn-rounded" data-dismiss="modal" style="float:right;">取消操作</a>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>
<!--填写收货地址 end-->
<div class="view w">
<input type="hidden" id="tid" value="<?php echo $tid ?>" cid="<?php echo $tool['cid'] ?>" price="<?php echo $tool['price'] ?>" alert="<?php echo escape($tool['alert']) ?>" inputname="<?php echo $tool['input'] ?>" inputsname="<?php echo $tool['inputs'] ?>" multi="<?php echo $tool['multi'] ?>" isfaka="<?php echo $isfaka ?>" count="<?php echo $tool['value'] ?>" active="<?php echo $tool['active'] ?>" prices="<?php echo $tool['prices'] ?>" max="<?php echo $tool['max'] ?>" min="<?php echo $tool['min'] ?>">
<input type="hidden" id="leftcount" value="<?php echo $tool['is_curl'] == 2 ? 100 : $count ?>">
    <div class="bl_view_img"><img src="<?php echo $tool['shopimg'] ? $tool['shopimg'] : 'assets/faka2/images/default.jpg'; ?>"  alt="<?php echo $tool['name'] ?>" /></div>
    <div class="bl_view_title"><?php echo $tool['name'] ?></div>
  <div class="bl_view_tag">
        <div class="bl_view_price">售价：<?php echo $price ?> 元</div>
    </div>
    <div class="bl_view_tag">
        <div class="bl_view_user">商品类型：<?php echo $isauto ? '<img src="<?php echo $cdnserver ?>assets/faka2/images/zdfh.png">' : '<img src="<?php echo $cdnserver ?>assets/faka2/images/sdfh.png">'; ?>
</div>
    </div>
<?php if ($isfaka) {?>
    <div class="bl_view_title">商品库存：
 <font size="2" color="#FF7200"> 库存<?php echo $tool['is_curl'] == 2 ? '充足' : $count . '个' ?></span>
</div>
<?php }?>
<div id="inputsname"></div>
<?php if ($tool['multi'] == 1) {?>
    <div class="bl_view_title"> 购买数量：<input class="search_input2" id="num" name="num" type="number" value="1" min="1" max="<?php echo $count ?>" placeholder="请输入购买数量" required></div>
<?php }?>
    <div class="go_buy"><input type="button" value="立即购买" id="submit_buy" /></div>
</div>
  <div class="bl_view_content w">
    <h1>商品说明<span>具体使用方法请阅读商品说明</span></h1>
    <div class="bl_view_word">
            <p><?php echo $tool['desc'] ?></p>
    </div>
  </div>

<div class="m_user w">
<a href="#">返回顶部</a>
</div>

<div class="copyright">Copyright <?php echo date("Y") ?> <?php echo $conf['sitename'] ?></div>
</div>

<script src="<?php echo $cdnpublic ?>jquery/1.12.4/jquery.min.js"></script>
<script src="<?php echo $cdnpublic ?>twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="<?php echo $cdnpublic ?>layer/3.4.0/layer.js"></script>
<script src="<?php echo $cdnpublic ?>jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
<script src="<?php echo $cdnpublic ?>distpicker/2.0.3/distpicker.min.js"></script>
<script type="text/javascript">
var hashsalt=<?php echo $addsalt_js ?>;

$(window).load(function() {
    $("#status").fadeOut();
    $("#preloader").delay(350).fadeOut("slow");
})
</script>
<script src="<?php echo $cdnserver ?>assets/js/faka.js?<?php echo VERSION ?>"></script>
</body>
</html>
