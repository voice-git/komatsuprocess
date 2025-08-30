<?php get_header(); ?>





    <div class="page-top-news">
        <h3>
        <?php
		$paged = get_query_var('paged') ? get_query_var('paged') : 1;
		$args = array(
			'posts_per_page' => 1, // 表示する投稿数
			'post_type' => 'hikalus_news', // 取得する投稿タイプのスラッグ
			'paged' => $paged,
		);
		$the_query = new WP_Query($args);
		if ($the_query->have_posts()) : while ($the_query->have_posts()) : $the_query->the_post(); ?>
            <span class="page-top-news__title">NEWS</span>
            <span class="page-top-news__date"><?php the_time('Y.n.j'); ?></span><br class="sp">
            <a href="<?php the_permalink(); ?>"><span class="page-top-news__contents"><?php if(mb_strlen($post->post_title, 'UTF-8')>38){
				$title= mb_substr($post->post_title, 0, 38, 'UTF-8');
				echo $title.'…';}else{echo $post->post_title;} ?></span></a>
        </h3>
        
        <div class="page-top-news__mover l-none">
            <a href="<?php the_permalink(); ?>">MORE</a>
        </div>
		<?php endwhile;endif; ?>
    </div>



    <main>
        <section class="main-text shadow-content" id="MainText">
            <div class="shadow-content__group js-fade-in">
                <div class="shadow-content__load main-text__title">
                    <h2 class="shadow-item">光に反応するマスク。</h2>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text__content">
                    <p class="shadow-item">一見すると、ベーシックな白いマスク。</p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text__content">
                    <p class="shadow-item">でも、スマートフォンのカメラを<span class="pc-in">フラッシュさせて撮影すると、</span></p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text__content sp">
                    <p class="shadow-item">フラッシュさせて撮影すると、</p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text__content">
                    <p class="shadow-item">カラフルなグラフィックが現れる。</p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text__content">
                    <p class="shadow-item">これぞ、サプライズ・マスク。<span class="pc-in">あるいは、フォトジェニック・マスク。</span></p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text__content sp">
                    <p class="shadow-item">あるいは、フォトジェニック・マスク。</p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text__content">
                    <p class="shadow-item">光に反応するマスク・HIKALUSが</p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text__content">
                    <p class="shadow-item">マスクの不可欠なニューノーマル時代を<span class="pc-in">もっと楽しくします。</span></p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text__content sp">
                    <p class="shadow-item">もっと楽しくします。</p>
                    <span class="shadow-content__load__mask"></span>
                </div>
            </div>

            <div class="main-text-sub shadow-content__group js-fade-in">
                <div class="shadow-content__load main-text-sub__title">
                    <h3 class="shadow-item">A MASK THAT REACTS TO LIGHT.</h3>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text-sub__content">
                    <p class="shadow-item">It Looks Just Like A Basic White Mask.<span class="pc-in"> But Colorful Graphics Show Up When You Shoot With Flash.</span></p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text-sub__content sp">
                    <p class="shadow-item"> But Colorful Graphics Show Up</p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text-sub__content sp">
                    <p class="shadow-item">When You Shoot With Flash.</p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text-sub__content">
                    <p class="shadow-item">This is a surprise mask. Or a photogenic mask.<span class="pc-in"> HIKALUS make the new normal era more enjoyable.</span></p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text-sub__content sp">
                    <p class="shadow-item">HIKALUS make the new normal era</p>
                    <span class="shadow-content__load__mask"></span>
                </div>
                <div class="shadow-content__load main-text-sub__content sp">
                    <p class="shadow-item">More enjoyable.</p>
                    <span class="shadow-content__load__mask"></span>
                </div>
            </div>
        </section >

        <div class="center-line js-fade-in"></div>

        <section class="point point1" id="Point">
            <div class="js-fade-in fade-in-opacity">
                <h2 class="fade-in-item"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/title_point1.svg" alt="POINT01 HIKALUSのヒミツ"></h2>
            </div>

            <div class="page-sub-title fade-in-out-content js-fade-in page-sub-title_ninjaink pc">
                <h3 class="fade-in-out-item">NINJAINK</h3>
            </div>

            <div class="point__main">
                <div class="point__main-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/pint_img1.png" alt="光に反応するNINJAINK">
                </div>
				<div class="page-sub-title fade-in-out-content js-fade-in page-sub-title_ninjaink sp">
	                <h3 class="fade-in-out-item">NINJAINK</h3>
	            </div>
                <div class="point__main-text shadow-content">
                    <h3>POINT 01</h3>
                    <div class="shadow-content__group js-fade-in">
                        <div class="shadow-content__load point__main-text__title1">
                            <p class="shadow-item">HIKALUSの浮き出る模様のヒミツは、</p>
                            <span class="shadow-content__load__mask"></span>
                        </div>
                        <div class="shadow-content__load point__main-text__title2">
                            <p class="shadow-item point-read">光に反応するNINJAINK®</p>
                            <span class="shadow-content__load__mask"></span>
                        </div>
                        <div class="point__main-text-sub">
                            <div class="shadow-content__load">
                                <p class="shadow-item">NINJAINK®とは、何も無いように見える<span class="pc-in">ところに光を</span></p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load">
                                <p class="shadow-item"><span class="sp-in">ところに光を</span>当てるとカラフルに反射す<span class="pc-in">る不思議なプリントインク</span></p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load">
                                <p class="shadow-item"><span class="sp-in">る不思議なプリントインク</span>です。</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load">
                                <p class="shadow-item">光に反射するNINJAINK®はスマートフォ<span class="pc-in">ン･カメラのフ</span></p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load">
                                <p class="shadow-item"><span class="sp-in">ン･カメラのフ</span>ラッシュで見えないグラ<span class="pc-in">フィックを撮影する事ができ</span></p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load">
                                <p class="shadow-item"><span class="sp-in">フィックを撮影する事ができ</span>ます｡アプ<span class="pc-in">リ不要で次世代広告コンテンツとして驚きを</span></p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load">
                                <p class="shadow-item"><span class="sp-in">リ不要で次世代広告コンテンツとして驚</span><span class="pc-in">提供します。</span></p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load">
                                <p class="shadow-item"><span class="sp-in">きを提供します。</span></p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                        </div>
                    </div>
                    <div class="point__main-text-button">
                        <a href="https://komatsuprocess.co.jp/ninja/" class="btn-01">NINJAINK®について詳しくはコチラ</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="point point2">
            <div class="point__main">
                <div class="point__main-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/pint_img2.png" alt="HIKALUSの最大のヒミツは、通常は白いところ。">
                </div>
                <div class="page-sub-title fade-in-out-content js-fade-in none m-show">
                    <h3 class="fade-in-out-item">SURPRISE</h3>
                </div>
                <div class="point__main-text shadow-content">
                    <h3>POINT 02</h3>
                    <div class="shadow-content__group js-fade-in">
                        <div class="shadow-content__load point__main-text__title1">
                            <p class="shadow-item">HIKALUSの最大のヒミツは、</p>
                            <span class="shadow-content__load__mask"></span>
                        </div>
                        <div class="shadow-content__load point__main-text__title2">
                            <p class="shadow-item point-read">“通常は白い”ところ。</p>
                            <span class="shadow-content__load__mask"></span>
                        </div>
                        <div class="point__main-text-sub">
                            <div class="shadow-content__load">
                                <p class="shadow-item">つまり撮影しない通常時は、<span class="sp-in">従来のマスク</span></p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load">
                                <p class="shadow-item"><span class="pc-in">従来のマスク</span>と全く変わらない真っ白なマスク！<span class="sp-in">普段使</span></p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load">
                                <p class="shadow-item"><span class="pc-in">普段使</span>いにも適して、楽しみたい瞬間だけ自分も<span class="pc-in">マス</span></p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load">
                                <p class="shadow-item"><span class="sp-in">マス</span>クも切り替われる、このサプライズ感<span class="pc-in">こそがHIKALUS</span></p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load">
                                <p class="shadow-item"><span class="sp-in">こそがHIKALUS</span>の最大の魅力なのです。<span class="pc-in">いつでもどこでも、老若男女</span></p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load">
                                <p class="shadow-item"><span class="sp-in">いつでもどこでも、老若男女</span>問わず楽しめ<span class="pc-in">る魔法のマスク、それが、HIKALUSです。</span></p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load sp">
                                <p class="shadow-item"><span class="sp-in">る魔法のマスク、それが、HIKALUSです。</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="page-sub-title fade-in-out-content js-fade-in m-none">
                <h3 class="fade-in-out-item">SURPRISE</h3>
            </div>
        </section>

