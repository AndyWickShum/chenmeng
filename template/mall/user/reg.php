<?php
if (!defined('IN_CRONLITE')) {
    exit();
}
if ($isLogin2 == 1) {
    if (stripos($weburl, 'user/')) {
        @header("Loaction: " . $weburl . "index.php");
    } else {
        @header("Loaction: " . $weburl . "user/index.php");
    }
}

$addsalt_js = addsalt_create();
?>
<!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width,initial-scale=1" name="viewport"/>
        <link href="/favicon.ico" rel="icon" type="image/x-icon"/>
        <title>
            在线注册 - <?php echo $conf['sitename'] ?>
        </title>
        <link rel="stylesheet" href="<?php echo $cdnserver ?>assets/template/mall/css/login.css?<?php echo VERSION ?>">
        <script src="<?php echo $cdnpublic ?>jquery/1.12.4/jquery.min.js"></script>
    </head>
    <body id="login">
        <div id="app">
            <div class="page">
                <div data-v-ac2576ae="" id="header">
                    <span class="icon icon-goback" data-v-ac2576ae="">
                    </span>
                    <span class="text-header" data-v-ac2576ae="">
                        在线注册 - <?php echo $conf['sitename'] ?>
                    </span>
                </div>
                <!-- -->
                <div>
                    <p class="input-container">
                        <input class="acc-input username J_ping" id="username" placeholder="注册用户名/邮箱" type="text">
                            <i class="icon icon-clear" style="display: none;">
                            </i>
                        </input>
                    </p>
                    <p class="input-container">
                        <input class="acc-input pwd J_ping" id="pwd" placeholder="请输入登录密码" style="padding-right: 1.8rem;" type="password">
                        </input>
                    </p>
                    <p class="input-container">
                        <input class="acc-input qq J_ping" id="qq" placeholder="联系QQ" type="text">
                        </input>
                    </p>
                </div>
                <div id="captchaContent"></div>
                <div id="captchaform"></div>
                <div id="vcodeform">
                    <p class="input-container">
                        <input class="acc-input J_ping authcode" id="code" placeholder="请输入验证码" report-eventid="MLoginRegister_VerificationInput" type="text">
                            <img id="codeimg" class="getMsg-img J_ping timer" src="/user/code.php?r=<?php echo time(); ?>" height="43" onclick="this.src='/user/code.php?r='+Math.random();" title="点击更换验证码">
                        </input>
                    </p>
                </div>
                <div class="notice">
                </div>
                <a class="btn J_ping" id="submitReg">
                    立即注册
                </a>
                <p class="quick-btn">
                    <span class="J_ping planBLogin" report-eventid="MLoginRegister_SMSVerification">
                        <a href="<?php echo str_ireplace('user/', '', $weburl); ?>">回到首页</a>
                    </span>
                    <span class="J_ping quickReg" report-eventid="MLoginRegister_PhoneRegister">
                        已有账号？<a href="./login.php">立即登录</a>
                    </span>
                </p>
                <div class="quick-login hide">
                    <h4 class="txt-otherLogin">
                        其他注册方式
                    </h4>
                    <p class="quick-type">
                        <a class="J_ping quick-qq txt-qq icon-mlogin icon-qq" report-eventid="MLoginRegister_QQLogin">
                            QQ
                        </a>
                        <a class="J_ping quick-wx txt-wechat icon-mlogin icon-wx" report-eventid="MLoginRegister_WxLogin">
                            微信
                        </a>
                        <!-- -->
                        <!-- -->
                    </p>
                </div>
            </div>
        </div>
    </body>
    <script src="<?php echo $cdnpublic ?>jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
    <script src="<?php echo $cdnpublic ?>layer/3.4.0/layer.js"></script>
    <script type="text/javascript">
    var hashsalt=<?php echo $addsalt_js ?>;
    var captcha_open = <?php echo $conf['zz_captcha_open'] == 1 && $conf['zz_captcha_id'] && $conf['zz_captcha_open_reg'] == 1 ? 'true' : 'false' ?>;
    var lay;
    var handlerEmbed = function(captchaObj) {
        captchaObj.appendTo('#captcha');
        captchaObj.onReady(function() {
            $("#captcha_wait").hide();
        }).onSuccess(function() {
            var result = captchaObj.getValidate();
            if (!result) {
                return alert('请完成验证');
            }
            layer.close(lay);
            $("#captchaform").html('<input type="hidden" name="geetest_challenge" value="' + result.geetest_challenge + '" /><input type="hidden" name="geetest_validate" value="' + result.geetest_validate + '" /><input type="hidden" name="geetest_seccode" value="' + result.geetest_seccode + '" />');
            if ($("input[name='user']").val() != "") {
                $("#submit_reg").click();
            }
        });
    };
    var chenmObj = {
        reg: function() {
            var user = $("#username").val();
            var pwd = $("#pwd").val();
            var qq = $("#qq").val();
            if (qq == '' || user == '' || pwd == '') {
                layer.alert('请确保每项不能为空！');
                return false;
            }
            if (qq.length < 5) {
                layer.alert('QQ格式不正确！');
                return false;
            } else if (user.length < 3) {
                layer.alert('用户名太短');
                return false;
            } else if (user.length > 20) {
                layer.alert('用户名太长');
                return false;
            } else if (pwd.length < 6) {
                layer.alert('密码不能低于6位');
                return false;
            } else if (pwd.length > 30) {
                layer.alert('密码太长');
                return false;
            }
            var data = {
                user: user,
                pwd: pwd,
                qq: qq,
                hashsalt: hashsalt
            };
            var adddata = {};
            if (typeof(captcha_open) != "undefined" && captcha_open == true) {
                var geetest_challenge = $("input[name='geetest_challenge']").val();
                if (geetest_challenge == undefined) {
                    layer.msg('请先完成滑动验证！');
                    captchaLoad();
                    return false;
                }
                var geetest_validate = $("input[name='geetest_validate']").val();
                var geetest_seccode = $("input[name='geetest_seccode']").val();
                var adddata = {
                    geetest_challenge: geetest_challenge,
                    geetest_validate: geetest_validate,
                    geetest_seccode: geetest_seccode
                };
            } else {
                $("#vcodeform").show();
                var code = $("#code").val();
                if (code == '') {
                    layer.alert('验证码不能为空！');
                    return false;
                }
                var adddata = {
                    code: code
                };
            }
            var ii = layer.load(2, {
                shade: [0.1, '#fff']
            });
            $.ajax({
                type: "POST",
                url: "./ajax.php?act=reguser",
                dataType: "json",
                data: Object.assign(data, adddata),
                success: function(data) {
                    layer.close(ii);
                    if (data.code == 1) {
                        layer.msg('注册成功，正在跳转', function() {
                            window.location.href = '../?act=my';
                        });
                    }
                    else {
                        layer.alert(data.msg);
                    }
                },
                error: function(data) {
                    layer.close(ii);
                    layer.msg("出现错误注册失败，联系网站客服处理！" + data);
                    return false;
                }
            });
        },
        captchaLoad:function () {
            $.getScript("//static.geetest.com/static/tools/gt.js");
            $.ajax({
                url: "../ajax.php?act=captcha&t=" + (new Date()).getTime(),
                type: "get",
                dataType: "json",
                success: function(data) {
                    $('#captchaContent').html('<div class="form-group"><div id="captcha"><div id="captcha_text">正在加载验证码</div><div id="captcha_wait"><div class="loading"><div class="loading-dot"></div><div class="loading-dot"></div><div class="loading-dot"></div><div class="loading-dot"></div></div></div></div></div>');
                    $("#vcodeform").hide();
                    $('#captcha_text').hide();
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
    };
    $("#submitReg").on('click', function() {
        chenmObj.reg();
    });

    if (typeof(captcha_open) != "undefined" && captcha_open == true) {
        chenmObj.captchaLoad();
    }
    </script>
</html>
