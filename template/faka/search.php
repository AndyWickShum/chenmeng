<?php
$kw       = input('get.kw', 1);
$rs       = $DB->query("SELECT * from pre_tools where active=1 and close=0 and name like :kw order by sort asc", [':kw' => '%' . $kw . '%']);
$shopList = [];
if ($rs) {
    $shopList = $DB->fetchAll($rs);
}

$num = count($shopList);

if ($is_mb === true) {
    //WAP版本
    echo '<div class="xiadanqu white">
                <div class="row shipin">
                    <div class="col-6">
                      搜索到&nbsp;<span style="color:red;">' . $kw . '</span>&nbsp;的相关商品如下：&nbsp;[<span style="color:blue"><a href="/">所有商品</a></span>]</div>
                        <div class="col-6 chaxun">
                            <a id="a" href="?act=query">
                                <i class="iconfont icon-chaxun1"></i>
                                查询
                            </a>
                        </div>
                        </div>';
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
        } elseif (isset($price_obj) && $isLogin2 == 1) {
            if ($userrow['power'] == 0 && $conf['user_level'] == 1) {
                $price = $tool['cost'];
            } else {
                $price_obj->setToolInfo($res['tid'], $tool);
                if ($price_obj->getToolDel($tool['tid']) == 1) {
                    continue;
                }

                $price = $price_obj->getBuyPrice($tool['tid']);
            }
        } elseif ($is_fenzhan == true) {
            $price_obj->setToolInfo($tool['tid'], $tool);
            if ($price_obj->getToolDel($tool['tid']) == 1) {
                continue;
            }

            $price = $price_obj->getToolPrice($tool['tid']);
        } else {
            $price = $tool['price'];
        }

        if (empty($tool["shopimg"])) {
            $tool["shopimg"] = $productimg;
        }

        $info = display_type($tool);
        //$info['count'] = $DB->count("SELECT count(*) FROM `pre_orders` where tid=:tid",[':tid'=>$tool['tid']]);
        echo '  <div class="row list_1">
                        <div class="col-4 aqytupian"><a href="?act=product&tid=' . $tool['tid'] . '"><img onerror="this.src=\'' . $defaultimg . '\'" src="' . $tool["shopimg"] . '" alt=""></a></div>
                        <div class="col-8 xiadanq">
                            <div class="col-12 qupad">
                                <a href="?act=product&tid=' . $tool['tid'] . '"><h6>' . $tool['name'] . '</h6></a>
                            </div>
                            <div class="col-12 qupad jine">
                                <a href="?act=product&tid=' . $tool['tid'] . '">
                                    <span class="fuhao">￥</span><span class="qian">
                                    ' . $price . '
                                    </span>
                                </a>
                            </div>
                            <div class="col-12 qupad xiao_1">
                                <div class="row">
                                    <div class="col-6 qupad"><span class="daichong"> ' . $info['type'] . '</span></div>
                                    <div class="col-6 qupad kucun"><span>库存 ' . $info['stock'] . '</span></div>
                                </div>
                            </div>
                        </div>
                    </div>';
    }
    if ($num == 0) {
        echo '
        <style type="text/css">
        .list_1 .shop_num_0{
            display: block;
            background-color: #fff;
            width: 100%;
        }
        .list_1 .shop_num_0 p{
            color: #babbc0;
            font-size:17px;
            font-size:1.8rem;
            text-align:center;
        }
        </style>
        <div class="row list_1">
            <div class="shop_num_0">
                <p>包含该内容的一个商品都木有哦~</p>
            </div>
        </div>';
    }
    echo '</div>';
} else {
    //PC版本
    echo <<<html
            <!--PC 搜索-->
            <div class="card" style="margin-bottom: 10px;">
                                <div class="card-block" style="margin-bottom: -45px;">
                                    <div class="form-horizontal">
                                        <div class="row">
                                            <h4 class="sub-title" style="margin-bottom: 0px; margin-top: -6px; width: 100%;">
                                               搜索到&nbsp;<span style="color:red;">{$kw}</span>&nbsp;的相关商品如下：&nbsp;[<span style="color:blue"><a href="/">所有商品</a></span>]</h4>
                                            <div class="card-block p-0 col-md-12">
                                                <div class="table-responsive">
                                                    <table class="table table-hover ">
                                                        <thead>
                                                        <tr>
                                                            <th class="">商品名称</th>
                                                            <th class="d-none d-sm-block  text-center">
                                                                商品类型
                                                            </th>
                                                            <th class="text-center">商品库存</th>
                                                            <th class="text-center hide">商品销量</th>
                                                            <th class="text-center">商品价格</th>
                                                            <th class="text-center">操作</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
html;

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
        } elseif (isset($price_obj) && $isLogin2 == 1) {
            if ($userrow['power'] == 0 && $conf['user_level'] == 1) {
                $price = $tool['cost'];
            } else {
                $price_obj->setToolInfo($res['tid'], $tool);
                if ($price_obj->getToolDel($tool['tid']) == 1) {
                    continue;
                }

                $price = $price_obj->getBuyPrice($tool['tid']);
            }
        } elseif ($is_fenzhan == true) {
            $price_obj->setToolInfo($tool['tid'], $tool);
            if ($price_obj->getToolDel($tool['tid']) == 1) {
                continue;
            }

            $price = $price_obj->getToolPrice($tool['tid']);
        } else {
            $price = $tool['price'];
        }

        if (empty($tool["shopimg"])) {
            $tool["shopimg"] = $productimg;
        }

        $info = display_type($tool);
        //$info['count'] = $DB->count("SELECT count(*) FROM `pre_orders` where tid=:tid",[':tid'=>$tool['tid']]);

        echo '
        <tr>
            <td style="font-size: 12px;"><img onerror="this.src=\'' . $defaultimg . '\'" src="' . $tool['shopimg'] . '" style="margin-right: 5px;width: 40px;height: 40px;"><span style="margin-top: 1px;color: #666666;"><strong>' . $tool['name'] . '</strong></span>
            </td>
            <td class="text-center" width="100px">
                <span class="daichong">
                ' . $info['type'] . '
                </span>
            </td>
            <td class="text-center" width="100px">
               <span class="xiaoliang">
               ' . $info['stock'] . '
               </span>
            </td>
            <td class="text-center" width="100px">
                <span class="text-primary product-price"><i class="fa fa-cny"></i>
                ' . $price . '
                </span>
            </td>
            <td class="text-center" width="80px">
        ';
        if ($tool['active'] == 1) {
            echo '<a href="?act=product&tid=' . $tool['tid'] . '" class="but jb-blue">立即购买</a>';
        } else {
            echo '<a href="javascript:layer.msg(\'该商品已下架\')" class="but jb-yellow">已下架</a>';
        }

        echo '</td>
            </tr>';
    }

    if ($num == 0) {
        echo '
        <style type="text/css">
        td.shop_num_0{
            background-color: #fff;
            width: 100%;
        }
        td.shop_num_0 p{
            color: #babbc0;
            font-size:17px;
            font-size:1.8rem;
            text-align:center;
        }
        </style>
        <tr><td class="shop_num_0" colspan="5"><p>包含该内容的一个商品都木有哦~</p></td></tr>
        ';
    }

    echo '
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        ';
}
