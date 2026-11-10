<?php

namespace Softdown\Admin\Dashboard\Blocks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

use Softdown\Admin\Dashboard\Fields\Input;
use Softdown\Admin\Dashboard\Fields\Textarea;

/**
 * Banner Block Class
 */
class BannerBlock extends BaseBlock
{
    protected $id = "block_ad";
    protected $width = "f-col-12";

    public function fields()
    {
        return [
            "id"        => $this->id,
            "class"     => $this->width,
            "title"     => __("Banner block", "sd"),
            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/'.$this->id.'.svg',
            "fields"    => [
                Input::make("id")->type("hidden")->value($this->id),
                Input::make("name")->type("hidden")->value(__("Banner block", "sd")),
                Input::make("title", __("Banner block", "sd"))
                ->label(__("Title", "sd")),
                Input::make("key")
                ->label(__("Key", "sd"))
                ->type("hidden"),
                Textarea::make("custom_banner")
                ->label(__("Banner code", "sd"))
                ->rows(10)
            ]
        ];
    }
}
