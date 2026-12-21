<?php
if (!defined('IN_CRONLITE')) {
    exit();
}
$cj_num  = $conf['cjcishu'] > 0 ? $conf['cjcishu'] : '1';
$cjcount = $DB->count("SELECT count(*) from cmy_giftlog where (userid= ? or ip= ?) and addtime>= ?", [$cookiesid, $clientip, $thtime]);
$cj_end  = intval($cj_num - $cjcount);

$title = '欢乐抽奖';
?>
<?php include_once TEMPLATE_ROOT . 'mall/head.php';?>
    <link type="text/css" rel="stylesheet" href="<?php echo $cdnserver ?>assets/template/mall/css/cj.css?<?php echo VERSION ?>">
    <script src="<?php echo $cdnpublic ?>layer/3.4.0/layer.js"></script>
</head>
<body>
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
                <a href="/">回到首页</a>
            </div>
        </div>
    </div>
</div>
<div class="hotTit" style="margin-top: 45px">
    <?php include TEMPLATE_ROOT . 'mall/rnews.php';?>
</div>
<section id="main" style="">
    <div class="egg">
        <div class="Opportunity">你还有<strong><font id="chance"><?php echo $cj_end ?></font></strong>次机会</div>
        <div class="eggList">
            <p style="left: 234px;" class="hammer" id="hammer">锤子</p>
            <div class="resultTip" id="resultTip"><b id="result"></b></div>
            <div class="eggbtn"><span></span></div>
        </div>
    </div>
    <div class="bg"></div>
</section>
<div class="footbox">
    <div class="footer">
        <?php echo $footer_html ?>
    </div>
</div>
<script type="text/javascript">
    var hashsalt=<?php echo $addsalt_js ?>;
    (function($) {
        $.fn.extend({
            roll: function(options) {
                var defaults = {
                    speed: 1
                };
                var options = $.extend(defaults, options);
                var speed = (document.all) ? options.speed : Math.max(1, options.speed - 1);
                if ($(this) == null) return;
                var $container = $(this);
                var $content = $("#winners_info");
                var init_left = $container.width();
                $content.css({
                    left: parseInt(init_left) + "px"
                });
                var This = this;
                var time = setInterval(function() {
                    This.move($container, $content, speed);
                }, 20);
                $container.bind("mouseover", function() {
                    clearInterval(time);
                });
                $container.bind("mouseout", function() {
                    time = setInterval(function() {
                        This.move($container, $content, speed);
                    }, 20);
                });
                return this;
            },
            move: function($container, $content, speed) {
                var container_width = $container.width();
                var content_width = $content.width();
                if (parseInt($content.css("left")) + content_width > 0) {
                    $content.css({
                        left: parseInt($content.css("left")) - speed + "px"
                    });
                } else {
                    $content.css({
                        left: parseInt(container_width) + "px"
                    });
                }
            }
        });
    })(jQuery);

    //插件的调用$("#yourId").roll({speed:#yourSpeed});
    $(document).ready(
        function(){
            $("#winners_user").roll({speed:2});
        }
    );
    $(".eggbtn").click(function() {
        eggClick($(this));
    });

    function eggClick(obj) {
        var _this = $(".eggbtn");
        if(_this.hasClass("curr")){
            layer.alert("蛋都碎了，别砸了！刷新再来.", {
                btn:['知道了'],
                yes: function(){
                    setTimeout(function(){
                        window.location.reload();
                    }, 1000);
                }
            });
            return;
        }
        $(".hammer").css({"top":_this.position().top-55,"left":_this.position().left+185});
        $(".hammer").animate({
                "top":_this.position().top-25,
                "left":_this.position().left+125
            },30,function(){
                _this.addClass("curr"); //蛋碎效果
                $(".hammer").hide();
                $("#result").empty();
                $('.resultTip').css({display:'block',top:'50px',left:_this.position().left+80,opacity:0}).animate({top: '10px',opacity:1},300,function(){
                    var chance = parseInt($('#chance').html());
                    chance = chance - 1;
                    if(chance<0){
                        chance = 0;
                    }
                    $('#chance').html(chance);
                    cj();

                });
            }
        );
    }

    function cj() {
        var rand = Math.random(1);
        console.log(rand);
        $.ajax({
            type:"GET",
            url:"/ajax.php?act=gift_start&action=ok&r=" + rand,
            dataType:"json",
            success:function(msg){
                if(msg.code==0){
                    $.ajax({
                        type:"POST",
                        url:"/ajax.php?act=gift_stop&r=" + rand,
                        data:{hashsalt:hashsalt,token:msg.token},
                        dataType:"json",
                        success:function(data){
                            if(data.code == 0){
                                $("#chance").html('恭喜您抽到奖品：'+data.name);
                                $("#result").html(data.name);
                                layer.alert('恭喜您抽到奖品：'+data.name+'，请填写中奖信息', {
                                    skin: 'layui-layer-lan'
                                    ,closeBtn: 0
                                }, function(){
                                    window.location.href='/?act=detail&gift=1&tid='+data.tid;
                                });
                            }else{
                                layer.msg(data.msg,{icon:5,shade:0.3});
                                $("#roll").html('点击下方按钮开始抽奖');
                                $("#start").css("display",'block');
                                $("#stop").css("display",'none');
                            }
                        }
                    });
                }else{
                    layer.alert(msg.msg,{icon:5,shade:0.3});
                    $("#start").css("display",'block');
                    $("#stop").css("display",'none');
                }
            }
        });
    }
</script>
<script type="text/javascript" src="<?php echo $cdnpublic ?>Swiper/4.5.0/js/swiper.min.js"></script>
<script type="text/javascript">
 //商城模板抽奖方法
var chenmObj = {
    init: function() {
        this.showBanner3();
    },
    showBanner3: function() {
        if ($(".lb3 .swiper-wrapper .swiper-slide").length > 0) {
            new Swiper('.lb3', {
                direction: 'vertical', // 垂直切换选项
                loop: true, // 循环模式选项
                autoplay: {
                    delay: 3000,
                    stopOnLastSlide: false,
                    disableOnInteraction: false,
                },
                // 如果需要分页器
                pagination: {
                    el: '.lb3 .swiper-pagination'
                },
            })
        } else {
            $(".lb3").hide();
        }
    }
}
chenmObj.init();
</script>
</body>
</html>
