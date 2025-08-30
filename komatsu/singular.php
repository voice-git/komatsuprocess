<?php
if ( in_category('post-news') ) {
  get_template_part( 'single-news' );
}else if ( in_category('post-blog') ) {
  get_template_part( 'single-blog' );
}else if ( in_category('post-product') ) {
  get_template_part( 'single-product' );
}
?>