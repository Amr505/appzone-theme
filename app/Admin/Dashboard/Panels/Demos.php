<?php

namespace Softdown\Admin\Dashboard\Panels;

use Softdown\Admin\Dashboard\Fields\Accordion;
use Softdown\Admin\Dashboard\Fields\Box;
use Softdown\Admin\Dashboard\Fields\Button;
use Softdown\Admin\Dashboard\Fields\Form;
use Softdown\Admin\Dashboard\Fields\Input;
use Softdown\Admin\Dashboard\Fields\Node;
use Softdown\Admin\Dashboard\Fields\Row;
use Softdown\Admin\Dashboard\Fields\Text;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Class for creating soft panel
 */
class Demos extends BasePanel{

	/**
	 * @var string $action
	 */
	protected $title = "theme-update";

	/**
	 * @var string $optionName
	 */
	protected $optionName = null;
    
	public function register_hooks()
	{
        add_action('wp_ajax_save_demos', array($this, 'save_demos'));
	}

    public function getPanel($ignorePage = false)
    {
        if(!$this->request->is("softdown_demos") && !$ignorePage){
            return [];
        }
		$this->setPanelForm();
        return [
            Row::make(["class" => "dashbord-container f-row align-start"])->children([
                Row::make(["class" => "pd-5 f-col-12 f-row"])->children([
                    Form::make($this->optionName, ["class" => "form-container shadow radius-8 bg-white"])->content([
                        Box::make([
                            "class"  => "soft__panel",
                            "id"     => "theme-dash",
                            "boxCls" => "box-content-panel",
                            "header" => false
                        ])
                        ->slot("content", [
                            Text::make("soon")
                            ->size(40)
                            ->value(__("Coming Soon", "sd"))
                            ->style(["padding" => "40px", "color" => "#4CAF50"])
                        ])
                    ])
                ]),
            ])->render()
          ]; 
    }

}