<?php
if(empty(soft_post_option('faq', false))){
  return;
}
$faqs = soft_post_option('faq')
?>
<script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
      <?php foreach($faqs as $faq):?>
      {
        "@type": "Question",
        "name": "<?php echo str_replace('"', '', $faq['question']); ?>",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "<?php echo str_replace('"', '', $faq['answer']);?>"
        }
      <?php echo ($faq === end($faqs) ? '}' : '},')?>
      <?php endforeach;?>
    ]
  }
</script>