<!--
        <section class="movie" id="Movie">
            <div class="movie__square"></div>
            <div class="movie__title">
                <h3><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/movie_title.svg" alt="Movie"></h3>
            </div>
            <div class="movie__play">
                <img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/movie_play.svg" alt="Movie Play">
            </div>
        </section>
-->

        <div class="center-line js-fade-in"></div>

        <section class="line-up" id="LineUp">
            <div class="js-fade-in fade-in-opacity">
                <h2 class="fade-in-item"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/title_line_up.svg" alt="Line Up デザインラインナップ"></h2>
            </div>
            <div class="line-up-content line-up1">
                <div class="line-up-content__img">
                    <div class="js-fade-in fade-in-content">
                        <img class="fade-in-item" src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/hikalus1.png" alt="HANABI TYPE A">
                    </div>
                </div>
                <div id="newmask" class="line-up-content__text">
                    <h3>HANABI TYPE A</h3>
                    <p class="line-up-content__text__sub">HIKALUS はなび TYPE A</p>
                    <p class="line-up-content__text__price mgb0"><del>￥2,420</del></p>
                    <p class="line-up-content__text__price mgb10 marker"><span style="font-size: 16px;margin-left: 5px;">キャンペーン価格</span>￥1,100<span style="font-size: 16px;margin-left: 5px;">/枚</span><span style="font-size: 16px;margin-left: 5px;">[税込]</span></p>
                    <p class="line-up-content__text__price marker">2枚セット <span style="font-size: 16px;margin-left: 5px;">キャンペーン価格</span>￥1,760<span style="font-size: 16px;margin-left: 5px;">[税込]</span></p>
                    <p class="line-up-content__text__info">
                    人気の立体型に「無病息災」「運気上昇」「疫病退散」の
                    意味のこもった柄を入れました。華やかな印象のTYPE A。</p>
                    <table>
                    	<tbody>
                    		<tr>
                    			<th>サイズ</th>
                    			<td>レギュラー（縦13.5cm、横10.5cm）</td>
                    		</tr>
                    		<tr>
                    			<th>素材</th>
                    			<td>表地：ポリエステル　裏地：ポリエステル<br>ゴム紐：ポリエステル、ポリウレタン</td>
                    		</tr>
                    	</tbody>
                    </table>
                    

                    <div class="add-cart">
                        <script type='text/javascript' src='https://komatsuprocess.shop-pro.jp/?mode=cartjs&pid=159400880&style=normal_gray&name=n&img=n&expl=n&stock=n&price=n&optview=n&inq=n&sk=n' charset='euc-jp'></script>
                    </div>
                    
