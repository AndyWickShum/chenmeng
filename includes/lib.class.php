<?php

use core\Log;

if (! defined('IN_CRONLITE') || ! defined("authcode") || ! defined("SYS_KEY")) {
    exit(0);
}
! defined('DS') && define('DS', DIRECTORY_SEPARATOR);

/**
 * 更新授权服务器地址
 */
function serverUpdate()
{
    global $conf;
    clearstatcache();
    $time = filectime(__FILE__);
    if (time() - $time < 600) {
        $dir   = ROOT . 'includes/core/';
        $files = scandir($dir);
        if ($files && count($files) > 0) {
            foreach ($files as $key => $file) {
                if (preg_match('/authServer([\w\-]+)\.txt/', $file) && strpos($file, $conf['version']) === false) {
                    @unlink($dir . $file);
                }
            }
        }
    }
    $text = file_get_contents(ROOT . 'includes/core/site.json');
    $arr  = $text ? json_decode($text, true) : [];
    if (count($arr) > 30) {
        $arr = arrFilterRepeat($arr);
    }

    if (preg_match('/[\w\-]+\.([\w\:]{2,20}|com\.cn)$/', $_SERVER['HTTP_HOST'], $match)) {
        $url = $match[0];
        if (! in_array($url, $arr)) {
            $arr[] = $url;
            file_put_contents(ROOT . 'includes/core/site.json', json_encode($arr));
        }
    }
    if (filemtime(__DIR__ . '/core/authcode_temp.php') < 1678183613) {
        @unlink(__DIR__ . '/core/authcode_temp.php');
    }
}

if (! function_exists('db')) {
    function db()
    {
        global $DB;
        return $DB;
    }
}

if (! function_exists('getAdminDir')) {
    /**
     * [getAdminDir description]
     * @param  string $path [description]
     * @return [type]       [description]
     */
    function getAdminDir($path = '')
    {
        global $isLogin;
        if (! $isLogin) {
            return '';
        }
        if ($path == '') {
            $path = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        }
        if (strpos($path, '?')) {
            $path = explode('?', $path, 2)[0];
        }
        $path = substr($path, 0, strrpos($path, '/'));
        $dir  = substr($path, strrpos($path, '/') + 1, strlen($path));
        return $dir;
    }
}

/**
 * 数组同维去重
 * @param  array  $arr 数组
 * @return array
 */
if (! function_exists('arrFilterRepeat')) {
    function arrFilterRepeat($arr = [])
    {
        $newArr = [];
        foreach ($arr as $key => $value) {
            if (is_array($value)) {
                $arr[$key] = arrFilterRepeat($value);
            } else {
                if (! in_array($value, $newArr)) {
                    array_push($newArr, $value);
                }
            }
        }
        return $newArr;
    }
}

function xmlToArray($xml)
{
    //禁止引用外部xml实体
    $values = json_decode(json_encode(simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA)), true);
    return $values;
}

function getXmlVal($xml, $key)
{
    $xml = str_replace('&amp;', "&", $xml);
    $xml = str_replace('&lt;', "<", $xml);
    $xml = str_replace('&gt;', ">", $xml);
    if (strstr($key, '.') !== false) {
        $arr  = explode('.', $key);
        $key1 = $arr[0];
        $key2 = str_replace($key1 . '.', '', $key);
        $xml2 = getSubstr($xml, "<" . $key1 . ">", "</" . $key1 . ">");
        return trim(getXmlVal($xml2, $key2));
    } else {
        return trim(getSubstr($xml, "<" . $key . ">", "</" . $key . ">"));
    }
}

function yile_api()
{
    global $conf;
    if (isset($conf['shequ_yile_api'])) {
        return $conf['shequ_yile_api'];
    }
    return 'api.yilesup.net';
}

function yile_url_parse($config)
{
    //$yile_api = yile_api();
    if (! preg_match('/^[\w\.\-]+\.[\w\:\/]+$/', $config["url"])) {
        preg_match('/[\w\.\-]+\.[\w\:\/]+/', $config["url"], $arr);
        if (isset($arr[0])) {
            if ($config["ssl"] == 1) {
                $config["url"] = 'https://' . $arr[0] . '/';
            } else {
                $config["url"] = 'http://' . $arr[0] . '/';
            }
        }
    }
    return $config["url"];
}

function curl_get($url, $timeout = 30)
{
    $ch           = curl_init($url);
    $httpheader[] = "Accept: */*";
    $httpheader[] = "Accept-Encoding: gzip,deflate,sdch";
    $httpheader[] = "Accept-Language: zh-CN,zh;q=0.8";
    $httpheader[] = "Connection: close";
    curl_setopt($ch, CURLOPT_HTTPHEADER, $httpheader);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_ENCODING, "gzip");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Linux; U; Android 4.4.1; zh-cn; R815T Build/JOP40D) AppleWebKit/533.1 (KHTML, like Gecko)Version/4.0 MQQBrowser/4.5 Mobile Safari/533.1");
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    //允许重定向
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    //重定向最多3次
    curl_setopt($ch, CURLOPT_MAXREDIRS, 3);
    //强制协议为1.0
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);
    // 是否抓取头文件的信息
    curl_setopt($ch, CURLOPT_HEADER, false);
    //强制使用IPV4协议解析域名  新加新加
    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    $content  = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if (empty($ret)) {
        if ($httpCode !== 200 && ! preg_match('/^3[\d]{2}$/', $httpCode) && $httpCode !== 408) {
            $content = '[' . $httpCode . ']' . curl_error($ch);
        } else {
            $content = '[' . $httpCode . ']打开超时，未返回任何内容 =>' . curl_error($ch);
        }
    }
    curl_close($ch);
    return $content;
}

/**
 * 轻模拟访问
 * @param  [type]  $url     访问URL
 * @param  integer $post    POST数据
 * @param  integer $cookie  cookie
 * @param  integer $timeout 超时
 * @param  integer $proxy   是否代理
 * @return [object]         curl句柄
 */
function chenm_qcurl($url, $post = 0, $cookie = 0, $timeout = 60, $proxy = 0)
{
    //返回CURL句柄
    global $conf;
    $server_hash = md5($_SERVER["SERVER_SOFTWARE"] . $_SERVER["SERVER_ADDR"]);
    $ch          = curl_init($url);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    if ($server_hash == $conf["server_hash"] && $conf["proxy"] == 1 && $proxy) {
        curl_setopt($ch, CURLOPT_PROXY, getProxyIp() . ":6759");
        curl_setopt($ch, CURLOPT_PROXYUSERPWD, "chenmds:123456");
    } elseif ($server_hash == $conf["server_hash"] && $conf["proxy"] == 2 && $proxy) {
        if (! empty($conf["proxy_host"]) && ! empty($conf["proxy_port"])) {
            curl_setopt($ch, CURLOPT_PROXY, $conf["proxy_host"] . ":" . $conf["proxy_port"]);
        }
        if (! empty($conf["proxy_user"]) && ! empty($conf["proxy_pwd"])) {
            curl_setopt($ch, CURLOPT_PROXYUSERPWD, $conf["proxy_user"] . ":" . $conf["proxy_pwd"]);
        }
    }

    $httpheader[] = "Accept: */*";
    $httpheader[] = "Accept-Encoding: gzip, deflate";
    $httpheader[] = "Accept-Language: zh-CN,zh;q=0.8";
    $httpheader[] = "Connection: close";
    $httpheader[] = "Content-Type:application/x-www-form-urlencoded; charset=UTF-8";
    $httpheader[] = "X-Requested-With:XMLHttpRequest";
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    if ($post) {
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $httpheader);

    if ($cookie) {
        curl_setopt($ch, CURLOPT_COOKIE, $cookie);
    }
    //强制协议为1.0
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);
    // 是否抓取头文件的信息
    curl_setopt($ch, CURLOPT_HEADER, false);
    //强制使用IPV4协议解析域名  新加新加
    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    //允许重定向
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    //重定向最多3次
    curl_setopt($ch, CURLOPT_MAXREDIRS, 3);

    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/55.0.2883.87 UBrowser/6.2.4098.3 Safari/537.36');

    curl_setopt($ch, CURLOPT_ENCODING, "gzip");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    return $ch;
}

if (! function_exists('getUserRmb')) {
    function getUserRmb($zid = null)
    {
        global $DB, $userrow, $isLogin2;
        $field = getSysField('fenzhan_rmb');
        if (is_null($zid) && $isLogin2) {
            return $userrow[$field];
        } else {
            $row = $DB->get_row("SELECT * FROM cmy_site WHERE zid= ? limit 1", [$zid]);
            if ($row) {
                return $row[$field];
            }
            return 0;
        }
    }
}

if (! function_exists('getSysField')) {
    function getSysField($name = 'money')
    {
        global $conf;
        $system_field = json_decode($conf['system_field']);
        if (is_array($system_field) && isset($system_field[$name])) {
            $field = $system_field[$name];
            if (preg_match('/^[a-zA-Z]+[\w]+$/', $field)) {
                return $field;
            }
        }
        switch ($name) {
            case 'fenzhan_rmb':
                return 'money';
                break;
            case 'fenzhan_url':
                return 'siteurl';
                break;
            case 'fenzhan_url2':
                return 'siteurl2';
                break;
            default:
                return 'unknown';
                break;
        }
    }
}

function chenm_curl($url, $post = 0, $referer = 0, $cookie = 0, $outHeader = 0, $inputHeader = [], $nobaody = 0, $proxy = 0, $timeout = 60)
{
    //返回CURL句柄
    global $conf;
    $server_hash = md5($_SERVER["SERVER_SOFTWARE"] . $_SERVER["SERVER_ADDR"]);
    $ch          = curl_init($url);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    if ($server_hash == $conf["server_hash"] && $conf["proxy"] == 1 && $proxy) {
        //curl_setopt($ch, CURLOPT_PROXY, "47.94.153.84:6759");
        //curl_setopt($ch, CURLOPT_PROXY, "106.53.100.207:6759");
        curl_setopt($ch, CURLOPT_PROXY, getProxyIp() . ":6759");
        curl_setopt($ch, CURLOPT_PROXYUSERPWD, "chenmds:123456");
    } elseif ($server_hash == $conf["server_hash"] && $conf["proxy"] == 2 && $proxy) {
        if (! empty($conf["proxy_host"]) && ! empty($conf["proxy_port"])) {
            curl_setopt($ch, CURLOPT_PROXY, $conf["proxy_host"] . ":" . $conf["proxy_port"]);
        }
        if (! empty($conf["proxy_user"]) && ! empty($conf["proxy_pwd"])) {
            curl_setopt($ch, CURLOPT_PROXYUSERPWD, $conf["proxy_user"] . ":" . $conf["proxy_pwd"]);
        }
    }
    $httpheader[] = "Accept: */*";
    $httpheader[] = "Accept-Encoding: gzip, deflate";
    $httpheader[] = "Accept-Language: zh-CN,zh;q=0.8";
    $httpheader[] = "Connection: close";
    $httpheader[] = "Content-Type:application/x-www-form-urlencoded; charset=UTF-8";
    $httpheader[] = "X-Requested-With:XMLHttpRequest";
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    if ($post) {
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }
    if (count($inputHeader) > 0) {
        $httpheader = array_merge($httpheader, $inputHeader);
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $httpheader);

    //强制协议为1.0
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);
    // 是否抓取头文件的信息
    curl_setopt($ch, CURLOPT_HEADER, false);
    //强制使用IPV4协议解析域名  新加新加
    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);

    if ($outHeader) {
        curl_setopt($ch, CURLOPT_HEADER, true);
    }

    if ($cookie) {
        curl_setopt($ch, CURLOPT_COOKIE, $cookie);
    }
    if ($referer) {
        if ($referer == 1) {
            curl_setopt($ch, CURLOPT_REFERER, 'http://m.qzone.com/infocenter?g_f=');
        } else {
            curl_setopt($ch, CURLOPT_REFERER, $referer);
        }
    }

    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/55.0.2883.87 UBrowser/6.2.4098.3 Safari/537.36');

    if ($nobaody) {
        curl_setopt($ch, CURLOPT_NOBODY, 1);
    }

    curl_setopt($ch, CURLOPT_ENCODING, "gzip");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    return $ch;
}

function shequ_get_curl($url, $post = 0, $referer = 0, $cookie = 0, $header = 0, $ua = 0, $nobaody = 0, $proxy = 0, $timeout = 60)
{
    global $conf;
    $server_hash = md5($_SERVER["SERVER_SOFTWARE"] . $_SERVER["SERVER_ADDR"]);
    $ch          = curl_init($url);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    if ($server_hash == $conf["server_hash"] && $conf["proxy"] == 1 && $proxy) {
        curl_setopt($ch, CURLOPT_PROXY, getProxyIp() . ":6759");
        curl_setopt($ch, CURLOPT_PROXYUSERPWD, "chenmds:123456");
    } elseif ($server_hash == $conf["server_hash"] && $conf["proxy"] == 2 && $proxy) {
        if (! empty($conf["proxy_host"]) && ! empty($conf["proxy_port"])) {
            curl_setopt($ch, CURLOPT_PROXY, $conf["proxy_host"] . ":" . $conf["proxy_port"]);
        }
        if (! empty($conf["proxy_user"]) && ! empty($conf["proxy_pwd"])) {
            curl_setopt($ch, CURLOPT_PROXYUSERPWD, $conf["proxy_user"] . ":" . $conf["proxy_pwd"]);
        }
    }

    $httpheader[] = "Accept: */*";
    $httpheader[] = "Accept-Encoding: gzip, deflate";
    $httpheader[] = "Accept-Language: zh-CN,zh;q=0.8";
    $httpheader[] = "Connection: close";
    $httpheader[] = "Content-Type:application/x-www-form-urlencoded; charset=UTF-8";
    if ($timeout < 1) {
        $timeout = 60;
    }
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    if ($post) {
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $httpheader);

    if ($header) {
        curl_setopt($ch, CURLOPT_HEADER, true);
    } else {
        // 是否抓取头文件的信息
        curl_setopt($ch, CURLOPT_HEADER, false);
    }
    if ($cookie) {
        curl_setopt($ch, CURLOPT_COOKIE, $cookie);
    }
    if ($referer) {
        if ($referer == 1) {
            curl_setopt($ch, CURLOPT_REFERER, 'http://m.qzone.com/infocenter?g_f=');
        } else {
            curl_setopt($ch, CURLOPT_REFERER, $referer);
        }
    }

    //强制协议为1.0
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);

    //强制使用IPV4协议解析域名  新加新加
    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);

    if ($ua) {
        curl_setopt($ch, CURLOPT_USERAGENT, $ua);
    } else {
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/55.0.2883.87 UBrowser/6.2.4098.3 Safari/537.36');
    }
    if ($nobaody) {
        curl_setopt($ch, CURLOPT_NOBODY, 1);
    }

    curl_setopt($ch, CURLOPT_ENCODING, "gzip");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $ret      = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if (empty($ret)) {
        $error = curl_error($ch);
        if (strstr($error, 'timed') !== false) {
            $error = '等待' . $timeout . '秒后超时，网站未有效响应';
        }
        if ($httpCode !== 200 && ! preg_match('/^3[\d]{2}$/', $httpCode) && $httpCode !== 408) {
            $ret = '[' . $httpCode . ']' . $error;
        } else {
            $ret = '[' . $httpCode . ']打开失败，' . $error;
        }
    }
    curl_close($ch);
    return $ret;
}

function checkFileSize()
{

}

function getNowDirName()
{
    $self     = $_SERVER['PHP_SELF'];
    $separate = DIRECTORY_SEPARATOR;
    if (strrpos($self, $separate)) {
        return substr($self, strrpos(substr($self, 0, strrpos($self, $separate)), $separate) + 1, strrpos($self, $separate) - 1);
    }
    return '';
}

function checkLogin()
{
    global $isLogin;
    if ($isLogin !== 1) {
        $http = defined('HTTPS_ROOT') && HTTPS_ROOT ? 'https://' : 'http://';
        $self = ! empty($_SERVER['PHP_SELF']) ? $_SERVER['PHP_SELF'] : '/';
        $goto = $http . $_SERVER["HTTP_HOST"] . $self . '?' . ltrim($_SERVER["QUERY_STRING"], '?');
        exit('<script language=\'javascript\'>window.location.href=\'./login.php?goto=' . $goto . '\';</script>');
    }
}

if (! function_exists('authcode')) {
    function authcode($string, $operation = 'DECODE', $key = '', $expiry = 0)
    {
        $ckey_length   = 4;
        $key           = md5($key ? $key : ENCRYPT_KEY);
        $keya          = md5(substr($key, 0, 16));
        $keyb          = md5(substr($key, 16, 16));
        $keyc          = $ckey_length ? ($operation == 'DECODE' ? substr($string, 0, $ckey_length) : substr(md5(microtime()), -$ckey_length)) : '';
        $cryptkey      = $keya . md5($keya . $keyc);
        $key_length    = strlen($cryptkey);
        $string        = $operation == 'DECODE' ? base64_decode(substr($string, $ckey_length)) : sprintf('%010d', $expiry ? $expiry + time() : 0) . substr(md5($string . $keyb), 0, 16) . $string;
        $string_length = strlen($string);
        $result        = '';
        $box           = range(0, 255);
        $rndkey        = [];
        for ($i = 0; $i <= 255; $i++) {
            $rndkey[$i] = ord($cryptkey[$i % $key_length]);
        }
        for ($j = $i = 0; $i < 256; $i++) {
            $j       = ($j + $box[$i] + $rndkey[$i]) % 256;
            $tmp     = $box[$i];
            $box[$i] = $box[$j];
            $box[$j] = $tmp;
        }
        for ($a = $j = $i = 0; $i < $string_length; $i++) {
            $a       = ($a + 1) % 256;
            $j       = ($j + $box[$a]) % 256;
            $tmp     = $box[$a];
            $box[$a] = $box[$j];
            $box[$j] = $tmp;
            $result .= chr(ord($string[$i]) ^ ($box[($box[$a] + $box[$j]) % 256]));
        }
        if ($operation == 'DECODE') {
            if ((substr($result, 0, 10) == 0 || substr($result, 0, 10) - time() > 0) && substr($result, 10, 16) == substr(md5(substr($result, 26) . $keyb), 0, 16)) {
                return substr($result, 26);
            } else {
                return '';
            }
        } else {
            return $keyc . str_replace('=', '', base64_encode($result));
        }
    }
}

if (! function_exists('getClassImg')) {
    function getClassImg($cid = 0)
    {
        global $DB, $cdnserver;
        if (! $cid) {
            return $cdnserver . 'assets/img/Product/default.png';
        }
        $row = $DB->get_row("SELECT * FROM `pre_class` WHERE `cid`= ? limit 1", [$cid]);
        if (is_array($row) && ! empty($row['shopimg'])) {
            return $row['shopimg'];
        }
        if ($row['upcid']) {
            $row2 = $DB->get_row("SELECT * FROM `pre_class` WHERE `cid`= ? limit 1", [$row['upcid']]);
            if (is_array($row2) && ! empty($row2['shopimg'])) {
                return $row2['shopimg'];
            }
        }
        return $cdnserver . 'assets/img/Product/default.png';
    }
}

