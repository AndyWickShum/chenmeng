<?php
/**
 * 登录
 **/
$is_defend = true;
include "../includes/common.php";
$act = isset($_GET['act']) ? daddslashes($_GET['act']) : null;
if ($act == 'login') {
    $user = input('post.user', 1);
    $pwd  = input('post.pwd', 1);
    $row  = $DB->get_row("SELECT * FROM pre_site WHERE user= ? limit 1", array($user));
    if ($row && $user === $row['user'] && checkPwd($pwd, $row['pwd'], $row['salt'])) {
        if ($row['status'] == 0 && $row['user'] == $user) {
            @header('Content-Type: text/html; charset=UTF-8');
            $result = array('code' => -1, "msg" => "当前分站已关闭，无法登陆！<br>关闭原因：" . ($row['closure'] != '' ? $row['closure'] : '站点运行异常临时封禁处理') . "<br>如有疑问，请联系站长QQ" . $conf['zzqq'] . "处理", "row" => $row);
            setcookie("user_token", "", time() - 604800, '/');
            exit(json_encode($result));
        } elseif ($conf['cloud_open'] == 1 && $conf['fenzhan_tel'] == 1) {
            if (checkMessage('yidilogin') && $row['tel'] != "" && $row['loginIp'] != "" && $row['loginIp'] != $clientip) {
                $telcode = daddslashes($_POST['telcode']);
                $userid  = md5($cookiesid . ' 11111111' . $telcode);
                if (empty($telcode)) {
                    $result = array('code' => -2, 'msg' => '验证码不能为空！');
                } elseif ($_SESSION['code_userid'] != $userid) {
                    $result = array('code' => -2, 'msg' => '异地登录，请先发送验证码！');
                } else {
                    if ($_SESSION['code_userid'] != $userid) {
                        $result = array('code' => -1, 'msg' => '验证码错误或已过期！', 'data' => null);
                    } else {
                        $logrow = $DB->get_row("select * from pre_codelog where `tel`= ? and `code`= ? order by id desc limit 1", array($row['tel'], $telcode));
                        if (!$logrow) {
                            $result = array('code' => -1, 'msg' => '该验证码不正确！');
                        } else {
                            if ($logrow['status'] == 1) {
                                $result = array('code' => -1, 'msg' => '该验证码已失效，请重新发送！');
                            } elseif ((time() - strtotime($logrow['addtime'])) > (10 * 60)) {
                                $result = array('code' => -1, 'msg' => '该验证码已过期！');
                            } else {
                                $DB->query("update `pre_codelog` set `status`='1' where id= ? limit 1", array($logrow['id']));
                            }
                            unset($_SESSION['code_userid']);
                        }

                    }
                }

                if (isset($result) && is_array($result)) {
                    exit(json_encode($result));
                }
            }
        }

        if (\core\Template::isNeedCodeCaptcha('login')) {
            if ($conf['captcha_open'] == 1 && $conf['captcha_id'] && $conf['captcha_key']) {
                captchaCheck('login');
            } else {
                if ($conf['captcha_open'] == 2) {
                    $code = isset($_POST['code']) ? input('post.code', 1) : input('get.code', 1);
                    if (!$code || !captcha_check($code)) {
                        exit('{"code":3,"msg":"验证码错误"}');
                    }
                }
            }
        }

        // if ($row['power']>0 && $_SERVER['HTTP_HOST']!=$row['siteurl'] && $_SERVER['HTTP_HOST']!=$row['siteurl2']) {
        //     $result = array('code' => 1,"msg" => "网址不匹配","siteurl" => $row['siteurl']);
        //     exit(json_encode($result));
        // }
        $session = md5($user . getEncodePwd($pwd, $row['salt'], $row['pwd']) . $password_hash);
        $token   = authcode($row['zid'] . "\t" . $session, 'ENCODE', SYS_KEY);
        setcookie("user_token", $token, time() + 604800, '/');
        $DB->query("update `pre_site` set `loginIp`= ? where zid= ? limit 1", array($clientip, $row['zid']));
        fzlog_result($row['zid'], '分站登录', '用户名：' . $user . '；登录IP：' . $clientip, '分站登录成功', 1);
        @header('Content-Type: text/html; charset=UTF-8');
        exit('{"code":0,"msg":"succ"}');
    } else {
        @header('Content-Type: text/html; charset=UTF-8');
        fzlog_result($siterow['zid'] ? $siterow['zid'] : 1, '分站登录', '用户名：' . $user . '；登录IP：' . $clientip, '用户名或密码不正确！', 0);
        exit('{"code":-1,"msg":"用户名或密码不正确！"}');
    }

} elseif ($act == 'sendCode') {
    $user = strip_tags(daddslashes($_POST['user']));
    if (empty($user)) {
        $result = array('code' => -1, 'msg' => '请先填写登录账号再操作！');
        exit(json_encode($result));
    }
    $row = $DB->get_row("SELECT * FROM pre_site WHERE user= ? limit 1", array($user));
    if ($row) {
        $tel    = daddslashes($row['tel']);
        $result = sendCode($tel, 4);
    } else {
        $result = array('code' => -1, 'msg' => '该账号不存在！');
    }
    exit(json_encode($result));
} elseif (isset($_GET['logout'])) {
    setcookie("user_token", "", time() - 604800, '/');
    exit("<script language='javascript'>window.location.href='./login.php?goto=" . $goto . "';</script>");
} elseif ($isLogin2 == 1) {
    exit("<script language='javascript'>window.location.href='./';</script>");
}

