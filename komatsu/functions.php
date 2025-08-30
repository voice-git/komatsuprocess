<?php function add_page_columns_name($columns) {
    $columns['slug'] = "スラッグ";
    return $columns;
}
function add_page_column($column_name, $post_id) {
    if( $column_name == 'slug' ) {
        $post = get_post($post_id);
        $slug = $post->post_name;
        echo attribute_escape($slug);
    }
}
add_filter( 'manage_pages_columns', 'add_page_columns_name');
add_action( 'manage_pages_custom_column', 'add_page_column', 10, 2);


function catch_that_image() {
    global $post, $posts;
    $first_img = '';
    ob_start();
    ob_end_clean();
    $output = preg_match_all('/<img.+src=[\'"]([^\'"]+)[\'"].*>/i', $post->post_content, $matches);
    $first_img = $matches [1] [0];
 
    if(empty($first_img)){ //Defines a default image
        $first_img = "https://komatsuprocess.co.jp/wp/wp-content/themes/komatsu/assets/images/common/no-image.jpg";
    }
return $first_img;
}

/* 検索窓をショートコード化します */
if ( ! function_exists( 'top_search_box' ) ){
  function top_search_box() {
    global $post;
 
    $search_query = get_search_query();
 
    $html = '<form role="search" method="get" id="searchform" class="searchform" action="'.home_url( '/' ).'result/">
        <div>
          <input type="text" value="'.$search_query.'" name="s" id="s" />
          <input type="hidden" name="post_type" value="result">
          <input type="submit" id="searchsubmit" value="検索" />
        </div>
      </form>';
 
    return $html;
  }
  add_shortcode('top_search_box', 'top_search_box');
}
 
/* 空文字検索ではresultにリダイレクト */
function empty_search_redirect( $wp_query ) {
  if ( $wp_query->is_main_query() && $wp_query->is_search && ! $wp_query->is_admin ) {
    $s = $wp_query->get( 's' );
    if ( empty( $s ) ) {
      wp_safe_redirect( home_url('/').result );
      exit;
    }
  }
}
add_action( 'parse_query', 'empty_search_redirect' );

// wp_enqueue_script('yubinbango','https://yubinbango.github.io/yubinbango/yubinbango.js',array(),false,true );




/**
* ページネーション出力関数
* $paged : 現在のページ
* $pages : 全ページ数
* $range : 左右に何ページ表示するか
* $show_only : 1ページしかない時に表示するかどうか
*/
function pagination( $pages, $paged, $range = 6, $show_only = false ) {

    $pages = ( int ) $pages;    //float型で渡ってくるので明示的に int型 へ
    $paged = $paged ?: 1;       //get_query_var('paged')をそのまま投げても大丈夫なように

    //表示テキスト
    $text_first   = "« 最初へ";
    $text_before  = "‹ 前へ";
    $text_next    = "次へ ›";
    $text_last    = "最後へ »";

    if ( $show_only && $pages === 1 ) {
        // １ページのみで表示設定が true の時
        echo '<div class="pagination"><span class="current pager">1</span></div>';
        return;
    }

    if ( $pages === 1 ) return;    // １ページのみで表示設定もない場合
    if ( 1 !== $pages ) {
        //２ページ以上の時
        if ( $paged > 1 ) {
            // 「前へ」 の表示
            echo '<a href="', get_pagenum_link( $paged - 1 ) ,'" class="prev">PREV</a>';
        }
        echo '<div class="page">';
        for ( $i = 1; $i <= $pages; $i++ ) {

            if ( $i <= $paged + $range && $i >= $paged - $range ) {
                // $paged +- $range 以内であればページ番号を出力
                if ( $paged === $i ) {
	                echo '<span class="current">', $i ,'</span>';
                } else {
	                echo '<a href="', get_pagenum_link( $i ) ,'">', $i ,'</a>';
                }
            }
        }
        echo '</div>';
        if ( $paged < $pages ) {
            // 「次へ」 の表示
            echo '<a href="', get_pagenum_link( $paged + 1 ) ,'" class="next">NEXT</a>';
        }
    }
}



function twpp_change_sort_order( $query ) {
	if (is_admin() || ! $query->is_main_query()) {
		return;
	}
	
	if ($query->is_tax()) { //ここで変更箇所を指定
		$query->set( 'posts_per_page', '12' );
	}
}
add_action( 'pre_get_posts', 'twpp_change_sort_order' );


//ページネーションclass
add_filter( 'previous_post_link', function($output){
    return str_replace('<a href=', '<a class="prev" href=', $output);
});
add_filter( 'next_post_link', function($output){
    return str_replace('<a href=', '<a class="next" href=', $output);
});

//reCAPTCHA
add_action( 'wp_enqueue_scripts', function() {
    if (!is_page(array('contact', 'contactpdf', 'printcutting', 'cycleshinecontact'))) {
        wp_deregister_script('google-recaptcha');
    }
}, 20);

//アイキャッチ画像
add_theme_support( 'post-thumbnails' );

// 特定のフィールドの改行を変換し、<style>タグが含まれる場合は回避する関数
function custom_nl2br_acf_field($field_value) {
    // 前後の空白行を削除
    $field_value = trim($field_value);
    
    // <style>, <table>, <tr>, <th>, <td> タグが含まれている場合は nl2br を適用しない
    $tags_to_avoid = ['<style>', '<table>', '<tbody>', '<tr>', '<th>', '<td>'];
    foreach ($tags_to_avoid as $tag) {
        if (strpos($field_value, $tag) !== false) {
            return $field_value; // タグが見つかった場合はそのまま返す
        }
    }

    // 上記タグが含まれていない場合のみ nl2br を適用
    return nl2br($field_value);
}

// アーカイブ表示件数
function custom_archive_posts_per_page($query) {
    if ($query->is_archive() && !is_admin() && $query->is_main_query()) {
        $excluded_taxonomies = array('hikalus_cat', 'items_cat', 'items_name', 'items_use');
        if ($query->is_tax($excluded_taxonomies)) {
            return; // 除外タクソノミーなら処理をスキップ
        }
        $query->set('posts_per_page', -1);
    }
}
add_action('pre_get_posts', 'custom_archive_posts_per_page');

function allow_json_upload($mime_types) {
    if (current_user_can('manage_options')) { // 管理者権限のみ許可
        $mime_types['json'] = 'application/json';
    }
    return $mime_types;
}
add_filter('upload_mimes', 'allow_json_upload');

// JSONファイルのアップロードを強制的に許可
function custom_mime_types($mimes) {
    $mimes['json'] = 'application/json';
    return $mimes;
}
add_filter('upload_mimes', 'custom_mime_types');

// WordPressのアップロード制限を解除
function increase_upload_size_limit() {
    @ini_set('upload_max_size', '128M'); 
    @ini_set('post_max_size', '128M'); 
    @ini_set('max_execution_time', '300'); 
}
add_action('init', 'increase_upload_size_limit');

// セキュリティチェックを無効化
define('ALLOW_UNFILTERED_UPLOADS', true);

