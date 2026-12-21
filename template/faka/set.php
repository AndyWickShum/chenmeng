<?php
if (!defined('ROOT') || !defined('SYSTEM_ROOT')) {
    die("请在后台设置文件引入使用！");
}

echo '

<div class="block">
<div class="block-title"><h3 class="panel-title">FAKA模板设置</h3></div>
<div class="">
  <form action="./set.php?mod=save_n" method="post" class="form-horizontal" role="form">
      <div class="alert alert-info">
         此处的所有功能设置仅针对当前模板{' . $conf['template'] . '}有效
      </div>
      <input type="hidden" name="do" value="submit"/>
      <input type="hidden" name="action" value="FAKA模板设置"/>
      <div class="form-group">
        <label class="col-sm-2 control-label">下架商品不显示到列表</label>
        <div class="col-sm-10"><select class="form-control" name="template_faka_noactive_close" default="';
echo intval($conf['template_faka_noactive_close']);
echo '"><option value="0">0_不显示</option><option value="1">1_显示</option>
        </select>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">下单页顶部区域背景图</label>
        <div class="col-sm-10"><select class="form-control" name="template_faka_product_bgimg" default="';
echo intval($conf['template_faka_product_bgimg']);
echo '"><option value="0">美好日出（默认）</option><option value="1">蓝天白云</option><option value="2">色环缠绕1</option><option value="3">色环缠绕2</option>
        </select>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">下单页顶部区域背景图链接</label>
        <div class="col-sm-10"><input type="text" name="template_faka_product_bgimg_url" value="';
echo $conf['template_faka_bgimg_url'];
echo '" class="form-control"/>
        <pre>填写下单页顶部区域背景图的完整链接或本地链接。不填写则显示上方设置的</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">下单页商品名称颜色</label>
        <div class="col-sm-10"><select class="form-control" name="template_faka_product_color" default="';
echo intval($conf['template_faka_product_color']);
echo '"><option value="0">黑色（默认）</option><option value="1">白色</option><option value="2">蓝色</option><option value="3">绿色</option><option value="4">紫色</option><option value="5">红色</option>
        </select>
        <pre>为保证与背景颜色较协调，你可以选择合适的颜色调整效果</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">手机端顶部背景图</label>
        <div class="col-sm-10"><select class="form-control" name="template_faka_mobile_topbg" default="';
echo $conf['template_faka_mobile_topbg'];
echo '"><option value="0">隐藏</option><option value="1">显示</option>
        </select>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">商品列表默认收缩</label>
        <div class="col-sm-10"><select class="form-control" name="template_faka_close" default="';
echo $conf['template_faka_close'];
echo '"><option value="0">关闭</option><option value="1">开启</option>
        </select>
        <pre>如果分类或商品较多时，可开启此功能。关闭后所有商品将默认展开</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">自营商品属性文字</label>
        <div class="col-sm-10"><input type="text" name="faka_label_private" value="';
echo $conf['faka_label_private'];
echo '" class="form-control"/>
          <pre>不填写是“手动发货"</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">**商品属性文字</label>
        <div class="col-sm-10"><input type="text" name="faka_label_faka" value="';
echo $conf['faka_label_faka'];
echo '" class="form-control"/>
          <pre>不填写是“自动**"</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">对接商品属性文字</label>
        <div class="col-sm-10"><input type="text" name="faka_label_auto" value="';
echo $conf['faka_label_auto'];
echo '" class="form-control"/>
          <pre>不填写是“自动代充"</pre>
        </div>
      </div><br/>
    <div class="form-group">
      <div class="col-sm-offset-2 col-sm-10"><input type="submit" name="submit" value="修改" class="btn btn-primary form-control"/><br/>
    </div>
</form>
  </div>
</div>
';
