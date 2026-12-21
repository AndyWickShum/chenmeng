<?php
if (!defined('IN_CRONLITE')) {
    exit();
}
if (file_exists('footer.php')) {
    @unlink('footer.php');
}

include_once TEMPLATE_ROOT . 'mall/inc/route.php';

//分类
if ($isLogin2) {
    $rs = $DB->query("SELECT * FROM `pre_class` where active=1 AND (`upcid` IS NULL OR upcid<1) order by sort asc");
} else {
    $rs = $DB->query("SELECT * FROM `pre_class` where `islogin`=0 AND active=1 AND (`upcid` IS NULL OR upcid<1) order by sort asc");
}

$class_arr = [];
$cmy_class = [];
$x         = 0;
$i         = 1;

if ($is_mb == true) {
    $ul_max = 8;
} else {
    $ul_max = 10;
}

$ul_arr = [];
if ($rs) {
    $class_arr = $DB->fetchAll($rs);
}
$li_count = count($class_arr);
foreach ($class_arr as $key => $row) {
    $ul_arr[] = $row;

    if ($i % $ul_max == 0 || $i == $li_count) {
        $cmy_class[$x] = $ul_arr;
        $ul_arr        = [];
        $x++;
    }
    $i++;
}

if ($isLogin2 == 1) {
    $price_obj = new \core\Price($userrow['zid'], $userrow);
} elseif ($is_fenzhan == true) {
    $price_obj = new \core\Price($siterow['zid'], $siterow);
} else {
    $price_obj = new \core\Price(1);
}

//默认随机推荐商品
$cjrs   = $DB->query("SELECT * FROM cmy_tools WHERE `active`=1 and `close`='0' ORDER BY rand() asc LIMIT 10");
$cmy_tj = array();
if ($cjrs) {
    $cjrs_rows = $DB->fetchAll($cjrs);
    foreach ($cjrs_rows as $key => $res2) {
        if (isset($price_obj)) {
            $price_obj->setToolInfo($res2['tid'], $res2);
            $res2['price'] = $price_obj->getToolPrice($res2['tid']);
        }
        $cmy_tj[] = $res2;
    }
    reset($cmy_tj);
}

$defaultImg = $weburl . 'assets/img/Product/default.png';
$title      = $conf['title'];
$title_type = 2;

include_once TEMPLATE_ROOT . 'mall/head.php';
echo '<link rel="stylesheet" href="' . $cdnserver . 'assets/cmui/css/bootstrap-simplify.css?' . VERSION . '"/>
</head>
';

echo '
<!--modal公告-->
<div class="modal fade" align="left" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel">' . $conf['sitename'] . '</h4>
       </div>
        <div class="modal-body">
            ' . $conf['modal'] . '
        </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">知道啦</button>
      </div>
    </div>
  </div>
</div>
<!--modal公告 END-->
';

echo <<<'text1'

<body style="">
<div class="headerbox">
    <div class="header">
        <div class="headerflex">
            <div class="headerL">
                <a onclick="javascript:history.back(-1)" class="goback">
                    <i class="fa fa-angle-left"></i>
                </a>
            </div>
            <div class="headerC0">
                <div class="ssdiv">
                    <input type="text" id="content" placeholder="输入商品关键词~再回车" onkeydown="if(event.keyCode==13){$('#submitSeach').click()}">
                    <a id='submitSeach'><i class="fa fa-search"></i></a>
                </div>
            </div>
        </div>

    </div>
</div>
<div class="spacing"></div>
text1;

//轮播大图
$banner_arr = explode("\n", $conf['template_mall_banner']);
if ($conf['template_mall_banner'] && count($banner_arr) > 0) {
    echo '
<!-- 第一个轮播 -->
<div class="typeNav">
      <div class="swiper-container lb1">
        <div class="swiper-wrapper">
    ';
    foreach ($banner_arr as $key => $value) {
        $item = explode("|", $value);
        echo '<div class="swiper-slide">
                            <a href="' . $item[1] . '"><img src="' . $item[0] . '" alt="' . $item[2] . '" /></a>
                          </div>';
    }
    echo '
        </div>
        <!-- 如果需要分页器 -->
        <div class="swiper-pagination"></div>
      </div>
</div>
<!-- 第一个轮播 end-->
';
} else {
    echo '
    <div class="typeNav"><div style="display:block; height: 15px;"></div></div>
    ';
}

echo <<<'text2'
<div class="clear"></div>
<div class="hotTit">
text2;

include TEMPLATE_ROOT . 'mall/rnews.php';

echo <<<'text3'
</div>
<div class="clear"></div>
<div class="kbox"></div>
<div class="clear"></div>
<!-- 第二个轮播 -->
<div class="timeBuy" style="border-bottom: 0px !important;">
    <div class="Buybox">
        <p><span>商品分类</span></p>
    </div>
</div>
<div class="typeNav">
      <div class="swiper-container lb2">
        <div class="swiper-wrapper">
