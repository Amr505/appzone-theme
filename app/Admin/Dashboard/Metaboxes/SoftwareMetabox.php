<?php

namespace Softdown\Admin\Dashboard\Metaboxes;

if ( ! defined( 'ABSPATH' ) ) exit;

use Softdown\Admin\Dashboard\Fields\Accordion;
use Softdown\Admin\Dashboard\Fields\Box;
use Softdown\Admin\Dashboard\Fields\Button;
use Softdown\Admin\Dashboard\Fields\Color;
use Softdown\Admin\Dashboard\Fields\Column;
use Softdown\Admin\Dashboard\Fields\File;
use Softdown\Admin\Dashboard\Fields\Form;
use Softdown\Admin\Dashboard\Fields\Icon;
use Softdown\Admin\Dashboard\Fields\Image;
use Softdown\Admin\Dashboard\Fields\Row;
use Softdown\Admin\Dashboard\Fields\Input;
use Softdown\Admin\Dashboard\Fields\ItemsList;
use Softdown\Admin\Dashboard\Fields\Select;
use Softdown\Admin\Dashboard\Fields\Template;
use Softdown\Admin\Dashboard\Fields\Textarea;

class SoftwareMetabox extends Metabox{

	protected $name = 'software_infos';

  /**
  * 
  */
  public function getForm()
  {
    return [
      Form::make("software")->content([
        Box::make([
          "title" => __("Software details", "sd"),
          "class" => "mg-b",
          "slideable" => true,
          "footer" => true
        ])
        ->slot("content", [
          Row::make(["class" => "input__row"])->children([
            // Don't change this
            Input::make("id", $this->post_id)->type("hidden"),
            Input::make("nonce")->value(wp_create_nonce("save_software_infos"))->type("hidden"),
            Input::make("action", "save_software_infos")->type("hidden"),
            Input::make("post_type", "software")->type("hidden"),
            Input::make("reset")->value(false)->type("hidden"),
            // End
          ]),
          Row::make(["class" => "input__row"])->children([
            Input::make("name")->label(__("Application name", "sd")),
            Input::make("package_id")->label(__("Package name", "sd"))
            ->args([
              "depondsOn" =>  [
                "prop"    => "item.system",
                "value"   => "android",
                "comparator"=> "=="
              ]
            ]),
          ]),
          Row::make(["class" => "input__row"])->children([
            Input::make("title")->label(__("Custom title", "sd")),
            Select::make("developer", null)
            ->label(__("Developer", "sd"))
            ->endpoint("/wp-json/softdown/v2/developer?_fields=id,title")
            ->valueKey("id")
            ->titleKey("title")
            ->searchable()
            ->refreshable()
            ->nullable()
            ->if(soft_option("enable_developer")),
          ]),
          Row::make(["class" => "input__row"])->children([
            Input::make("author")->label(__("Developer name", "sd")),
            Input::make("website")->label(__("Developer website", "sd")),
          ])->args([
            "depondsOn" =>  [
              "prop"    => "item.developer",
              "value"   => true,
              "comparator"=> "empty"
            ]
          ])->if(!soft_option("enable_developer") || (!empty($this->form->getInput("author")) && empty($this->form->getInput("developer")))),
          Row::make(["class" => "input__row"])->children([
            Input::make("release")->type("date")->label(__("Release date", "sd")),
            Input::make("version")->label(__("Release number", "sd"))
          ]),
          Row::make(["class" => "input__row"])->children([
            Input::make("size")->label(__("Application size", "sd")),
            Select::make("license", "free")
            ->options([
                [
                    "name"  => __("Free", "sd"),
                    "value" => "free"
                ],
                [
                    "name"  => __("Paid", "sd"),
                    "value" => "paid"
                ],
                [
                    "name"  => __("Trial", "sd"),
                    "value" => "trial"
                ]
            ])
            ->titleKey("name")
            ->valueKey("title")
            ->label(__("Application license", "sd")),
            Input::make("price")->type("number")->label(__("Application price", "sd"))->args([
              "depondsOn" =>  [
                "prop"    => "item.license",
                "value"   => "free",
                "comparator"=> "!="
              ]
            ]),
          ]),
          Row::make(["class" => "input__row"])->children([
            Select::make("system", defaultOS())
            ->titleKey("title")
            ->valueKey("slug")
            ->options(soft_option("os"))
            ->label(__("Operating system", "sd")),
            Select::make("rate", 4.5)
            ->options([1, 2, 3, 3.5, 4, 4.5, 5])
            ->label(__("Your rating", "sd")),
          ]),
          Row::make(["class" => "input__row"])->children([
            Select::make("schema_type", "MobileApplication")->options(['MobileApplication', 'SoftwareApplication'])->label(__("Application schema", "sd")),
            Select::make("category_schema", "UtilitiesApplication")->options([
              'GameApplication',
              'NetworkingApplication',
              'SocialNetworkingApplication',
              'TravelApplication',
              'ShoppingApplication',
              'SportsApplication',
              'LifestyleApplication',
              'BusinessApplication',
              'DesignApplication',
              'DeveloperApplication',
              'DriverApplication',
              'EducationalApplication',
              'HealthApplication',
              'FinanceApplication',
              'SecurityApplication',
              'BrowserApplication',
              'CommunicationApplication',
              'DesktopEnhancementApplication',
              'EntertainmentApplication',
              'MultimediaApplication',
              'HomeApplication',
              'UtilitiesApplication',
              'ReferenceApplication',
              'OtherApplication'
            ])->label(__("Application schema category", "sd"))
          ]),
          Row::make(["class" => "mg-b-5 mg-t-5"])->children([
            ItemsList::make("os", [defaultOS()])
            ->label(__("Other operating systems", "sd"), false)
            ->columns([
              Column::make("option")->label(__("Operating system", "sd")),
            ])
            ->args([
              "class" => "mg-b-5"
            ]),
            ItemsList::make("language", [])
            ->label(__("Application languages", "sd"), false)
            ->columns([
              Column::make("option")->label(__("language", "sd")),
            ])
          ]),
          Row::make(["class" => "mg-b-10"])->children([
            Image::make("logo")
            ->event("addLogo")
            ->label(__("Application logo", "sd"))
            ->args([
              "withLabel" => true,
              "class" => "mg-b"
            ]),
            Image::make("screenshots")
            ->event("addScreenshots")
            ->label(__("Application screenshots", "sd"))
            ->args(["withLabel" => true])
            ->multiple(),
          ]),
          Row::make(["class" => "mg-b-5"])->children([
            $this->getLinksForm()
          ]),
          Row::make()->children([
            ItemsList::make("faq", [])
            ->columns([
              Column::make("question")
              ->label(__("Questin", "sd")),
              Column::make("answer")
              ->label(__("Answer", "sd"))
            ])
            ->fields([
              Input::make("question")
              ->label(__("Questin", "sd")),
              Textarea::make("answer")
              ->label(__("Answer", "sd"))
              ->rows(8)
            ])
            ->key("question")
          ])->if(soft_option("software_faq_block"))
        ])
        ->slot("footer", [
          Button::make("btn-primary")
          ->spin(true)
					->label(__("Save changes", "sd"))
          ->events(["onClick" => "submit"]),
          Button::make("btn-danger")
          ->spin(true)
					->label(__("Reset", "sd"))
          ->events([
              "onClick" => [
                  "setDataItem" => [
                  "reset" => true,
                  ],
                  "submit" => []
              ]
          ])
        ])
        ->args([
          "depondsOn" =>  [
            "prop"    => "form.builder.enable",
            "value"   => true,
            "comparator"=> "!="
          ]
        ])
      ])
      ->args(get_post_type() != "software" ? [
        "depondsOn" =>  [
          "prop"    => "item.post.enable_software",
          "value"   => true,
          "comparator"=> "=="
        ]
      ] : [])
      ->render()
    ];  
  }