<!--
                    <div class="add-cart">
                    	<p class="black-btn">在庫なし</p>
                    </div>
-->
<!--                     <p class="add-attention">※次回の入荷は2021年1月を予定しております。</p> -->
<!--
					<div class="add-cart">
                        <a href="#" class="add-cart-btn">カートに追加する</a>
                    </div>
                    -->
                </div>

            </div>

            <div class="line-up-content line-up2">
                <div class="line-up-content__img">
                    <div class="js-fade-in fade-in-content-right">
                        <img class="fade-in-item" src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/hikalus2.png" alt="HANABI TYPE B">
                    </div>
                </div>
                <div class="line-up-content__text">
                    <h3>HANABI TYPE B</h3>
                    <p class="line-up-content__text__sub">HIKALUS はなび TYPE B</p>
                    <p class="line-up-content__text__price mgb0"><del>￥2,420</del></p>
                    <p class="line-up-content__text__price mgb10 marker"><span style="font-size: 16px;margin-left: 5px;">キャンペーン価格</span>￥1,100<span style="font-size: 16px;margin-left: 5px;">/枚</span><span style="font-size: 16px;margin-left: 5px;">[税込]</span></p>
                    <p class="line-up-content__text__price marker">2枚セット <span style="font-size: 16px;margin-left: 5px;">キャンペーン価格</span>￥1,760<span style="font-size: 16px;margin-left: 5px;">[税込]</span></p>
                    <p class="line-up-content__text__info">
                        人気の立体型に「無病息災」「運気上昇」「疫病退散」の
                        意味のこもった柄を入れました。落ち着いた印象のTYPE B。</p>
                    <table>
                    	<tbody>
                    		<tr>
                    			<th>サイズ</th>
                    			<td>レギュラー（縦13.5cm、横10.5cm）</td>
                    		</tr>
                    		<tr>
                    			<th>素材</th>
                    			<td>表地：ポリエステル　裏地：ポリエステル<br>ゴム紐：ポリエステル、ポリウレタン</td>
                    		</tr>
                    	</tbody>
                    </table>
                    <div class="add-cart">
                        <script type='text/javascript' src='https://komatsuprocess.shop-pro.jp/?mode=cartjs&pid=159401093&style=normal_gray&name=n&img=n&expl=n&stock=n&price=n&optview=n&inq=n&sk=n' charset='euc-jp'></script>
                    </div>
                    
<!--
                    <div class="add-cart">
                    	<p class="black-btn">在庫なし</p>
                    </div>
                    <p class="add-attention">※次回の入荷は2021年1月を予定しております。</p>
