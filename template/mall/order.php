<?php
if (!defined('IN_CRONLITE')) {
    exit();
}

if ($isLogin2 !== 1) {
    exit("<script language='javascript'>window.location.href='./user/login.php';</script>");
}

$title = '我的订单';
?>
<?php include_once TEMPLATE_ROOT . 'mall/head.php';?>
<link rel="stylesheet" href="<?php echo $cdnserver ?>assets/cmui/css/bootstrap-simplify.css?<?php echo VERSION ?>"/>
<style type="text/css">
#myOrder .headerbox .header {
    background: #fff;
}
.orderbox{
	background: #fff;
	padding: 3px 6px;
	margin-top: 3.5rem;
}
.orderbox .header{
	padding: 3px 10px;
}
.form-inline .btn{
		margin-left: 5px;
}
.form-inline .btn-text{
		padding-left: 3px;
}

.order-info{
	display: block;
}

.order-info p{
	word-break: break-all;
	word-wrap: break-word;
}

.order-more{
	display: none;
}

.order-more p{
	word-break: break-all;
	word-wrap: break-word;
}

p.order-btn{
	display: block;
	margin-bottom: 5px;
}

.close_more{
	display: none;
}

@media (max-width: 992px) {
	.orderbox{
		padding: 3px 2px;
	}
	.orderbox .header{
		padding: 3px 5px;
	}
	.form-inline{
		display: flex;
	}
	.form-inline .form-group{
		display: flex;
	}

	.form-inline .form-group label{
		display: none;
	}
	.form-inline .form-control{
		display:inline-block;
		margin-left: 5px;
	}
	.form-inline input.form-control{
		padding: 3px 5px;
		font-size: 12px;
	}
	.form-inline .btn{
		padding: 2px 4px;
		font-size: 12px;
		max-height: 33px;
		 line-height: 2.4;
	}

	.pagination{
		display: flex;
		flex-direction: row;
	}

	.pagination .pageSize{
		line-height: 3.0;
	}
	.pagination>li>input, .pageInput{
		margin-top: 2px;
		width: 20px;
	}
}
</style>
</head>
<body id="myOrder">
<!-- model-->
<div class="modal fade" id="search" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
aria-hidden="true" style="display: none;">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">
					<span aria-hidden="true">
						&times;
					</span>
					<span class="sr-only">
						Close
					</span>
				</button>
				<h4 class="modal-title" id="myModalLabel">
					订单状态说明
				</h4>
			</div>
			<li class="list-group-item">
				<font color="blue">
					<b>
						待处理
					</b>
				</font>
				：说明订单还未开始处理，请耐心等待处理！
			</li>
			<li class="list-group-item">
				<font color="green">
					<b>
						已完成
					</b>
				</font>
				：说明提提交到服务器了，请耐心等待刷完！
				<br>
			</li>
			<li class="list-group-item">
				<font color="red">
					<b>
						异　常
					</b>
				</font>
				：说明下单账号信息错误，请联系客服处理！
			</li>
			<li class="list-group-item">
				<font color="orange">
					<b>
						处理中
					</b>
				</font>
				：说明您的订单正在处理中,耐心等待哦！
			</li>
			<li class="list-group-item">
				<font color="#FF6A6A">
					<b>
					  待退款
					</b>
				</font>
				：说明订单无法处理,请联系平台客服处理退款
			</li>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">
					关闭
				</button>
			</div>
		</div>
	</div>
</div>
<!-- model end-->
<div class="headerbox">
    <div class="header">
        <div class="headerflex">
            <div class="headerL">
                <a onclick="javascript:history.back(-1)" class="goback">
                    <i class="fa fa-angle-left"></i>
                </a>
            </div>
            <div class="headerTit">
                <?php echo $title ?>
            </div>
            <div class="headerBtn">
                <a href="/?act=my">回到我的</a>
            </div>
        </div>
    </div>
</div>
<div class="spacing"></div>
<div class="spacing"></div>
<div class="clear"></div>
<div class="orderbox">
		<?php
function display_zt($zt)
{
    if ($zt == 1) {
        return '<font color=green>已完成</font>';
    } elseif ($zt == 2) {
        return '<font color=orange>正在处理</font>';
    } elseif ($zt == 3) {
        return '<font color=red>异常</font>';
    } elseif ($zt == 4) {
        return '<font color=grey>已退款</font>';
    } elseif ($zt == 10) {
        return '<font color=#8E9013>待退款</font>';
    } elseif ($zt == -1) {
        return '<font color=#9E9E9E>创建中</font>';
    } else {
        return '<font color=blue>待处理</font>';
    }
}