  private function getLinksForm()
  {
    $linksInputs = ItemsList::make("links", [])
    ->columns([
      Column::make("link")
      ->label(__("Link", "sd")),
      Column::make("title")
      ->label(__("Title", "sd"))
    ])
    ->fields([
      File::make("link")
      ->label(__("Link", "sd"))->args([
        "endpoint"=>  admin_url('admin-ajax.php'),
        "btnCls"  =>  "btn-flat btn-round absolute-right",
        "event"   =>  "addFile",
        "isCacheable"  =>  false,
          "props"  => [
              "formFields" => [
                  "type"       => ["value" => "file"],
                  "action"     => ["value" => "save_file"],
                  "nonce"      => ["value" => wp_create_nonce( 'upload_file' )],
                  "dir"        => ["value" => "files"],
                  "db"         => ["value" => true]
              ],
          ]
      ]),
      Row::make(["class" => "input__row"])->children([
        Select::make("target", true)->label(__("Open link in new windows?", "sd"))->boolean()
      ]),
      Input::make("rel", "nofollow")
      ->type("hidden")
      ->label(__("Link rel ", "sd")),
      Accordion::make([
        "title" => __("Button style customization", "sd"),
        "class" => "with-border mg-b-5"
        ])->slot("content", [

          Template::make("template", 1)->options([
              [
                  "value"     => 1,
                  "preview"   => '/wp-content/themes/' . get_template() . '/app/Admin/assets/images/download_1.svg',
              ],
              [
                  "value"     => 2,
                  "preview"   => '/wp-content/themes/' . get_template() . '/app/Admin/assets/images/download_2.svg',
              ],
              [
                  "value"     => 3,
                  "preview"   => '/wp-content/themes/' . get_template() . '/app/Admin/assets/images/download_3.svg',
              ]
          ])
          ->args([
              "class" => "mg-b-20 mg-t-20"
          ])
          ->label(__("Button template", "sd"))
          ->size("medium"),
          Select::make("type", "normal")
          ->label(__("Button edges", "sd"))
          ->options([
              [
                  "name"  => __("Normal", "sd"),
                  "value" => "normal",
              ],
              [
                  "name"  => __("Rounded", "sd"),
                  "value" => "rounded",
              ]
          ])
          ->nullable()
          ->args([
              "class" => "mg-b-20"
          ]),
          Row::make(["class" => "input__row"])->children([
              Input::make("title")
              ->label(__("Title", "sd"))
              ->value(__('Download', 'sd')),
              Icon::make("icon", "download")
              ->label(__("Icon", "sd"))
              
          ]),
          Row::make(["class" => "input__row"])->children([
              Input::make("subtitle", __("Safe & Virus Free", "sd"))
              ->label(__("Subtitle", "sd")),
              Select::make("info", "size")
              ->label(__("App info", "sd"))
              ->options([
                  [
                      "name"  => __("Application size", "sd"),
                      "value" => "size",
                  ],
                  [
                      "name"  => __("Release date", "sd"),
                      "value" => "release",
                  ],
                  [
                      "name"  => __("Release number", "sd"),
                      "value" => "version",
                  ],
                  [
                      "name"  => __("Operating system", "sd"),
                      "value" => "system",
                  ],
                  [
                      "name"  => __("Application license", "sd"),
                      "value" => "license",
                  ],
              ])
              
          ])->args([
              "depondsOn" =>  [
                  "prop"    => "item.template",
                  "value"   => 3,
                  "comparator"=> "=="
              ]
          ]),
          Row::make(["class" => "input__row"])->children([
              Color::make("background", soft_color_map(soft_option("theme_skin")))
              ->label(__("Background", "sd")),
              Color::make("color", "#fff")
              ->label(__("Text color", "sd")),
              Color::make("separator", "#6daf17")
              ->label(__("Separator color", "sd"))
              ->args([
                  "depondsOn" =>  [
                      "prop"    => "item.template",
                      "value"   => 2,
                      "comparator"=> "!="
                  ]
              ])
          ])
      ])
    ])
    ->label(__('Links', 'sd'))
    ->key("url");
    if(!soft_option("enable_version_page")){
      return $linksInputs;
    }

    return ItemsList::make("versions", [])->columns([
      Column::make("version")
      ->label(__("Release number", "sd")),
      Column::make("release")
      ->label(__("Release date", "sd"))
    ])
    ->fields([
      Input::make("version")
      ->label(__('Release number', 'sd')),
      Input::make("release")
      ->label(__('Release date', 'sd'))
      ->type("date"),
      Textarea::make("log")
      ->label(__('Changes log', 'sd')),
      $linksInputs
    ])
    ->label(__('Releases', 'sd'))
    ->key("version");

  }

