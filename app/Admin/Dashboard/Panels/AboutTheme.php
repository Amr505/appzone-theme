<?php

namespace Softdown\Admin\Dashboard\Panels;

use Softdown\Admin\Dashboard\Fields\Accordion;
use Softdown\Admin\Dashboard\Fields\Box;
use Softdown\Admin\Dashboard\Fields\Button;
use Softdown\Admin\Dashboard\Fields\Checkbox;
use Softdown\Admin\Dashboard\Fields\Column;
use Softdown\Admin\Dashboard\Fields\Form;
use Softdown\Admin\Dashboard\Fields\Input;
use Softdown\Admin\Dashboard\Fields\ItemsList;
use Softdown\Admin\Dashboard\Fields\Menu;
use Softdown\Admin\Dashboard\Fields\Node;
use Softdown\Admin\Dashboard\Fields\Row;
use Softdown\Admin\Dashboard\Fields\Text;
use Softdown\Classes\BackupManager;
use Softdown\Classes\ThemeUpdater;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Class for creating soft panel
 */
class AboutTheme extends BasePanel{

	/**
	 * @var string $title
	 */
	protected $title = "import-export";

	/**
	 * @var string $optionName
	 */
	protected $optionName = "softdown_info";
    
	public $exclude = [
		"update", "nonce", "action", "check", "backups"
	];

    protected $theme_ver = THEME_VER;

	public function register_hooks()
	{
        add_action('wp_ajax_save_'.$this->optionName, array($this, 'save_'.$this->optionName));
	}

