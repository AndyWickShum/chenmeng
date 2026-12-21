<?php
if (!defined('IN_CRONLITE')) {
    exit();
}
$title = '我的';

if ($isLogin2 == 1) {
    $headImg  = 'http://q4.qlogo.cn/headimg_dl?dst_uin=' . $userrow['qq'] . '&spec=100';
    $username = $userrow['user'];
    $count1   = $DB->count("SELECT count(*) from cmy_orders where zid= ?", [$userrow['zid']]);
    $count2   = $DB->count("SELECT count(*) from cmy_orders where zid= ? AND status=2", [$userrow['zid']]);
    $count3   = $DB->count("SELECT count(*) from cmy_orders where zid= ? AND status=1", [$userrow['zid']]);
} else {
    $headImg  = $cdnserver . 'assets/template/mall/img/avatar.svg';
    $username = '请先登录后再操作';
    $count1   = 0;
    $count2   = 0;
    $count3   = 0;
}
?>
<?php include_once TEMPLATE_ROOT . 'mall/head.php';?>
  <link type="text/css" rel="stylesheet" href="<?php echo $cdnserver ?>assets/template/mall/css/my.css?<?php echo VERSION ?>">
  <link rel="stylesheet" href="<?php echo $cdnserver ?>assets/cmui/css/bootstrap-simplify.css?<?php echo VERSION ?>"/>
  <style>
img.logo{width:14px;height:14px;margin:0 5px 0 3px;}
.span_position{display:inline;background:red;border-radius:50%;width:10px;height:10px;position:absolute}
</style>
  </head>
  <body>
    <!-- model -->
    <div class="modal fade" align="left" id="userjs" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">关闭</span>
          </button>
          <h4 class="modal-title">在线充值余额</h4>
        </div>
        <div class="modal-body text-center">
          <b>我当前的账户余额：<span style="font-size:16px; color:#FF6133;"><?php echo $userrow['money'] ?></span> 元</b>
          <hr>
          <input type="text" class="form-control" name="value" autocomplete="off" placeholder="输入要充值的余额"><br>
            <?php
if ($conf['alipay_api']) {
    echo '<button type="submit" class="btn btn-default" id="buy_alipay"><img src="' . $cdnserver . 'assets/icon/alipay.ico" class="logo">支付宝</button>&nbsp;';
}

if ($conf['qqpay_api']) {
    echo '<button type="submit" class="btn btn-default" id="buy_qqpay"><img src="' . $cdnserver . 'assets/icon/qqpay.ico" class="logo">QQ钱包</button>&nbsp;';
}

