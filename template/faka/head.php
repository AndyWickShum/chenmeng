<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $conf['sitename'] ?>-<?php echo $conf['title'] ?></title>
    <meta charset="utf-8">
    <meta name="renderer"  content="webkit">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="keywords" content="<?php echo $conf['keywords'] ?>">
    <meta name="description" content="<?php echo $conf['description'] ?>">
    <?php if ($_GET['act'] == 'product' || $_GET['act'] == 'query') {echo '
    <link href="' . $cdnpublic . 'twitter-bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="' . $cdnserver . 'assets/simple/css/oneui.css">
    <link rel="stylesheet" type="text/css" href="' . $cdnserver . 'assets/faka/index/css/themify-icons.css">
    <link href="' . $cdnpublic . 'font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet"/>
    <link rel="stylesheet" type="text/css" href="' . $cdnserver . 'assets/faka/index/css/prism.css">
    <link rel="stylesheet" type="text/css" href="' . $cdnserver . 'assets/faka/index/css/style.css?' . $jsver . '">
    <link rel="stylesheet" type="text/css" href="' . $cdnserver . 'assets/faka/index/css/jquery.mcustomscrollbar.css">
    <link rel="stylesheet" type="text/css" href="' . $cdnserver . 'assets/faka/index/css/pcoded-horizontal.min.css">
    <link rel="stylesheet" type="text/css" href="' . $cdnserver . 'assets/faka/index/css/gmpanel.css">
    <link rel="stylesheet" href="' . $cdnserver . 'assets/faka/picss/2.css">
    <link rel="stylesheet" href="' . $cdnserver . 'assets/faka/picss/qq.css?' . $jsver . '">';?>
    <?php } else {echo '
    <link href="' . $cdnpublic . 'twitter-bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" type="text/css" href="' . $cdnserver . 'assets/faka/index/css/themify-icons.css">
    <link href="' . $cdnpublic . 'font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet"/>
    <link rel="stylesheet" type="text/css" href="' . $cdnserver . 'assets/faka/index/css/prism.css">
    <link rel="stylesheet" type="text/css" href="' . $cdnserver . 'assets/faka/index/css/style.css?' . $jsver . '">
    <link rel="stylesheet" type="text/css" href="' . $cdnserver . 'assets/faka/index/css/jquery.mcustomscrollbar.css">
    <link rel="stylesheet" type="text/css" href="' . $cdnserver . 'assets/faka/index/css/pcoded-horizontal.min.css">
    <link rel="stylesheet" type="text/css" href="' . $cdnserver . 'assets/faka/index/css/gmpanel.css">
    <link rel="stylesheet" href="' . $cdnserver . 'assets/faka/picss/layui.css">
    <link rel="stylesheet" href="' . $cdnserver . 'assets/faka/picss/qq.css?' . $jsver . '">
    <link rel="stylesheet" href="' . $cdnserver . 'assets/faka/picss/mobile.css?' . $jsver . '">';}?>
    <script src="<?php echo $cdnpublic ?>jquery/1.12.4/jquery.min.js"></script>
    <!--[if lt IE 9]>
      <script src="//lib.baomitu.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="//lib.baomitu.com/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    </head>
 <body>
<!--页头-->
<?php include TEMPLATE_ROOT . 'default/head.inc.php';?>
<style>
@media (min-width:992px){
    .icolistson{
        width:25% !important;
        max-width: 25% !important;

    }
}
.icolist{
    display:-webkit-flex;
    display: flex;
    flex-direction:row;
    flex-wrap: wrap;
    justify-content: flex-star;
}
.icolistson{
        width:25%;
        flex: 1 1 auto;
        max-width: 25%;
    }
.icolistson img{
    border-radius: 10px;
    height: 3.5rem;
    width:  3.5rem;
    }
.icolistson a{
    text-decoration:none;
    }
    </style>
<div id="pcoded" class="pcoded">
    <div class="pcoded-container">

   <!--菜单-->
    <nav class="navbar header-navbar pcoded-header">
      <div class="navbar-wrapper">
          <div class="navbar-logo">
                <a href="<?php echo str_replace('user/', '', $weburl); ?>">
                    <img class="img-fluid" src="<?php echo $logo ?>" style="max-width:180px;max-height:70px" alt="<?php echo $conf['sitenmame'] ?>">
                </a>
                <a class="mobile-options d-md-none" style="font-size: 1.8rem;">
                    更多 <i class="fa fa-ellipsis-v"></i>
                </a>
          </div>

          <div class="navbar-container container-fluid">
                <ul class="nav-right">
                    <li>
                        <a href="#kefu" data-toggle="modal">
                            <i class="fa fa-heart" style="position: relative; top: -1px;"></i>&nbsp;客服
                        </a>
                    </li>
                    <li>
                        <a href="./article/">
                            <i class="fa fa-bars" style="position: relative; top: -1px;"></i>&nbsp;帮助
                        </a>
                    </li>

                    <li>
                        <a href="?act=query">
                            <i class="fa fa-bandcamp" aria-hidden="true"></i>&nbsp;查询
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo $cdnserver; ?>user/regsite.php">
                            <i class="fa fa-star" style="position: relative; top: -1px;"></i>&nbsp;分站
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo $cdnserver; ?>user/index.php">
                            <i class="fa fa-user"></i>&nbsp;登陆
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>
    <!--菜单 end-->
<!--弹出公告-->
<div class="modal fade" align="left" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header-tabs">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel"><?php echo $conf['sitename'] ?></h4>
       </div>
        <div class="modal-body">
            <?php echo $conf['modal'] ?>
        </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">知道啦</button>
      </div>
    </div>
  </div>
</div>
<!--弹出公告-->

<!--公告-->
<div class="modal fade" align="left" id="anounce" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel">公告</h4>
      </div>
      <div class="modal-body">
      <?php echo $conf['anounce'] ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">关闭</button>
      </div>
    </div>
  </div>
 </div>
<!--公告-->
<script>
var tool_show=<?php echo $conf['tool_show'] > 0 ? '1' : '0' ?>;
var cartBuy=<?php echo $conf['shoppingcart'] > 0 ? '1' : '0' ?>;
var kf_qq=<?php echo $conf['kfqq'] ? $conf['kfqq'] : $conf['zzqq'] ?>;
var isLogin2=<?php echo $isLogin2 == 1 ? 'true' : 'false'; ?>;
function copyText(text, index) {
    var copy = document.querySelector("#copy");
    try {
        copy.style.display = 'block';
        copy.value = text;
        copy.select();
        document.execCommand("copy");
        document.querySelector("#success"+index).style.display = 'block';
        copy.style.display = 'none';
    } catch (e) {
        // alert('复制失败，请右键图片，复制图片地址');
        copy.style.display = 'none';
    }
}
</script>

<!--页头 end-->
