</div>
<footer>
	<div class="foot-area">
		<div class="foot-inner">
			<a href="/"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/foot_lg.svg" alt=""></a>
			<div class="address">
				<p>株式会社小松プロセス<br>〒929-0124 石川県能美市浜町ヌ150-1<br>TEL：<a href="tel:0761552220">0761-55-2220</a>
				</p>
			</div>
			<div class="sns_icon">
				<a href="https://www.instagram.com/komatsuprocess/" target="_blank"><img class="face" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/instagram.svg" width="28" height="28" alt="instagram"></a>
				<a href="https://www.facebook.com/pages/category/Commercial---Industrial/%E5%B0%8F%E6%9D%BE%E3%83%97%E3%83%AD%E3%82%BB%E3%82%B9-302912207063423/" target="_blank"><img class="insta" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/facebook.svg" width="28" height="28" alt="facebook"></a>
				<a href="https://twitter.com/komatsuprocess" target="_blank"><img class="twi" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/twi_icon.svg" width="28" height="28" alt="twitter"></a>
			</div>
			<p class="copy">© KOMATSUPROCESS CO., LTD. ALL RIGHT RESERVED.</p>
		</div>
	</div>
</footer>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.3/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/object-fit-images/3.2.3/ofi.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/common.js?<?php echo date('Ymd-Hi'); ?>"></script>

<script src="<?php echo get_template_directory_uri(); ?>/assets/js/jquery.fatNav.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/jquery.cookie.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/slick/slick.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/common/js/jquery.quicksearch.js"></script>
<?php if ( is_tax()) : ?>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/tax.js?<?php echo date('Ymd-Hi'); ?>"></script>
<?php elseif ( is_page("hikalus")) : ?>
<script src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/js/app.js?<?php echo date('Ymd-Hi'); ?>"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/js/hikalus.js?<?php echo date('Ymd-Hi'); ?>"></script>
<?php elseif ( is_singular("hikalus_news")||is_page("hikalusnews")||is_tax("hikalus_cat")) : ?>
<script src="<?php echo get_template_directory_uri(); ?>/assets-hikalus/js/app02.js?<?php echo date('Ymd-Hi'); ?>"></script>
<?php else : ?>
<script>
	$(function() {
	    $.fatNav();
	});
</script>
<?php endif; ?>
<script>objectFitImages();</script>
<script>
		$('.page-top__bg-item1').delay(5000).queue(function(next) {
    $(this).addClass('active');
    next();
});
	$('.page-top__bg-item1_bg').delay(5000).queue(function(next) {
    $(this).addClass('active');
    next();
});

</script>
<script>
	$(function(){
 $('.thumbnails img').click(function(){
  var $thisImg = $(this).attr('src');
  var $thisAlt = $(this).attr('alt');
  $('.mainImage img').attr({src:$thisImg,alt:$thisAlt});
 });
});


<?php if ( wp_is_mobile() ) : ?>
	    $(window).scroll(function () {
	        if ($(this).scrollTop() > 150) {
	            $('.head-area2').css('display','none');
	        } else {
	            $('nav.spmenu').fadeOut();
	        }
	    });
<?php else: ?>
	    $(window).scroll(function () {
	        if ($(this).scrollTop() > 150) {
	            $('.sp-head').css('display','none');
	        } else {
	        }
	    });
<?php endif; ?>


$(function () { 
    $('#ac-menu li').click(function() { 
        $(this).next('ul').slideToggle(200); 
    }); 
	<?php if(!is_page("cycleshine")): ?>
    $('.answer .block').click(function() { 
        $(this).find('.block_a').slideToggle(200); 
        $(this).toggleClass('active'); 
    }); 
	<?php endif; ?>
    $('.label_flex li').click(function() {
	    $(this).toggleClass('active');
	});
});
</script>


<script>
	