-->
                </div>

            </div>

            <div class="line-up-content line-up1">
                <div class="line-up-content__img">
                    <div class="js-fade-in fade-in-content">
                        <img class="fade-in-item" src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/hikalus3.png" alt="STAINED GLASS BLUE">
                    </div>
                </div>
                <div class="line-up-content__text">
                    <h3>STAINED GLASS RED</h3>
                    <p class="line-up-content__text__sub">ステンドグラス レッド</p>
                    <p class="line-up-content__text__price mgb0"><del>￥2,420</del></p>
                    <p class="line-up-content__text__price mgb10 marker"><span style="font-size: 16px;margin-left: 5px;">キャンペーン価格</span>￥1,100<span style="font-size: 16px;margin-left: 5px;">/枚</span><span style="font-size: 16px;margin-left: 5px;">[税込]</span></p>
                    <p class="line-up-content__text__price marker">2枚セット <span style="font-size: 16px;margin-left: 5px;">キャンペーン価格</span>￥1,760<span style="font-size: 16px;margin-left: 5px;">[税込]</span></p>
                    <p class="line-up-content__text__info">
                        スタンダードなデザインで、老若男女から人気のオリジナルマスク。
                        ピンクがアクセントとなって、かわいらしい印象に。</p>
                    <table>
                    	<tbody>
                    		<tr>
                    			<th>サイズ</th>
                    			<td>レギュラー（縦13.5cm、横10.5cm）</td>
                    		</tr>
                    		<tr>
                    			<th>素材</th>
                    			<td>表地：ポリエステル　裏地：ポリエステル、キュブラ、ポリウレタン<br>ゴム紐：ポリエステル、ポリウレタン</td>
                    		</tr>
                    	</tbody>
                    </table>
<!--
                    <div class="add-cart">
                    	<p class="black-btn">近日発売予定</p>
                    </div>
-->
                    <div class="add-cart">
	                    <script type='text/javascript' src='https://komatsuprocess.shop-pro.jp/?mode=cartjs&pid=155893933&style=normal_gray&name=n&img=n&expl=n&stock=n&price=n&optview=n&inq=n&sk=n' charset='euc-jp'></script>
                    </div>
                </div>

            </div>

            <div class="line-up-content line-up2">
                <div class="line-up-content__img">
                    <div class="js-fade-in fade-in-content-right">
                        <img class="fade-in-item" src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/hikalus4.png" alt="STAINED GLASS LIGHT GREEN">
                    </div>
                </div>
                <div class="line-up-content__text">
                    <h3>STAINED GLASS LIGHT GREEN</h3>
                    <p class="line-up-content__text__sub">ステンドグラス  ライトグリーン</p>
                    <p class="line-up-content__text__price mgb0"><del>￥2,420</del></p>
                    <p class="line-up-content__text__price mgb10 marker"><span style="font-size: 16px;margin-left: 5px;">キャンペーン価格</span>￥1,100<span style="font-size: 16px;margin-left: 5px;">/枚</span><span style="font-size: 16px;margin-left: 5px;">[税込]</span></p>
                    <p class="line-up-content__text__price marker">2枚セット <span style="font-size: 16px;margin-left: 5px;">キャンペーン価格</span>￥1,760<span style="font-size: 16px;margin-left: 5px;">[税込]</span></p>
                    <p class="line-up-content__text__info">
                        スタンダードなデザインで、老若男女から人気のオリジナルマスク。
                        同系色でお洒落にまとまっているので、つけやすさ◎</p>
                    <table>
                    	<tbody>
                    		<tr>
                    			<th>サイズ</th>
                    			<td>レギュラー（縦13.5cm、横10.5cm）</td>
                    		</tr>
                    		<tr>
                    			<th>素材</th>
                    			<td>表地：ポリエステル　裏地：ポリエステル、キュブラ、ポリウレタン<br>ゴム紐：ポリエステル、ポリウレタン</td>
                    		</tr>
                    	</tbody>
                    </table>
<!--
                    <div class="add-cart">
                    <p class="black-btn">近日発売予定</p>
                    </div>
