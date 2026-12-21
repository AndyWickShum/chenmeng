<?php
include_once TEMPLATE_ROOT . 'mall/inc/route.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=0">
    <meta name="renderer" content="webkit">
    <meta name="force-rendering" content="webkit">
    <?php if (isset($title_type) && $title_type == 2) {?>
    <title> <?php echo $conf['sitename'] ?> - <?php echo $title ?></title>
    <?php } else {?>
    <title> <?php echo $title ?> - <?php echo $conf['sitename'] ?></title>
    <?php }?>
    <meta name="keywords" content="<?php echo $conf['keywords'] ?>">
    <meta name="description" content="<?php echo $conf['description'] ?>">
    <link type="text/css" rel="stylesheet" href="<?php echo $cdnserver ?>assets/template/mall/css/style.css?<?php echo VERSION ?>">
    <link type="text/css" rel="stylesheet" href="<?php echo $cdnserver ?>assets/cmui/css/grid.css?<?php echo VERSION ?>">
    <?php if ($act == '' || $act == 'index' || $_GET['mod'] == '') {?>
    <link rel="stylesheet" href="<?php echo $cdnpublic ?>Swiper/4.5.0/css/swiper.min.css"/>
    <link rel="stylesheet" href="<?php echo $cdnpublic ?>font-awesome/4.7.0/css/font-awesome.min.css"/>
    <?php }?>
    <style type="text/css">
    .footer ul li {
        float: left;
        width: <?php echo $conf['gift_open'] == 1 ? '20' : '25'; ?>%;
        text-align: center
    }
    p.cateimg img{
        width: <?php echo getCateImgSize() ?>px;
        height: <?php echo getCateImgSize() ?>px;
    }
    </style>
    <?php @hook('head');?>
    <script src="<?php echo $cdnpublic ?>jquery/3.1.1/jquery.min.js"></script>