<?php
if (!defined('IN_CRONLITE')) {
    exit();
}

if (checkmobile() && !$_GET['pc'] || $_GET['mobile']) {include_once TEMPLATE_ROOT . 'faka2/wapquery.php';exit;}

function display_ztQt($zt)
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

if ($isLogin2 == 1) {
    $cookiesid = $userrow['zid'];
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

include_once TEMPLATE_ROOT . 'faka2/head.php';
?>
<style type="text/css">
.query {
    padding: 25px;
    min-height: 300px;
}
.query .in {
    height: 45px;
    border: 1px solid #ff6600;
    -webkit-border-radius: 3px;
    -moz-border-radius: 3px;
    border-radius: 3px;
    width: 65%;
    margin-right: auto;
    margin-left: auto;
    overflow: hidden;
}
.query .in .in_l {
    float: left;
    width: 80%;
    height: 100%;
}
.query .in .in_r {
    float: right;
    height: 100%;
    width: 20%;

}
.query .in input {
    margin: 0px;
    border-top-width: 0px;
    border-right-width: 0px;
    border-bottom-width: 0px;
    border-left-width: 0px;
    border-top-style: none;
    border-right-style: none;
    border-bottom-style: none;
    border-left-style: none;
    height: 100%;
    width: 100%;
    line-height: 45px;
    font-size: 18px;
    padding-top: 0px;
    padding-right: 0px;
    padding-bottom: 0px;
    padding-left: 1%;
}
.query .in .in_r input {
    cursor: pointer;
    background-color: #F60;
    font-size: 20px;
    line-height: 45px;
    color: #FFF;
    font-weight: bold;
    padding: 0px;
    width: 100%;
    -webkit-border-radius: 0px;
    -moz-border-radius: 0px;
    border-radius: 0px;
}
#kong .query .title {
    text-align: center;
    height: 50px;
    line-height: 50px;
    margin-bottom: 15px;
}
.title2 {
    text-align: center;
    height: 25px;
    line-height: 25px;
    margin-bottom: 15px;
    font-size: 14px;
    color: #ff253a;
}
td.stitle{max-width:380px;}
td.wbreak{max-width:420px;word-break:break-all;}
#orderItem .orderTitle{word-break:keep-all;}
#orderItem .orderContent{word-break:break-all;}
.table>tbody>tr>td{padding: 5px;border-top: 1px solid #ddd;}
.table{width: 100%;max-width: 100%;margin-bottom: 20px;margin: 0;}
.table>tbody>tr>td.info{background-color: #d9edf7;}
</style>
<div id="kong">
  <div class="query">
  <div class="title">请输入订单号，下单账号查询</div>
    <form action="?" method="get"><input type="hidden" name="mod" value="query"/>
    <div class="in">
      <div class="in_l"><input type="text" name="qq" placeholder="请输入订单号或填写的联系方式查询"/></div>
      <div class="in_r"><input type="submit" value="订单查询" /></div>
    </div>
    </form><br/>
      <div class="title2">注意：超过24小时的订单禁止查询，如果您想长期保留订单，请您注册成为我们的会员。</div>
 <br/><font size="4" color="#000000" title="这是您最近的购买记录">这是您最近的购买记录</font>
 <br/> <table width="100%" border="0" cellspacing="0" cellpadding="10">
      <thead>
        <th style="text-align:center">订单ID</th>
        <th>名称</th>
        <th style="text-align:center">数量</th>
        <th style="text-align:center">金额</th>
        <th style="text-align:center">状态</th>
        <th style="text-align:center">日期</th>
        <th style="text-align:center">操作</th>
      </thead>
      <tbody>
<?php
if ($count > 0) {
    foreach ($record as $row) {
        echo '<tr><td>' . $row['id'] . '</td><td class="stitle"><a target="_blank" href="./?mod=buy&tid=' . $row['tid'] . '">' . $row['name'] . '</a></td><td>' . $row['value'] . '</td><td>' . $row['money'] . '元</td><td>' . display_ztQt($row['status']) . '</td><td><a>' . $row['addtime'] . '</a></td><td><a href="javascript:showOrder(' . $row['id'] . ',\'' . $row['skey'] . '\')" title="点击查看订单详情" class="button button-primary button-rounded button-tiny">详情</a>&nbsp;' . (($row['djzt'] == 3 || $row['djzt'] == 4) ? '<a href="./?mod=faka&id=' . $row['id'] . '&skey=' . $row['skey'] . '" title="点击查看卡密" class="button button-highlight button-rounded button-tiny">提卡</a>' : null) . '</td></tr>';
    }
} else {
    echo '<tr><td scope="col" colspan="7"><span class="empty">无记录!</span></td></tr>';
}
?>
    </tbody></table><br/> <div  class='text-right'><ul class='pagination'>       <li><span class="rows">共<?php echo $count ?>条</span> </li></ul></div></div>

</div>
<div id="footer">
            <?php echo date("Y") ?> <?php echo $conf['sitename'] ?>
</div>
<script src="<?php echo $cdnpublic ?>jquery/1.12.4/jquery.min.js"></script>
<script src="<?php echo $cdnpublic ?>layer/3.4.0/layer.js"></script>
<script>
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