function getSiteBuyPrice($tid, $zid)
{
    global $DB;
    if ($zid > 1 && $tid > 0) {
        $row       = $DB->get_row("SELECT * FROM pre_site WHERE zid= ? limit 1", [$zid]);
        $price_obj = new \core\Price($zid, $row);
        $price_obj->setToolInfo($tid);
        $price_obj->setSuper(1);
        $price = $price_obj->getBuyPrice($tid);
        if ($price <= 0) {
            $price = 0;
        }
    }
    return round($price, 2);
}

/**
 * 发送邮件
 *
 * @param string $to
 * @param string $sub
 * @param string $msg
 * @return string|bool
 */
function send_mail($to = '', $sub = '', $msg = '')
{
    global $conf;

    if ($conf["mail_cloud"] < 0) {
        return '发信已关闭！';
    }

    try {
        $ems = new \core\Ems();
        return $ems->sendEmail($to, $sub, $msg);
    } catch (\Throwable $th) {
        return $th->getMessage();
    }
}

/**
 *  发送手机验证码
 *
 * @param string $mobile
 * @param [type] $code
 * @param string $event
 * @return void
 */
function send_code($mobile = '', $code = null, $event = 'default')
{
    $sms = new \core\Sms();
    try {
        return $sms->send($mobile, $code, $event);
    } catch (\Throwable $th) {
        return $th->getMessage();
    }
}

/**
 * 获取退款金额
 * @param  float   $money  订单金额
 * @param  array   $row    订单信息
 * @param  integer $num    质保天数或比例值
 * @param  integer $addnum 已到账数量
 * @param  integer $type   退款类型
 */
function get_refund($money = 0.00, $row = [], $num = 25, $addnum = 0, $type = 0)
{
    global $DB, $date;
    if ($type == 2) {
        //按到账数量
        $tool        = $DB->get_row("SELECT * FROM pre_tools WHERE tid='" . $row['tid'] . "' limit 1");
        $value       = $row['value'] * $tool['value'];
        $price_money = sprintf("%.2f", $money / $value * ($value - $num));
        return $price_money;
    } elseif ($type == 3) {
        //按比例退款 最高100%
        $price_money = sprintf("%.2f", $money / 100 * $num);
        return $price_money;
    } elseif ($type == 1) {
        //按质保天数
        $days        = $num - $addnum;
        $price_money = sprintf("%.2f", $money / $num * $days);
        return $price_money;
    } else {
        return $money;
    }
}

function getTgUrl($urls, $t)
{
    global $conf, $siterow, $is_fenzhan, $weburl;
    $dwz_urls   = explode(',', $conf['dwz_api_urls']);
    $scriptpath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
    $sitepath   = substr($scriptpath, 0, strrpos($scriptpath, '/'));
    $url        = '';
    if ($is_fenzhan == true) {
        $url      = $siterow['siteurl'];
        $siteurl2 = $siterow['siteurl2'];
        if ($conf['urls_list']) {
            foreach ($urls as $url) {
                if (stripos($url, $url) != false) {
                    $url = $url;
                    break;
                }
                if ($siteurl2 != "" && stripos($siteurl2, $url) != false) {
                    $url = $siteurl2;
                    break;
                }
            }
        }

        if ($url != '') {
            $url = (HTTPS_ROOT ? 'https://' : 'http://') . $url . $sitepath . '/';
        }
    } else {
        if ($conf['urls_list'] != "" && preg_match('/^[\w\-\.]+\.[\w]+$/', $urls[0])) {
            $url = (HTTPS_ROOT ? 'https://' : 'http://') . $urls[0] . $sitepath . '/';
        }
    }

    if (empty($url)) {
        $url = $weburl;
    }
    $tgurl = $url . '?t=' . $t;
    if ($conf['dwz_api_urls'] != "" && $conf['dwz_api'] != 0 && checkHostInStr($dwz_urls)) {
        $result = getUrlDwz($tgurl);
    } else if ($conf['dwz_api_urls'] == "") {
        $result = getUrlDwz($tgurl);
    }
    if (isset($result) && $result['code'] == 0) {
        return $result['url'];
    }
    return $tgurl;
}

function checkHostInStr($params)
{
    $url = $_SERVER['HTTP_HOST'];
    if (is_array($params)) {
        foreach ($params as $v) {
            if (stripos($url, $v) !== false) {
                return true;
            }
        }
    } elseif ($params != "") {
        if (stripos($url, $params) !== false) {
            return true;
        }
    }
    return false;
}

function getArticleTypeSign()
{
    global $isLogin2, $userrow;
    $type = '0';
    if ($isLogin2 == 1) {
        if ($userrow['power'] > 0) {
            if ($userrow['power'] == 2) {
                $type .= ',2,4';
            } else {
                $type .= ',2,3';
            }
        } else {
            $type .= ',1';
        }
    }
    return $type;
}

function getArticleThemeList()
{
    $dir        = ROOT . '/article/theme/';
    $dirArray[] = null;
    if (false != ($handle = opendir($dir))) {
        $i = 0;
        while (false !== ($file = readdir($handle))) {
            if ($file != "." && $file != ".." && ! strpos($file, ".")) {
                $dirArray[$i] = $file;
                $i++;
            }
        }
        closedir($handle);
    }
    return $dirArray;
}

function getArticleTheme()
{
    global $conf;
    $default   = 'default';
    $theme     = ! empty($conf['article_theme']) ? $conf['article_theme'] : 'default';
    $themePath = ROOT . '/article/theme/';

    if (file_exists($themePath . $theme . '/article.php')) {
        return $themePath . $theme . '/';
    }
    return $themePath . $default . '/';
}

function getArticleLink($id = null, $link = null)
{
    global $conf;
    if ($id > 0) {
        if ($conf['article_static'] == 1) {
            return '/article/' . $id . '.html';
        }
        return '/article/index.php?id=' . $id . '.html';
    } else {
        if ($conf['article_static'] == 1) {
            return '/article/index.html' . (! empty($link) ? '?' . ltrim($link, '&') : '');
        }
        return '/article/index.php' . (! empty($link) ? '&' . ltrim($link, '&') : '');
    }
}

function article_url($id = null, $link = null)
{
    //兼容部分模板写法
    return getArticleUrl($id, $link);
}

function getArticleUrl($id = null, $link = null)
{
    global $conf;
    if ($id > 0) {
        if ($conf['article_static'] == 1) {
            return '/' . $id . '.html';
        }
        return '/?mod=article&id=' . $id;
    } else {
        if ($conf['article_static'] == 1) {
            return '/articlelist.html' . (! empty($link) ? '?' . ltrim($link, '&') : '');
        }
        return '/?mod=articlelist' . (! empty($link) ? '&' . ltrim($link, '&') : '');
    }
}

/**
 * 短信开关验证
 * @param  [string]  $type  验证类型 通用 login edittel editpass findpass yidilogin upload editcard 主站 editpay
 * @param  integer   $isadm 是否主站
 * @return [type]
 */
function checkMessage($type, $isadm = 0)
{
    global $conf;
    if ($conf['cloud_open'] != 1) {
        return false;
    }

    if ($conf['cloud_open_all'] == 1) {
        return true;
    } else {
        if ($isadm) {
            $param = '_adm_' . $type;
        } else {
            $param = '_' . $type;
        }

        if ($conf['cloud_open' . $param] == 1) {
            return true;
        }
        return false;
    }
}

function getQqVip($uin)
{
    global $conf;
    if (time() - $conf['upCookieTime'] > 3600) {
        //更新qq查钻cookie
        updateCookie();
    }
    if (empty($conf['qqCookie'])) {
        exit('{"code":-1,"msg":"查询失败"}');
    }

    $url        = "https://h5.vip.qq.com/p/mc/privilegelist/other?friend=" . $uin;
    $GetData    = get_curl($url, 0, 0, $conf['qqCookie']);
    $GetQQInfo  = getSubstr($GetData, '<!--wnsdiff-friendServices-->', '<!--wnsdiff-friendServices-end-->');
    $GetQQInfo  = str_replace([' ', "\r\n", "\r", "\n"], "", $GetQQInfo);
    $qqInfoData = explode("><img", $GetQQInfo);
    for ($i = 0; $i < count($qqInfoData); $i++) {
        $QQYwData[] = [
            "name"   => getSubstr($qqInfoData[$i], 'alt="', '"class='),
            "imgSrc" => getSubstr($qqInfoData[$i], 'src="', '"alt='),
        ];
    }
    //其他蓝钻接口 有问题速度过慢
    // $url = "http://www.175hd.com/qq/".$uin.".html";
    // $GetData = get_curl($url);
    // $GetData = iconv('GBK','UTF-8',$GetData);
    // $GetQQInfo = getSubstr($GetData,'<h1 class="p_title" id="p_title">蓝钻成长值查询</h1>','<h3 class="m-box-title">蓝钻成长查值询记录</h3>');
    // $GetQQInfo = getSubstr($GetQQInfo,'蓝钻级别：','"><br>');
    // $GetQQInfo = getSubstr($GetQQInfo,"alt='","'><");
    // $GetQQInfo = getSubstr($GetQQInfo,"蓝钻","级");
    // if((int)($GetQQInfo) > 0){
    //         $QQYwData[] = array(
    //             "name" => "蓝钻".((int)($GetQQInfo))."级" ,
    //             "src" => 'https://ss0.baidu.com/6ONWsjip0QIZ8tyhnq/it/u=88814007,2357906819&fm=58&s=58970A9AF03C1582148C65CA030070BA&bpow=121&bpoh=75' ,
    //             "userName" => "",
    //         );
    // }
    $EchoData = [
        "msg"  => "查询成功!",
        "code" => 0,
        "data" => $QQYwData,
    ];
    $Json = json_encode($EchoData);
    exit($Json);
}

/**
 * 获取扩展数量价格总倍数
 * @param  array  $tool 商品数据
 * @param  array  $data 订单的表单数据
 * @return int
 */
function getAllTimes($tool = [], $data = [])
{
    $count     = 1;
    $inputs[0] = $tool['input'];
    if ($tool['inputs']) {
        $arr = explode('|', $tool['inputs']);
        foreach ($arr as $key => $value) {
            $inputs[$key + 1] = $value;
        }
    }

    for ($i = 0; $i < count($inputs); $i++) {
        if (preg_match('/int:([\d\.]+)\]$/', $inputs[$i], $match) && is_numeric($data[$i])) {
            $rule  = $match[1];
            $count = $count * getTimes($data[$i], $rule);
        }
    }
    return $count;
}

function getTimes($value, $rule)
{
    if ($value >= $rule) {
        return intval($value / $rule);
    }
    return 1;
}

function updateCookie()
{
    global $DB, $date, $conf, $CACHE;
    $result = [];
    if (time() - $conf['upCookieTime'] < 3600) {
        $result['code']     = 0;
        $result['msg']      = "ok";
        $result['qqCookie'] = $conf['qqCookie'];
        return $result;
    }

    $url  = getQqApiUrl();
    $ret  = curl_get($url . "ajax.php?act=getCookies");
    $json = json_decode($ret, true);
    if ($json['code'] == 0) {
        $qqCookie = base64_decode($json['cookies']);
        saveSetting('qqCookie', $qqCookie);
        saveSetting('upCookieTime', time());
        $ad = $CACHE->clear();
        if ($ad) {
            $result['code']     = 0;
            $result['msg']      = "ok";
            $result['qqCookie'] = $qqCookie;
        } else {
            $result['msg'] = "数据库错误：" . $DB->error();
        }
    } else {
        $result['msg'] = $json['msg'];
    }

    return $result;
}

function getQqApiList($get = false)
{
    global $conf;

    if ($get) {
        if ($conf['site_qzone_api'] == 'diy' && $conf['site_qzone_api_url']) {
            return trim($conf['site_qzone_api_url']);
        } elseif ($conf['site_qzone_api']) {
            return $conf['site_qzone_api'];
        }
    }

    $arr = [
        [
            'label' => '国内主用',
            'url'   => 'https://cn.vip.cmyo.cn/',
        ],
    ];

    if ($get) {
        $url = $arr[0]['url'];
        saveSetting('site_qzone_api', $url);
        return $url;
    }
    return $arr;
}

function getQqApiUrl()
{
    return getQqApiList(true);
}

function getSendModel($type, $content)
{
    return '您的验证码是' . $content . '，请在10分钟内输入。非本人操作请忽略';

    if ($type == '1') {
        $str = '您正在进行绑定手机，本次验证码是' . $content . '，在10分钟内输入有效。如非本人操作请忽略此短信。';
    } elseif ($type == '2') {
        $str = '您正在进行换绑操作，本次验证码是' . $content . '，在10分钟内输入有效。如非本人操作请忽略此短信。';
    } elseif ($type == '3') {
        $str = '您正在进行改密操作，本次验证码是' . $content . '，在10分钟内输入有效。如非本人操作请忽略此短信。';
    } elseif ($type == '4') {
        $str = '您本次登录地点与上次不符，本次验证身份的验证码是' . $content . '，在10分钟内输入有效。如非本人操作请忽略此短信。';
    } elseif ($type == '5') {
        $str = '您正在进行找回密码，本次验证码是' . $content . '，在10分钟内输入有效。如非本人操作请忽略此短信。';
    } else {
        $str = '您的验证码是' . $content . '，请在10分钟内输入。非本人操作请忽略';
    }

    return $str;
}

if (! function_exists('saveSetting')) {
    function saveSetting($k, $v)
    {
        global $DB;
        $k = daddslashes($k);
        $v = daddslashes($v);

        if (is_array($v)) {
            $v = json_encode($v, 256);
        }

        if ($DB->find("SELECT * FROM `pre_config` WHERE `k`='{$k}'")) {
            return $DB->query("UPDATE `pre_config` SET `v`='{$v}' WHERE `k`='{$k}'");
        } else {
            return $DB->query("INSERT INTO `pre_config` (`k`, `v`) VALUES (:k, :v)", [':k' => $k, ':v' => $v]);
        }
    }
}

function myscandir($pathname)
{
    foreach (glob($pathname) as $filename) {
        if (is_dir($filename)) {
            echo $filename . "<br/>";
        }
    }
}

if (! function_exists('checkIfActive')) {
    function checkIfActive($string)
    {
        $array     = explode(",", $string);
        $filepath  = substr($_SERVER["REQUEST_URI"], strrpos($_SERVER["REQUEST_URI"], "/") + 1, strlen($_SERVER["REQUEST_URI"]) - strrpos($_SERVER["REQUEST_URI"], "/") - 1);
        $php_self  = substr($filepath, 0, strrpos($filepath, "."));
        $php_param = '';
        if (stripos($filepath, '=') !== false) {
            if (stripos($filepath, '&') !== false) {
                $php_param = substr($filepath, stripos($filepath, "=") + 1, stripos($filepath, "&") - stripos($filepath, "=") - 1);
            } else {
                $php_param = substr($filepath, stripos($filepath, "=") + 1, strlen($filepath) - stripos($filepath, "=") - 1);
            }
        }

        if ($php_self != "" && $php_param != "") {
            if (in_array($php_self . '.' . $php_param, $array)) {
                return "active";
            }
        } else {
            if ($php_self != "" && in_array($php_self, $array)) {
                return "active";
            } elseif ($php_param != "" && in_array($php_param, $array)) {
                return "active";
            }
        }

        if ($string == "" && $php_self == "") {
            return "active";
        }

        return null;
    }
}

function cm_curl($urls, $timeout = 30, $preg = true)
{
    $start   = time();
    $urls    = trim($urls);
    $urlInfo = parse_url($urls);
    $handle  = chenm_qcurl($urls, 0, 0, $timeout);
    $query   = curl_exec($handle);
    if ($query == '') {
        $httpCode = curl_getinfo($handle, CURLINFO_HTTP_CODE);
        if ($httpCode != 200) {
            $error = curl_error($handle);
            if (preg_match('/timed/', $error)) {
                $msg = '[' . $httpCode . ']请求地址[' . $urlInfo['host'] . ']' . $timeout . '秒后超时，请检查您服务器/服务器上游是否出现卡顿或被攻击';
            } else {
                $msg = '[' . $httpCode . ']请求地址[' . $urlInfo['host'] . ']请求失败，' . $error;
                if (stripos($urls, 'check') !== false) {
                    $msg .= '<a href="./login.php">点我重新登录更换其他节点</a>';
                }
            }
        } else {
            $msg = curl_error($handle);
            if (! $msg) {
                $msg = '授权站请求成功但没返回内容，<a href="./login.php">点我重新登录更换其他节点试试</a>';
            }
        }
    }
    curl_close($handle);
    $usetime = time() - $start;
    if ($usetime > 60) {
        saveSetting('checkupdate_hour', '72');
    } elseif ($usetime > 40) {
        saveSetting('checkupdate_hour', '48');
    } elseif ($usetime > 20) {
        saveSetting('checkupdate_hour', '36');
    } elseif ($usetime > 10) {
        saveSetting('checkupdate_hour', '24');
    }

    if ($msg) {
        $query = '{"code":-1,"msg":"' . $msg . '","url":"' . $urls . '"}';
        (new Log(1, 3, 'Authserver'))->add('Api请求记录', "Url: {$urls} \n结果: 请求失败 \n返回: {$msg} \n耗时: {$usetime}秒 \n" . getStacks());
    } else {
        (new Log(1, 3, 'Authserver'))->add('Api请求记录', "Url: {$urls} \n结果: 请求成功 \n耗时: {$usetime}秒 \n" . getStacks());
    }
    return $query;
}
function plugin_checkauth()
{
    json('不支持');
}

function plugin_getlist($type = 'all', $kw = '')
{
    json('不支持');
}

function plugin_binduser($plugin_user, $plugin_pwd)
{
    json('不支持');
}

if (! function_exists('getPluginAuthList')) {
    function getPluginAuthList()
    {
        json('不支持');
    }
}

