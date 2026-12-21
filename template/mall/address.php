<?php
if (!defined('IN_CRONLITE')) {
    exit();
}

if ($isLogin2 !== 1) {
    exit("<script language='javascript'>window.location.href='/?act=login';</script>");
}

$addrList = [];
$rs       = $DB->query("SELECT * FROM `pre_address` where `zid`=:zid", [":zid" => $userrow['zid']]);
if ($rs) {
    $addrList = $DB->fetchAll($rs);
}

$count = count($addrList);

$title = '地址管理';

include_once TEMPLATE_ROOT . 'mall/head.php';

echo <<<html1
<link type="text/css" rel="stylesheet" href="{$cdnserver}assets/cmui/css/shopinput.css?{VERSION}">
<link type="text/css" rel="stylesheet" href="{$cdnserver}assets/cmui/css/address.css?{VERSION}">
<style type="text/css">
#address .headerbox .header {
    background: #fff;
}
</style>
</head>
<body id="address">
<div class="headerbox">
    <div class="header">
        <div class="headerflex">
            <div class="headerL">
                <a onclick="javascript:history.back(-1)" class="goback">
                    <i class="fa fa-angle-left"></i>
                </a>
            </div>
            <div class="headerTit">
                {$title}
            </div>
            <div class="headerBtn">
                <a href="/">回到首页</a>
            </div>
        </div>
    </div>
</div>
<div class="spacing"></div>
<div class="clear"></div>
<div class="addressbox">
    <input type="hidden" name="zid" id="zid" value="{$userrow['zid']}"/>
    <!--地址列表-->
    <div class="address_list" id="addressListV2">
html1;
if ($count) {
    foreach ($addrList as $key => $item) {
        $mobile = substr($item['mobile'], 0, 3) . '****' . substr($item['mobile'], 7, 4);
        echo '<div class="address">';
        echo '   <ul class="nochoose" style="transition: -webkit-transform 0.5s ease; transform: translateX(0px);" upgrade="0">
                  <li>
                      <strong>
                          ' . $item['name'] . '
                      </strong>
                      <strong>
                          ' . $mobile . '
                      </strong>
                  </li>
                  <li>
                      <span class="tag tag_red c_g_chenm" style="' . ($item['is_default'] == 1 ? '' : 'display:none;') . '">
                          默认
                      </span>
                      ' . $item['city'] . $item['street'] . '
                  </li>
                  <li class="edit c_g_chenm" type="1" onclick="chenmObj.showEdit(' . $item['id'] . ')">
                      编辑
                  </li>
              </ul>
              <p  class="act act_left" id="default_address" style="' . ($item['is_default'] == 1 ? 'display:none;' : '') . '">
                  <span class="del">
                      设为默认
                  </span>
              </p>
              <p  class="act c_g_chenm" id="del_address" style="' . ($item['is_default'] == 1 ? 'display:none;' : '') . '">
                  <span class="del">
                      删除
                  </span>
              </p>';
        echo '</div>';
    }
} else {
    echo '
    <div class="address">
         <p class="none_address">一个收货地址都木有~快添加一个吧</p>
    </div>';
}

