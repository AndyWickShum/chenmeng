<?php
!defined('DS') && define('DS', DIRECTORY_SEPARATOR);
if (ini_get('display_errors')) {
    ini_set('display_errors', 'off');
}
include '../includes/common.php';

$title = '检测更新';
checkLogin();

function zipExtract($src, $dest)
{
    $zip = new ZipArchive();
    if ($zip->open($src) === true) {
        $zip->extractTo($dest);
        $zip->close();
        return true;
    }
    return false;
}

function checkDir($dir = '')
{
    if (empty($dir)) {
        return false;
    }
    $dir     = str_replace('/', DS, $dir);
    $dir_new = '/';
    $arr     = explode(DS, $dir);
    foreach ($arr as $key => $value) {
        if ($value == "") {
            continue;
        }
        $dir_new .= $value . DS;
        if (!is_dir($dir_new)) {
            @mkdir($dir_new, 0755);
        }
    }
    return true;
}

function copyWebFile($filePath, $targetPath = '')
{
    //下载远程文件
    if (function_exists("set_time_limit")) {
        @set_time_limit(600);
    }

    if (function_exists("ignore_user_abort")) {
        @ignore_user_abort(true);
    }
    $time = time();
    if (empty($targetPath)) {
        $local_path = dirname(__FILE__);
        $local      = $local_path . '/updatefile_' . substr(md5(rand(1, 9999999) . $time . ' 11111111'), 0, 14) . '.zip';
    } else {
        $local = $targetPath;
    }

    if (!file_exists($local_path)) {
        mkdir($local_path, 0755);
        @chmod($local_path, 0755);
    }
    ob_end_clean(); //清空输出
    ob_implicit_flush(1);
    ob_start(); //打开输出
    // 分段读取文件
    $header = get_headers($filePath, 1);
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $local . '"');
    header('Content-Length: ' . $header['Content-Length']);
    flush();
    readfile($filePath);
    $filedata = ob_get_contents(); //得到浏览器输出
    ob_clean(); //清空输出
    header('content-Type:text/html;charset=utf-8');

    if (file_put_contents($local, $filedata)) {
        @chmod($local_path, 0755);
        return true;
    }
    return '本地文件权限异常：' . $local;
}

function delUpdateFile()
{
    //删除历史安装包和其他文件
    $FileTypeList = ['zip', '7z', 'rar', 'gz', 'tar'];
    $fileList     = scandir(dirname(__FILE__));
    foreach ($fileList as $filename) {
        $type = substr($filename, strripos($filename, ".") + 1);
        if (in_array($type, $FileTypeList)) {
            unlink($filename);
        }
    }
    unlink(ROOT . 'includes/core/softList.tester.txt');
    unlink(ROOT . 'includes/core/softList.updater.txt');
}

function setLog($msg, $type = 'Update')
{
    try {
        $log = new \core\Log(1, 10, $type);
        $log->setWriteParams(false);
        $log->add('更新日志', $msg);
    } catch (\Exception $e) {
        //
    }
}

function moveDir($dir, $newDir)
{
    if (!is_dir($dir)) {
        return false;
    }

    if (!is_dir($newDir)) {
        @mkdir($newDir);
    }

    $dh = opendir($dir);
    @chmod($dir, 0755);
    @chmod($newDir, 0755);
    while ($file = readdir($dh)) {
        if ($file != "." && $file != "..") {
            if (is_dir($dir . "/" . $file)) {
                moveDir($dir . "/" . $file, $newDir . "/" . $file);
            } else {
                $fullpath = $newDir . "/" . $file;
                $oldpath  = $dir . "/" . $file;
                @chmod($fullpath, 0755);
                @chmod($oldpath, 0755);
                copy($oldpath, $fullpath);
                unlink($oldpath);
            }
        }
    }

    closedir($dh);
    if (rmdir($dir)) {
        return true;
    } else {
        return false;
    }
}

function flushEcho($msg = '')
{
    //header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    header('X-Accel-Buffering: no');
    ob_end_clean();
    ob_implicit_flush(true);
    echo $msg;
}

