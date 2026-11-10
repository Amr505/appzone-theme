<?php 

	$application = [];

	$webPage = [];

	$webPage["@context"] = "https://schema.org";
	$webPage["@type"] = "WebPage";
	$webPage["url"] = get_permalink();

	$application["@context"] = "https://schema.org";
	$application["@type"] = soft_info('schema_type', 'SoftwareApplication');
	$application["name"] = soft_info('name', get_the_title());
	$application["url"] = get_permalink();
	if(!empty(soft_block_excerpt(false))){
		$application["description"] = soft_block_excerpt(false);
	}
	if($logo = soft_info("logo")){
		$application["image"] = $logo;
	}
	$application["operatingSystem"] = ucfirst(soft_map_os(get_soft_system(), "en_title", soft_info("system")));
	if($version = soft_info("version")){
		$application["softwareVersion"] = $version;
	}
	if($release = soft_info("release")){
		$application["datePublished"] = $release;
	}
	
	$views = get_meta("soft_views");
	$interactionStatistic = [];
	$interactionStatistic["@type"]= "InteractionCounter";
	$interactionStatistic["interactionType"]= "https://schema.org/DownloadAction";
	$views = is_array($views) ? reset($views) : 1;
	$interactionStatistic["userInteractionCount"]= $views;
	$application["interactionStatistic"] = $interactionStatistic;

	$application["applicationCategory"] = "https://schema.org/" .soft_info('category_schema');

	if(is_numeric(soft_info("developer"))){
		$author = [];
		$terms = get_the_terms(get_the_ID(), "developer");
		$developer = is_array($terms) ? reset($terms) : null;
		if(!empty($developer)){
			
			$term_meta = get_term_meta($developer->term_id, "category_meta", true);
			if(!empty($term_meta["website"])){
				$author["@type"] = "Organization";
				$author["name"] = $developer->name;
				$author["url"] = $term_meta["website"];
				
				$mainEntityOfPage = [];
				$mainEntityOfPage["@type"] = "WebPage";
				$mainEntityOfPage["@id"] = get_term_link($developer);

				$publisher = [];
				
				$publisher["@id"] = get_home_url(null, "#organization");
				$mainEntityOfPage["publisher"] = $publisher;
				$author["mainEntityOfPage"] = $mainEntityOfPage;
				$application["author"] = $author;
			}
		}
	}


	$aggregateRating = [];
	$aggregateRating["@type"]= "AggregateRating";
	$aggregateRating["ratingValue"]= soft_rating()->prepare()->average();
	$aggregateRating["ratingCount"]= soft_rating()->prepare()->raters;
	$aggregateRating["bestRating"]= 5;
	$aggregateRating["worstRating"]= 0;
	$application["aggregateRating"] = $aggregateRating;

	$offers = [];
	$offers["@type"]= "Offer";
	$offers["price"]= (soft_info('license') === 'paid' ? soft_info('price')  : '0');
	$offers["priceCurrency"]= "USD";
	$application["offers"] = $offers;

	if(!empty(soft_info("screenshots"))){
		$screenshots = [];
		foreach(soft_info("screenshots") as $screenshot){
			$imageObject = [];
			$imageObject["@type"] = "ImageObject";
			$imageObject["url"] = $screenshot;
			$screenshots[] = $screenshot;
		}
		$application["screenshot"] = $screenshots;
	}

	if(!empty(soft_info("language"))){
		$languages = [];
		foreach(soft_info("language") as $language){
			$languageObject = [];
			$languageObject["@type"] = "Language";
			$languageObject["name"] = ucfirst($language);
			$languages[] = $languageObject;
		}
		$application["inLanguage"] = $languages;
	}

	$review = [];
	$review["@type"] = "Review";
	$review["reviewBody"] = strip_tags(strip_shortcodes(get_the_content()));
	
	$author = [];
	$author["@type"] = "Person";
	$author["name"] = get_the_author_meta("display_name");
	$author["url"] = get_author_posts_url(get_the_author_meta("ID"));
	
	$review["author"] = $author;
	
	$application["review"] = $review;

	$webPage["mainEntity"] = $application;

?>
<script type="application/ld+json">
	<?php echo json_encode($webPage, JSON_UNESCAPED_SLASHES ); ?>
	<?php echo PHP_EOL; ?>
</script>