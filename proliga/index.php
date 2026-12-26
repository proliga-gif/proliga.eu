<?php get_header(); while(have_posts()){the_post();the_title('<h1>','</h1>');the_content();} the_posts_pagination();get_footer();