$rs = $DB->query("SELECT * FROM cmy_tools WHERE active=1");
while ($res = $DB->fetch($rs)) {
    $cmy_func[$res['tid']] = $res['name'];
}

$pagesize = 10;
$pages    = intval($numrows / $pagesize);
if ($numrows % $pagesize) {
    $pages++;
}
if (isset($_GET['page'])) {
    $page = intval($_GET['page']);
} else {
    $page = 1;
}
$offset = $pagesize * ($page - 1);
if (isset($_GET['kw']) && !empty($_GET['kw'])) {
    $kw       = input('get.kw');
    $link     = '&kw=' . $kw;
    $type     = -1;
    $sql_data = array(
        ':input'    => $kw,
        ':id'       => $kw,
        ':payorder' => $kw,
        ':zid'      => $userrow['zid'],
    );
    $numrows = $DB->count("SELECT count(*) from `pre_orders` WHERE (`input`=:input or `id`=:id or `payorder`=:payorder) and zid=:zid", $sql_data);
    $con     = '
    <div class="header">
	<div class="well well-sm" style="margin: 0;">包含 ' . $kw . ' 的共有 <b>' . $numrows . '</b> 个订单。[<a href="/?act=order" style="color:#FF9800">查看全部</a>]</div>
	<br>
	<div class="wrapper">';

    $sql_data = array_merge($sql_data, array(
        ':offset'   => $offset,
        ':pagesize' => $pagesize,
    ));

    $rs = $DB->query("SELECT * FROM `pre_orders` WHERE (`input`=:input or `id`=:id or `payorder`=:payorder) and zid=:zid order by id desc limit :offset, :pagesize", $sql_data);
} else {
    $numrows = $DB->count("SELECT count(*) from `pre_orders` where zid= ?", [$userrow['zid']]);

    $sql_data = array(
        ':zid'      => $userrow['zid'],
        ':offset'   => $offset,
        ':pagesize' => $pagesize,
    );
    $link = '';
    $type = intval(input('get.type'));
    if (isset($_GET['type']) && $type != -1) {
        $sql_data[':status'] = $type;

        $link    = '&type=' . $type;
        $numrows = $DB->count("SELECT count(*) from `pre_orders` where zid= ? AND `status`= ?", [$userrow['zid'], $type]);
        $con     = '
	    <div class="header">
		<div class="well well-sm" style="margin: 0;">当前包含 ' . display_zt($type) . ' <b>共有' . $numrows . '</b> 个订单。[<a href="/?act=order" style="color:#FF9800">查看全部</a>]</div>
		<br>
		<div class="wrapper">';
        $rs = $DB->query("SELECT * FROM `pre_orders` WHERE zid=:zid AND `status`=:status  order by id desc limit :offset, :pagesize", $sql_data);
    } else {
        $type    = -1;
        $link    = '';
        $numrows = $DB->count("SELECT count(*) from `pre_orders` where zid= ?", [$userrow['zid']]);
        $ondate  = $DB->count("SELECT count(*) from `pre_orders` where status=1 and zid= ?", [$userrow['zid']]);
        $ondate2 = $DB->count("SELECT count(*) from `pre_orders` where status=2 and zid= ?", [$userrow['zid']]);
        $con     = '
	    <div class="header">
		<div class="well well-sm" style="margin: 0;">我共有 <b>' . $numrows . '</b> 个订单，其中已完成的有 <b>' . $ondate . '</b> 个，正在处理的有 <b>' . $ondate2 . '</b> 个。</div>
		<br>
		<div class="wrapper">';
        $rs = $DB->query("SELECT * FROM `pre_orders` WHERE zid=:zid order by id desc limit :offset, :pagesize", $sql_data);
    }

}
$con .= '
<form action="?" method="GET" class="form-inline">
  <input type="hidden" name="act" value="order"/>
  <div class="form-group">
    <label>搜索订单</label>
    <input type="text" class="form-control" name="kw" placeholder="输入下单账号">
    <select name="type" class="form-control" default="' . $type . '"><option value="-1">所有订单</option><option value="0">待处理</option><option value="2">正在处理</option><option value="1">已完成</option><option value="3">异常中</option><option value="4">已退款</option><option value="10">待退款</option></select>
  </div>
  <button type="submit" class="btn btn-primary">搜索</button>&nbsp;
  <a href="#" data-toggle="modal" data-target="#search" id="search" class="btn btn-success"><i class="fa fa-exclamation-circle"></i><span class="btn-text">状态说明<span></a>
