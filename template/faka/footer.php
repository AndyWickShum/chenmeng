<!--页脚-->
<?php if ($_GET['act'] != 'query' && $_GET['act'] != 'product' && !empty($conf['bottom'])) {?>
<div class="panel panel-primary" style="float:none;margin: 0 auto;width: 95%;margin-bottom: 20px;">
	<div class="panel-body">
		 <?php echo $conf['bottom'] ?>
	</div>
</div>
 <?php }?>
<div class="panel panel-primary" style="float:none;margin: 0 auto;">
	<div class="panel-heading">
		 <center><span style="font-weight:bold"><a href="http://<?=$_SERVER['HTTP_HOST']?>"><?=$conf['sitename']?></a>&nbsp;
		      <i class="fa fa-heart text-danger"></i>&nbsp;V<?php echo $SYSVERSION ?></span>
		</center>
	</div>
</div>
<?php hook('footer_before');?>
<script src="<?php echo $cdnpublic ?>jquery/1.12.4/jquery.min.js"></script>
<script src="<?php echo $cdnserver ?>assets/faka/index/js/modernizr.js"></script>
<script src="<?php echo $cdnserver ?>assets/faka/index/js/css-scrollbars.js"></script>
<script src="<?php echo $cdnserver ?>assets/faka/index/js/pcoded.min.js"></script>
<script src="<?php echo $cdnserver ?>assets/faka/index/js/menu-hori-fixed.js"></script>
<script src="<?php echo $cdnserver ?>assets/faka/index/js/jquery.mcustomscrollbar.concat.m.js"></script>
<script src="<?php echo $cdnserver ?>assets/faka/index/js/script.js?<?php echo VERSION ?>"></script>
<script src="<?php echo $cdnserver ?>assets/js/removead.js?<?php echo VERSION ?>"></script>
<script src="<?php echo $cdnpublic ?>twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="<?php echo $cdnpublic ?>layer/3.4.0/layer.js"></script>
<script src="<?php echo $cdnpublic ?>jquery.lazyload/1.9.1/jquery.lazyload.min.js"></script>
<script src="<?php echo $cdnpublic ?>jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
<script src="<?php echo $cdnpublic ?>distpicker/2.0.3/distpicker.min.js"></script>
<script type="text/javascript">
var noLoad=true;
var isModal=<?php echo empty($conf['modal']) ? 'false' : 'true'; ?>;
var _modalType=<?php echo $conf['modal_type'] > 0 ? '1' : '0'; ?>;
var homepage=true;
var hashsalt=<?php echo $addsalt_js ?>;
$(function() {
	$("img.avatar-img").lazyload({effect: "fadeIn"});
});


window.onload = function (){
	$("#kw").bind('keydown', function (e){
		if (e.keyCode == 13) {
			var kw = $("#kw").val();
		    if (""==kw) {
		    	return layer.msg("搜索内容不能为空！",{anim:6});
		    }
		    window.location.href="?act=search&kw="+kw;
		}
	});

	$("#search").bind('click', function (){
	    var kw = $("#kw").val();
	    if (""==kw) {
	    	return layer.msg("搜索内容不能为空！",{anim:6});
	    }
	    window.location.href="?act=search&kw="+kw;
	});
};

function showTbody(el,cid){
	if ($(el).attr('class')=='table_show') {
		$(".table_close").removeClass('table_close').addClass('table_show');
		$(".shop_group").hide();
		$("#cid_" + cid).fadeIn();
		$(el).html('<i class="fa fa-angle-up"></i><span>收缩商品</span>').removeClass('table_show').addClass('table_close');
		$(document).scrollTop($(el).scrollTop()+ parseInt($(window).height() * 0.6) , 150);
	}
	else{
		$("#cid_" + cid).fadeOut();
		$(el).html('<i class="fa fa-angle-down"></i><span>展开商品</span>').removeClass('table_close').addClass('table_show');
	}
}

if ($("#fxggc").length>0) {
	$.ajax({
	    type : "GET",
	    url : "/ajax.php?act=create_url",
	    dataType : 'json',
	    async: true,
	    success : function(data) {
	        var msg = '哇，好消息！ 给你们分享一个很厉害的网站 可以免费刷**，**，**、**、全民K歌粉丝鲜花、QQ刷砖等等业务。还有超实惠小狮子全息手链，流量卡等等！！几毛钱就可以满足你当网红的梦！\n点击访问☞' + data.url;
	        if(data.code == 0){
	            $("#fxggc").val(msg);
	        }else{
	            $("#fxggc").val(msg);
	        }
	    }
	});
}


</script>
<script src="<?php echo $cdnserver ?>assets/js/main.js?ver=<?php echo VERSION ?>"></script>
<?php echo $conf['index_html_bottom'] ?>
<?php hook('footer_after');?>
</body>
</html>
<!--页脚 end-->