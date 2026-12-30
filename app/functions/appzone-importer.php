<?php
/**
 * AppZone Smart App Importer
 * Imports public Google Play listing metadata into a draft software post.
 */
if (!defined('ABSPATH')) exit;

add_action('admin_menu', 'appzone_register_importer_page');
function appzone_register_importer_page() {
    add_submenu_page(
        'edit.php?post_type=software',
        'مستورد التطبيقات الذكي',
        'استيراد تطبيق',
        'edit_posts',
        'appzone-smart-importer',
        'appzone_render_importer_page'
    );
}

function appzone_render_importer_page() {
    if (!current_user_can('edit_posts')) return;
    $result = null;
    if (!empty($_POST['appzone_import_submit'])) {
        check_admin_referer('appzone_import_app', 'appzone_import_nonce');
        $url = isset($_POST['play_url']) ? esc_url_raw(trim(wp_unslash($_POST['play_url']))) : '';
        $result = appzone_import_from_google_play($url);
    }
    ?>
    <div class="wrap" dir="rtl">
      <h1>مستورد التطبيقات الذكي – AppZone</h1>
      <p>ضع رابط التطبيق من Google Play لاستخراج بيانات صفحة المتجر وتجهيز مسودة داخل WordPress.</p>
      <?php if (is_array($result)): ?>
        <div class="notice <?php echo !empty($result['success']) ? 'notice-success' : 'notice-error'; ?> is-dismissible"><p><?php echo esc_html($result['message']); ?></p>
          <?php if (!empty($result['edit_url'])): ?><p><a class="button button-primary" href="<?php echo esc_url($result['edit_url']); ?>">فتح المسودة ومراجعتها</a></p><?php endif; ?>
        </div>
      <?php endif; ?>
      <div style="max-width:780px;background:#fff;padding:24px;border:1px solid #dcdcde;border-radius:12px;margin-top:20px">
        <form method="post">
          <?php wp_nonce_field('appzone_import_app', 'appzone_import_nonce'); ?>
          <label for="appzone-play-url"><strong>رابط التطبيق في Google Play</strong></label>
          <p><input id="appzone-play-url" name="play_url" type="url" required class="large-text" placeholder="https://play.google.com/store/apps/details?id=com.example.app"></p>
          <p class="description">سيتم إنشاء مسودة فقط؛ لن يتم النشر تلقائياً. تأكد من حقوق استخدام الصور والوصف قبل النشر.</p>
          <p><button type="submit" name="appzone_import_submit" value="1" class="button button-primary button-hero">استخراج البيانات وإنشاء مسودة</button></p>
        </form>
      </div>
      <div style="max-width:780px;margin-top:18px;background:#fff;padding:20px;border:1px solid #dcdcde;border-radius:12px">
        <h2>مصدر ملف APK</h2>
        <p>لا توفر Google واجهة عامة مدعومة لتنزيل ملفات APK الخاصة بتطبيقات المطورين الآخرين. سيبحث الإصدار التالي عن مصدر توزيع رسمي أو مستودع موثوق، ولن يعرض رابط APK على أنه موثوق قبل التحقق من الحزمة والتوقيع والبصمة.</p>
        <p><strong>الحالة الحالية:</strong> استيراد بيانات المتجر وإنشاء المسودة. لم يتم تنزيل APK تلقائياً بعد.</p>
      </div>
    </div>
    <?php
}

function appzone_import_from_google_play($url) {
    if (!$url || !wp_http_validate_url($url)) {
        return ['success' => false, 'message' => 'الرابط غير صالح.'];
    }
    $parts = wp_parse_url($url);
    if (empty($parts['host']) || !in_array(strtolower($parts['host']), ['play.google.com', 'www.play.google.com'], true) || ($parts['path'] ?? '') !== '/store/apps/details') {
        return ['success' => false, 'message' => 'أدخل رابط صفحة تطبيق من Google Play فقط.'];
    }
    parse_str($parts['query'] ?? '', $query);
    $package = isset($query['id']) ? sanitize_text_field($query['id']) : '';
    if (!$package || !preg_match('/^[A-Za-z0-9_]+(?:\.[A-Za-z0-9_]+)+$/', $package)) {
        return ['success' => false, 'message' => 'لم يتم العثور على معرّف الحزمة في الرابط.'];
    }

    $request = wp_remote_get('https://play.google.com/store/apps/details?id=' . rawurlencode($package) . '&hl=en&gl=US', [
        'timeout' => 20,
        'redirection' => 3,
        'headers' => ['User-Agent' => 'Mozilla/5.0 (compatible; AppZoneImporter/1.0)']
    ]);
    if (is_wp_error($request)) return ['success' => false, 'message' => 'تعذر الاتصال بصفحة Google Play: ' . $request->get_error_message()];
    if (wp_remote_retrieve_response_code($request) !== 200) return ['success' => false, 'message' => 'لم يتمكن المستورد من قراءة صفحة التطبيق. قد تكون الصفحة غير متاحة أو محجوبة.'];

    $html = wp_remote_retrieve_body($request);
    $meta = [];
    if (preg_match_all('/<meta\s+[^>]*(?:property|name)=["\']([^"\']+)["\'][^>]*content=["\']([^"\']*)["\'][^>]*>/i', $html, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $match) $meta[strtolower($match[1])] = html_entity_decode($match[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
    if (preg_match_all('/<meta\s+[^>]*content=["\']([^"\']*)["\'][^>]*(?:property|name)=["\']([^"\']+)["\'][^>]*>/i', $html, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $match) $meta[strtolower($match[2])] = html_entity_decode($match[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    $title = sanitize_text_field($meta['og:title'] ?? '');
    $description = wp_kses_post($meta['og:description'] ?? '');
    $image = esc_url_raw($meta['og:image'] ?? '');
    if (!$title) return ['success' => false, 'message' => 'لم نستطع استخراج اسم التطبيق. قد تكون Google غيّرت بنية الصفحة أو منعت الطلب.'];

    $post_id = wp_insert_post([
        'post_type' => 'software',
        'post_status' => 'draft',
        'post_title' => $title,
        'post_content' => $description,
    ], true);
    if (is_wp_error($post_id)) return ['success' => false, 'message' => 'فشل إنشاء المسودة: ' . $post_id->get_error_message()];

    update_post_meta($post_id, 'soft_post_type', 'software');
    update_post_meta($post_id, 'soft_system', 'android');
    update_post_meta($post_id, 'appzone_package_id', $package);
    update_post_meta($post_id, 'appzone_source_url', esc_url_raw($url));
    update_post_meta($post_id, 'appzone_import_source', 'google_play');
    update_post_meta($post_id, 'appzone_imported_at', current_time('mysql'));

    if ($image && function_exists('media_sideload_image')) {
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';
        $attachment_id = media_sideload_image($image, $post_id, $title, 'id');
        if (!is_wp_error($attachment_id)) set_post_thumbnail($post_id, $attachment_id);
    }

    return [
        'success' => true,
        'message' => 'تم إنشاء مسودة التطبيق. راجع البيانات والصورة وأكمل حقول SoftDown قبل النشر.',
        'edit_url' => get_edit_post_link($post_id, 'raw')
    ];
}
