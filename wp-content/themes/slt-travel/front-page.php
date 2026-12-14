<?php get_header(); ?>
<style>
.hero .hero-slide{animation:sltHeroEight 48s infinite;opacity:0}
.hero .hero-slide--1{animation-delay:-1s}
.hero .hero-slide--2{animation-delay:5s}
.hero .hero-slide--3{animation-delay:11s}
.hero .hero-slide--4{animation-delay:17s}
.hero .hero-slide--5{animation-delay:23s}
.hero .hero-slide--6{animation-delay:29s}
.hero .hero-slide--7{animation-delay:35s}
.hero .hero-slide--8{animation-delay:41s}
@keyframes sltHeroEight{0%{opacity:0;transform:scale(1.035)}2.0833%{opacity:1}12.5%{opacity:1}14.5833%{opacity:0;transform:scale(1.075)}100%{opacity:0}}
@media(prefers-reduced-motion:reduce){.hero .hero-slide{animation:none;opacity:0}.hero .hero-slide--1{opacity:1;transform:none}}
.slt-photo-credits{padding:10px 0;font-size:.8rem;color:var(--muted);background:var(--paper)}.slt-photo-credits summary{cursor:pointer}.slt-photo-credits a{text-decoration:underline}
</style>
<section class="hero">
<div class="hero-slideshow" aria-hidden="true">
  <img class="hero-slide hero-slide--1" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/d/d0/Train_ride_thru_Sri_Lanka_Upcountry_tea_garden.JPG/1280px-Train_ride_thru_Sri_Lanka_Upcountry_tea_garden.JPG" alt="" fetchpriority="high">
  <img class="hero-slide hero-slide--2" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/1/1a/The_nine_arch.jpg/1280px-The_nine_arch.jpg" alt="" decoding="async">
  <img class="hero-slide hero-slide--3" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/d/dd/Leopard_on_stone_in_Yala_National_Park.jpg/1280px-Leopard_on_stone_in_Yala_National_Park.jpg" alt="" decoding="async">
  <img class="hero-slide hero-slide--4" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/8/89/Minneriya_National_Park%2C_herd_of_elephants.jpg/1280px-Minneriya_National_Park%2C_herd_of_elephants.jpg" alt="" decoding="async">
  <img class="hero-slide hero-slide--5" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/3/32/Front_view_of_Temple_of_the_Tooth%2C_Kandy.jpg/1280px-Front_view_of_Temple_of_the_Tooth%2C_Kandy.jpg" alt="" decoding="async">
  <img class="hero-slide hero-slide--6" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/0/09/Kandy_Perahera.jpg/1280px-Kandy_Perahera.jpg" alt="" decoding="async">
  <img class="hero-slide hero-slide--7" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/b/b3/Galle_Fort_with_Clock_Tower.jpg/1280px-Galle_Fort_with_Clock_Tower.jpg" alt="" decoding="async">
  <img class="hero-slide hero-slide--8" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/3/3a/Bathing_Elelphants.jpg/1280px-Bathing_Elelphants.jpg" alt="" decoding="async">
