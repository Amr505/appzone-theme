<?php 
	global $post;
	$article_body = strip_tags(strip_shortcodes( apply_filters('soft_content_only', $post->post_content ) ));
	$description  = str_replace('"', '', wp_html_excerpt( $article_body, 200 ));
	?>
<script type="application/ld+json">
	{
		"@context": "http://schema.org",
		"@type": "TechArticle",
		"datePublished": "<?php echo (soft_option("software_time") === "modified_time" ? get_the_modified_date( 'c' ) : get_the_time('c'));?>",
		"dateModified": "<?php echo get_the_modified_date( 'c' ); ?>",
		"headline": "<?php the_title() ?>",
		"mainEntityOfPage": {
		    "@type": "WebPage",
		    "@id": "<?php the_permalink() ?>"
		},
		"image": [
			"<?php echo get_the_post_thumbnail_url( '','full' );?>"
		],
		"author": {
			"@type": "Person",
			"name": "<?php echo get_the_author_meta('display_name');?>",
		    "url": "<?php echo the_author_meta('url');?>"
		},
		"publisher": {
		    "@type": "Organization",
		    "name": "<?php echo  get_bloginfo();?>",
		    "logo": {
		      "@type": "ImageObject",
		      "url": "<?php echo soft_option('logo');?>"
		    }
		},
		"description": "<?php echo $description;?>"
	}
</script>