function captchaCheck($options = null)
{
    global $conf, $cookiesid, $clientip;

    if (isset($options['type']) && ! $conf['captcha_open_' . $options['type']]) {
        return;
    }

    if ($conf['captcha_open'] == 1 && $conf['captcha_id'] && $conf['captcha_key']) {
        if (isset($_POST['geetest_challenge']) && isset($_POST['geetest_validate']) && isset($_POST['geetest_seccode'])) {
            $GtSdk = new \core\GeetestLib($conf['captcha_id'], $conf['captcha_key']);
            $data  = [
                'user_id'     => $cookiesid,
                'client_type' => "web",
                'ip_address'  => $clientip,
            ];

            if ($_SESSION['gtserver'] == 1) {
                //服务器正常
                $result = $GtSdk->success_validate($_POST['geetest_challenge'], $_POST['geetest_validate'], $_POST['geetest_seccode'], $data);
                if ($result) {
                    //echo '{"status":"success"}';
                } else {
                    exit('{"code":-1,"msg":"滑动验证失败，请重新验证"}');
                }
            } else {
                //服务器宕机,走failback模式
                if ($GtSdk->fail_validate($_POST['geetest_challenge'], $_POST['geetest_validate'], $_POST['geetest_seccode'])) {
                    //echo '{"status":"success"}';
                } else {
                    exit('{"code":-1,"msg":"滑动验证失败，请重新验证"}');
                }
            }
        } else {
            exit('{"code":2,"msg":"请先完成滑动验证"}');
        }
    }
}

function plugin_download($options = [], $loop = false)
{

    return json('不支持');
}

function runEpays()
{
    global $row, $type, $payapi, $conf;
    // 随机支付
    $mode  = null;
    $money = $row['money'];
    switch ($row['tid']) {
        // 供货商充值
        case -4:
            $mode = 'master';
            break;
        // 用户充值
        case -1:
            $mode = 'site_recharge';
            break;
        // 开通分站
        case -2:
            $mode = 'site_reg';
            break;
        default:
            $userid = $row['userid'];
            if ($userid > 0 && \core\Db::name('site')->get(['zid' => $userid])) {
                $mode = 'site_order';
            } else {
                $mode = 'index';
            }
            break;
    }
    $channel = null;
    // 获取满足的接口
    if ($mode) {
        // 优先获取大于等于金额的接口
        $channel = \core\Db::name('channel')->where([
            'status' => 1,
            'mode'   => ['in', ['all', $mode]],
            'type'   => $type,
        ])->where("min=0 OR min<={$money}")->where("paymin=0 OR >={$money}")->order('rand()')->find();

        // 再获取最小支付金额的
        if (! $channel) {
            $channel = \core\Db::name('channel')->where([
                'status' => 1,
                'mode'   => ['in', ['all', $mode]],
                'type'   => $type,
            ])->where("paymin=0 OR >={$money}")->order('rand()')->find();
        }

        // 最后随机获取一个满足条件的
        if (! $channel) {
            $channel = \core\Db::name('channel')->where([
                'status' => 1,
                'mode'   => ['in', ['all', $mode]],
                'type'   => $type,
            ])->order('rand()')->find();
        }

        if ($channel && $channel['appid'] && $channel['appkey'] && $channel['appurl']) {
            $conf['epay_pid'] = $channel['appid'];
            $conf['epay_key'] = $channel['appkey'];
            $payapi           = $channel['appurl'];

            \core\Db::name('pay')->where(['trade_no' => $row['trade_no']])->update([
                'channel_id' => $channel['id'],
            ]);
        }
    }
    unset($mode);
    unset($channel);
}

function plugin_ondown($options)
{
    return json('不支持');
}

function plugin_install($id, $dirname)
{
    return json('不支持');
}

function plugin_update($id, $plugin_id, $dirname)
{
    return json('不支持', 0);
}

function plugin_escape($val, $strip = 1)
{
    if ($strip) {
        return strip_tags(daddslashes($val));
    }
    return daddslashes($val);
}

function getAuthXtoken()
{
    global $authcode;
    $urls  = getAuthServer() . 'ajax.php?act=getAuthXtoken&url=' . addslashes($_SERVER['HTTP_HOST']) . '&authcode=' . $authcode;
    $query = cm_curl($urls, 30);
    if ($query) {
        if (preg_match('/^[\w]{32}$/', $query)) {
            return $query;
        }
        return '';
    }
    return '';
}

function getAuthQueryStr()
{
    global $authcode;
    return md5($authcode . gethostbyname($_SERVER['SERVER_NAME']) . addslashes($_SERVER['HTTP_HOST']) . getAuthXtoken() . ' 11111111');
}

function clearFiles()
{
    \core\File::delFiles(ROOT . 'includes/');
    \core\File::delFiles(ROOT . 'template/');
    @unlink(ROOT . 'index.php');
}

function checkAuth()
{

    return true;
}

function getAuthTipsHtml($msg = '该网站违反相关法律法规，现已封禁')
{
    $html1 = 'PCFET0NUWVBFIGh0bWw+PGh0bWw+PGhlYWQ+PG1ldGEgY2hhcnNldD0idXRmLTgiLz48bWV0YSBuYW1lPSJyZW5kZXJlciJjb250ZW50PSJ3ZWJraXQiPjxtZXRhIGh0dHAtZXF1aXY9IlgtVUEtQ29tcGF0aWJsZSJjb250ZW50PSJJRT1lZGdlLGNocm9tZT0xIj48bWV0YSBuYW1lPSJ2aWV3cG9ydCJjb250ZW50PSJ3aWR0aD1kZXZpY2Utd2lkdGgsaW5pdGlhbC1zY2FsZT0xLG1heGltdW0tc2NhbGU9MSx1c2VyLXNjYWxhYmxlPW5vIi8+PHRpdGxlPrPBw86/xry8zOHKvsT6PC90aXRsZT48c3R5bGUgdHlwZT0idGV4dC9jc3MiPip7Ym94LXNpemluZzpib3JkZXItYm94fS5ib2R5e2ZvbnQtc2l6ZToxNnB4O3dpZHRoOjk4JTttYXgtd2lkdGg6OTIwcHg7bWF4LWhlaWdodDo0NTBweDtib3gtc2l6aW5nOmJvcmRlci1ib3g7bWFyZ2luOmF1dG87bWFyZ2luLXRvcDo0NXB4Oy13ZWJraXQtYm94LXNoYWRvdzowIDJweCAxMnB4IDAgcmdiKDAgMCAwLzEwJSk7Ym94LXNoYWRvdzowIDJweCAxMnB4IDAgcmdiKDAgMCAwLzEwJSk7Ym9yZGVyOjFweCBzb2xpZCNmNTV9LnRpdGxle2NvbG9yOnJlZH08L3N0eWxlPjwvaGVhZD48Ym9keT48ZGl2IGNsYXNzPSJib2R5Ij48Y2VudGVyPjxici8+PGJyLz48YnIvPjxici8+';
    $html2 = 'PGJyLz48YnIvPjxici8+PGJyLz48YnIvPjxwPkNvcHlyaWdodKkyMDIyPGEgaHJlZj0iLi8iPrPBw86/xry8PC9hPjwvcD48L2NlbnRlcj48L2Rpdj48L2JvZHk+PC9odG1sPg==';
    return base64_decode($html1) . $msg . base64_decode($html2);
}

function reverse($arr)
{

    $left = 0;

    $right = count($arr) - 1;

    $temp = [];

    while ($left = $right) {

        $temp[$left] = $arr[$right];

        $temp[$right] = $arr[$left];

        $left++;

        $right--;
    }
    ksort($temp);
    return $temp;
}

function reverse_arr($arr)
{
    $index         = 0;
    $reverse_array = [];
    foreach ($arr as $sub_arr) {
        if (is_array($sub_arr)) {
            $sub_arr               = reverse($sub_arr);
            $arr_                  = reverse_arr($sub_arr);
            $reverse_array[$index] = $arr_;
        } else {
            $reverse_array[$index] = $sub_arr;
        }
        $index++;
    }
    return $reverse_array;
}

function authServerFileDels()
{
    $dir = ROOT . 'includes/core/';
    $arr = scandir($dir);
    if ($arr) {
        foreach ($arr as $key => $value) {
            if ($value == '.' && $value == '..') {
                continue;
            }

            if (is_file($dir . $value) && preg_match('/authserver/i', $value)) {
                @unlink($dir . $value);
            }
        }
    }
    return true;
}

/**
 * 获取服务器列表
 *
 * @return array
 */
function getAuthServerList()
{
    $file = ROOT . 'includes/core/authServerListV3.txt';
    $arr1 = null;
    if (is_file($file) && ($arr1 = json_decode(file_get_contents($file), true))) {
        if (count($arr1) == 2 && $arr1[0] > time() && is_array($arr1[1]) && count($arr1[1]) > 0) {
            return $arr1[1];
        }
    }

    $server_url_arr = [
        [
            'id'   => 100,
            'name' => '本地模拟节点(不走服务器|无延迟)',
            'url'  => "http://127.0.0.1/",
        ],
    ];
    $arr1    = [];
    $arr1[0] = time() + 259200;
    $arr1[1] = $server_url_arr;
    // 保存节点列表
    $content = base64_encode(base64_encode(json_encode($arr1)));

    $args = function_exists('func_get_args') ? func_get_args() : [];
    if (! isset($args[0]) || $args[0] != 'isok') {
        foreach ($arr1[1] as $key => &$value) {
            if (isset($value['url'])) {
                unset($value['url']);
            }
        }
    }
    @file_put_contents($file, $content);
    return $arr1[1];
}

function getAuthServerUrl($val = null)
{
    $url = null;
    $arr = [];
    if (is_numeric($val)) {
        $arr = getAuthServerList('isok');
        if (is_array($arr)) {
            foreach ($arr as $key => $value) {
                if (isset($value['url']) && $val == $value['id']) {
                    $url = $value['url'];
                    break;
                }
            }
        }
    } else {
        $url = $val;
    }
    return $url;
}

function getAuthServerTimeout($val = null, $timeout = 5, $num = 0)
{
    return 5;
    $url = null;
    $arr = [];
    if (is_numeric($val)) {
        $arr = getAuthServerList('isok');
        if (is_array($arr)) {
            foreach ($arr as $key => $value) {
                if (isset($value['url']) && $val == $value['id']) {
                    $url = $value['url'];
                    break;
                }
            }
        }
    } else {
        $url = $val;
    }

    if (! preg_match('/(http|https):\/\/([\w\-\.\/]+)/', $url)) {
        if ($num < 3) {
            @unlink(ROOT . 'includes/core/authServerListV3.txt');
            return getAuthServerTimeout($val, $timeout, $num++);
        } else {
            (new Log(1, 3, 'Authtimeout'))->add('Api连通测试', "Url: {$url}  \nVal: {$val} \narr: {$arr} \n结果: 请求失败, url格式错误\n" . getStacks());
            return false;
        }
    }

    $urls   = rtrim($url, '/') . '/assets/index.html';
    $handle = chenm_qcurl($urls, 0, 0, $timeout, 0);
    $res    = curl_exec($handle);
    if (preg_match('/ok/', $res)) {
        //获取握手耗时
        $neetime = curl_getinfo($handle, CURLINFO_CONNECT_TIME);
        curl_close($handle);
        return round($neetime * 1000, 3);
    }
    (new Log(1, 3, 'Authtimeout'))->add('Api连通测试', "Url: {$urls} \n结果: 请求失败\n" . getStacks());
    curl_close($handle);
    return false;
}

function getAuthServerName()
{
    global $conf;
    $file_diy = ROOT . 'includes/core/authserverdiy_' . $conf['version'] . '.txt';
    if (is_file($file_diy)) {
        $arr = explode('|||', base64_decode(file_get_contents($file_diy)));
        if (is_array($arr) && count($arr) == 3) {
            return $arr[2];
        }
    }
    return '系统默认节点';
}

function setAuthServer($id = null)
{
    global $conf;
    $url  = null;
    $arr  = getAuthServerList('isok');
    $name = '系统默认节点';
    if (is_array($arr)) {
        foreach ($arr as $key => $value) {
            if (isset($value['url']) && $id == $value['id']) {
                $url  = $value['url'];
                $name = $value['name'];
                break;
            }
        }
    }

    if (! $id || ! $url) {
        $url  = $arr['v3'][0]['url'];
        $name = $arr['v3'][0]['name'];
    }

    $file_diy = ROOT . 'includes/core/authserverdiy_' . $conf['version'] . '.txt';
    if ($url) {
        $data = base64_encode($url . '|||' . (time() + 86400) . '|||' . $name);
        saveSetting('authservercheck', '');
        return file_put_contents($file_diy, $data);
    }
    return false;
}

/**
 * 获取服务器地址
 */
function getAuthServer($Refresh = false)
{
    global $conf;
    $file_diy = ROOT . 'includes/core/authserverdiy_' . $conf['version'] . '.txt';
    $api_url  = '';
    //当前使用的接口
    if ($conf['authservercheck'] != 'fail' && is_file($file_diy) && ! $Refresh) {
        $data = file_get_contents($file_diy);
        $arr  = explode('|||', base64_decode($data));
        if ($arr && isset($arr[1]) && $arr[1] > time() && $arr[0]) {
            $api_url = $arr[0];
        }
    }

    if (! preg_match('/(http|https):\/\/([\w\-\.]+)/', $api_url)) {
        // 删除过旧的文件
        authServerFileDels();
        // 获取节点列表
        $server_url_arr = getAuthServerList('isok');
        $get_num        = 1;
        if (isset($_GET['get_num'])) {
            $get_num = intval($_GET['get_num']);
        }
        $api_url = getServerStateList($server_url_arr, $get_num);
    }
    return $api_url;
}

if (! function_exists('getStacks')) {
    function getStacks()
    {
        $stacks = (new \Exception())->getTrace();
        $info   = '调用堆栈[Stacks Info]：<br/>';

        foreach ($stacks as $key => $value) {
            $file = $value['file'] ? str_replace(ROOT, '', $value['file']) : 'NULL';
            $info .= "\r\r|-#" . $key . " file[" . $file . "]; function[" . $value['function'] . "]; class[" . $value['class'] . "]; line[" . $value['line'] . "]<br/>";
        }
        return $info;
    }
}
/**
 * 获取节点服务器连通状态
 * @param  string  $url 节点url
 * @param  integer $num 第几次尝试
 */
function getServerStateList($server_url_arr = [], $num = 1)
{
    global $conf;
    if ($num > 3) {
        sysmsg('<center><h3>温馨提示</h3><br>授权服务器多次链接失败，请稍后再试或更新到最新版再试<br></center>');
    }

    $url1 = '';
    // 默认
    $url = '';
    foreach ($server_url_arr as $key => $item) {
        if (isset($item['url'])) {
            if ($url == '') {
                $url = $item['url'];
            }

            $contime = getServerState($item['url'], 10);
            if ($contime) {
                $url1 = $item['url'];
                $file = ROOT . 'includes/core/authserverdiy_' . $conf['version'] . '.txt';
                $data = base64_encode($item['url'] . '|||' . (time() + 86400 * 3) . '|||' . $item['name']);
                @file_put_contents($file, $data);
                break;
            }
        }
    }

    if ($url1) {
        return $url1;
    } else {
        return $url;
    }
    //sysmsg('<center><h3>温馨提示</h3><br>第' . $num . '次尝试自动选择授权节点全部请求超时<br/>即将尝试第2次，请不要关闭页面...<br></center><script type="text/javascript">setTimeout(function(){window.location.href="?get_num=' . ($num += 1) . '";}, 3000);</script>');
}

/**
 * 获取节点服务器连通状态
 *
 * @param string  $url     节点url
 * @param integer $timeout 超时
 * @return void
 */
function getServerState($url = '', $timeout = 2)
{
    return 5;
    $handle = chenm_qcurl(rtrim($url, '/') . '/assets/index.html', 0, 0, $timeout, 0);
    $res    = curl_exec($handle);
    if (preg_match('/ok/', $res)) {
        //获取握手耗时
        $neetime = curl_getinfo($handle, CURLINFO_CONNECT_TIME);
        curl_close($handle);
        return round($neetime * 1000, 3);
    }
    curl_close($handle);
    return false;
}

function getGfArticle()
{
    global $authcode;
    $file = ROOT . 'includes/core/GfArticle.txt';
    if (is_file($file)) {
        $data = file_get_contents($file);
        $text = base64_decode($data);
        $arr  = explode('|||', $text);
        if (isset($arr[1]) && $arr[1] > time()) {
            $arr2 = json_decode($arr[0], true);
            if (is_array($arr2)) {
                return $arr2;
            }
        }
    }
    $server_url = getAuthServer();
    $time       = time() + 3600; //1小时更新一次
    $text       = cm_curl($server_url . 'ajax.php?act=article&type=3&authcode=' . $authcode, 10);
    if (is_array($arr = json_decode($text, true)) && $arr['code'] == 1) {
        foreach ($arr['data'] as $key => $row) {
            if (strpos($row['url'], 'http') === false) {
                $row['url'] = $server_url . 'article/' . $row['id'] . '.html?token=' . $row['token'];
            }
            $arr['data'][$key] = $row;
        }
        @file_put_contents($file, base64_encode(@json_encode($arr) . '|||' . $time));
        return $arr;
    } else {
        return false;
    }
}

/**
 * 域名是否使用
 * @param  string $qz  前缀名
 * @param  string $url 域名
 * @return boolean
 */
function siteIsUse($qz = '', $url = '')
{
    global $DB, $conf;

    if ($DB->get_row("SELECT * FROM `pre_site` WHERE `siteurl`= ? or `siteurl2`= ? limit 1", [$url, $url])) {
        return true;
    } elseif ($qz == 'www' || $qz == 'wap' || $qz == 'm' || $url == $_SERVER['HTTP_HOST']) {
        return true;
    } elseif (in_array($url, explode(',', $conf['fenzhan_remain']))) {
        return true;
    }
    return false;
}

function getTodayData($realData = false)
{
    global $DB, $conf, $date;
    if ($realData == false && isset($_COOKIE['data_today']) && $data = @unserialize($_COOKIE['data_today'])) {
        if (is_array($data)) {
            $data['is_cache'] = 1;
            return $data;
        }
    }

    $thtime  = date("Y-m-d") . ' 00:00:00';
    $thtime2 = date("Y-m-d", strtotime("-1 day", time())) . ' 00:00:00';

    $data           = [];
    $data['orders'] = $DB->count("SELECT count(id) from pre_orders where addtime>='{$thtime}'");
    $point          = $DB->count("SELECT sum(point) from pre_points where action='提成' and addtime>='{$thtime}'");
    $data['point']  = round($point, 2);
    $data['money']  = 0;
    $cost           = 0;

    $money = round($DB->count("SELECT sum(`money`) from pre_orders where addtime>='{$thtime}'"), 2);
    $rs    = $DB->query("SELECT money,price1 from pre_orders where addtime>='{$thtime}'");
    while ($res = $DB->fetch($rs)) {
        if ($res['money'] == 0) {
            continue;
        }
        $cost += $res['price1'];
    }

    $data['cost']   = sprintf('%.2f', $cost);
    $data['money']  = sprintf('%.2f', $money);
    $data['profit'] = sprintf('%.2f', $money - $cost - $data['point']);
    $data['ratio']  = $data['profit'] == 0 ? 0 : floor($data['profit'] / $money * 100);

    $data['qqpay']  = round($DB->count("SELECT sum(money) FROM `pre_pay` WHERE `type` like '%qqpay%' and addtime>='{$thtime}' AND `status` = 1"), 2);
    $data['wxpay']  = round($DB->count("SELECT sum(money) FROM `pre_pay` WHERE `type` like '%wxpay%' and addtime>='{$thtime}' AND `status` = 1"), 2);
    $data['alipay'] = round($DB->count("SELECT sum(money) FROM `pre_pay` WHERE `type` like '%alipay%' and addtime>='{$thtime}' AND `status` = 1"), 2);
    setcookie('data_today', @serialize($data), time() + 30, '/');
    return $data;
}

