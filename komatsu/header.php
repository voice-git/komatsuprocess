<!DOCTYPE html>
<html lang="ja">

<head>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MTTH2PM');</script>
<!-- End Google Tag Manager -->
	<!-- End Global site tag -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100;300;400;500;700;900&family=Roboto:wght@100;300;400;500;700&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/common.css?<?php echo date('Ymd-Hi'); ?>" />
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/js/slick/slick.css">
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/js/slick/slick-theme.css">
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/js/jquery.fatNav.css">
	<?php if (is_front_page()) : ?>
		<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/top.css?<?php echo date('Ymd-Hi'); ?>" />
	<?php elseif (is_page(array("company", "contact","cycleshinecontact", "faq", "archive_all", "recruit", "strongpoint", "printcutting", "contactpdf", "tecnology", "tec_chikuko", "tec_saiki"))) : ?>
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/common/css/other.css" type="text/css">
	<?php elseif (is_page(array("thanks","thankscycleshine", "thanks_catalog"))) : ?>
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/common/css/other.css" type="text/css">
	<?php elseif (is_page(array("art", "cycleshine", "demo", "demo2", "demo3", "contact", "faq", "archive_all", "brightcoat", "chain", "chikuko", "flashsign", "fluorescentsigns", "keiko", "line", "mark", "marker", "night", "ninja", "no1", "painting", "particles", "pikala", "rebase", "reflection", "rope", "target", "ninjasheet"))) : ?>

		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/common/css/detail.css" type="text/css">
	<?php elseif (is_page(array("tecnology", "tec_chikuko", "tec_saiki"))) : ?>
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/common/css/other.css" type="text/css">
	<?php elseif (is_page(array("other", "saiki", "chikukoink"))) : ?>
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/common/css/product.css" type="text/css">
		<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/company.css?<?php echo date('Ymd-Hi'); ?>" />

		<!-- HIKALUS -->
	<?php elseif (is_page("hikalus")) : ?>
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets-hikalus/css/style.css?1201" type="text/css">
	<?php elseif (is_singular("hikalus_news") || is_page("hikalusnews") || is_tax("hikalus_cat")) : ?>
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets-hikalus/css/style.css?1201" type="text/css">
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets-hikalus/css/style_news.css?1201" type="text/css">

	<?php elseif (is_singular('items')) : ?>
		<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/single-items.css?<?php echo date('Ymd-Hi'); ?>" />
		<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/detail.css?<?php echo date('Ymd-Hi'); ?>" />
	<?php elseif (is_singular()) : ?>
		<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/news.css?<?php echo date('Ymd-Hi'); ?>" />
	<?php elseif (is_tax()) : ?>
		<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/top.css?<?php echo date('Ymd-Hi'); ?>" />
		<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/tax.css?<?php echo date('Ymd-Hi'); ?>" />
	<?php elseif (is_search()) : ?>
		<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/top.css?<?php echo date('Ymd-Hi'); ?>" />
		<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/tax.css?<?php echo date('Ymd-Hi'); ?>" />
	<?php elseif (is_archive()) : ?>
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/common/css/other.css" type="text/css">
		<?php if (is_page("cycleshine")) : ?>
			<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/common/css/other.css" type="text/css">
		<?php endif; ?>
	<?php endif; ?>
	<?php if (is_page("cycleshine")) : ?>
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/common/css/other.css" type="text/css">
	<?php endif; ?>
	<?php wp_head(); ?>

	<style>
		body.open {
			overflow: hidden;
		}
	</style>
	<?php include("script_inc.php"); ?>
</head>