	/**
	 * Save software details
	 */
	public function save_software_infos()
	{
      global $get_meta;

      if(!$this->request->id){
        wp_send_json_error([
          'message' => __('Malformed data!', 'sd'),
          'code'	=>	'danger',
        ], 419);
      }

      $get_meta = get_post_meta($this->request->id);
      
      // Set post id
      $this->post_id = $this->request->id;

      // Delete Software details if reset is submitted
      if($this->request->reset){
        delete_post_meta($this->request->id, 'soft_system');
        delete_post_meta($this->request->id, 'soft_post_type');
        delete_post_meta($this->request->id, $this->name);
        $this->form->fresh();
        wp_send_json_success([
          'message' => __('Software details has been removed successfully!', 'sd'),
          'code'	=>	'success',
          'ok'	=>	true,
          'elements'  => $this->getMetaboxes(),
        ]);
      }

      // Update software details
      $this->form->save($this->request->inputs());

			// Check if default rating submited by post author
			// and check if post not already rated then save dafault value
			if($this->request->rate && !soft_rating()->isRated($this->request->id)){
				soft_rating()->saveRate($this->request->id, [
					'raters' =>	1,
					'rates' =>	soft_rating()->formatRate($this->request->rate),
				]);
      }
      if(is_int($this->request->developer)){
        wp_set_post_terms($this->request->id, $this->request->developer, "developer");
      }else{
        $terms = get_terms([
          'taxonomy'   => 'developer',
          'hide_empty' => false
        ]);
        if(!is_wp_error( $terms ) && !empty($terms)){
          $ids = array_map(function($term){
            return $term->term_id;
          }, $terms);
          wp_remove_object_terms($this->request->id, $ids, "developer");
        }
      }
			$reload = get_meta('soft_system') !== $this->request->system && get_post_type() === "software";

			// update post type
      update_post_meta($this->request->id, 'soft_post_type', 'software');
			// update software system
      
      update_post_meta($this->request->id, "soft_system", $this->request->system ?? defaultOS());

			wp_send_json_success([
				'message' => __('Software details has been saved successfully!', 'sd'),
				'code'	=>	'success',
        'ok'	=>	true,
        'reload'  => $reload,
			]);
	}

}
