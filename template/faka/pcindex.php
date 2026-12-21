<?php
echo '
	<link rel="stylesheet" href="<?php echo $cdnserver ?>assets/faka/body/ydui-2.7.1.css?' . VERSION . '">
    <link rel="stylesheet" href="<?php echo $cdnserver ?>assets/faka/body/style-2.7.1.css?' . VERSION . '">
	<div class="pcoded-inner-content">
	<div class="main-body">
		<div class="page-wrapper">
			<div class="page-body">
				<div class="row">
					<div class="col-md-8">
					';
if (!empty($conf['alert'])) {
    echo '<div class="card-block" style="padding: 10px 8px 5px; background-color: #fff; border-radius: 5px 5px 0 0;">' . $conf['alert'] . '</div>';
}

echo '
						<div class="card-block">
			        	<div class="search-block">
			        		<div class="search-input">
			        			<input type="text" id="kw" value="' . input('get.kw', 1) . '" placeholder="输入商品关键词~" />
			        		</div>
			        		<div class="search-btn">
			        			<a id="search">搜索商品</a>
			        		</div>
			        	</div>
				   	  </div>';
if ($_GET['kw'] != "") {
    //搜索功能
    include_once TEMPLATE_ROOT . 'faka/search.php';
} else {
    $classhide = explode(',', $siterow['class']);
    foreach ($classList as $class) {
        $cid = $class['cid'];
        if ($is_fenzhan && in_array($class['cid'], $classhide)) {
            continue;
        }

        if ($is_mb === true) {
            break;
        }

        $num = $DB->count("SELECT count(*) from pre_tools where close=0 and (`cid`=:cid OR `cids`=:rep1 OR `cids` LIKE :rep2  OR `cids` LIKE :rep3) order by sort asc", [':cid' => $cid, ':rep1' => $cid, ':rep2' => '%' . $cid . ',%', ':rep3' => '%,' . $cid . '%']);
        if ($num == 0) {
            continue;
        }

        $productimg = $class["shopimg"];

        echo '<div class="card" style="margin-bottom: 10px;">
				<div class="card-block" style="margin-bottom: -45px;">
					<div class="form-horizontal">
						<div class="row">
							<div class="table_head">
								<div class="table_head_title">
									<h4 class="sub-title" style="margin-bottom: 0px; margin-top: -6px; width: 100%;">
									   <img border="0" width="17" onerror="this.src=\'' . $defaultimg . '\'" src="' . $productimg . '" >&nbsp;' . $class['name'] . ' ' . $num . '个
									</h4>
								</div>
								<div class="table_head_btn">
								   ';
        if ($conf['template_faka_close'] == 1) {
            echo '<a onclick="showTbody(this,' . $class['cid'] . ')" class="table_show"><i class="fa fa-angle-down"></i><span>展开商品</a>';
        } else {
            echo '<a onclick="showTbody(this,' . $class['cid'] . ')" class="table_close"><i class="fa fa-angle-up"></i><span>收缩商品</a>';
        }

        echo '

								</div>
							</div>
							<div class="card-block p-0 col-md-12 shop_group" id="cid_' . $class['cid'] . '" ' . ($conf['template_faka_close'] == 1 ? 'style="display:none;"' : null) . '>
								<div class="table-responsive">
									<table class="table table-hover ">
										<thead>
										<tr>
											<th class="">商品名称</th>
											<th class="d-none d-sm-block  text-center">
												商品类型
											</th>
											<th class="text-center">商品库存</th>
											';
        if ($conf['template_sale'] == 1) {
            echo '<th class="text-center">已售</th>';
        }
        echo '

											<th class="text-center">商品价格</th>
											<th class="text-center">操作</th>
										</tr>
										</thead>
										<tbody>';

        if ($conf['template_faka_noactive_close']) {
            $rs2 = $DB->select("SELECT * from `pre_tools` where `active`=1 AND close=0 and (`cid`=:cid OR `cids`=:rep1 OR `cids` LIKE :rep2  OR `cids` LIKE :rep3) order by sort asc", [':cid' => $cid, ':rep1' => $cid, ':rep2' => '%' . $cid . ',%', ':rep3' => '%,' . $cid . '%']);
        } else {
            $rs2 = $DB->select("SELECT * from `pre_tools` where close=0 and (`cid`=:cid OR `cids`=:rep1 OR `cids` LIKE :rep2  OR `cids` LIKE :rep3) order by sort asc", [':cid' => $cid, ':rep1' => $cid, ':rep2' => '%' . $cid . ',%', ':rep3' => '%,' . $cid . '%']);
        }
        $shopList = [];
        if ($rs2) {
            $shopList = $rs2;
        }
        //$shopList = $toolList[$class['cid']];
        foreach ($shopList as $tool) {
            if ($tool['close'] == 1) {
                continue;
            }

            if ($conf['hide_rmbpay'] == 1 && !$isLogin2 && $tool['pay_rmb'] == 1) {
                continue;
            }

            $cids = explode(',', $tool['cids']);
            if ($tool['cid'] != $cid && !in_array($cid, $cids)) {
                continue;
            }

            if (isset($_SESSION['gift_id']) && isset($_SESSION['gift_tid']) && $_SESSION['gift_tid'] == $tool['tid']) {
                $price = $conf["cjmoney"] ? $conf["cjmoney"] : 0;
            } else {
                $price_obj->setToolInfo($tool['tid'], $tool);
                if ($isLogin2 == 1) {
                    if ($userrow['power'] == 0 && $conf['user_level'] == 1) {
                        $price = $tool['cost'];
                    } else {
                        if ($price_obj->getToolDel($tool['tid']) == 1) {
                            continue;
                        }
                        $price = $price_obj->getBuyPrice($tool['tid']);
                    }
                } elseif ($is_fenzhan == true) {
                    if ($price_obj->getToolDel($tool['tid']) == 1) {
                        continue;
                    }
                    $price = $price_obj->getToolPrice($tool['tid']);
                } else {
                    $price = $price_obj->getToolPrice($tool['tid']);
                }
            }

            if (empty($tool["shopimg"])) {
                $tool["shopimg"] = $productimg;
            }

            $info = display_type($tool);
            //$info['count'] = $DB->count("SELECT count(*) FROM `pre_orders` where tid=:tid",[':tid'=>$tool['tid']]);
            if ($tool['active'] == 1) {
                $shopurl = '/?act=product&tid=' . $tool['tid'];
            } else {
                $shopurl = 'javascript:layer.msg(\'' . (!empty($tool['close_alert']) ? '下架提示：' . $tool['close_alert'] : '该商品已下架') . '\')';
            }

            echo '<tr>
					<td style="font-size: 12px; word-wrap: break-word; word-break: break-all;"><img onerror="this.src=\'' . $defaultimg . '\'" src="' . $tool["shopimg"] . '" alt="' . $tool["name"] . '" style="margin-right: 5px;width: 40px;height: 40px;"><span style="margin-top: 1px;color: #666666;"><strong>' . $tool["name"] . '</strong></span>
					</td>
					<td class="text-center" width="100px">
						' . $info["type"] . '
					</td>
					<td class="text-center" width="100px">
					   <span class="xiaoliang">
					   ' . $info["stock"] . '
					   </span>
					</td>';
            if ($conf['template_sale'] == 1) {
                echo '
                	<td class="text-center" width="100px">
					   <span class="sale">
					   ' . $tool["sale"] . '
					   </span>
					</td>
					';
            }
            echo '
					<td class="text-left" width="100px">
						<span class="text-primary product-price"><i class="fa fa-cny"></i>
						' . $price . '
						</span>
					</td>
					<td class="text-center" width="80px">';

            if ($tool['active'] == 1) {
                echo '<a href="' . $shopurl . '" class="but jb-blue">
						立即购买
					  </a>';
            } else {
                echo '<a href="' . $shopurl . '" class="but jb-yellow">
						已下架
					  </a>';
            }

            echo ' </td>
				</tr>';
        }
        unset($rs2);
        unset($shopList);
        echo '</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>';
    }
}

