<?php
if (!defined('IN_CRONLITE')) {
    exit();
}

?>
<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no"/>
  <meta http-equiv="Cache-Control" content="no-transform"/>
  <title><?php echo $conf['sitename'] ?> - <?php echo $conf['title'] ?></title>
  <meta name="keywords" content="<?php echo $conf['keywords'] ?>">
  <meta name="description" content="<?php echo $conf['description'] ?>">
  <link rel="stylesheet" href="<?php echo $cdnserver ?>assets/faka2/css/frozen.css"/>
  <link rel="stylesheet" href="<?php echo $cdnserver ?>assets/faka2/css/public.css" />
  <?php echo $cssadd ?>
  <link rel="stylesheet" href="<?php echo $cdnserver ?>assets/faka2/css/baoliao.css?<?php echo $jsver ?>" />
  <link rel="stylesheet" href="<?php echo $cdnserver ?>assets/faka2/css/grid.css?<?php echo $jsver ?>" />
  <link href="<?php echo $cdnpublic ?>font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet"/>
  <link href="<?php echo $cdnpublic ?>twitter-bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet"/>
  <style type="text/css">
  #alert_frame img{
      max-width: 100%;
  }
  </style>
</head>
<body>
  <div id="preloader" style="display: none;">
    <div id="status">
      <p class="center-text"><span>正在加载中···</span></p>
    </div>
  </div>
<div class="header1">
    <header>
    <div class="header"> <a class="new-a-back" href="javascript:history.back();"> <span><img src="<?php echo $cdnserver ?>assets/faka2/images/iconfont-fanhui.png"></span> </a>
      <div class="m_logo"><a href="#"><div style="margin-top: 5px;margin-left: 25px;"><font style="font-size: 22px;color: #FFFFFF;"> <?php echo $conf['sitename'] ?></font></div></a></div>
<div class="header_right"><a class="" href="./"><img src="<?php echo $cdnserver ?>assets/faka2/images/iconfont-shouye.png"></a></div>
      </div>
  </header>
  </div>

<?php if ($isLogin2 == 1) {?>
    <div class="m_user w"><a><b>你好,<?php echo $userrow['user'] ?></b></a>&nbsp;<a>余额: <?php echo $userrow['money'] ?>元</a><a href="./user/login.php?logout" onclick="return confirm('确定要退出吗？')">【安全退出】</a></div>
<?php } else {?>
  <div class="m_user w">【<a href="./">在线购买</a>】&nbsp;【<a href="./?mod=wapquery">订单查询</a>】&nbsp;【<a href="./user/login.php">登录</a>】&nbsp;【<a href="./user/reg.php">注册</a>】</div>
<?php }?>

