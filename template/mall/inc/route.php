<?php
if (!defined('IN_CRONLITE')) {
    exit();
}
// 商城模板简单路由处理
// BY 若梦

$act = isset($_GET['act']) ? input('get.act') : null;
$m   = isset($_GET['m']) ? input('get.m') : null;
if ($m == 'logout') {
    setcookie("user_token", "", time() - 604800, '/');
    @header('Content-Type: text/html; charset=UTF-8');
    exit("<script language='javascript'>alert('安全提醒！您已成功注销本次登陆！');window.location.href='" . $weburl . "';</script>");
}

function checkMenuInActive($type)
{
    $act = isset($_GET['act']) ? input('get.act') : null;
    if ($type == 'index') {
        return $act == '' || $act == 'index' || $act == 'detail' || $act == 'classList' ? 'on' : '';
    }
    return $act == $type ? 'on' : '';
}

if (!function_exists('getCateUrl')) {
    function getCateUrl($cid)
    {
        global $conf, $weburl;
        if ($conf['template_mall_static'] == 1) {
            return $weburl . 'classList/' . $cid . '.html';
        } else {
            return '?act=classList&cid=' . $cid;
        }
    }
}
if (!function_exists('getCateImgSize')) {
    function getCateImgSize()
    {
        global $conf;
        if (!checkmobile()) {
            $value = $conf['template_mall_class_size_pc'];
        } else {
            $value = $conf['template_mall_class_size'];
        }
        if ($value == 1) {
            return '50';
        } elseif ($value == 2) {
            return '40';
        } elseif ($value == 3) {
            return '70';
        } elseif ($value == 3) {
            return '80';
        } elseif ($value == 4) {
            return '90';
        } elseif ($value == 5) {
            return '100';
        } elseif ($value == 6) {
            return '30';
        } else {
            return '60';
        }
    }
}

function getDetailUrl($tid)
{
    global $conf, $weburl;
    if ($conf['template_mall_static'] == 1) {
        return $weburl . 'detail/' . $tid . '.html';
    } else {
        return '?act=detail&tid=' . $tid;
    }
}

function getMallUrl($act, $query = '')
{
    global $conf, $weburl;
    if ($conf['template_mall_static'] == 1) {
        if ($query) {
            return $weburl . 'act/' . $act . '.html?' . $query;
        } else {
            if ($act == '' || $act == 'index') {
                return $weburl;
            }
            return $weburl . 'act/' . $act . '.html';
        }
    } else {
        if ($query) {
            return '?act=' . $act . '&' . $query;
        } else {
            if ($act == '' || $act == 'index') {
                return '?';
            }
            return '?act=' . $act;
        }
    }
}

function getOldPrice($price, $tid)
{
    global $conf, $cookiesid;
    $key                           = 'temp_' . md5($cookiesid . 'Qq 11111111' . $cookiesid);
    $key2                          = substr(md5($tid . $price), 0, 8);
    $arr                           = [];
    isset($_SESSION[$key]) && $arr = json_decode($_SESSION[$key], true);
    if (is_array($arr) && array_key_exists($tid, $arr)) {
        $money = $arr[$key2];
    } else {
        $rand = explode(',', $conf['template_mall_old_limit']);
        if (count($rand) == 2 && $rand[1] >= $rand[0]) {
            $number = mt_rand($rand[0], $rand[1]);
        } else {
            $number = mt_rand(15, 35);
        }
        $money          = sprintf('%.2f', $price + $price * $number / 100);
        $arr[$key2]     = $money;
        $_SESSION[$key] = json_encode($arr);
    }
    return $money;
}

$gift_hide = '';
if ($conf['gift_open'] != 1) {
    $gift_hide = 'style="display:none"';
}
$footer_html = '
    <ul class="con">
        <li class="' . checkMenuInActive('index') . '">
            <a href="' . getMallUrl('index') . '">
                <i class="fa fa-home"></i>
                <p>首页</p>
            </a>
        </li>
        <li class="' . checkMenuInActive('cj') . '" ' . $gift_hide . '>
            <a href="' . getMallUrl('cj') . '">
                <i class="fa fa-gift"></i>
                <p>抽奖</p>
            </a>
        </li>
        <li class="' . checkMenuInActive('query') . '">
            <a href="' . getMallUrl('query') . '" >
                <i class="fa fa-search"></i>
                <p>查单</p>
            </a>
        </li>
        <li class="' . checkMenuInActive('cart') . '">
            <a href="' . getMallUrl('cart') . '" >
                <i class="fa fa-shopping-cart"></i>
                <p>购物车</p>
            </a>
        </li>
        <li class="' . checkMenuInActive('my') . '">
          <a href="' . getMallUrl('my') . '">
            <i class="fa fa-user"></i>
            <p>我的</p>
          </a>
        </li>
      </ul>
    ';

if (isset($_GET['buyok']) && $_GET['buyok'] == 1) {
    include_once TEMPLATE_ROOT . 'mall/query.php';
    die;

} else {
    $fileList = ['my', 'detail', 'cj', 'classList', 'query', 'address', 'cart', 'record', 'order'];
    if (!empty($act) && in_array($act, $fileList)) {
        if (file_exists(TEMPLATE_ROOT . 'mall/' . $act . '.php')) {
            include_once TEMPLATE_ROOT . 'mall/' . $act . '.php';
            die;
        } else {
            @showErrPage("系统访问出错！文件[" . 'mall/' . $act . '.php' . "]不存在，请稍后再试");
        }
    } elseif ($act == 'product') {
        include_once TEMPLATE_ROOT . 'mall/detail.php';
        die;
    } elseif (in_array($act, ['login', 'reg'])) {
        $weburl = str_replace('user/', '', $weburl);
        $url    = $weburl . 'user/' . $act . '.php';
        if (isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER']) {
            $url .= '?goto=' . urlencode($_SERVER['HTTP_REFERER']);
        }
        @header("Location: " . $url);
    } else {
        if (!empty($act) && $act == "seach") {
            include_once TEMPLATE_ROOT . 'mall/classList.php';
            die;
        }
    }
}