-->

                    <div class="add-cart">
                        <script type='text/javascript' src='https://komatsuprocess.shop-pro.jp/?mode=cartjs&pid=155893937&style=normal_gray&name=n&img=n&expl=n&stock=n&price=n&optview=n&inq=n&sk=n' charset='euc-jp'></script>
                    </div>
                </div>
            </div>

            <div class="line-up-content line-up1">
                <div class="line-up-content__img">
                    <div class="js-fade-in fade-in-content">
                        <img class="fade-in-item" src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/hikalus5.png" alt="POLKA DOTS BLUE">
                    </div>
                </div>
                <div class="line-up-content__text">
                    <h3>POLKA DOTS BLUE</h3>
                    <p class="line-up-content__text__sub">水玉 ブルー</p>
                    <p class="line-up-content__text__price mgb0"><del>￥2,420</del></p>
                    <p class="line-up-content__text__price mgb10 marker"><span style="font-size: 16px;margin-left: 5px;">キャンペーン価格</span>￥1,100<span style="font-size: 16px;margin-left: 5px;">/枚</span><span style="font-size: 16px;margin-left: 5px;">[税込]</span></p>
                    <p class="line-up-content__text__price marker">2枚セット <span style="font-size: 16px;margin-left: 5px;">キャンペーン価格</span>￥1,760<span style="font-size: 16px;margin-left: 5px;">[税込]</span></p>
                    <p class="line-up-content__text__info">
                        かわいらしいドット模様のあしらいのオリジナルマスク。
                        色の配色のバランスが抜群で人気のあるデザインです。</p>
                    <table>
                    	<tbody>
                    		<tr>
                    			<th>サイズ</th>
                    			<td>レギュラー（耳紐サイドアジャスター付き　縦12cm、横16cm ※装着時の大きさとして）</td>
                    		</tr>
                    		<tr>
                    			<th>素材</th>
                    			<td>表地：ポリエステル　裏地：ポリエステル、キュブラ、ポリウレタン<br>ゴム紐：ポリエステル、ポリウレタン</td>
                    		</tr>
                    	</tbody>
                    </table>
<!--
                    <div class="add-cart">
                    	<p class="black-btn">近日発売予定</p>
                    </div>
-->
                    <div class="add-cart">
                        <script type='text/javascript' src='https://komatsuprocess.shop-pro.jp/?mode=cartjs&pid=155893942&style=normal_gray&name=n&img=n&expl=n&stock=n&price=n&optview=n&inq=n&sk=n' charset='euc-jp'></script>
                    </div>
                </div>

            </div>

            <div class="line-up-content line-up2">
                <div class="line-up-content__img">
                    <div class="js-fade-in fade-in-content-right">
                        <img class="fade-in-item" src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/hikalus6.png" alt="POLKA DOTS LIGHT GREEN">
                    </div>
                </div>
                <div class="line-up-content__text">
                    <h3>POLKA DOTS LIGHT GREEN</h3>
                    <p class="line-up-content__text__sub">水玉 ライトグリーン</p>
                    <p class="line-up-content__text__price mgb0"><del>￥2,420</del></p>
                    <p class="line-up-content__text__price mgb10 marker"><span style="font-size: 16px;margin-left: 5px;">キャンペーン価格</span>￥1,100<span style="font-size: 16px;margin-left: 5px;">/枚</span><span style="font-size: 16px;margin-left: 5px;">[税込]</span></p>
                    <p class="line-up-content__text__price marker">2枚セット <span style="font-size: 16px;margin-left: 5px;">キャンペーン価格</span>￥1,760<span style="font-size: 16px;margin-left: 5px;">[税込]</span></p>
                    <p class="line-up-content__text__info">
                        かわいらしいドット模様のあしらいのオリジナルマスク。
                        プリーツ型になっており、耳ひもサイドアジャスター付。</p>
                    <table>
                    	<tbody>
                    		<tr>
                    			<th>サイズ</th>
                    			<td>レギュラー（耳紐サイドアジャスター付き　縦12cm、横16cm ※装着時の大きさとして）</td>
                    		</tr>
                    		<tr>
                    			<th>素材</th>
                    			<td>表地：ポリエステル　裏地：ポリエステル、キュブラ、ポリウレタン<br>ゴム紐：ポリエステル、ポリウレタン</td>
                    		</tr>
                    	</tbody>
                    </table>
<!--
                    <div class="add-cart">
                    <p class="black-btn">近日発売予定</p>
                    </div>