<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MTTH2PM"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
	<div id="loader-bg">
		<div class="wrap">
			<video class="lo-pc" id="video" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/big_bottom_1.mp4" autoplay muted playsinline alt=""></video>
			<video class="lo-sp" id="video0" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/big_bottom_2.mp4" autoplay muted playsinline alt=""></video>
		</div>
	</div>

	<?php if (is_page("hikalus")) : ?>
		<header class="page-top" id="Top">
			<div class="page-top__logo shadow-content">
				<div class="shadow-content__group">
					<div class="shadow-content__load">
						<h1 class="shadow-item"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/logo.svg" alt="HIKALUS"></h1>
						<span class="shadow-content__load__mask"></span>
					</div>
				</div>
			</div>
			<!--
        <div class="page-top__icon">
            <ul>
                <li><a href="https://www.instagram.com/the_photogenic_mask/" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/icon_i.svg" alt="Instagramへのリンク"></a></li>
                <li><a href="https://www.facebook.com/pages/category/Commercial---Industrial/%E5%B0%8F%E6%9D%BE%E3%83%97%E3%83%AD%E3%82%BB%E3%82%B9-302912207063423/"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/icon_f.svg" alt="FaceBookへのリンク"></a></li>
                <li><a href="https://twitter.com/komatsuprocess"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/twi_icon.svg" alt="Twitterへのリンク" width="44" height="44"></a></li>
            </ul>
        </div>
-->
			<div class="page-top__cart">
				<a href="https://komatsuprocess.shop-pro.jp/cart/#/basket" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/icon_buy_now.svg" alt="HIKALUSを購入する"></a>
			</div>
			<div class="fixbtn">
				<a href="#newmask"><img class="pc" src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/fixbtn.jpg" width="365" height="149" alt="キャンペーンセール実施中！ ご購入はこちら"><img class="sp" src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/fixbtn_sp.png" width="114" height="113" alt="キャンペーンセール実施中！"></a>
			</div>
			<!--
        <nav class="g-nav shadow-content l-none">
            <div class="shadow-content__group">
                <div class="shadow-content__load">
                    <p class="shadow-item"><a href="#TOP">TOP</a></p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load">
                    <p class="shadow-item"><a href="#MainText">WHAT IS HIKALUS</a></p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load">
                    <p class="shadow-item"><a href="#Point">POINT</a></p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load">
                    <p class="shadow-item"><a href="#HowTo">HOW TO USE</a></p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load">
                    <p class="shadow-item"><a href="#LineUp">LINE UP</a></p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load">
                    <p class="shadow-item"><a href="#Gallery">GALLERY</a></p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load">
                    <p class="shadow-item"><a href="#Faq">FAQ</a></p>
                    <span class="shadow-content__load__mask"></span>
                </div>
            </div>
        </nav>
-->
			<div class="page-top__square"></div>
			<div class="page-top__bg">
				<!--             <div class="page-top__bg-item"></div> -->
				<div class="page-top__bg-item1" style="display: block;opacity: 1;"></div>
				<div class="page-top__bg-item1_bg" style="display: block;opacity: 1;"></div>
				<div class="page-top__bg-item2" style="display: block;opacity: 1;"></div>

			</div>

		</header>
	<?php elseif (is_singular("hikalus_news") || is_page("hikalusnews") || is_tax("hikalus_cat")) : ?>
	<?php else : ?>
		<header>
			<div class="head-area1">
				<div class="head-top">
					<div class="lg-area">
						<a href="/">
							<h1 class="logo-area">
								<video src="<?php echo get_template_directory_uri(); ?>/assets/images/common/marks_2.mp4" loop autoplay muted playsinline alt="ひかりの魔法。小松プロセス"></video>
								<img class="logo" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/head_lg.svg" width="89" height="12" alt="">
							</h1>
						</a>
					</div>
					<div class="listarea_wrap">
						<div class="list-exp">
<!-- 							<p class="fst red">色と光を愉しむセレクトショップ</p> -->
							<p class="fst">夜の走りを守りたい</p>
							<p class="sec">インク、シート類の販売はこちらから</p>
							<p class="trd">ステッカー印刷はこちら</p>
						</div>
						<div class="list-area">
<!--
							<div class="list-chi">
								<a href="https://hikalus.shop-pro.jp/" target="_blank" rel="noopener" class="link shopbnr">
									<img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/shop_bnr.jpg" width="150" height="50" alt="">
								</a>
							</div>