</div>
<div class="hero__overlay"></div><div class="container hero__content">
<div class="eyebrow eyebrow--light"><?php echo esc_html(slt_t('home.hero.eyebrow','Voyages privés au Sri Lanka')); ?></div>
<h1><?php echo esc_html(slt_t('home.hero.title','Découvrez le Sri Lanka, à votre façon.')); ?></h1>
<p><?php echo esc_html(slt_t('home.hero.text','Culture, safaris, montagnes de thé et plages tropicales — réunis dans des itinéraires privés que vous pouvez personnaliser.')); ?></p>
<div class="hero__actions"><a class="button" href="<?php echo esc_url(get_post_type_archive_link('slt_tour')); ?>"><?php echo esc_html(slt_t('home.hero.tours','Découvrir les circuits')); ?></a><a class="button button--ghost" href="<?php echo esc_url(slt_public_page_url('contact')); ?>"><?php echo esc_html(slt_t('home.hero.custom','Créer mon voyage')); ?></a></div>
</div></section>
<div class="slt-photo-credits"><details class="container"><summary>Crédits photos / Photo credits</summary><p>Wikimedia Commons — images affichées avec recadrage et zoom / displayed with cropping and zoom. Photographs retain their respective Creative Commons licences.</p><ul><li><a href="https://commons.wikimedia.org/wiki/File:Train_ride_thru_Sri_Lanka_Upcountry_tea_garden.JPG">Train ride thru Sri Lanka Upcountry tea garden</a> — Avanthijayatilake — <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a></li>
<li><a href="https://commons.wikimedia.org/wiki/File:The_nine_arch.jpg">The nine arch</a> — Malake100 — <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a></li>
<li><a href="https://commons.wikimedia.org/wiki/File:Leopard_on_stone_in_Yala_National_Park.jpg">Leopard on stone in Yala National Park</a> — Volodymyr Burdyak (Byrdyak) — <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a></li>
<li><a href="https://commons.wikimedia.org/wiki/File:Minneriya_National_Park%2C_herd_of_elephants.jpg">Minneriya National Park, herd of elephants</a> — Walter Gehr — <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a></li>
<li><a href="https://commons.wikimedia.org/wiki/File:Front_view_of_Temple_of_the_Tooth%2C_Kandy.jpg">Front view of Temple of the Tooth, Kandy</a> — මියුරු සංකල්ප (Miyuru Sankalpa) — <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a></li>
<li><a href="https://commons.wikimedia.org/wiki/File:Kandy_Perahera.jpg">Kandy Perahera</a> — Shashikaprathibha — <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a></li>
<li><a href="https://commons.wikimedia.org/wiki/File:Galle_Fort_with_Clock_Tower.jpg">Galle Fort with Clock Tower</a> — Sylvia Berger — <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a></li>
<li><a href="https://commons.wikimedia.org/wiki/File:Bathing_Elelphants.jpg">Bathing Elelphants</a> — Puviraj Diluckshan — <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a></li></ul></details></div>
<section class="trust-strip"><div class="container trust-grid">
<div><strong><?php echo esc_html(slt_t('home.trust.private','Voyages privés')); ?></strong><span><?php echo esc_html(slt_t('home.trust.private_sub','À votre rythme')); ?></span></div>
<div><strong><?php echo esc_html(slt_t('home.trust.europe','Expérience en Europe')); ?></strong><span><?php echo esc_html(slt_t('home.trust.europe_sub','Service voyageurs depuis la France')); ?></span></div>
<div><strong><?php echo esc_html(slt_t('home.trust.local','Partenaires locaux')); ?></strong><span><?php echo esc_html(slt_t('home.trust.local_sub','Organisation au Sri Lanka')); ?></span></div>
<div><strong><?php echo esc_html(slt_t('home.trust.tailor','Sur mesure')); ?></strong><span><?php echo esc_html(slt_t('home.trust.tailor_sub','Itinéraires adaptables')); ?></span></div>
</div></section>
<section class="section"><div class="container section-heading"><div><div class="eyebrow"><?php echo esc_html(slt_t('home.routes.eyebrow','Choisissez un itinéraire')); ?></div><h2><?php echo esc_html(slt_t('home.routes.title','Des voyages à vivre pleinement')); ?></h2></div><p><?php echo esc_html(slt_t('home.routes.text','Partez d’un de nos circuits et adaptez les étapes, les hôtels et les expériences à vos envies.')); ?></p></div>
<div class="container cards-grid"><?php $q=new WP_Query(['post_type'=>'slt_tour','posts_per_page'=>6,'post_status'=>'publish','meta_query'=>[['key'=>'featured','value'=>'1','compare'=>'=']]]);if(!$q->have_posts())$q=new WP_Query(['post_type'=>'slt_tour','posts_per_page'=>6,'post_status'=>'publish']);while($q->have_posts()){ $q->the_post(); slt_render_tour_card(get_the_ID()); } wp_reset_postdata(); ?></div></section>
<section class="section section--soft"><div class="container"><div class="section-heading"><div><div class="eyebrow"><?php echo esc_html(slt_t('home.services.eyebrow','Nos services')); ?></div><h2><?php echo esc_html(slt_t('home.services.title','Un voyage organisé de bout en bout')); ?></h2></div><p><?php echo esc_html(slt_t('home.services.text','Nous combinons préparation depuis l’Europe et coordination locale pour rendre votre séjour simple et fluide.')); ?></p></div>
<div class="service-grid">
<a class="service-card" href="<?php echo esc_url(slt_public_page_url('nos-services')); ?>"><span>01</span><h3><?php echo esc_html(slt_t('home.services.private','Circuits privés')); ?></h3><p><?php echo esc_html(slt_t('home.services.private_text','Des itinéraires complets entre culture, nature, safari, montagnes et plage.')); ?></p></a>
<a class="service-card" href="<?php echo esc_url(slt_public_page_url('nos-services')); ?>"><span>02</span><h3><?php echo esc_html(slt_t('home.services.custom','Voyages sur mesure')); ?></h3><p><?php echo esc_html(slt_t('home.services.custom_text','Dates, rythme, hôtels et expériences adaptés à votre projet.')); ?></p></a>
<a class="service-card" href="<?php echo esc_url(slt_public_page_url('nos-services')); ?>"><span>03</span><h3><?php echo esc_html(slt_t('home.services.transport','Transport & chauffeur')); ?></h3><p><?php echo esc_html(slt_t('home.services.transport_text','Transferts aéroport et déplacements privés organisés avec nos partenaires locaux.')); ?></p></a>
<a class="service-card" href="<?php echo esc_url(slt_public_page_url('nos-services')); ?>"><span>04</span><h3><?php echo esc_html(slt_t('home.services.hotels','Hôtels & expériences')); ?></h3><p><?php echo esc_html(slt_t('home.services.hotels_text','Une sélection d’hébergements et d’activités intégrée à votre itinéraire.')); ?></p></a>
</div></div></section>
<section class="section"><div class="container split-panel"><div><div class="eyebrow"><?php echo esc_html(slt_t('home.why.eyebrow','Pourquoi nous choisir')); ?></div><h2><?php echo esc_html(slt_t('home.why.title','Une expérience voyageur construite entre la France et le Sri Lanka.')); ?></h2><p><?php echo esc_html(slt_t('home.why.text','Notre expérience auprès de voyageurs internationaux en France, notamment à travers Private Cab Transfert, nous a appris l’importance de la ponctualité, d’une communication claire et d’un service fiable. Pour le Sri Lanka, nous appliquons cette même exigence avec des partenaires locaux.')); ?></p><a class="text-link" href="<?php echo esc_url(slt_public_page_url('a-propos')); ?>"><?php echo esc_html(slt_t('home.why.link','Découvrir notre histoire →')); ?></a></div>
<div class="feature-list"><div><strong>01</strong><span><?php echo esc_html(slt_t('home.why.1','Interlocuteur clair avant le départ')); ?></span></div><div><strong>02</strong><span><?php echo esc_html(slt_t('home.why.2','Itinéraires privés et flexibles')); ?></span></div><div><strong>03</strong><span><?php echo esc_html(slt_t('home.why.3','Coordination avec des partenaires locaux')); ?></span></div><div><strong>04</strong><span><?php echo esc_html(slt_t('home.why.4','Prix et prestations confirmés avant paiement')); ?></span></div></div></div></section>
<section class="section section--soft"><div class="container split-panel"><div><div class="eyebrow"><?php echo esc_html(slt_t('home.how.eyebrow','Comment ça marche')); ?></div><h2><?php echo esc_html(slt_t('home.how.title','De votre idée au départ.')); ?></h2><p><?php echo esc_html(slt_t('home.how.text','Choisissez un circuit ou décrivez-nous votre voyage idéal. Nous affinons ensuite l’itinéraire et les prestations avant confirmation.')); ?></p><a class="button button--dark" href="<?php echo esc_url(slt_public_page_url('comment-ca-marche')); ?>"><?php echo esc_html(slt_t('home.how.button','Voir les étapes')); ?></a></div>
<div class="feature-list"><div><strong>01</strong><span><?php echo esc_html(slt_t('home.how.1','Choisissez un circuit ou partagez vos envies')); ?></span></div><div><strong>02</strong><span><?php echo esc_html(slt_t('home.how.2','Nous adaptons l’itinéraire et vérifions les disponibilités')); ?></span></div><div><strong>03</strong><span><?php echo esc_html(slt_t('home.how.3','Vous recevez le prix et les prestations confirmées')); ?></span></div><div><strong>04</strong><span><?php echo esc_html(slt_t('home.how.4','Vous réservez et préparez votre départ')); ?></span></div></div></div></section>
<?php get_footer(); ?>
