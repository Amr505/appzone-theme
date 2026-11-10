<?php if(soft_option('tracking_id')):?>
    <?php if(soft_option('lazy_scripts')): ?>
    function loadScript(path){
        var head = document.getElementsByTagName('head')[0];
        var script = document.createElement('script');
        script.type = 'text/javascript';
        script.src = path;
        script.async = true;
        var sc = document.getElementsByTagName('script')[0];
        sc.parentNode.insertBefore(script, sc);
    }
    <?php endif; ?>
    <?php if(str_starts_with(soft_option("tracking_id"), "G-")): ?>
        <?php if(soft_option('lazy_scripts')): ?>
        loadScript("https://www.googletagmanager.com/gtag/js?id=<?php echo (soft_option('tracking_id')) ?>");
        <?php endif; ?>
        window.dataLayer = window.dataLayer || [];
        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', '<?php echo (soft_option('tracking_id')) ?>');
    <?php else:?>
        (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
        (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
        m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
        })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');
        ga('create', '<?php echo soft_option('tracking_id');?>', 'auto');
        ga('send', 'pageview');
    <?php endif;?>
<?php endif;?>