if ($conf['template_layout_off'] == 0 && false != ($path = \core\Template::checkUserTpl('login'))) {
    include_once $path;
    die;
}

$weburl = str_ireplace('user/', '', $weburl);
if (isset($_GET['back'])) {
    $goto = preg_match('/http/', $_GET['back']) ? $_GET['back'] : $weburl . '?' . ltrim($_GET['back'], '?');
} elseif (isset($_GET['goto'])) {
    $goto = preg_match('/http/', $_GET['goto']) ? $_GET['goto'] : $weburl . '?' . ltrim($_GET['goto'], '?');
} else {
    $goto = isset($_SERVER["HTTP_REFERER"]) && $_SERVER["HTTP_REFERER"] ? $_SERVER["HTTP_REFERER"] : '';
}

$title = '用户登录';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?php echo $title ?>-<?php echo $conf['sitename'] ?></title>
  <meta name="description" content="<?php echo $conf['sitename'] ?>,用户登录">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <link crossorigin="anonymous" href="<?php echo $cdnpublic ?>animate.css/3.7.2/animate.min.css" rel="stylesheet">
  <link href="<?php echo $cdnpublic ?>twitter-bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="<?php echo $cdnpublic ?>font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet"/>
  <link rel="stylesheet" media="screen" href="../assets/login/css/style.css?v=<?php echo VERSION; ?>">
  <link rel="stylesheet" type="text/css" href="../assets/login/css/reset.css?v=<?php echo VERSION; ?>"/>
  <style type="text/css">
    #particles-js{
      padding-top: 12%;
      margin: auto;
    }
    .cmds-bg{
        position: fixed;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        top: 0;
        left: 0;
    }
    .input-sendcode{
        font-size: 14px;
        font-weight: 400;
        line-height: 0;
        color: #555;
        text-align: center;
        background-color: #eee;
        border: 1px solid #ccc;
        height: 28px;
        width: 1%;
        white-space: nowrap;
        vertical-align: middle;
        display: table-cell;
        box-sizing: content-box;
    }
    </style>
