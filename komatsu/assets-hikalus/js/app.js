//初期実行
$(function() {
    //パララックスを動作させる
    actionOn();
});

//全て読み込み後に実行
$(window).on('load', function () {
    //ファーストビュー
    $('.page-top').addClass('on-load');
});

//イベント登録
$(function() {
    //パララックス動作
    $(window).scroll(function() {
        actionOn();
        showNav();
    });

    //内部リンクスクロール
    $('a[href^="#"]').on('click', function(){
        var speed = 500;
        var href= $(this).attr("href");
        var target = $(href == "#" || href == "" ? 'html' : href);
        var position = target.offset().top - $('.g-nav-fix-top').height();
        $("html, body").animate({scrollTop:position}, speed, "swing");
        $('.g-nav-fix').removeClass('active');
        return false;
    });

    //メニュー
    $('.hamburger-menu').on('click', function() {
        $('.g-nav-fix').toggleClass('active');
    });
    //クリックで閉じる
    $('.g-nav-fix__overlay').on('click' , function() {
        $('.g-nav-fix').removeClass('active');
    });
    //コンテンツエリアはキャンセル
    $('.g-nav-fix-top').on('click' , function(e) {
        e.stopPropagation();
    });

    //アコーディオン
    $('.js-faq dl').on('click', function(){
        $(this).toggleClass('open')
    });
});


//動作させる
let actionOn = function () {
    let sT = $(window).scrollTop();
    let sB = $(window).scrollTop() + $(window).height();
    $('.js-fade-in').each(function(index, element){
        if(!$(element).hasClass('on-load')){
            let offset = $(element).offset();
            let topLimit = offset.top;
            let bottomLimit = offset.top + $(element).height();
            if(topLimit < sB && bottomLimit > sT){
                $(element).addClass('on-load');
            }
        }
    });
};

//ナビゲーションの表示
let showNav = function () {
    let sT = $(window).scrollTop();
    let pH = $('.page-top').height();
    if(sT > pH){
        $('.g-nav-fix').addClass('show');
    }else{
        $('.g-nav-fix').removeClass('show');
    }
};