<?php
if (!defined('IN_CRONLITE')) {
    exit();
}

if ($isLogin2 !== 1) {
    exit("<script language='javascript'>window.location.href='./user/login.php';</script>");
}

$title = '收支明细';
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
@media (max-width: 992px) {
	.orderbox{
		padding: 3px 2px;
	}
	.orderbox .header{
		padding: 3px 5px;
	}
	.pagination{
		display: flex;
		flex-direction: row;
	}

	.pagination .pageSize{
		line-height: 3.0;
	}
	ul.pagination>li>input, .pageInput{
		margin-top: 2px;
		width: 20px;
	}
}
</style>
</head>
<body id="myOrder">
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

$thtime          = date("Y-m-d") . ' 00:00:00';
$lastday         = date("Y-m-d", strtotime("-1 day")) . ' 00:00:00';
$income_today    = $DB->count("SELECT sum(point) FROM cmy_points WHERE zid= ? AND action='提成' AND addtime> ?", [$userrow['zid'], $thtime]);
$outcome_today   = $DB->count("SELECT sum(point) FROM cmy_points WHERE zid= ? AND action='消费' AND addtime> ?", [$userrow['zid'], $thtime]);
$income_lastday  = $DB->count("SELECT sum(point) FROM cmy_points WHERE zid= ? AND action='提成' AND addtime< ? AND addtime> ?", [$userrow['zid'], $thtime, $lastday]);
$outcome_lastday = $DB->count("SELECT sum(point) FROM cmy_points WHERE zid= ? AND action='消费' AND addtime< ? AND addtime> ?", [$userrow['zid'], $thtime, $lastday]);

$numrows  = $DB->count("SELECT count(*) from `pre_orders` where zid= ?", [$userrow['zid']]);
$pagesize = 30;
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

$sql_data = array(
    ':zid'      => $userrow['zid'],
    ':offset'   => $offset,
    ':pagesize' => $pagesize,
);
$link = '';
// $ondate  = $DB->count("SELECT count(*) from `pre_orders` where status=1 and zid= ?", [$userrow['zid']]);
// $ondate2 = $DB->count("SELECT count(*) from `pre_orders` where status=2 and zid= ?", [$userrow['zid']]);
$con = '
	    <div class="header">
		<div class="well well-sm" style="margin: 0;">我共有 <b>' . $numrows . '</b> 笔明细。</div>
		<br>
		<div class="wrapper">';
$rs = $DB->query("SELECT * FROM `pre_points` WHERE zid=:zid order by id desc limit :offset, :pagesize", $sql_data);

echo $con;
?>
			<table class="table table-bordered">
			<tbody>
			<tr height="25">
			<td align="center"><font color="#808080"><b><span class="glyphicon glyphicon-tint"></span>今日收益</b></br><?php echo round($income_today, 2) ?>元</font></td>
			<td align="center"><font color="#808080"><b><i class="glyphicon glyphicon-check"></i>今日消费</b></br></span><?php echo round($outcome_today, 2) ?>元</font></td>
			<td align="center"><font color="#808080"><b><span class="glyphicon glyphicon-tint"></span>昨日收益</b></br><?php echo round($income_lastday, 2) ?>元</font></td>
			<td align="center"><font color="#808080"><b><i class="glyphicon glyphicon-check"></i>昨日消费</b></br></span><?php echo round($outcome_lastday, 2) ?>元</font></td>
			</tr>
			</tbody>
			</table>
			<div class="alert alert-info">
				手机版看不全时可左右滑动！
			</div>
			<div class="table-responsive">
				<table class="table table-striped b-t b-light">
					<thead><tr><th>ID</th><th>类型</th><th>金额</th><th>详情</th><th>时间</th></tr></thead>
					<tbody>

<?php

while ($res = $DB->fetch($rs)) {

    echo '<tr><td><b>' . $res['id'] . '</b></td><td>' . $res['action'] . '</td><td><font color="' . (in_array($res['action'], array('提成', '赠送', '退款', '退回', '充值', '加款')) ? 'red' : 'green') . '">' . $res['point'] . '</font></td><td>' . $res['bz'] . '</td><td>' . $res['addtime'] . '</td></tr>';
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
<script src="<?php echo $cdnpublic ?>layer/3.4.0/layer.js"></script>
</html>