-->
							<div class="list-chi">
								<a href="/cycleshine/" class="link cycleshinebnr">
									<img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/cycleshine_bnr.jpg" width="150" height="50" alt="">
								</a>
							</div>
							<div class="list-chi cate">
								<a href="#guu" class="link secList">
									<p class="big-title">CATEGORY</p>
									<p class="small-title">カテゴリで選ぶ</p>
								</a>
							</div>
							<div id="guu" class="secpx section2">
								<div class="list1">
									<div class="flex-list">
										<ul>
											<li><a href="/items_cat/item_mirror">再帰反射インク</a></li>
										</ul>
										<ul>
											<li><a href="/items_cat/item_paint">塗料</a></li>
										</ul>
										<ul>
											<li><a href="/items_cat/item_sticker">ステッカー</a></li>
										</ul>
										<ul>
											<li><a href="/items_cat/item_choke">チョーク</a></li>
										</ul>
										<ul>
											<li><a href="/items_cat/item_chikuko">蓄光インク</a></li>
										</ul>
										<ul>
											<li><a href="/items_cat/item_seat">シート</a></li>
										</ul>
										<ul>
											<li><a href="/items_cat/item_chain">ロープ・チェーン</a></li>
										</ul>
										<ul>
											<li><a href="/items_cat/item_spray">スプレー</a></li>
										</ul>
										<ul>
											<li><a href="/hikalus">マスク</a></li>
										</ul>
									</div>
								</div>
							</div>
							<div class="list-chi prod">
								<a href="#fuu" class="link secList">
									<p class="big-title">PRODUCT</p>
									<p class="small-title">製品名で選ぶ</p>
								</a>
	
							</div>
							<div id="fuu" class="secpx section2">
								<div class="list2">
									<div class="flex-list">
										<ul>
											<li><a href="/items_name/art"><span class="small-title">再帰性反射インク</span><span class="bottom-title__pro">アートブライトカラー</span></a></li>
											<li><a href="/items_name/brightcoat"><span class="small-title">再帰性反射塗料</span><span class="bottom-title__pro">ブライトコート</span></a></li>
											<li><a href="/items_name/ninja"><span class="small-title">再帰反射</span><span class="bottom-title__pro">NINJAINK®︎</span></a></li>
											<li><a href="/items_name/ninjasheet"><span class="small-title">再帰反射</span><span class="bottom-title__pro">NINJAシート</span></a></li>
										</ul>
										<ul>
											<li><a href="/items_name/printcutting"><span class="small-title">反射シート</span><span class="bottom-title__pro">マグネットステッカー</span></a></li>
											<li><a href="/items_name/rope"><span class="small-title">光るロープ</span><span class="bottom-title__pro">安全ロープ</span></a></li>
											<li><a href="/items_name/pikala"><span class="small-title">スプレー製品</span><span class="bottom-title__pro">ピカラ</span></a></li>
											<li><a href="/items_name/reflection"><span class="small-title">高輝度反射シート</span><span class="bottom-title__pro">反射シート</span></a></li>
										</ul>
										<ul>
											<li><a href="/items_name/chikukosticker"><span class="small-title">安全標識</span><span class="bottom-title__pro">蓄光安全ステッカー</span></a></li>
											<li><a href="/items_name/chikukoseat"><span class="small-title">蓄光テープ</span><span class="bottom-title__pro">ルミライン</span></a></li>
											<li><a href="/items_name/night"><span class="small-title">蓄光インク</span><span class="bottom-title__pro">ルミナイト</span></a></li>
											<li><a href="/items_name/chain"><span class="small-title">蓄光</span><span class="bottom-title__pro">蓄光アルファチェーン</span></a></li>
										</ul>
										<ul>
	
											<li><a href="/items_name/chikuko"><span class="small-title">蓄光</span><span class="bottom-title__pro">蓄光シート</span></a></li>
											<li><a href="/items_name/marker"><span class="small-title">光るチョーク</span><span class="bottom-title__pro">フラッシュマーカー</span></a></li>
											<li><a href="/items_name/keiko"><span class="small-title">蛍光塗料</span><span class="bottom-title__pro">蛍光塗料・蛍彩</span></a></li>
											<li><a href="/items_name/no1"><span class="small-title">消臭スプレー</span><span class="bottom-title__pro">ナンバーONE</span></a></li>
										</ul>
										<ul>
	
											<li><a href="/hikalus"><span class="small-title">NINHAINK®️</span><span class="bottom-title__pro">HIKALUS</span></a></li>
										</ul>
									</div>
								</div>
							</div>
							<div class="list-chi used">
								<a href="#ruu" class="link secList">
									<p class="big-title">USE</p>
									<p class="small-title">用途で選ぶ</p>
								</a>
							</div>
							<div id="ruu" class="secpx section2">
								<div class="list3">
									<div class="flex-list">
										<ul>
											<li><a href="/items_use/use_print">生地・木材への印刷</a></li>
											<li><a href="/items_use/ude_iron">鉄・アルミ・コンクリートへの塗装</a></li>
										</ul>
										<ul>
											<li><a href="/items_use/use_room">部屋・製品の消臭/抗菌</a></li>
											<li><a href="/items_use/use_paint">壁・地⾯への描画</a></li>
										</ul>
										<ul>
											<li><a href="/items_use/use_pra">紙・プラスチック製品への印刷/塗装</a></li>
											<li><a href="/items_use/use_contact">表示・標識</a></li>
										</ul>
										<ul>
											<li><a href="/items_use/use_diy">DIY⽤品</a></li>
											<li><a href="/hikalus">反射マスク</a></li>
										</ul>
									</div>
								</div>
							</div>
							<div class="list-chi orid">
								<a class="link" href="/printcutting">
									<p class="big-title">ORIGINAL</p>
									<p class="small-title">オリジナルステッカー</p>
								</a>
							</div>
						</div>
					</div>
					<div class="view_cart-area">
						<a href="https://komatsuprocess.shop-pro.jp/cart/#/basket" target="_blank">
							<img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/view_cart.svg" alt="">
						</a>
					</div>
					<div class="menu-area">
						<p>MENU</p>
						<span></span>
						<span></span>
					</div>
				</div>
				<div class="head-bottom">
					<ul>
						<li><a href="/archive_all">お知らせ</a></li>
						<li><a href="/strongpoint">小松プロセスの強み</a></li>
						<li><a href="/company">会社概要</a></li>
						<li class="product_hov"><a>製品情報</a>
							<span class="pull">
								<a href="/saiki" class="so">反射製品一覧</a>
								<a href="/chikukoink" class="so">蓄光商品一覧</a>
								<a href="/other" class="so">その他商品一覧</a>
							</span>
						</li>
						<li><a href="/recruit">採用情報</a></li>
						<li><a href="/contact">お問い合わせ</a></li>
						<li><a href="/faq">よくある質問</a></li>
					</ul>
				</div>
				<div class="slide-menu">
					<nav>
						<div class="menu-area">
						</div>
						<ul>
							<!-- 						<li><a href="/archive_all">NEWS<span>お知らせ</span></a></li> -->
							<li><a href="/strongpoint">STRONG POINT<span>小松プロセスの強み</span></a></li>
							<li><a href="/company">INFORMATION<span>会社情報</span></a></li>
							<li id="product_list2"><a>PRODUCT<span>製品情報</span><span class="arrow"></span></a></li>
							<ul style="display: none;" class="in-ul">
								<li><a href="/saiki">反射製品一覧</a></li>
								<li><a href="/chikukoink">蓄光製品一覧</a></li>
								<li><a href="/other">その他製品一覧</a></li>
							</ul>
							<li><a href="/recruit">RECRUIT<span>採用情報</span></a></li>
							<li><a href="/faq">FAQ<span>よくある質問</span></a></li>
						</ul>
						<a class="contact" href="/contact">
							<p class="top">CONTACT</p>
							<p class="bottom">お問い合わせ</p>
						</a>
						<div class="search_wrap"><?php get_search_form(); ?></div>
					</nav>
				</div>
			</div>
			<div class="sp-head">
				<a href="/">
					<h1 class="lg-area">
						<video src="<?php echo get_template_directory_uri(); ?>/assets/images/common/marks_2.mp4" loop autoplay muted playsinline alt="ひかりの魔法。小松プロセス"></video>
						<img class="logo" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/foot_lg.svg" alt="">
					</h1>
				</a>
			</div>
			<div class="fat-nav">
				<ul>
