<!doctype html><html <?php language_attributes();?>><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head();?></head><body <?php body_class();?>><?php wp_body_open();?>
<?php if(function_exists("pl_modern_nav")){pl_modern_nav();}else{ ?><header class="bar"><?php if(has_custom_logo()) the_custom_logo(); else { ?><a class="brand" href="<?php echo esc_url(home_url('/'));?>">PRO<span>LIGA</span></a><?php } if(has_nav_menu('top')) wp_nav_menu(['theme_location'=>'top','depth'=>1]);?>
<a href="#ponuka">Pre tímy</a>
<?php if(function_exists('WC')){ ?><a class="cta" href="<?php echo esc_url(wc_get_cart_url());?>">Košík</a><?php } ?></header><?php } ?><main class="wrap">
