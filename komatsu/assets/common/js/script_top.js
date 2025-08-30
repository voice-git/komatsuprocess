$(function() {
	var window_width = window.innerWidth;
	var window_height = window.innerHeight;
	var v001width = window_width+200;
	if(window_height < v001width*0.5625){
		document.getElementById("video001").width = window_width+200;
		if(window_width < 1000){
			document.getElementById("video001").style.left = (window_width-1000)*0.2 + 'px';
		}else if(window_width < 2000){
			document.getElementById("video001").style.left = -(window_width-1000)*0.1 + 'px';
		}else{
			document.getElementById("video001").style.left = '0px';
		}
		document.getElementById("video001").height = (window_width+200)*0.5625;
		document.getElementById("movtexture01").style.height = (window_width+200)*0.5625 + 'px';
	}else{
		document.getElementById("video001").height = window_height;
		document.getElementById("video001").style.left = -(window_height*1.77777)/9 + 'px';
		document.getElementById("video001").width = window_height*1.77777;
		document.getElementById("movtexture01").style.height = window_height + 'px';
	}
	
	var ImgMain = document.getElementById("top_main");
	var ImgMainsp = document.getElementById("top_main_sp");
	var ImgMainW = ImgMain.width;
	var ImgMainWsp = window_width*0.8;
	var ImgMainH = ImgMain.height;
	var ImgMainHsp = ImgMainsp.height;
	var ImgMainCW = (window_width - ImgMainW)/2;
	var ImgMainCWsp = (window_width - ImgMainWsp)/2;
	var ImgMainCH = (window_height - ImgMainH)/2;
	var ImgMainCHsp = (window_height - ImgMainHsp)/2;
	document.getElementById("top_main").style.left = ImgMainCW + 'px';
	document.getElementById("top_main").style.top = ImgMainCH + 'px';
	document.getElementById("top_main_sp").style.top = ImgMainCHsp + 'px';
	document.getElementById("top_main_sp").style.left = ImgMainCWsp + 'px';
	document.getElementById("top_news").style.top = (window_height - 50) + 'px';

	var v001spwidth = $('.swiper-slide-active img').width();
	$('.swiper-slide img').css('margin-left', -(v001spwidth - window_width)/2);

});

var getDevice = (function(){
    var ua = navigator.userAgent;
    if(ua.indexOf('iPhone') > 0 || ua.indexOf('iPod') > 0 || ua.indexOf('Android') > 0 && ua.indexOf('Mobile') > 0){
        return 'sp';
    }else if(ua.indexOf('iPad') > 0 || ua.indexOf('Android') > 0){
        return 'tab';
    }else{
        return 'other';
    }
})();
if( getDevice == 'sp' ){
    //スマホ
}else if( getDevice == 'tab' ){
    //タブレット
}else if( getDevice == 'other' ){
    //その他
window.onresize = function(){
	var window_width = window.innerWidth;
	var window_height = window.innerHeight;
	var v001width = window_width+200;
	if(window_height < v001width*0.5625){
		document.getElementById("video001").width = window_width+200;
		if(window_width < 1000){
			document.getElementById("video001").style.left = (window_width-1000)*0.2 + 'px';
		}else if(window_width < 2000){
			document.getElementById("video001").style.left = -(window_width-1000)*0.1 + 'px';
		}else{
			document.getElementById("video001").style.left = '0px';
		}
		document.getElementById("video001").height = (window_width+200)*0.5625;
		document.getElementById("movtexture01").style.height = (window_width+200)*0.5625 + 'px';
	}else{
		document.getElementById("video001").height = window_height;
		document.getElementById("video001").style.left = -(window_height*1.77777)/9 + 'px';
		document.getElementById("video001").width = window_height*1.77777;
		document.getElementById("movtexture01").style.height = window_height + 'px';
	}
	
	var ImgMain = document.getElementById("top_main");
	var ImgMainW = ImgMain.width;
	var ImgMainH = ImgMain.height;
	var ImgMainCW = (window_width - ImgMainW)/2;
	var ImgMainCH = (window_height - ImgMainH)/2;
	document.getElementById("top_main").style.left = ImgMainCW + 'px';
	document.getElementById("top_main").style.top = ImgMainCH + 'px';
	document.getElementById("top_news").style.top = (window_height - 50) + 'px';
}
}



// ローディング
const mq = window.matchMedia( "(max-width: 750px)" );
if (mq.matches) {
} else {

	$(function() {
	  var h = $(window).height();
	 
	  $('#content').css('display','none');
	  $('#loader-bg ,#loader').height(h).css('display','block');
	});
	 
	$(window).load(function () { //全ての読み込みが完了したら実行
	  $('#loader-bg').delay(900).fadeOut(800);
	  $('#loader').delay(600).fadeOut(300);
	  $('#content').css('display', 'block');
	});
	 
	//10秒たったら強制的にロード画面を非表示
	$(function(){
	  setTimeout('stopload()',10000);
	});
	 
	function stopload(){
	  $('#content').css('display','block');
	  $('#loader-bg').delay(900).fadeOut(800);
	  $('#loader').delay(600).fadeOut(300);
	}

}