<!-- 					<li><a href="https://hikalus.shop-pro.jp/" target="_blank" rel="noopener">色と光を愉しむセレクトショップ</a></li> -->
					<li id="cat_aco">カテゴリで選ぶ<span class="arrow"></span></li>
					<ul style="display: none;" class="in-ul">
						<li><a href="/items_cat/item_mirror">再帰反射インク</a></li>
						<li><a href="/items_cat/item_paint">塗料</a></li>
						<li><a href="/items_cat/item_sticker">ステッカー</a></li>
						<li><a href="/items_cat/item_choke">チョーク</a></li>
						<li><a href="/items_cat/item_chikuko">蓄光インク</a></li>
						<li><a href="/items_cat/item_seat">シート</a></li>
						<li><a href="/items_cat/item_chain">ロープ・チェーン</a></li>
						<li><a href="/items_cat/item_spray">スプレー</a></li>
						<li><a href="/hikalus">マスク</a></li>
					</ul>
					<li id="cat_pro">製品名で選ぶ<span class="arrow"></span></li>
					<ul style="display: none;" class="in-ul">
						<li><a href="/items_name/art">アートブライトカラー</a></li>
						<li><a href="/items_name/brightcoat">ブライトコート</a></li>
						<li><a href="/items_name/ninja">NINJAINK®︎</a></li>
						<li><a href="/items_name/ninjasheet">NINJAシート</a></li>
						<li><a href="/items_name/chikuko">蓄光シート</a></li>
						<li><a href="/items_name/no1">ナンバーONE</a></li>
						<li><a href="/items_name/pikala">ピカラ</a></li>
						<li><a href="/items_name/reflection">反射シート</a></li>
						<li><a href="/items_name/keiko">蛍光塗料・蛍彩</a></li>
						<li><a href="/items_name/chikukoseat">ルミライン</a></li>
						<li><a href="/items_name/night">ルミナイト</a></li>
						<li><a href="/items_name/printcutting">マグネットステッカー</a></li>
						<li><a href="/items_name/rope">安全ロープ</a></li>
						<li><a href="/items_name/chain">蓄光アルファチェーン</a></li>
						<li><a href="/items_name/chikukosticker">蓄光安全ステッカー</a></li>
						<li><a href="/items_name/marker">フラッシュマーカー</a></li>
						<li><a href="/hikalus">HIKALUS</a></li>
					</ul>
					<li id="cat_use">用途で選ぶ<span class="arrow"></span></li>
					<ul style="display: none;" class="in-ul">
						<li><a href="/items_use/use_print">生地・木材への印刷</a></li>
						<li><a href="/items_use/ude_iron">鉄・アルミ・コンクリートへの塗装</a></li>
						<li><a href="/items_use/use_room">部屋・製品の消臭/抗菌</a></li>
						<li><a href="/items_use/use_paint">壁・地⾯への描画</a></li>
						<li><a href="/items_use/use_pra">紙・プラスチック製品への印刷</a></li>
						<li><a href="/items_use/use_contact">表示・標識</a></li>
						<li><a href="/items_use/use_diy">DIY⽤品</a></li>
						<li><a href="/hikalus">反射マスク</a></li>
					</ul>
					<li><a href="/printcutting">オリジナルステッカー</a></li>
					<li><a href="/archive_all">お知らせ</a></li>
					<li><a href="/strongpoint">小松プロセスの強み</a></li>
					<li><a href="/company">会社情報</a></li>
					<li id="product_list">製品情報<span class="arrow"></span></li>
					<ul style="display: none;" class="in-ul">
						<li><a href="/saiki">反射製品一覧</a></li>
						<li><a href="/chikukoink">蓄光製品一覧</a></li>
						<li><a href="/other">その他製品一覧</a></li>
					</ul>
					<li><a href="/faq">よくある質問</a></li>
				</ul>
				<div class="view_cart-area">
					<a href="https://komatsuprocess.shop-pro.jp/cart/#/basket" target="_blank"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/view_cart.svg" alt=""></a>
					<a href="/contact" class="fat-con">お問い合わせ</a>
				</div>
			</div>
		</header>
		<main class="maincontent">

		<!--
	<script>
		$('.page-top__bg-item').delay(2000).queue(function(next) {
    $(this).addClass('active');
    next();
});
	</script>
-->
	<?php endif; ?>