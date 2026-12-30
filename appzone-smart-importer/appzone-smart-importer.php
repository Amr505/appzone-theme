<?php
/**
 * Plugin Name: AppZone Smart Importer
 * Description: Imports public Google Play listing details into SoftDown software drafts.
 * Version: 1.3.0
 * Author: AppZone
 * Text Domain: appzone-smart-importer
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('AppZone_Smart_Importer')) {
    final class AppZone_Smart_Importer {
        const VERSION = '1.3.0';
        const NONCE_ACTION = 'appzone_si_import';
        const META_PACKAGE = 'appzone_package_id';

        public static function init() {
            add_action('admin_menu', array(__CLASS__, 'register_menu'), 99);
            add_action('admin_post_appzone_si_import', array(__CLASS__, 'handle_import'));
        }

        public static function register_menu() {
            if (!post_type_exists('software')) {
                return;
            }

            add_submenu_page(
                'edit.php?post_type=software',
                'AppZone Smart Importer',
                'استيراد تطبيق',
                'edit_posts',
                'appzone-smart-importer',
                array(__CLASS__, 'render_page')
            );
        }

        public static function render_page() {
            if (!current_user_can('edit_posts')) {
                return;
            }

            $status = isset($_GET['appzone_si_status']) ? sanitize_key(wp_unslash($_GET['appzone_si_status'])) : '';
            $message = isset($_GET['appzone_si_message']) ? sanitize_text_field(wp_unslash($_GET['appzone_si_message'])) : '';
            ?>
            <div class="wrap" dir="rtl">
                <h1>AppZone Smart Importer</h1>
                <p>أدخل رابط التطبيق من Google Play لاستيراد البيانات المتاحة وإنشاء مسودة في قسم التطبيقات.</p>
                <?php if ($message !== '') : ?>
                    <div class="notice <?php echo $status === 'success' ? 'notice-success' : 'notice-error'; ?> is-dismissible">
                        <p><?php echo esc_html($message); ?></p>
                        <?php if (!empty($_GET['appzone_si_edit'])) : ?>
                            <p><a class="button button-primary" href="<?php echo esc_url(wp_unslash($_GET['appzone_si_edit'])); ?>">فتح المسودة ومراجعتها</a></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <div style="max-width:760px;background:#fff;padding:24px;border:1px solid #dcdcde;border-radius:10px;margin-top:18px">
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="appzone_si_import">
                        <?php wp_nonce_field(self::NONCE_ACTION, 'appzone_si_nonce'); ?>
                        <label for="appzone-si-play-url"><strong>رابط التطبيق في Google Play</strong></label>
                        <p>
                            <input id="appzone-si-play-url" name="play_url" type="url" required class="large-text"
                                placeholder="https://play.google.com/store/apps/details?id=com.example.app">
                        </p>
                        <p class="description">سيتم إنشاء مسودة فقط. راجع البيانات والصور وحقوق استخدامها قبل النشر.</p>
                        <?php submit_button('استخراج البيانات وإنشاء مسودة'); ?>
                    </form>
                </div>
                <div style="max-width:760px;margin-top:18px">
                    <p><strong>ملاحظة:</strong> هذه النسخة تستورد بيانات صفحة المتجر العامة فقط. لا تقوم بتنزيل ملفات APK تلقائياً.</p>
                </div>
            </div>
            <?php
        }

        public static function handle_import() {
            if (!current_user_can('edit_posts')) {
                wp_die('ليس لديك صلاحية لتنفيذ هذا الإجراء.');
            }

            check_admin_referer(self::NONCE_ACTION, 'appzone_si_nonce');

            $url = isset($_POST['play_url']) ? esc_url_raw(trim(wp_unslash($_POST['play_url']))) : '';
            $result = self::import_from_google_play($url);

            $args = array(
                'post_type' => 'software',
                'page' => 'appzone-smart-importer',
                'appzone_si_status' => !empty($result['success']) ? 'success' : 'error',
                'appzone_si_message' => isset($result['message']) ? $result['message'] : 'تعذر إكمال عملية الاستيراد.'
            );

            if (!empty($result['edit_url'])) {
                $args['appzone_si_edit'] = esc_url_raw($result['edit_url']);
            }

            $redirect = add_query_arg($args, admin_url('edit.php'));
            wp_safe_redirect($redirect);
            exit;
        }

        private static function import_from_google_play($url) {
            if (!$url || !wp_http_validate_url($url)) {
                return array('success' => false, 'message' => 'الرابط غير صالح.');
            }

            $parts = wp_parse_url($url);
            $host = isset($parts['host']) ? strtolower($parts['host']) : '';
            $path = isset($parts['path']) ? $parts['path'] : '';

            if (!in_array($host, array('play.google.com', 'www.play.google.com'), true) || $path !== '/store/apps/details') {
                return array('success' => false, 'message' => 'أدخل رابط صفحة تطبيق من Google Play فقط.');
            }

            $query = array();
            parse_str(isset($parts['query']) ? $parts['query'] : '', $query);
            $package = isset($query['id']) ? sanitize_text_field($query['id']) : '';

            if (!$package || !preg_match('/^[A-Za-z0-9_]+(?:\.[A-Za-z0-9_]+)+$/', $package)) {
                return array('success' => false, 'message' => 'لم يتم العثور على معرّف الحزمة في الرابط.');
            }

            $existing = get_posts(array(
                'post_type' => 'software',
                'post_status' => array('draft', 'publish', 'pending', 'private'),
                'posts_per_page' => 1,
                'fields' => 'ids',
                'meta_key' => self::META_PACKAGE,
                'meta_value' => $package
            ));

            if (!empty($existing)) {
                return array(
                    'success' => false,
                    'message' => 'هذا التطبيق مستورد مسبقاً. لم يتم إنشاء نسخة مكررة.',
                    'edit_url' => get_edit_post_link((int) $existing[0], 'raw')
                );
            }

            $play_url = 'https://play.google.com/store/apps/details?id=' . rawurlencode($package) . '&hl=en&gl=US';
            $response = wp_remote_get($play_url, array(
                'timeout' => 20,
                'redirection' => 3,
                'headers' => array('User-Agent' => 'Mozilla/5.0 (compatible; AppZoneSmartImporter/1.0)')
            ));

            if (is_wp_error($response)) {
                return array('success' => false, 'message' => 'تعذر الاتصال بصفحة Google Play: ' . $response->get_error_message());
            }

            if ((int) wp_remote_retrieve_response_code($response) !== 200) {
                return array('success' => false, 'message' => 'لم يتمكن المستورد من قراءة صفحة التطبيق. قد تكون الصفحة غير متاحة أو محجوبة.');
            }

            $html = wp_remote_retrieve_body($response);
            if (!is_string($html) || $html === '') {
                return array('success' => false, 'message' => 'صفحة Google Play فارغة أو غير متاحة.');
            }

            $data = self::parse_listing($html);
            if (empty($data['version']) || empty($data['size'])) {
                $fallback = self::lookup_uptodown_metadata($package);
                if (!empty($fallback['version']) && empty($data['version'])) {
                    $data['version'] = $fallback['version'];
                    $data['version_source'] = $fallback['source'];
                }
                if (!empty($fallback['size']) && empty($data['size'])) {
                    $data['size'] = $fallback['size'];
                    $data['size_source'] = $fallback['source'];
                }
            }
            if (empty($data['title'])) {
                return array('success' => false, 'message' => 'لم نستطع استخراج اسم التطبيق من صفحة المتجر.');
            }

            $post_id = wp_insert_post(array(
                'post_type' => 'software',
                'post_status' => 'draft',
                'post_title' => $data['title'],
                'post_content' => $data['description']
            ), true);

            if (is_wp_error($post_id)) {
                return array('success' => false, 'message' => 'فشل إنشاء المسودة: ' . $post_id->get_error_message());
            }

            update_post_meta($post_id, 'soft_post_type', 'software');
            update_post_meta($post_id, 'soft_system', 'android');
            update_post_meta($post_id, self::META_PACKAGE, $package);
            update_post_meta($post_id, 'appzone_source_url', esc_url_raw($url));
            update_post_meta($post_id, 'appzone_import_source', 'google_play');
            update_post_meta($post_id, 'appzone_imported_at', current_time('mysql'));

            $logo_url = '';
            $screenshots = array();
            $media_report = array('icon_found' => !empty($data['image']), 'icon_saved' => false, 'screenshots_found' => count($data['screenshots']), 'screenshots_saved' => 0, 'media_errors' => array());
            self::load_media_helpers();

            if (!empty($data['image'])) {
                $logo_id = self::download_image_to_media($data['image'], $post_id, $data['title'] . ' icon');
                if (!is_wp_error($logo_id)) {
                    set_post_thumbnail($post_id, $logo_id);
                    $logo_url = wp_get_attachment_url($logo_id);
                    $media_report['icon_saved'] = (bool) $logo_url;
                } else {
                    $media_report['media_errors'][] = 'الأيقونة: ' . $logo_id->get_error_message();
                }
            }

            foreach (array_slice(array_unique($data['screenshots']), 0, 12) as $shot_url) {
                if (!$shot_url || $shot_url === $data['image'] || !wp_http_validate_url($shot_url)) {
                    continue;
                }
                $shot_id = self::download_image_to_media($shot_url, $post_id, $data['title'] . ' screenshot');
                if (!is_wp_error($shot_id)) {
                    $local_url = wp_get_attachment_url($shot_id);
                    if ($local_url) {
                        $screenshots[] = $local_url;
                        $media_report['screenshots_saved']++;
                    }
                } else {
                    $media_report['media_errors'][] = 'لقطة شاشة: ' . $shot_id->get_error_message();
                }
            }
            update_post_meta($post_id, 'appzone_media_import_report', $media_report);

            $software_infos = array(
                'name' => $data['title'],
                'package_id' => $package,
                'author' => $data['author'],
                'website' => $data['website'],
                'release' => self::normalize_date($data['date']),
                'version' => $data['version'],
                'size' => $data['size'],
                'license' => 'free',
                'system' => 'android',
                'schema_type' => 'MobileApplication',
                'category_schema' => 'UtilitiesApplication',
                'os' => array(array('option' => 'Android')),
                'language' => array(),
                'logo' => $logo_url,
                'screenshots' => $screenshots,
                'links' => array(),
                'versions' => array()
            );

            foreach ($software_infos as $key => $value) {
                if (in_array($key, array('name', 'package_id', 'license', 'system', 'schema_type', 'category_schema', 'os', 'language', 'screenshots', 'links', 'versions'), true)) {
                    continue;
                }
                if ($value === '' || $value === null) {
                    unset($software_infos[$key]);
                }
            }

            update_post_meta($post_id, 'software_infos', $software_infos);
            update_post_meta($post_id, 'appzone_field_sources', array(
                'version' => !empty($data['version_source']) ? $data['version_source'] : (!empty($data['version']) ? 'Google Play page' : 'not_found'),
                'size' => !empty($data['size_source']) ? $data['size_source'] : (!empty($data['size']) ? 'Google Play page' : 'not_found')
            ));
            self::assign_developer($post_id, $data['author']);

            return array(
                'success' => true,
                'message' => 'تم إنشاء المسودة. الأيقونة: ' . ($media_report['icon_saved'] ? 'تم حفظها' : 'لم تُحفظ') . '، لقطات الشاشة: ' . (int) $media_report['screenshots_saved'] . '/' . (int) $media_report['screenshots_found'] . '. الإصدار: ' . (!empty($data['version']) ? $data['version'] : 'غير متاح') . '، الحجم: ' . (!empty($data['size']) ? $data['size'] : 'غير متاح') . '. راجع المسودة قبل النشر.',
                'edit_url' => get_edit_post_link($post_id, 'raw')
            );
        }

        private static function load_media_helpers() {
            if (!function_exists('media_sideload_image')) {
                require_once ABSPATH . 'wp-admin/includes/media.php';
            }
            if (!function_exists('download_url')) {
                require_once ABSPATH . 'wp-admin/includes/file.php';
            }
            if (!function_exists('wp_generate_attachment_metadata')) {
                require_once ABSPATH . 'wp-admin/includes/image.php';
            }
        }

        /** Download extensionless Google Play image URLs into the Media Library. */
        private static function download_image_to_media($url, $post_id, $description) {
            if (!wp_http_validate_url($url)) {
                return new WP_Error('appzone_invalid_image_url', 'رابط الصورة غير صالح.');
            }
            $parts = wp_parse_url($url);
            $host = isset($parts['host']) ? strtolower($parts['host']) : '';
            if (empty($parts['scheme']) || strtolower($parts['scheme']) !== 'https' || !preg_match('/(^|\\.)googleusercontent\\.com$/', $host)) {
                return new WP_Error('appzone_image_host', 'مصدر الصورة غير مسموح.');
            }
            $response = wp_remote_get($url, array('timeout' => 25, 'redirection' => 3, 'limit_response_size' => 12582912, 'headers' => array('User-Agent' => 'Mozilla/5.0 AppZoneSmartImporter/1.2')));
            if (is_wp_error($response)) return $response;
            if ((int) wp_remote_retrieve_response_code($response) !== 200) {
                return new WP_Error('appzone_image_http', 'استجابة الصورة HTTP ' . (int) wp_remote_retrieve_response_code($response));
            }
            $body = wp_remote_retrieve_body($response);
            if (!$body || strlen($body) > 12582912) return new WP_Error('appzone_image_size', 'الصورة فارغة أو تتجاوز الحد المسموح.');
            $image_info = function_exists('getimagesizefromstring') ? @getimagesizefromstring($body) : false;
            $mime = is_array($image_info) && !empty($image_info['mime']) ? strtolower($image_info['mime']) : '';
            $extensions = array('image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif');
            if (!isset($extensions[$mime])) return new WP_Error('appzone_image_type', 'نوع الملف ليس صورة مدعومة.');
            $upload = wp_upload_bits(sanitize_file_name($description . '.' . $extensions[$mime]), null, $body);
            if (!empty($upload['error'])) return new WP_Error('appzone_image_upload', $upload['error']);
            $attachment = array('post_mime_type' => $mime, 'post_title' => sanitize_text_field($description), 'post_content' => '', 'post_status' => 'inherit');
            $attachment_id = wp_insert_attachment($attachment, $upload['file'], $post_id, true);
            if (is_wp_error($attachment_id)) {
                @unlink($upload['file']);
                return $attachment_id;
            }
            $metadata = wp_generate_attachment_metadata($attachment_id, $upload['file']);
            if (is_array($metadata)) wp_update_attachment_metadata($attachment_id, $metadata);
            return $attachment_id;
        }

        /**
         * Search Uptodown and inspect candidate download pages until the exact package is found.
         * Search pages also contain unrelated navigation links, so never trust the first app link.
         */
        private static function lookup_uptodown_metadata($package) {
            $empty = array('version' => '', 'size' => '', 'source' => '');
            $search_url = add_query_arg('query', $package, 'https://en.uptodown.com/android/search');
            $headers = array('User-Agent' => 'Mozilla/5.0 (compatible; AppZoneSmartImporter/1.3)');
            $search_response = wp_remote_get($search_url, array('timeout' => 20, 'redirection' => 4, 'headers' => $headers));
            if (is_wp_error($search_response) || (int) wp_remote_retrieve_response_code($search_response) !== 200) {
                return $empty;
            }

            $search_html = wp_remote_retrieve_body($search_response);
            if (!is_string($search_html) || $search_html === '' || strpos($search_html, 'data-list-name="empty-search"') !== false) {
                return $empty;
            }

            // The search page includes unrelated app links in its header and recommendations.
            // Test each distinct Uptodown Android candidate and accept only an exact package match.
            if (!preg_match_all('#https?://([a-z0-9-]+)\\.en\\.uptodown\\.com/android#i', $search_html, $matches)) {
                return $empty;
            }

            $hosts = array_values(array_unique(array_map('strtolower', $matches[1])));
            foreach (array_slice($hosts, 0, 20) as $slug) {
                $download_url = 'https://' . $slug . '.en.uptodown.com/android/download';
                $response = wp_remote_get($download_url, array('timeout' => 20, 'redirection' => 4, 'headers' => $headers));
                if (is_wp_error($response) || (int) wp_remote_retrieve_response_code($response) !== 200) {
                    continue;
                }

                $html = wp_remote_retrieve_body($response);
                if (!is_string($html) || $html === '') {
                    continue;
                }

                // Convert layout boundaries to spaces before stripping tags so label/value pairs remain readable.
                $plain_html = preg_replace('/<\\/(?:p|div|li|tr|td|th|h[1-6])\\s*>/i', " ", $html);
                $plain = html_entity_decode(wp_strip_all_tags($plain_html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $plain = preg_replace('/\\s+/', ' ', $plain);

                // Uptodown's download page explicitly lists "Package Name | <package>".
                $package_pattern = '/Package Name\\s*(?:\\|\\s*)?' . preg_quote($package, '/') . '(?![A-Za-z0-9_.])/i';
                if (!preg_match($package_pattern, $plain)) {
                    continue;
                }

                $version = '';
                $size = '';
                if (preg_match('/Information about\\s+.{1,120}?\\s+([0-9]+(?:\\.[0-9A-Za-z]+){1,5})\\b/i', $plain, $version_match)) {
                    $version = trim($version_match[1]);
                }
                if (preg_match('/\\bSize\\b\\s*(?:\\|\\s*)?([0-9]+(?:\\.[0-9]+)?\\s*(?:KB|MB|GB))\\b/i', $plain, $size_match)) {
                    $size = trim($size_match[1]);
                }

                if ($version !== '' || $size !== '') {
                    $empty['version'] = $version;
                    $empty['size'] = $size;
                    $empty['source'] = 'Uptodown (exact package match; listed file variant)';
                    return $empty;
                }
            }

            return $empty;
        }

        private static function assign_developer($post_id, $author) {
            if (!$author || !taxonomy_exists('developer')) {
                return;
            }

            $term = term_exists($author, 'developer');
            if (!$term) {
                $term = wp_insert_term($author, 'developer');
            }
            if (is_wp_error($term) || !$term) {
                return;
            }

            $term_id = is_array($term) && isset($term['term_id']) ? (int) $term['term_id'] : (int) $term;
            if ($term_id < 1) {
                return;
            }

            wp_set_object_terms($post_id, array($term_id), 'developer', false);
            if (function_exists('soft_option') && soft_option('enable_developer')) {
                $infos = get_post_meta($post_id, 'software_infos', true);
                if (!is_array($infos)) {
                    $infos = array();
                }
                $infos['developer'] = $term_id;
                update_post_meta($post_id, 'software_infos', $infos);
            }
        }

        private static function parse_listing($html) {
            $meta = array();
            if (preg_match_all('/<meta\b[^>]*>/i', $html, $tags)) {
                foreach ($tags[0] as $tag) {
                    $attrs = self::parse_attributes($tag);
                    $key = '';
                    if (!empty($attrs['property'])) {
                        $key = strtolower($attrs['property']);
                    } elseif (!empty($attrs['name'])) {
                        $key = strtolower($attrs['name']);
                    } elseif (!empty($attrs['itemprop'])) {
                        $key = strtolower($attrs['itemprop']);
                    }
                    if ($key && isset($attrs['content'])) {
                        $meta[$key] = html_entity_decode($attrs['content'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    }
                }
            }

            $structured = array('name' => '', 'description' => '', 'image' => '', 'author' => '', 'version' => '', 'date' => '', 'size' => '', 'screenshots' => array(), 'website' => '');
            if (preg_match_all('/<script\b[^>]*type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is', $html, $blocks)) {
                foreach ($blocks[1] as $block) {
                    $json = json_decode(html_entity_decode(trim($block), ENT_QUOTES | ENT_HTML5, 'UTF-8'), true);
                    if (is_array($json)) {
                        self::walk_structured_data($json, $structured);
                    }
                }
            }

            // Google Play does not expose every field in JSON-LD on every locale.
            // Try stable embedded data keys when JSON-LD does not contain these fields.
            if (empty($structured['version'])) {
                $structured['version'] = self::extract_embedded_value($html, array('softwareVersion', 'currentVersion', 'version'));
            }
            if (empty($structured['size'])) {
                $structured['size'] = self::extract_embedded_value($html, array('fileSize', 'applicationSize', 'appSize', 'size'));
            }
            if (empty($structured['date'])) {
                $structured['date'] = self::extract_embedded_value($html, array('datePublished', 'uploadDate'));
            }

            $title = isset($meta['og:title']) ? $meta['og:title'] : '';
            if (!$title && !empty($structured['name'])) {
                $title = $structured['name'];
            }
            $description = isset($meta['og:description']) ? $meta['og:description'] : '';
            if (!$description && !empty($structured['description'])) {
                $description = $structured['description'];
            }
            $image = isset($meta['og:image']) ? $meta['og:image'] : (isset($meta['image']) ? $meta['image'] : '');
            if (!$image && !empty($structured['image'])) {
                $image = $structured['image'];
            }

            if (empty($structured['website'])) {
                $structured['website'] = self::extract_developer_website($html);
            }

            $screenshots = $structured['screenshots'];
            if (empty($screenshots)) {
                $screenshots = self::extract_screenshots($html, $image);
            }

            return array(
                'title' => sanitize_text_field($title),
                'description' => wp_kses_post($description),
                'image' => esc_url_raw($image),
                'author' => sanitize_text_field($structured['author']),
                'version' => sanitize_text_field($structured['version']),
                'date' => sanitize_text_field($structured['date']),
                'size' => sanitize_text_field($structured['size']),
                'website' => esc_url_raw($structured['website']),
                'screenshots' => $screenshots
            );
        }

        /**
         * Read scalar values embedded in Google's page data.
         * The keys are deliberately allow-listed to avoid guessing unrelated numbers.
         */
        private static function extract_embedded_value($html, $keys) {
            foreach ($keys as $key) {
                $quoted_key = preg_quote($key, '/');
                $pattern = "~[\"']" . $quoted_key . "[\"']\\s*:\\s*[\"']([^\"']{1,100})[\"']~i";
                if (preg_match($pattern, $html, $match)) {
                    $value = html_entity_decode(stripcslashes($match[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $value = trim(wp_strip_all_tags($value));
                    if ($value !== '') {
                        return sanitize_text_field($value);
                    }
                }
            }
            return '';
        }

        private static function parse_attributes($tag) {
            $attrs = array();
            if (preg_match_all('/([a-zA-Z_:][-a-zA-Z0-9_:.]*)\s*=\s*(["\'])(.*?)\2/s', $tag, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $attrs[strtolower($match[1])] = html_entity_decode($match[3], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                }
            }
            return $attrs;
        }

        private static function walk_structured_data($data, &$out) {
            if (!is_array($data)) {
                return;
            }

            foreach ($data as $key => $value) {
                $name = strtolower((string) $key);

                if (($name === 'author' || $name === 'developer' || $name === 'publisher') && is_array($value) && !empty($value['name'])) {
                    if (empty($out['author'])) {
                        $out['author'] = $value['name'];
                    }
                    if (empty($out['website']) && !empty($value['url'])) {
                        $out['website'] = $value['url'];
                    }
                } elseif (($name === 'screenshot' || $name === 'screenshots') && is_array($value)) {
                    foreach ($value as $item) {
                        $candidate = is_array($item) ? (isset($item['url']) ? $item['url'] : (isset($item['contentUrl']) ? $item['contentUrl'] : '')) : $item;
                        if (is_string($candidate) && preg_match('#^https?://#i', $candidate)) {
                            $out['screenshots'][] = $candidate;
                        }
                    }
                } elseif ($name === 'image' && empty($out['image'])) {
                    $candidate = is_array($value) ? (isset($value['url']) ? $value['url'] : '') : $value;
                    if (is_string($candidate) && preg_match('#^https?://#i', $candidate)) {
                        $out['image'] = $candidate;
                    }
                } elseif (is_string($value) || is_numeric($value)) {
                    $value = trim((string) $value);
                    if ($value === '') {
                        continue;
                    }
                    if ($name === 'name' && empty($out['name'])) {
                        $out['name'] = $value;
                    } elseif ($name === 'description' && empty($out['description'])) {
                        $out['description'] = $value;
                    } elseif (($name === 'softwareversion' || $name === 'version') && empty($out['version'])) {
                        $out['version'] = $value;
                    } elseif ($name === 'filesize' && empty($out['size'])) {
                        $out['size'] = $value;
                    } elseif (($name === 'datepublished' || $name === 'uploaddate') && empty($out['date'])) {
                        $out['date'] = $value;
                    } elseif ($name === 'author' && empty($out['author'])) {
                        $out['author'] = $value;
                    }
                }

                if (is_array($value)) {
                    self::walk_structured_data($value, $out);
                }
            }

            $out['screenshots'] = array_values(array_unique($out['screenshots']));
        }

        private static function extract_developer_website($html) {
            if (!preg_match_all('/<a\b[^>]*\bhref\s*=\s*(["\'])(.*?)\1[^>]*>(.*?)<\/a>/is', $html, $matches, PREG_SET_ORDER)) {
                return '';
            }

            foreach ($matches as $match) {
                $label = trim(wp_strip_all_tags(html_entity_decode($match[3], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                if (!preg_match('/(?:website|الموقع الإلكتروني|موقع الويب)/iu', $label)) {
                    continue;
                }

                $href = html_entity_decode(trim($match[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $parts = wp_parse_url($href);
                if (!empty($parts['query'])) {
                    $params = array();
                    parse_str($parts['query'], $params);
                    if (!empty($params['q'])) {
                        $href = $params['q'];
                    } elseif (!empty($params['url'])) {
                        $href = $params['url'];
                    }
                }

                if (wp_http_validate_url($href)) {
                    return esc_url_raw($href);
                }
            }
            return '';
        }

        private static function extract_screenshots($html, $icon) {
            $found = array();
            // Google Play includes icon images in metadata and recommendation cards.
            // Accept only IMG elements whose accessible label identifies a screenshot.
            if (preg_match_all('/<img\\b[^>]*>/i', $html, $tags)) {
                foreach ($tags[0] as $tag) {
                    $attrs = self::parse_attributes($tag);
                    $alt = isset($attrs['alt']) ? trim($attrs['alt']) : '';
                    if ($alt === '' || !preg_match('/(?:screenshot|لقطة شاشة)/iu', $alt)) {
                        continue;
                    }
                    $candidates = array();
                    foreach (array('src', 'data-src', 'data-original') as $key) {
                        if (!empty($attrs[$key])) $candidates[] = $attrs[$key];
                    }
                    if (!empty($attrs['srcset'])) {
                        foreach (explode(',', $attrs['srcset']) as $item) {
                            $candidate = trim(preg_replace('/\\s+\\d+(?:\\.\\d+)?[wx]$/i', '', trim($item)));
                            if ($candidate !== '') $candidates[] = $candidate;
                        }
                    }
                    foreach ($candidates as $candidate) {
                        $candidate = html_entity_decode(trim($candidate), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        if (strpos($candidate, 'play-lh.googleusercontent.com') === false || $candidate === $icon || !wp_http_validate_url($candidate)) {
                            continue;
                        }
                        $found[] = $candidate;
                    }
                }
            }
            // Never treat generic META/OG images as screenshots.
            return array_slice(array_values(array_unique($found)), 0, 12);
        }

        private static function normalize_date($value) {
            if (!$value) {
                return '';
            }
            $timestamp = strtotime($value);
            return $timestamp ? gmdate('Y-m-d', $timestamp) : '';
        }
    }

    AppZone_Smart_Importer::init();
}
