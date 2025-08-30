//文字数制限
$(function() {
   var count = 8;
 $('.topnewstitle').each(function() {
     var thisText = $(this).text();
      var textLength = thisText.length;
       if (textLength > count) {
          var showText = thisText.substring(0, count);
          var insertText = showText += '…';
          $(this).html(insertText);
      };
  });
});

// スムーズスクロール
$(function(){
	$('a[href^="#"]').click(function() {
		var speed = 400;
		var href= $(this).attr("href");
		var target = $(href == "#" || href == "" ? 'html' : href);
		var position = target.offset().top - 100;
		$('body,html').animate({scrollTop:position}, speed, 'swing');
		return false;
	});
});

// 少しスクロールしたらオンラインショップボタンを表示
$(function() {
    var topBtn = $('.navbar-fixbnr,.navbar-fixbnrtotop');    
    topBtn.hide();
    //スクロールが100に達したらボタン表示
    $(window).scroll(function () {
        if ($(this).scrollTop() > 100) {
            topBtn.fadeIn();
        } else {
            topBtn.fadeOut();
        }
    });
});