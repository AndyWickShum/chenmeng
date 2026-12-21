<?php
error_reporting(0);
session_start();
@header('Content-Type: text/html; charset=UTF-8');
$do = isset($_GET['do']) ? $_GET['do'] : '0';
if (file_exists('install.lock')) {
    $installed = true;
    $do        = '0';
}

function checkfunc($f, $m = false)
{
    if (function_exists($f)) {
        return '<font color="green">可用</font>';
    } else {
        if ($m == false) {
            return '<font color="black">不支持</font>';
        } else {
            return '<font color="red">不支持</font>';
        }
    }
}

function checkclass($f, $m = false)
{
    if (class_exists($f)) {
        return '<font color="green">可用</font>';
    } else {
        if ($m == false) {
            return '<font color="black">不支持</font>';
        } else {
            return '<font color="red">不支持</font>';
        }
    }
}

function clearpack()
{
    $array = glob('../cmy_release_*');
    foreach ($array as $dir) {
        unlink($dir);
    }
    $array = glob('../cmy_update_*');
    foreach ($array as $dir) {
        unlink($dir);
    }
}

function random($length, $numeric = 0)
{
    $seed = base_convert(md5(microtime() . $_SERVER['DOCUMENT_ROOT']), 16, $numeric ? 10 : 35);
    $seed = $numeric ? (str_replace('0', '', $seed) . '012340567890') : ($seed . 'zZ' . strtoupper($seed));
    $hash = '';
    $max  = strlen($seed) - 1;
    for ($i = 0; $i < $length; $i++) {
        $hash .= $seed[mt_rand(0, $max)];
    }
    return $hash;
}
?>


<html lang="zh-cn">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<meta name="viewport" content="initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0,user-scalable=no,minimal-ui">
<title>若梦云商城Plus系统</title>
<link href="//cdn.staticfile.org/twitter-bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet"/>

</head>
<body>
<nav class="navbar navbar-fixed-top navbar-default">
    <div class="container">
      <div class="navbar-header">
        <span class="navbar-brand">安装向导</span>
      </div>
    </div>
  </nav>
  <div class="container" style="padding-top:60px;">
    <div class="col-xs-12 col-sm-8 col-lg-6 center-block" style="float: none;">