    public function getPanel($ignorePage = false)
    {
        if(!$this->request->is("softdown_about") && !$ignorePage){
            return [];
        }
		$this->form->fresh();
        return [
            Row::make(["class" => "dashbord-container f-row align-start"])->children([
                Row::make(["class" => "pd-5 f-col-3 aside"])->children([
                    Menu::make("dashboard-menu", ["class" => "box-header shadow radius-8"])->content([
                        Node::make("ul", [
                            "id"    => "softdown-update",
                            "label" => __("Theme update", "sd"),
                            "icon"  =>  "icon-spin1",
                            "opened"=> true,
                            "active"=> true,
                        ])
                    ])
                ]),
                Row::make(["class" => "pd-5 f-col-9 f-row"])->children([
                    Form::make($this->optionName, ["class" => "form-container shadow radius-8 bg-white"])->content([
                        Row::make(["class" => "input__row"])->children([
                            // Don't change this
                            Input::make("nonce")->value(wp_create_nonce("save_".$this->optionName))->type("hidden"),
                            Input::make("action")->value("save_".$this->optionName)->type("hidden"),
                            Input::make("update")->value(false)->type("hidden"),
                            Input::make("check")->value(false)->type("hidden"),
                            Input::make("last_check", null)->type("hidden"),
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
                                "title" => __("Theme update", "sd"),
                                "subtitle"=> __("Manage theme update settings.", "sd"),
                                "uuid" => "softdown-update",
                                "slideable"=> false,
                                "hideable"=> true,
                                "cls"   => "c-accordion"
                            ])->slot("content", [
                                Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-b-20"])->children([
                                    Checkbox::make("auto_update", true)
                                    ->label(__("Enable auto update", "sd"))
                                    ->description(__("Enable this option to update the theme automatically.", "sd")),
                                    Checkbox::make("backup_theme", true)
                                    ->label(__("Create Backup", "sd"))
                                    ->description(__("A backup of the current theme will be created.", "sd"))
                                ]),
                                ItemsList::make("backups", [])
                                ->label(__("Theme backups", "sd"), false)
                                ->value(BackupManager::init()->backups())
                                ->columns([
                                    Column::make("created_at")->label(__("Created At", "sd")),
                                    Column::make("name")->label(__("Name", "sd")),
                                ])
                                ->args([
                                    "class"  => "mg-b",
                                    "disabled"=> true,
                                    "hidden_actions"=> ["duplicate", "edit", "sort"]
                                ]),
                                Row::make(["class" => "input__row"])->children([
                                    Input::make("current_version")
                                    ->label(__("Current version", "sd"))
                                    ->value($this->theme_ver)
                                    ->disable(),
                                    Input::make("latest_version", $this->theme_ver)
                                    ->label(__("Latest version", "sd"))
                                    ->disable()
                                ]),
                                Row::make(["class" => "alert mg-t-20 " . ($this->hasNewVersion() ? "warning" : "success")])->children([
                                    Text::make("paragraph")->value($this->hasNewVersion() ? 
                                    __("There is a new update available! Click the bellow button to update your theme.", "sd") : 
                                    __("Congratulations! Your theme is up to date.", "sd"))
                                ]),
                                Row::make(["class" => "input__row mg-t-20 justify-center"])->children([
                                    Button::make("btn-success")
                                    ->spin(true)
                                    ->label(__("Update Now", "sd"))
                                    ->events([
                                        "onClick" => [
                                            "setDataItem" => [
                                            "update" => true,
                                            ],
                                            "submit" => []
                                        ]
                                    ])
                                    ->if($this->hasNewVersion())
                                ])
                            ])->slot("footer", [
                                Row::make(["class" => "box-footer f-row-auto"])->children([
                                    Button::make("btn-primary")
                                    ->spin(true)
                                    ->label(__("Save Changes", "sd"))
                                    ->events(["onClick" => "submit"]),
                                    Button::make("btn-success")
                                    ->spin(true)
                                    ->label(__("Check update", "sd"))
                                    ->events([
                                        "onClick" => [
                                            "setDataItem" => [
                                            "check" => true,
                                            ],
                                            "submit" => []
                                        ]
                                    ])
                                ])
                            ])
                        ])
                    ])
                ]),
            ])->render()
          ]; 
    }

    private function hasNewVersion()
    {
        if(!$this->form->latest_version){
            return false;
        }
        return version_compare($this->theme_ver, $this->form->latest_version ?? "", "<");
    }

    private function canCheck()
    {
        if($this->form->last_check){
            $lastCheckTamps = (\DateTime::createFromFormat("Y-m-d:H:i:s", $this->form->last_check));
            $now    =   new \DateTime;
            $diff = date_diff($now, $lastCheckTamps);
            return $diff->h > 1;
        }
        return !$this->hasNewVersion();
    }

    public function save_softdown_info()
    {   

        $message = __('Malformed data!', 'sd');
        $code = 419;
        $errors = [];

		if($this->secure())
		{
            // First, save the form
            update_option($this->optionName, $this->filteredForm());

            // Delete backups if exists and requested by user
            if ($this->request->has('backups')) {
                $requestBackups = array_map(function($backup){
                    return $backup["name"];
                }, $this->request->backups ?? []);
                $backupManager = BackupManager::init();
                foreach($backupManager->backups() as $backup){
                    if(!in_array($backup["name"], $requestBackups)){
                        $backupManager->delete($backup["path"]);
                    }
                }
            }

            // Check if an update is availabale
            if($this->request->check){
                $updater = new ThemeUpdater($this->form, true);
                $isSuccessful = $updater->hasUpdate();
                $this->form->fill("last_check", date("Y-m-d:H:i:s"));
                $this->form->save();
                
                if ($updater->errors()->isNotEmpty()) {
                    $message = $updater->errors()->last();
                    $code = 400; // Warning
                } else {
                    $message = $isSuccessful ? __('A new update is available!', 'sd') : __("Your theme is up to date.", "sd");
                    $code = 200;
                }
            }

            // Update the theme if an update is available
            elseif($this->hasNewVersion() && $this->request->update){
                $updater = new ThemeUpdater($this->form);
                $isSuccessful = $updater->update();
                $this->theme_ver = $this->form->latest_version;
                if($isSuccessful){
                    soft_upgrade()->run();
                    $message = __('Theme has been updated successfully!', 'sd');
                    $code = 200;
                }
                else{
                    if ($updater->errors()->isNotEmpty()) {
                        $message = implode(" | ", $updater->errors()->all());
                    } else {
                        $message = __('Unable to update the theme. Please try again, and if the problem persists, contact us.', 'sd');
                    }
                    $code = 400; // Trigger the error styling
                }
            }
            else{
                $message = __('Options has been saved successfully!', 'sd');
                $code = 200;
            }
		}
        if($code === 200){
            wp_send_json_success([
                'message' => $message,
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
                'errors'=> $errors
            ], $code); 
        } 
    }

}