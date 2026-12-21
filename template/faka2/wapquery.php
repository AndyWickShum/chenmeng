<?php
if (!defined('IN_CRONLITE')) {
    exit();
}

if ($isLogin2 == 1) {
    $cookiesid = $userrow['zid'];
}

function display_zt($zt, $id = 0)
{
    if ($zt == 1) {
        return '<font color=green>已完成</font>';
    } elseif ($zt == 2) {
        return '<font color=orange>正在处理</font>';
    } elseif ($zt == 3) {
        return '<font color=red>异常</font>';
    } elseif ($zt == 4) {
        return '<font color=grey>已退单</font>';
    } elseif ($zt == 10) {
        return '<font color=#8E9013>待退款</font>';
    } else {
        return '<font color=blue>待处理</font>';
    }

}

$qq = trim(daddslashes($_GET['qq']));
$rs = $DB->query("SELECT tid,name FROM pre_tools WHERE 1 order by sort asc");
while ($res = $rs->fetch()) {
    $shua_func[$res['tid']] = $res['name'];
}

if (empty($qq)) {
    $userid = $cookiesid;
    if ($isLogin2 === 1) {
        $userid = $userrow['zid'];
    }

    $rs = $DB->query("SELECT * FROM pre_orders WHERE `userid`=:userid order by id desc", [':userid' => $userid]);
} else {
    if ($conf['query_orderid'] == 1) {
        $data = [':id' => $qq, ':payorder' => $qq, ':input' => $qq, ':input2' => $qq, ':input3' => $qq, ':input4' => $qq, ':input5' => $qq];
        $rs   = $DB->query("SELECT * FROM pre_orders WHERE id=:id  or payorder=:payorder or input=:input or input2=:input2 or input3=:input3 or input4=:input4 or input5=:input5 order by id desc", $data);
    } else {
        $data = [':payorder' => $qq, ':input' => $qq, ':input2' => $qq, ':input3' => $qq, ':input4' => $qq, ':input5' => $qq];
        $rs   = $DB->query("SELECT * FROM pre_orders WHERE payorder=:payorder or input=:input or input2=:input2 or input3=:input3 or input4=:input4 or input5=:input5 order by id desc", $data);
    }
}

$record = array();
$count  = 0;
while ($res = $DB->fetch($rs)) {
    $count++;
    $skey     = getOrderSkey($res, 'get');
    $record[] = array('id' => $res['id'], 'tid' => $res['tid'], 'input' => $res['input'], 'money' => $res['money'], 'name' => $shua_func[$res['tid']], 'value' => $res['value'], 'addtime' => $res['addtime'], 'endtime' => $res['endtime'], 'result' => $res['result'], 'status' => $res['status'], 'djzt' => $res['djzt'], 'skey' => $skey);
}