$(function(){
$("#cat_aco").on("click", function() {
$(this).next().slideToggle();
	$("#cat_aco").toggleClass('active')
});
});
$(function(){
$("#cat_pro").on("click", function() {
$(this).next().slideToggle();
	$("#cat_pro").toggleClass('active')
});
});
$(function(){
$("#cat_use").on("click", function() {
$(this).next().slideToggle();
	$("#cat_use").toggleClass('active')
});
});
$(function(){
$("#product_list").on("click", function() {
$(this).next().slideToggle();
	$("#product_list").toggleClass('active')
});
});
$(function(){
$("#product_list2").on("click", function() {
$(this).next().slideToggle();
	$("#product_list2").toggleClass('active')
});
});

<?php if (is_front_page()) : ?>
$(function(){
  // 1回目のアクセス
  if($.cookie("access") == undefined) {
    //最初にアクセスしたときにはここに書いたアニメーションのJSが動く
    $(window).load(function () {
    $("#loader-bg").delay(2800).fadeOut(300); 
});
    $.cookie("access","onece");
    $("#loader-bg").css("display","block")
  // 2回目以降は動かないようにするけど最初は動かす
  } else {
$("#loader-bg").css("display","none")
    // 2回目以降は動かないようにする
  }
});
<?php else: ?>
$(function(){
	$("#loader-bg").css("display","none")
});
<?php endif; ?>

</script>

<?php if(wp_is_mobile()) : ?>
	<script>
		jQuery(function(){
		  jQuery('.slide-1').slick({
		    // 自動再生。trueで自動再生される。
		  autoplay: true,
		  autoplaySpeed: 5000,
		  dots: true,
		  centerMode: true,
		  centerPadding: '0px',
		  });
		});
	</script>
<?php else: ?>
	<script>
		jQuery(function(){
		  jQuery('.slide-1').slick({
		    // 自動再生。trueで自動再生される。
		  autoplay: true,
		  autoplaySpeed: 5000,
		  dots: true,
		  centerMode: true,
		  centerPadding: '150px',
		  });
		});
	</script>
<?php endif; ?>





<script>


$(function(){
  $('input#search').quicksearch('.answer .block',{
	  'noResults': '.noresults'//検索該当無しの場合表示する対象
  });
  
  
var searchBox = '.label_flex'; // 絞り込む項目を選択するエリア
var listItem = '.block';   // 絞り込み対象のアイテム
var hideClass = 'is-hide';     // 絞り込み対象外の場合に付与されるclass名

$(function(){
    // 絞り込み項目を変更した時
    $(document).on('change', searchBox + ' input', function() {
        search_filter();
    });
});

/**
 * リストの絞り込みを行う
 */
function search_filter() {
    // 非表示状態を解除
    $(listItem).removeClass(hideClass);
    for (var i = 0; i < $(searchBox).length; i++) {
        var name = $(searchBox).eq(i).find('input').attr('name');
        // 選択されている項目を取得
        var searchData = get_selected_input_items(name);
        // 選択されている項目がない、またはALLを選択している場合は飛ばす
        if(searchData.length === 0 || searchData[0] === '') {
            continue;
        }
        // リスト内の各アイテムをチェック
        for (var j = 0; j < $(listItem).length; j++) {
            // アイテムに設定している項目を取得
            var itemData = $(listItem).eq(j).data(name);
            // 絞り込み対象かどうかを調べる
            if(searchData.indexOf(itemData) === -1) {
                $(listItem).eq(j).addClass(hideClass);
            }
        }
    }
    $('.label_flex_ul li').removeClass('current');
    $('input.search_input').val('');
    $('input#search').quicksearch('.answer .block');
    $('.noresults').css('display','none');
    var flag = false;
    for(var i=0; i<document.form1.group.length;i++){
	    if(document.form1.group[i].checked){
		    flag = true;
		    var list_check = document.form1.group[i].value;
		    if(!list_check){
			    $('.label_flex_ul .first').addClass('current')
		    }else{
			    $('.label_flex_ul li.' + list_check).addClass('current');
		    }
		}
    }
}

/**
 * inputで選択されている値の一覧を取得する
 * @param  {String} name 対象にするinputのname属性の値
 * @return {Array}       選択されているinputのvalue属性の値
 */
function get_selected_input_items(name) {
    var searchData = [];
    $('[name=' + name + ']:checked').each(function() {
        searchData.push($(this).val());
    });
    return searchData;
}
});

<?php if(is_page("cycleshinecontact")): ?>

