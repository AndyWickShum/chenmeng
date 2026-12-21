<?php
if (!defined('ROOT') || !defined('SYSTEM_ROOT')) {
    die("请在后台文件引入使用！");
}

$style = $conf['faka2_style'];
if (empty($style)) {
    $style = '5';
}

echo '<div class="block">
<div class="block-title"><h3 class="panel-title">FAKA2模板设置</h3></div>
<div class="">
  <form action="./set.php?mod=save_n" method="post" class="form-horizontal" role="form">
      <div class="alert alert-info">
         此处的所有功能设置仅针对当前模板{'.$conf['template'].'}有效
      </div>
      <input type="hidden" name="do" value="submit"/>
      <input type="hidden" name="action" value="FAKA模板设置"/>
      <div class="form-group">
        <label class="col-sm-2 control-label">下架商品不显示到列表</label>
        <div class="col-sm-10"><select class="form-control" name="template_faka2_noactive_close" default="';
echo intval($conf['template_faka2_noactive_close']);
echo '"><option value="0">0_不显示</option><option value="1">1_显示</option>
        </select>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">PC颜色风格</label>
        <div class="col-sm-10"><select class="form-control" name="faka2_style" default="';
echo $style;
echo '"><option value="5">绿色（默认）</option><option value="1">红色</option><option value="2">黑色</option><option value="3">天蓝</option><option value="4">橙色</option><option value="6">灰色</option><option value="7">蓝色</option></select>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">**和对接商品属性文字</label>
        <div class="col-sm-10"><input type="text" name="faka2_label_auto" value="';
echo $conf['faka2_label_auto'];
echo '" class="form-control"/>
		<pre>不填写是“自动"</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">自营商品属性文字</label>
        <div class="col-sm-10"><input type="text" name="faka2_label_private" value="';
echo $conf['faka2_label_private'];
echo '" class="form-control"/>
		<pre>不填写是“手动"</pre>
        </div>
      </div><br/>
    <div class="form-group">
      <div class="col-sm-offset-2 col-sm-10"><input type="submit" name="submit" value="修改" class="btn btn-primary form-control"/><br/>
    </div>
</form>
  </div>
</div>
';
