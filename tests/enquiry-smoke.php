<?php
// CLI only: isolated form-handler regression checks; never touches a real site or inbox.
if (PHP_SAPI !== 'cli') exit;
if (!isset($argv[1])) {
    foreach (['success','storage-error','storage-zero','mail-failed','invalid-method','invalid-nonce','invalid-tour','array-field'] as $case) {
        passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg(__FILE__).' '.escapeshellarg($case),$code);
        if ($code) exit($code);
    }
    exit;
}
define('ABSPATH',__DIR__);
$case=$argv[1];
function check($condition,string $message): void {
    if (!$condition) {
        fwrite(STDERR,$GLOBALS['case'].': '.$message.PHP_EOL);
        exit(1);
    }
}
function add_action(...$ignored) {}
function add_filter(...$ignored) {}
function add_shortcode(...$ignored) {}
function register_activation_hook(...$ignored) {}
function register_deactivation_hook(...$ignored) {}
function wp_unslash($value) { return stripslashes($value); }
function wp_slash($value) { return is_array($value)?array_map('wp_slash',$value): (is_string($value)?addslashes($value):$value); }
function sanitize_text_field($value) { return trim(strip_tags($value)); }
function sanitize_textarea_field($value) { return sanitize_text_field($value); }
function sanitize_email($value) { return trim($value); }
function is_email($value) { return filter_var($value,FILTER_VALIDATE_EMAIL); }
function absint($value) { return abs((int)$value); }
function wp_verify_nonce($value,$action) { return $value==='valid' && $action==='slt_submit_enquiry'; }
function get_post_type($id) { return 'page'; }
function get_post_status($id) { return 'publish'; }
function get_option($key,$default=[]) { return $key==='admin_email'?'admin@example.test':['business_email'=>'quotes@example.test']; }
function is_wp_error($value) { return $value instanceof RuntimeException; }
function wp_get_referer() { return 'https://example.test/?page_id=6&lang=en'; }
function nocache_headers() { $GLOBALS['nocache']=true; }
function add_query_arg($key,$value,$url) { return $url.'&'.$key.'='.$value; }
function wp_die($message,$title,$args) {
    $expected=['invalid-method'=>403,'invalid-nonce'=>403,'invalid-tour'=>400,'array-field'=>400];
    check(($expected[$GLOBALS['case']]??null)===$args['response'],'unexpected rejection');
    echo $GLOBALS['case'].": OK\n";
    exit;
}
function wp_insert_post($post,$errors) {
    check($errors===true && $post['post_type']==='slt_enquiry','incorrect write');
    check($post['meta_input']['_slt_email']==='test@example.test' && $post['meta_input']['_slt_adults']===2,'required data not preserved');
    check(wp_unslash($post['meta_input']['_slt_message'])==="We're flexible",'message altered');
    return match ($GLOBALS['case']) { 'storage-error'=>new RuntimeException('save failed'), 'storage-zero'=>0, default=>101 };
}
function wp_mail($to,$subject,$body,$headers) {
    check(in_array($GLOBALS['case'],['success','mail-failed'],true),'unexpected mail attempt');
    check($to==='quotes@example.test' && $headers===['Reply-To: test@example.test'],'wrong routing');
    $GLOBALS['mail_attempted']=true;
    return $GLOBALS['case']!=='mail-failed';
}
function update_post_meta($id,$key,$value) {
    check($id===101 && $key==='_slt_notification_status','unexpected notification state field');
    check($value===($GLOBALS['case']==='mail-failed'?'failed':'accepted'),'wrong notification state');
    $GLOBALS['mail_status_recorded']=true;
}
function wp_safe_redirect($url,$status) {
    $success=in_array($GLOBALS['case'],['success','mail-failed'],true);
    check($status===303 && !empty($GLOBALS['nocache']),'missing no-cache POST redirect');
    check($url==='https://example.test/?page_id=6&lang=en&enquiry='.($success?'success':'error'),'wrong return URL or state');
    check(!empty($GLOBALS['mail_attempted'])===$success && !empty($GLOBALS['mail_status_recorded'])===$success,'mail handling mismatch');
    echo $GLOBALS['case'].": OK\n";
    return true;
}
require __DIR__.'/../wp-content/plugins/slt-core/slt-core.php';
$_SERVER['REQUEST_METHOD']=$case==='invalid-method'?'GET':'POST';
$_POST=['name'=>'Launch QA','email'=>'test@example.test','privacy'=>'1','adults'=>'2','message'=>wp_slash("We're flexible"),
    'slt_nonce'=>$case==='invalid-nonce'?'wrong':'valid','tour_id'=>$case==='invalid-tour'?'6':'0'];
if ($case==='array-field') $_POST['email']=['unexpected'];
SLT_Core::submit();
