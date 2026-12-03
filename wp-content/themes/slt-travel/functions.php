<?php
if (!defined('ABSPATH')) exit;

require_once get_template_directory().'/inc/i18n.php';

function slt_theme_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','gallery','caption','style','script']);
    add_theme_support('responsive-embeds');
    add_theme_support('woocommerce');
    register_nav_menus(['primary'=>__('Primary navigation','slt-travel'),'footer'=>__('Footer navigation','slt-travel')]);
}
add_action('after_setup_theme','slt_theme_setup');

function slt_enqueue_assets(): void {
    wp_enqueue_style('slt-main',get_template_directory_uri().'/assets/css/main.css',[],'0.4.7');
    wp_enqueue_script('slt-main',get_template_directory_uri().'/assets/js/main.js',[],'0.4.7',true);
    wp_localize_script('slt-main','SLT_I18N',[
        'lang'=>slt_current_language(),
        'strings'=>[
            'confirm'=>slt_t('js.confirm','Prix à confirmer'),
            'final'=>slt_t('js.final','Le prix final sera confirmé avant réservation.'),
            'no_rate'=>slt_t('js.no_rate','Aucun tarif n’est configuré pour cette taille de groupe.'),
            'adult'=>slt_t('js.adult','adulte'),
            'child'=>slt_t('js.child','enfant'),
            'single'=>slt_t('js.single','chambre individuelle'),
            'season'=>slt_t('js.season','Supplément haute saison de %s%% inclus.'),
        ],
    ]);
}
add_action('wp_enqueue_scripts','slt_enqueue_assets');

// Let WordPress choose the correct URL for the active permalink configuration.
function slt_public_page_url(string $slug): string {
    $page=get_page_by_path($slug,OBJECT,'page');
    if ($page instanceof WP_Post && $page->post_status==='publish') {
        return slt_localized_link((string)get_permalink($page));
    }
    return slt_localized_link(add_query_arg('pagename',$slug,home_url('/')));
}

// Keep previously shared pretty URLs working on hosts using plain permalinks.
function slt_redirect_plain_permalink_alias(): void {
    if (get_option('permalink_structure') || !in_array($_SERVER['REQUEST_METHOD']??'',['GET','HEAD'],true)) return;
    $path=wp_parse_url($_SERVER['REQUEST_URI']??'','path');
    $base=rtrim((string)wp_parse_url(home_url('/'),'path'),'/');
    if (!is_string($path) || !str_starts_with($path,$base.'/')) return;
    $slug=trim(substr($path,strlen($base)),'/');
    $pages=['a-propos','pourquoi-nous','nos-services','comment-ca-marche','faq','paiement','conditions-generales','politique-confidentialite','contact'];
    if ($slug==='tours') {
        $url=get_post_type_archive_link('slt_tour');
    } elseif (in_array($slug,$pages,true)) {
        $url=slt_public_page_url($slug);
    } elseif ($slug==='wp-sitemap.xml') {
        $url=add_query_arg('sitemap','index',home_url('/'));
    } else {
        return;
    }
    if ($url && wp_safe_redirect($url,302,'Escape Ceylan')) exit;
}
add_action('template_redirect','slt_redirect_plain_permalink_alias',2);

function slt_quote_text(string $key): string {
    $strings=[
        'title'=>['Demander un devis','Request a quote','Angebot anfragen','Vraag een offerte aan','Solicitar presupuesto'],
        'success'=>['Votre demande a bien été reçue. Nous vous contacterons par e-mail.','We received your request. We will contact you by email.','Ihre Anfrage ist eingegangen. Wir melden uns per E-Mail.','We hebben je aanvraag ontvangen. We nemen per e-mail contact met je op.','Hemos recibido tu solicitud. Nos pondremos en contacto por correo electrónico.'],
        'error'=>['Votre demande n’a pas pu être enregistrée. Veuillez réessayer.','We could not save your request. Please try again.','Ihre Anfrage konnte nicht gespeichert werden. Bitte versuchen Sie es erneut.','Je aanvraag kon niet worden opgeslagen. Probeer het opnieuw.','No hemos podido guardar tu solicitud. Inténtalo de nuevo.'],
        'note'=>['Le tarif affiché est indicatif. Cette demande ne confirme aucune réservation et aucun paiement n’est demandé ici.','Prices shown are estimates. This request does not confirm a booking, and no payment is taken here.','Die angezeigten Preise sind Richtwerte. Diese Anfrage bestätigt keine Buchung; hier erfolgt keine Zahlung.','De getoonde prijzen zijn indicatief. Deze aanvraag bevestigt geen boeking en je betaalt hier niets.','Los precios son orientativos. Esta solicitud no confirma una reserva y aquí no se realiza ningún pago.'],
        'estimate'=>['Estimation du voyage','Trip estimate','Unverbindliche Preisschätzung','Prijsindicatie','Precio estimado'],
        'deposit'=>['Acompte indicatif, après confirmation','Estimated deposit after confirmation','Voraussichtliche Anzahlung nach Bestätigung','Geschat voorschot na bevestiging','Depósito estimado tras la confirmación'],
        'privacy'=>['J’accepte que mes informations soient utilisées pour répondre à ma demande.','I agree to my information being used to respond to my request.','Ich stimme zu, dass meine Daten zur Beantwortung meiner Anfrage verwendet werden.','Ik ga ermee akkoord dat mijn gegevens worden gebruikt om mijn aanvraag te beantwoorden.','Acepto que mis datos se utilicen para responder a mi solicitud.'],
        'policy'=>['Politique de confidentialité','Privacy policy','Datenschutzerklärung','Privacybeleid','Política de privacidad'],
    ];
    $languages=['fr'=>0,'en'=>1,'de'=>2,'nl'=>3,'es'=>4];
    return $strings[$key][$languages[slt_current_language()]??0]??'';
}