-->

                    <div class="add-cart">
                        <script type='text/javascript' src='https://komatsuprocess.shop-pro.jp/?mode=cartjs&pid=155893943&style=normal_gray&name=n&img=n&expl=n&stock=n&price=n&optview=n&inq=n&sk=n' charset='euc-jp'></script>
                    </div>
                </div>
            </div>
        </section>

        <div class="center-line js-fade-in"></div>

        <section class="faq" id="Faq">
            <div class="js-fade-in fade-in-opacity">
                <h2 class="fade-in-item"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/title_faq.svg" alt="FAQ"></h2>
            </div>
            <div class="faq__main js-faq">
                <dl>
                    <dt>使用するにあたっての注意事項はなんですか？</dt>
                    <dd>A.・肌に異常がある場合、肌に合わない場合は使用を中止してください。<br>・臭いで気分が悪くなった場合は使用を中止してください。<br>・乳幼児の手の届かないところに保管してください。<br>・火気の近くでは使用・保管しないでください。</dd>
                </dl>
                <dl>
                    <dt>抗菌・防臭効果はありますか？</dt>
                    <dd>A. 本品は、抗菌および防臭効果はありません。</dd>
                </dl>
                <dl>
                    <dt>フィルター機能はありますか？</dt>
                    <dd>A.本品は、有毒なガスや粉塵を防御するものではありません。</dd>
                </dl>
                <dl>
                    <dt>洗濯は可能ですか？</dt>
                    <dd>A.手洗い洗濯可能です。洗濯後は十分にすすぎ、形を整えてから直射日光を避け風通しの良い日陰干しをお勧め致します。漂白剤、タンプラー乾燥機は使用しないでください。</dd>
                </dl>
                <dl>
                    <dt>アイロンがけは可能ですか？</dt>
                    <dd>A.可能です。あて布をかけ、低温以下で御使用ください。</dd>
                </dl>
                <dl>
                    <dt>なぜ光るのですか？</dt>
                    <dd>A.HIKALUSは弊社独自の再帰性反射インクであるNINJAINKを用いて印刷しており、マスク表面に光を反射させる機能を付与しています。<br>