echo '<!--商品列表 end -->
</div>
';

echo <<<html
	<!--pc端导航-->
		<div class="col-md-4">
		  <div data-affix="true" class="theme-box affix-top" style="">
			<div class="article-author main-bg theme-box box-body radius8 main-shadow relative">
			  <div class="avatar-img-bg">
				<img class="fit-cover ls-is-cached lazyloaded top" data-src="<?php echo $cdnserver ?>assets/faka/picss/1.jpg" src="<?php echo $cdnserver ?>assets/faka/picss/1.jpg"></div>
			  <div class="icolist">
				<div class="icolistson">
				  <div class="m-3 text-center" style="margin:5px 10px;">
					<a href="#anounce" data-toggle="modal" target="_parent">
					  <svg width="40" height="40" viewbox="0 0 40 40" class="NewGlobalWrite-navIcon" fill="currentColor">
						<g fill="#0084FF" fill-rule="evenodd">
						  <circle cx="20" cy="20" r="20" opacity=".12"></circle>
						  <path d="M23.487 10.463c1.896 0 2.583.193 3.277.555a3.824 3.824 0 0 1 1.607 1.573c.371.678.569 1.35.569 3.206v8.472c0 1.855-.198 2.527-.569 3.205a3.824 3.824 0 0 1-1.607 1.573c-.694.363-1.381.556-3.277.556h-6.96c-1.895 0-2.583-.193-3.276-.556a3.824 3.824 0 0 1-1.608-1.573c-.37-.678-.568-1.35-.568-3.205v-8.472c0-1.855.197-2.528.568-3.206.37-.678.915-1.21 1.608-1.573.693-.362 1.38-.556 3.277-.556h6.959zm0 2.08h-6.96c-1.407 0-1.836.081-2.273.31a1.72 1.72 0 0 0-.735.72c-.234.427-.317.847-.317 2.224v8.472c0 1.377.083 1.796.317 2.224.172.316.412.551.735.72.437.229.866.31 2.274.31h6.959c1.407 0 1.836-.081 2.274-.31a1.72 1.72 0 0 0 .735-.72c.234-.428.317-.847.317-2.224v-8.472c0-1.377-.083-1.797-.317-2.225a1.72 1.72 0 0 0-.735-.72c-.438-.228-.867-.309-2.274-.309zm-1.991 9.778v1.873h-5.955V22.32h5.955zm2.977-3.328v1.872h-8.932v-1.872h8.932zm0-3.33v1.873h-8.932v-1.872h8.932z" fill-rule="nonzero"></path>
						</g>
					  </svg>
					</a>
					<h5 style="padding-top:10px;font-size:14px;font-weight:500;">
					  <a href="#anounce" data-toggle="modal" target="_blank" style="color: #555;
					  ">系统公告</a>
					</h5>
				  </div>
				</div>
				<div class="icolistson">
				  <div class="m-3 text-center" style="margin:5px 10px;">
					<a href="#userjs" data-toggle="modal" target="_parent">
					  <svg width="40" height="40" viewbox="0 0 40 40" class="NewGlobalWrite-navIcon" fill="currentColor">
						<g fill="#FF9607" fill-rule="evenodd">
						  <circle cx="20" cy="20" r="20" opacity=".12"></circle>
						  <path d="M24.233 24.777v-9.555c0-.942-.748-1.706-1.67-1.706H13.61c-.922 0-1.67.764-1.67 1.707v9.554c0 .943.748 1.707 1.67 1.707h8.954c.921 0 1.669-.764 1.669-1.707zm3.478-10.349a2.302 2.302 0 0 1 3.297.243c.367.434.57.989.57 1.563v7.532c0 1.32-1.047 2.389-2.337 2.389a2.308 2.308 0 0 1-1.53-.583l-1.475-1.306v.512c0 2.073-1.644 3.753-3.672 3.753H13.61c-2.028 0-3.672-1.68-3.672-3.753v-9.555c0-2.074 1.644-3.754 3.672-3.754h8.954c2.028 0 3.672 1.68 3.672 3.754v.51l1.475-1.305zm-1.475 7.13l2.786 2.466a.33.33 0 0 0 .219.083.338.338 0 0 0 .334-.341v-7.532a.346.346 0 0 0-.082-.223.329.329 0 0 0-.47-.035l-2.787 2.466v3.116z" fill-rule="nonzero"></path>
						</g>
					  </svg>
					</a>
					<h5 style="padding-top:10px;font-size:14px;font-weight:500;">
					  <a href="#userjs" data-toggle="modal" target="_blank" style="color: #555;
					  ">加盟我们</a>
					</h5>
				  </div>
				</div>
				<div class="icolistson">
				  <div class="m-3 text-center" style="margin:5px 10px;">
					<a href="?act=query" target="_parent">
					  <svg width="40" height="40" viewbox="0 0 40 40" class="NewGlobalWrite-navIcon" fill="currentColor">
						<g fill="#26BFBF" fill-rule="evenodd">
						  <circle cx="20" cy="20" r="20" opacity=".12"></circle>
						  <path d="M21.987 11.686v2.169h-6.125c-1.43 0-1.863.064-2.297.306-.332.128-.574.383-.74.702-.255.447-.332.893-.332 2.297v7.018c0 1.442.09 1.876.332 2.297.166.345.408.587.74.766.434.23.868.319 2.297.319h7.018c1.43 0 1.863-.077 2.297-.32.345-.165.587-.408.766-.74.216-.408.296-.816.305-2.054l.001-6.316.025.025h2.17v6.074c0 1.914-.217 2.616-.587 3.318a3.92 3.92 0 0 1-1.634 1.62c-.689.383-1.403.575-3.317.575h-7.018c-1.915 0-2.616-.204-3.318-.575a3.891 3.891 0 0 1-1.62-1.62c-.384-.702-.575-1.404-.575-3.318v-7.018c0-1.914.204-2.629.574-3.318a3.996 3.996 0 0 1 1.62-1.633c.703-.383 1.404-.574 3.318-.574h6.1zm1.889 6.954c1.059 1.06 1.059 2.807 0 3.88l-.039.038a2.719 2.719 0 0 1-3.879 0l-2.45-2.553a.801.801 0 0 0-1.123 0l-.05.052c-.32.357-.32.893 0 1.212a.75.75 0 0 0 .726.217c.51-.128 1.047.23 1.149.74a.946.946 0 0 1-.727 1.148 2.649 2.649 0 0 1-2.527-.74 2.796 2.796 0 0 1 0-3.905l.038-.025c1.098-1.085 2.808-1.085 3.892 0l2.463 2.488a.764.764 0 0 0 1.11 0l.038-.025a.855.855 0 0 0 0-1.187.876.876 0 0 0-.74-.217c-.51.128-1.02-.204-1.148-.727-.128-.51.204-1.021.727-1.149l.013-.013a2.703 2.703 0 0 1 2.527.766zm4.338-9.315v2.578h2.578v1.722h-2.578v2.59h-1.723v-2.602h-2.59v-1.71h2.59V9.325h1.723z" fill-rule="nonzero"></path>
						</g>
					  </svg>
					</a>
					<h5 style="padding-top:10px;font-size:14px;font-weight:500;">
					  <a href="?act=query" target="_blank" style="color: #555;
					  ">订单查询</a>
					</h5>
				  </div>
				</div>
				<div class="icolistson">
				  <div class="m-3 text-center" style="margin:5px 10px;">
					<li>
					  <a href="<?php echo $cdnserver ?>user/index.php" target="_parent">
						<svg width="40" height="40" viewbox="0 0 40 40" class="NewGlobalWrite-navIcon" fill="currentColor">
						  <g fill="none" fill-rule="evenodd">
							<circle cx="20" cy="20" r="20" fill="#F4C807" opacity=".12"></circle>
							<path d="M6 6h28v28H6z"></path>
							<path fill="#F4C807" d="M20.406 11.772l-2.172 2.176h-2.29c-1.438 0-1.875.085-2.322.324-.33.176-.575.422-.751.752-.24.448-.324.886-.324 2.326v7.12c0 1.44.085 1.878.324 2.326.176.33.421.576.75.752.421.225.834.314 2.08.323l7.35.001c1.438 0 1.876-.084 2.323-.324.33-.176.575-.422.751-.752.24-.448.324-.886.324-2.326v-4.905l2.172-2.175v7.08c0 1.94-.202 2.643-.58 3.352a3.95 3.95 0 0 1-1.643 1.645c-.708.379-1.41.58-3.346.58h-7.108c-1.936 0-2.639-.201-3.347-.58a3.95 3.95 0 0 1-1.642-1.645c-.378-.71-.58-1.413-.58-3.352v-7.12c0-1.94.202-2.643.58-3.352a3.95 3.95 0 0 1 1.642-1.645c.708-.379 1.41-.58 3.347-.58h4.462zm6.908-2.053c.384.116.747.338 1.168.759l.188.189c.42.421.642.785.758 1.17a1.98 1.98 0 0 1 0 1.163c-.116.385-.337.749-.758 1.17l-6.9 6.911c-.62.622-.827.81-1.078 1.004-.251.193-.496.34-.784.47-.288.131-.553.226-1.392.48l-1.088.332a1.303 1.303 0 0 1-1.625-1.629l.33-1.09c.255-.84.35-1.104.48-1.393.13-.29.277-.534.47-.785.193-.252.381-.46 1.001-1.081l6.9-6.911c.42-.421.784-.643 1.168-.76a1.97 1.97 0 0 1 1.162 0zm-3.204 4.096l-4.797 4.805c-.547.548-.709.723-.852.91-.112.146-.19.276-.265.443-.097.214-.175.44-.4 1.182l-.094.31.31-.095c.74-.225.965-.303 1.179-.4.167-.076.297-.154.442-.266.187-.143.361-.305.909-.853l4.797-4.805-1.23-1.23zm2.546-2.43c-.109.033-.23.11-.443.324l-.874.875 1.228 1.231.875-.876c.213-.213.29-.334.323-.444a.24.24 0 0 0 0-.153c-.033-.11-.11-.23-.323-.445l-.189-.188c-.213-.214-.334-.291-.443-.325a.238.238 0 0 0-.154 0z" fill-rule="nonzero"></path>
						  </g>
						</svg>
					  </a>
					  <h5 style="padding-top:10px;font-size:14px;font-weight:500;">
						<a href="<?php echo $cdnserver ?>user/index.php" target="_blank" style="color: #555;
						">登陆账号</a>
					  </h5>
					</li>
				  </div>
				</div>
			  </div>
			</div>
		  </div>
