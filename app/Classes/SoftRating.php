<?php

/**
 * Class for handling user rating
 */
class SoftRating{

	/**
	 * SoftRating Instance
	 */
	protected static $instance = null;

	/**
	 * Number of raters
	 */
	public $raters = 1;

	/**
	 * The total of rates
	 */
	public $rates= 4.5;

	/**
	 * Post ID
	 */
	private $post_id= null;

	/**
	 * User rate status
	 */
	private $has_rated = false;

	/**
	 * User rate
	 */
	private $user_rate = null;

	/**
	 * Hold post rating status
	 */
	private $is_rated = false;

	/**
	 * SoftRating Constructor
	 */
	public function __construct(){
        $this->define_hooks();
    }

	public static function init()
	{
		if(is_null(self::$instance))
		{
			self::$instance = new self();
		}
		return self::$instance;
	}

    /**
     * Define the main hooks
     */
    private function define_hooks()
    {
        add_action('wp_ajax_nopriv_soft_rating', array($this, 'rate_software'));
        add_action('wp_ajax_soft_rating', array($this, 'rate_software'));
    }

    public function rate_software()
    {
    	if($this->hasRated())
    	{
    		die(1);
    	}
		$raters = $rating = $rate = 0;
		$this->post_id = $_REQUEST['post'];
		$rate = $this->formatRate($_REQUEST['value']);
		$this->user_rate = $rate;
		if( is_numeric( $this->post_id ) ){
			$rating = get_post_meta($this->post_id, 'soft_rating', true);
			if (!empty($rating)) {
				$this->is_rated = true;
				if (!empty($rating['raters'])) {
					$this->raters = $rating['raters'] + 1;
				}
				if (!empty($rating['rates'])) {
					$this->rates = $rating['rates'] + $this->user_rate;
				}
			}else{
				$this->raters += 1;
				$this->rates += $this->user_rate;
			}
			$args = array(
				'raters' =>	$this->raters,
				'rates' =>	$this->rates,
			);
			setcookie( 'soft_rate_'.$this->post_id , $rate , time()+31104000 , '/');
			$this->saveRate($this->post_id, $args);
			$this->has_rated = true;
			die ($this->prepare()->box('medium'));
		}
		die;
    }

    /**
     * Prepare data
     * @param integer post->ID
     */
    public function prepare($postID = null)
    {
    	global $post;
    	$id = !empty($post) ? $post->ID : $postID;
		$this->post_id = $id;
		$get_meta = get_post_custom($this->post_id);
		if (!empty($get_meta['soft_rating'][0])) {
			$this->is_rated = true;
			$rating = maybe_unserialize($get_meta['soft_rating'][0]);
			$this->raters = !empty($rating['raters']) ? $rating['raters'] : $this->raters;
			$this->rates = !empty($rating['rates']) ? $rating['rates'] : $this->rates;
		}
		return $this;
    }

    /**
     * Save rating
     * @param integer $id
     * @param $data
     */
    public function saveRate($id = null, $data = [])
    {
    	$id = $id ?? $this->post_id;
    	update_post_meta($id, 'soft_rating', $data);
    }

    /**
     * @param mixed
     * @return mixed
     */
    public function formatRate($rate)
    {
    	$rate = abs($rate);
		if( $rate > 5 ){
			$rate = 5;
		}
		elseif($rate <= 0){
			$rate = 1;
		}
		return $rate;
    }

    /**
     * Check if post rated
     * @param integer $post->ID
     * @return bool
     */
    public function isRated($id = null)
    {
    	$this->prepare($id);
    	return $this->is_rated;
    }

    /**
     * Output the rating box
     */
    public function box($size = 'small')
    {
		$active = (!$this->hasRated()?' user-rate-active':' rated-done');
		$ouput = '<span><span class="review-final'.$active.'"><span class="user-rate'.$active.'" data-id="'.$this->post_id.'" data-percent="'.$this->percentRate().'"><span class="icon-'.$size.'-rate"><span style="width: '.$this->percentRate().'%;"></span></span></span></span><span class="total-score"><span class="rating">'.$this->average().'/5</span><span class="users-count">'.$this->raters.'</span>'.($this->hasRated()?'<span class="your-rating">'._tr('Your rating').': '.esc_attr($this->userRate()).'</span>':'').'</span></span>';
		echo $ouput;
    }

    /**
     * Show software rate in meta
     */
    public function meta_box()
    {
    	$output = '<span class="small-rate-image icon-small-rate small-image"><span style="width: '.$this->percentRate().'%;"></span></span>';
    	echo $output;
    }

    /**
     * Calculate and return the average rate
     */
    public function average()
    {
    	return round($this->rates/$this->raters, 1);
    }

    /**
     * Calculate and return the percentage of rates
     */
    private function percentRate()
    {
    	return $this->average() * 100 / 5;
    }

    /**
     * Check if user has already rated
     */
    private function hasRated()
    {
    	return !empty($_COOKIE["soft_rate_".$this->post_id]) || $this->has_rated;
    }

    /**
     * Get user rate value
     * @return mixed
     */
    private function userRate()
    {
    	if($this->hasRated())
    	{
    		return $_COOKIE["soft_rate_".$this->post_id] ?? $this->user_rate;
    	}
    	return 0;
    }
}
function soft_rating()
{
	return SoftRating::init();
}
soft_rating();