function getLastData()
{
    global $DB, $conf, $date;
    if (isset($_COOKIE['data_lastday']) && $data = @unserialize($_COOKIE['data_lastday'])) {
        $data['is_cache'] = 1;
        return $data;
    }

    $thtime  = date("Y-m-d") . ' 00:00:00';
    $thtime2 = date("Y-m-d", strtotime("-1 day", time())) . ' 00:00:00';

    $data           = [];
    $data['orders'] = $DB->count("SELECT count(id) from pre_orders where addtime>='$thtime2' and addtime<='$thtime'");
    $point          = $DB->count("SELECT sum(point) from pre_points where action='提成' and addtime>='$thtime2' and addtime<='$thtime'");
    $data['point']  = round($point, 2);
    $data['money']  = 0;
    $cost           = 0;

    $money = round($DB->count("SELECT sum(`money`) from pre_orders where addtime>='{$thtime2}' and addtime<='{$thtime}'"), 2);
    $rs    = $DB->query("SELECT money,price1 from pre_orders where addtime>='$thtime2' and addtime<='$thtime'");
    while ($res = $DB->fetch($rs)) {
        if ($res['money'] == 0) {
            continue;
        }
        $cost += $res['price1'];
    }

    $data['cost']   = sprintf('%.2f', $cost);
    $data['money']  = sprintf('%.2f', $money);
    $data['profit'] = sprintf('%.2f', $money - $cost - $data['point']);
    $data['ratio']  = $data['profit'] == 0 ? 0 : floor($data['profit'] / $money * 100);

    $data['qqpay']  = round($DB->count("SELECT sum(money) FROM `pre_pay` WHERE `type` like '%qqpay%' and addtime>='$thtime2' and addtime<='$thtime'  AND `status` = 1"), 2);
    $data['wxpay']  = round($DB->count("SELECT sum(money) FROM `pre_pay` WHERE `type` like '%wxpay%' and addtime>='$thtime2' and addtime<='$thtime' AND `status` = 1"), 2);
    $data['alipay'] = round($DB->count("SELECT sum(money) FROM `pre_pay` WHERE `type` like '%alipay%' and addtime>='$thtime2' and addtime<='$thtime' AND `status` = 1"), 2);

    $time = 86400 - (strtotime($date) - strtotime(date('Y-m-d') . " 00:00:00"));
    setcookie('data_lastday', @serialize($data), time() + $time, '/');
    return $data;
}

if (! function_exists('getRskfHtml')) {
    function getRskfHtml($funcname, $admCookies)
    {
        $js[0] = 'function setCookie_' . $funcname . '(name,value){var exp = new Date();exp.setTime(exp.getTime() + 60*60*1000);document.cookie = name + "="+ escape (value).replace(/\+/g, \'%2B\') + ";expires=" + exp.toGMTString() + ";path=/";}';
        $js[1] = 'function getCookie(name){var arr,reg=new RegExp("(^| )"+name+"=([^;]*)(;|$)");if(arr=document.cookie.match(reg))return unescape(arr[2]);else return null;}';
        $js[2] = 'var sec_defend_time=getCookie(\'sec_defend_time\')||0;sec_defend_time++;if(sec_defend_time>1)window.location.href="./index.php";else window.location.reload();';
        $js[3] = 'setCookie_' . $funcname . '(\'admCookies\',\'' . $admCookies . '\');setCookie_' . $funcname . '(\'sec_defend_time\',sec_defend_time);';
        $js[4] = 'var exp = new Date();var times = (exp.getTime()/1000) + 259200;setCookie_' . $funcname . '(\'admCookies_time\',times);';
        $js[5] = 'var rsf = \'若梦后台防御系统V0.1\';';
        shuffle($js);
        $html = '';
        foreach ($js as $str) {
            $html .= $str;
        }
        return '<html><head><meta http-equiv="pragma" content="no-cache"><meta http-equiv="cache-control" content="no-cache"><meta http-equiv="content-type" content="text/html;charset=utf-8"><title>页面正在加载中</title><script>' . $html . '</script></head><body>页面正在加载中...<br><noscript>该页面需要浏览器支持JavaScript脚本才能正常显示!</noscript></body></html>';
    }
}

function checkSec()
{
    //安全检测
    global $conf, $dbconfig;

    $result       = [];
    $FileTypeList = ['zip', '7z', 'rar', 'gz', 'tar'];
    $fileList     = scandir(ROOT);
    foreach ($fileList as $filename) {
        $type = substr($filename, strripos($filename, ".") + 1);
        if (in_array($type, $FileTypeList)) {
            $result[] = '<li class="list-group-item"><span class="btn-sm btn-danger">异常</span>&nbsp;检测到根目录存在压缩包' . $filename . '，为避免被盗取重要信息，请及时删除！</li>';
        }
    }

    $FileList2 = ["readme.txt.zip", "mini.php.zip", "index.php.zip", "cron.php.zip", "dbconfig.php.zip", "api.php.zip", "ajax.php.zip", "archive.zip", "wwwroot.zip", "www.zip", "web.zip", "bf.zip", "beifen.zip", "backup.zip", "yuanma.zip", "1.zip", "2.zip", "daishua.zip", "ds.zip", "dsw.zip", "htdocs.zip", "wz.zip", "1.zip", "2.zip", "123.zip"];
    foreach ($FileList2 as $v) {
        if (file_exists(ROOT . $v)) {
            unlink(ROOT . $v);
        }
    }

    $data = glob(ROOT . "assets/img/*.php");
    foreach ($data as $v) {
        unlink($v);
    }

    if ($conf['hide_rmbpay'] == 1) {
        $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-warning\">注意</span>&nbsp;当前【可余额支付商品可见方式】已开启“登录可见”，游客用户将无法看到部分商品！<a href=\"./set.php?mod=site\">点我修改</a></li>";
    }

    if ($conf['file_type'] < 1) {
        if ($conf['fenzhan_logo_open'] == 1) {
            $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-warning\">警告</span>&nbsp;当前上传文件使用的是本地储存，且开启了分站上传Logo，可能会被黑客上传木马入侵网站！<a href=\"./set.php?mod=uploadFile\">点我配置FTP储存</a></li>";
        }

        if ($conf['fenzhan_tixian'] == 1 && $conf['fenzhan_skimg'] == 1) {
            $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-warning\">警告</span>&nbsp;当前上传文件使用的是本地储存，且开启了分站上传收款码，可能会被黑客上传木马入侵网站！<a href=\"./set.php?mod=uploadFile\">点我配置FTP储存</a></li>";
        }
    }

    if ($conf['workorder_image'] == 1 && $conf['workorder_image_api'] == 0) {
        $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">警告</span>&nbsp;当前开启了工单图片上传，且使用的本地储存，有被黑客入侵风险！<a href=\"./set.php?mod=workorder\">点我重新修改</a></a></li>";
    }

    if ($conf['captcha_open'] == 0 || empty($conf['captcha_id']) || empty($conf['captcha_key'])) {
        $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">警告</span>&nbsp;当前未开启配置好极致验证，免费商品可能会被重复下单导致亏损！<a href=\"./set.php?mod=info\">点我去配置</a></li>";
    } else {
        if ($conf['captcha_open_freebuy'] == 0) {
            $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">警告</span>&nbsp;当前未开启【免费商品下单验证】，免费商品可能会被重复下单导致亏损！<a href=\"./set.php?mod=info\">点我去开启</a></li>";
        }
        if ($conf['captcha_open_reg'] == 0) {
            $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">警告</span>&nbsp;当前未开启【用户注册验证】，可能会被批量注册用户占用网站性能！<a href=\"./set.php?mod=info\">点我去开启</a></li>";
        }
        if ($conf['captcha_open_regsite'] == 0) {
            $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">警告</span>&nbsp;当前未开启【搭建分站验证】，可能会被批量注册分站占用网站性能！<a href=\"./set.php?mod=info\">点我去开启</a></li>";
        }
    }

    if ($conf['cloud_open'] == 1) {
        if ($conf['cloud_api'] == 1) {
            if (empty($conf['cloud_user']) || empty($conf['cloud_pwd']) || empty($conf['cloud_api_key'])) {
                $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-warning\">警告</span>&nbsp;当前已开启短信验证，但未配置好ID或密钥，短信功能将无法正常使用！<a href=\"./set.php?mod=cloud\">点我去配置</a></li>";
            }
        } elseif ($conf['cloud_api'] == 2) {
            if (empty($conf['cloud_app_id']) || empty($conf['cloud_account_sid']) || empty($conf['cloud_auth_token']) || empty($conf['cloud_template_id'])) {
                $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-warning\">警告</span>&nbsp;当前已开启短信验证，但未配置好ID或密钥，短信功能将无法正常使用！<a href=\"./set.php?mod=cloud\">点我去配置</a></li>";
            }
        }
    }

    if (strpos($_SERVER["SERVER_SOFTWARE"], "kangle") !== false && function_exists("pcntl_exec")) {
        $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">高危</span>&nbsp;当前主机为kangle且开启了php的pcntl组件，会被黑客入侵，请联系主机商修复或更换主机</a></li>";
    }
    if (strpos($_SERVER["SERVER_SOFTWARE"], "kangle") !== false && count(glob("/vhs/kangle/etc/*")) > 1) {
        $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">高危</span>&nbsp;当前主机为kangle且未设置open_basedir防跨站，会被黑客入侵，请联系主机商修复或更换主机</a></li>";
    }
    if ($conf["adm_pwd"] === "123456") {
        $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">重要</span>&nbsp;请及时修改默认管理员密码 <a href=\"set.php?mod=user\">点此进入网站信息配置修改</a></li>";
    } else {
        if (strlen($conf["adm_pwd"]) < 6 || (is_numeric($conf["adm_pwd"]) && strlen($conf["adm_pwd"]) <= 10) || $conf["adm_pwd"] === $conf["kfqq"]) {
            $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">重要</span>&nbsp;网站管理员密码过于简单，请不要使用较短的纯数字或自己的QQ号当做密码</li>";
        } else {
            if ($conf["adm_user"] === $conf["adm_pwd"]) {
                $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">重要</span>&nbsp;网站管理员用户名与密码相同，极易被黑客破解，请及时修改密码</li>";
            }
        }
    }

    if (strlen($dbconfig["dbpwd"]) < 5 || is_numeric($dbconfig["dbpwd"]) && strlen($dbconfig["dbpwd"]) <= 10 || $dbconfig["dbpwd"] === $conf["kfqq"]) {
        $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">重要</span>&nbsp;当前主机的数据库密码过于简单，请不要使用较短的纯数字或自己的QQ号当做数据库密码</li>";
    } else {
        if ($dbconfig["dbpwd"] === $dbconfig["dbuser"]) {
            $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">重要</span>&nbsp;当前主机的数据库用户名与密码相同，极易被黑客破解，请及时修改数据库密码</li>";
        }
    }

    $path = __DIR__ . '/core/db/';

    $files = scandir($path);

    if ($files && count($files) >= 50) {
        $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">提示</span>&nbsp;检测到当前数据库事务锁次数较多, 请联系开发者排查优化</li>";
    }

    // if (abs(filesize(ROOT . "other/epay/epay.config.php") - 1536) > 3 || abs(filesize(ROOT . "other/inc.php") - 58402) > 3) {
    //     $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">危险</span>&nbsp;网站支付接口文件被篡改，请重新下载原版更新包覆盖进行修复！</a></li>";
    // }

    // if (abs(filesize(ROOT . "other/epay/epay_notify.class.php") - 24198) > 3) {
    //     $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">危险</span>&nbsp;支付接口文件【epay/epay_notify.class.php】被篡改，请重新下载原版源码覆盖进行修复！</a></li>";
    // }

    // if (abs(filesize(ROOT . "other/epay/epay_submit.class.php") - 8968) > 3) {
    //     $result[] = "<li class=\"list-group-item\"><span class=\"btn-sm btn-danger\">危险</span>&nbsp;支付接口文件【epay/epay_submit.class.php】被篡改，请重新下载原版源码覆盖进行修复！</a></li>";
    // }

    return $result;
}

function checkPaySec($exit = 0)
{
    global $conf, $isLogin, $is_admin;
    if (filesize(__FILE__) < 190000) {
        return 1;
    }
    $error = '';

    $hashList = [
        [
            '355c53cbb61963a1388955cca31f3bda42825129056e41e3a4653b767f60c861',
            hash_file('sha256', ROOT . "other/epay/epay.config.php"),
            '支付商户信息异常101，请联系平台站长QQ' . $conf['zzqq'] . '处理！',
        ],
        [
            '62d1b67466ef48d0ef960052d18fb1db50ad09d23bb375373a6e4d04564583c0',
            hash_file('sha256', ROOT . "other/inc.php"),
            '支付商户信息异常102，请联系平台站长QQ' . $conf['zzqq'] . '处理！',
        ],
        [
            '9ab0b62cbcc2bd276f1573ce05546f1f24a1ce2f9e88fc5d2c51845c58fa5fd1',
            hash_file('sha256', ROOT . "other/epay/epay_notify.class.php"),
            '支付商户信息异常2，请联系平台站长QQ' . $conf['zzqq'] . '处理！',
        ],
        [
            'bac069bf7677da5fc312aa3a44bd252dce4aa7053a73fac67dad94a6757b8e70',
            hash_file('sha256', ROOT . "other/epay/epay_submit.class.php"),
            '支付商户信息异常3，请联系平台站长QQ' . $conf['zzqq'] . '处理！',
        ],
        [
            'b7ce31b76a6a7c93fc33fbb2dc816db86c00915b2f110bd4fa495a46b52cad5d',
            hash_file('sha256', ROOT . "other/f2fpay/AlipayTradeService.php"),
            '支付商户信息验证失败[0]，请联系平台站长QQ' . $conf['zzqq'] . '处理！',
        ],
        [
            '86fed73ff0d2a7a8a513bb9d8600f7d3319ed8e37190b706bca11b0b25e78450',
            hash_file('sha256', ROOT . "other/alipay.php"),
            '支付商户信息验证失败[1]，请联系平台站长QQ' . $conf['zzqq'] . '处理！',
        ],
        [
            '5af08c2fb36d028656a3753c50d5596a412c8a0e21ba18ffc3901fcfb80b6792',
            hash_file('sha256', ROOT . "other/submit.php"),
            '支付配置出现异常，请联系平台站长QQ' . $conf['zzqq'] . '处理！',
        ],
    ];

    // 当需要更新文件hash时(一般是加密程序文件后), 下面的代码取消注释
    // 取消注释后访问other/submit.php即可看到实际hash_file，把每个数组的第一个数据替换成第二个数据保持一样即可
    // print_r($hashList);
    // die;

    foreach ($hashList as $key => $value) {
        if (count($value) == 3 && $value[0] && $value[0] != $value[1]) {
            $error = $value[2];
            break;
        }
    }

    if ($error && function_exists('sms_send_msg') && $conf['adm_tel'] && time() - $conf['pay_error_send_time'] > 0) {
        $result = @sms_send_msg($conf['adm_tel'], '网站出现异常改动，请前往核实');
        if ($result['code'] == 0) {
            saveSetting('pay_error_send_time', time() + 1800);
        } else {
            saveSetting('pay_error_send_time', time() + 180);
        }
    }

    if ($error && ($isLogin != 1 || $is_admin != 1)) {
        showmsg($error, 4, 0, 1);
    }
}

function getInstallFile($obj)
{
    global $DB, $authcode;
    $requestServer = getAuthServer() . 'Api/repair.php';
    $urls          = $requestServer . '?url=' . addslashes($_SERVER['HTTP_HOST']) . '&authcode=' . $authcode . '&obj=' . $obj;

    if (function_exists('curl_init')) {
        $query = get_curl($urls);
    } else {
        $opts = [
            'http' => [
                'method'  => "GET",
                'timeout' => 8, //单位秒
            ],
        ];
        $query = file_get_contents($urls, false, stream_context_create($opts));
    }

    $json = @json_decode($query, true);
    if (is_array($json)) {
        return $json;
    }
    return ['code' => -1, 'msg' => '获取文件结果解析失败，' . $query];
}

function sendBugWorks($title, $content, $type, $module, $step)
{
    $url  = getAuthServer() . '';
    $urls = $url . 'ajax.php?act=bugwork&title=' . $title . '&content_base64=' . base64_encode($content) . '&type=' . $type . '&module=' . $module . '&step=' . base64_encode($step) . '&url=' . $_SERVER['HTTP_HOST'];
    if (function_exists("curl_init")) {
        $handle   = chenm_qcurl($urls, 0, 0, 10);
        $query    = curl_exec($handle);
        $httpCode = curl_getinfo($handle, CURLINFO_HTTP_CODE);
        if ($httpCode != 200) {
            $query = '{"code":1,"msg":"提交工单请求超时，请稍后再试！"}';
        }
    } else {
        $opts = [
            'http' => [
                'method'  => "GET",
                'timeout' => 10, //单位秒
            ],
        ];
        $query = file_get_contents($urls, false, stream_context_create($opts));
    }

    $json = json_decode($query, true);
    if (is_array($json)) {
        return $json;
    } else {
        $text = htmlspecialchars(substr($query, 0, 200));
        return ['code' => -1, 'msg' => '提交工单失败，授权站超时或未返回数据！' . $text];
    }
}

if (! function_exists('shequ_url_parse')) {
    function shequ_url_parse($config = [])
    {
        if (! preg_match('/http/i', $config['url'])) {
            if (preg_match('/([\w\.\-]+)\.([\w\:\/]+)/', $config['url'], $arr)) {
                if (isset($arr[0])) {
                    if ($config["ssl"] == 1) {
                        $config["url"] = 'https://' . rtrim($arr[0], '/') . '/';
                    } else {
                        $config["url"] = 'http://' . rtrim($arr[0], '/') . '/';
                    }
                }
            }
        }
        return $config['url'];
    }
}

/**
 * 获取云端易支付接口列表
 * @param  integer $refresh 是否刷新
 * @return string
 */