text3;
if (count($cmy_class) > 0) {
    foreach ($cmy_class as $key => $item) {
        if ($item['islogin'] == 1 && !$isLogin2) {
            continue;
        }
        echo '<ul class="swiper-slide">';
        foreach ($item as $key => $class) {
            if ($class['shopimg'] && !preg_match('/http/', $class['shopimg'])) {
                $class['shopimg'] = $weburl . $class['shopimg'];
            }

            if ($class['shopimg'] == '') {
                $class['shopimg'] = $defaultImg;
            }
            echo '<li>
                  <a href="' . getCateUrl($class['cid']) . '">
                    <p class="cateimg"><img class="lazy" data-original="' . $class['shopimg'] . '" alt="' . $class['name'] . '" /></p>
                    <p class="catename">' . $class['name'] . '</p>
                  </a>
                </li>';
        }
        echo '</ul>';
    }
}
echo '
          </div>
        <!-- 如果需要分页器 -->
        <div class="swiper-pagination"></div>
      </div>
</div>';

if ($conf['template_mall_hot'] == 1) {
    //热销推荐
    echo '
  <!-- 第二个轮播结束 -->
<div class="kbox"></div>
<div class="timeBuy" id="xianshi">
    <div class="Buybox">
        <p><span>热销</span>推荐</p>
        <a href="#xianshi" class="btn hide">全场一折起</a>
    </div>
    <ul>
';

    foreach ($cmy_tj as $tool) {
        echo '<li>
            <p class="img"><a href="' . getDetailUrl($tool['tid']) . '">';
        if (!empty($tool['shopimg'])) {
            if (!preg_match('/http|https/', $tool['shopimg'])) {
                $tool['shopimg'] = $weburl . $tool['shopimg'];
            }
            echo '<img onerror="this.src=\'' . $defaultImg . '\'" class="lazy proimg" data-original="' . $tool['shopimg'] . '" src="' . $tool['shopimg'] . '">';
        } else {
            echo '<img onerror="this.src=\'' . $defaultImg . '\'" data-original="' . $defaultImg . '" class="proimg lazy">';
        }

        echo '
            </a></p>
            <p class="title"><a href="' . getDetailUrl($tool['tid']) . '">' . $tool['name'] . '</a></p>
        </li>';
    }

    echo '
   </ul>
</div>
';

}
echo <<<'text5'
<div class="clear"></div>
<div class="kbox"></div>
<div class="clear"></div>
<div class="kbox"></div>
text5;

if ($conf['template_mall_likerand'] == 1) {
    echo '<div class="likebox timeBuy">
            <div class="Buybox">
                <p><img class="lazy" data-original="' . $cdnserver . 'assets/template/mall/img/heart.png" style="width: 16px;"><span style="margin-left: 3px;">猜你喜欢</span></p>
            </div>
            <div class="likebox bort">
                <ul>';
    foreach ($cmy_tj as $key => $tool) {
        echo '<li>
          <p class="proimg">
                <a href="' . @getDetailUrl($tool['tid']) . '">';
        if (empty($tool['shopimg'])) {
            $tool['shopimg'] = $defaultImg;
        }
        echo '<img  onerror="this.src=\'' . $defaultImg . '\'" data-original="' . $tool['shopimg'] . '" class="proimg lazy">';
        echo '
                </a>
            </p>
            <p class="tit">' . $tool['name'] . '</p>
            <p class="price">
                <b>￥' . $tool['price'] . '</b>
            ' . ($conf['template_mall_old'] == 1 ? '<span>' . @getOldPrice($tool['price'], $tool['tid']) . '</span>' : '') . '
                <a href="' . @getDetailUrl($tool['tid']) . '"><i class="fa fa-shopping-cart shop-cart"></i></a>
            </p>
        </li>
        ';
    }

    echo '
            </ul>
            </div>
        </div>';
}

echo <<<'text6'
<div class="fbox"></div>
<div class="footbox">
    <div class="footer">
text6;
echo $footer_html;

echo '
</div>
</div>
</body>';
@hook('footer_before');
echo '
<script type="text/javascript" src="' . $cdnpublic . 'twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script type="text/javascript" src="' . $cdnpublic . 'Swiper/4.5.0/js/swiper.min.js"></script>
<script type="text/javascript" src="' . $cdnpublic . 'jquery.lazyload/1.9.1/jquery.lazyload.min.js"></script>
<script type="text/javascript" src="' . $cdnpublic . 'jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
<script type="text/javascript" src="' . $cdnpublic . 'layer/3.4.0/layer.js"></script>
<script>
var isModal=' . (empty($conf['modal']) ? 'false' : 'true') . ';
var isModalType=' . ($conf['modal_type'] > 0 ? '1' : '0') . ';
$("#submitSeach").on(\'click\',function(){
    var content = $("#content").val();
    if ("" == content) {
        layer.msg("皮~你还没有输入搜索关键词哦");
        return false;
    }
    var url = \'/?act=seach&kw=\' + content;
    window.location.href = url;
});
</script>
<script type="text/javascript" src="' . $cdnserver . 'assets/template/mall/js/index.js?' . VERSION . '"></script>
<script>
setTimeout(function(){
    if ($("img.lazy").length > 0) {
        if (typeof $("img.lazy").lazyload == "function") {
            $("img.lazy").lazyload({
                effect: "fadeIn"
            });
        } else {
            var els = $("img.lazy");
            for(var i = 0; i < els.length; i++){
                $(els[i]).attr("src", $(els[i]).data("original") || \'\');
            }
            console.log("img Error：lazy is Not found！");
        }
    }
}, 1000);
</script>
';
@hook('footer_before');
echo '
</html>
';
