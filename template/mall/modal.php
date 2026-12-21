<?php
if (!defined('IN_CRONLITE')) {
    exit();
}

$addrList = [];
$default  = $DB->get_row("SELECT * FROM `pre_address` where `zid`=:zid AND `is_default`='1' limit 1", [":zid" => $userrow['zid']]);
if ($default) {
    $rs = $DB->query("SELECT * FROM `pre_address` where `zid`=:zid AND `id`!=:id", [":zid" => $userrow['zid'], ":id" => $default['id']]);
} else {
    $rs = $DB->query("SELECT * FROM `pre_address` where `zid`=:zid", [":zid" => $userrow['zid']]);
}

if ($rs) {
    $addrList = $DB->fetchAll($rs);
}

$modal_html = '
<tr><td>-</td><td>收货人</td><td>收货信息</td></tr>'
;

if ($default) {
    $modal_html .= '<tr id="addr_' . $default['id'] . '"><td><input class="inp-cmckb-xs" name="addrList[]" id="addr_id' . $default['id'] . '" type="checkbox" value="' . $default['id'] . '" onclick="setSelectVal(this)" style="display: none;"/><label class="cmckb-xs" for="addr_id' . $default['id'] . '"><span><svg width="12px" height="10px"><use xlink:href="#checkSvg"></use></svg></span><span></span></label></td><td><span class="name">' . $default['name'] . '</span></td><td><span class="tel">' . $default['mobile'] . '</span><br><span class="street">' . $default['city'] . $default['street'] . '</span></td></tr>';
}

foreach ($addrList as $key => $row) {
    $modal_html .= '<tr id="addr_' . $row['id'] . '"><td><input class="inp-cmckb-xs" name="addrList[]" id="addr_id' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" onclick="setSelectVal(this)" style="display: none;"/><label class="cmckb-xs" for="addr_id' . $row['id'] . '"><span><svg width="12px" height="10px"><use xlink:href="#checkSvg"></use></svg></span><span></span></label></td><td><span class="name">' . $row['name'] . '</span></td><td><span class="tel">' . $row['mobile'] . '</span><br><span class="street">' . $row['city'] . $row['street'] . '</span></td></tr>';
}
?>
<style type="text/css">
/*
=================================================================
input checkbox 复选框美化样式
=================================================================
*/

.cmckb-xs {
  -webkit-user-select: none;
  user-select: none;
  cursor: pointer;
  /* padding: 6px 8px; */
  border-radius: 6px;
  overflow: hidden;
  transition: all 0.2s ease;
  font-family: "Open Sans", sans-serif;
  font-size: 16px;
  -webkit-font-smoothing: antialiased;
  text-rendering: optimizelegibility;
  color: #223254;
}

.cmckb-xs:not(:last-child) {
  margin-right: 6px;
}
.cmckb-xs:hover {
  background: rgba(125,100,247,0.06);
}
.cmckb-xs span {
  float: left;
  vertical-align: middle;
  transform: translate3d(0, 0, 0);
}
.cmckb-xs span:first-child {
  position: relative;
  width: 18px;
  height: 18px;
  border-radius: 4px;
  transform: scale(1);
  border: 2px solid #c8ccd4;
  transition: all 0.2s ease;
}
.cmckb-xs span:first-child svg {
  position: absolute;
  top: 2px;
  left: 1px;
  fill: none;
  stroke: #fff;
  stroke-width: 2;
  stroke-linecap: round;
  stroke-linejoin: round;
  stroke-dasharray: 16px;
  stroke-dashoffset: 16px;
  transition: all 0.3s ease;
  transition-delay: 0.1s;
  transform: translate3d(0, 0, 0);
}
.cmckb-xs span:last-child {
  /* padding-left: 0px; */
  /* line-height: 18px; */
  /* margin-left: -10px; */
}
.cmckb-xs:hover span:first-child {
  border-color: #7d64f7;
}
.inp-cmckb-xs:checked + .cmckb-xs span:first-child {
  background: #7d64f7;
  border-color: #7d64f7;
  animation: wave 0.4s ease;
}
.inp-cmckb-xs:checked + .cmckb-xs span:first-child svg {
  stroke-dashoffset: 0;
}