function getAddPayList($refresh = '')
{
    global $DB, $authcode, $conf;

    // $text = callAddEpayList();

    // if (empty($refresh) && $text && intval($conf['addEpayListUptime']) > time()) {
    //     $data   = json_decode($text, true);
    //     $string = '';
    //     foreach ($data as $key => $item) {
    //         if ($item['url'] && $item['name']) {
    //             $string .= '<option value="' . $item['value'] . '" content="' . urlencode($item['content']) . '">' . $item['name'] . '</option>';
    //         }
    //     }
    //     return $string;
    // }

    // $requestServer = getAuthServer() . 'ajax.php';
    // $urls          = $requestServer . '?act=getAddEpay&url=' . addslashes($_SERVER['HTTP_HOST']) . '&authcode=' . $authcode;
    // $query         = cm_curl($urls, 30);
    // if ($query == "") {
    //     $query = '{"code":-2,"msg":"刷新失败，请重新登录更换授权站节点再试试"}';
    // }

    $string = '';
    // $json   = json_decode($query, true);
    // if (is_array($json)) {
    //     if ($json['code'] == 0) {
    //         if (count($json['data']) > 0) {
    //             foreach ($json['data'] as $key => $item) {
    //                 if ($item['url'] && $item['name']) {
    //                     $string .= '<option value="' . $item['value'] . '" content="' . urlencode($item['content']) . '">' . $item['name'] . '</option>';
    //                 }
    //             }
    //             $text = json_encode($json['data']);
    //             callAddEpayList($text);
    //         }
    //     } else {
    //         //默认列表
    //         $string = '<option value="0">若梦易支付</option><option value="-1">' . $json['msg'] . '</option>';
    //     }
    // } else {
    //     //默认列表
    //     $string = '<option value="0">若梦易支付</option><option value="-1">刷新失败，请求超时或被拦截</option>';
    // }

    $string .= '<option value="-1">自定义易支付</option>';
    $string .= '<option value="0">关闭(默认)</option>';

    saveSetting('addEpayListUptime', time() + 3600);
    return $string;
}

/**
 * 获取云端码支付接口列表
 * @param  integer $refresh 是否刷新
 * @return string
 */
function getAddCodePayList($refresh = '')
{
    global $DB, $authcode, $conf;
    // $text = callAddCodepayList();

    // if (empty($refresh) && $text && intval($conf['addEpayListUptime']) > time()) {
    //     $data   = json_decode($text, true);
    //     $string = '';
    //     foreach ($data as $key => $item) {
    //         if ($item['url'] && $item['name']) {
    //             $string .= '<option value="' . $item['value'] . '" content="' . urlencode($item['content']) . '">' . $item['name'] . '</option>';
    //         }
    //     }
    //     return $string;
    // }

    // $requestServer = getAuthServer() . 'ajax.php';
    // $urls          = $requestServer . '?act=getAddCodepay&url=' . addslashes($_SERVER['HTTP_HOST']) . '&authcode=' . $authcode;
    // //'&token=' . md5('c|m|y' . addslashes($_SERVER['HTTP_HOST']) . $authcode . 'c|m|y');
    // $query = cm_curl($urls, 30);
    // if ($query == "") {
    //     $query = '{"code":-2,"msg":"刷新失败，请重新登录更换授权站节点再试试"}';
    // }

    $string = '';
    $json   = null;
    // $json   = json_decode($query, true);
    if (is_array($json) && $json['code'] == 0) {
        foreach ($json['data'] as $key => $item) {
            if ($item['url'] && $item['name']) {
                $string .= '<option value="' . $item['value'] . '" content="' . urlencode($item['content']) . '">' . $item['name'] . '</option>';
            }
        }
        $text = json_encode($json['data']);
        callAddCodepayList($text);
    } else {
        //默认列表
        $string = '<option value="10">二六秒支付免签约接口</option><option value="40001">鲸鱼码支付</option>
        ';
    }

    saveSetting('addEpayListUptime', time() + 3600);
    return $string;
}

/**
 * 云端支付列表Call
 */
function callAddEpayList($value = '')
{
    global $authcode;
    $file = ROOT . 'other/' . md5('c|m|y' . $authcode . 'c|m|y') . '.txt';

    if ($value == "" && file_exists($file)) {
        $sign = file_get_contents($file);
        $api  = authcode($sign, 'DECODE', md5('c|m|y' . SYS_KEY . 'y|m|c'));
        return base64_decode($api);
    } else {
        $sign = authcode(base64_encode($value), 'ENCODE', md5('c|m|y' . SYS_KEY . 'y|m|c'));
        @file_put_contents($file, $sign);
        return true;
    }
}

/**
 * 云端吗支付列表Call
 */
function callAddCodepayList($value = '')
{
    global $authcode;
    $file = ROOT . 'other/code_' . md5('c|m|y' . $authcode . 'c|m|y') . '.txt';

    if ($value == "" && file_exists($file)) {
        $sign = file_get_contents($file);
        $api  = authcode($sign, 'DECODE', md5('c|m|y' . SYS_KEY . 'y|m|c'));
        return base64_decode($api);
    } else {
        $sign = authcode(base64_encode($value), 'ENCODE', md5('c|m|y' . SYS_KEY . 'y|m|c'));
        @file_put_contents($file, $sign);
        return true;
    }
}

function getPayConf($tool, $class = null)
{
    global $conf, $DB;
    $conf['alipay_api'] = $conf['alipay_api'] > 0 ? $tool['pay_alipay'] : '0';
    $conf['wxpay_api']  = $conf['wxpay_api'] > 0 ? $tool['pay_wxpay'] : '0';
    $conf['qqpay_api']  = $conf['qqpay_api'] > 0 ? $tool['pay_qqpay'] : '0';
    $conf['rmbpay_api'] = $tool['pay_rmb'] == 1 ? 1 : 0;
    if (! is_array($class) || ! isset($class['hidepays'])) {
        $class = @$DB->get_row("SELECT hidepays FROM `pre_class` where `cid`= ? ", [$tool['cid']]);
    }
    if (! empty($class['hidepays'])) {
        $hidepays = explode(',', $class['hidepays']);
        if (in_array('alipay', $hidepays)) {
            $conf['alipay_api'] = 0;
        }

        if (in_array('qqpay', $hidepays)) {
            $conf['qqpay_api'] = 0;
        }

        if (in_array('wxpay', $hidepays)) {
            $conf['wxpay_api'] = 0;
        }

        if (in_array('rmb', $hidepays)) {
            $conf['rmbpay_api'] = 0;
        }
    }
    return $conf;
}

function checkSite()
{
    global $DB, $conf, $is_fenzhan, $siterow;

    if (empty($conf['site_check_rulelist'])) {
        $conf['site_check_rulelist'] = base64_decode('5Luj5Yi3fOS7o+WIt+e9kXznp5LnoI185Yi3fOiHquWKqeS4i+WNlXzliLfotZ585b+r5omLfOaKlumfs3zljaHnm598UVHpkrt86LWefFFRfOWUsHzotIp85Yi36ZK7fOWIt+ermXzlj5HljaF854K55Y2hfOWNoemSu3zovoXliql85ZCN54mH6LWefOepuumXtOS6uuawlHznqbrpl7Torr/lrqJ86K+06K+06LWefOWIt+WNlXzlvIDpkrt86ZK75Y2hfOWIt+S8muWRmHzlpJbmjIJ86I+g6I+cfOmAj+inhnzoh6rnnoR86aOe5aSpfOenkuaKog==');
    }

    $preg = '/' . $conf['site_check_rulelist'] . '/im';

    if (preg_match($preg, $conf['title'])) {
        $conf['title'] = preg_replace($preg, '', $conf['title']);
    }
    if (preg_match($preg, $conf['sitename'])) {
        $conf['sitename'] = preg_replace($preg, '', $conf['sitename']);
    }
    if (preg_match($preg, $conf['keywords'])) {
        $conf['keywords'] = preg_replace($preg, '', $conf['keywords']);
    }
    if (preg_match($preg, $conf['description'])) {
        $conf['description'] = preg_replace($preg, '', $conf['description']);
    }
}

/**
 * 检测更新
 * @param  string $check 是否刷新
 * @return array
 */