</form>
<!-- Trigger -->
<button id="copyExporder" data-clipboard-text="">
</button>
 ';
echo $con;
?>
			<div class="">
				<table class="table table-striped b-t b-light">
					<thead>
						<tr>
							<th>
								订单信息
							</th>
							<th>
							   订单状态
							</th>
							<th>
								操作
							</th>
						</tr>
					</thead>
					<tbody>

<?php

while ($res = $DB->fetch($rs)) {
    $input = $res['input'];
    if ($res['userid'] != $userrow['zid']) {
        $count = $DB->count("SELECT count(*) FROM `pre_faka` WHERE `orderid`= ?", [$res['id']]);
        if ($count > 0) {
            //卡密商品禁止查看下单信息
            $input = '******<span class="tips_small">(为保护数据已隐藏)</span>';
        }
        $skey = '';
    } else {
        $skey = md5($res['id'] . SYS_KEY . $userrow['zid'] . $res['id']);
    }

    echo '<tr id="' . $res['id'] . '">
			<td>
				<div class="order-info">
					<p>商品名称：' . $cmy_func[$res['tid']] . '</p>
					<p>下单账号：' . $input . '</p>
					<p>订单时间：' . $res['addtime'] . '</p>
				</div>
				<div class="order-more">
					<p>交易单号：' . $res['payorder'] . '</p>
					<p>订单份数：' . $res['value'] . '</p>
					';
    if ($res['exporder']) {
        echo '<p>物流单号：' . $res['exporder'] . '&nbsp;<a onclick="copyText(\'' . $res['exporder'] . '\')" class="btn btn-danger btn-xs">复制</a></p>';
    }
    echo '
				</div>
			</td>
			<td>
				' . display_zt($res['status']) . '
			</td>
			<td>
				<p class="order-btn">
					<a onclick="show_more(this, \'' . $res['id'] . '\')" class="show_more btn btn-info btn-xs">展开</a>
					<a onclick="close_more(this, \'' . $res['id'] . '\')" class="close_more btn btn-danger btn-xs">收拢</a>
				</p>
				<p class="order-btn">' . ($res['userid'] == $userrow['zid'] && $skey ? '<a href="javascript:showOrder(' . $res['id'] . ',\'' . $skey . '\')" title="查看订单详细" class="btn btn-primary btn-xs">详细</a>' : '——') . '
				</p>

			</td>
						</tr>';
}
?>
					</tbody>
				</table>
			</div>
			<center>
<?php
#分页
$PageList = new \core\Page($numrows, $pagesize, 0, $link);
echo $PageList->showPage();
?>
	</div>
</div>
</body>
<script src="<?php echo $cdnpublic ?>twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="<?php echo $cdnpublic ?>clipboard.js/1.7.1/clipboard.min.js"></script>
<script src="<?php echo $cdnpublic ?>layer/3.4.0/layer.js"></script>
<script src="<?php echo $cdnserver ?>assets/js/list.js?ver=<?php echo VERSION ?>"></script>
<script type="text/javascript">
var items = $("select[default]");
for (i = 0; i < items.length; i++) {
    $(items[i]).val($(items[i]).attr("default")||0);
}

var copyText = function (text){
	$("#copyExporder").attr('data-clipboard-text', text);
	var clipboard = new Clipboard('#copyExporder');
	console.log(clipboard);
	clipboard.on('success', function (e) {
		layer.msg('物流单号复制成功！', {icon: 1});
	});
	clipboard.on('error', function (e) {
		layer.msg('物流单号复制失败，请长按后手动复制', {icon: 2});
	});
	$("#copyExporder").click();
}

function show_more(el, order_id){
	$(el).hide();
	$("#"+order_id+" .close_more").show();
    $("#"+order_id+" .order-more").show();
}

function close_more(el, order_id){
	$(el).hide();
	$("#"+order_id+" .order-more").hide();
    $("#"+order_id+" .show_more").show();
}
</script>
</html>
