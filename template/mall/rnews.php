<?php
if (!defined('IN_CRONLITE')) {
    exit();
}
$type = getArticleTypeSign();

$wzrs  = $DB->query("SELECT * FROM `pre_message` WHERE `active`=1 AND `type` in ({$type}) ORDER BY rand() desc LIMIT 10");
$arows = [];
if ($wzrs) {
    $arows = $DB->fetchAll($wzrs);
}
?>
<div class="hotTitL">
    <img src="<?php echo $cdnserver ?>assets/template/mall/img/hotit.png">
</div>
<div class="hotTitR">
    <div class="swiper-container lb3">
        <div class="swiper-wrapper">
            <?php foreach ($arows as $article) {?>
            <div class="swiper-slide f12">
                 <a href="/article/index.php?id=<?php echo $article['id'] ?>"><?php echo $article['title'] ?></a>
            </div>
            <?php }?>
        </div>
    </div>
    <div class="hotTitL-more">
        <a href="/article/index.php">更多</a>
    </div>
</div>