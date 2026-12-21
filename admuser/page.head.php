<?php
if (!is_object($Menu)) {
    $Menu = new \core\Menu();
}
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
  <meta charset="utf-8" />
  <title><?php echo $title ?>-若梦云商城Plus后台管理</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <link href="<?php echo $cdnpublic ?>twitter-bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" />
  <link href="<?php echo $cdnpublic ?>font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
  <!-- <link href="<?php echo $cdnpublic; ?>jqueryui/1.12.1/jquery-ui.min.css" rel="stylesheet"/> -->
  <link rel="stylesheet" href="../assets/cmui/css/main.css?v=<?php echo $jsver ?>">
  <link id="theme-link" rel="stylesheet" href="<?php echo $_COOKIE['optionThemeColor'] ? $_COOKIE['optionThemeColor'] : '../assets/appui/css/themes/amethyst-2.4.css'; ?>">
  <script src="<?php echo $cdnpublic ?>jquery/1.12.4/jquery.min.js"></script>
  <script src="<?php echo $cdnpublic ?>twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="<?php echo $cdnserver ?>assets/user/css/animate.css" type="text/css" />
  <link rel="stylesheet" href="<?php echo $cdnserver ?>assets/user/css/app.css" type="text/css" />
  <link rel="stylesheet" href="<?php echo $cdnpublic ?>toastr.js/latest/toastr.css" type="text/css" />
  <script src="<?php echo $cdnserver ?>assets/appui/js/plugins.js"></script>
  <script src="<?php echo $cdnserver ?>assets/user/js/app.js"></script>
  <script src="<?php echo $cdnpublic ?>layer/3.5.1/layer.js?<?php echo $jsver ?>"></script>
  <script src="<?php echo $cdnserver ?>assets/public/tooltip/tooltip.js?<?php echo $jsver ?>"></script>
  <script>
    layer.config({
        anim: 4, //默认动画风格
        // skin: 'layui-layer-lan',
        area: ['auto', 'auto'],
        maxWidth: 420,
        maxHeight : 570,
    })
  </script>
  <!--[if lt IE 9]>
    <script src="<?php echo $cdnpublic ?>html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="<?php echo $cdnpublic ?>respond.js/1.4.2/respond.min.js"></script>
  <![endif]-->
  <style type="text/css">
    <?php if (checkmobile()): ?>body {
      overflow: auto;
    }

    /* html,body{-webkit-overflow-scrolling: touch;overflow-scrolling: touch;overflow: auto;}.block{overflow: scroll; height: 100%;} */
    <?php endif?>
    #aside {
        position: fixed;
        top: 50px;
        left: 0;
        bottom: 0;
        overflow: auto;
        z-index: 99999999999;
    }

    .alert a {
      color: #3156ed;
    }

    .alert a:hover {
      color: #0333f5;
    }

    .nav-icon {
      width: 15px;
      margin-left: 5px;
    }

    .a-blur{
        color: #43a3d9 !important;
    }

    .a-blur:hover,
    .a-blur:active,
    .a-blur:focus{
        color: #398bb9 !important;
    }

    .block .navbar-fixed-bottom {
        bottom: -15px;
        margin-bottom: 0;
        border-width: 1px 0 0;
    }

    .paging-navbar{
        width: 100%;
        margin-left: 220px;
        display:block;
        background-color: #fff;
        border-color: 1px 2px #cfdadd;
        min-height: 40px;
        padding: 10px 4px;
    }

    ul.pagination{
        margin-bottom: 25px;
    }

    @media screen and (max-width: 768px) {
        .paging-navbar{
            margin-left: 10px;
            min-height: 75px;
            padding-right: 10px;
        }

        ul.pagination{
            margin-bottom: 35px;
        }
    }

    .btn-primary,
    .btn-info,
    .btn-warning,
    .btn-danger{
        color: #fff;
    }

    .btn-primary a,
    .btn-info a,
    .btn-warning a,
    .btn-danger a{
        color: #fff;
    }

    .btn-primary span,
    .btn-info span,
    .btn-warning span,
    .btn-danger span{
        color: #fff;
    }

    .btn-primary button,
    .btn-info button,
    .btn-warning button,
    .btn-danger button{
        color: #fff;
    }

    .text-break{
        word-break: break-all !important;
        overflow-wrap: break-word !important;
        white-space: normal !important;
    }
  </style>
  <script type="text/javascript">
    var ie_version = (function() {
      var userAgent = navigator.userAgent,
        isLessIE11 = userAgent.indexOf('compatible') > -1 && userAgent.indexOf('MSIE') > -1,
        isEdge = userAgent.indexOf('Edge') > -1 && !isLessIE11,
        isIE11 = userAgent.indexOf('Trident') > -1 && userAgent.indexOf('rv:11.0') > -1;
      if (isLessIE11) {
        var IEReg = new RegExp('MSIE (\\d+\\.\\d+);');
        IEReg.test(userAgent);
        var IEVersionNum = parseFloat(RegExp['$1']);
        if (IEVersionNum === 7) { // IE7
          return 7
        } else if (IEVersionNum === 8) { // IE8
          return 8
        } else if (IEVersionNum === 9) { // IE9
          return 9
        } else if (IEVersionNum === 10) { // IE10
          return 10
        } else {
          return 6
        }
      } else if (isEdge) { // edge
        return 'edge'
      } else if (isIE11) { // IE11
        return 11
      } else { // 不是ie浏览器
        return -1
      }
    }());
    if (ie_version != -1 && ie_version < 10 && ie_version != 'edge') {
      var title = document.createElement('div');
      title.setAttribute('class', 'content')
      title.setAttribute('style', 'height: 50px;position: absolute;top: 0;left: 0;right: 0;line-height: 50px;z-index: 9999999;background: rgba(0,0,0,.5);text-align: center;color: #ff922e;font-size: 19px;font-weight: 600;')
      title.innerHTML = '<span>当前浏览器IE版本较低，推荐使用QQ浏览器/谷歌浏览器/国产浏览器或使用极速模式访问</span><span class="compatibility_tips" style="position: absolute;right: 15px;top: 10px;font-size: 14px;display: inline-block; height: 30px;line-height: 28px;padding: 0 12px;font-weight: 500;color: #ffffff; border-radius: 4px;cursor: pointer;border: 2px solid #ffffff;font-weight: 500;">关闭提示</span>'
      title.querySelector('.compatibility_tips').addEventListener('click', function(res) {
        var parentNode = this.parentElement;
        parentNode.parentElement.removeChild(parentNode)
      })
      document.querySelector('html').appendChild(title)
    } else if (ie_version != -1 && (ie_version >= 10 || ie_version === 'edge')) {
      var title = document.createElement('div');
      title.setAttribute('class', 'content')
      title.setAttribute('style', 'height: 50px;position: absolute;top: 0;left: 0;right: 0;line-height: 50px;z-index: 9999999;background: rgba(0,0,0,.5);text-align: center;color: #ff922e;font-size: 19px;font-weight: 600;')
      title.innerHTML = '<span>当前浏览器可能存在视图不兼容的情况，推荐使用QQ浏览器/谷歌浏览器/国产浏览器极速模式访问</span><span class="compatibility_tips" style="position: absolute;right: 15px;top: 10px;font-size: 14px;display: inline-block; height: 30px;line-height: 28px;padding: 0 12px;font-weight: 500;color: #ffffff; border-radius: 4px;cursor: pointer;border: 2px solid #ffffff;font-weight: 500;">关闭提示</span>'
      title.querySelector('.compatibility_tips').addEventListener('click', function(res) {
        var parentNode = this.parentElement;
        parentNode.parentElement.removeChild(parentNode)
      })
      document.querySelector('html').appendChild(title)
    }
  </script>
