<?php
if (!defined('IN_CRONLITE')) {
    exit();
}
$m = isset($_GET['m']) ? input('get.m') : null;
if ($m == 'login') {
    $user = input('post.user', 1);
    $pwd  = input('post.pwd', 1);
    $row  = $DB->get_row("SELECT * FROM `pre_site` WHERE user= ? limit 1", [$user]);
    if ($row && $row['pwd'] === $pwd) {
        if ($row['status'] == 0 && $row['user'] == $user) {
            @header('Content-Type: text/html; charset=UTF-8');
            $result = array('code' => -1, "msg" => "当前分站已关闭，无法登陆！<br>关闭原因：" . ($row['closure'] != '' ? $row['closure'] : '站点运行异常临时封禁处理') . "<br>如有疑问，请联系站长QQ" . $conf['zzqq'] . "处理", "row" => $row);
            setcookie("<?php echo $cdnserver?>user_token", "", time() - 604800, '/');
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
                        $logrow = $DB->get_row("select * from cmy_codelog where `tel`= ? and `code`= ? order by id desc limit 1", array($row['tel'], $telcode));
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

        $session = md5($user . $pwd . $password_hash);
        $token   = authcode($row['zid'] . "\t" . $session, 'ENCODE', SYS_KEY);
        setcookie("user_token", $token, time() + 604800, '/');
        $DB->query("UPDATE `pre_site` set `loginIp`= ? where zid= ? limit 1", array($clientip, $row['zid']));
        fzlog_result($row['zid'], '分站登录', '用户名：' . $user . '；登录IP：' . $clientip, '分站登录成功', 1);
        @header('Content-Type: text/html; charset=UTF-8');
        exit('{"code":0,"msg":"succ"}');
    } else {
        @header('Content-Type: text/html; charset=UTF-8');
        fzlog_result($siterow['zid'] ? $siterow['zid'] : 1, '分站登录', '用户名：' . $user . '；登录IP：' . $clientip, '用户名或密码不正确！', 0);
        exit('{"code":-1,"msg":"用户名或密码不正确！"}');
    }
} elseif ($m == 'sendCode') {
    $user = input('post.user', 1);
    if (empty($user)) {
        $result = array('code' => -1, 'msg' => '请先填写好登录账号再操作！');
    } else {
        $row = $DB->get_row("SELECT * FROM cmy_site WHERE user= ? limit 1", [$user]);
        if ($row) {
            $tel    = daddslashes($row['tel']);
            $result = sendCode($tel, 4);
        } else {
            $result = array('code' => -1, 'msg' => '该账号不存在，请确认后再试！');
        }
    }
    exit(json_encode($result));
} elseif ($m == 'logout') {
    setcookie("user_token", "", time() - 604800, '/');
    @header('Content-Type: text/html; charset=UTF-8');
    exit("<script language='javascript'>alert('安全提醒！您已成功注销本次登陆！');window.location.href='" . $weburl . "';</script>");
}

if (isset($_GET['goto']) || isset($_GET['back'])) {
    $goto = isset($_GET['goto']) ? $_GET['goto'] : $_GET['back'];
} elseif (isset($_SERVER['HTTP_REFERER'])) {
    $goto = $_SERVER['HTTP_REFERER'];
}

$title  = '用户登录';
$weburl = str_ireplace('user/', '', $weburl);
?>
<!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width,initial-scale=1" name="viewport"/>
        <link href="../favicon.ico" rel="icon" type="image/x-icon"/>
        <title>
            <?php echo $conf['sitename'] ?> - <?php echo $title ?>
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
                        <?php echo $title ?> - <?php echo $conf['sitename'] ?>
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
                            <i class="icon icon-clear pwd-clear" style="display: none;">
                            </i>
                            <span class="checkbtn J_ping" report-eventid="MLoginRegister_Plaintext">
                            </span>
                            <span class="J_ping text-btn" report-eventid="MLoginRegister_FindPassword">
                                <a href="<?php echo $cdnserver ?>user/findpwd.php">忘记密码</a>
                            </span>
                        </input>
                    </p>
                    <p class="input-container" id="mobileCode" style="display: none;">
                        <input autocomplete="off" class="acc-input J_ping authcode" id="telcode" placeholder="请输入收到的验证码" report-eventid="MLoginRegister_VerificationInput" type="tel">
                            <i class="icon icon-clear mobile-clear" style="display: none;">
                            </i>
                            <button class="getMsg-btn text-btn J_ping timer sendCode" report-eventid="MLoginRegister_SMSReceiveCode" timertext="获取验证码">
                                获取验证码
                            </button>
                        </input>
                    </p>
                </div>
                <div style="display: none;">
                    <p class="input-container">
                        <label class="area-box J_ping" report-eventid="MLoginRegister_AreaCode">
                            <span class="area_code">
                                +86
                            </span>
                            <i class="area_icon">
                            </i>
                        </label>
                        <input class="acc-input mobile J_ping" placeholder="请输入手机号" report-eventid="MLoginRegister_SMSPhoneInput" type="tel">
                            <!-- -->
                        </input>
                    </p>

                </div>
                <div class="notice">
                </div>
                <a class="btn J_ping" id="submitLogin">
                    登 录
                </a>
                <p class="quick-btn">
                    <span class="J_ping planBLogin" report-eventid="MLoginRegister_SMSVerification">
                        <a href="<?php echo $weburl; ?>">回到首页</a>
                    </span>
                    <span class="J_ping quickReg" report-eventid="MLoginRegister_PhoneRegister">
                        没有账号？<a href="./reg.php<?php echo isset($goto) ? '?goto=' . $goto : '' ?>">立即注册</a>
                    </span>
                </p>
                <div class="quick-login hide">
                    <h4 class="txt-otherLogin">
                        其他登录方式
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
    window.goto = '<?php echo isset($goto) && $goto ? $goto : '../?act=my'; ?>';
    window.chenmObj = {
        login: function() {
            var username = $("#username").val();
            var pwd = $("#pwd").val();
            var telcode = $("#telcode").val();
            if ("" == username) {
                layer.msg("登录用户名不能为空！");
                return false;
            } else if ("" == pwd) {
                layer.msg("登录密码不能为空！");
                return false;
            }
            var ii = layer.load(2, {
                shade: [0.1, '#fff']
            });
            $.ajax({
                type: "POST",
                url: "?m=login",
                dataType: "json",
                data: {
                    user: username,
                    pwd: pwd,
                    telcode:telcode
                },
                success: function(data) {
                    layer.close(ii);
                    if (data.code == 0) {
                        layer.msg('登录成功，正在跳转', function() {
                            window.location.href = goto;
                        });
                    }
                    else if (data.code == -2) {
                        $("#mobileCode").show();
                    }
                    else {
                        layer.alert(data.msg);
                    }
                },
                error: function(data) {
                    layer.close(ii);
                    layer.msg("出现错误，联系网站客服处理！" + data);
                    return false;
                }
            });
        },
        switch: function() {
            var $pwd = $("#pwd");
            var $checkbtn = $(".checkbtn");
            if ($pwd.attr('type') == 'text') {
                $pwd.attr('type', 'password');
                $checkbtn.removeClass('off-pwd');
            } else {
                $pwd.attr('type', 'text');
                $checkbtn.addClass('off-pwd');
            }
        },
        sendCode:function(){
            var username = $("#username").val();
            var ii = layer.load(2, {
                shade: [0.1, '#fff'],
                content:'发送验证码中..'
            });
            $.ajax({
                type: "POST",
                url: "?m=sendCode",
                dataType: "json",
                data: {
                    user: username,
                },
                success: function(data) {
                    if (data.code == 0) {
                        layer.msg('验证码发送成功~', {time: 1000});
                    }
                    else {
                        layer.alert(data.msg);
                    }
                },
                error: function(data) {
                    layer.msg("出现错误，联系网站客服处理！" + data);
                    return false;
                }
            });
        }
    };
    $(".sendCode").on('click', function() {
        chenmObj.sendCode();
    });
    $(".checkbtn").on('click', function() {
        chenmObj.switch();
    });
    $("#submitLogin").on('click', function() {
        chenmObj.login();
    });
    </script>
</html>
