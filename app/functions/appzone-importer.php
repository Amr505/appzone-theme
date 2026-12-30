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

    $request = wp_remote_get('https://play.google.com/store/apps/details?id=' . rawurlencode($package) . '&hl=ar&gl=US', [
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

    // Parse structured metadata first; Google Play does not expose every field consistently.
    $structured = appzone_parse_play_structured_data($html);
    $title = sanitize_text_field($meta['og:title'] ?? ($structured['name'] ?? ''));
    $description = wp_kses_post($meta['og:description'] ?? ($structured['description'] ?? ''));
    $image = esc_url_raw($meta['og:image'] ?? ($structured['image'] ?? ''));
    $author = sanitize_text_field($structured['author'] ?? appzone_extract_play_value($html, ['author']));
    $version = sanitize_text_field($structured['version'] ?? appzone_extract_play_value($html, ['softwareVersion', 'version']));
    $release = $structured['date'] ?? appzone_extract_play_value($html, ['datePublished', 'uploadDate']);
    $website = esc_url_raw($structured['website'] ?? appzone_extract_developer_website($html));
    $size = sanitize_text_field($structured['size'] ?? appzone_extract_play_value($html, ['fileSize']));
    $language = $structured['language'] ?? [];
    $screenshots = $structured['screenshots'] ?? [];
    if (empty($screenshots)) $screenshots = appzone_extract_play_screenshots($html, $image);
    if (!$title) return ['success' => false, 'message' => 'لم نستطع استخراج اسم التطبيق. قد تكون Google غيّرت بنية الصفحة أو منعت الطلب.'];

    // Avoid creating a second post for the same Play Store package.
    $existing = get_posts([
        'post_type' => 'software', 'post_status' => ['draft', 'publish', 'pending', 'private'],
        'posts_per_page' => 1, 'fields' => 'ids',
        'meta_key' => 'appzone_package_id', 'meta_value' => $package,
    ]);
    if (!empty($existing)) {
        return ['success' => false, 'message' => 'هذا التطبيق مستورد مسبقاً. افتح المسودة/البرنامج الموجود وعدّل بياناته بدلاً من إنشاء نسخة مكررة.', 'edit_url' => get_edit_post_link((int) $existing[0], 'raw')];
    }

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

    // SoftDown's image fields store attachment URLs in software_infos.
    $logo_url = '';
    $screenshot_urls = [];
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    if ($image) {
        $attachment_id = media_sideload_image($image, $post_id, $title, 'id');
        if (!is_wp_error($attachment_id)) {
            set_post_thumbnail($post_id, $attachment_id);
            $logo_url = wp_get_attachment_url($attachment_id);
        }
    }
    foreach (array_slice(array_unique((array) $screenshots), 0, 12) as $shot_url) {
        $shot_url = esc_url_raw($shot_url);
        if (!$shot_url || $shot_url === $image || !wp_http_validate_url($shot_url)) continue;
        $shot_id = media_sideload_image($shot_url, $post_id, $title . ' screenshot', 'id');
        if (!is_wp_error($shot_id)) $screenshot_urls[] = wp_get_attachment_url($shot_id);
    }

    $software_infos = [
        'name' => $title,
        'package_id' => $package,
        'author' => sanitize_text_field($author),
        'website' => esc_url_raw($website),
        'release' => appzone_normalize_date($release),
        'version' => sanitize_text_field($version),
        'size' => sanitize_text_field($size),
        'license' => 'free',
        'system' => 'android',
        'schema_type' => 'MobileApplication',
        'category_schema' => 'UtilitiesApplication',
        'os' => [['option' => 'Android']],
        'language' => array_map(function($lang) { return ['option' => sanitize_text_field($lang)]; }, (array) $language),
        'logo' => $logo_url,
        'screenshots' => $screenshot_urls,
        'links' => [],
        'versions' => [],
    ];
    // Do not overwrite absent values with fabricated metadata; keep only populated fields
    // except the core defaults required by the SoftDown editor.
    $software_infos = array_filter($software_infos, function($value, $key) {
        if (in_array($key, ['name', 'package_id', 'license', 'system', 'schema_type', 'category_schema', 'os', 'language', 'screenshots', 'links', 'versions'], true)) return true;
        return $value !== '' && $value !== null;
    }, ARRAY_FILTER_USE_BOTH);
    update_post_meta($post_id, 'software_infos', $software_infos);

    // Link the developer term and store its numeric ID for SoftDown's developer selector.
    if ($author && taxonomy_exists('developer')) {
        $term = term_exists($author, 'developer');
        if (!$term) {
            $term = wp_insert_term($author, 'developer');
        }

        if (!is_wp_error($term)) {
            $developer_id = is_array($term)
                ? (int) ($term['term_id'] ?? 0)
                : (int) $term;

            if ($developer_id > 0) {
                wp_set_object_terms($post_id, [$developer_id], 'developer', false);

                // The metabox expects a term ID when the developer selector is enabled.
                if (function_exists('soft_option') && soft_option('enable_developer')) {
                    $software_infos['developer'] = $developer_id;
                    update_post_meta($post_id, 'software_infos', $software_infos);
                }
            }
        }
    }

    return [
        'success' => true,
        'message' => 'تم إنشاء المسودة. تم استيراد البيانات المتاحة من صفحة المتجر؛ قد تبقى بعض الحقول فارغة إذا لم تعرضها Google Play علناً.',
        'edit_url' => get_edit_post_link($post_id, 'raw')
    ];
}



/** Extract the developer's official website from the dedicated Google Play link. */
function appzone_extract_developer_website($html) {
    if (!preg_match_all('/<a\b[^>]*\bhref\s*=\s*(["\'])(.*?)\1[^>]*>(.*?)<\/a>/is', $html, $matches, PREG_SET_ORDER)) {
        return '';
    }

    foreach ($matches as $match) {
        $label = trim(wp_strip_all_tags(html_entity_decode($match[3], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if (!preg_match('/(?:website|الموقع الإلكتروني|موقع الويب)/iu', $label)) continue;

        $href = html_entity_decode(trim($match[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $parts = wp_parse_url($href);

        if (!empty($parts['query'])) {
            parse_str($parts['query'], $query);
            if (!empty($query['q'])) {
                $href = $query['q'];
            } elseif (!empty($query['url'])) {
                $href = $query['url'];
            }
        }

        if (wp_http_validate_url($href)) {
            return esc_url_raw($href);
        }
    }

    return '';
}

/** Read JSON-LD and page metadata into normalized Google Play fields. */
function appzone_parse_play_structured_data($html) {
    $out = ['screenshots' => [], 'language' => []];
    if (preg_match_all('/<script[^>]*type=["\\']application\\/ld\\+json["\\'][^>]*>(.*?)<\\/script>/is', $html, $blocks)) {
        foreach ($blocks[1] as $block) {
            $data = json_decode(html_entity_decode(trim($block), ENT_QUOTES | ENT_HTML5, 'UTF-8'), true);
            if (is_array($data)) appzone_walk_play_data($data, $out);
        }
    }
    return $out;
}

function appzone_walk_play_data($data, &$out) {
    if (!is_array($data)) return;
    foreach ($data as $key => $value) {
        $k = strtolower((string) $key);
        if (is_array($value)) {
            if ($k === 'author' && !empty($value['name'])) {
                $out['author'] = $value['name'];
                if (!empty($value['url'])) $out['website'] = $value['url'];
            } elseif ($k === 'publisher' && !empty($value['name']) && empty($out['author'])) {
                $out['author'] = $value['name'];
            } elseif ($k === 'developer' && !empty($value['name'])) {
                $out['author'] = $value['name'];
                if (!empty($value['url'])) $out['website'] = $value['url'];
            } elseif ($k === 'screenshot' || $k === 'screenshots') {
                foreach ($value as $item) {
                    $url = is_array($item) ? ($item['url'] ?? ($item['contentUrl'] ?? '')) : $item;
                    if (is_string($url) && preg_match('#^https?://#i', $url)) $out['screenshots'][] = $url;
                }
            } elseif ($k === 'image') {
                $url = is_array($value) ? ($value['url'] ?? '') : $value;
                if (is_string($url) && preg_match('#^https?://#i', $url) && empty($out['image'])) $out['image'] = $url;
            } elseif ($k === 'inLanguage') {
                foreach ((array) $value as $item) if (is_string($item)) $out['language'][] = $item;
            }
            appzone_walk_play_data($value, $out);
            continue;
        }
        if (!is_string($value) && !is_numeric($value)) continue;
        $value = trim((string) $value);
        if ($value === '') continue;
        if ($k === 'name' && empty($out['name'])) $out['name'] = $value;
        if ($k === 'description' && empty($out['description'])) $out['description'] = $value;
        if ($k === 'softwareversion' || $k === 'version') $out['version'] = $value;
        if ($k === 'filesize') $out['size'] = $value;
        if ($k === 'datepublished' || $k === 'uploaddate') $out['date'] = $value;
        if ($k === 'inlanguage') $out['language'][] = $value;
        if ($k === 'author' && empty($out['author'])) $out['author'] = $value;
    }
    $out['screenshots'] = array_values(array_unique($out['screenshots']));
    $out['language'] = array_values(array_unique($out['language']));
}

/** Fallback: collect Google Play CDN image URLs, including lazy-loaded screenshots. */
function appzone_extract_play_screenshots($html, $icon = '') {
    $found = [];

    if (preg_match_all('/<(?:img|meta)\b[^>]*>/i', $html, $tags)) {
        foreach ($tags[0] as $tag) {
            $candidates = [];

            if (preg_match_all('/\b(?:src|data-src|data-original|content)\s*=\s*(["\'])(.*?)\1/is', $tag, $attrs, PREG_SET_ORDER)) {
                foreach ($attrs as $attr) {
                    $candidates[] = $attr[2];
                }
            }

            if (preg_match('/\bsrcset\s*=\s*(["\'])(.*?)\1/is', $tag, $srcset)) {
                $first = trim(explode(',', $srcset[2])[0]);
                $first = preg_replace('/\s+\d+(?:\.\d+)?[wx]$/i', '', $first);
                if ($first !== '') $candidates[] = $first;
            }

            foreach ($candidates as $url) {
                $url = html_entity_decode(trim($url), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if (strpos($url, 'play-lh.googleusercontent.com') === false) continue;
                if ($icon && $url === $icon) continue;
                if (wp_http_validate_url($url)) $found[] = $url;
            }
        }
    }

    return array_slice(array_values(array_unique($found)), 0, 12);
}

/** Extract a public metadata value from the Google Play HTML when present. */
function appzone_extract_play_value($html, $keys) {
    foreach ((array) $keys as $key) {
        $quoted = preg_quote($key, '/');
        $patterns = [
            '/<(?:meta|[^>]+)\\b(?:itemprop|property|name)=["\\\']' . $quoted . '["\\\'][^>]*\\bcontent=["\\\']([^"\\\']*)["\\\']/i',
            '/<(?:meta|[^>]+)\\bcontent=["\\\']([^"\\\']*)["\\\'][^>]*\\b(?:itemprop|property|name)=["\\\']' . $quoted . '["\\\']/i',
        ];
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $html, $m)) return html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
    }
    return '';
}

/** Convert a supported store date to the HTML date input format. */
function appzone_normalize_date($value) {
    if (!$value) return '';
    $timestamp = strtotime($value);
    return $timestamp ? gmdate('Y-m-d', $timestamp) : '';
}