if ($conf['wxpay_api']) {
    echo '<button type="submit" class="btn btn-default" id="buy_wxpay"><img src="' . $cdnserver . 'assets/icon/wechat.ico" class="logo">微信支付</button>&nbsp;';
}
?>
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModa4" id="alink" style="visibility: hidden;"></button>
    <hr><small style="color:#999;">付款后自动充值，刷新此页面即可查看余额。<br>注意！充值的余额不可用于提现</small>
        </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">关闭</button>
          </div>
      </div>
    </div>
    </div>
  <!-- model end -->
    <main id="main">
      <div class="userbox">
        <div class="headImg">
           <img src="<?php echo $headImg ?>" alt=""/>
        </div>
        <div class="userinfo">
          <p><?php echo $isLogin2 == 1 ? '欢迎光临~' : '<a class="loginBtn" href="./user/login.php"><b>立即登录</b></a>' ?></p>
          <p><?php echo $username ?></p>
        </div>
        <div class="usermenu" <?php if ($isLogin2 != 1) {echo 'style="display:none;"';}?>>
            <div class="menu">
                  <p><i class="fa fa-jpy"></i>&nbsp;<span class="money"><?php echo $userrow['money'] ?></span>元 <span class="btn_r"><a href="#userjs" data-toggle="modal" class="btn btn-success btn-xs">充值</a></span></p>
                  <p><i class="fa fa-calendar"></i>&nbsp;<span class="lasttime"><?php echo $userrow['lasttime'] ?></span> <span class="btn_r"><a href="./?act=login&m=logout" class="btn btn-danger btn-xs">登出</a></span></p>
            </div>
        </div>
      </div>
      <ul class="work userOredr">
        <li>
          <a href="#">
            <p class="icon c_count"><span class="fa fa-hourglass-end"></span></p>
            <p class="c_count">总订单</p>
            <p class="num"><?php echo $count1 ?> 条</p>
          </a>
        </li>
        <li>
          <a href="#">
            <p class="icon c_handle"><span class="fa fa-hourglass-half"></span></p>
            <p class="c_handle">处理中</p>
            <p class="num"><?php echo $count2 ?> 条</p>
          </a>
        </li>
        <li>
          <a href="#">
            <p class="icon c_succ"><span class="fa fa-check-square"></span></p>
            <p class="c_succ">已完成</p>
            <p class="num"><?php echo $count3 ?> 条</p>
          </a>
        </li>
      </ul>
      <ul class="con userOptions">
        <li>
          <a href="./?act=order">
            <span class="fa fa-check-square"></span>
            <span>我的订单</span>
          </a>
        </li>
        <li>
          <a href="./?act=record">
            <span class="fa fa-bar-chart"></span>
            <span>金额明细</span>
          </a>
        </li>
        <li>
          <a href="./?act=address">
            <span class="fa fa-bars"></span>
            <span>地址管理</span>
          </a>
        </li>
        <?php if ($userrow['power'] > 0) {?>
        <li>
          <a href="./user/index.php">
            <span class="fa fa-cog"></span>
            <span>后台管理</span>
          </a>
        </li>
        <?php } elseif ($conf['fenzhan_buy'] == 1) {?>
          <li>
          <a href="./user/regsite.php">
            <span class="fa fa-industry"></span>
            <span>开通分站</span>
          </a>
        </li>
        <?php }?>
        <?php if ($conf['template_mall_kefu']) {?>
        <li>
          <a href="<?php echo $conf['template_mall_kefu'] ?>">
            <span class="fa fa-user-circle"></span>
            <span>联系客服</span>
          </a>
        </li>
        <?php }?>
      </ul>
    </main>
    <div class="footbox">
      <div class="footer">
          <?php echo $footer_html ?>
      </div>
  </div>
  <script src="<?php echo $cdnpublic ?>twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <script src="<?php echo $cdnpublic ?>jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
  <script src="<?php echo $cdnpublic ?>layer/3.4.0/layer.js"></script>
  <script type="text/javascript">
  $("#buy_alipay").click(function() {
      dopay('alipay');
  });
  $("#buy_qqpay").click(function() {
      dopay('qqpay');
  });
  $("#buy_wxpay").click(function() {
      dopay('wxpay');
  });
  $("#recreate_url").click(function() {
      var that = $(this);
      if (that.attr("data-lock") === "true") return;
      else that.attr("data-lock", "true");
      var ii = layer.load(1, {
          shade: [0.1, '#fff']
      });
      $.get("ajax.php?act=create_url&force=1", function(data) {
          layer.close(ii);
          if (data.code == 0) {
              layer.msg('生成链接成功');
              $("#copy-btn").html(data.url);
              $("#copy-btn").attr('data-clipboard-text', data.url);
          } else {
              layer.alert(data.msg);
          }
          that.attr("data-lock", "false");
      }, 'json');
  });
  if (window.location.hash == '#chongzhi') {
      $("#userjs").modal('show');
  }
  function dopay(type) {
      var value = $("input[name='value']").val();
      if (value == '' || value == 0) {
          layer.alert('充值金额不能为空');
          return false;
      }
      $.get("<?php echo $weburl; ?>ajax.php?act=recharge&type=" + type + "&value=" + value, function(data) {
          if (data.code == 0) {
              window.location.href = '<?php echo $cdnserver; ?>other/submit.php?type=' + type + '&orderid=' + data.trade_no;
          } else {
              layer.alert(data.msg);
          }
      }, 'json');
  }
  </script>
  </body>
</html>
