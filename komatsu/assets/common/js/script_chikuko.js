$(function(){
   $(window).scroll(function(){
      var obj_t_pos = $('#chikuko_change').offset().top;
      var scr_count = $(document).scrollTop() + (window.innerHeight/2); // ディスプレイの半分の高さを追加
      if(scr_count > obj_t_pos){
         $('#change_chikuko').attr("href", "https://komatsuprocess.shop/?category_id=5d9bde99745e6c39ab27fc79");
      }else{
         $('#change_chikuko').attr("href", "https://komatsuprocess.shop/?category_id=5d9bde7e220e751a5d25bb4d");
      }
   })
})