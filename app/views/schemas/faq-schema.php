<?php
$faqs = soft_info('faq', []);
if(empty($faqs)){
  return;
}
$faqs = soft_info('faq', []);
$schemaObject = [
  "@context" => "https://schema.org",
  "@type" =>"FAQPage",
];
$entities = [];
foreach($faqs as $faq){
  $entities[] = [
    "@type" => "Question",
        "name" => $faq['question'],
    "acceptedAnswer" => [
      "@type" => "Answer",
      "text" => $faq['answer']
    ]
  ];
}
$schemaObject["mainEntity"] = $entities;
echo "<script type=\"application/ld+json\">".json_encode($schemaObject)."</script>";