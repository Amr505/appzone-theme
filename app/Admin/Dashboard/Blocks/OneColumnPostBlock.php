<?php

namespace Softdown\Admin\Dashboard\Blocks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


/**
 * OneColumnPostBlock Block Class
 */
class OneColumnPostBlock extends PostBlock
{
    protected $id = "block_post_one_column";
    protected $width = "f-col-6";
}