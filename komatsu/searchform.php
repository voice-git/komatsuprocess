<form id="form" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
    <input id="s-box" name="s" type="text" placeholder="キーワードを入力"/>
    <input type="hidden" value="items" name="post_type" id="post_type" />
    <button type="submit" id="s-btn-area"><div id="s-btn"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/rupe.svg" width="21" height="21"></div></button>
</form>

