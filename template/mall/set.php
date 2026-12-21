<?php
if (!defined('ROOT') || !defined('SYSTEM_ROOT')) {
    die("请在后台设置文件引入使用！");
}

echo '
<!--modal-->
<div class="modal fade" align="left" id="help" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel">文章伪静态使用说明</h4>
      </div>
      <div class="modal-body">
    <H4 style="color:red">#Nginx服务器 伪静态规则</H4>
    <pre>
<code>
#文章插件伪静态
location  /article/ {
 rewrite ^/article/(\d+).html /article/index.php?id=$1 last;
 rewrite ^/article/index.html /article/index.php last;
}

#网站首页伪静态
location  / {
 rewrite ^/classList/(\d+).html(.*?) /index.php?act=classList&cid=$1 last;
 rewrite ^/detail/(\d+).html(.*?) /index.php?act=detail&tid=$1 last;
 rewrite ^/act/([\w\-]+).html(.*?) /index.php?act=$1 last;
 rewrite ^/index.html(.*?) /index.php last;
}
</code>
</pre>
宝塔：将以上代码，复制到宝塔网站列表->设置->伪静态中保存即可<br>
其他：将以上代码，复制到控制面板伪静态配置中、或文件管理的php配置文件保存即可
<br><br>
<H4 style="color:red">#Apache服务器 伪静态规则</H4>
    <pre>
<code>
#开启伪静态路由规则
RewriteEngine on

#文章伪静态路由
RewriteRule ^article/(\d+).html article/index.php?id=$1  [L]
RewriteRule ^article/index.html article/index.php  [L]

#首页伪静态路由
RewriteRule ^classList/(\d+).html(.*?) index.php?act=classList&cid=$1  [L]
RewriteRule ^detail/(\d+).html(.*?) index.php?act=detail&tid=$1  [L]
RewriteRule ^act/([\ww\-]+).html(.*?) /index.php?act=$1  [L]
RewriteRule ^index.html(.*?) /index.php$1  [L]
RewriteRule ^index.html /index.php  [L]
</code>
</pre>
宝塔：将以上代码，复制到宝塔网站列表->设置->伪静态中保存即可<br>
其他：将以上代码，复制到伪静态配置中、或php配置文件保存即可
<br><br>
</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!--modal end-->

<div class="block">
<div class="block-title"><h3 class="panel-title">MALL模板设置</h3></div>
<div class="">
  <form action="./set.php?mod=save_n" method="post" class="form-horizontal" role="form">
      <div class="alert alert-info">
         此处的所有功能设置仅针对当前模板{' . $conf['template'] . '}有效
      </div>
      <input type="hidden" name="do" value="submit"/>
      <input type="hidden" name="action" value="MALL模板设置"/>
      <div class="form-group">
        <label class="col-sm-2 control-label">伪静态开关</label>
        <div class="col-sm-10"><select class="form-control" name="template_mall_static" default="';
echo $conf['template_mall_static'];
echo '"><option value="0">关闭</option><option value="1">开启</option>
        </select>
        <pre>伪静态需要先配置好伪静态规则才能使用！&nbsp;<a href="#help" data-toggle="modal" data-target="#help" class="btn btn-info btn-xs">查看伪静态规则</a></pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">网页客服链接</label>

        <div class="col-sm-10"><input class="form-control" name="template_mall_kefu" value="';
echo $conf['template_mall_kefu'];
echo '"/>
        <pre>用于【我的】页面中联系客服按钮，如果不填将跳转到查单页面</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">首页轮播图片设置</label>
        <div class="col-sm-10"><textarea style="min-height: 80px;height: 80px;" placeholder="一行一条" class="form-control" name="template_mall_banner" rows="3">' . htmlspecialchars($conf['zz_template_mall_banner']) . '</textarea>
        <pre>格式：图片链接|目标链接地址|标题<br>一行一条图片链接地址，建议2~3个即可，多了影响体验</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">分类图标电脑端大小</label>
        <div class="col-sm-10"><select class="form-control" name="template_mall_class_size_pc" default="';
echo $conf['template_mall_class_size_pc'];
echo '">
  <option value="0">中(默认)</option>
  <option value="1">小</option>
  <option value="2">超小</option>
  <option value="6">特小</option>
  <option value="3">大</option>
  <option value="4">超大</option>
  <option value="5">特大</option>
        </select>
        <pre>开启后将显示销量，开启后对打开速度会有一定影响</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">分类图标手机端大小</label>
        <div class="col-sm-10"><select class="form-control" name="template_mall_class_size" default="';