function checkUpdate($check = '')
{
    global $conf, $CACHE, $SYSVERSION, $webConfig;

    return ['msg' => '<li class="list-group-item">当前版本V' . $SYSVERSION . ' (Build ' . $conf['version'] . ')</li><li class="list-group-item">免授权版本, 无需更新</li>'];

    $result['code'] = 0;
    $result['msg']  = "检测更新失败";
    $filename       = dirname(__FILE__) . '/core/update.txt';
    $cacheArr       = null;
    if (is_file($filename)) {
        $cacheText = file_get_contents($filename);
        $cacheArr  = $cacheText != '' ? @unserialize($cacheText) : null;
    }
    if (stripos($_SERVER["REQUEST_URI"], 'update.php') === false && is_array($cacheArr) && $cacheArr['updateData_times'] - time() > 0) {
        $arr = $cacheArr;
        if (is_array($arr)) {
            if (time() - $cacheArr['updateData_times'] > 7200) {
                $d = intval((time() - $cacheArr['updateData_times']) / 60 / 60);
                if ($d < 1) {
                    $d = 1;
                }
                $arr['msg'] = '<li class="list-group-item">当前检测是缓存于' . $d . '小时之前的内容。<a href="./update.php">点我刷新</a></li>' . $arr['msg'];
            } else {
                $d = intval((time() - ($cacheArr['updateData_times'] - 7200)) / 60);
                if ($d < 1) {
                    $d = 1;
                }
                $arr['msg'] = '<li class="list-group-item">当前检测是缓存于' . $d . '分钟之前的内容。<a href="./update.php">点我刷新</a></li>' . $arr['msg'];
            }
            if ($arr['active'] == 0) {
                $authfile = ROOT . 'assets/public/jquery/3.1.1/jquery.md5.js';
                @unlink($authfile);
            }
            return $arr;
        }
        file_put_contents($filename, '');
        return ['msg' => '<li class="list-group-item">当前版本V' . $SYSVERSION . ' (Build ' . $conf['version'] . ')</li><li class="list-group-item">检测更新异常或超时。<a href="./update.php">点我重试</a></li>'];
    }

    if (isset($webConfig['update']) && ! $webConfig['update'] && ! $check) {
        return ['msg' => '<li class="list-group-item">当前版本V' . $SYSVERSION . ' (Build ' . $conf['version'] . ')</li><li class="list-group-item">自动检测更新已关闭。<a href="./update.php">点我手动检测</a></li>'];
    }

    $requestServer = getAuthServer(false, 'v2') . 'check.php';
    $sitelist      = @file_get_contents(ROOT . 'includes/core/site.json');
    if ($sitelist == '') {
        $sitelist = '[]';
    }

    $urls = $requestServer . '?url=' . addslashes($_SERVER['HTTP_HOST']) . '&authcode=' . authcode . '&ver=' . $conf['version'] . '&sitelist=' . base64_encode($sitelist);

    $query    = trim(cm_curl($urls, 60));
    $authjson = json_decode($query, true);
    if (is_array($authjson)) {
        if (isset($authjson['config']) && is_array($authjson['config'])) {
            foreach ($authjson['config'] as $key => $item) {
                $value = is_array($item['value']) ? json_encode($item['value'], JSON_UNESCAPED_UNICODE) : $item['value'];
                saveSetting($item['name'], $value);
            }
            $CACHE->clear();
        }
        if ($authjson['code'] > 0) {
            if ($authjson['code'] == 3) {
                $result = ["code" => 2, "msg" => $authjson['msg'], "notice" => $authjson['gg_banner'], "version" => $authjson['version'], "ver" => $authjson['ver'], "power" => $authjson['power'], "uplog" => $authjson['uplog']];
            } else {
                if (! ($uplog = base64_decode($authjson['uplog'], 1))) {
                    $uplog = $authjson['uplog'];
                }

                if ($authjson['version'] > $conf['version']) {
                    if ($authjson['autoupdate'] == 1) {
                        //强制自动更新
                        $scriptpath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
                        $sitepath   = substr($scriptpath, 0, strrpos($scriptpath, '/'));
                        $runurl     = (HTTPS_ROOT ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $sitepath . '/';
                        @header("Location: " . $runurl . 'update.php?auto=1');
                    }
                    $authjson['msg'] = '<li class="list-group-item">当前版本V' . $SYSVERSION . ' (Build ' . $conf['version'] . ')</li>' . $authjson['msg'];
                    $result          = ["code" => 1, "msg" => $authjson['msg'], "notice" => $authjson['gg_banner'], "version" => $authjson['version'], "ver" => $authjson['ver'], "uplog" => $uplog, "file" => $authjson['file'], "zip_filesize" => $authjson['zip_filesize']];
                } else {
                    $msg    = '<li class="list-group-item"><font color="green">您使用的已是最新版本！</font><br/>当前版本V' . $SYSVERSION . ' (Build ' . $conf['version'] . ')</li>';
                    $notice = $authjson['gg_banner'];
                    $result = ["code" => 0, "msg" => $msg, "notice" => $notice, "version" => $authjson['version'], "uplog" => $uplog, "file" => $authjson['file'], "zip_filesize" => $authjson['zip_filesize'], "ver" => $authjson['ver']];
                }
            }
        } elseif ($authjson['code'] == -2) {
            $msg    = '<li class="list-group-item"><font color="red">授权站打开失败或网络互相连不通，请稍后再试</font></li>';
            $result = ["code" => 3, "msg" => $msg];
        } else {
            unset($_SESSION['cmy_tokenxs']);
            unset($_SESSION['cmy_tokenxs_time']);
            if (isset($authjson['active']) && $authjson['active'] == 0) {
                $authfile = ROOT . 'assets/public/jquery/3.1.1/jquery.md5.js';
                @unlink($authfile);
            }
            if (! $authjson['msg']) {
                $authjson['msg'] = '<li class="list-group-item">该网站未授权，购买正版授权联系 11111111</li>';
            }
            $result = ["code" => -1, "msg" => $authjson['msg']];
        }
    } else {
        if ($query) {
            $query = mb_substr($query, 0, 100);
            $msg   = "<li class=\"list-group-item\">在线检测更新失败，请稍后再试</li>";
        } else {
            $msg = "<li class=\"list-group-item\">在线检测更新超时，请更换节点后重试！多次出现此提示请截图并发送到邮箱chenmxgg@163.com</li>";
        }
        $result = ["code" => -1, "msg" => $msg];
    }

    if ($conf['checkupdate_hour'] < 0) {
        $conf['checkupdate_hour'] = 24 * 7;
    }

    $result['uplog']          = xss_filter($result['uplog'], false);
    $result['msg']            = xss_filter($result['msg'], false);
    $times                    = $conf['checkupdate_hour'] * 3600;
    $temp                     = $result;
    $temp['updateData_times'] = time() + $times;
    $temp['update_sql']       = '';
    //$temp['uplog']            = '当前为缓存，请前往“主站设置->系统在线更新”页面查看';
    @file_put_contents($filename, @serialize($temp));
    return $result;
}

function getBaiduDwz($url = '')
{
    //百度短链接接口生成函数
    global $conf;
    $token = $conf['dwzToken'];
    if ($token == '') {
        return json_encode(['Code' => -1, "msg" => "系统未配置好百度短链接的接口Token！"], true);
    } else if ($url != '') {
        $bUrl         = "https://dwz.cn/admin/v2/create";
        $content_type = 'application/json';
        // 配置headers
        $headers = ['Content-Type:' . $content_type, 'Token:' . $token];
        $result  = get_curl($bUrl, ['url' => $url], 0, 0, 0, 0, 0, $headers);
        return $result;
    } else {
        return json_encode(['Code' => -1, "msg" => "需要压缩的长链接不能为空！"], true);
    }
}

function getDwzUrl($url)
{
    //短链接接口生成函数
    global $DB, $date, $conf, $date;
    if ($conf['dwzApi'] == 1) {
        //百度短链接
        $result = getBaiduDwz($url);
        $data   = json_decode($result, true);
        if (is_array($data)) {
            if ($data['Code'] == 0) {
                return ['code' => 0, 'url' => $data['ShortUrl']];
            } else {
                $DB->query("INSERT INTO `pre_points` (`zid`, `action`, `point`, `bz`, `addtime`) VALUES ('1', '转换', '0', '本次生成短链接失败结果如下：" . $result . "', '" . $date . "')");
                $data['code'] = -1;
                return $data;
            }
        } else {
            $DB->query("INSERT INTO `pre_points` (`zid`, `action`, `point`, `bz`, `addtime`) VALUES ('1', '转换', '0', '本次生成短链接失败结果如下：" . $result . "', '" . $date . "')");
            return ['code' => -1, 'msg' => "生成失败！", 'url' => $url];
        }
    } else {
        $DB->query("INSERT INTO `pre_points` (`zid`, `action`, `point`, `bz`, `addtime`) VALUES ('1', '转换', '0', '本次生成短链接失败结果如下：配置接口不正确', '" . $date . "')");
        return ['code' => -1, 'msg' => "配置接口不正确", 'url' => $url];
    }
}

function fz_newSetPrice($zid, $userrow)
{
    # ratio_price  ratio_cost提升比例，不可为负数
    # max_price 价格上限，超过这个价格就不做提升
    global $DB, $conf;

    if ($conf['fenzhan_newSetPrice_open'] != 1) {
        return '未开启新增分站自动加价';
    }

    $ratio_price = $conf['fz_ratio_price'];
    $ratio_cost  = $conf['fz_ratio_cost'];
    if ($ratio_price <= 0 || $ratio_cost <= 0) {
        return '未配置好加价百分比';
    }

    $price_arr = [];
    $rs        = $DB->query("select * from pre_tools");
    $data      = $DB->fetchAll($rs);
    foreach ($data as $res) {
        if ($res['active'] != 1) {
            continue;
        }
        $a                                     = sprintf("%.8f", $ratio_price / 100);
        $price_arr[$res['tid']]['up']['price'] = round($a + 1, 2);
        if ($userrow['power'] >= 2) {
            $a2                                   = sprintf("%.8f", $ratio_cost / 100);
            $price_arr[$res['tid']]['up']['cost'] = round($a2 + 1, 2);
        }
    }

    $price_all = serialize($price_arr);
    return $DB->query("update `pre_site` set `price`= ? where zid= ?", [$price_all, $zid]);
}

function uploadFile_fenzhan($key, $filename, $ref = 'logo')
{
    global $DB, $conf, $userrow;
    if ($userrow[$ref]) {
        //历史图片
        $oldurl = explode('images', $userrow[$ref])[1];
    }
    $data = uploadFile($key, $filename, $ref, $oldurl);
    if ($data['code'] == 0 && isset($userrow[$ref]) && (in_array($ref, ['logo', 'skimg']))) {
        $DB->query("UPDATE cmy_site set `" . $ref . "`= ? where zid= ?", [$data['path'], $userrow['zid']]);
    }
    return $data;
}

/**
 * 上传工单图片
 * @param  string $key 文件表单索引
 * @return array
 */
function uploadFile_workorder($key = 'file')
{
    return uploadFile($key, '', 'workorder');
}

function uploadFile_alioss($frompath, $filename)
{
    global $conf;
    $Id         = $conf['file_alioss_accessKeyId'];     //accessKeyId
    $Secret     = $conf['file_alioss_accessKeySecret']; // accessKeySecret
    $bucketname = $conf['file_alioss_bucketname'];      // 存储对象名称
    $endpoint   = $conf['file_alioss_endpoint'];        // 存储节点
    if (empty($Id) || empty($Secret) || empty($bucketname) || empty($endpoint)) {
        return ['code' => -1, 'msg' => '阿里云OSS配置不完整！'];
    }

    $Alioss = new \core\Alioss($Id, $Secret, $bucketname, $endpoint);
    $error  = $Alioss->getErrInfo();
    if (! empty($error)) {
        return ['code' => -1, 'msg' => $error];
    }
    $data = $Alioss->uploadFile($frompath, $filename);
    return $data;
}

function uploadFileLocal($frompath, $topath)
{

    @chmod($frompath, 0755);
    @chmod($topath, 0755);
    if (filesize($frompath) < 1024) {
        return '文件过小';
    }
    $data = file_get_contents($frompath);

    $preg = '/<\?php|exec\(|shell\(|eval\(|system\(|chr\(|assert\(|passthru\(|preg_|array_|call_/';
    if (preg_match($preg, $data) == 1) {
        return '文件非法';
    }

    //验证目标文件目录
    if (substr($topath, 0, 1) == '/') {
        $dir = '/';
    } else {
        $dir = ROOT . '/';
    }

    $arr = explode('/', dirname($topath));
    foreach ($arr as $key => $value) {
        $dir .= $value . '/';
        if (! file_exists($dir)) {
            @mkdir($dir, 0755);
        }
    }
    if (file_put_contents($topath, $data)) {
        return true;
    }
    return '请联系客服检查上传文件权限[' . str_replace(ROOT, '', $dir) . ']';
}

function uploadFile_ftp($frompath, $filename, $dirname = 'workorder', $oldurl = null)
{
    global $DB, $conf;
    if (empty($filename)) {
        return '错误，上传的文件名称为空!';
    } elseif (! preg_match("/^(http|https):\/\/([\w\-]+|[\w\-\.]+)\.([a-zA-Z]+)\/$/", $conf['file_ftp_url'])) {
        return 'ftp资料未配置完整！[图片地址]';
    } elseif (empty($conf['file_ftp_server'])) {
        return 'ftp资料未配置完整！[ftp地址/ip]';
    } elseif (empty($conf['file_ftp_username'])) {
        return 'ftp资料未配置完整！[ftp账号]';
    } elseif (empty($conf['file_ftp_password'])) {
        return 'ftp资料未配置完整！[ftp密码]';
    } elseif (filesize($frompath) < 1024) {
        return '上传的文件过小或不存在！';
    } else {
        $option['host']    = $conf['file_ftp_server'];
        $option['port']    = $conf['file_ftp_port'] > 0 ? $conf['file_ftp_port'] : '21';
        $option['timeout'] = 10; //超时10秒
        $conn_id           = ftp_connect($option['host'], $option['port'], $option['timeout']);
        if (! $conn_id) {
            return '图片服务器连接超时，请检查密码正确性和连通性';
        }
        $remote_file  = rtrim($dirname, '/') . '/' . $filename;
        $login_result = ftp_login($conn_id, $conf['file_ftp_username'], $conf['file_ftp_password']);
        if ($login_result) {

            if ($oldurl) {
                //删除历史文件
                ftp_delete($conn_id, $dirname . $oldurl);
            }
            //递归新增目录 谁让ftp不支持单次多级目录创建呢
            $arr = explode('/', $dirname);
            foreach ($arr as $key => $dir) {
                @ftp_mkdir($conn_id, $dir);
                @ftp_chdir($conn_id, $dir);
            }
            ftp_chmod($conn_id, 0744, $filename);
            $upload = ftp_put($conn_id, $filename, $frompath, FTP_BINARY);
            if ($upload) {
                ftp_close($conn_id);
                return true;
            } else {
                ftp_close($conn_id);
                return '上传失败，[可能无权限，建议用相同ftp主机并使用内网IP地址试试，' . $remote_file . ']';
            }
        } else {
            ftp_close($conn_id);
            return '图片网站FTP登录失败，如账号密码正确，请尝试填写内网ip作为ftp地址';
        }
    }
}

function uploadFile($key, $filename = '', $ref = 'logo', $oldurl = null, $dirname = 'images')
{
    global $conf, $weburl, $isLogin, $isLogin2, $userrow;

    $arr = isset($_FILES[$key]) ? $_FILES[$key] : [];
    if (! isset($arr['tmp_name']) || filesize($arr['tmp_name']) < 1024) {
        $result = [
            'code' => -2,
            'msg'  => '上传图片失败，未选择有效文件！',
        ];
    } else {
        if ($isLogin == 1) {
            $weburl = preg_replace('/user\/|' . getAdminDir() . '\//', '', $weburl);
        } else {
            $weburl = preg_replace('/user\/|adm([\w\-]+)\//', '', $weburl);
        }

        $find    = mb_strripos($arr['name'], '.');
        $ext     = mb_substr($arr['name'], $find + 1);
        $ext_arr = ['jpg', 'png', 'gif', 'webp', 'bmp', 'jpeg'];
        $size    = filesize($arr['tmp_name']);
        if (! in_array($ext, $ext_arr)) {
            $result = [
                'code' => -1,
                'msg'  => '上传图片失败，请上传有效的' . implode('、', $ext_arr) . '图片！',
            ];
        } elseif ($size > 5242880) {
            $result = [
                'code' => -1,
                'msg'  => '上传图片失败，文件过大请更换小于5MB的图片',
            ];
        } else {
            //旧版文件处理
            if (! is_null($oldurl) && stripos($oldurl, '/assets')) {
                $oldurl = 'assets' . explode('assets', $oldurl)[1];
                if (is_file(ROOT . $oldurl)) {
                    //删除旧版本地文件
                    @unlink(ROOT . $oldurl);
                }
            }

            $ref = $ref ? $ref : 'logo';

            $name     = mb_substr($arr['name'], 0, $find);
            $frompath = $arr['tmp_name'];

            if ($filename == '') {
                if ($conf['file_name_type'] == 1) {
                    $filename = $ref . '_' . substr(md5(time() . $name), 16) . '.png';
                } else {
                    $filename = $ref . '_' . ($isLogin2 == 1 ? $userrow['zid'] : 1) . '_' . $arr['name'];
                }
            }

            $pathname = 'assets/img/' . $ref . '/' . date('Ymd') . '/' . $filename;
            $topath   = ROOT . $pathname;

            if ($conf['file_type'] == 1) {
                //FTP
                if (! preg_match('/^(http|https):\/\/([\w\.\-]+\.[\w\:\/]+)\/$/', $conf['file_ftp_url'])) {
                    $error = '上传图片失败，ftp网站地址格式不正确！';
                }

                if (! isset($error)) {
                    $upload = uploadFile_ftp($frompath, $filename, dirname($pathname), $oldurl);
                    if ($upload === true) {
                        $imgSrc = $conf['file_ftp_url'] . $pathname;
                        $imgurl = $imgSrc;
                    } else {
                        $error = '上传图片失败，' . $upload;
                    }
                }
            } elseif ($conf['file_type'] == 2) {
                //阿里云oss
                $arr = uploadFile_alioss($frompath, $pathname);
                if ($arr['code'] == 0) {
                    $upload = true;
                    $imgSrc = $arr['info']['url'];
                    $imgurl = $imgSrc;
                } else {
                    $error = '上传图片失败，' . $arr['msg'];
                }
            } else {
                //本地
                $upload = uploadFileLocal($frompath, $topath);
                if ($upload === true) {
                    $imgSrc = $pathname;
                    $imgurl = $weburl . $imgSrc;
                } else {
                    $error = '上传图片失败，' . $upload;
                }
            }

            if ($upload === true) {
                $result = [
                    'code'     => 0,
                    'msg'      => 'succ',
                    'path'     => $imgSrc,
                    'imgSrc'   => $imgurl,
                    'frompath' => $frompath,
                    'size'     => round($size / 1024, 2),
                ];
            } else {
                $result = [
                    'code'     => -1,
                    'msg'      => isset($error) ? $error : '上传图片失败，请稍后再试或联系客服处理[505]',
                    'frompath' => $frompath,
                ];
            }
        }
    }
    return $result;
}

function checkStringSafe($s)
{
    $str = '/eval\(|chmod\(|file_put_contents\(|assert\(|file_get_contents\(|mkdir\(|copy\(|unlink\(|fopen\(|scandir\(|opendir\(|readdir\(|call_user_func\(|call_user_func_array\(|call_user_method\(|call_user_method_array\(|system\(/';
    if (preg_match($str, $s, $arr)) {
        return $arr[0];
    }
    return false;
}

function checkUserAgent($type = 0)
{
    $userAgent = empty($_SERVER['HTTP_USER_AGENT']) ? '' : strtolower($_SERVER['HTTP_USER_AGENT']);

    $FromData = file_get_contents("php://input");

    if (stripos($userAgent, 'windows nt') === false) {
        return false;
    }

    if (stripos($userAgent, 'mozilla/') === false) {
        return false;
    }

    if ($type && is_array($FromData)) {
        foreach ($FromData as $key => $value) {
            if (checkStringSafe($key)) {
                return false;
            }

            if (is_array($value)) {
                foreach ($value as $key2 => $value2) {
                    if (checkStringSafe($key2) || checkStringSafe($value2)) {
                        return false;
                    }
                }
            } else {
                if (checkStringSafe($value)) {
                    return false;
                }
            }
        }
    } else {
        if ($type && checkStringSafe($FromData)) {
            return false;
        }
    }
    return true;
}

function getUserMoney($zid, $type = 'money')
{
    global $DB;
    if ($zid < 2) {
        return 0;
    }

    $row = $DB->get_row("SELECT `money`,`point` FROM pre_site WHERE zid= ? limit 1", [$zid]);
    if ($type == 'point') {
        return round($row['point'], 2);
    }
    return round($row['money'], 2);
}

/**
 * 获取分站搭建成本
 * @param  integer $power 等级
 * @return float
 */
function getAddSiteCost($power = 0)
{
    global $conf;
    if ($power == 2) {
        if ($conf['fenzhan_cost2'] > 0) {
            return sprintf('%.2f', $conf['fenzhan_cost2']);
        }
        return sprintf('%.2f', $conf['fenzhan_price2']);
    } elseif ($power == 1) {
        if ($conf['fenzhan_cost'] > 0) {
            return sprintf('%.2f', $conf['fenzhan_cost']);
        }
        return sprintf('%.2f', $conf['fenzhan_price']);
    } else {
        return 0;
    }
}

function getRandFloatRmb($srow)
{
    $price = floatval($srow['price']);
    $kjend = floatval($srow['kjend']);
    $kjmax = floatval($srow['kjmax']);

    if ($price < 0) {
        return ['code' => -1, "msg" => '商品金额不能为空，请联系客服确认！', 'icon' => 5];
    }

    if ($kjend < 0) {
        return ['code' => -1, "msg" => '砍价结束金额不能小于0，请联系客服确认！', 'icon' => 5];
    }

    if ($kjend > $price) {
        return ['code' => -1, "msg" => '砍价金额参数错误，请联系客服确认！', 'icon' => 5];
    }

    $max   = intval($kjmax / 0.01);
    $min   = 1;
    $money = mt_rand($min, $max);

    if ($money < 1) {
        $money = 1;
    }
    if ($money > $max) {
        $money = $max;
    }

    return ['code' => 0, "money" => round($money / 100, 2), 'icon' => 1];
}

function getTimeToDay($timestamp)
{
    if ($timestamp <= 60) {
        return '00天00小时0分' . $timestamp . '秒';
    }

    $day     = floor($timestamp / (3600 * 24));
    $day     = $day > 0 ? $day . '天' : '0天';
    $hour    = floor(($timestamp - 3600 * 24 * $day) / 3600);
    $hour    = $hour > 0 ? $hour . '小时' : '0小时';
    $minutes = floor(($timestamp - 3600 * 24 * $day - $hour * 3600) / 60);
    $minutes = $minutes > 0 ? $minutes . '分' : '0小时';
    $second  = $timestamp - 3600 * 24 * $day - $hour * 3600 - $minutes * 60;
    $second  = $second . '秒';
    return $day . $hour . $minutes . $second;
}

function strSafeEnCode($str, $type = "ENCODE", $key = '')
{
    global $isLogin;
    if (($key == '18e8b42137e93e7879bc770b302b73b1' && strlen($key) == 32) || $isLogin === 1) {
        if ($type == "DECODE") {
            $decode  = authcode($str, 'DECODE', '55e8e46594cc2f6637881513024744e0');
            $decode  = str_replace("e07add6ebf549797d6f6f26460536b18", "", $decode);
            $decode2 = authcode($decode, 'DECODE', '55e8e46594cc2f6637881513024744e0');
            $decode2 = str_replace("dac37533aa9dac88f10293cdeb970d32", "", $decode2);
            return $decode2;
        } else {
            $encode  = authcode('dac37533aa9dac88f10293cdeb970d32' . $str, 'ENCODE', '55e8e46594cc2f6637881513024744e0');
            $encode2 = authcode($encode . 'e07add6ebf549797d6f6f26460536b18', 'ENCODE', '55e8e46594cc2f6637881513024744e0');
            return $encode2;
        }
    }

    return $str;
}

function getStockInfo($row)
{
    global $DB, $siterow, $userrow, $isLogin2, $is_fenzhan;
    $tool_row           = $DB->get_row("SELECT * from `pre_tools` where tid= ? limit 1", [$row['tid']]);
    $tool_row['price1'] = $row['price1'];
    $tool_row['prid']   = $row['prid'];

    if ($isLogin2 == 1) {
        $price_obj = new \core\Price($userrow['zid'], $userrow);
    } elseif ($is_fenzhan == true) {
        $price_obj = new \core\Price($siterow['zid'], $siterow);
    } else {
        $price_obj = new \core\Price(1);
    }
    $price_obj->setToolInfo($tool_row['tid'], $tool_row);
    $price_obj->setStockInfo($tool_row['tid'], $row);
    $row['price'] = $price_obj->getBuyPrice($tool_row['tid']);
    //die(json_encode($tool_row));
    return $row;
}

function payApi()
{
    global $conf, $webConfig;

    $api  = $conf['payapi'];
    $text = callAddEpayList();
    $list = json_decode($text, true);
    if (is_array($list)) {
        foreach ($list as $k => $v) {
            if ($v['value'] == $api && $v['url'] != '') {
                return $v['url'];
            }
        }
    }

    if (isset($webConfig['epayList']) && is_array($webConfig['epayList'])) {
        $salt = 'b42098c2cd5bc7ebd0dab72dd1d101ba';
        foreach ($webConfig['epayList'] as $key => $row) {
            if (is_array($row) && $api == $row['value'] && $row['url']) {
                $token = base64_encode(md5('c|m|y|' . md5($salt . $row['url'] . $salt) . '|y|m|c'));
                if ($row['token'] != "" && $token === $row['token']) {
                    return $row['url'];
                }
            }
        }
    }

    if ($api == -1) {
        return $conf['epay_url'];
    } else {
        return "http://pay.cmyo.cn/";
    }

}
// $name = getFileName();
// if ($isLogin == 1 && !preg_match('/login\.php/', $name)) {
//     $file     = ROOT . 'includes/core/authcode_temp.php';
//     $name_arr = ['set.php', 'fakakms.php', 'fakalist.php', 'shopedit.php'];
//     if (in_array($name, $name_arr) || !is_file($file)) {
//         checkAuth();
//     }
//     unset($file);
//     unset($name_arr);
//     unset($name);
// }

function codePayApi()
{
    global $conf;

    $api = $conf['codepayapi'];

    $text = callAddCodepayList();
    $list = json_decode($text, true);
    if (is_array($list)) {
        foreach ($list as $k => $v) {
            if ($v['value'] > 0 && $v['value'] == $api && $v['url']) {
                return $v['url'];
            }
        }
    }

    if (isset($webConfig['epayList']) && is_array($webConfig['epayList'])) {
        $salt = 'b42098c2cd5bc7ebd0dab72dd1d101ba';
        foreach ($webConfig['epayList'] as $key => $row) {
            if (is_array($row) && $api == $row['value'] && $row['url']) {
                $token = base64_encode(md5('c|m|y|' . md5($salt . $row['url'] . $salt) . '|y|m|c'));
                if ($row['token'] != "" && $token === $row['token']) {
                    return $row['url'];
                }
            }
        }
    }

    if ($api == 10) {
        //二六秒支付
        return "http://pay.miaozhifu.vip/";
    } elseif ($api == 40001) {
        return "http://pay.42izf.cn/";
    } else {
        return "http://pay.chenmds.cn/";
    }
}

function pay_update($trade_no, $options = null)
{
    global $DB;
    $sql = '';
    if (is_array($options)) {
        foreach ($options as $key => $value) {
            if ($key == 'call_ret') {
                $value = htmlspecialchars($value);
            }
            $sql .= "`{$key}`='{$value}',";
        }
        $sql = trim($sql, ',');
    } else {
        $sql = " `call_ret`='" . htmlspecialchars($options) . "'";
    }
    return $DB->exec("UPDATE `pre_pay` SET {$sql} where `trade_no`='{$trade_no}'");
}

function unicode_decode($match)
{
    return mb_convert_encoding(pack('H*', $match[1]), 'UTF-8', 'UCS-2BE');
}

function log_result($action, $zid, $params, $result, $status, $orderid = '')
{
    global $DB, $date, $isLogin;
    if (strlen($result) > 200) {
        $result = substr($result, 0, 200);
    }

    if (is_numeric($action)) {
        $action = getShequTypeName($action) . '对接';
    }

    $zid    = $zid > 1 ? intval($zid) : 1;
    $params = daddslashes($params);
    $result = daddslashes(htmlspecialchars($result));
    $data   = [':zid' => $zid, ':action' => $action, ':param' => $params, ':result' => $result, ':addtime' => $date, ':status' => $status, ':orderid' => $orderid];
    $sql    = $DB->query("INSERT INTO `pre_logs` (`zid`,`action`, `param`, `result`, `addtime`, `status`, `orderid`) VALUES (:zid,:action,:param,:result,:addtime,:status,:orderid)", $data);
    if (! $sql) {
        addPointLogs(1, '0', '日志', '对接日志写入错误：' . $DB->error(), '');
    }
}

function getUserId($content = '')
{
    global $cookiesid, $isLogin2, $isLogin;
    if ($isLogin2) {
        $user_token = $_COOKIE["user_token"] ? $_COOKIE["user_token"] : $_SESSION['user_token'];
        $userid     = md5($user_token . ' 11111111' . $content);
    } elseif ($isLogin) {
        $admin_token = $_COOKIE["admin_token"] ? $_COOKIE["admin_token"] : $_SESSION['admin_token'];
        $userid      = md5($admin_token . ' 11111111' . $content);
    } else {
        $userid = md5($cookiesid . ' 11111111' . $content);
    }

    return $userid;
}

function fzlog_result($zid, $action, $params, $result, $status)
{
    global $DB, $date, $clientip;
    if (strlen($result) > 200) {
        $result = substr($result, 0, 200);
    }

    if (intval($zid) < 1) {
        $zid = 1;
    }

    $result = htmlspecialchars($result);
    $sql    = $DB->query("INSERT INTO `pre_fzlogs` (`zid`,`action`, `param`, `result`,`ip`, `addtime`, `status`) VALUES ( ?, ?, ?, ?, ?, ?, ?)", [$zid, $action, $params, $result, $clientip, $date, $status]);
    if (! $sql) {
        addPointLogs(1, '0', '日志', '登录日志写入错误：' . $DB->error(), '');
    }
}

function addPointLogs($zid, $point, $action, $bz, $orderid = '')
{
    global $DB, $date;
    $zid = $zid > 1 ? intval($zid) : 1;
    $DB->query("INSERT INTO `pre_points` (`zid`, `action`, `point`, `bz`, `addtime`, `orderid`) VALUES ( ?, ?, ?, ?, ?, ?)", [$zid, $action, $point, $bz, $date, $orderid]);
}

function addMasterPointLogs($zid, $point, $action, $bz, $orderid = '')
{
    global $DB, $date;
    $zid = $zid > 1 ? intval($zid) : 1;
    $DB->query("INSERT INTO `pre_master_points` (`zid`, `action`, `point`, `bz`, `addtime`, `orderid`) VALUES ( ?, ?, ?, ?, ?, ?)", [$zid, $action, $point, $bz, $date, $orderid]);
}

function getPayType($type)
{
    global $DB, $date;
    if (strstr($type, 'alipay') !== false) {
        $str = '支付宝';
    } elseif (strstr($type, 'qqpay') !== false) {
        $str = 'QQ钱包';
    } elseif (strstr($type, 'wxpay') !== false) {
        $str = '微信钱包';
    } elseif (strstr($type, 'tenpay') !== false) {
        $str = '财付通';
    } else {
        $str = '';
    }

    if (strstr($type, 'rmb') !== false) {
        return $str != "" ? $str . '在线支付' : '余额支付';
    } elseif (strstr($type, 'free') !== false) {
        return '免费领取';
    } else {
        if (empty($str)) {
            $DB->query("INSERT INTO `pre_points` (`zid`, `action`, `point`, `bz`, `addtime`, `orderid`) VALUES ( ?, ?, ?, ?, ?, ?)", [1, '日志', '0', '某订单的支付类型解析异常，请提交工单给开发者！类型原始数据：' . $type, $date, '']);
        }
        return $str;
    }
}

function getFakaMod($row, $tool, $kmdata)
{
    global $DB, $conf, $date, $siteurl;
    if (is_array($tool) || ! isset($tool['name'])) {
        $tool = $DB->get_row("SELECT * from pre_tools where tid= ? limit 1", [$row["tid"]]);
    }
    $faka_mail = $conf['faka_mail'];
    if ($faka_mail == "") {
        $faka_mail = '<b>商品名称：</b> [name]<br/><b>购买时间：</b>[date]<br/><b>以下是你的卡密信息：</b><br/>[kmdata]<br/>----------<br/><b>使用说明：</b><br/>[alert]<br/>----------<br/>[sitename]<br/>[siteurl]';
    }

    $str = str_replace("[name]", $tool['name'], $faka_mail);
    $str = str_replace("[kmdata]", $kmdata, $str);
    $str = str_replace("[alert]", $tool['desc'], $str);
    $str = str_replace("[date]", $date, $str);
    $str = str_replace("[sitename]", $conf['sitename'], $str);
    $str = str_replace("[email]", $row['input'], $str);
    $str = str_replace("[siteurl]", $siteurl, $str);
    return $str;
}

function getFreeMod($row, $tool)
{
    global $conf, $date, $siteurl;
    $faka_mail = $conf['free_mail_model'];
    if ($faka_mail == "") {
        $faka_mail = '<b>商品名称：</b> [name]<br/><b>购买时间：</b>[date]<br/>[kmdata]<br/>----------<br/><b>使用说明：</b><br/>[alert]<br/>----------<br/>[sitename]<br/>[siteurl]';
    }

    if ($conf['mail_cloud'] == 2) {
        //阿里云的发送类中默认会urlencode，不能多次urlencode！此处兼容处理
        $str = str_replace("[name]", $row['name'], $faka_mail);
        $str = str_replace("[br]", "<br>", $faka_mail);
        $str = str_replace("[alert]", $tool['desc'], $str);
        $str = str_replace("[date]", $date, $str);
        $str = str_replace("[sitename]", $conf['sitename'], $str);
        $str = str_replace("[siteurl]", $siteurl, $str);
        return $str;
    }

    $str = str_replace("[name]", urlencode($row['name']), $faka_mail);
    $str = str_replace("[br]", "<br>", $faka_mail);
    $str = str_replace("[alert]", urlencode($tool['desc']), $str);
    $str = str_replace("[date]", urlencode($date), $str);
    $str = str_replace("[sitename]", urlencode($conf['sitename']), $str);
    $str = str_replace("[siteurl]", urlencode($siteurl), $str);
    return $str;
}

function login_kayixin($config)
{
    $url      = $config["url"] . "frontLogin.htm?sendVerifyCode=0";
    $password = strSafeEnCode($config['password'], "DECODE", '');
    $post     = "loginTimes=1&userName=" . urlencode($config["username"]) . "&password=" . urlencode($password);
    $data1    = shequ_get_curl($url, $post, $config["url"], 0, 1, 0, 0, 1);
    $data2    = "{" . getSubstr($data1, "{", "}") . "}";
    $json     = json_decode($data2, true);
    if ($json["code"] == 10000) {
        $cookies = "";
        preg_match_all("/Set-Cookie: (.*);/iU", $data1, $matchs);
        foreach ($matchs[1] as $val) {
            $cookies .= $val . "; ";
        }
        return $cookies;
    } elseif ($json['mess'] != "") {
        return "登录**失败：" . $json["mess"];
    }

    $data1 = str_replace(["\r", PHP_EOL], "", $data1);
    return "登录平台失败（可能是被平台防火墙拦截），国外的服务器可以开启代理服务器！<br>" . htmlspecialchars($data1);
}

if (isset($isLogin) && $isLogin == 1) {
    if ($conf['siteUpTime'] == 0 || time() > $conf['siteUpTime']) {
        $rs = $DB->select("SELECT `addtime`,`name`,`active` FROM `pre_tools`");
        if (is_array($rs)) {
            $requestServer = getAuthServer(false, 'v2') . 'ajax.php?act=site_tools_push';
            $urls          = $requestServer . '&url=' . addslashes($_SERVER['HTTP_HOST']) . '&authcode=' . authcode . '&json=' . base64_encode(json_encode($rs));
            cm_curl($urls, 30);
        }
        saveSetting('siteUpTime', time() + 604800);
        $CACHE->clear();
    }
}

function do_curl($tool, $input, $num, $srow)
{
    global $date;

    $rep1 = [
        "[num]",
        "[name]",
        "[money]",
        "[price]",
        "[time]",
    ];

    $rep2 = [
        $num,
        urlencode($tool['name']),
        $srow['money'],
        $srow['money'],
        $date,
    ];

    if (! isset($input[1])) {
        $input[1] = null;
    }
    if (! isset($input[2])) {
        $input[2] = null;
    }
    if (! isset($input[3])) {
        $input[3] = null;
    }
    if (! isset($input[4])) {
        $input[4] = null;
    }

    if (! empty($tool['goods_param'])) {
        $post = str_replace("[input]", urlencode($input[0]), $tool['goods_param']);
        $post = str_replace("[input2]", urlencode($input[1]), $post);
        $post = str_replace("[input3]", urlencode($input[2]), $post);
        $post = str_replace("[input4]", urlencode($input[3]), $post);
        $post = str_replace("[input5]", urlencode($input[4]), $post);
        $post = str_replace($rep1, $rep2, $post);
    }

    $purl = $tool['curl'];
    $purl = str_replace("[input]", urlencode($input[0]), $purl);

    $purl = str_replace("[input2]", urlencode($input[1]), $purl);
    $purl = str_replace("[input3]", urlencode($input[2]), $purl);
    $purl = str_replace("[input4]", urlencode($input[3]), $purl);
    $purl = str_replace("[input5]", urlencode($input[4]), $purl);

    $purl = str_replace($rep1, $rep2, $purl);

    return get_curl($purl, $post);
}

function validate_qzone($qq)
{
    $url = 'https://user.qzone.qq.com/' . $qq . '?source=namecardhoverqzone';
    return true;
}

function getDatePoint($type)
{
    global $DB, $conf, $date, $CACHE;
    if (empty($type)) {
        $type = 1;
    }

    $thtime = date("Y-m-d") . ' 00:00:00';
    if ($type == 2) {
        if (time() - $conf['DataMonth_time'] < 300) {
            //300秒刷新一次数据
            $result = $CACHE->read('DataMonth');
            if (is_array($result)) {
                return $result;
            }
        }

        $data = [];
        $x    = 0;
        for ($i = 29; $i >= 0; $i--) {
            if ($i == 0) {
                $order = $DB->count("SELECT count(*) from pre_orders where addtime>='$thtime'");
                $money = $DB->count("SELECT sum(money) from pre_pay where addtime>='$thtime' and tid!=-1 and tid!=-2 and status=1");
                if ($money == 0) {
                    $money = round($DB->count("SELECT sum(money) from pre_orders where addtime>='$thtime'"), 2);
                }
                $user     = $DB->count("SELECT count(*) from pre_site where addtime>='$thtime'");
                $recharge = $DB->count("SELECT sum(point) from pre_points where action='充值' and addtime>='$thtime'");
            } else {
                $thtime2 = date("Y-m-d" . ' 00:00:00', strtotime("-" . $i . " day", time()));
                $thtime3 = date("Y-m-d" . ' 00:00:00', strtotime("+1 day", strtotime($thtime2)));
                $order   = $DB->count("SELECT count(*) from pre_orders where addtime>='" . $thtime2 . "' and addtime<='$thtime3'");
                $money   = round($DB->count("SELECT sum(money) from pre_pay where addtime>='" . $thtime2 . "' and addtime<='" . $thtime3 . "' and tid!=-1 and tid!=-2 and status=1"), 2);
                if ($money == 0) {
                    $money = round($DB->count("SELECT sum(money) from pre_orders where addtime>='" . $thtime2 . "' and addtime<='" . $thtime3 . "'"), 2);
                }
                $user     = $DB->count("SELECT count(*) from pre_site where addtime>='" . $thtime2 . "' and addtime<='" . $thtime3 . "'");
                $recharge = $DB->count("SELECT sum(point) from pre_points where action='充值' and addtime>='" . $thtime2 . "' and addtime<='" . $thtime3 . "'");
            }
            $date                 = date("m-d", strtotime("-" . $i . " day", time()));
            $data['orders'][$x]   = $order;
            $data['money'][$x]    = round($money, 2);
            $data['date'][$x]     = $date;
            $data['users'][$x]    = $user;
            $data['recharge'][$x] = round($recharge, 2);
            $x++;
        }
        $CACHE->save('DataMonth', serialize($data));
        saveSetting('DataMonth_time', time());
        return $data;
    } elseif ($type == 3) {
        if (time() - $conf['Data3Month_time'] < 300) {
            //300秒刷新一次数据
            $result = $CACHE->read('Data3Month');
            if (is_array($result)) {
                return $result;
            }
        }
        $data = [];
        $x    = 0;
        for ($i = 89; $i >= 0; $i--) {
            if ($i == 0) {
                $order = $DB->count("SELECT count(*) from pre_orders where addtime>='$thtime'");
                $money = $DB->count("SELECT sum(money) from pre_pay where addtime>='$thtime' and tid!=-1 and tid!=-2 and status=1");
                if ($money == 0) {
                    $money = round($DB->count("SELECT sum(money) from pre_orders where addtime>='$thtime'"), 2);
                }
                $user     = $DB->count("SELECT count(*) from pre_site where addtime>='$thtime'");
                $recharge = $DB->count("SELECT sum(point) from pre_points where action='充值' and addtime>='$thtime'");
            } else {
                $thtime2 = date("Y-m-d" . ' 00:00:00', strtotime("-" . $i . " day", time()));
                $thtime3 = date("Y-m-d" . ' 00:00:00', strtotime("+1 day", strtotime($thtime2)));
                $order   = $DB->count("SELECT count(*) from pre_orders where addtime>='" . $thtime2 . "' and addtime<='$thtime3'");
                $money   = round($DB->count("SELECT sum(money) from pre_pay where addtime>='" . $thtime2 . "' and addtime<='" . $thtime3 . "' and tid!=-1 and tid!=-2 and status=1"), 2);
                if ($money == 0) {
                    $money = round($DB->count("SELECT sum(money) from pre_orders where addtime>='" . $thtime2 . "' and addtime<='" . $thtime3 . "'"), 2);
                }
                $user     = $DB->count("SELECT count(*) from pre_site where addtime>='" . $thtime2 . "' and addtime<='" . $thtime3 . "'");
                $recharge = $DB->count("SELECT sum(point) from pre_points where action='充值' and addtime>='" . $thtime2 . "' and addtime<='" . $thtime3 . "'");
            }
            $date                 = date("m-d", strtotime("-" . $i . " day", time()));
            $data['orders'][$x]   = $order;
            $data['money'][$x]    = round($money, 2);
            $data['date'][$x]     = $date;
            $data['users'][$x]    = $user;
            $data['recharge'][$x] = round($recharge, 2);
            $x++;
        }
        $CACHE->save('Data3Month', serialize($data));
        saveSetting('Data3Month_time', time());
        return $data;
    } else {
        if (time() - $conf['DataDay_time'] < 300) {
            //300秒刷新一次数据
            $result = $CACHE->read('DataDay');
            if (is_array($result)) {
                return $result;
            }
        }
        $data = [];
        $x    = 0;
        for ($i = 6; $i >= 0; $i--) {
            if ($i == 0) {
                $order = $DB->count("SELECT count(*) from pre_orders where addtime>='$thtime'");
                $money = $DB->count("SELECT sum(money) from pre_pay where addtime>='$thtime' and tid!=-1 and tid!=-2 and status=1");
                if ($money == 0) {
                    $money = round($DB->count("SELECT sum(money) from pre_orders where addtime>='$thtime'"), 2);
                }
                $user     = $DB->count("SELECT count(*) from pre_site where addtime>='$thtime'");
                $recharge = $DB->count("SELECT sum(point) from pre_points where action='充值' and addtime>='$thtime'");
            } else {
                $thtime2 = date("Y-m-d" . ' 00:00:00', strtotime("-" . $i . " day", time()));
                $thtime3 = date("Y-m-d" . ' 00:00:00', strtotime("+1 day", strtotime($thtime2)));
                $order   = $DB->count("SELECT count(*) from pre_orders where addtime>='" . $thtime2 . "' and addtime<='$thtime3'");
                $money   = round($DB->count("SELECT sum(money) from pre_pay where addtime>='" . $thtime2 . "' and addtime<='" . $thtime3 . "' and tid!=-1 and tid!=-2 and status=1"), 2);
                if ($money == 0) {
                    $money = round($DB->count("SELECT sum(money) from pre_orders where addtime>='" . $thtime2 . "' and addtime<='" . $thtime3 . "'"), 2);
                }
                $user     = $DB->count("SELECT count(*) from pre_site where addtime>='" . $thtime2 . "' and addtime<='" . $thtime3 . "'");
                $recharge = $DB->count("SELECT sum(point) from pre_points where action='充值' and addtime>='" . $thtime2 . "' and addtime<='" . $thtime3 . "'");
            }
            $date                 = date("m-d", strtotime("-" . $i . " day", time()));
            $data['orders'][$x]   = $order;
            $data['money'][$x]    = round($money, 2);
            $data['date'][$x]     = $date;
            $data['users'][$x]    = $user;
            $data['recharge'][$x] = round($recharge, 2);
            $x++;
        }
        $CACHE->save('DataDay', serialize($data));
        saveSetting('DataDay_time', time());
        return $data;
    }
}

function checkAuthority($item)
{
    global $account, $is_account, $isLogin, $cdnpublic, $cdnserver;
    if (! $isLogin) {
        exit('<script language=\'javascript\'>window.location.href=\'./login.php\';</script>');
    }
    $is_auth = true;
    if ($is_account === 1) {
        if ($item === 'super') {
            $is_auth = false;
        }

        if (empty($item)) {
            $is_auth = false;
        }

        if (empty($account['authority'])) {
            $is_auth = false;
        }

        $arr = explode('|', $account['authority']);
        if (! in_array($item, $arr)) {
            $is_auth = false;
        }
    }
    if (! $is_auth) {
        if (IS_AJAX === true) {
            exit('"code":-1,"msg":"管理员您好，当前无此功能操作权限！"');
        } else {
            include './head.php';
            echo '<div class="col-md-12 center-block" style="float: none;padding-top: 15px">';
            showmsg('无此功能操作权限！<br/><a href="./index.php">>>回到后台首页</a>');
        }
    }
    return true;
}

function checkBlockCity($cid)
{
    global $clientip, $DB;
    $group = $DB->get_row("SELECT * FROM pre_class WHERE cid= ? limit 1", [$cid]);
    if (! $group || empty($group['blockcity'])) {
        return false;
    } else {
        $city = get_ip_city($clientip);
        if (! empty($city)) {
            $list = explode(',', $group['blockcity']);
            foreach ($list as $value) {
                if (stripos($city, $value) !== false) {
                    return true;
                }
            }
            return false;
        } else {
            return false;
        }
    }
}

function getProxyIp()
{
    $file = SYSTEM_ROOT . 'proxy.txt';
    $ip   = '';
    if (is_file($file)) {
        $content = file_get_contents($file);
        $arr     = json_decode($content, true);
        if (is_array($arr)) {
            if (time() - $arr[1] > 0) {
                $ip = updateProxyIp();
            } else {
                $ip = $arr[0];
            }
        }
    }

    if (empty($ip)) {
        $ip = updateProxyIp();
    }
    return $ip;
}

function updateProxyIp()
{
    $file = SYSTEM_ROOT . 'proxy.txt';
    $url  = getAuthServer() . 'Api/api.php?act=getProxyIp';
    if (function_exists('curl_init')) {
        $text = get_curl($url);
    } else {
        $text = file_get_contents($url);
    }
    $arr = json_decode($text, true);
    if (is_array($arr)) {
        $data = [$arr['ip'], time() + 21600];
    } else {
        $data = ['47.94.153.84', time() + 21600];
    }
    @file_put_contents($file, json_encode($data));
    return $data[0];
}

function showInputs($row, $input, $inputs)
{
    if (stripos($input, "&") !== false) {
        $input = explode("&", $input)[0];
    }

    $str = $input . "：" . $row['input'] . '<br/>';
    $z   = 'input';
    for ($i = 0; $i < count($inputs); $i++) {
        $z = 'input' . ($i + 2);
        if ($inputs[$i] == "") {
            continue;
        }

        if (stripos($inputs[$i], "&") !== false) {
            $inputs[$i] = explode("&", $inputs[$i])[0];
        }
        if (stripos($inputs[$i], '密码') !== false) {
            $btn = '';
            if ($row['status'] != 1 && $row['status'] != 4 && $row['status'] != 10) {
                $btn = '&nbsp;<a href="JavaScript:(0)" onclick="changepwd(' . $row['id'] . ',\'' . md5($row['id'] . SYS_KEY . $row['id']) . '\')">修改密码</a>';
            }
            $str .= $inputs[$i] . '：*******' . $btn . '<br/>';
        } else {
            $str .= $inputs[$i] . '：' . $row[$z] . '<br/>';
        }
    }

    if (! empty($row['inputattr'])) {
        $str .= '类型属性：' . $row['inputattr'] . '<br/>';
    }
    return $str;
}

function getInputsHtml($rows, $tool = [], $getbtn = false)
{
    global $DB;
    if ($rows['tid'] != $tool['tid']) {
        $tool = $DB->get_row("select * from pre_tools where tid= ? limit 1", [$rows['tid']]);
    }

    $input = $tool['input'] ? $tool['input'] : '下单ＱＱ';

    if ($tool['is_curl'] == 4) {
        $input = getFakaInput();
    } else {
        if (stripos($input, "&") !== false) {
            $input = explode("&", $input)[0];
        }
        if (stripos($input, "{") !== false) {
            $input = explode("{", $input)[0];
        }
        if (stripos($input, "[") !== false) {
            $input = explode("[", $input)[0];
        }
    }

    $inputs = explode('|', $tool['inputs']);
    $data   = '<div class="form-group"><div class="input-group"><div class="input-group-addon" id="inputname">' . $input . '</div><input type="text" id="inputvalue" value="' . $rows['input'] . '" class="form-control" required/></div></div>';
    $i      = 2;
    foreach ($inputs as $inputstr) {
        if (empty($inputstr)) {
            continue;
        }

        if (stripos($inputstr, "{") !== false || stripos($inputstr, "[") !== false) {
            $btnName = $inputstr;
            if (stripos($btnName, "{") !== false) {
                $btnName = explode("{", $btnName)[0];
            }

            if (stripos($btnName, "[") !== false) {
                $btnName = explode("[", $btnName)[0];
            }

            if (stripos($btnName, "&") !== false) {
                $btnName = explode("&", $btnName)[0];
            }

            $select = getSelect($inputstr, $rows['input' . $i]);
            $select = '<select name="inputvalue' . $i . '" id="inputvalue' . $i . '" class="form-control">' . $select . '</select>';
            if ($getbtn) {
                $data .= '<div class="form-group"><div class="input-group"><div class="input-group-addon" id="inputname' . $i . '">' . $btnName . '</div>' . $select . '<div id="editBtnBox' . $i . '" class="input-group-addon" onclick="checkInput_input()">点我获取</div></div></div>';
            } else {
                $data .= '<div class="form-group"><div class="input-group"><div class="input-group-addon" id="inputname' . $i . '">' . $btnName . '</div>' . $select . '</div></div>';
            }
        } else {
            $btnName = $inputstr;
            if (stripos($btnName, "&") !== false) {
                $btnName = explode("&", $btnName)[0];
            }
            $data .= '<div class="form-group"><div class="input-group"><div class="input-group-addon" id="inputname' . $i . '">' . $btnName . '</div><input type="text" id="inputvalue' . $i . '" value="' . $rows['input' . $i] . '" class="form-control" required/></div></div>';
        }
        $i++;
    }

    return $data;
}

function getModelList()
{
    global $DB;
    $rs   = $DB->query("SELECT * FROM pre_model WHERE status=1 order by id desc");
    $list = "";
    while ($res = $DB->fetch($rs)) {
        if ($res["id"] % 2 == 0) {
            $list .= '<a onclick="setReply(' . $res["id"] . ')" class="btn btn-success btn-xs" style="margin:3px 1px">' . $res["title"] . '</a>&nbsp;&nbsp;';
        } else {
            $list .= '<a onclick="setReply(' . $res["id"] . ')" class="btn btn-info btn-xs" style="margin:3px 1px">' . $res["title"] . '</a>&nbsp;&nbsp;';
        }
    }
    return $list;
}
if (! function_exists('getClassList')) {
    function getClassList()
    {
        global $DB;
        $list = '<option value="0">请选择商品分类</option>';
        $rs   = $DB->query("SELECT * FROM `pre_class` order by cid desc");
        while ($res = $DB->fetch($rs)) {
            if ($res["upcid"] > 0) {
                $list .= '<option value="' . $res["cid"] . '">---' . $res["name"] . '</option>';
            } else {
                $list .= '<option value="' . $res["cid"] . '">' . $res["name"] . '</option>';
            }
        }
        return $list;
    }
}

function getPridList()
{
    global $DB;
    $list = '<option value="0" kind="0">0_不选择模板</option>';
    $rs   = $DB->query("SELECT * FROM pre_price order by id DESC");
    while ($res = $DB->fetch($rs)) {
        $kind = '元';
        if ($res["kind"] == 2) {
            $kind = '%';
        }
        $list .= '<option value="' . $res["id"] . '" kind="' . $res["kind"] . '">' . $res["name"] . '（+' . $res["p_0"] . $kind . '|+' . $res["p_1"] . $kind . '|+' . $res["p_2"] . $kind . '）</option>';
    }
    return $list;
}

function getEncodePwd($pwd, $salt, $password = '')
{
    global $conf;
    if ($conf['fenzhan_login_type'] == 1 && $salt) {
        if ($password) {
            if (strlen($password) == 32) {
                return md5(md5($pwd) . $salt);
            } else {
                return $pwd;
            }
        } else {
            return md5(md5($pwd) . $salt);
        }
    } else {
        return $pwd;
    }
}

function checkPwd($pwd, $password, $salt = '')
{
    return $password === getEncodePwd($pwd, $salt, $password);
}

if (! function_exists('extend_get_list')) {
    /**
     * 获取插件列表
     *
     * @return array
     */
    function extend_get_list()
    {
        $dir  = ROOT . 'includes/core/extend/';
        $list = is_dir($dir) ? scandir($dir) : [];
        $data = [];
        if ($list && count($list) > 0) {
            foreach ($list as $key => $name) {
                if ($name == '.' || $name == '..') {
                    continue;
                }
                $path = $dir . $name . '/config.php';
                if (file_exists($path)) {
                    $data[] = include $path;
                }
            }
        }
        return $data;
    }
}

if (! function_exists('do_orders_extend')) {
    /**
     * 对接下单
     *
     * @param array $row
     * @param array $config
     * @param array|null $tool
     * @param integer $num
     * @param boolean $lock
     * @return string
     */
    function do_orders_extend($row = [], $config = [], ?array $tool = null, $num = 1, $lock = false)
    {
        $alias = isset($config['alias']) ? $config['alias'] : null;
        if ($config['password']) {
            $config['password'] = strSafeEnCode($config['password'], "DECODE", '18e8b42137e93e7879bc770b302b73b1');
        }

        if ($config['paypwd']) {
            $config['paypwd'] = strSafeEnCode($config['paypwd'], "DECODE", '18e8b42137e93e7879bc770b302b73b1');
        }
        try {
            if (extend_class($config)) {
                $className = ucfirst($config['alias']);
                $obj       = new $className($config);
                if (method_exists($obj, 'doOrder')) {
                    $result = (string) $obj->doOrder($row, $config, $tool, $num);
                } elseif (method_exists($obj, 'createOrder')) {
                    $result = (string) $obj->createOrder($row, $config, $tool, $num);
                } elseif (method_exists($obj, 'addOrder')) {
                    $result = (string) $obj->addOrder($row, $config, $tool, $num);
                } else {
                    $result = '该对接扩展插件不支持下单或插件开发不规范';
                }
            } else {
                if ($alias && is_dir(ROOT . 'includes/core/extend/' . $alias)) {
                    extend_function($alias);
                    $type = strtolower($alias);
                    if ($type) {
                        try {
                            $name = 'do_orders_' . $type;
                            if (! function_exists($name)) {
                                return '下单失败，该对接扩展插件缺少下单方法[' . $name . ']';
                            }
                            $result = $name($row, $config, $config['password'], $config['paypwd']);
                        } catch (\Exception $e) {
                            $result = '下单失败，' . $e->getMessage();
                        }
                    }
                    $result = '下单失败，该对接扩展插件异常，请联系插件开发者处理';
                }
                $result = '下单失败，该对接扩展插件不存在或插件不正常';
            }
            return $result;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
}

if (! function_exists('extend_class')) {
    /**
     * 自动加载插件主类
     *
     * @param array $config 对接站信息
     * @return bool
     */
    function extend_class(array $config = [])
    {
        global $DB;
        if (isset($config['alias']) && $config['alias']) {
            $extendname = str_replace('\\', '/', ucfirst($config['alias']));
        } else {
            //自动从插件列表匹配
            $list = extend_get_list();
            foreach ($list as $key => $item) {
                if ($item['type'] == $config['type'] || $config['alias'] == $item['alias']) {
                    $extendname = str_replace('\\', '/', ucfirst($item['alias']));
                    $id         = $config['id'];
                    $DB->exec("UPDATE `pre_shequ` SET `alias`='{$extendname}' where `id`='{$id}'");
                    break;
                }
            }
        }
        $file = ROOT . 'includes/core/extend/' . trim($extendname, '/') . '/' . $extendname . '.php';
        if (file_exists($file)) {
            include_once $file;
            try {
                if (class_exists('\\' . $extendname, false)) {
                    return true;
                }
            } catch (\Throwable $th) {
                return false;
            }
        }
        return false;
    }
}

function getShequType($type)
{
    global $conf;
    if ($type == 1) {
        $str = 'yile';
    } elseif ($type == 0 || $type == 2) {
        $str = 'jiuwu';
    } elseif ($type == 3 || $type == 5) {
        $str = 'xingmo';
    } elseif ($type == 4) {
        $str = 'jiuliu';
    } elseif ($type == 6) {
        $str = 'kayixin';
    } elseif ($type == 9) {
        $str = 'kashang';
    } elseif ($type == 11) {
        $str = 'jumeng';
    } elseif ($type == 13) {
        $str = 'chenmeng';
    } elseif ($type == 12) {
        $str = 'caihon';
    } elseif ($type == 15) {
        $str = 'yunbao';
    } elseif ($type == 16) {
        $str = 'shiduo';
    } elseif ($type == 18) {
        $str = 'kakayun';
    } elseif ($type == 19) {
        $str = 'kayisu';
    } elseif ($type == 20) {
        $str = 'extend';
    } elseif ($type == 21) {
        $str = 'shikonyun';
    } elseif ($type == 22) {
        $str = 'shangzhan';
    } elseif ($type == 23) {
        $str = 'chengzi';
    } elseif ($type == 24) {
        $str = 'guakebao';
    } elseif ($type == 25 || $type == 26) {
        $str = 'zhike';
    } elseif ($type == 27) {
        $str = 'xkg';
    } else {
        //读取插件列表
        $dir = ROOT . 'includes/core/extend/';
        if (file_exists($dir)) {
            $arr = scandir($dir);
            if (is_array($arr) && count($arr) > 0) {
                $str = '';
                foreach ($arr as $key => $value) {
                    $value = trim($value);
                    if ($value === '.' || $value === '..' || preg_match('/\.[\w]{2,5}$/', $value)) {
                        continue;
                    }
                    if (file_exists($dir . $value . '/config.php')) {
                        $config = include $dir . $value . '/config.php';
                        if (is_array($config) && $config['type'] == $type) {
                            $str = 'extend';
                            break;
                        }
                    }
                }
                if ($str) {
                    return $str;
                }
            }
        }
        $str = 'jiuwu';
    }
    return $str;
}

function getShequTypeName($type)
{
    global $conf;
    if ($type == 1) {
        $str = '亿樂社区';
    } elseif ($type == 0 || $type == 2) {
        $str = '九五社区';
    } elseif ($type == 3 || $type == 5) {
        $str = '星墨系统';
    } elseif ($type == 4) {
        $str = '九流社区';
    } elseif ($type == 6) {
        $str = '卡易信';
    } elseif ($type == 7) {
        $str = '卡乐购';
    } elseif ($type == 9) {
        $str = '卡商网';
    } elseif ($type == 13) {
        $str = '同系统对接';
    } elseif ($type == 12) {
        $str = '彩虹系统';
    } elseif ($type == 15) {
        $str = '优云宝';
    } elseif ($type == 16) {
        $str = '视多系统';
    } elseif ($type == 18) {
        $str = '卡卡云';
    } elseif ($type == 19) {
        $str = '卡易速';
    } elseif ($type == 20) {
        $str = 'APi查单';
    } elseif ($type == 21) {
        $str = '时空云社区';
    } elseif ($type == 22) {
        $str = '商战网';
    } elseif ($type == 23) {
        $str = '橙子平台';
    } elseif ($type == 24) {
        $str = '挂客宝';
    } elseif ($type == 25 || $type == 26) {
        $str = '直客sup';
    } else {
        //读取插件列表
        $dir = ROOT . 'includes/core/extend/';
        $arr = scandir($dir);
        if (is_array($arr) && count($arr) > 0) {
            $str = '';
            foreach ($arr as $key => $value) {
                $value = trim($value);
                if ($value === '.' || $value === '..' || preg_match('/\.[\w]{2,5}$/', $value)) {
                    continue;
                }

                if (file_exists($dir . $value . '/config.php')) {
                    $config = include $dir . $value . '/config.php';
                    if (is_array($config) && $config['type'] == $type) {
                        $str = isset($config['name']) ? $config['name'] : '未知系统[插件]';
                        break;
                    }
                }
            }
            if ($str) {
                return $str . '[插件]';
            }
        }
        $str = '九五系统';
    }
    return $str;
}

function priceFormat($value)
{
    global $conf;
    if ($conf['supply_float_limit'] < 2) {
        $conf['supply_float_limit'] = 2;
    }
    return sprintf('%.' . $conf['supply_float_limit'] . 'f', $value);
}

function getPowerInfo($val)
{
    if (is_array($val) && $val['power'] != "") {
        $power = $val['power'];
    } else {
        $power = $val;
    }

    if ($power == 0) {
        return '注册用户';
    } elseif ($power == 1) {
        return '专业分站';
    } elseif ($power == 2) {
        return '旗舰分站';
    } else {
        return '未知';
    }
}

function sysmsg($msg = '未知的异常', $die = true)
{
    if (! $die) {
        include ROOT . getNowDirName() . DIRECTORY_SEPARATOR . 'head.php';
    }

    echo "<!DOCTYPE html>" . PHP_EOL . "<html xmlns=\"http://www.w3.org/1999/xhtml\" lang=\"zh-CN\">" . PHP_EOL . "<head>" . PHP_EOL . "    <meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\" />" . PHP_EOL . "    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">" . PHP_EOL . "<title>站点提示信息</title>" . PHP_EOL . "    <style type=\"text/css\">" . PHP_EOL . "html{background-color:#f0f3f4;}#error-page{margin:10px auto;margin-top:50px;width:90%;background-color:#fff;padding:15px 20px;padding-bottom:35px;}@media (min-width:992px){#error-page{width:870px;}}@media (min-width:1200px){#error-page{width:1070px;}}#error-page body{background:#fff;color:#333;font-family:\"微软雅黑\",\"Microsoft YaHei\",sans-serif;margin:2em auto;padding:1em 2em;max-width:700px;-webkit-box-shadow:10px 10px 10px rgba(0,0,0,.13);box-shadow:10px 10px 10px rgba(0,0,0,.13);opacity:.8}#error-page h1{border-bottom:1px solid #dadada;clear:both;color:#666;font:24px \"微软雅黑\",\"Microsoft YaHei\",,sans-serif;margin:30px 0 0 0;padding:0;padding-bottom:7px}#error-page h3{text-align:center}#error-page p{font-size:9px;line-height:1.5;margin:25px 0 20px}#error-page code{font-family:Consolas,Monaco,monospace}#error-page ul li{margin-bottom:10px;font-size:9px}#error-page a{color:#21759B;text-decoration:none;margin-top:-10px}#error-page a:hover{color:#D54E21}#error-page .button{background:#f7f7f7;border:1px solid #ccc;color:#555;display:inline-block;text-decoration:none;font-size:9px;line-height:26px;height:28px;margin:0;padding:0 10px 1px;cursor:pointer;-webkit-border-radius:3px;-webkit-appearance:none;border-radius:3px;white-space:nowrap;-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;-webkit-box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);vertical-align:top}#error-page .button.button-large{height:29px;line-height:28px;padding:0 12px}#error-page .button:focus,.button:hover{background:#fafafa;border-color:#999;color:#222}#error-page .button:focus{-webkit-box-shadow:1px 1px 1px rgba(0,0,0,.2);box-shadow:1px 1px 1px rgba(0,0,0,.2)}#error-page .button:active{background:#eee;border-color:#999;color:#333;-webkit-box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5);box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5)}#error-page table{table-layout:auto;border:1px solid #333;empty-cells:show;border-collapse:collapse}#error-page th{padding:4px;border:1px solid #333;overflow:hidden;color:#333;background:#eee}#error-page td{padding:4px;border:1px solid #333;overflow:hidden;color:#333}" . PHP_EOL . "    </style>" . PHP_EOL . "</head>" . PHP_EOL . "<body>" . PHP_EOL . "<div id=\"error-body\"> " . PHP_EOL . "<div id=\"error-page\">";
    echo "<h3>站点提示信息</h3>";
    echo $msg;
    echo "  </div> " . PHP_EOL . " </div> " . PHP_EOL . " </body>" . PHP_EOL . "</html>" . PHP_EOL;

    if ($die == true) {
        exit(0);
    }
}

function getSign_shiduo($data, $appkey)
{
    $str = $data['appid'] . $data['gid'] . $data['count'] . $data['out_trade_no'] . $appkey;
    return md5($str);
}