</script>		
<script type="text/javascript">
document.addEventListener( 'wpcf7mailsent', function( event ) {
location = 'https://komatsuprocess.co.jp/thankscycleshine/'; }, false );
</script>
<?php else: ?>
</script>		
<script type="text/javascript">
document.addEventListener( 'wpcf7mailsent', function( event ) {
location = 'https://komatsuprocess.co.jp/thanks/'; }, false );
</script>

<?php endif; ?>

<script>
	$(function(){
  $('.section2').hide();

  $('.secList').on('click',function(){
    $('.section2').not($($(this).attr('href'))).hide();
    $('.secList').removeClass('activer');
    // フェードイン・アウトのアニメーション付で、表示・非表示を交互に実行する

    if($(this).parent().next('.secpx').css('display') == 'none'){
	    $(this).parent().next('.secpx').fadeToggle(300);
	    $(this).addClass('activer');
    }else{
	    $($(this).attr('href')).fadeToggle(300);
    }    
    
/*
    if($(this).attr('href').css('display') == 'none'){
	    $($(this).attr('href')).fadeToggle(300);
	    $(this).addClass('activer');
    }else{
	    $($(this).attr('href')).fadeToggle(300);
    }
*/

    // show を使うと、表示するだけ （ 同じボタンを何回押しても変わらない ）
    // $($(this).attr('href')).show();
//     $(this).addClass('activer');
    
  });
});
</script>	

<?php if(is_page("contactpdf")) : ?>
<script>
	document.addEventListener( 'wpcf7mailsent', function( event ) {
		location = 'https://komatsuprocess.co.jp/thanks_catalog/';
	}, false );
// パスワード
<?php $param = $_GET["param"];
if($param == "ninja"){
	$productpdf = 'NINJAINK';
	$password = 'Qy6XRKmG'; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "ninjaseat"){
	$productpdf = 'NINJAシート';
	$password = ''; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "marker"){
	$productpdf = '光るチョーク フラッシュマーカー';
	$password = 'r3DwNJbx'; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "rope"){
	$productpdf = '光る安全ロープ';
	$password = 'pY9XwQCH'; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "art"){
	$productpdf = '再帰性反射インク アートブライトカラー';
	$password = 'rW7iFUCX'; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "pikala"){
	$productpdf = '再帰性反射スプレー ピカラ';
	$password = 'Pt8kDCUu'; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "brightcoat"){
	$productpdf = '再帰性反射塗料 ブライトコート';
	$password = 'rC7uJBwP'; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "reflection"){
	$productpdf = '反射シート';
	$password = ''; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "no1"){
	$productpdf = '消臭・抗菌剤 ナンバーONE';
	$password = 'a9F2sMb6'; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "printcutting"){
	$productpdf = '自動車用 反射 マグネットステッカー';
	$password = ''; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "night"){
	$productpdf = '蓄光インク ルミナイト';
	$password = 'eZ7GbpYe'; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "chikuko"){
	$productpdf = '蓄光シート';
	$password = ''; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "chikukoseat"){
	$productpdf = '蓄光テープ ルミライン';
	$password = ''; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "chikukosticker"){
	$productpdf = '蓄光式 安全標識ステッカー';
	$password = ''; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "chain"){
	$productpdf = '蓄光式アルファチェーン';
	$password = ''; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php }elseif($param == "keiko"){
	$productpdf = '蛍光塗料 蛍彩';
	$password = ''; ?>
	$(function(){
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-pdfname" value="<?php echo $productpdf; ?>">');
			$(".wpcf7-submit").prepend('<input type="hidden" name="your-password" value="<?php echo $password; ?>">');
	});
<?php } ?>
</script>	
<?php endif; ?>


<?php wp_footer(); ?>

<!-- agent.js の二重読み込み防止 -->
<script>
    if (!window.agentJsLoaded) {
        var script = document.createElement('script');
        script.src = "<?php echo get_template_directory_uri(); ?>/assets/js/agent.js";
        script.onload = function() {
            console.log("agent.js 読み込み完了");
        };
        document.body.appendChild(script);
        window.agentJsLoaded = true;
    } else {
        console.warn("agent.js は既に読み込まれています");
    }
</script>


</body>
</html>