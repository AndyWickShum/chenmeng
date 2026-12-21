<?php
if (!defined('IN_CRONLITE')) {
    exit();
}
$cookiesid = $isLogin2 == 1 ? $userrow['zid'] : $cookiesid;
$rs        = $DB->query("SELECT a.*,b.name,b.input as inputname,b.shopimg FROM cmy_cart a LEFT JOIN cmy_tools b ON (a.`tid`=b.`tid`) WHERE `userid`= ?  AND status=0 ORDER BY a.id ASC", [$cookiesid]);
$data      = array();
$count     = 0;
if ($rs) {
    $data  = $DB->fetchAll($rs);
    $count = count($data);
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

$title = '购物车';
?>
<?php include_once TEMPLATE_ROOT . 'mall/head.php';?>
    <link rel="stylesheet" href="<?php echo $cdnserver ?>assets/cmui/css/bootstrap-simplify.css?<?php echo VERSION ?>"/>
    <link rel="stylesheet" href="<?php echo $cdnserver ?>assets/cmui/css/bootstrap-cart.css?<?php echo VERSION ?>"/>
    <link rel="stylesheet" href="<?php echo $cdnserver ?>assets/css/common.css?ver=<?php echo VERSION ?>">
    <script src="<?php echo $cdnpublic ?>modernizr/2.8.3/modernizr.min.js"></script>
    <script src="<?php echo $cdnpublic ?>jquery/1.12.4/jquery.min.js"></script>
    <!--[if lt IE 9]>
      <script src="<?php echo $cdnpublic ?>html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="<?php echo $cdnpublic ?>respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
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
                    <input type="text" id="content" placeholder="输入商品关键词~再回车" onkeydown="if(event.keyCode==13){$('#submitSeach').click()}">
                    <a id='submitSeach'><i class="fa fa-search"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="clear"></div>
<div class="hbox"></div>
<div class="block block-bordered" style="box-shadow:0px 5px 10px 0 rgba(0, 0, 0, 0.25);">
  <div class="block-header bg-gray-lighter">
     <ul class="block-options">
        <li>
           <button type="button"><a href="javascript:emptyCart()"><i class="fa fa-trash"></i>&nbsp;清空</a></button>
        </li>
     </ul>
   <h3 class="block-title"><i class="fa fa-shopping-cart"></i>&nbsp;购物车共计 <?php echo $count ?> 件商品</h3>
  </div>
  <div class="tab-pane active" id="shop">
<?php
foreach ($data as $row) {
    $row['money'] = $row['num'] * $price_obj->getBuyPrice($row['tid']);
    $inputname    = $row['inputname'] ? $row['inputname'] : '下单ＱＱ';
    $inputvalue   = explode('|', $row['input']);
    echo '<li class="list-group-item">
<div class="media"><span class="pull-left thumb-sm">
<img src="' . $row['shopimg'] . '" alt="..." class="img-avatar" width="20" onerror="this.src=\'assets/img/Product/noimg.png\'"></span>
<div class="pull-right push-15-t">
<label class="css-input css-checkbox css-checkbox-rounded css-checkbox-lg css-checkbox-default"><input type="checkbox" name="checkbox" id="lists" value="' . $row['id'] . '" money="' . $row['money'] . '" checked><span></span></label>
<a class="btn btn-sm btn-danger" href="javascript:cart_shop_del(' . $row['id'] . ')"><i class="fa fa-trash"></i></a></div>
<div class="pull-left">
<div><b>' . $row['name'] . '</b><br> × ' . $row['num'] . '&nbsp;<font color="red">[￥' . $row['money'] . '元]</font></div>
<div class="text-muted"><span onclick="cart_shop_edit(' . $row['id'] . ')" title="点击修改数据"><font size="1">' . $inputname . '：' . $inputvalue[0] . '</font></span></div>
</div></div></li>';
}
?>
    <li class="list-group-item">
       <font color="red" size="4"><b>共需支付：<span id="needmoney">0</span>元</b></font>
       <input class="btn btn-sm btn-info pull-right" type="submit" name="submit" id="submit_cart" value="立即支付购买">
       <div class="text-center" id="buy_cart_alert"></div>
    </li>
  </div>
</div>
<div class="footbox">
    <div class="footer">
        <?php echo $footer_html ?>
    </div>
</div>
<?php hook('footer_before');?>
<script src="<?php echo $cdnpublic ?>twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="<?php echo $cdnpublic ?>layer/3.4.0/layer.js"></script>
<script>
    $("#submitSeach").on('click',function(){
        var content = $("#content").val();
        if ("" == content) {
          layer.msg("请输入搜索关键词~");
          return false;
        }
        var url = '/?act=seach&kw=' + content;
        window.location.href = url;
    });
</script>
<script type="text/javascript">
var hashsalt=<?php echo $addsalt_js ?>;
</script>
<script src="<?php echo $cdnserver ?>assets/js/cart.js?ver=<?php echo VERSION ?>"></script>
</body>
</html>