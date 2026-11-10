<?php

namespace Softdown\Admin\Dashboard\Panels;

use Softdown\Admin\Dashboard\Fields\Accordion;
use Softdown\Admin\Dashboard\Fields\Box;
use Softdown\Admin\Dashboard\Fields\Button;
use Softdown\Admin\Dashboard\Fields\Form;
use Softdown\Admin\Dashboard\Fields\Input;
use Softdown\Admin\Dashboard\Fields\Menu;
use Softdown\Admin\Dashboard\Fields\Node;
use Softdown\Admin\Dashboard\Fields\Row;
use Softdown\Admin\Dashboard\Fields\Textarea;
use Softdown\Traits\Request;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Class for creating soft panel
 */
class ImportExport extends BasePanel{
	/**
	 * @var string $action
	 */
	protected $title = "import-export";

	/**
	 * @var string $optionName
	 */
	protected $optionName = "softdown_settings";
    
	public function register_hooks()
	{
        add_action('wp_ajax_save_'.$this->optionName, array($this, 'save_'.$this->optionName));
	}

    public function getPanel($ignorePage = false)
    {
        if(!$this->request->is("softdown_import") && !$ignorePage){
            return [];
        }
        $encryptedData =  base64_encode( serialize( get_option("soft_options") ));
        return [
            Row::make(["class" => "dashbord-container f-row align-start"])->children([
                Row::make(["class" => "pd-5 f-col-3 aside"])->children([
                    Menu::make("dashboard-menu", ["class" => "box-header shadow radius-8"])->content([
                        Node::make("ul", [
                            "id"    => "export-settings",
                            "label" => __("Export settings", "sd"),
                            "opened"=> true,
                            "active"=> true,
                        ]),
                        Node::make("ul", [
                            "id"    => "import-settings",
                            "label" => __("Import settings", "sd"),
                            "opened"=> true,
                            "active"=> false,
                        ])
                    ])
                ]),
                Row::make(["class" => "pd-5 f-col-9 f-row"])->children([
                    Form::make($this->optionName, ["class" => "form-container shadow radius-8 bg-white"])->content([
                        Row::make(["class" => "input__row"])->children([
                            // Don't change this
                            Input::make("nonce")->value(wp_create_nonce("save_".$this->optionName))->type("hidden"),
                            Input::make("action")->value("save_".$this->optionName)->type("hidden"),
                            // End
                        ]),

                        Box::make([
                            "class"  => "soft__panel",
                            "id"     => "theme-dash",
                            "boxCls" => "box-content-panel",
                            "footer" => false,
                            "header" => false
                        ])
                        ->slot("content", [
                            Accordion::make([
                                "title" => __("Import settings", "sd"),
                                "subtitle"=> __("Import your theme settings from another website", "sd"),
                                "uuid" => "import-settings",
                                "slideable"=> false,
                                "hideable"=> true,
                                "cls"   => "c-accordion"
                            ])->slot("content", [
                                Textarea::make("import_settings")
                                    ->label(__("Import settings code", "sd"))
                                    ->placeholder(__("Enter your settings code", "sd"))
                                    ->direction("ltr")
                                    ->value($this->request->import_settings)
                                    ->rows(30)
                            ])->slot("footer", [
                                Row::make(["class" => "box-footer f-row-auto"])->children([
                                    Button::make("btn-primary")
                                    ->spin(true)
                                    ->label(__("Import", "sd"))
                                    ->events(["onClick" => "submit"])
                                    ->args([
                                        "depondsOn" =>  [
                                          "prop"    => "item.import_settings",
                                          "comparator"=> "notEmpty"
                                        ]
                                    ])
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("Export settings", "sd"),
                                "subtitle"=> __("Export your theme settings to use on another website", "sd"),
                                "uuid" => "export-settings",
                                "slideable"=> false,
                                "hideable"=> true,
                                "cls"   => "c-accordion"
                            ])->slot("content", [
                                Textarea::make("export_settings")
                                    ->label(__("Export settings code", "sd"))
                                    ->readonly()
                                    ->copiable()
                                    ->direction("ltr")
                                    ->rows(30)
                                    ->value($encryptedData)
                            ])
                        ])
                    ])
                ]),
            ])->render()
          ]; 
    }

    public function save_softdown_settings()
    {   
        $errors = [];
        $errors["import_settings"] = [__('Theme settings import code is invalid.', 'sd')];
        $message = null;
        $code = 422;
		if($this->secure())
		{
            $options = unserialize(base64_decode($this->request->import_settings));
            if($options){
                $code = 200;
                update_option("soft_options", $options);
            }
		}
        if($code === 200){
            wp_send_json_success([
                'message' => __('Settings has been imported successfully!', 'sd'),
                'code'	=>	'success',
                'ok'	=>	true,
                'elements'  => $this->getPanel(true)
                
            ]);
        }
        else{
            wp_send_json_error([
                'message' => $message,
                'code'	=>	'danger',
                'ok'	=>	false,
                'errors'=> $errors,
              ], $code); 
        }
    }

}