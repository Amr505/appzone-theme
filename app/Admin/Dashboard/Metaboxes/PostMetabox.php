<?php

namespace Softdown\Admin\Dashboard\Metaboxes;

if ( ! defined( 'ABSPATH' ) ) exit;

use Softdown\Admin\Dashboard\Fields\Accordion;
use Softdown\Admin\Dashboard\Fields\Box;
use Softdown\Admin\Dashboard\Fields\Button;
use Softdown\Admin\Dashboard\Fields\Checkbox;
use Softdown\Admin\Dashboard\Fields\Color;
use Softdown\Admin\Dashboard\Fields\Column;
use Softdown\Admin\Dashboard\Fields\Form;
use Softdown\Admin\Dashboard\Fields\Icon;
use Softdown\Admin\Dashboard\Fields\Image;
use Softdown\Admin\Dashboard\Fields\Input;
use Softdown\Admin\Dashboard\Fields\ItemsList;
use Softdown\Admin\Dashboard\Fields\Row;
use Softdown\Admin\Dashboard\Fields\Select;
use Softdown\Admin\Dashboard\Fields\Textarea;

class PostMetabox extends Metabox{

	protected $name = 'post_options';

  /**
  * 
  */
  public function getForm()
  {
    return [
      Form::make("post")->content([
        Box::make([
          "title" => __("Post options", "sd"),
          "class" => "mg-b",
          "slideable" => true,
          "slidedown" => get_post_type() == "post",
          "footer" => true
        ])
        ->slot("content", [
          Row::make(["class" => "input__row"])->children([
            // Don't change this
            Input::make("id", $this->post_id)->type("hidden"),
            Input::make("nonce")->value(wp_create_nonce("save_post_options"))->type("hidden"),
            Input::make("action", "save_post_options")->type("hidden"),
            Input::make("soft_post_type")->value(
              get_post_type()
            )->type("hidden")
            // End
          ]),
          Row::make(["class" => "input__row"])->children([
            Select::make("enable_software", get_post_type() == "software" || get_soft_post_type() == "software" || (get_post_type() == "page" && soft_option('soft_info_page')))
            ->label(__("Enable software box", "sd"))
            ->boolean()
            ->args([
              "depondsOn" =>  [
                "prop"    => "item.soft_post_type",
                "value"   => ["post", "page"],
                "comparator"=> "in"
              ]
            ]),
            Select::make("schema_type", "tech-schema")
            ->label(__("Schema type", "sd"))
            ->options([
              [
                "title" => __("Tech schema", "sd"),
                "value" => "tech-schema"
              ],
              [
                "title" => __("News schema", "sd"),
                "value" => "news-schema"
              ]
            ])
            ->titleKey("title")
            ->valueKey("value")
            ->args([
              "depondsOn" =>  [
                "prop"    => "item.enable_software",
                "value"   => false,
                "comparator"=> "=="
              ]
            ])
          ]),
          Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-3 mg-t-20 mg-b-20"])->children([
              Checkbox::make("cover.enable", false)
              ->label(__("Enable post cover", "sd"))
          ]),
          Row::make([])->children([
            Select::make("cover.type", "featured")
            ->label(__("Post header display", "sd"))
            ->options([
              [
                "title" => __("Featured image", "sd"),
                "value" => "featured"
              ],
              [
                "title" => __("Custom image", "sd"),
                "value" => "custom"
              ]
            ])
            ->titleKey("title")
            ->valueKey("value"),
            Row::make(["class" => "mg-b mg-t-10"])->children([
              Image::make("cover.image")
              ->event("addCover")
              ->label(__("Custom cover image", "sd"))
              ->args([
                "withLabel" => true,
                "class" => "mg-b"
              ])->args([
                "depondsOn" =>  [
                    "prop"    => "item.cover.type",
                    "value"   => "custom",
                    "comparator"=> "=="
                ]
              ])
          
            ]),
            Row::make(["class" => "input__row"])->children([
              Input::make("cover.desktop.height", 380)
              ->label(__("Cover image height (in pixels) on desktop", "sd"))
              ->type("number"),
              Input::make("cover.mobile.height", 230)
              ->label(__("Cover image height (in pixels) on mobile", "sd"))
              ->type("number"),
            ]),
            Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-3 mg-b-20 mg-t-20"])->children([
                Checkbox::make("hide_logo", false)
                ->label(__("Hide logo", "sd")),
            ]),
          ])->args([
            "depondsOn" =>  [
                "prop"    => "item.cover.enable",
                "value"   => true,
                "comparator"=> "=="
            ]
          ]),
          Accordion::make([
              "title" => __("Ads", "sd"),
              "class" => "with-border mg-t-10 mg-b-10"
          ])->slot("content", [
              Row::make(["class" => "input__row"])->children([
                  Select::make("disable_ads", false)
                  ->label(__("Disable ads", "sd"))
                  ->boolean(),
                  Select::make("ads_account", null)
                  ->options($this->getAdsAccounts())
                  ->label(__("Ads account", "sd"))
                  ->nullable()
                  ->args([
                      "depondsOn" =>  [
                          "prop"    => "item.disable_ads",
                          "value"   => false,
                          "comparator"=> "=="
                      ]
                  ])
              ]),
              Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                  Checkbox::make("header_banner", true)
                  ->label(__("Display header banner", "sd")),
                  Checkbox::make("footer_banner", true)
                  ->label(__("Display footer banner", "sd")),
              ])->args([
                  "depondsOn" =>  [
                      "prop"    => "item.disable_ads",
                      "value"   => false,
                      "comparator"=> "=="
                  ]
              ])
          ]),
          Accordion::make([
            "title" => __("Post auto update", "sd"),
            "class" => "with-border mg-b-10"
          ])->slot("content", [
            input::make("post_update.interval")
            ->label(__("Update interval (in days)", "sd"))
            ->type("number")
            ->args([
              "min" => 1
            ]),
            Row::make(["class" => "input__row"])->children([
              Select::make("post_update.publishing", false)
              ->label(__("Update publishing date", "sd"))
              ->boolean(),
              Select::make("post_update.updating", true)
              ->label(__("Update updating date", "sd"))
              ->boolean()
            ])->args([
              "depondsOn" =>  [
                "prop"    => "item.post_update.interval",
                "value"   => true,
                "comparator"=> "notEmpty"
              ]
            ])
          ]),
          Accordion::make([
            "title" => __("Related block options", "sd"),
            "class" => "with-border mg-b-10"
          ])->slot("content", [
            Select::make("related.on", "default")
            ->options($this->getRelatedOptions())
            ->titleKey("name")
            ->valueKey("value")
            ->label(__("Show related based on", "sd")),
            Select::make("related.category", null)
            ->label(__("Apps category", "sd"))
            ->endpoint("/wp-json/softdown/v2/category?_fields=id,title&post_id=".$this->post_id)
            ->valueKey("id")
            ->titleKey("title")
            ->props(["id", "title"])
            ->searchable()
            ->refreshable()
            ->nullable()
            ->args([
              "depondsOn" =>  [
                "prop"    => "item.related.on",
                "value"   => "category",
                "comparator"=> "=="
              ]
            ])->if(get_soft_post_type() == "post" || soft_option("default_category") == "category"),
            Select::make("related.categories", null)
            ->label(__("Apps category", "sd"))
            ->endpoint("/wp-json/softdown/v2/categories?_fields=id,title&post_id=".$this->post_id)
            ->valueKey("id")
            ->titleKey("title")
            ->props(["id", "title"])
            ->searchable()
            ->refreshable()
            ->nullable()
            ->args([
              "depondsOn" =>  [
                "prop"    => "item.related.on",
                "value"   => "categories",
                "comparator"=> "=="
              ]
            ])->if(soft_option("enable_apps_category")),
            Select::make("related.developer", null)
            ->label(__("Developers category", "sd"))
            ->endpoint("/wp-json/softdown/v2/developer?_fields=id,title&post_id=".$this->post_id)
            ->valueKey("id")
            ->titleKey("title")
            ->props(["id", "title"])
            ->searchable()
            ->refreshable()
            ->nullable()
            ->args([
              "depondsOn" =>  [
                "prop"    => "item.related.on",
                "value"   => "developer",
                "comparator"=> "=="
              ]
            ])->if(soft_option("enable_developer")),
            Select::make("related.tag", null)
            ->label(__("Apps category", "sd"))
            ->endpoint("/wp-json/softdown/v2/tags?_fields=id,title&post_id=".$this->post_id)
            ->valueKey("id")
            ->titleKey("title")
            ->props(["id", "title"])
            ->searchable()
            ->refreshable()
            ->nullable()
            ->args([
              "depondsOn" =>  [
                "prop"    => "item.related.on",
                "value"   => "tag",
                "comparator"=> "=="
              ]
            ]),
            Select::make("related.posts", [])
            ->label(get_soft_post_type() == "post" ? __("Custom posts", "sd") : __("Custom applications", "sd"))
            ->endpoint("/wp-json/softdown/v2/".(get_soft_post_type() == "post" ? "posts": "apps")."?_fields=id,title")
            ->valueKey("id")
            ->titleKey("title")
            ->props(["id", "title"])
            ->searchable()
            ->refreshable()
            ->multiple()
            ->nullable()
            ->limit(castToInteger(soft_option(get_soft_post_type() == "software" ? 'related_software.number' : "related_post.number", 5)))
            ->args([
              "depondsOn" =>  [
                "prop"    => "item.related.on",
                "value"   => "custom",
                "comparator"=> "=="
              ]
            ]),
            Row::make(["class" => "input__row"])->children([
              Select::make("related.orderby", "modified")->options([
                [
                    "title" => __("Modification date", "sd"),
                    "value" => "modified"
                ],
                [
                    "title" => __("Publishing date", "sd"),
                    "value" => "publish_date"
                ],
                [
                    "title" => __("Views", "sd"),
                    "value" => "views"
                ]
              ])
              ->titleKey("title")
              ->valueKey("value")
              ->label(__("Orderby", "sd")),
              Select::make("related.order", "DESC")->options([
                [
                    "title" => __("Descending", "sd"),
                    "value" => "DESC"
                ],
                [
                    "title" => __("Ascending", "sd"),
                    "value" => "ASC"
                ]
              ])
              ->titleKey("title")
              ->valueKey("value")
              ->label(__("Order", "sd")),
            ]),
          ])->if(soft_option("related_software.enable") || soft_option("related_post") ),
          Accordion::make([
            "title" => __("Sponsored app", "sd"),
            "class" => "with-border mg-b-5"
            ])->slot("content", [
            Checkbox::make("sponsored.disable", false)->args([
                "cls"   => "f-col-6  mg-b-20"
            ])
            ->label(__("Disable sponsored app", "sd")),
            Row::make()->children([
                Image::make("sponsored.image.path")
                ->event("addLogo")
                ->label(__("Image", "sd"))
                ->args([
                    "withLabel" => true,
                    "class" => "pd-2-5 mg-t-20 mg-b-10"
                ]),
                Row::make(["class" => "input__row"])->children([
                    Input::make("sponsored.image.width")
                    ->label(__("Image width (in pixels)", "sd"))
                    ->type("number"),
                    Input::make("sponsored.image.height")
                    ->label(__("Image height (in pixels)", "sd"))
                    ->type("number")
                ])
                ->args([
                    "depondsOn" =>  [
                        "prop"    => "item.sponsored.image.path",
                        "comparator"=> "notEmpty"
                    ]
                ]),
                Row::make(["class" => "input__row"])->children([
                    Select::make("sponsored.type", "normal")
                    ->label(__("Button edges", "sd"))
                    ->options([
                        [
                            "name"  => __("Normal", "sd"),
                            "value" => "normal",
                        ],
                        [
                            "name"  => __("Rounded", "sd"),
                            "value" => "round",
                        ]
                    ])
                    ->nullable(),
                    Color::make("sponsored.background", "#fff")
                    ->label(__("Background", "sd"))
                ]),
                Row::make(["class" => "input__row"])->children([
                    Input::make("sponsored.title.text")
                    ->label(__("Title", "sd")),
                    Color::make("sponsored.title.color")
                    ->label(__("Text color", "sd")),
                    Input::make("sponsored.title.size")
                    ->label(__("Font size (in pixels)", "sd"))
                    ->type("number")
                ]),
                Row::make(["class" => "input__row"])->children([
                    Input::make("sponsored.subtitle.text")
                    ->label(__("Subtitle", "sd")),
                    Color::make("sponsored.subtitle.color")
                    ->label(__("Text color", "sd")),
                    Input::make("sponsored.subtitle.size")
                    ->label(__("Font size (in pixels)", "sd"))
                    ->type("number")
                    
                ]),
                Row::make(["class" => "input__row"])->children([
                    Icon::make("sponsored.icon.code")
                    ->label(__("Icon", "sd")),
                    Color::make("sponsored.icon.color")
                    ->label(__("Icon color", "sd")),
                    Input::make("sponsored.icon.size")
                    ->label(__("Icon size (in pixels)", "sd"))
                    ->type("number")
                ]),
                Row::make(["class" => "input__row"])->children([
                    Input::make("sponsored.url")
                    ->label(__("Link", "sd")),
                    Select::make("sponsored.target", true)->boolean()
                    ->label(__("Open in new window", "sd"))
                    
                ]),
            ])
            ->args([
                "depondsOn" =>  [
                    "prop"    => "item.sponsored.disable",
                    "value"   => false,
                    "comparator"=> "=="
                ]
            ])
          ])->if(get_soft_post_type() == "software"),
          Accordion::make([
            "title" => __("Notes block", "sd"),
            "class" => "with-border mg-b-5"
            ])->slot("content", [
              Textarea::make("notes.text")
              ->label(__("Text", "sd"))
              ->rows(3),
              Row::make()->children([
                Row::make(["class" => "input__row"])->children([
                  Select::make("notes.type", "success")
                  ->label(__("Block type", "sd"))
                  ->options([
                      [
                          "name"  => __("Success", "sd"),
                          "value" => "success",
                      ],
                      [
                          "name"  => __("info", "sd"),
                          "value" => "Info",
                      ],
                      [
                          "name"  => __("warning", "sd"),
                          "value" => "Warning",
                      ],
                      [
                          "name"  => __("danger", "sd"),
                          "value" => "Danger",
                      ]
                  ])->nullable(),
                  Select::make("notes.align", "center")->options([
                    [
                        "value" => "right",
                        "title" => __("Right", "sd")
                    ],
                    [
                        "value" => "center",
                        "title" => __("Center", "sd")
                    ],
                    [
                        "value" => "left",
                        "title" => __("Left", "sd")
                    ]
                  ])
                  ->titleKey("title")
                  ->valueKey("value")
                  ->label(__("Text align", "sd"))
                  ->nullable(),
                ]),
                Row::make(["class" => "input__row"])->children([
                    Icon::make("notes.icon")
                    ->label(__("Icon", "sd"))
                ])
              ])
              ->args([
                  "depondsOn" =>  [
                      "prop"    => "item.notes.text",
                      "comparator"=> "notEmpty"
                  ]
              ])
          ])->if(get_soft_post_type() == "software"),
          Row::make(["class" => "mg-b"])->children([
            ItemsList::make("references", [])
            ->columns([
              Column::make("title")
              ->label(__("Title", "sd")),
              Column::make("link")
              ->label(__("Link", "sd"))
            ])
            ->fields([
              Input::make("title")
              ->label(__("Title", "sd")),
              Input::make("link")
              ->label(__("Link", "sd"))
            ])
            ->label(__("References", "sd"))
            ->key("link")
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
            ->label(__("faq", "sd"))
          ])->if(soft_option("post_faq_block") && get_soft_post_type() == "post")
        ])
        ->slot("footer", [
          Button::make("btn-primary")->spin(true)
          ->label(__("Save changes", "sd"))
          ->events(["onClick" => "submit"])
        ])
      ])
      ->args([
        "depondsOn" =>  [
          "prop"    => "item.builder.enable",
          "value"   => true,
          "comparator"=> "!="
        ]
      ])
      ->render()
    ];  
  }

  private function getAdsAccounts()
  {
      $accounts = soft_option("ads_accounts", []);
  if(!empty($accounts)){
         return array_map(function($account){
              return $account["id"];
         }, $accounts);
      }
      return [];
  }

  private function getRelatedOptions()
  {
    $options = [];
    if(get_soft_post_type() == "post" || soft_option("default_category") == "category"){
      $options[] = [
        "name"  => __("Default category", "sd"),
        "value" => "category"
      ];
    }
    if(soft_option("enable_apps_category") && get_soft_post_type() == "software"){
      $options[] = [
        "name"  => __("Apps category", "sd"),
        "value" => "categories"
      ];
    }
    if(soft_option("enable_developer") && get_soft_post_type() == "software"){
      $options[] = [
        "name"  => __("Developer", "sd"),
        "value" => "developer"
      ];
    }
    return array_merge($options, [
      [
        "name"  => __("Custom posts", "sd"),
        "value" => "custom"
      ],
      [
        "name"  => __("Tag", "sd"),
        "value" => "tag"
      ],
      [
        "name"  => __("Default", "sd"),
        "value" => "default"
      ]]);
  }

	/**
	 * Save software informations
	 */
	public function save_post_options()
	{
      if(!$this->request->id){
        wp_send_json_error([
          'message' => __('Malformed data!', 'sd'),
          'code'	=>	'danger',
        ], 419);
      }

      // Set post id
      $this->post_id = $this->request->id;

      // Update software details
      $this->form->save($this->request->inputs());

      if(!$this->request->enable_software && get_post_type( $this->request->id ) != "software"){
        delete_post_meta($this->request->id, 'soft_system');
        delete_post_meta($this->request->id, 'soft_post_type');
      }else{
        update_post_meta($this->request->id, 'soft_post_type', 'software');
      }
      wp_send_json_success([
        'message' => __('Post options has been saved successfully!', 'sd'),
        'code'	=>	'success',
        'ok'	=>	'true',
      ]);
	}

}
