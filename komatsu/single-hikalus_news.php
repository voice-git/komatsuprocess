<?php get_header(); ?>
	
<div class="hikalusnews_detail">
    <div class="js-fade-in fade-in-opacity">
        <h2 class="fade-in-item"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img_news/title_news.svg" alt="NEWS お知らせ"　width="600" height="152"></h2>
    </div>
    <div class="news_content">
	    <?php if (have_posts()) :while ( have_posts() ) : the_post(); ?>
	    <div class="news_title_wrap">
		    <p class="news_title"><?php the_title(); ?></p>
		    <p class="news_title_sub"><?php $terms = get_the_terms( $post->ID, 'hikalus_cat'); if($terms){foreach ( $terms as $term ){echo mb_strtoupper(preg_replace( '/-/' , ' ' , $term->slug ));}} ?>　POSTED：<?php the_time('Y.n.j'); ?></p>
	    </div>
	    <div class="news_content_wrap">
		    <?php the_content(); ?>
	    </div>
	    <?php endwhile;endif; ?>
    </div>
</div>

<a href="/hikalusnews/" class="indexlink"><span>INDEX</span></a>

<a href="#" class="totop"><span>トップへ戻る</span></a>

<nav class="g-nav-fix show">
    <div class="g-nav-fix-top js-cancel">
        <div class="hamburger-menu">
            <div class="hamburger-menu-line line-top"></div>
            <div class="hamburger-menu-line line-middle"></div>
            <div class="hamburger-menu-line line-bottom"></div>
        </div>
        <a href="/hikalus/" class="g-nav-fix-top__logo">
            <img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/logo_fix_nav.svg">
        </a>
        <div class="g-nav-fix-top__sns">
            <a  href="https://www.instagram.com/the_photogenic_mask/" target="_blank" class="g-nav-fix-top__sns_i"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/icon_i.svg"></a>
            <a href="https://www.facebook.com/pages/category/Commercial---Industrial/%E5%B0%8F%E6%9D%BE%E3%83%97%E3%83%AD%E3%82%BB%E3%82%B9-302912207063423/" target="_blank" class="g-nav-fix-top__sns_f"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/icon_f.svg"></a>
        </div>
    </div>
    <div class="g-nav-fix__content js-cancel">
        <div class="g-nav-fix__content-wp js-cancel">
            <dl>
                <dt><a href="/hikalus/#Top">TOP</a></dt>
                <dd>トップ</dd>
            </dl>
            <dl>
                <dt><a href="/hikalus/#MainText">WHAT IS HIKALUS</a></dt>
                <dd>HIKALUSとは？</dd>
            </dl>
            <dl>
                <dt><a href="/hikalus/#Point">POINT</a></dt>
                <dd>HIKALUSのヒミツ</dd>
            </dl>
            <dl>
                <dt><a href="/hikalus/#HowTo">HOW TO USE</a></dt>
                <dd>HIKALUSの楽しみ方</dd>
            </dl>
            <dl>
                <dt><a href="/hikalus/#LineUp">LINE UP</a></dt>
                <dd>デザイン ラインナップ</dd>
            </dl>
            <dl>
                <dt><a href="/hikalus/#Gallery">GALLERY</a></dt>
                <dd>笑顔をみんなにシェアしよう！</dd>
            </dl>
<!--
            <dl>
                <dt><a href="#News">NEWS</a></dt>
                <dd>お知らせ</dd>
            </dl>
-->
            <dl>
                <dt><a href="/hikalus/#Faq">FAQ</a></dt>
                <dd>よくあるご質問</dd>
            </dl>
            <div class="ec_button">
                <a href="/"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/ec_button.jpg"></a>
            </div>
        </div>
    </div>
    <label class="g-nav-fix__overlay"></label>
</nav>

<div class="rainbow-back"></div>
	
<?php get_footer(); ?>