.inline-svg {
  position: absolute;
  width: 0;
  height: 0;
  pointer-events: none;
  user-select: none;
}
@media screen and (max-width: 640px) {
  .cmckb-xs {
    width: 100%;
    margin-bottom: 4px;
    display: inline-block;
  }
}
@-moz-keyframes wave {
  50% {
    transform: scale(0.9);
  }
}
@-webkit-keyframes wave {
  50% {
    transform: scale(0.9);
  }
}
@-o-keyframes wave {
  50% {
    transform: scale(0.9);
  }
}
@keyframes wave {
  50% {
    transform: scale(0.9);
  }
}
</style>
<link rel="stylesheet" href="<?php echo $cdnserver ?>assets/cmui/css/bootstrap-simplify.css?<?php echo VERSION ?>"/>
<!--modal-->
<div class="modal fade" align="left" id="address_list" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel">选择收货地址</h4>
      </div>
      <div class="modal-body">
        <input type="hidden" id="addr_id" value="<?php echo $default['id'] ?>"/>
        <input type="hidden" id="addr_el" value=""/>
        <input type="hidden" id="addr_tel" value=""/>
        <input type="hidden" id="addr_name" value=""/>
        <input type="hidden" id="addr_street" value=""/>
        <table class="table table-striped table-bordered">
      <tbody>
          <?php echo $modal_html ?>
        </tbody>
      </table>
      <!--SVG Sprites-->
        <svg class="inline-svg">
          <symbol id="checkSvg" viewbox="0 0 12 10">
            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
          </symbol>
        </svg>
      <a onclick="setCity()" data-dismiss="modal" class="btn btn-success btn-block">确定选择该地址</a>
    </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!--modal end-->

<script src="<?php echo $cdnpublic ?>twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script type="text/javascript">
function setSelectVal(el) {
  var items = $("input[name='addrList[]']");
  for(var i = 0; i < items.length; i++){
    console.log($(items[i]).val());
    if ($(items[i]).val() == el.value) {
      $("#addr_id").val(el.value);
      $("#addr_name").val($("#addr_"+el.value+" span.name").html());
      $("#addr_tel").val($("#addr_"+el.value+" span.tel").html());
      $("#addr_street").val($("#addr_"+el.value+" span.street").html());
    }
    else{
      if (items[i].checked) {
        items[i].checked = false;
      }
    }
  }
}

function setCity(){
  var el = $("#addr_el").val();
  var name = $("#addr_name").val();
  var tel = $("#addr_tel").val();
  var street = $("#addr_street").val();
  $("#" + el).val(street);

  var inputname= $("#inputname").html();
  if ('string'== typeof(inputname)) {
    if (inputname.indexOf('姓名')>=0 || inputname.indexOf('名称')>=0 || inputname.indexOf('收货人')>=0) {
      $("#inputvalue").val(name);
    }
    else if (inputname.indexOf('电话')>=0 || inputname.indexOf('手机')>=0) {
      $("#inputvalue").val(tel);
    }
  }

  for (var i = 2; i <= 5; i++) {
    if ($("#inputname"+i).length > 0 && "inputvalue"+i != el) {
      var inputname= $("#inputname"+i).html();
      if (inputname.indexOf('姓名')>=0 || inputname.indexOf('名称')>=0 || inputname.indexOf('收货人')>=0) {
        $("#inputvalue"+i).val(name);
      }
      else if (inputname.indexOf('电话')>=0 || inputname.indexOf('手机')>=0) {
        $("#inputvalue"+i).val(tel);
      }
    }
  }
  $('#address_list').modal('hide');
}
</script>
