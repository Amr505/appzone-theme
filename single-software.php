<?php
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>
<div class="content">
  <div class="container clearfix appzone-single-container">
  <?php while ( have_posts() ) : the_post();
    global $get_meta;
    $get_meta = get_post_custom($post->ID);
    soft_increment_views();
  ?>
    <?php soft_banner('header', "software", true); ?>

    <div class="appzone-single-layout<?php echo (soft_option('single_template', 'left') !== 'none' && soft_option('software_template') !== 'none' && is_active_sidebar('software-page-widget')) ? ' has-sidebar' : ' no-sidebar'; ?>">
      <main class="appzone-single-main">
        <div class="app software-page sticky_content<?php echo !soft_info('logo') ? ' no-logo' : '';?>">
          <div class="software-container">
            <?php do_action( 'soft_single_software_before_content' ); ?>
            <?php if(!in_array(soft_option('software_header.layout'), [1, 2])): ?>
              <?php do_action('soft_breadcrumbs', "start"); ?>
            <?php endif; ?>

            <div class="software-wrap block__inner appzone-app-page">
              <?php get_template_part( 'app/views/app/header', null); ?>

              <?php if(soft_option('top_dl_btn.enable', true)) :?>
                <section class="appzone-download-panel" aria-label="<?php esc_attr_e('Download', 'sd'); ?>">
                  <div class="appzone-download-copy">
                    <strong><?php echo esc_html(soft_info('name')); ?></strong>
                    <span><?php echo esc_html(soft_info('version', '')); ?><?php echo soft_info('size', '') ? ' · ' . esc_html(soft_info('size')) : ''; ?></span>
                  </div>
                  <div class="appzone-download-action">
                    <?php get_template_part( 'app/views/buttons/default', null, soft_option('top_dl_btn')); ?>
                    <?php if(soft_info('system') == 'android'): ?>
                      <a class="appzone-install-link" href="#appzone-installation">طريقة التثبيت</a>
                    <?php endif; ?>
                  </div>
                </section>
              <?php endif; ?>

              <section class="appzone-stats" aria-label="<?php esc_attr_e('Application summary', 'sd'); ?>">
                <div class="appzone-stat">
                  <strong><?php echo esc_html(soft_rating()->prepare(null)->average()); ?></strong>
                  <span>التقييم</span>
                </div>
                <div class="appzone-stat">
                  <strong><?php echo esc_html(soft_info('version', '—')); ?></strong>
                  <span>الإصدار</span>
                </div>
                <div class="appzone-stat">
                  <strong><?php echo esc_html(soft_info('size', '—')); ?></strong>
                  <span>حجم الملف</span>
                </div>
              </section>

              <?php if(soft_option('show_screenshots')): ?>
                <div class="appzone-screenshots">
                  <?php get_template_part( 'app/views/app/screenshots' ); ?>
                </div>
              <?php endif; ?>

              <section class="appzone-section appzone-description">
                <h2 class="appzone-section-title">عن التطبيق</h2>
                <div class="soft-content entry">
                  <?php the_content(); ?>
                </div>
              </section>

              <?php if(soft_option('info_position') !== 'side' && !has_shortcode(get_the_content(), "specs")): ?>
                <div class="appzone-section appzone-file-info">
                  <?php get_template_part( 'app/views/app/details' ); ?>
                </div>
              <?php endif; ?>

              <?php if(soft_info('system') == 'android'): ?>
                <section class="appzone-section appzone-installation" id="appzone-installation">
                  <h2 class="appzone-section-title">طريقة التثبيت</h2>
                  <ol>
                    <li>اضغط على زر التحميل لتنزيل ملف التطبيق.</li>
                    <li>افتح الملف الذي تم تنزيله واسمح بالتثبيت إذا طلب جهازك ذلك.</li>
                    <li>اتبع التعليمات الظاهرة على الشاشة لإكمال التثبيت.</li>
                  </ol>
                </section>
              <?php endif; ?>

              <?php if(soft_option('rating.enabled') && soft_option('rating.top')): ?>
                <section class="appzone-section appzone-rating-panel">
                  <h2 class="appzone-section-title">التقييمات والمراجعات</h2>
                  <?php soft_rating()->prepare(null)->box('medium'); ?>
                </section>
              <?php endif; ?>

              <?php if(!has_shortcode(get_the_content(), "faq")): ?>
                <?php get_template_part( 'app/views/common/faq' ); ?>
              <?php endif; ?>

              <?php get_template_part( 'app/views/common/tags' ); ?>
              <?php get_template_part( 'app/views/common/references' ); ?>

              <?php if(soft_option('bottom_dl_btn.enable')) :?>
                <section class="appzone-section appzone-bottom-download" id="bottom-dl">
                  <h2 class="appzone-section-title">تحميل <?php echo esc_html(soft_info('name')); ?></h2>
                  <?php get_template_part( 'app/views/buttons/default', null, soft_option('bottom_dl_btn')); ?>
                </section>
              <?php endif; ?>

              <?php if(soft_option('share_position') && soft_option('share_position') !== 'none'): ?>
                <div class="sharing line-title clearfix appzone-share">
                  <p class="title"><?php echo esc_html(soft_option("software_sharing_title", __('Share this app', 'sd'))); ?></p>
                  <?php get_template_part( 'app/views/common/share' ); ?>
                </div>
              <?php endif; ?>
            </div>

            <?php do_action( 'soft_single_software_after_content' ); ?>
            <?php soft_banner('below_post', "software", true); ?>
            <?php if(soft_option('related_software.enable')): ?>
              <div class="appzone-related-apps">
                <?php get_template_part('app/views/blocks/related-soft'); ?>
              </div>
            <?php endif; ?>
            <?php comments_template( '', true ); ?>
          </div>
        </div>
      </main>

      <?php if(soft_option('single_template', 'left') !== 'none' && soft_option('software_template') !== 'none' && is_active_sidebar('software-page-widget')): ?>
        <aside class="appzone-single-sidebar">
          <?php get_sidebar(); ?>
        </aside>
      <?php endif; ?>
    </div>

    <?php soft_banner('footer', "software", true); ?>
  <?php endwhile; ?>
  </div>
</div>
<script type='text/javascript'>
var rating = {"ajaxurl":"<?php echo admin_url('admin-ajax.php'); ?>" , "your_rating":"<?php _e('Your rating' , 'sd') ?>:"};
</script>
<?php
  if(soft_option('application_schema')){
    get_template_part( 'app/views/schemas/application-schema' );
  }
  if(soft_option('software_faq_schema')){
    get_template_part( 'app/views/schemas/faq-schema' );
  }
?>
<?php get_footer();