<?php get_header(); $wc=function_exists('WC'); ?>
<section class="hero"><div><strong>PROLIGA / TRENČÍN</strong><h1>Obleč svoj tím.<br><span>Už od 1 kusu.</span></h1>
<p>Tričká, mikiny, šiltovky a ponožky s vlastnou potlačou. Pre klub pripravíme aj dresy s menami a číslami.</p>
<?php if($wc){ ?><a class="cta" href="<?php echo esc_url(wc_get_page_permalink('shop'));?>">Vybrať produkty →</a><?php } ?>
<a href="#ponuka">Chcem ponuku</a></div>
<?php if(is_page() && has_post_thumbnail()) the_post_thumbnail('large'); else { ?>
<svg viewBox="0 0 400 330" aria-hidden="true"><g transform="rotate(10 200 165)"><path fill="#11292c" d="M151 30Q200 73 249 30L318 53 375 141 306 180 285 148V306H115V148L94 180 25 141 82 53Z"/><path stroke="#43dfcb" stroke-width="9" fill="none" d="M151 33Q200 102 249 33M32 130L99 168M301 168L368 130"/><text x="200" y="146" text-anchor="middle" fill="white" font-size="24" font-weight="bold">TVOJ TÍM</text><text x="200" y="246" text-anchor="middle" font-size="110" font-weight="900" fill="#43dfcb">07</text></g></svg><?php } ?></section>
<?php if($wc){ ?><h2>Vyber si z ponuky</h2><form role="search" action="<?php echo esc_url(home_url('/'));?>"><input name="s" aria-label="Hľadať produkt" placeholder="Názov produktu"><input type="hidden" name="post_type" value="product"><button class="cta">Hľadať</button></form>
<?php echo do_shortcode('[product_categories parent="0" hide_empty="1" columns="4"][products limit="8" columns="4" orderby="date"]'); } get_footer();