function slt_quote_notice(): void {
    $state=$_GET['enquiry']??'';
    if ($state==='success' || $state==='error') {
        printf('<div class="slt-notice" role="status">%s</div>',esc_html(slt_quote_text($state)));
    }
}

function slt_field(string $name,$post_id=false,$default=null) {
    $id=$post_id ?: get_the_ID();
    if (function_exists('get_field')) {
        $value=get_field($name,$id);
        if ($value!==null && $value!==false && $value!=='') return $value;
    }
    $value=get_post_meta((int)$id,$name,true);
    $value=($value!==null && $value!==false && $value!=='') ? $value : $default;
    if(get_post_type((int)$id)==='slt_tour')$value=slt_translate_tour_field($name,(int)$id,$value);
    return $value;
}
function slt_site_option(string $name,$default=null) {
    if (function_exists('get_field')) {
        $value=get_field($name,'option');
        if ($value!==null && $value!==false && $value!=='') return $value;
    }
    $settings=get_option('slt_settings',[]);
    return array_key_exists($name,$settings) && $settings[$name]!=='' ? $settings[$name] : $default;
}
function slt_price_label(int $post_id): string {
    $basis=slt_field('price_basis',$post_id,'person');
    $price=slt_field('price_from',$post_id,null);
    if ($basis==='request' || !$price) return slt_t('price.request','Prix sur demande');
    $suffix=['person'=>slt_t('price.person',' / personne'),'couple'=>slt_t('price.couple',' / couple'),'trip'=>slt_t('price.trip',' / voyage')][$basis]??'';
    $currency=slt_site_option('currency','EUR');
    $symbol=['EUR'=>'€','USD'=>'$','GBP'=>'£'][$currency]??$currency.' ';
    return sprintf('%s %s%s%s',slt_t('price.from','À partir de'),$symbol,number_format_i18n((float)$price,0),$suffix);
}
function slt_render_tour_card(int $post_id): void {
    $days=(int)slt_field('duration_days',$post_id,0);
    $tagline=(string)slt_field('short_tagline',$post_id,get_the_excerpt($post_id));
    $fallback=(string)slt_field('demo_image_url',$post_id,'https://images.unsplash.com/photo-1612862862126-865765df2ded?auto=format&fit=crop&w=1400&q=82'); ?>
    <article class="tour-card">
        <a class="tour-card__image" href="<?php echo esc_url(get_permalink($post_id)); ?>">
            <?php if(has_post_thumbnail($post_id)): echo get_the_post_thumbnail($post_id,'large',['loading'=>'lazy']); else: ?><img src="<?php echo esc_url($fallback); ?>" alt="<?php echo esc_attr(get_the_title($post_id)); ?>" loading="lazy"><?php endif; ?>
        </a>
        <div class="tour-card__body">
            <?php if($days): ?><div class="eyebrow"><?php echo esc_html($days.' '.slt_t('tour.days','jours')); ?></div><?php endif; ?>
            <h3><a href="<?php echo esc_url(get_permalink($post_id)); ?>"><?php echo esc_html(get_the_title($post_id)); ?></a></h3>
            <?php if($tagline): ?><p><?php echo esc_html($tagline); ?></p><?php endif; ?>
            <div class="tour-card__footer"><strong><?php echo esc_html(slt_price_label($post_id)); ?></strong><a class="text-link" href="<?php echo esc_url(get_permalink($post_id)); ?>"><?php echo esc_html(slt_t('card.view','Voir le circuit →')); ?></a></div>
        </div>
    </article>
<?php }

