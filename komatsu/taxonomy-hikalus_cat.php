<?php get_header(); ?>
	
<div class="hikalusnews_detail">
    <div class="">
        <h2 class="fade-in-item"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img_news/title_news.svg" alt="NEWS お知らせ"　width="600" height="152"></h2>
    </div>
    <ul class="categorybar">
	    <li><a href="/hikalusnews/">ALL</a></li>
	    <li><a href="/hikalus_news/hikalus_cat/news/">NEWS</a></li>
	    <li><a href="/hikalus_news/hikalus_cat/information/">INFORMATION</a></li>
    </ul>
    <div class="newswrap">
		<?php
		$paged = get_query_var('paged') ? get_query_var('paged') : 1;
		$args = array(
			'posts_per_page' => 10, // 表示する投稿数
			'post_type' => 'hikalus_news', // 取得する投稿タイプのスラッグ
			'paged' => $paged,
			'taxonomy' => 'hikalus_cat',
			'term' => $term,           //タームのスラッグ
		);
		$the_query = new WP_Query($args);
		if ($the_query->have_posts()) : while ($the_query->have_posts()) : $the_query->the_post(); ?>
	    <a href="<?php the_permalink(); ?>" class="news_archive_block">
		    <span class="leftimgwrap" style="background: url(<?php if(has_post_thumbnail()){
						$image_id = get_post_thumbnail_id ();
						$image_url = wp_get_attachment_image_src ($image_id, true);
						echo $image_url[0];}else{echo 'https://komatsuprocess.co.jp/wp/wp-content/themes/komatsu/assets-hikalus/img_news/thumb.jpg';} ?>);background-size: cover;background-position: center center;"></span>
		    <div class="rightblock">
			    <p class="right_sub"><?php $terms = get_the_terms( $post->ID, 'hikalus_cat'); if($terms){foreach ( $terms as $term ){echo mb_strtoupper(preg_replace( '/-/' , ' ' , $term->slug ));}} ?>　<?php the_time('Y.n.j'); ?></p>
			    <p class="right_title"><?php if(mb_strlen($post->post_title, 'UTF-8')>38){
				$title= mb_substr($post->post_title, 0, 38, 'UTF-8');
				echo $title.'…';}else{echo $post->post_title;} ?></p>
		    </div>
	    </a>
	    <?php endwhile;endif; ?>
    </div>
	<div class="paging" style="display: none;">            
	<?php //ページリスト表示処理
	global $wp_rewrite;
	$paginate_base = get_pagenum_link(1);
	if(strpos($paginate_base, '?') || ! $wp_rewrite->using_permalinks()){
	    $paginate_format = '';
	    $paginate_base = add_query_arg('paged','%#%');
	}else{
	    $paginate_format = (substr($paginate_base,-1,1) == '/' ? '' : '/') .
	    user_trailingslashit('page/%#%/','paged');
	    $paginate_base .= '%_%';
	}
	echo paginate_links(array(
	    'base' => $paginate_base,
	    'format' => $paginate_format,
	    'total' => $the_query->max_num_pages,
	    'mid_size' => 1,
	    'current' => ($paged ? $paged : 1),
	    'prev_text' => '< 前へ',
	    'next_text' => '<div class="c-blog-content__btn" style="cursor: pointer;"><a class="c-blog-content__btn__linkto">MORE</a></div>',
	)); ?>
	<!--
	<div class="c-blog-content__btn">
		<a class="c-blog-content__btn__linkto">MORE</a>
	</div>
	-->
	</div>
</div>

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
<script src="https://unpkg.com/infinite-scroll@3/dist/infinite-scroll.pkgd.min.js"></script>
<script>
var elem = document.querySelector('.newswrap');
var infScroll = new InfiniteScroll( elem, { // 記事を挿入していく要素を指定
    append: '.news_archive_block', // 各記事の要素
    path: '.paging a.next', 
    hideNav: '.page-numbers',
    button: '.c-blog-content__btn', // 記事を読み込むトリガーとなる要素を指定
    scrollThreshold: true, // スクロールで読み込む：falseで機能停止（デフォルトはtrue）
    status: '.page-load-status', // ステータス部分の要素を指定
    history: 'false' // falseで履歴に残さない
});


</script>