※再帰性反射とは、届いた光を光源方向にまっすぐ返す特徴をいいます。</dd>
                </dl>
                <dl>
                    <dt>ラッピングサービスはありますか？</dt>
                    <dd>A.申し訳ありませんが、弊社ではラッピングサービスは実施しておりません。</dd>
                </dl>
                <dl>
                    <dt>立体型マスク（はなび、ステンドグラス柄）の詳しいサイズを教えてください。</dt>
                    <dd>A.縦13.5cm、横10.5cmです。<br><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/masksize.jpg" width="460" height="360" alt="縦13.5cm、横10.5cm"></dd>
                </dl>
            </div>
        </section>

        <div class="center-line js-fade-in"></div>

        <section class="how-to" id="HowTo">
            <div class="js-fade-in fade-in-opacity">
                <h2 class="fade-in-item"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/title_howto.svg" alt="HOW TO USE HIKALUSの楽しみ方"></h2>
            </div>
            <div class="how-to-content how-to1 pc">
                <div class="how-to-content__img">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/iPhone1.png" alt="HIKALUS の使い方1">
                </div>
                <div class="how-to-content__wp">
                    <div class="how-to-content__text shadow-content">
                        <div class="shadow-content__group js-fade-in">
                            <div class="shadow-content__load how-to__main-text__title1">
                                <p class="shadow-item">ENJOY HIKALUS 01</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load how-to__main-text__title2">
                                <p class="shadow-item">記念撮影時に！</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="how-to__main-text-sub">
                                <div class="shadow-content__load">
                                    <p class="shadow-item">友人や家族、恋人など記念撮影のとき、</p>
                                    <span class="shadow-content__load__mask"></span>
                                </div>
                                <div class="shadow-content__load">
                                    <p class="shadow-item">マスクをしながらでも映えること間違いなし！</p>
                                    <span class="shadow-content__load__mask"></span>
                                </div>
                                <div class="shadow-content__load">
                                    <p class="shadow-item">楽しみ方は世界共通です。</p>
                                    <span class="shadow-content__load__mask"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="how-to-content how-to1 sp">
                <div class="how-to-content__img">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/iPhone1.png" alt="HIKALUS の使い方1">
                </div>
                <div class="how-to-content__wp">
                    <div class="how-to-content__text shadow-content">
                        <div class="shadow-content__group js-fade-in">
                            <div class="shadow-content__load how-to__main-text__title1">
                                <p class="shadow-item">ENJOY HIKALUS 01</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load how-to__main-text__title2">
                                <p class="shadow-item">記念撮影時に！</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="how-to__main-text-sub">
                                <div class="shadow-content__load">
                                    <p class="shadow-item">友人や家族、恋人など記念撮影のとき、マスクをしながらでも映えること間違いなし！楽しみ方は世界共通です。</p>
                                    <span class="shadow-content__load__mask"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="page-sub-title fade-in-out-content js-fade-in m-none">
                <h3 class="fade-in-out-item">TRAVEL</h3>
            </div>
            <div class="page-sub-title fade-in-out-content js-fade-in page-sub-title__fashion m-none">
                <h3 class="fade-in-out-item">FASHION</h3>
            </div>
            <div class="how-to-content how-to2 pc">
                <div class="how-to-content__img">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/iPhone2.png" alt="HIKALUS の使い方2">
                </div>
                <div class="how-to-content__wp">
                    <div class="how-to-content__text shadow-content">
                        <div class="shadow-content__group js-fade-in">
                            <div class="shadow-content__load how-to__main-text__title1">
                                <p class="shadow-item">ENJOY HIKALUS 02</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load how-to__main-text__title2">
                                <p class="shadow-item">普段のオシャレ着と！</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="how-to__main-text-sub">
                                <div class="shadow-content__load">
                                    <p class="shadow-item">撮影前は真っ白な普通のマスクなので</p>
                                    <span class="shadow-content__load__mask"></span>
                                </div>
                                <div class="shadow-content__load">
                                    <p class="shadow-item">どんな普段着のときでもあわせて着用できます！</p>
                                    <span class="shadow-content__load__mask"></span>
                                </div>
                                <div class="shadow-content__load">
                                    <p class="shadow-item">みんなでめざせインスタ映え！</p>
                                    <span class="shadow-content__load__mask"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="how-to-content how-to2 sp">
                <div class="how-to-content__img">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/iPhone2.png" alt="HIKALUS の使い方2">
                </div>
                <div class="how-to-content__wp">
                    <div class="how-to-content__text shadow-content">
                        <div class="shadow-content__group js-fade-in">
                            <div class="shadow-content__load how-to__main-text__title1">
                                <p class="shadow-item">ENJOY HIKALUS 02</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load how-to__main-text__title2">
                                <p class="shadow-item">普段のオシャレ着と！</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="how-to__main-text-sub">
                                <div class="shadow-content__load">
                                    <p class="shadow-item">撮影前は真っ白な普通のマスクなので、どんな普段着のときでもあわせて着用できます！<br>みんなでめざせインスタ映え！</p>
                                    <span class="shadow-content__load__mask"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
			<div class="page-sub-title fade-in-out-content js-fade-in m-none">
                <h3 class="fade-in-out-item">PARTY</h3>
            </div>
            <div class="how-to-content how-to3 pc">
	            
                <div class="how-to-content__img">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/iPhone3.png" alt="HIKALUS の使い方1">
                </div>
                
                <div class="how-to-content__wp">
                    <div class="how-to-content__text shadow-content">
                        <div class="shadow-content__group js-fade-in">
                            <div class="shadow-content__load how-to__main-text__title1">
                                <p class="shadow-item">ENJOY HIKALUS 03</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load how-to__main-text__title2">
                                <p class="shadow-item">パーティーでも！</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="how-to__main-text-sub">
                                <div class="shadow-content__load">
                                    <p class="shadow-item">大勢で記念撮影をしたくてもマスクなしで密になるのは</p>
                                    <span class="shadow-content__load__mask"></span>
                                </div>
                                <div class="shadow-content__load">
                                    <p class="shadow-item">少し不安…。でも普通のマスクで撮影すると表情が見え</p>
                                    <span class="shadow-content__load__mask"></span>
                                </div>
                                <div class="shadow-content__load">
                                    <p class="shadow-item">ない…。そんなときこそHIKALUSのマスク。これなら</p>
                                    <span class="shadow-content__load__mask"></span>
                                </div>
                                <div class="shadow-content__load">
                                    <p class="shadow-item">楽しく、みんなでインパクトのある写真が撮れること間違いなし！</p>
                                    <span class="shadow-content__load__mask"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="how-to-content how-to3 sp">
	            
                <div class="how-to-content__img">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/iPhone3.png" alt="HIKALUS の使い方1">
                </div>
                
                <div class="how-to-content__wp">
                    <div class="how-to-content__text shadow-content">
                        <div class="shadow-content__group js-fade-in">
                            <div class="shadow-content__load how-to__main-text__title1">
                                <p class="shadow-item">ENJOY HIKALUS 03</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="shadow-content__load how-to__main-text__title2">
                                <p class="shadow-item">パーティーでも！</p>
                                <span class="shadow-content__load__mask"></span>
                            </div>
                            <div class="how-to__main-text-sub">
                                <div class="shadow-content__load">
                                    <p class="shadow-item">大勢で記念撮影をしたくてもマスクなしで密になるのは少し不安…。でも普通のマスクで撮影すると表情が見えない…。<br>そんなときこそHIKALUSのマスク。これなら楽しく、みんなでインパクトのある写真が撮れること間違いなし！</p>
                                    <span class="shadow-content__load__mask"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </section>

        <div class="center-line js-fade-in"></div>

        <section class="news" id="News">
            <div class="js-fade-in fade-in-opacity">
                <h2 class="fade-in-item"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/title_news.svg" alt="ニュース"></h2>
            </div>
            <div class="news__main">
		        <?php
				$args = array(
					'posts_per_page' => 2, // 表示する投稿数
					'post_type' => 'hikalus_news', // 取得する投稿タイプのスラッグ
				);
				$the_query = new WP_Query($args);
				if ($the_query->have_posts()) : while ($the_query->have_posts()) : $the_query->the_post(); ?>
	                <dl>
	                    <dt><?php the_time('Y.m.d'); ?></dt>
	                    <dd><a href="<?php the_permalink(); ?>"><?php if(mb_strlen($post->post_title, 'UTF-8')>38){
						$title= mb_substr($post->post_title, 0, 38, 'UTF-8');
						echo $title.'…';}else{echo $post->post_title;} ?></a><dd>
	                </dl>
				<?php endwhile;endif; ?>
                <div class="news__mover">
                    <a href="/hikalusnews/" class="black-btn">MORE</a>
                </div>
            </div>
        </section>

        <div class="center-line js-fade-in"></div>

        <section class="gallery" id="Gallery">
            <div class="js-fade-in fade-in-opacity">
                <h2 class="fade-in-item"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/title_gallery.svg" alt="ギャラリー"></h2>
            </div>
            <div class="gallery__main pc">
                <a href="https://www.instagram.com/the_photogenic_mask/" target="_blank"><img class="fade-in-item" src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/gallery-main.jpg" alt="gallery"></a>
            </div>
            <div class="gallery__main sp">
                <a href="https://www.instagram.com/the_photogenic_mask/" target="_blank"><img class="fade-in-item" src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/gallery-main_sp.jpg" alt="gallery"></a>
            </div>
        </section>

    </main>

    <div class="scroll-top">
        <a href="#Top"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/icon_page_top.svg" alt="ページトップへ"></a>
    </div>

    <nav class="g-nav-fix">
        <div class="g-nav-fix-top js-cancel">
            <div class="hamburger-menu">
                <div class="hamburger-menu-line line-top"></div>
                <div class="hamburger-menu-line line-middle"></div>
                <div class="hamburger-menu-line line-bottom"></div>
            </div>
            <div class="g-nav-fix-top__logo">
                <img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/logo_fix_nav.svg">
            </div>
            <div class="g-nav-fix-top__sns pc">
                <a  href="https://www.instagram.com/the_photogenic_mask/" target="_blank" class="g-nav-fix-top__sns_i"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/icon_i.svg"></a>
                <a href="https://www.facebook.com/pages/category/Commercial---Industrial/%E5%B0%8F%E6%9D%BE%E3%83%97%E3%83%AD%E3%82%BB%E3%82%B9-302912207063423/" target="_blank" class="g-nav-fix-top__sns_f"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/icon_f.svg"></a>
                <a href="https://twitter.com/komatsuprocess" target="_blank" class="g-nav-fix-top__sns_t"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/twi_icon.svg"></a>
            </div>
        </div>
        <div class="g-nav-fix__content js-cancel">
            <div class="g-nav-fix__content-wp js-cancel">
                <dl>
                    <dt><a href="#Top">TOP</a></dt>
                    <dd>トップ</dd>
                </dl>
                <dl>
                    <dt><a href="#MainText">WHAT IS HIKALUS</a></dt>
                    <dd>HIKALUSとは？</dd>
                </dl>
                <dl>
                    <dt><a href="#Point">POINT</a></dt>
                    <dd>HIKALUSのヒミツ</dd>
                </dl>
                <dl>
                    <dt><a href="#HowTo">HOW TO USE</a></dt>
                    <dd>HIKALUSの楽しみ方</dd>
                </dl>
                <dl>
                    <dt><a href="#LineUp">LINE UP</a></dt>
                    <dd>デザイン ラインナップ</dd>
                </dl>
                <dl>
                    <dt><a href="#Gallery">GALLERY</a></dt>
                    <dd>笑顔をみんなにシェアしよう！</dd>
                </dl>

                <dl>
                    <dt><a href="#News">NEWS</a></dt>
                    <dd>お知らせ</dd>
                </dl>

                <dl>
                    <dt><a href="#Faq">FAQ</a></dt>
                    <dd>よくあるご質問</dd>
                </dl>
                <div class="ec_button">
	                <a href="/"><img src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/ec_button.jpg"></a>
                </div>
            </div>
        </div>
        <label class="g-nav-fix__overlay"></label>
    </nav>

	<div class="rainbow-back" style="height: 1000px;">
		<img class="pc" src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/overlay.jpg">
		<img class="sp" src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/img/overlay_sp.jpg">
	</div>
   

<?php get_footer(); ?>