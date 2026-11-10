
<?php
if(empty(soft_option('seo.search_box'))){
  return;
}
?>

<script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "url": "<?php echo home_url("") ?>",
      "potentialAction": {
        "@type": "SearchAction",
        "target": {
          "@type": "EntryPoint",
          "urlTemplate": "<?php echo home_url("?s={search_term_string}")?>"
        },
        "query-input": "required name=search_term_string"
      }
    }
</script>