html;

echo '<!--公告-->
	  <div class="default-grid-item">
	  <div class="card" >
			<div class="card-block">
				<div class="form-horizontal">
					<div class="row">
							<h4 class="sub-title" style="margin-bottom: 0px; margin-top: -6px; width: 100%;">
								<div class="col-xs-12">
									<i class="fa fa-bars"></i>
									 &nbsp;公告中心
									<a class="pull-right" href="' . $hosturl . 'article/">
										<i class="iconfont icon-chaxun1"></i>
										更多
									</a>
								</div>
							</h4>
							<div class="card-block p-0 col-md-12">
							<div class="table-responsive">
								<table class="table table-hover table-bordered">
									<tbody id="msglist">';

$type     = '0,1';
$msgcount = $DB->count("SELECT count(*) FROM pre_message WHERE type IN ({$type}) and active=1");

$rs3    = $DB->query("SELECT * FROM `pre_message` WHERE type IN ({$type}) and active=1 ORDER BY id DESC");
$msgrow = [];
$i      = 0;
if ($msgcount > 0 && $rs3) {
    $msgrow = $DB->fetchAll($rs3);
    if ($conf['message_page'] < 1) {
        $conf['message_page'] = '10';
    }

    if (is_array($msgrow)) {

        foreach ($msgrow as $key => $row) {
            if (empty($row['title'])) {
                continue;
            }

            if ($i > $conf['message_page']) {
                break;
            }

            $_url = '';
            if ($conf['message_static'] == 1) {
                $_url = $hosturl . 'article/' . $row['id'] . '.html';
            } else {
                $_url = $hosturl . 'article/?id=' . $row['id'] . '.html';
            }
            echo '<tr class="widget animation-fadeInQuick onclick" onclick="window.location.href=\'' . $_url . '\'" style="font-size:12px;padding: 2px 3px;text-align:left"><td style="font-size:12px;"><a href="' . $_url . '"><span class="btn btn-info btn-xs pull-left">查看</a>&nbsp;' . $row['title'] . '</a></td></tr>';
            $i++;
        }
    }
}

if ($i == 0) {
    echo '<tr><td class="text-center"><font color="grey">平台公告空空如也~</font></td></tr>';
}

echo <<<html
												 </tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						</div>
						<!--公告 end-->
					  <div class="default-grid-item">
						<div class="card gallery-desc" style="margin-bottom: 10px;">
						  <div class="masonry-media">
							<a class="media-middle" href="#!">
							  <img class="img-fluid" src="<?php echo $cdnserver ?>assets/faka/img/copy.png"></a>
						  </div>
						</div>
					  </div>
					  <div class="default-grid-item">
						<div class="card gallery-desc" style="margin-bottom: 10px;">
						  <div class="masonry-media">
							<a class="media-middle" href="<?php echo $cdnserver ?>user/regsite.php">
							  <img class="img-fluid" src="<?php echo $cdnserver ?>assets/faka/img/fenzhan.png"></a>
						  </div>
						</div>
					  </div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
html;