</head>
<body>
<img src="../assets/login/img/bg.jpg" alt="Full Background" class="cmds-bg" ondragstart="return false;" oncontextmenu="return false;">
<div class="col-xs-12 col-sm-10 col-md-8 col-lg-4 center-block" style="float: none;padding-top: 7%;">
<div id="particles-js">
        <div class="login">
            <div class="widget-content themed-background-flat text-center animated bounceInDown"  style="padding: 10px 0;" >
               <img  class="img-circle"src="//q4.qlogo.cn/headimg_dl?dst_uin=<?php echo $conf['kfqq']; ?>&spec=100" alt="Avatar" alt="avatar" height="60" width="60" />
            </div>
            <div class="login-top">
                用户登录
            </div>

            <div class="login-center clearfix">
                <!-- <i class="login-center-img fa fa-user"></i> -->
                <div class="login-center-icon fa fa-user fa-lg"></div>
                <div class="login-center-input">
                    <input type="text" name="user" value="" placeholder="请输入您的用户名"/>
                    <div class="login-center-input-text">登录用户名</div>
                </div>
            </div>
            <div class="login-center clearfix">
                <div class="login-center-icon fa fa-lock fa-lg"></div>
                <div class="login-center-input">
                    <input type="password" name="pwd" value="" placeholder="请输入您的密码"/>
                    <div class="login-center-input-text">登录密码</div>
                </div>
            </div>
            <?php if (\core\Template::isNeedCodeCaptcha('login')) {?>
                <?php if ($conf['captcha_open'] > 0) {?>
                    <?php if ($conf['captcha_open'] == 1) {?>
                    <div class="login-center clearfix">
                        <input type="hidden" name="captcha_type" value="1"/>
                        <div id="captcha" style="margin: auto;">
                            <div id="captcha_text">
                                正在加载验证码
                            </div>
                            <div id="captcha_wait">
                                <div class="loading">
                                    <div class="loading-dot"></div>
                                    <div class="loading-dot"></div>
                                    <div class="loading-dot"></div>
                                    <div class="loading-dot"></div>
                                </div>
                            </div>
                        </div>
                        <div id="captchaform"></div>
                    </div>
                    <?php } else {?>
                    <div class="login-center clearfix" id="codeform">
                        <div class="login-center-icon fa fa-check-square fa-lg"></div>
                        <div class="login-center-input">
                            <div class="col-xs-7" style="padding:0">
                            <input type="text" name="code" value="" placeholder="请输入验证码"/>
                            </div>
                            <div class="col-xs-5" style=" padding: 0;">
                                <img id="codeimg" src="./code.php?r=<?php echo time(); ?>" height="43" onclick="this.src='./code.php?r='+Math.random();" title="点击更换验证码">
                            </div>
                        </div>
                    </div><br/>
                    <?php }?>
                <?php }?>
            <?php }?>
            <div class="login-center clearfix" id="display_code" style="display: none;">
                <div class="login-center-icon fa fa-check-square fa-lg"></div>
                <div class="login-center-input">
                    <div class="col-xs-7" style="padding:0">
                    <input type="text" id="telcode" value="" placeholder="请输入短信验证码"/>
                    </div>
                    <div class="col-xs-5" style=" padding: 0;">
                        <span id="sendCode" class="input-sendcode">发送验证码</span>
                    </div>
                </div>
            </div>
            <div class="login-btn animated bounceInUp">
                <a onclick="login()">登录</a>
            </div>
            <div class="login-btn-bottom">
                <a href="findpwd.php" class="btn btn-success animated bounceInLeft btn-rounded"><i class="fa fa-unlock"></i>&nbsp;找回密码</a>
                <a href="reg.php" class="btn btn-danger animated bounceInRight btn-rounded" style="float:right;"><i class="fa fa-user-plus"></i>&nbsp;代理注册</a>
            </div>
            <?php
//加载插件代码
\core\Plugin::load('login_bottom');
?>

        </div>
        <div class="sk-rotating-plane"></div>
</div>

<!-- scripts -->
<script src="<?php echo $cdnpublic ?>jquery/3.1.1/jquery.min.js"></script>
<script src="../assets/login/js/particles.min.js"></script>
<!-- <script src="../assets/login/js/app.js"></script> -->
<script src="<?php echo $cdnpublic ?>layer/3.4.0/layer.js<?php echo $jsver ?>"></script>
<script type="text/javascript">
var goto = '<?php echo $goto ? $goto : './index.php'; ?>';
var handlerEmbed = function(captchaObj) {
    captchaObj.appendTo('#captcha');
    captchaObj.onReady(function() {
        $('#captcha_text').hide();
        $("#captcha_wait").hide();
    }).onSuccess(function() {
        var result = captchaObj.getValidate();
        if (!result) {
            return alert('请完成验证');
        }
        $("#captchaform").html('<input type="hidden" name="geetest_challenge" value="' + result.geetest_challenge + '" /><input type="hidden" name="geetest_validate" value="' + result.geetest_validate + '" /><input type="hidden" name="geetest_seccode" value="' + result.geetest_seccode + '" />');
    });
};