echo <<<html2
    </div>
    <!--地址列表 end-->

    <div class="mod_btns_v2 fixed" id="addBtn">
        <a class="mod_btn add_btn bg_g_chenm" href="javascript:void(0);" tag="jd">
            新增收货地址
        </a>
    </div>
    <!--添加 -->
    <div class="address_new" id="add" style="display: none; padding-bottom: 10px;">
        <div class="mod_btns_v1">
            <a class="mod_btn bg_p_chenm" href="javascript:void(0);" id="returnAddress">
                返回收货地址列表
            </a>
        </div>
        <div class="address_rec_tip_bar" style="display: none;">
            <text class="rec_tip " id="addrRecTip">
            </text>
        </div>
        <p>
            <label for="">
                <span class="tit">
                    收货人
                </span>
                <input id="name" placeholder="姓名" type="text" value=""/>
            </label>
        </p>
        <p class="label_flex">
            <label for="">
                <span class="tit">
                    联系方式
                </span>
                <span class="foreign_prefix" id="selAreaCode" style="display: none;">
                    <span id="areaCode">
                        +86
                    </span>
                    <span class="sel_arrow">
                        <i class="icon_arrow_v2 arrow_bottom">
                        </i>
                    </span>
                </span>
                <input id="mobile" maxlength="17" placeholder="手机号码" type="tel" value=""/>
            </label>
        </p>
        <p class="street_detail selAddr" id="selAddr">
            <label for="">
                <span class="tit">
                    所在地区
                </span>
                <input placeholder="选择所在地区" id="city" type="text">
                </input>
            </label>
            <span class="tips tips_error c_g_jd" id="addrTips" style="display: none;">
                请补充县/区信息
            </span>
            <i class="arrow">
            </i>
        </p>
        <p class="street_detail" id="adinfoP">
            <label for="">
                <span class="tit">
                    详细地址
                </span>
                <textarea id="adinfo" placeholder="需具体到乡镇、街道、楼层等" rows="2" value=""></textarea>
                <i class="close" id="info_clear">
                </i>
            </label>
            <span class="btn_complete" id="info_sure">
                完成
            </span>
        </p>
        <p id="g_phoneP">
            <label for="">
                <span class="tit">
                    备用电话
                </span>
                <input id="g_phone" placeholder="选填" type="text" value=""/>
            </label>
        </p>
        <div class="address_tacit" id="addressTacit">
            <ul>
                <li class="address_tacit_title">
                    设置默认地址
                </li>
                <li class="address_tacit_tip">
                    提醒：每次下单会默认推荐使用该地址
                </li>
                <li class="address_tacit_switch">
                    <label class="icon_switch">
                        <input id="selDefaultAddr" type="checkbox">
                            <div class="slider">
                            </div>
                        </input>
                    </label>
                </li>
            </ul>
        </div>
        <div class="checkbox_select" id="editAddrSetDef" style="display:none;">
            设为默认地址
        </div>
        <div class="fuzzy_search" id="fuzzySearch">
            <ul class="result_list" id="tenSuggest">
            </ul>
        </div>
        <div class="mod_btns_v2">
            <a class="mod_btn bg_g_chenm" href="javascript:void(0);" id="submitAddress">
                确认添加
            </a>
        </div>
    </div>
    <!--添加 end -->

    <!--编辑 -->
    <div class="address_new" id="edit" style="display: none; padding-bottom: 10px;">

    </div>
    <!--编辑 end-->
</div>
html2;