<?php if ($do == '0') {
    $_SESSION['checkSession'] = 1;
    setcookie('checkCookie', 1, time() + 86400, '/');
    ?>
<div class="panel panel-primary">
    <div class="panel-heading" style="background: #15A638;">
        <h3 class="panel-title" align="center">若梦云商城Plus系统</h3>
    </div>
    <div class="panel-body">
        <p><iframe src="../readme.html?r=<?php echo time() ?>" style="width:100%;height:480px;"></iframe></p>
        <?php if ($installed) {?>
        <div class="alert alert-warning">您已经安装过，如需重新安装请删除<font color=red> install/install.lock </font>文件后再安装！</div>
        <a class="btn btn-primary btn-block btn-sm" href="/">回到网站首页</a>
        <?php } else {?>
        <p align="center"><a class="btn btn-primary" href="index.php?do=1">开始安装</a></p>
        <?php }?>
    </div>
</div>

<?php
} elseif ($do == '1') {?>
<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title" align="center">环境检查</h3>
    </div>
<div class="progress progress-striped">
  <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 10%">
    <span class="sr-only">10%</span>
  </div>
</div>
<div class="alert alert-danger">
    * 宝塔面板的用户，请务必安装Nginx服务器套装，否则无法使用！！
    * 虚拟主机的用户，如某必须配置不支持，请联系主机客服咨询解决
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th style="width:20%">函数检测</th>
            <th style="width:12%">需求</th>
            <th style="width:13%">当前</th>
            <th style="width:27%">用途</th>
            <th style="width:28%">建议</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>PHP 7.0+</td>
            <td>必须</td>
            <td><?php echo version_compare(PHP_VERSION, '7.0.0', '>') ? '<font color="green">' . PHP_VERSION . '</font>' : '<font color="red">' . PHP_VERSION . '</font>'; ?></td>
            <td>PHP版本支持</td>
            <td><?php echo version_compare(PHP_VERSION, '7.0.0', '>') ? '<font color="green">保持现状</font>' : '<font color="red">更改PHP版本到7.0及以上</font>'; ?></td>
        </tr>
        <tr>
            <td>PDO-Mysql</td>
            <td>必须</td>
            <td><?php echo checkclass('PDO', true); ?></td>
            <td>数据库环境支持</td>
            <td><?php echo class_exists('PDO') ? '<font color="green">保持现状</font>' : '<font color="red">咨询服务器主机商或安装扩展</font>'; ?></td>
        </tr>
        <tr>
            <td>curl_exec()</td>
            <td>必须</td>
            <td><?php echo checkfunc('curl_exec', true); ?></td>
            <td>抓取网页</td>
            <td><?php echo function_exists('curl_exec') ? '<font color="green">保持现状</font>' : '<font color="red">咨询服务器主机商或更换PHP版本</font>'; ?></td>
        </tr>
        <tr>
            <td>file_get_contents()</td>
            <td>必须</td>
            <td><?php echo checkfunc('file_get_contents', true); ?></td>
            <td>读取文件</td>
            <td><?php echo function_exists('file_get_contents') ? '<font color="green">保持现状</font>' : '<font color="red">更换服务器主机或尝试更换PHP版本</font>'; ?></td>
        </tr>
        <tr>
            <td>ZipArchive</td>
            <td>必须</td>
            <td><?php echo checkclass('ZipArchive', true); ?></td>
            <td>程序更新解压</td>
            <td><?php echo class_exists('ZipArchive') ? '<font color="green">保持现状</font>' : '<font color="red">更换服务器主机或安装扩展</font>'; ?></td>
        </tr>
        <tr>
            <td>Session</td>
            <td>必须</td>
            <td><?php echo $_SESSION['checkSession'] == 1 ? '<font color="green">可用</font>' : '<font color="red">不支持</font>'; ?></td>
            <td>PHP必备功能</td>
            <td><?php echo $_SESSION['checkSession'] == 1 ? '<font color="green">保持现状</font>' : '<font color="red">咨询服务器主机商或重装服务器</font>'; ?></td>
        </tr>
        <tr>
            <td>Cookie</td>
            <td>必须</td>
            <td><?php echo $_COOKIE['checkCookie'] == 1 ? '<font color="green">可用</font>' : '<font color="red">不支持</font>'; ?></td>
            <td>网站必备功能</td>
            <td><?php echo $_COOKIE['checkCookie'] == 1 ? '<font color="green">保持现状</font>' : '<font color="red">咨询服务器主机商或重建站点</font>'; ?></td>
        </tr>
    </tbody>
</table>
<p style="padding: 2px 12px;"><span><a class="btn btn-primary" href="index.php?do=0"><<上一步</a></span>
<span style="float:right"><a class="btn btn-primary" href="index.php?do=2" align="right">下一步>></a></span></p>
</div>

<?php } elseif ($do == '2') {
    ?>
<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title" align="center">数据库配置</h3>
    </div>
<div class="progress progress-striped">
  <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 30%">
    <span class="sr-only">30%</span>
  </div>
</div>
    <div class="panel-body">
    <?php
if (defined("SAE_ACCESSKEY")) {
        echo <<<HTML
检测到您使用的是SAE空间，支持一键安装，请点击 <a href="?do=3">下一步</a>
HTML;
    } else {
        echo <<<HTML
        <div class="alert hide" style="background-color: #F8F8FF;color: red;">
            注意！！如果是某彩系统转移到本系统下需要转移数据的，请在相同服务器下搭建本程序并填写跟之前站点相同的数据库账号密码
        </div>
        <form action="?do=3" class="form-sign" method="post">
        <label for="name">数据库地址:</label>
        <input type="text" class="form-control" name="db_host" value="localhost">
        <label for="name">数据库端口:</label>
        <input type="text" class="form-control" name="db_port" value="3306">
        <label for="name">数据库用户名:</label>
        <input type="text" class="form-control" name="db_user">
        <label for="name">数据库密码:</label>
        <input type="text" class="form-control" name="db_pwd">
        <label for="name">数据库名:</label>
        <input type="text" class="form-control" name="db_name">
        <label for="name">数据表前缀:</label>
        <input type="text" class="form-control" name="db_qz" value="cmy">
        <label for="name">后台入口目录:</label>
        <input type="text" class="form-control" placeholder="只支持字母数字下划线，不填写将生成随机后台地址" value="" name="db_admPath">
        <label for="name">后台登录账号:</label>
        <input type="text" class="form-control" placeholder="自定义，默认admin" value="" name="adm_user">
        <label for="name">后台登录密码:</label>
        <input type="text" class="form-control" placeholder="自定义，默认随机" value="" name="adm_pwd"><br>
        <label for="name">站长QQ:</label>
        <input type="text" class="form-control" placeholder="用于联系客服站长等" value="" name="zzqq"><br>
        <!--label for="name">数据表前缀:</label>
        <input type="text" class="form-control" name="db_qz" value="shua"-->
        <br><input type="submit" class="btn btn-primary btn-block" name="submit" value="保存配置">
        </form><br/>
        （如果已事先填写好dbconfig.php相关数据库配置，请 <a href="?do=3&jump=1">点击此处</a> 跳过这一步！）
HTML;
    }

    ?>
    </div>
</div>

<?php
} elseif ($do == '3') {
    ?>
<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title" align="center">保存数据库</h3>
    </div>
<div class="progress progress-striped">
  <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 50%">
    <span class="sr-only">50%</span>
  </div>
</div>
    <div class="panel-body">
<?php
require './db.class.php';
    $db_admPath = $_POST['db_admPath'] != "" ? trim(addslashes($_POST['db_admPath'])) : 'adm_' . random(8);
    $adm_user   = !empty($_POST['adm_user']) ? trim(addslashes($_POST['adm_user'])) : 'admin';
    $adm_pwd    = !empty($_POST['adm_pwd']) ? trim(addslashes($_POST['adm_pwd'])) : random(12);
    $zzqq       = !empty($_POST['zzqq']) ? trim(addslashes($_POST['zzqq'])) : '99999999';
    setcookie("admPath", $db_admPath, time() + 1200, '/');
    setcookie("adm_user", $adm_user, time() + 1200, '/');
    setcookie("adm_pwd", $adm_pwd, time() + 1200, '/');
    setcookie("zzqq", $zzqq, time() + 1200, '/');
    if (defined("SAE_ACCESSKEY") || $_GET['jump'] == 1) {
        include_once '../dbconfig.php';
        $db_qz = !empty($_POST['db_name']) ? $_POST['db_name'] : 'cmds';
        if (!$dbconfig['dbuser'] || !$dbconfig['dbpwd'] || !$dbconfig['dbname']) {
            echo '<div class="alert alert-danger">请先填写好数据库并保存后再安装！<hr/><a href="javascript:history.back(-1)"><< 返回上一页</a></div>';
        } else {

            if (!$con = DB::connect($dbconfig['host'], $dbconfig['dbuser'], $dbconfig['dbpwd'], $dbconfig['dbname'], $dbconfig['dbport'])) {
                if (DB::connect_errno() == 2002) {
                    echo '<div class="alert alert-warning">连接数据库失败，数据库地址填写错误！</div>';
                } elseif (DB::connect_errno() == 1045) {
                    echo '<div class="alert alert-warning">连接数据库失败，数据库用户名或密码填写错误！</div>';
                } elseif (DB::connect_errno() == 1049) {
                    echo '<div class="alert alert-warning">连接数据库失败，数据库名不存在！</div>';
                } else {
                    echo '<div class="alert alert-warning">连接数据库失败，[' . DB::connect_errno() . ']' . DB::connect_error() . '</div>';
                }

            } else {
                echo '<div class="alert alert-success">数据库配置文件保存成功！</div>';
                if (!rename(dirname(dirname(__FILE__)) . "/admuser", dirname(dirname(__FILE__)) . "/" . $db_admPath)) {
                    unset($_COOKIE['admPath']);
                    setcookie("admPath", 'admuser', time() + 86400);
                    echo '<div class="alert alert-warning">后台路径自定义失败，请安装完成后将/admuser手动修改为/' . $db_admPath . '</div>';
                }
                if (DB::query("select * from {$dbconfig['dbqz']}_config where 1") == false) {
                    echo '<p align="right"><a class="btn btn-primary btn-block" href="?do=4">创建数据表>></a></p>';
                } else {
                    echo '<div class="list-group-item list-group-item-info">系统检测到你已安装过若梦云商城Plus系统</div>
                    <div class="list-group-item">
                        <a href="?do=6" class="btn btn-block btn-info">跳过安装</a>
                    </div>
                    <div class="list-group-item">
                        <a href="?do=4" onclick="if(!confirm(\'全新安装将会清空所有数据，是否继续？\')){return false;}" class="btn btn-block btn-warning">强制全新安装</a>
                    </div>';
                }

            }
        }
    } else {
        $db_host = isset($_POST['db_host']) ? trim($_POST['db_host']) : null;
        $db_port = isset($_POST['db_port']) ? intval($_POST['db_port']) : null;
        $db_user = isset($_POST['db_user']) ? trim($_POST['db_user']) : null;
        $db_pwd  = isset($_POST['db_pwd']) ? trim($_POST['db_pwd']) : null;
        $db_name = isset($_POST['db_name']) ? trim($_POST['db_name']) : null;
        $db_qz   = !empty($_POST['db_qz']) ? trim($_POST['db_qz']) : 'cmds';

        if (!preg_match('/^([a-zA-Z0-9\-\_\.\@]{5,16})$/', $adm_user)) {
            echo '<div class="alert alert-danger">后台登录账号只支持5到16位的字母数字下划线小数点艾特符！<hr/><a href="javascript:history.back(-1)"><< 返回上一页</a></div>';
        } elseif (!preg_match('/^([a-zA-Z0-9\-\_\.\@]{6,16})$/', $adm_pwd)) {
            echo '<div class="alert alert-danger">后台登录密码只支持6到16位的字母数字下划线小数点艾特符！<hr/><a href="javascript:history.back(-1)"><< 返回上一页</a></div>';
        } elseif ($db_host == null || $db_port == null || $db_user == null || $db_pwd == null || $db_name == null || $db_qz == null) {
            echo '<div class="alert alert-danger">保存错误,请确保每项都不为空<hr/><a href="javascript:history.back(-1)"><< 返回上一页</a></div>';
        } else {
            $config = "<?php
            /*若梦云商城Plus数据库配置*/
            \$dbconfig=array(
                'dbhost' => '{$db_host}', //数据库服务器
                'dbport' => {$db_port}, //数据库端口
                'dbuser' => '{$db_user}', //数据库用户名
                'dbpwd' => '{$db_pwd}', //数据库密码
                'dbname' => '{$db_name}', //数据库名
                'dbqz' => '{$db_qz}' //数据表前缀
            );
            ?>";
            if (!$con = DB::connect($db_host, $db_user, $db_pwd, $db_name, $db_port)) {
                if (DB::connect_errno() == 2002) {
                    echo '<div class="alert alert-warning">连接数据库失败，数据库地址填写错误！</div>';
                } elseif (DB::connect_errno() == 1045) {
                    echo '<div class="alert alert-warning">连接数据库失败，数据库用户名或密码填写错误[' . DB::connect_error() . ']！</div>';
                } elseif (DB::connect_errno() == 1049) {
                    echo '<div class="alert alert-warning">连接数据库失败，数据库名不存在！</div>';
                } else {
                    echo '<div class="alert alert-warning">连接数据库失败，[' . DB::connect_errno() . ']' . DB::connect_error() . '</div>';
                }

            } elseif (file_put_contents('../dbconfig.php', $config)) {
                echo '<div class="alert alert-success">数据库配置文件保存成功！</div>';
                if (!rename(dirname(dirname(__FILE__)) . "/admuser", dirname(dirname(__FILE__)) . "/" . $db_admPath)) {
                    unset($_COOKIE['admPath']);
                    setcookie("admPath", 'admuser', time() + 86400, '/');
                    echo '<div class="alert alert-warning">后台路径自定义失败，请安装完成后将/admuser手动修改为/' . $db_admPath . '</div>';
                }
                if (DB::query("SELECT * from " . $db_qz . "_config where 1") == false) {
                    echo '<p align="right"><a class="btn btn-primary btn-block" href="?do=4">创建数据表>></a></p>';
                } else {
                    echo '<div class="list-group-item list-group-item-info">系统检测到你已安装过若梦云商城Plus系统系统</div>
                    <div class="list-group-item">
                        <a href="?do=6" class="btn btn-block btn-info">跳过安装</a>
                    </div>
                    <div class="list-group-item">
                        <a href="?do=4" onclick="if(!confirm(\'全新安装将会清空所有数据，是否继续？\')){return false;}" class="btn btn-block btn-warning">强制全新安装</a>
                    </div>';
                }

            } else {
                echo '<div class="alert alert-danger">保存失败，请确保网站根目录有写入权限<hr/><a href="javascript:history.back(-1)"><< 返回上一页</a></div>';
            }

        }
    }
    ?>
    </div>
</div>
<?php
} elseif ($do == '4') {
    ?>
<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title" align="center">创建数据表</h3>
    </div>
<div class="progress progress-striped">
  <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 70%">
    <span class="sr-only">70%</span>
  </div>
</div>
    <div class="panel-body">
<?php

    include_once '../dbconfig.php';
    $error = '';
    if (!$dbconfig['dbuser'] || !$dbconfig['dbpwd'] || !$dbconfig['dbname']) {
        echo '<div class="alert alert-danger">请先填写好数据库并保存后再安装！<hr/><a href="javascript:history.back(-1)"><< 返回上一页</a></div>';
    } else {
        require './db.class.php';
        date_default_timezone_set("PRC");
        $sql = file_get_contents("install.sql");
        $sql = preg_replace('/;[\s]+\n/', ";\n\n", $sql);
        $sql = explode(";\n", $sql);
        try {
            $cn = DB::connect($dbconfig['dbhost'], $dbconfig['dbuser'], $dbconfig['dbpwd'], $dbconfig['dbname'], $dbconfig['dbport']);
            if (!$cn) {
                $error = '连接数据库失败：' . DB::connect_error();
            } else {
                DB::query("set sql_mode = ''");
                DB::query("set names utf8mb4");
                $t = 0;
                $e = 0;

                for ($i = 0; $i < count($sql); $i++) {
                    $q = trim($sql[$i]);
                    if ($q == "") {
                        continue;
                    }

                    $q = str_replace('pre_', $dbconfig['dbqz'] . '_', $q);
                    $q = str_replace('cmy_', $dbconfig['dbqz'] . '_', $q);
                    // $q = addcslashes($q, "'");
                    if (DB::query($q)) {
                        ++$t;
                    } else {
                        ++$e;
                        $error .= DB::error() . '（' . ($i + 1) . '行）：' . $q . '<br/>';
                    }
                }
            }
            $adm_user = !empty($_COOKIE['adm_user']) ? $_COOKIE['adm_user'] : 'admin';
            $adm_pwd  = !empty($_COOKIE['adm_pwd']) ? $_COOKIE['adm_pwd'] : '123456';
            $zzqq     = !empty($_COOKIE['zzqq']) ? $_COOKIE['zzqq'] : '999999999';
            setcookie("adm_user", $adm_user, time() + 1200, '/');
            setcookie("adm_pwd", $adm_pwd, time() + 1200, '/');
            setcookie("zzqq", $zzqq, time() + 1200, '/');
            $date = date("Y-m-d");

            DB::query("REPLACE INTO `{$dbconfig['dbqz']}_config` VALUES ('adm_user', '" . $adm_user . "')");
            DB::query("REPLACE INTO `{$dbconfig['dbqz']}_config` VALUES ('adm_pwd', '" . $adm_pwd . "')");
            DB::query("INSERT INTO `{$dbconfig['dbqz']}_config` VALUES ('build', '" . $date . "')");
            DB::query("INSERT INTO `{$dbconfig['dbqz']}_config` VALUES ('cronkey', '" . rand(100000, 999999) . "')");
            DB::query("INSERT INTO `{$dbconfig['dbqz']}_config` VALUES ('syskey', '" . random(32) . "')");
            DB::query("REPLACE INTO `{$dbconfig['dbqz']}_config` VALUES ('index_jsver', '" . date("YmdHis") . "')");
            DB::query("REPLACE INTO `{$dbconfig['dbqz']}_config` VALUES ('zzqq', '" . $zzqq . "')");
            DB::query("REPLACE INTO `{$dbconfig['dbqz']}_config` VALUES ('kfqq', '" . $zzqq . "')");
        } catch (\Exception $e) {
            $error = '连接数据库失败：' . $e->getMessage();
        }
    }

    if ($e == 0 && $error == '') {
        echo '<div class="alert alert-success">安装成功！<br/>SQL成功' . $t . '句/失败' . $e . '句</div><p align="right"><a class="btn btn-block btn-primary" href="index.php?do=5">下一步>></a></p>';
    } else {
        echo '<div class="alert alert-danger">安装失败<br/>SQL成功' . $t . '句/失败' . $e . '句<br/>错误信息：' . $error . '</div><p align="right"><a class="btn btn-block btn-primary" href="index.php?do=4">点此进行重试</a></p>';
    }
    ?>
    </div>
</div>

<?php
} elseif ($do == '5') {
    ?>
<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title" align="center">安装完成</h3>
    </div>
<div class="progress progress-striped">
  <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
    <span class="sr-only">100%</span>
  </div>
</div>
    <div class="panel-body">
<?php

    @file_put_contents(dirname(__FILE__) . "/install.lock", '安装锁');
    $admPath  = isset($_COOKIE['admPath']) && $_COOKIE['admPath'] ? $_COOKIE['admPath'] : 'admuser';
    $adm_user = !empty($_COOKIE['adm_user']) ? $_COOKIE['adm_user'] : 'admin';
    $adm_pwd  = !empty($_COOKIE['adm_pwd']) ? $_COOKIE['adm_pwd'] : '123456';
    clearpack();
    echo '<div class="alert alert-info"><font color="green">恭喜，安装完成！</font><br/><font color="red">请收藏并牢记以下网站信息！</font><br/><br/>网站首页：<a href="//' . $_SERVER['HTTP_HOST'] . '/">http://' . $_SERVER['HTTP_HOST'] . '/</a><br>后台入口：<a href="//' . $_SERVER['HTTP_HOST'] . '/' . $admPath . '/login.php">http://' . $_SERVER['HTTP_HOST'] . '/' . $admPath . '/login.php</a><br/>管理员账号：' . $adm_user . '<br/>管理员密码：' . $adm_pwd . '<br/><hr/>更多设置选项请登录后台管理进行修改。<br/><font color="#FF0033">如果你的空间不支持本地文件读写，请自行在install/ 目录建立 install.lock 文件！</font></div>';
    ?>
    </div>
</div>

<?php
} elseif ($do == '6') {
    ?>
<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title" align="center">安装完成</h3>
    </div>
<div class="progress progress-striped">
  <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
    <span class="sr-only">100%</span>
  </div>
</div>
    <div class="panel-body">
<?php

    include_once '../dbconfig.php';
    @file_put_contents(dirname(__FILE__) . "/install.lock", '安装锁');
    $admPath  = isset($_COOKIE['admPath']) && $_COOKIE['admPath'] != "" ? $_COOKIE['admPath'] : 'admuser';
    $adm_user = !empty($_COOKIE['adm_user']) ? $_COOKIE['adm_user'] : 'admin';
    $adm_pwd  = !empty($_COOKIE['adm_pwd']) ? $_COOKIE['adm_pwd'] : '123456';
    $zzqq     = !empty($_COOKIE['zzqq']) ? $_COOKIE['zzqq'] : '999999999';
    $cn       = DB::connect($dbconfig['dbhost'], $dbconfig['dbuser'], $dbconfig['dbpwd'], $dbconfig['dbname'], $dbconfig['dbport']);
    if ($cn) {
        DB::query("REPLACE INTO `{$dbconfig['dbqz']}_config` VALUES ('adm_user', '" . $adm_user . "')");
        DB::query("REPLACE INTO `{$dbconfig['dbqz']}_config` VALUES ('adm_pwd', '" . $adm_pwd . "')");
        DB::query("REPLACE INTO `{$dbconfig['dbqz']}_config` VALUES ('zzqq', '" . $zzqq . "')");
        DB::query("REPLACE INTO `{$dbconfig['dbqz']}_config` VALUES ('kfqq', '" . $zzqq . "')");
    }
    clearpack();
    echo '<div class="alert alert-info"><font color="green">恭喜，安装完成！</font><br/><font color="red">请收藏并牢记以下网站信息！</font><br/><br/>网站首页：<a href="//' . $_SERVER['HTTP_HOST'] . '/">http://' . $_SERVER['HTTP_HOST'] . '/</a><br>后台入口：<a href="//' . $_SERVER['HTTP_HOST'] . '/' . $admPath . '/login.php">http://' . $_SERVER['HTTP_HOST'] . '/' . $admPath . '/login.php</a><br/>管理员账号：' . $adm_user . '<br/>管理员密码：' . $adm_pwd . '<br/><hr/>更多设置选项请登录后台管理进行修改。<br/><font color="#FF0033">如果你的空间不支持本地文件读写，请自行在install/ 目录建立 install.lock 文件！</font></div>';
    ?>
    </div>
</div>

<?php
}?>

</div>
</body>
</html>