function intGeetest() {
    $.getScript("//static.geetest.com/static/tools/gt.js", function(res, status){
        if (status=='success') {
            console.log('geetest is loading ok！');
            $.ajax({
                url: "../ajax.php?act=captcha&t=" + (new Date()).getTime(),
                type: "get",
                dataType: "json",
                success: function(data) {
                    $('#captcha_wait').show();
                    initGeetest({
                        gt: data.gt,
                        challenge: data.challenge,
                        new_captcha: data.new_captcha,
                        product: "popup",
                        width: "100%",
                        offline: !data.success
                    }, handlerEmbed);
                }
            });
        }
        else{
            console.log('getScript.res', res)
            layer.msg("极致验证依赖加载失败，请刷新再试或联系站长处理");

            return false;
        }
    });
}

function login() {
    var user = $("input[name=user]").val();
    var pwd = $("input[name=pwd]").val();
    var telcode = $("#telcode").val();
    if (user == '' || pwd == '') {
        layer.alert("请确保登录账号密码不能为空");
        return false;
    }
    var adddata = {};
    if ($("#captcha").length > 0) {
        var geetest_challenge = $("input[name='geetest_challenge']").val();
        var geetest_validate = $("input[name='geetest_validate']").val();
        var geetest_seccode = $("input[name='geetest_seccode']").val();
        if (geetest_challenge == undefined) {
            intGeetest();
            return layer.alert('请先完成滑动验证！');
        }
        adddata = {
            geetest_challenge: geetest_challenge,
            geetest_validate: geetest_validate,
            geetest_seccode: geetest_seccode
        };
    }
    else{
        if ($("#vcodeform").length > 0) $("#vcodeform").show();
        if ($("#codeform").length > 0) $("#codeform").show();
        if ($("input[name='code']").length > 0) {
            adddata = {
                code: $("input[name='code']").val()
            };
            if (!adddata.code) {
                layer.alert('验证码不能为空！');
                return false;
            }
        }
    }
    var ii = layer.load(2, {
        shade: [0.1, '#fff']
    });
    $.ajax({
        type: "POST",
        url: "?act=login",
        dataType: "json",
        data: Object.assign({
            user: user,
            pwd: pwd,
            telcode: telcode
        }, adddata),
        success: function(data) {
            layer.close(ii);
            if (data.code == 0) {
                layer.msg('登录成功！正在进入后台..');
                setTimeout(function() {
                    window.location.href = goto;
                }, 800);
            } else if (data.code == 1) {
                window.location.href = 'http://' + data.siteurl + '/user/login.php';
            } else if (data.code == -2) {
                layer.alert(data.msg);
                $("#display_code").show();
            }else if (data.code == 3) {
                layer.msg(data.msg);
                if ($("img#codeimg").length > 0) {
                    $("img#codeimg").click();
                }
            } else {
                layer.alert(data.msg);
            }
        },
        error: function(e, r, d) {
            layer.close(ii);
            layer.alert('服务器错误，请稍后再试试，' + d + '！<br>多次出现请联系客服<?php echo $conf['
                zzqq '] ?>处理');
        }
    });
}
$("#sendCode").click(function() {
    var user = $("input[name=user]").val();
    var ii = layer.load(2, {
        shade: [0.1, "#fff"]
    });
    $.ajax({
        type: "POST",
        url: "?act=sendCode&type=4",
        data: 'user=' + user,
        dataType: "json",
        success: function(data) {
            layer.close(ii);
            if (data.code == 0) {
                $("#sendCode").html("已发送");
                $("#display_vcode").hide();
                setTimeout(function() {
                    $("#sendCode").html("发送验证码");
                }, 1500);
                layer.msg(data.msg);
            } else {
                layer.alert(data.msg);
            }
        }
    });
});
window.onload = function() {
    if ($("#captcha").length > 0) {
        intGeetest();
    }
};
</script>
</body>
</html>