echo '
</body>
<script type="text/javascript" src="' . $cdnpublic . 'jquery/1.12.4/jquery.min.js"></script>
<script type="text/javascript" src="' . $cdnpublic . 'distpicker/2.0.3/distpicker.min.js"></script>
<script type="text/javascript" src="' . $cdnpublic . 'layer/3.4.0/layer.js"></script>
<script>
var isModal = false;
var homepage = false;
var hashsalt = ' . $addsalt_js . ';
';
echo <<<html3
var chenmObj = {
    action:'#add',
    init: function() {
        this.bindEvent();
    },
    bindEvent: function() {
        $(".add_btn").bind('click', function() {
            chenmObj.action = '#add';
            $("#addressListV2").hide();
            $("#edit").hide();
            $("#addBtn").hide();
            $("#add").css("transform", "translate(0px, 0px)").show();
        });
        $("i.close").bind('click', function() {
            $("textarea[id='adinfo']").val('');
        });
        $("i.arrow").bind('click', function() {
            chenmObj.showSelect();
        });
        $("input[id='city']").bind('click', function() {
            if ($(this).val() == "") {
                chenmObj.showSelect();
            }
        });
        $("a[id='returnAddress']").bind('click', function() {
            $("#addressListV2").show();
            $("#addBtn").show();
            $("#add").hide();
            $("#edit").hide();
        });
        $("#add #submitAddress").bind('click', function() {
            chenmObj.add();
        });
        $("#edit #submitAddress").bind('click', function() {
            chenmObj.edit();
        });
        $("input[id='selDefaultAddr']").bind('click', function() {
            if ($(this).val() == '1') {
                $(this).val('0');
            } else {
                $(this).val('1');
            }
        });
    },
    showSelect: function() {
        var html = '<div class="panel-body"><div id="AddressContent" data-toggle="distpicker"><div class="size2_1">' + '<div class="input-box"><div class="input-form"><div class="input-btn">选择省份</div><select class="input-form-control" id="select_province"><option>省份加载中</option></select></div></div>' + ' <div class="input-box"><div class="input-form"><div class="input-btn">选择市区</div><select class="input-form-control" id="select_city"><option>市区加载中</option></select></div></div>' + ' <div class="input-box"><div class="input-form"><div class="input-btn">选择县镇</div><select class="input-form-control" id="select_district"><option>县镇加载中</option></select></div></div>' + '</div></div></div><script>var item=$("#AddressContent")||!layer.alert("出错了，加载省份时出现问题！");item.distpicker({ province: "-- 请选择省份 --", city: "-- 请选择市 --", district: "-- 请选择区 --"});<\/script>';
        layer.open({
            type: 1,
            title: '填写所在地区',
            content: html,
            btn: ['确定', '取消'],
            yes: function() {
                var address = $('#select_province option:selected').val().indexOf("请选择") == -1 ? $('#select_province option:selected').val() : "";
                address += $('#select_city option:selected').val().indexOf("请选择") == -1 ? $('#select_city option:selected').val() : "";
                address += $('#select_district option:selected').val().indexOf("请选择") == -1 ? $('#select_district option:selected').val() : "";
                $(chenmObj.action + ' #city').val(address);
                //console.log('地址：'+address);
                layer.closeAll();
            }
        });
    },
    add: function() {
        var name = $("#add #name").val();
        var mobile = $("#add #mobile").val();
        var city = $("#add #city").val();
        var adinfo = $("#add #adinfo").val();
        var g_phone = $("#add #g_phone").val();
        if ("" == name) {
            layer.alert("收货人姓名不能为空！");
            return false;
        } else if ("" == mobile) {
            layer.alert("联系方式不能为空！");
            return false;
        } else if ("" == city) {
            layer.alert("所在地区不能为空！");
            return false;
        } else if ("" == adinfo) {
            layer.alert("详细地址不能为空！");
            return false;
        }
        var defaultAddr = $("#selDefaultAddr").val();
        $.ajax({
            type: "POST",
            url: "/ajax.php?act=address_add",
            data: {
                name: name,
                mobile: mobile,
                g_phone: g_phone,
                city: city,
                street: adinfo,
                defaultAddr: defaultAddr,
                hashsalt: hashsalt
            },
            dataType: 'json',
            async: true,
            success: function(data) {
                if (data.code == 0) {
                    layer.msg('添加成功',{
                       time:1000,
                       end:function(){
                          window.location.reload();
                       }
                    });
                } else {
                    layer.alert(data.msg);
                }
            },
            error: function(data) {
                layer.closeAll();
                layer.alert('添加失败，请稍后再试！');
            }
        });
    },
    showEdit:function(id){
        var ii = layer.load(2, {
            shade: [0.1, '#fff']
        });
        $.ajax({
            type: "POST",
            url: "/ajax.php?act=address_info",
            data: {
                id: id
            },
            dataType: 'json',
            async: true,
            success: function(data) {
                layer.closeAll();
                if (data.code == 0) {
                    chenmObj.action = '#edit';
                    var html = $('#add').html();
                    $('#edit').html(html);
                    $('#edit').append('<input type="hidden" name="address_id" id="address_id" value="'+id+'"/>');
                    chenmObj.bindEvent();
                    $("#edit #submitAddress").text("确认修改");
                    $("#edit #name").val(data.data.name);
                    $("#edit #mobile").val(data.data.mobile);
                    $("#edit #city").val(data.data.city);
                    $("#edit #adinfo").val(data.data.street);
                    $("#edit #g_phone").val(data.data.g_phone);
                    if (data.data.is_default==1) {
                        $("#edit #selDefaultAddr").attr('checked', true);
                        $("#edit #selDefaultAddr").val('1');
                    }
                    else {
                        $("#edit #selDefaultAddr").attr('checked', false);
                        $("#edit #selDefaultAddr").val('0');
                    }
                    $("#addressListV2").hide();
                    $("#add").hide();
                    $("#addBtn").hide();
                    $("#edit").css("transform", "translate(0px, 0px)").show();

                } else {
                    layer.msg(data.msg);
                }
            },
            error: function(data) {
                layer.closeAll();
                layer.msg('操作失败，请稍后再试！');
            }
        });
    },
    edit: function() {
        var id = $("#address_id").val();
        var name = $("#edit #name").val();
        var mobile = $("#edit #mobile").val();
        var city = $("#edit #city").val();
        var adinfo = $("#edit #adinfo").val();
        var g_phone = $("#edit #g_phone").val();
        if ("" == name) {
            layer.alert("收货人姓名不能为空！");
            return false;
        } else if ("" == mobile) {
            layer.alert("联系方式不能为空！");
            return false;
        } else if ("" == city) {
            layer.alert("所在地区不能为空！");
            return false;
        } else if ("" == adinfo) {
            layer.alert("详细地址不能为空！");
            return false;
        }
        var defaultAddr = $("#edit #selDefaultAddr").val();
        $.ajax({
            type: "POST",
            url: "/ajax.php?act=address_edit",
            data: {
                id: id,
                name: name,
                mobile: mobile,
                g_phone: g_phone,
                city: city,
                adinfo: adinfo,
                defaultAddr: defaultAddr,
                hashsalt: hashsalt
            },
            dataType: 'json',
            async: true,
            success: function(data) {
                if (data.code == 0) {
                    layer.msg('修改成功', {
                       time:1000,
                       end:function(){
                          window.location.reload();
                       }
                    });
                } else {
                    layer.alert(data.msg);
                }
            },
            error: function(data) {
                layer.closeAll();
                layer.alert('修改失败，请稍后再试！');
            }
        });
    }
}
chenmObj.init();
</script>
</html>
html3;