$scriptpath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
$scriptpath = substr($scriptpath, 0, strrpos($scriptpath, '/'));
$admin_path = substr($scriptpath, strrpos($scriptpath, '/') + 1);

function checkZipExt()
{
    if (stripos(PHP_VERSION, '7.3') !== false) {
        return '注意：当前服务器环境是PHP7.3版本，在线更新可能会失效<br/>请先切换到5.4~7.2再操作，或手动下载更新';
    } elseif (stripos(PHP_VERSION, '7.4') !== false) {
        return '注意：当前服务器环境是PHP7.4版本，在线更新可能会失效<br/>请先切换到5.4~7.2再操作，或手动下载更新';
    }
}

$act = isset($_GET['act']) ? daddslashes($_GET['act']) : null;
if (isset($_GET['auto']) && $_GET['auto'] == 1) {
    $act = 'auto';
}
if ($act == "update") {
    $all_update = input('all_update');
    $updateData = checkUpdate(false, 1);
    if ($updateData['code'] == 3) {
        exit('{"code":-1,"msg":"' . $updateData['msg'] . '"}');
    } elseif ($all_update == 0 && $updateData['code'] != 1) {
        exit('{"code":3,"msg":"当前已是最新版本！"}');
    } else {
        exit('{"code":0,"msg":"succ","url":"./' . $admin_path . '/update.php"}');
    }
} elseif ($act == "auto") {
    $type = 'updater';
    $file = ROOT . 'includes/core/softList.' . $type . '.txt';
    $arr  = null;
    $time = time();
    if (is_file($file) && $content = file_get_contents($file)) {
        if (strlen($content) > 128) {
            $arr = @json_decode(base64_decode($content), true);
        }
    }
    header('Cache-Control: no-cache');
    header('X-Accel-Buffering: no');
    ob_end_clean();
    ob_implicit_flush(true);
    // include './head.php';
    // flushEcho('<div class="col-sm-12 col-md-12 col-lg-12 center-block" style="float: none;padding-top: 75px">');
    flushEcho('【更新提示】注意！程序正在自动更新中...<br/>');
    $server_url = getAuthServer(false, 'v1');
    if (!is_array($arr) || $time - strtotime($arr['updatetime']) > 60) {
        $url  = $server_url . 'Api/update.php?act=getFileList&authcode=' . $authcode . '&url=' . $_SERVER['HTTP_HOST'];
        $opts = array(
            'http' => array(
                'method'  => "GET",
                'timeout' => 30, //单位秒
            ),
        );
        $text = file_get_contents($url, false, stream_context_create($opts));

        $arr = json_decode($text, true);
        if (!is_array($arr)) {
            $text = get_curl($url);
            $arr  = json_decode($text, true);
            if (!is_array($arr)) {
                $arr = ['code' => -1, 'msg' => '打开网站超时或当前人数过多，请稍后再试'];
            } else {
                @file_put_contents(ROOT . 'includes/core/softList.' . $arr['type'] . '.txt', base64_encode($text));
            }
        } else {
            @file_put_contents(ROOT . 'includes/core/softList.' . $arr['type'] . '.txt', base64_encode($text));
        }
    }
    sleep(1);

    flushEcho('【更新提示】提示更新成功前请不要关闭本页面！<br/>');
    sleep(1);
    flushEcho('【更新提示】自动更新只会更新需要更新的文件！<br/>');
    sleep(1);
    $title = '自动更新中';
    if (is_array($arr)) {
        if ($arr['code'] == 0) {
            $server_url2 = $server_url;
            $count       = count($arr['data']);
            flushEcho('【更新提示】远程文件列表获取成功，共' . $count . '个文件！<br/>');
            flushEcho('【更新提示】正在执行更新列表中的文件！<br/>');
            $num   = isset($_GET['num']) && $_GET['limit'] > 0 ? intval($_GET['num']) : 0;
            $limit = isset($_GET['limit']) && $_GET['limit'] > 10 ? intval($_GET['limit']) : 300;
            $max   = isset($_GET['max']) ? $_GET['max'] : 30;
            $ok    = 1;
            $size  = 0;
            if ($num >= $count) {
                sleep(1);
                flushEcho('【更新提示】自动更新完成，感谢使用若梦云商城Plus！<a href="./list.php">回到订单管理</a><br/>');
                die();
            }
            for ($i = 0; $i < $limit; $i++) {
                if ($ok >= $max) {
                    break;
                }
                if ($num >= $count) {
                    $num++;
                    break;
                }
                $num++;
                if (isset($arr['data'][$num + $i])) {
                    $item     = $arr['data'][$num + $i - 1];
                    $filename = ltrim($item['path'], '/');
                    $filepath = ROOT . $filename;
                    if (stripos($filepath, 'admuser') !== false) {
                        $filepath = str_replace('admuser', $admin_path, $filepath);
                    }
                    $filesize = filesize($filepath);
                    if (!is_file($filepath) || abs($filesize - $item['info']['size']) >= 2) {
                        //判断文件需要是否更新
                        $durl = $server_url2 . 'Api/update.php?act=getFileContent';
                        $durl .= '&path=' . base64_encode($filename) . '&authcode=' . $authcode . '&url=' . $_SERVER['HTTP_HOST'];
                        //$ret = true;
                        \core\File::checkDir(dirname($filepath));
                        $ret = \core\File::copyWebFileByGet($durl, $filepath);
                        // if (class_exists('\core\File')) {

                        // } else {
                        //     checkDir(dirname($filepath));
                        //     $ret = copyWebFile($durl, $filepath);
                        // }
                        if ($ret !== true && !is_string($ret)) {
                            $ret = '本地权限异常:' . $filepath;
                        }

                        $size = $size + floatval($item['size']);
                        if ($ret === true) {
                            flushEcho('【更新日志】未更新文件 => ' . $filename . ' 更新成功！<br/>');
                        } else {
                            flushEcho('【更新日志】未更新文件 => ' . $filename . ' 更新失败，' . $ret . '<br/>');
                        }
                        if ($item['size'] > 150 || $size > 400) {
                            break;
                        }
                    }
                }
            }
            $url = './update.php?auto=1&num=' . $num . '&limit=' . $limit . '&max=' . $max;
            flushEcho('【更新日志】本轮更新完毕，即将跳转到下一轮！<br/>');
            sleep(3);
            echo '<script>window.location.href=\'' . $url . '\';</script>';
        } else {
            showmsg('自动更新失败，' . $arr['msg'], 3);
        }
    } else {
        showmsg('自动更新失败，请稍后再试或手动更新！', 3);
    }
} elseif ($act == "updateNew") {
    $data  = input('post.data', 1);
    $start = intval($data['start']);
    $limit = intval($data['limit']);
    if ($limit < 300) {
        $limit = 300;
    }
    $type    = isset($data['type']) ? $data['type'] : 'updater';
    $file    = ROOT . 'includes/core/softList.' . $type . '.txt';
    $content = '';
    $arr     = null;
    $size    = 0;
    $timeout = 0;
    $time    = time();
    if (is_file($file) && $content = file_get_contents($file)) {
        if (strlen($content) > 128) {
            $arr = @json_decode(base64_decode($content), true);
        }
    }
    $server_url = getAuthServer(false, 'v1');
    $url        = $server_url . 'Api/update.php?act=getFileList&authcode=' . $authcode . '&url=' . $_SERVER['HTTP_HOST'];
    if (!is_array($arr) || $time - strtotime($arr['updatetime']) > 60) {
        $text = cm_curl($url, 30);
        $arr  = json_decode($text, true);
        if (!is_array($arr)) {
            $arr = ['code' => -1, 'msg' => '当前服务器不支持在线更新，请手动下载更新包覆盖更新', 'result' => mb_substr($text, 0, 300)];
        } else {
            @file_put_contents(ROOT . 'includes/core/softList.' . $arr['type'] . '.txt', base64_encode($text));
        }
    }

    $result         = [];
    $result['msg']  = 'succ';
    $result['code'] = -1;
    $result['data'] = [];
    if (is_array($arr)) {
        if ($arr['code'] == 0) {
            $server_url2 = getAuthServer(false, 'v2');
            $count       = count($arr['data']);
            $last        = [];
            $list_succ   = [];
            $list_warn   = [];
            // $next        = [];
            // if ($start + $limit + 1 <= $count) {
            //     for ($i = 0; $i < $limit; $i++) {
            //         if (isset($arr['data'][$start + $limit + $i])) {
            //             $item     = $arr['data'][$start + $limit + $i];
            //             $filename = $item['path'];
            //             $filepath = ROOT . ltrim($filename, '/');
            //             $durl     = $server_url2 . 'Api/update.php?act=getFileContent';
            //             $durl .= '&path=' . base64_encode($filename);
            //             $next[$i] = [
            //                 'durl'     => $durl,
            //                 'filename' => $filename,
            //                 'filepath' => $filepath,
            //             ];
            //         }
            //     }
            // }
            $now        = $start;
            $white_list = [
                'includes/version.php',
                'includes/common.php',
                'ajax.php',
            ];
            $durl = $server_url2 . 'Api/update.php?act=getFileContent';
            for ($i = 0; $i < $limit; $i++) {
                $now += 1;
                if ($now <= $count && isset($arr['data'][$now - 1])) {
                    $item     = $arr['data'][$now - 1];
                    $filename = ltrim($item['path'], '/');
                    $filepath = ROOT . $filename;
                    if (stripos($filepath, 'admuser') !== false) {
                        $filepath = str_replace('admuser', $admin_path, $filepath);
                    }
                    $filesize   = filesize($filepath);
                    $needUpdate = false;
                    if (!is_file($filepath) || ($filesize - $item['info']['size']) != 0) {
                        $needUpdate = true;
                    }

                    if ($needUpdate) {
                        setLog(
                            "开始执行\n|-更新文件名称：" . $filename
                            . "\n|-索引：" . $now . "; 累计：" . $count
                            . "\n|-本地文件路径：" . $filepath
                            . "\n|-本地文件大小：" . $filesize
                            . "\n|-更新文件索引：" . ($now - 1)
                            . "\n|-是否需要更新：是"
                            . "\n|-下一个文件信息：" . ($now < $count ? $arr['data'][$now]['path'] : '无'),
                            'UpdateStart'
                        );
                    } else {
                        setLog(
                            "开始执行\n|-更新文件名称：" . $filename
                            . "\n|-本地文件路径：" . $filepath
                            . "\n|-索引：" . $now . "; 累计：" . $count
                            . "\n|-本地文件大小：" . $filesize . ';云端文件大小：' . $item['info']['size']
                            . "\n|-下一个文件信息：" . ($now < $count ? $arr['data'][$now]['path'] : '无'),
                            'UpdateStart'
                        );
                    }

                    if ($needUpdate || in_array($filename, $white_list)) {
                        setLog("更新执行日志\n|开始更新", 'UpdateRun');
                        //判断文件需要是否更新
                        $durl = $durl . '&path=' . base64_encode($filename) . '&authcode=' . $authcode . '&url=' . $_SERVER['HTTP_HOST'];
                        $ret  = true;
                        setLog("更新执行日志\n|更新日志：" . $durl, 'UpdateRun');
                        try {
                            \core\File::checkDir(dirname($filepath));
                            $ret = \core\File::copyWebFileByGet($durl, $filepath, $item['info']);
                        } catch (\Exception $e) {
                            $ret = '运行错误:' . $e->getMessage();
                        }

                        if ($ret !== true && !is_string($ret)) {
                            $ret = '文件权限异常，请尝试手动创建文件夹路径:' . $filepath;
                        }

                        setLog("更新执行结束\n|-本地文件路径：" . $filepath . "\n|-更新结果：" . (is_string($ret) ? $ret : '更新成功'), 'UpdateEnd');
                        $row = [
                            //'durl'        => $durl,
                            'name'        => $filename,
                            'size_update' => $item['info']['size'],
                            'size_local'  => $filesize,
                            'size_value'  => abs($filesize - $item['info']['size']) . 'bit',
                        ];
                        $row['status'] = $ret === true ? '更新成功' : $ret;
                        //die($filepath . '|' . date("Y-m-d H:i:s", filemtime($filepath)));
                        $size = $size + floatval($item['size']);
                        array_push($list_succ, $row);
                        if ($item['size'] > 150 || $size > 400) {
                            break;
                        }
                    } else {
                        if (count($list_warn) < 10) {
                            $list_warn[] = [
                                //'durl'        => $durl,
                                'name'        => $filename,
                                'size_update' => $item['info']['size'],
                                'size_local'  => $filesize,
                                'size_value'  => abs($filesize - $item['info']['size']) . 'bit',
                            ];
                        }
                    }
                }
            }

            if ($now >= $count) {
                $result['msg'] = '程序已成功更新到' . $arr['ver'] . '！感谢使用若梦云商城Plus';
            }

            $size           = round($size / 1024, 2);
            $result['code'] = 0;
            $result['data'] = [
                'type'       => $arr['type'],
                'start'      => $now,
                'now'        => $now,
                'count'      => $count,
                'size_count' => $arr['size'],
                'size_now'   => round($size + floatval($data['size_now']), 2),
                //'last'      => $last,
                'list_succ'  => $list_succ,
                'list_warn'  => $list_warn,
                //'next'      => $next,
            ];

            $result['data']['size_need'] = round(floatval($arr['size']) - $result['data']['size_now'], 2) . 'MB';
            $result['data']['size_now'] .= 'MB';
            $timeout                   = time() - $time;
            $result['data']['usetime'] = $timeout . '秒';
            $result['time']            = $date;
            $result['server']          = $server_url2;
            if ($timeout >= 50) {
                $result['data']['needtime'] = '40分钟左右';
            } elseif ($timeout >= 30) {
                $result['data']['needtime'] = '30分钟左右';
            } elseif ($timeout >= 25) {
                $result['data']['needtime'] = '20分钟内';
            } elseif ($timeout >= 20) {
                $result['data']['needtime'] = '15分钟内';
            } elseif ($timeout >= 10) {
                $result['data']['needtime'] = '10分钟内';
            } elseif ($timeout >= 5) {
                $result['data']['needtime'] = '5分钟内';
            } else {
                $result['data']['needtime'] = '2分钟内';
            }
            // $result['data']['needtime'] = intval($result['data']['size_need'] / $size * $timeout * 1.3 / 60);
            saveSetting('index_jsver', date('YmdHis'));
            exit(json_encode($result));
        } else {
            $arr['api_url']   = $url;
            $result['result'] = $arr;
            $result['msg']    = isset($arr['msg']) ? $arr['msg'] : '更新服务器维护中，请稍后再试！';
            exit(json_encode($result));
        }
    } else {
        $result['code'] = -2;
        $result['data'] = $data;
        $result['msg']  = $arr['msg'];
        exit(json_encode($result));
    }
}
include './head.php';

delUpdateFile();
$data     = checkUpdate('update');
$checkMsg = '';
//$checkMsg = checkZipExt();

echo ' <div class="col-sm-12 col-md-12 col-lg-12 center-block" style="float: none;padding-top: 10px">

      <div class="block">
        <div class="block-title"><h3 class="panel-title"><?php echo $title?></h3>
</div>
<div class="">
    <div class="alert alert-info" id="update-msg">
        ' . ($checkMsg != '' ? '<li class="list-group-item" style="color:red">' . $checkMsg . '</li>' : null) . '
        ' . $data['msg'] . '
    </div>
    <form action="" method="POST" role="form">
        <p><a class="btn btn-primary form-control updateSubmit">立即更新</a></p>';
echo '
    </form>
    <div id="update-info" class="alert" style="background-color:#F8F8FF;color: #0c69c6;">
        ' . $data['uplog'] . '
    </div>
</div>
</div>
</div>
</div>
<script src="./assets/js/update.js?' . $jsver . '"></script>
<script type="text/javascript">
if (typeof pageLoad == "undefined" || pageLoad !== true) {
    layer.alert("缺少静态js文件，请前往【修复工具】修复或【主站设置->系统在线更新】操作后再试！");
}
</script>';