</head>
<?php if ($isLogin == 1): ?>
  <div class="app app-header-fixed  ">
    <header id="header" class="app-header navbar ng-scope" role="menu">
      <div class="navbar-header <?php echo $ui_user[0] ?>">
        <button class="pull-right visible-xs" ui-toggle="off-screen" target=".app-aside" ui-scroll="app">
          <i class="glyphicon glyphicon-align-justify"></i>
        </button>
        <a href="./" class="navbar-brand text-lt">
          <i class="fa fa-desktop hidden-xs"></i>
          <span class="hidden-folded m-l-xs">系统管理中心</span>
        </a>
      </div>

      <div class="collapse pos-rlt navbar-collapse box-shadow <?php echo $ui_user[1] ?>">
        <!-- buttons -->
        <div class="nav navbar-nav hidden-xs">
          <a href="#" class="btn no-shadow navbar-btn" ui-toggle="app-aside-folded" target=".app">
            <i class="fa fa-dedent fa-fw text"> 菜单</i>
            <i class="fa fa-indent fa-fw text-active">菜单</i>
          </a>
        </div>
        <!-- / buttons -->

        <!-- nabar right -->
        <ul class="nav navbar-nav navbar-right">
          <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="dropdown-toggle clear" data-toggle="dropdown">
              <span class="thumb-sm avatar pull-right m-t-n-sm m-b-n-sm m-l-sm">
                <img src="//q4.qlogo.cn/headimg_dl?dst_uin=<?php echo $head_qq ?>&spec=100">
                <i class="on md b-white bottom"></i>
              </span>
              <span class="hidden-sm hidden-md"><?php echo $head_user ?></span> <b class="caret"></b>
            </a>
            <!-- dropdown -->
            <ul class="dropdown-menu animated fadeInRight w">
              <li>
                <a href="./">
                  <span>用户中心</span>
                </a>
              </li>
              <li>
                <a href="./set.php?mod=user">
                  <span>修改资料</span>
                </a>
              </li>
              <li>
                <a href="./set.php?mod=cleancache">
                  <span>清除缓存</span>
                </a>
              </li>
              <li>
                <a href="./update.php">
                  <span>检测更新</span>
                </a>
              </li>
              <li>
                <a href="../">
                  <span>返回首页</span>
                </a>
              </li>
              <li class="divider"></li>
              <li>
                <a ui-sref="access.signin" href="login.php?logout">退出登录</a>
              </li>
            </ul>
            <!-- / dropdown -->
          </li>
        </ul>
        <!-- / navbar right -->
      </div>
      <!-- / navbar collapse -->
    </header>
    <!-- / header -->
    <!-- aside -->
    <aside id="aside" class="app-aside hidden-xs <?php echo $ui_user[2] ?>" style="">
      <div class="aside-wrap">
        <div class="navi-wrap">
          <a id="navIndex" class="hide">跳到当前页面菜单</a>
          <!-- nav -->
          <nav ui-nav="" class="navi">
            <ul class="nav"><li class="hidden-folded padder m-t m-b-sm text-muted text-xs" id="1">
                                <span>后台主页</span>
                               </li><li class="" id="li_2">
                                    <a href="./" id="a_2">
                                    <i class="fa fa-home"></i>
                                    <span>后台首页  </span>
                                  </a>
                               </li><li class="hidden-folded padder m-t m-b-sm text-muted text-xs" id="5">
                                <span>数据管理</span>
                               </li><li class="" id="li_6">
                                    <a href="./list.php" id="a_6">
                                    <i class="fa fa-list"></i>
                                    <span>订单管理  </span>
                                  </a>
                               </li>
                        <li class="" id="li_7">
                            <a href="" class="auto" id="a_7">
                              <span class="pull-right text-muted">
                                <i class="fa fa-fw fa-angle-right text"></i>
                                <i class="fa fa-fw fa-angle-down text-active"></i>
                              </span>
                            <i class="fa fa-comments"></i>
                            <span>运维管理</span>
                           </a>
                           <ul class="nav nav-sub dk"><li class="" id="li_7_8">
                                <a href="./workorder.php" id="a_7_8">
                                  <span>工单列表</span>
                                </a>
                              </li><li class="" id="li_7_9">
                                <a href="./set.php?mod=workorder" id="a_7_9">
                                  <span>工单设置</span>
                                </a>
                              </li><li class="" id="li_7_10">
                                <a href="./account.php" id="a_7_10">
                                  <span>员工系统</span>
                                </a>
                              </li><li class="" id="li_7_11">
                                <a href="./clean.php" id="a_7_11">
                                  <span>数据清理</span>
                                </a>
                              </li><li class="" id="li_7_12">
                                <a href="./update.php" id="a_7_12">
                                  <span>检测更新</span>
                                </a>
                              </li>
                           </ul>
                        </li>
                        <li class="" id="li_17">
                            <a href="" class="auto" id="a_17">
                              <span class="pull-right text-muted">
                                <i class="fa fa-fw fa-angle-right text"></i>
                                <i class="fa fa-fw fa-angle-down text-active"></i>
                              </span>
                            <i class="fa fa-calendar"></i>
                            <span>明细管理</span>
                           </a>
                           <ul class="nav nav-sub dk"><li class="" id="li_17_18">
                                <a href="./record.php" id="a_17_18">
                                  <span>分站明细</span>
                                </a>
                              </li><li class="" id="li_17_19">
                                <a href="./paylist.php" id="a_17_19">
                                  <span>支付记录</span>
                                </a>
                              </li><li class="" id="li_17_20">
                                <a href="./fzlogs.php" id="a_17_20">
                                  <span>登录日志</span>
                                </a>
                              </li><li class="" id="li_17_106">
                                <a href="./shoplog.php" id="a_17_106">
                                  <span>商品日志</span>
                                </a>
                              </li>
                           </ul>
                        </li>
                        <li class="" id="li_69">
                            <a href="" class="auto" id="a_69">
                              <span class="pull-right text-muted">
                                <i class="fa fa-fw fa-angle-right text"></i>
                                <i class="fa fa-fw fa-angle-down text-active"></i>
                              </span>
                            <i class="fa fa-cubes"></i>
                            <span>进货对接</span>
                           </a>
                           <ul class="nav nav-sub dk" style="display: none;"><li class="active" id="li_69_70">
                                <a href="./shequlist.php" id="a_69_70">
                                  <span>货源对接列表</span>
                                </a>
                              </li><li class="" id="li_69_108">
                                <a href="./set.php?mod=api_set" id="a_69_108">
                                  <span>网站对接设置</span>
                                </a>
                              </li><li class="" id="li_69_71">
                                <a href="./set.php?mod=pricejk" id="a_69_71">
                                  <span>价格监控设置</span>
                                </a>
                              </li><li class="" id="li_69_72">
                                <a href="./logs.php" id="a_69_72">
                                  <span>对接日志列表</span>
                                </a>
                              </li><li class="" id="li_69_73">
                                <a href="./clone.php" id="a_69_73">
                                  <span>商品克隆功能</span>
                                </a>
                              </li>
                           </ul>
                        </li>
                        <li class="" id="li_22">
                            <a href="" class="auto" id="a_22">
                              <span class="pull-right text-muted">
                                <i class="fa fa-fw fa-angle-right text"></i>
                                <i class="fa fa-fw fa-angle-down text-active"></i>
                              </span>
                            <i class="fa fa-shopping-cart"></i>
                            <span>商品管理</span>
                           </a>
                           <ul class="nav nav-sub dk"><li class="" id="li_22_23">
                                <a href="./shophelper.php" id="a_22_23">
                                  <span>批量上架</span>
                                </a>
                              </li><li class="" id="li_22_122">
                                <a href="./shopbatch.php" id="a_22_122">
                                  <span>批量上架新版</span>
                                </a>
                              </li><li class="" id="li_22_24">
                                <a href="./classlist.php" id="a_22_24">
                                  <span>分类列表</span>
                                </a>
                              </li><li class="" id="li_22_25">
                                <a href="./shoplist.php" id="a_22_25">
                                  <span>商品列表</span>
                                </a>
                              </li><li class="" id="li_22_26">
                                <a href="./kamilist.php" id="a_22_26">
                                  <span>卡密列表</span>
                                </a>
                              </li><li class="" id="li_22_27">
                                <a href="./price.php" id="a_22_27">
                                  <span>加价模板</span>
                                </a>
                              </li><li class="" id="li_22_28">
                                <a href="./set.php?mod=pricejk" id="a_22_28">
                                  <span>价格监控</span>
                                </a>
                              </li><li class="" id="li_22_30">
                                <a href="./superPrice.php" id="a_22_30">
                                  <span>密价管理</span>
                                </a>
                              </li>
                           </ul>
                        </li>
                        <li class="" id="li_109">
                            <a href="" class="auto" id="a_109">
                              <span class="pull-right text-muted">
                                <i class="fa fa-fw fa-angle-right text"></i>
                                <i class="fa fa-fw fa-angle-down text-active"></i>
                              </span>
                            <i class="fa fa-cutlery"></i>
                            <span>供货管理</span>
                           <span class="span_position"></span></a>
                           <ul class="nav nav-sub dk"><li class="" id="li_109_110">
                                <a href="./master.set.php" id="a_109_110">
                                  <span>供货系统设置</span>
                                </a>
                              </li><li class="" id="li_109_111">
                                <a href="./master.shop.php" id="a_109_111">
                                  <span>供货商品列表</span>
                                </a>
                              </li><li class="" id="li_109_112">
                                <a href="./master.check.php" id="a_109_112">
                                  <span>审核商品列表</span>
                                <span class="master-check-nums btn btn-warning btn-xs" id="master-check-nums"></span></a>
                              </li><li class="" id="li_109_113">
                                <a href="./master.user.php" id="a_109_113">
                                  <span>供货商户列表</span>
                                </a>
                              </li><li class="" id="li_109_114">
                                <a href="./master.record.php" id="a_109_114">
                                  <span>商户收支明细</span>
                                </a>
                              </li><li class="" id="li_109_115">
                                <a href="./master.tixian.php" id="a_109_115">
                                  <span>商户提现管理</span>
                                <span class="master-check-nums btn btn-warning btn-xs" id="master-tixian-nums"></span></a>
                              </li>
                           </ul>
                        </li>
                        <li class="" id="li_34">
                            <a href="" class="auto" id="a_34">
                              <span class="pull-right text-muted">
                                <i class="fa fa-fw fa-angle-right text"></i>
                                <i class="fa fa-fw fa-angle-down text-active"></i>
                              </span>
                            <i class="fa fa-th"></i>
                            <span>虚拟商品</span>
                           </a>
                           <ul class="nav nav-sub dk"><li class="" id="li_34_35">
                                <a href="./fakalist.php" id="a_34_35">
                                  <span>库存管理</span>
                                </a>
                              </li><li class="" id="li_34_36">
                                <a href="./fakakms.php?my=add" id="a_34_36">
                                  <span>添加卡密</span>
                                </a>
                              </li><li class="" id="li_34_37">
                                <a href="./set.php?mod=mailmodel" id="a_34_37">
                                  <span>发信模板</span>
                                </a>
                              </li>
                           </ul>
                        </li>
                        <li class="" id="li_38">
                            <a href="" class="auto" id="a_38">
                              <span class="pull-right text-muted">
                                <i class="fa fa-fw fa-angle-right text"></i>
                                <i class="fa fa-fw fa-angle-down text-active"></i>
                              </span>
                            <i class="fa fa-sitemap"></i>
                            <span>代理管理</span>
                           <span class="span_position"></span></a>
                           <ul class="nav nav-sub dk"><li class="" id="li_38_39">
                                <a href="./sitelist.php" id="a_38_39">
                                  <span>代理列表</span>
                                </a>
                              </li><li class="" id="li_38_40">
                                <a href="./userlist.php" id="a_38_40">
                                  <span>用户列表</span>
                                </a>
                              </li><li class="" id="li_38_41">
                                <a href="./set.php?mod=recharge_set" id="a_38_41">
                                  <span>充值返利</span>
                                </a>
                              </li><li class="" id="li_38_42">
                                <a href="./tixian.php" id="a_38_42">
                                  <span>提现管理</span>
                                <span class="master-check-nums btn btn-warning btn-xs" id="tixian-nums"></span></a>
                              </li><li class="" id="li_38_43">
                                <a href="./set.php?mod=fenzhan" id="a_38_43">
                                  <span>分站设置</span>
                                </a>
                              </li><li class="" id="li_38_44">
                                <a href="./set.php?mod=tixian" id="a_38_44">
                                  <span>提现设置</span>
                                </a>
                              </li>
                           </ul>
                        </li>
                        <li class="" id="li_45">
                            <a href="" class="auto" id="a_45">
                              <span class="pull-right text-muted">
                                <i class="fa fa-fw fa-angle-right text"></i>
                                <i class="fa fa-fw fa-angle-down text-active"></i>
                              </span>
                            <i class="fa fa-flag"></i>
                            <span>数据排行</span>
                           </a>
                           <ul class="nav nav-sub dk"><li class="" id="li_45_46">
                                <a href="./set.php?mod=rank" id="a_45_46">
                                  <span>排行奖励设置</span>
                                </a>
                              </li><li class="" id="li_45_47">
                                <a href="./rank.php?mod=shop" id="a_45_47">
                                  <span>商品金额排行</span>
                                </a>
                              </li><li class="" id="li_45_48">
                                <a href="./rank.php?mod=site" id="a_45_48">
                                  <span>域名订单排行</span>
                                </a>
                              </li><li class="" id="li_45_49">
                                <a href="./rank.php?mod=reg" id="a_45_49">
                                  <span>分站充值排行</span>
                                </a>
                              </li><li class="" id="li_45_50">
                                <a href="./rank.php?mod=rmb" id="a_45_50">
                                  <span>分站余额排行</span>
                                </a>
                              </li><li class="" id="li_45_51">
                                <a href="./rank.php?mod=money" id="a_45_51">
                                  <span>分站销售排行</span>
                                </a>
                              </li><li class="" id="li_45_52">
                                <a href="./rank.php?mod=order" id="a_45_52">
                                  <span>分站订单排行</span>
                                </a>
                              </li><li class="" id="li_45_53">
                                <a href="./rank.php?mod=point" id="a_45_53">
                                  <span>分站提成排行</span>
                                </a>
                              </li><li class="" id="li_45_54">
                                <a href="./rank.php?mod=buy" id="a_45_54">
                                  <span>分站消费排行</span>
                                </a>
                              </li>
                           </ul>
                        </li><li class="" id="li_55">
                                    <a href="./message.php" id="a_55">
                                    <i class="fa fa-paper-plane"></i>
                                    <span>文章管理  </span>
                                  </a>
                               </li>
                        <li class="" id="li_56">
                            <a href="" class="auto" id="a_56">
                              <span class="pull-right text-muted">
                                <i class="fa fa-fw fa-angle-right text"></i>
                                <i class="fa fa-fw fa-angle-down text-active"></i>
                              </span>
                            <i class="fa fa-retweet"></i>
                            <span>监控管理</span>
                           </a>
                           <ul class="nav nav-sub dk"><li class="" id="li_56_104">
                                <a href="./set.php?mod=cron_set" id="a_56_104">
                                  <span>监控设置</span>
                                </a>
                              </li><li class="" id="li_56_105">
                                <a href="./cron.php" id="a_56_105">
                                  <span>监控任务</span>
                                </a>
                              </li>
                           </ul>
                        </li><li class="" id="li_120">
                                    <a href="./toolsmessage.php" id="a_120">
                                    <i class="fa fa-bell"></i>
                                    <span>商品动态  </span>
                                  </a>
                               </li><li class="hidden-folded padder m-t m-b-sm text-muted text-xs" id="57">
                                <span>短信邮件</span>
                               </li>
                        <li class="" id="li_58">
                            <a href="" class="auto" id="a_58">
                              <span class="pull-right text-muted">
                                <i class="fa fa-fw fa-angle-right text"></i>
                                <i class="fa fa-fw fa-angle-down text-active"></i>
                              </span>
                            <i class="fa fa-industry"></i>
                            <span>短信设置</span>
                           </a>
                           <ul class="nav nav-sub dk"><li class="" id="li_58_59">
                                <a href="./sms.api.php" id="a_58_59">
                                  <span>短信接口</span>
                                </a>
                              </li><li class="" id="li_58_60">
                                <a href="./sms.template.php" id="a_58_60">
                                  <span>短信模板</span>
                                </a>
                              </li><li class="" id="li_58_61">
                                <a href="./sms.log.php" id="a_58_61">
                                  <span>发送记录</span>
                                </a>
                              </li>
                           </ul>
                        </li>
                        <li class="" id="li_63">
                            <a href="" class="auto" id="a_63">
                              <span class="pull-right text-muted">
                                <i class="fa fa-fw fa-angle-right text"></i>
                                <i class="fa fa-fw fa-angle-down text-active"></i>
                              </span>
                            <i class="fa fa-cutlery"></i>
                            <span>邮件设置</span>
                           </a>
                           <ul class="nav nav-sub dk"><li class="" id="li_63_64">
                                <a href="./mails.api.php" id="a_63_64">
                                  <span>邮件接口</span>
                                </a>
                              </li><li class="" id="li_63_65">
                                <a href="./mails.template.php" id="a_63_65">
                                  <span>邮件模板</span>
                                </a>
                              </li><li class="" id="li_63_66">
                                <a href="./mails.log.php" id="a_63_66">
                                  <span>发送记录</span>
                                </a>
                              </li>
                           </ul>
                        </li><li class="hidden-folded padder m-t m-b-sm text-muted text-xs" id="74">
                                <span>系统功能</span>
                               </li>
                        <li class="" id="li_75">
                            <a href="" class="auto" id="a_75">
                              <span class="pull-right text-muted">
                                <i class="fa fa-fw fa-angle-right text"></i>
                                <i class="fa fa-fw fa-angle-down text-active"></i>
                              </span>
                            <i class="fa fa-cog"></i>
                            <span>主站设置</span>
                           </a>
                           <ul class="nav nav-sub dk"><li class="" id="li_75_76">
                                <a href="./update.php" id="a_75_76">
                                  <span>系统在线更新</span>
                                </a>
                              </li><li class="" id="li_75_77">
                                <a href="./set.php?mod=user" id="a_75_77">
                                  <span>后台资料设置</span>
                                </a>
                              </li><li class="" id="li_75_78">
                                <a href="./set.php?mod=info" id="a_75_78">
                                  <span>网站基本信息</span>
                                </a>
                              </li><li class="" id="li_75_79">
                                <a href="./set.php?mod=order" id="a_75_79">
                                  <span>订单相关设置</span>
                                </a>
                              </li><li class="" id="li_75_80">
                                <a href="./set.php?mod=site" id="a_75_80">
                                  <span>网站核心设置</span>
                                </a>
                              </li><li class="" id="li_75_81">
                                <a href="./set.php?mod=uploadFile" id="a_75_81">
                                  <span>文件储存设置</span>
                                </a>
                              </li><li class="" id="li_75_82">
                                <a href="./set.php?mod=freeSet" id="a_75_82">
                                  <span>免费商品设置</span>
                                </a>
                              </li><li class="" id="li_75_83">
                                <a href="./set.php?mod=sms" id="a_75_83">
                                  <span>短信验证配置</span>
                                </a>
                              </li><li class="" id="li_75_84">
                                <a href="./set.php?mod=pay" id="a_75_84">
                                  <span>支付接口设置</span>
                                </a>
                              </li><li class="" id="li_75_87">
                                <a href="./set.php?mod=gonggao" id="a_75_87">
                                  <span>网站公告设置</span>
                                </a>
                              </li><li class="" id="li_75_88">
                                <a href="./set.php?mod=ems" id="a_75_88">
                                  <span>邮箱验证配置</span>
                                </a>
                              </li><li class="" id="li_75_89">
                                <a href="./set.php?mod=template" id="a_75_89">
                                  <span>首页模板设置</span>
                                </a>
                              </li><li class="" id="li_75_121">
                                <a href="./set.php?mod=viewEncode" id="a_75_121">
                                  <span>视图加密设置</span>
                                </a>
                              </li><li class="" id="li_75_90">
                                <a href="./set.php?mod=logo" id="a_75_90">
                                  <span>LOGO和背景</span>
                                </a>
                              </li><li class="" id="li_75_107">
                                <a href="./set.php?mod=api_set" id="a_75_107">
                                  <span>api对接设置</span>
                                </a>
                              </li>
                           </ul>
                        </li>
                        <li class="" id="li_91">
                            <a href="" class="auto" id="a_91">
                              <span class="pull-right text-muted">
                                <i class="fa fa-fw fa-angle-right text"></i>
                                <i class="fa fa-fw fa-angle-down text-active"></i>
                              </span>
                            <i class="fa fa-calendar"></i>
                            <span>附加功能</span>
                           </a>
                           <ul class="nav nav-sub dk"><li class="" id="li_91_117">
                                <a href="./check.php" id="a_91_117">
                                  <span>修复工具</span>
                                </a>
                              </li><li class="" id="li_91_92">
                                <a href="./set.php?mod=invite" id="a_91_92">
                                  <span>邀人推广功能</span>
                                </a>
                              </li><li class="" id="li_91_93">
                                <a href="./set.php?mod=choujiang" id="a_91_93">
                                  <span>抽奖功能设置</span>
                                </a>
                              </li><li class="" id="li_91_97">
                                <a href="./set.php?mod=qiandao" id="a_91_97">
                                  <span>签到系统设置</span>
                                </a>
                              </li><li class="" id="li_91_98">
                                <a href="./set.php?mod=dwz" id="a_91_98">
                                  <span>防洪接口设置</span>
                                </a>
                              </li><li class="" id="li_91_99">
                                <a href="./move.php" id="a_91_99">
                                  <span>旧站数据转移</span>
                                </a>
                              </li>
                           </ul>
                        </li><li class="" id="li_116">
                                    <a href="./shopstock.php" id="a_116">
                                    <i class="fa fa-bell"></i>
                                    <span>库存告急  </span>
                                  <span class="master-check-nums btn btn-warning btn-xs" id="stock-nums"></span></a>
                               <span class="span_position"></span></li><li class="hidden-folded padder m-t m-b-sm text-muted text-xs" id="100">
                                <span>其他</span>
                               </li><li class="" id="li_102">
                                    <a href="./login.php?logout" id="a_102">
                                    <i class="fa fa-power-off"></i>
                                    <span>退出后台  </span>
                                  </a>
                               </li></ul>

            </nav>
            <!-- nav 菜单结束 -->
        </div>
      </div>
    </aside>
    <script type="text/javascript">
      $(document).ready(function() {
        setTimeout(function() {
            var scroll = false;
            var navs = $("aside#aside li[class='active']");
            for (var i = 0; i < navs.length; i++) {
            //console.log($(navs[i]));
                var navId = $(navs[i]).attr("id");
                if (i == navs.length - 1) {
                    try {
                            var offset = $(navs[i]).offset();
                            if (offset.top > $(window).height() - 150) {
                            $("#aside").animate({
                                scrollTop: $(navs[i]).offset().top - 400
                            }, 500);
                            }
                            scroll = true;
                    } catch (e) {
                            //如果scrollTop方法没效果，则用click方法
                            scroll = false;
                            $("a#navIndex").attr('href', '#' + navId);
                            $("a#navIndex")[0].click();
                    }
                }
            }
        }, 100);
      });
    </script>
    <div id="content" class="app-content" role="main">
      <div class="app-content-body ">
        <div class="bg-light lter b-b wrapper-sm ng-scope">
          <ul class="breadcrumb" style="padding: 0;margin: 0;">
            <li><i class="fa fa-home"></i><a href="/">前台首页</a></li>
            <li><a href="./">管理中心</a></li>
            <li><?php echo $title ?></li>
          </ul>
        </div>

      <?php endif;?>

      <?php
if (false !== ($ver = getIeVersion())) {
    if (floatval($ver) < 10) {
        showmsg("当前浏览器环境是IE兼容模式且版本过低，请切换到极速模式再访问", 3);
    }
}
?>