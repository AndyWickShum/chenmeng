<?php
if (!defined('IN_CRONLITE')) {
    exit();
}

if (checkmobile() && !$_GET['pc'] || $_GET['mobile']) {include_once TEMPLATE_ROOT . 'faka2/wapbuy.php';exit;}

function escape($string, $in_encoding = 'UTF-8', $out_encoding = 'UCS-2')
{
    $return = '';
    if (function_exists('mb_get_info')) {
        for ($x = 0; $x < mb_strlen($string, $in_encoding); $x++) {
            $str = mb_substr($string, $x, 1, $in_encoding);
            if (strlen($str) > 1) {
                // 多字节字符
                $return .= '%u' . strtoupper(bin2hex(mb_convert_encoding($str, $out_encoding, $in_encoding)));
            } else {
                $return .= '%' . strtoupper(bin2hex($str));
            }
        }
    }
    return $return;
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
    sysmsg('当前商品不存在<br><a href="/">返回到首页<<<</a>');
}

if ($tool['active'] != 1) {
    sysmsg('当前商品已下架！<br><a href="/">返回到首页<<<</a>');
}

if (isset($price_obj)) {
    $price_obj->setToolInfo($tool['tid'], $tool);
    if ($price_obj->getToolDel($tool['tid']) == 1) {
        sysmsg('商品已下架');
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

include_once TEMPLATE_ROOT . 'faka2/head.php';

?>
<link rel="stylesheet" href="<?php echo $cdnserver ?>assets/faka2/css/buy.css"/>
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
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon">选择省份</div>
                                <select class="form-control" id="province"><option>省份加载中</option></select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon">选择市区</div>
                                <select class="form-control" id="city"><option>市区加载中</option></select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon">选择县镇</div>
                                <select class="form-control" id="district"><option>县镇加载中</option></select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">详细街道</div>
                            <input id="street" class="form-control" type="text" value=""/>
                        </div>
                    </div>
                    <div class="form-group">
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
<br/>
<div class="topliucheng"><img src="<?php echo $cdnserver ?>assets/faka2/images/goumaizn02.png" title=""></div>

<div id="body">

<div class="bobo">

<div class="left">

<div class="top">

<div class="tou"><img src="<?php echo $tool['shopimg'] ? $tool['shopimg'] : 'assets/faka2/images/default.jpg'; ?>" width="150" alt="<?php echo $tool['name'] ?>" /></div>

    <div class="bianhao">商品编号：NO.<?php echo $tid ?><br />

    <font color="#ff0000"  size="2">
    售价：<?php echo $price ?> 元</font>
    </div>

    <div class="wu">

    </div>
    <div class="bianhao">
    手机扫码购买<br/>
    <?php
//$qrCodeApi = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=';
$qrCodeApi = '/api.php?act=getQrCode&w=9&hashsalt=' . $addsalt . '&text=';
?>
    <img src="<?php echo $qrCodeApi ?>http://<?php echo $siteurl ?>/" style="width: 80%">
    </div>
</div>
</div>

<div class="rigth">
<div class="trade-goodinfo">
<?php echo $tool['name'] ?></div>
<div class="trade-goodinfo2">
        <span  style="color:#080808">售价</span>
        <span class="trade-price">¥<?php echo $price ?></span>


        <span style="float:right"><?php echo $isauto ? '<img src="<?php echo $cdnserver ?>assets/faka2/images/zdfh.png">' : '<img src="<?php echo $cdnserver ?>assets/faka2/images/sdfh.png">'; ?>

        </span>
</div><br/>

<input type="hidden" id="tid" value="<?php echo $tid ?>" cid="<?php echo $tool['cid'] ?>" active="<?php echo $tool['active'] ?>" price="<?php echo $tool['price'] ?>" alert="<?php echo escape($tool['alert']) ?>" inputname="<?php echo $tool['input'] ?>" inputsname="<?php echo $tool['inputs'] ?>" multi="<?php echo $tool['multi'] ?>" isfaka="<?php echo $isfaka ?>" count="<?php echo $tool['value'] ?>" active="<?php echo $tool['active'] ?>" prices="<?php echo $tool['prices'] ?>" max="<?php echo $tool['max'] ?>" min="<?php echo $tool['min'] ?>">
<input type="hidden" id="leftcount" value="<?php echo $tool['is_curl'] == 2 ? 100 : $count ?>">

<div id="inputsname"></div>
<?php if ($tool['multi'] == 1) {?>
<div class="from">
 <div class="from_wz_3">购买数量：</div>
 <div class="from_in_2">
 <input id="num" name="num" class="z" type="number" value="1" placeholder="请输入购买数量" required min="1" max="<?php echo $count ?>" >
 </div>
 <?php if ($isfaka) {?>
 <div class="from_in_2 yanzheng" style="width:200px"> <font size="2" color="#FF7200"> 库存<?php echo $tool['is_curl'] == 2 ? '充足' : $count . '个' ?></span> </div>
 <?php }?>
 </div>
<?php }?>


      <div class="from">

        <div class="from_off_4"></div>
        <div class="from_in_4" style="width:100px">

        <input type="button" style="cursor:pointer;" class="button button-3d button-primary button-small" value="立即购买" id="submit_buy"/>


        </div> <div class="from_in_2 yanzheng" style="width:100px">
     <a href="#" onclick="javascript:history.go(-1);" class="button button-3d button-highlight button-rounded button-small">返回</a></div>
        </div>



 <div class="trade-goodinfo2">
      商品介绍：
      </div>
      <div class="xiangqing">
      <p>
      <?php echo $tool['desc'] ?></p>      </div>

</div>

</div>

</div>
<script src="<?php echo $cdnpublic ?>jquery/1.12.4/jquery.min.js"></script>
<script src="<?php echo $cdnpublic ?>twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="<?php echo $cdnpublic ?>layer/3.4.0/layer.js"></script>
<script src="<?php echo $cdnpublic ?>jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
<script src="<?php echo $cdnpublic ?>distpicker/2.0.3/distpicker.min.js"></script>
<script type="text/javascript">
var hashsalt=<?php echo $addsalt_js ?>;
</script>
<script src="<?php echo $cdnserver ?>assets/js/faka.js?<?php echo VERSION ?>"></script>
<div id="footer">
            &copy; <?php echo date("Y") ?> <?php echo $conf['sitename'] ?>
</div>