echo $conf['template_mall_class_size'];
echo '">
  <option value="0">中(默认)</option>
  <option value="1">小</option>
  <option value="2">超小</option>
  <option value="6">特小</option>
  <option value="3">大</option>
  <option value="4">超大</option>
  <option value="5">特大</option>
        </select>
        <pre>开启后将显示销量，开启后对打开速度会有一定影响</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">商品显示风格</label>
        <div class="col-sm-10"><select class="form-control" name="template_mall_shop_ui" default="';
echo $conf['template_mall_shop_ui'];
echo '"><option value="0">图片宫格（默认）</option><option value="1">图片列表一</option>
        </select>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">关闭显示下单数量</label>
        <div class="col-sm-10"><select class="form-control" name="template_mall_count_close" default="';
echo $conf['template_mall_count_close'] > 0 ? '1' : '0';
echo '"><option value="0">开启</option><option value="1">关闭</option>
        </select>
        <pre>开启后首页会显示猜你喜欢商品列表</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">近3天上架的显示“新品上线”图标</label>
        <div class="col-sm-10"><select class="form-control" name="template_mall_new" default="';
echo $conf['template_mall_new'];
echo '"><option value="0">关闭</option><option value="1">开启</option>
        </select>
        <pre>开启，近3天上架的会显示“新品上线”</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">显示猜你喜欢</label>
        <div class="col-sm-10"><select class="form-control" name="template_mall_likerand" default="';
echo $conf['template_mall_likerand'];
echo '"><option value="0">关闭</option><option value="1">开启</option>
        </select>
        <pre>开启后首页会显示猜你喜欢商品列表</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">显示热销推荐</label>
        <div class="col-sm-10"><select class="form-control" name="template_mall_hot" default="';
echo $conf['template_mall_hot'] > 0 ? '1' : '0';
echo '"><option value="0">关闭</option><option value="1">开启</option>
        </select>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">描述相符分数</label>
        <div class="col-sm-10"><input class="form-control" name="template_mall_score_1" value="';
echo $conf['template_mall_score_1'] > 0 ? $conf['template_mall_score_1'] : '4.9';
echo '"/>
        <pre>首页商品详情页面描述相符分数，填0~5.0，最高5.0</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">质量满意分数</label>
        <div class="col-sm-10"><input class="form-control" name="template_mall_score_2" value="';
echo $conf['template_mall_score_2'] > 0 ? $conf['template_mall_score_2'] : '4.9';
echo '"/>
        <pre>首页商品详情页面质量满意分数，填0~5.0，最高5.0</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">价格合理分数</label>
        <div class="col-sm-10"><input class="form-control" name="template_mall_score_3" value="';
echo $conf['template_mall_score_3'] > 0 ? $conf['template_mall_score_3'] : '4.9';
echo '"/>
        <pre>首页商品详情页面价格合理分数，填0~5.0，最高5.0</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">总销量多少+</label>
        <div class="col-sm-10"><input class="form-control" name="template_mall_sale_count" value="';
echo $conf['template_mall_sale_count'] > 0 ? $conf['template_mall_sale_count'] : '999';
echo '"/>
        <pre>首页商品详情页面总销量多少+，如999</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">总收藏多少+</label>
        <div class="col-sm-10"><input class="form-control" name="template_mall_sale_collect" value="';
echo $conf['template_mall_sale_collect'] > 0 ? $conf['template_mall_sale_collect'] : '999';
echo '"/>
        <pre>首页商品详情页面总收藏多少+，如999</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">显示销量</label>
        <div class="col-sm-10"><select class="form-control" name="template_mall_sale" default="';
echo $conf['template_mall_sale'];
echo '"><option value="0">关闭</option><option value="1">开启</option>
        </select>
        <pre>开启后将显示销量，开启后对打开速度会有一定影响</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">显示虚拟原价</label>
        <div class="col-sm-10"><select class="form-control" name="template_mall_old" default="';
echo $conf['template_mall_old'];
echo '"><option value="0">关闭</option><option value="1">开启</option>
        </select>
         <pre>此功能仿照某淘搞活动的商品，显示一个原价(就是表示现在是打折价，实际不是)，可提高转化率</pre>
        </div>
      </div><br/>
      <div class="form-group">
        <label class="col-sm-2 control-label">虚拟原价涨幅范围</label>
        <div class="col-sm-10"><input class="form-control" name="template_mall_old_limit" value="';
echo !empty($conf['template_mall_old_limit']) ? $conf['template_mall_old_limit'] : '15,40';
echo '"/>
        <pre>涨幅百分比范围，例如：15,40 表示原价随机涨幅15%~40%，提高真实效果</pre>
        </div>
      </div><br/>
    <div class="form-group">
      <div class="col-sm-offset-2 col-sm-10"><input type="submit" name="submit" value="修改" class="btn btn-primary form-control"/><br/>
    </div>
</form>
  </div>
</div>
';
