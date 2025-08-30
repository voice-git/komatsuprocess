var windowWidth = $(window).width();
var windowSP = 812;
if (windowSP <= windowWidth) {}else{
	$('.category').click(function(){
		$(this).find('.termwrap').slideToggle('fast');
		$(this).toggleClass('open');
	});
}