$cssadd = '<link rel="stylesheet" href="' . $cdnserver . 'assets/faka2/css/user.css"/>';
include_once TEMPLATE_ROOT . 'faka2/head2.php';
?>
<style>
td.wbreak{max-width:420px;word-break:break-all;}
#orderItem .orderTitle{word-break:keep-all;}
#orderItem .orderContent{word-break:break-all;}
td{padding: 5px;border-top: 1px solid #ddd;}
.table{width: 100%;max-width: 100%;margin-bottom: 20px;}
.table>tbody>tr>td.info{background-color: #d9edf7;}
</style>
<div class="search w">
<form action="?" method="get"><input type="hidden" name="mod" value="query"/>
    <input name="qq" type="text" class="search_input" placeholder="请输入订单号或填写的联系方式查询"><input name="submit" type="submit" class="search_submit" value="查询">
</form>
</div>
<div class="menux"><div align="center">订单管理</div></div>

<?php
if ($count > 0) {
    foreach ($record as $row) {
        echo '<div class="msg w"><div class="msg_title">&nbsp;<font class="bl_type" style="background-color:#019bbc">自动发货</font> ID:' . $row['id'] . ' <font size="2" color="#cbcbcb">' . $row['addtime'] . '</font></div><div class="msg_title2"><h1>商品：<a href="./?mod=buy&tid=' . $row['tid'] . '">' . $row['name'] . '</a></h1><span></span></div><div class="msg_content">总价' . $row['money'] . '元 数量' . $row['value'] . '个 ' . display_zt($row['status']) . ' ' . (($row['djzt'] == 3 || $row['djzt'] == 4) ? '<a href="./?mod=faka&id=' . $row['id'] . '&skey=' . $row['skey'] . '" title="点击查看卡密"><span class="bl_type" style="background-color:#c500e8;">提取卡密</span></a>' : '<a href="javascript:showOrder(' . $row['id'] . ',\'' . $row['skey'] . '\')" title="点击查看订单详情"><span class="bl_type" style="background-color:#5aab03;">查看详情</span></a>') . '</div></div>';
    }
}
?>
<div class="bl_more"> <div  class='text-right'><ul class='pagination'>       <li><span class="rows">共<?php echo $count ?>条</span> </li></ul></div></div>

<div class="m_user w">
<a href="#">返回顶部</a>
</div>

<div class="copyright">Copyright <?php echo date("Y") ?> <?php echo $conf['sitename'] ?></div>
</div>
<script src="<?php echo $cdnpublic ?>jquery/1.12.4/jquery.min.js"></script>
<script src="<?php echo $cdnpublic ?>layer/3.4.0/layer.js"></script>
<script type="text/javascript">
$(window).load(function() {
    $("#status").fadeOut();
    $("#preloader").delay(350).fadeOut("slow");
})

function orderStatus($zt, $is_curl) {
    if ($zt == 1 && $is_curl == 2) return '<font color=green>已处理</font>';
    else if ($zt == 1 && $is_curl == 4) {
        return '<font color=green>已**</font>';
    } else if ($zt == 1) {
        return '<font color=green>已完成</font>';
    } else if ($zt == 2) {
        return '<font color=orange>正在处理</font>';
    } else if ($zt == 3) {
        return '<font color=red>异常中</font>';
    } else if ($zt == 4) {
        return '<font color=grey>已退款</font>';
    } else if ($zt == 10) {
        return '<font color=#8E9013>待退款</font>';
    } else {
        if ($is_curl == 4) {
            return '<font color=blue>待**</font>';
        } else {
            return '<font color=blue>待处理</font>';
        }
    }
}

function showOrder(id, skey) {
    var ii = layer.load(2, {
        shade: [0.1, '#fff']
    });
    $.ajax({
        type: "POST",
        url: "/ajax.php?act=order",
        data: {
            id: id,
            skey: skey
        },
        dataType: 'json',
        success: function(data) {
            layer.close(ii);
            if (data.code == 0) {
                var item = '<table class="table table-condensed table-hover">';
                item += '<tr><td colspan="6" style="text-align:center"><b>订单基本信息</b></td></tr><tr><td class="info" style="min-width:80px">订单编号</td><td colspan="5">' + id + '</td></tr><tr><td class="info" style="min-width:80px">商品名称</td><td colspan="5">' + data.name + '</td></tr><tr><td class="info" style="min-width:80px">订单金额</td><td colspan="5">' + data.money + '元</td></tr><tr><td class="info" style="min-width:80px">购买时间</td><td colspan="5">' + data.date + '</td></tr><tr><td class="info" style="min-width:80px">下单信息</td><td colspan="5">' + data.inputs + '</td><tr><td class="info" style="min-width:80px">订单状态</td><td colspan="5">' + orderStatus(data.status, data.is_curl) + '</td></tr>';
                if (data.status == 1 && data.show_endtime && data.endtime != "") {
                    item += '<tr><tr><td class="info" style="min-width:80px">完成时间</td><td colspan="5">' + data.endtime + '</td><tr>';
                } else if (data.show_usetime && data.show_usetime == 1 && data.usetime != "") {
                    item += '<tr><tr><td class="info" style="min-width:80px">处理耗时</td><td colspan="5"><span style="background-color:#42a1ff;padding:4px 6px;border-radius:5px" id="order_usetime">0小时0分0秒</span></td><tr>';
                }
                if (typeof(data.kminfo) == "string") {
                    item += '<tr><td colspan="6" style="text-align:center"><b>以下是你的卡密信息</b></td><tr><td colspan="6">' + data.kminfo + '</td></tr>';
                } else {
                    if (data.list && data.list.order_state) {
                        item += '<tr><td colspan="6" style="text-align:center"><b>订单实时状态(软件提供仅供参考)</b></td><tr><td class="warning">下单数量</td><td>' + data.list.num + '</td><td class="warning">下单时间</td><td colspan="3">' + data.list.add_time + '</td></tr><tr><td class="warning">初始数量</td><td>' + data.list.start_num + '</td><td class="warning">当前数量</td><td>' + data.list.now_num + '</td><td class="warning">订单状态</td><td><font color=blue>' + data.list.order_state + '</font></td></tr>';
                    } else if (typeof(data.expressInfo) == "object" && typeof(data.expressInfo.msg) == "string") {
                        var expressData = data.expressInfo;
                        if (expressData.code == 0) {
                            item += '<tr><td colspan="6" style="text-align:center"><b>快递/物流进度信息[仅供参考]</b></td>';
                            item += '<tr><td colspan="3" class="warning">处理耗时</td><td >' + expressData.data.takeTime + '</td></tr>';
                            item += '<tr><td colspan="3" class="warning">快递类型</td><td ><img width="25px" src="' + expressData.data.logo + '"/>&nbsp;' + expressData.data.expName + '</td></tr>';
                            if (!!expressData.data.courier) item += '<tr><td colspan="3" class="warning">快递员姓名</td><td>&nbsp;' + expressData.data.courier + '</td></tr>';
                            if (!!expressData.data.courierPhone) item += '<tr><td colspan="3" class="warning">快递员电话</td><td>&nbsp;' + expressData.data.courierPhone + '</td></tr>';
                            item += '<tr><td colspan="3" class="warning">签收状态</td><td>' + expressData.data.status + '</td></tr>';
                            $.each(expressData.data.list, function(i, res) {
                                item += '<tr><td colspan="2" class="warning">' + res.time + '</td><td colspan="4">' + res.status + '</td></tr>';
                            });
                        } else {
                            item += '<tr><td colspan="6" style="text-align:center"><b>订单物流信息</b></td><tr><td class="warning">查询状态</td><td>' + expressData.msg + '</td>';
                            item += '</tr>';
                        }
                    }
                    if (data.result) {
                        item += '<tr><td colspan="6" style="text-align:center"><b>处理结果</b></td><tr><td colspan="6">' + data.result + '</td></tr>';
                    }
                }
                if (!!data.show_desc && typeof(data.desc) == "string" && data.desc != "") {
                    item += '<tr><td colspan="6" style="text-align:center"><b>商品简介</b></td><tr><td colspan="6" style="white-space: normal;">' + data.desc + '</td></tr>';
                }
                item += '</table>';
                if ($("#showOrder").length > 0) {
                    $("#showOrder_content").html(item);
                    $("#showOrder").modal('show');
                } else {
                    var area = [$(window).width() > 640 ? '540px' : '97%', 'auto'];
                    layer.open({
                        type: 1,
                        title: ['请收藏本站网址到浏览器书签-方便查单', 'color:red'],
                        area: area,
                        content: item,
                        btn: '关闭窗口',
                        success: function(layero, index) {
                            if (data.show_usetime && data.usetime && data.usetime > 0) {
                                getUseTime(data.usetime, "#order_usetime");
                            }
                            //重定义高度
                            let lh = $(layero).height();
                            let wh = $(window).height();
                            if (lh > wh) {
                                console.log('已重定义弹窗样式');
                                layer.style(index, {
                                    top: '12px',
                                    bottom: '8px',
                                    height: (wh - 20) + 'px'
                                });
                            }
                        }
                    });
                }
            } else {
                layer.alert(data.msg);
            }
        }
    });
}
</script>
</body>
</html>
