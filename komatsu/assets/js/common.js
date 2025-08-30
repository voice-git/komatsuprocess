$('.menu-area').click(function(){
    $('.slide-menu .menu-area').parent().toggleClass('open-menu')
});

//動画サイズ
$(function(){
	var windowWidth = $(window).width();
	var windowLuxy = 559;
	if (windowLuxy <= windowWidth) {
		var window_width = window.innerWidth;
		var window_height = window.innerHeight;
		var v001width = window_width+100;
		var v001height = window_height+100;
		if(window_height < v001width*0.5625){
			var video_height = v001width*0.5625;
			var video_left = (window_width /2) - (v001width /2);
			var video_top = (window_height /2) - (video_height /2);
			$('#video,#video0').css('left', video_left);
			$('#video,#video0').css('top', video_top);
			$('#video,#video0').css('width', v001width);
			$('#video,#video0').css('height', video_height);
		}else{
			var video_left = (window_width /2) - (v001height*1.7778)/2;
			var video_top = (window_height /2) - (v001height /2);
			var video_width = v001height*1.7778;
			$('#video,#video0').css('left', video_left);
			$('#video,#video0').css('top', video_top);
			$('#video,#video0').css('width', video_width);
			$('#video,#video0').css('height', v001height);
		}
	}else{
		var window_width = window.innerWidth;
		var window_height = window.innerHeight;
		var v001width = window_width+100;
		var v001height = window_height+100;
		if(window_height < v001width*0.5625){
			var video_height = v001width*0.5625;
			var video_left = (window_width /2) - (v001width /2);
			var video_top = (window_height /2) - (video_height /2);
			$('#video0').css('left', video_left);
			$('#video0').css('top', video_top);
			$('#video0').css('width', v001width);
			$('#video0').css('height', video_height);
		}else{
			var video_left = (window_width /2) - (v001height*1.7778)/2;
			var video_top = (window_height /2) - (v001height /2);
			var video_width = v001height*1.7778;
			$('#video0').css('left', video_left);
			$('#video0').css('top', video_top);
			$('#video0').css('width', video_width);
			$('#video0').css('height', v001height);
		}
	}
});
$(window).resize(function(){
	var windowWidth = $(window).width();
	var windowLuxy = 559;
	if (windowLuxy <= windowWidth) {
		var window_width = window.innerWidth;
		var window_height = window.innerHeight;
		var v001width = window_width+100;
		var v001height = window_height+100;
		if(window_height < v001width*0.5625){
			var video_height = v001width*0.5625;
			var video_left = (window_width /2) - (v001width /2);
			var video_top = (window_height /2) - (video_height /2);
			$('#video,#video0').css('left', video_left);
			$('#video,#video0').css('top', video_top);
			$('#video,#video0').css('width', v001width);
			$('#video,#video0').css('height', video_height);
		}else{
			var video_left = (window_width /2) - (v001height*1.7778)/2;
			var video_top = (window_height /2) - (v001height /2);
			var video_width = v001height*1.7778;
			$('#video,#video0').css('left', video_left);
			$('#video,#video0').css('top', video_top);
			$('#video,#video0').css('width', video_width);
			$('#video,#video0').css('height', v001height);
		}
	}else{
		var window_width = window.innerWidth;
		var window_height = window.innerHeight;
		var v001width = window_width+100;
		var v001height = window_height+100;
		if(window_height < v001width*0.5625){
			var video_height = v001width*0.5625;
			var video_left = (window_width /2) - (v001width /2);
			var video_top = (window_height /2) - (video_height /2);
			$('#video0').css('left', video_left);
			$('#video0').css('top', video_top);
			$('#video0').css('width', v001width);
			$('#video0').css('height', video_height);
		}else{
			var video_left = (window_width /2) - (v001height*1.7778)/2;
			var video_top = (window_height /2) - (v001height /2);
			var video_width = v001height*1.7778;
			$('#video0').css('left', video_left);
			$('#video0').css('top', video_top);
			$('#video0').css('width', video_width);
			$('#video0').css('height', v001height);
		}
	}
});

