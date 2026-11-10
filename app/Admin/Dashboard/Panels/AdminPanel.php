<?php

namespace Softdown\Admin\Dashboard\Panels;

use Softdown\Admin\Dashboard\Fields\Accordion;
use Softdown\Admin\Dashboard\Fields\Alert;
use Softdown\Admin\Dashboard\Fields\Box;
use Softdown\Admin\Dashboard\Fields\Button;
use Softdown\Admin\Dashboard\Fields\Checkbox;
use Softdown\Admin\Dashboard\Fields\Color;
use Softdown\Admin\Dashboard\Fields\Column;
use Softdown\Admin\Dashboard\Fields\File;
use Softdown\Admin\Dashboard\Fields\Form;
use Softdown\Admin\Dashboard\Fields\Icon;
use Softdown\Admin\Dashboard\Fields\Image;
use Softdown\Admin\Dashboard\Fields\Input;
use Softdown\Admin\Dashboard\Fields\ItemsList;
use Softdown\Admin\Dashboard\Fields\Menu;
use Softdown\Admin\Dashboard\Fields\Node;
use Softdown\Admin\Dashboard\Fields\Radio;
use Softdown\Admin\Dashboard\Fields\Row;
use Softdown\Admin\Dashboard\Fields\Select;
use Softdown\Admin\Dashboard\Fields\Slug;
use Softdown\Admin\Dashboard\Fields\Template;
use Softdown\Admin\Dashboard\Fields\Text;
use Softdown\Admin\Dashboard\Fields\Textarea;
use Softdown\Admin\Dashboard\Fields\Upload;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Class for creating soft panel
 */
class AdminPanel extends BasePanel{
    
	/**
	 * @var string $action
	 */
	protected $title = "theme-settings";

	/**
	 * @var string $optionName
	 */
	protected $optionName = "soft_options";

    public function __construct()
    {
        $this->submenus = [
            [
                "parent" => $this->name,
                "page_title" => __("Theme settings", "sd"),
                "path" => "admin.php?page=softdown_dashboard",
                "icon"  => "icon-cog",
                "capability" => "manage_options",
                "slug" => "softdown_dashboard",
                "callback" => array($this, 'render_panel'),
                "position" => null
            ],
            [
                "parent" => $this->name,
                "path" => "admin.php?page=softdown_import",
                "icon"  => "icon-export",
                "page_title" => "migrate-settings",
                "capability" => "manage_options",
                "slug" => "softdown_import",
                "callback" => array((new ImportExport()), 'render_panel'),
                "position" => null
            ],
            [
                "parent" => $this->name,
                "path" => "admin.php?page=softdown_demos",
                "icon"  => "icon-eye",
                "page_title" => "theme-demos",
                "capability" => "manage_options",
                "slug" => "softdown_demos",
                "callback" => array((new Demos()), 'render_panel'),
                "position" => null
            ],
            [
                "parent" => $this->name,
                "path" => "admin.php?page=softdown_googleplay",
                "icon"  => "icon-googleplay",
                "page_title" => "google-play",
                "capability" => "manage_options",
                "slug" => "softdown_googleplay",
                "callback" => array((new GooglePlay()), 'render_panel'),
                "position" => null
            ],
            [
                "parent" => $this->name,
                "path" => "admin.php?page=softdown_about",
                "icon"  => "icon-question-circle-o",
                "page_title" => "about",
                "capability" => "manage_options",
                "slug" => "softdown_about",
                "callback" => array((new AboutTheme()), 'render_panel'),
                "position" => null
            ]
        ];
        parent::__construct();
    }

	public function register_hooks()
	{
        add_action('wp_ajax_save_'.$this->optionName, array($this, 'save_'.$this->optionName));
	}

    public function getPanel($ignorePage = false)
    {
        if(!$this->request->is("softdown_dashboard") && !$ignorePage){
            return [];
        }
		$this->setPanelForm();
        return [
            Row::make(["class" => "dashbord-container f-row align-start"])->children([
                Row::make(["class" => "pd-5 f-col-3 aside"])->children([
                    Menu::make("dashboard-menu", ["class" => "box-header shadow radius-8"])->content([
                        Node::make("ul", [
                            "label" => __("General settings", "sd"),
                            "id"    => "general-settings",
                            "icon"  => "icon-cog",
                            "active"=> true,
                        ]),
                        Node::make("ul", [
                            "id"    =>  "theme-header",
                            "label" =>  __("Theme header", "sd"),
                            "icon"  => "icon-box",
                            "active"=> false,
                        ]),
                        Node::make("ul", [
                            "id"    =>  "theme-footer",
                            "label" =>  __("Theme footer", "sd"),
                            "icon"  => "icon-credit-card-alt",
                            "active"=> false,
                        ]),
                        Node::make("ul", [
                            "icon"  => "icon-doc",
                            "label" => __("Pages settings", "sd"),
                            "active"=> false,
                            "opened"=> false,
                        ])
                        ->childrens([
                            Node::make("li", [
                                "id"    =>  "homepage",
                                "label" =>  __("Homepage", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "software-page",
                                "label" =>  __("App page", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "post-page",
                                "label" =>  __("Post page", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "download-page",
                                "label" =>  __("Download page", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "releases-page",
                                "label" =>  __("Releases page", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "category-page",
                                "label" =>  __("Category page", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "apps-category-page",
                                "label" =>  __("Apps category page", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "developer-page",
                                "label" =>  __("Developer page", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "os-page",
                                "label" =>  __("Operating system page", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "tag-page",
                                "label" =>  __("Tag page", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "search-page",
                                "label" =>  __("Search page", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "normal-page",
                                "label" =>  __("Normal page", "sd"),
                            ])
                        ]),
                        Node::make("ul", [
                            "id"    => "appearance-settings",
                            "icon"  => "icon-brush",
                            "label" => __("Appearance", "sd"),
                            "active"=> false,
                        ]),
                        Node::make("ul", [
                            "id"    => "ads-settings",
                            "icon"  => "icon-megaphone",
                            "label" => __("Ads", "sd"),
                            "opened"=> true,
                        ]),
                        Node::make("ul", [
                            "icon"  => "icon-wrench",
                            "label" => __("Miscellaneous settings", "sd")
                        ])
                        ->childrens([
                            Node::make("li", [
                                "id"    =>  "typography",
                                "label" =>  __("Typography", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "icons",
                                "label" =>  __("Icons", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "socials",
                                "label" =>  __("Socials", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "performance",
                                "label" =>  __("Website performance", "sd"),
                            ]),
                            Node::make("li", [
                                "id"    =>  "seo",
                                "label" =>  __("SEO", "sd"),
                            ]),
                        ]),
                    ])
                ]),
                Row::make(["class" => "pd-5 f-col-9 f-row"])->children([
                    Form::make($this->optionName, ["class" => "form-container shadow radius-8 bg-white"])->content([
                        Row::make(["class" => "input__row"])->children([
                            // Don't change this
                            Input::make("nonce")->value(wp_create_nonce("save_".$this->optionName))->type("hidden"),
                            Input::make("action", "save_".$this->optionName)->type("hidden"),
                            Input::make("reset")->type("hidden")->value(false),
                            // End
                        ]),

                        Box::make([
                            "class"  => "soft__panel",
                            "id"     => "theme-dash",
                            "boxCls" => "box-content-panel",
                            "footerCls" => "justify-space-between",
                            "footer" => true,
                            "header" => false
                        ])
                        ->slot("content", [
                            Accordion::make([
                                "title" => __("General theme settings", "sd"),
                                "subtitle"=> __("Customize your theme layout and more options", "sd"),
                                "uuid" => "general-settings",
                                "slideable"=> false,
                                "hideable"=> true,
                                "cls"   => "c-accordion"
                            ])->slot("content", [
                                Template::make("theme_layout", "full")->options([
                                    [
                                        "value"     => "full",
                                        "preview"   => get_template_directory_uri(  ). '/app/Admin/assets/images/full.svg',
                                    ],
                                    [
                                        "value"     => "boxed",
                                        "preview"   => get_template_directory_uri(  ). '/app/Admin/assets/images/boxed.svg',
                                    ]
                                ])
                                ->label(__("Theme style", "sd"))
                                ->size("small"),
                                Image::make("logo")
                                ->event("addLogo")
                                ->label(__("Theme logo", "sd"))
                                ->args([
                                    "withLabel" => true,
                                    "class" => "pd-2-5 mg-t-20"
                                ]),
                                Image::make("favicon")
                                ->event("addFavicon")
                                ->label(__("Theme favicon", "sd"))
                                ->args([
                                    "withLabel" => true,
                                    "class" => "pd-2-5 mg-b-10 mg-t-10"
                                ]),
                                Input::make("logo_alt", get_bloginfo( "name"))
                                ->label(__("Alt logo text", "sd"))
                                ->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.logo",
                                        "comparator"=> "notEmpty"
                                    ]
                                ]),
                                Select::make("placeholder_behavior", "alt")->options([
                                    [
                                        "title" => __("Hide image", "sd"),
                                        "value" => "hide"
                                    ],
                                    [
                                        "title" => __("Display placeholder", "sd"),
                                        "value" => "alt"
                                    ]
                                ])
                                ->titleKey("title")
                                ->valueKey("value")
                                ->label(__("Missing image action", "sd")),
                                Image::make("placeholder", "placeholder.svg")
                                ->event("addPlaceholder")
                                ->label(__("Image placeholder", "sd"))
                                ->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.placeholder_behavior",
                                        "value"   => "alt",
                                        "comparator"=> "=="
                                    ],
                                    "withLabel" => true,
                                    "class" => "pd-2-5 mg-b-10 mg-t-10"
                                ]),
                                Checkbox::make("selection.enabled", true)->args([
                                    "cls"   => "f-col-6 mg-b-20 mg-t-20"
                                ])
                                ->label(__("Enable user selection", "sd"))
                                ->description(__("Allow the visitor to select and copy text", "sd")),
                                Input::make("selection.message", __("Copying is not allowed!", "sd"))
                                ->label(__("Message for visitor", "sd"))
                                ->description(__("Message to display to visitor when trying to copy text", "sd"))
                                ->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.selection.enabled",
                                        "value"   => true,
                                        "comparator"=> "!="
                                    ]
                                ]),
                                Row::make(["class" => "input__row"])->children([
                                    Color::make("selection.background")
                                    ->label(__("Background of selected text", "sd")),
                                    Color::make("selection.color")
                                    ->label(__("Color of selected text", "sd"))
                                ])
                                ->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.selection.enabled",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ]),
                                Input::make("tracking_id")
                                ->label(__("Google analytics", "sd")),
                            ]),
                            Accordion::make([
                                "title" => __("Theme header", "sd"),
                                "subtitle"=> __("Customize header elements and style", "sd"),
                                "uuid" => "theme-header",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                        
                                Template::make("header_layout", "boxed")->options([
                                    [
                                        "value"     => "full",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/full.svg',
                                    ],
                                    [
                                        "value"     => "boxed",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/boxed.svg',
                                    ]
                                ])
                                ->label(__("Header layout", "sd"))
                                ->size("small")->args([
                                    "withLabel" => true,
                                    "class" => "pd-2-5 mg-b-20"
                                ]),
                                Radio::make("header.device", "desktop")->options([
                                    ["icon" => "icon-laptop", "value" => "desktop"],
                                    ["icon" => "icon-mobile", "value" => "mobile"]
                                ])
                                ->args([
                                    "class" => "f-col-6 mg-auto mg-b-20 medium"
                                ])
                                ->label(__("Options based on device", "sd")),
                                Row::make(["class" => "mg-b-20"])->children([
                                    // Checkbox::make("header.desktop.sticky", false)->args([
                                    //     "cls"   => "f-col-6 mg-b-20"
                                    // ])
                                    // ->label(__("Stick menu", "sd"))
                                    // ->description(__("Make menu fixed to the top of page", "sd")),
                                    Checkbox::make("header.desktop.icon", true)->args([
                                        "cls"   => "f-col-6 mg-b-20"
                                    ])
                                    ->label(__("Enable menu icons", "sd"))
                                    ->description(__("Enable icons in the primary menu", "sd"))
                                ])->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.header.device",
                                        "value"   => "desktop",
                                        "comparator"=> "=="
                                    ]
                                ]),
                                Row::make(["class" => "mg-b-20"])->children([
                                    Checkbox::make("header.mobile.icon", true)->args([
                                        "cls"   => "f-col-6 mg-b-20"
                                    ])
                                    ->label(__("Enable menu icons", "sd"))
                                    ->description(__("Enable icons in the primary menu", "sd"))
                                ])->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.header.device",
                                        "value"   => "mobile",
                                        "comparator"=> "=="
                                    ]
                                ]),
                                Textarea::make("custom_header_code")
                                ->direction("ltr")
                                ->rows(11)
                                ->label(__("Custom code", "sd"))
                                ->description(__("Add custom style and javascript codes", "sd")),
                            ]),
                            Accordion::make([
                                "title" => __("Theme footer", "sd"),
                                "subtitle"=> __("Customize footer elements and style", "sd"),
                                "uuid" => "theme-footer",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-b-20"])->children([
                                    Checkbox::make("hide_footer", false)
                                    ->label(__("Hide footer", "sd"))
                                    ->description(__("Hide the footer widgets area", "sd")),
                                    Checkbox::make("totop_button",false)
                                    ->label(__("Go to top", "sd"))
                                    ->description(__("Enable button to scroll to the top of page", "sd"))
                                ]),
                                Row::make([])->children([
                                    Select::make("totop_position", "right")->options([
                                        [
                                            "title" => __("Right", "sd"),
                                            "value" => "right"
                                        ],
                                        [
                                            "title" => __("Left", "sd"),
                                            "value" => "left"
                                        ]
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("Button position", "sd")),
                                    Icon::make("totop_icon")
                                    ->label(__("Button icon", "sd"))
                                ])->args([
                                    "class" => "input__row mg-b-20",
                                    "depondsOn" =>  [
                                        "prop"    => "item.totop_button",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ]),
                                Row::make(["class" => "input__row mg-b-10"])->children([
                                    Textarea::make("copyright")
                                    ->label(__("Copyright text", "sd"))
                                    ->rows(3)
                                ]),
                                ItemsList::make("footer.parts", [
                                    [
                                        "title" => __("Menu", "sd"),
                                        "value" => "menu"
                                    ],
                                    [
                                        "title" => __("Copyright", "sd"),
                                        "value" => "copyright"
                                    ],
                                    [
                                        "title" => __("Social buttons", "sd"),
                                        "value" => "social"
                                    ],
                                ])
                                ->columns([
                                    Column::make("title")
                                    ->label(__("Item", "sd"))
                                ])
                                ->key("value")
                                ->disable()
                                ->label(__("Footer display order", "sd"))
                                ->args(["class" => "mg-b-10", "hidden_actions" => ["edit"]]),
                                Row::make(["class" => "input__row mg-b-20"])->children([
                                    Textarea::make("custom_footer_code")
                                    ->label(__("Custom code", "sd"))
                                    ->direction("ltr")
                                    ->rows(11)
                                    ->description(__("You can add custom style and javascript code", "sd"))
                                ]),
                                Accordion::make([
                                    "title" => __("Sponsored app", "sd"),
                                    "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                    Checkbox::make("sponsored.enabled", false)->args([
                                        "cls"   => "f-col-6  mg-b-20"
                                    ])
                                    ->label(__("Enable sponsored app", "sd")),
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
                                            "prop"    => "item.sponsored.enabled",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("Homepage", "sd"),
                                "subtitle" => __("Customize Home page elements", "sd"),
                                "uuid" => "homepage",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Template::make("home_template", "left")->options([
                                    [
                                        "value"     => "left",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/left.svg',
                                    ],
                                    [
                                        "value"     => "right",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/right.svg',
                                    ],
                                    [
                                        "value"     => "none",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/none.svg',
                                    ]
                                ])
                                ->label(__("Home template", "sd"))
                                ->size("small"),
                                Row::make(["class" =>  "mg-b-20"]),
                                Template::make("home_display", "list")->options([
                                    [
                                        "value"     => "list",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/list.svg',
                                    ],
                                    [
                                        "value"     => "grid",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/grid.svg',
                                    ]
                                ])
                                ->label(__("Home display", "sd"))
                                ->size("small"),
                                Row::make(["class" =>  "mg-b-20"]),
                                Select::make("home_layout", "post")->options([
                                    [
                                        "title" => __("Show as posts", "sd"),
                                        "value" => "post"
                                    ],
                                    [
                                        "title" => __("Show as apps", "sd"),
                                        "value" => "soft"
                                    ]
                                ])
                                ->titleKey("title")
                                ->valueKey("value")
                                ->label(__("Home layout", "sd")),
                                Accordion::make([
                                    "title" => __("Ads", "sd"),
                                    "class" => "with-border mg-t-20",
                                    "opened"=> true
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("home_ads", true)
                                        ->label(__("Enable ads", "sd"))
                                        ->boolean(),
                                        Select::make("home_default_ads", null)
                                        ->options($this->getAdsAccounts())
                                        ->label(__("Default ads account", "sd"))
                                        ->nullable()
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.home_ads",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("home_header_banner", false)
                                        ->label(__("Display header banner", "sd")),
                                        Checkbox::make("home_footer_banner", false)
                                        ->label(__("Display footer banner", "sd")),
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.home_ads",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("App page", "sd"),
                                "subtitle" => __("Customize app page elements", "sd"),
                                "uuid" => "software-page",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Template::make("software_template", "left")->options([
                                    [
                                        "value"     => "left",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/left.svg',
                                    ],
                                    [
                                        "value"     => "right",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/right.svg',
                                    ],
                                    [
                                        "value"     => "none",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/none.svg',
                                    ]
                                ])
                                ->label(__("App page layout", "sd"))
                                ->size("small"),
                                Row::make(["class" => "mg-t-20"])->children([
                                    Select::make("default_category", "category")->options([
                                        [
                                            "value"    => "category",
                                            "name"     => __("Default category", "sd")
                                        ],
                                        [
                                            "value"    => "categories",
                                            "name"     => __("Apps category", "sd")
                                        ],
                                    ])
                                    ->label(__("Default taxonomy", "sd"))
                                ]),
                                Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-b-20 mg-t-20"])->children([
                                    Checkbox::make("application_schema", true)
                                    ->label(__("Enable application schema", "sd"))
                                ]),
                                Accordion::make([
                                    "title" => __("Operating systems", "sd"),
                                    "class" => "with-border mg-b-5 mg-t-20"
                                ])->slot("content", [
                                    Row::make(["class" => "alert mg-b-10 info"])->children([
                                        Text::make("paragraph")->value(
                                            __("In this section you can add/remove operating system as well as customize the OS permalink base structure (In case you add apps in the apps section).", "sd")
                                        )
                                    ]),
                                    ItemsList::make("os", [])
                                    ->columns([
                                        Column::make("icon")
                                        ->label(__("Icon", "sd"))
                                        ->component("v-icon-preview"),
                                        Column::make("title")
                                        ->label(__("OS title", "sd")),
                                        Column::make("slug")
                                        ->label(__("OS slug", "sd"))
                                    ])
                                    ->fields([
                                        Row::make(["class" => "alert mg-t-10 mg-b-10 info"])->children([
                                            Text::make("paragraph")->value(
                                                __("The slug must be unique and must be entirely Unicode alpha-numeric characters (a-z) as well as ASCII dashes (-) and ASCII underscores (_).", "sd")
                                            )
                                        ]),
                                        Input::make("id")
                                        ->label(__("Unique ID", "sd"))
                                        ->type("hidden")
                                        ->args([
                                            "unique" => true
                                        ]),
                                        Row::make(["class" => "input__row align-start"])->children([
                                            Input::make("title")
                                            ->label(__("OS title", "sd")),
                                            Input::make("en_title")
                                            ->label(__("OS name in english", "sd"))
                                            ->description(__("This title will be used in software schema", "sd"))
                                        ]),
                                        Row::make(["class" => "input__row"])->children([
                                            Icon::make("icon")
                                            ->label(__("OS icon", "sd")),
                                            Color::make("color")
                                            ->label(__("OS color", "sd"))
                                        ]),
                                        Slug::make("slug", "")
                                        ->path(get_home_url())
                                        ->label(__("OS slug", "sd"))
                                        ->description(__("Please, don't forget to save changes from ", "sd") . "<a href=\"".admin_url('options-permalink.php')."\" target=\"_blank\">".__("Settings > Permalinks.", "sd")."</a>")
                                        ->args([
                                            "isPath" =>  true
                                        ])
                                    ])
                                    ->label(__("Operating systems", "sd"), false)
                                    ->key("name")
                                    ->duplicable()
                                ]),
                                Accordion::make([
                                    "title" => __("Ads", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("software_ads", true)
                                        ->label(__("Enable ads", "sd"))
                                        ->boolean(),
                                        Select::make("software_default_ads", null)
                                        ->options($this->getAdsAccounts())
                                        ->label(__("Default ads account", "sd"))
                                        ->nullable()
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.software_ads",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("software_header_banner", false)
                                        ->label(__("Display header banner", "sd")),
                                        Checkbox::make("software_footer_banner",false)
                                        ->label(__("Display footer banner", "sd")),
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.software_ads",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ]),
                                Accordion::make([
                                    "title" => __("App header", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Template::make("software_header.layout", 1)->options([
                                        [
                                            "value"     => 1,
                                            "title"     => __("Layout #1", "sd"),
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/software_header_1.svg',
                                        ],
                                        [
                                            "value"     => 2,
                                            "title"     => __("Layout #2", "sd"),
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/software_header_2.svg',
                                        ],
                                        [
                                            "value"     => 3,
                                            "title"     => __("Layout #3", "sd"),
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/software_header_3.svg',
                                        ],
                                        [
                                            "value"     => 4,
                                            "title"     => __("Layout #4", "sd"),
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/software_header_4.svg',
                                        ],
                                        [
                                            "value"     => 5,
                                            "title"     => __("Layout with cover #1", "sd"),
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/software_header_5.svg',
                                        ],
                                        [
                                            "value"     => 6,
                                            "title"     => __("Layout with cover #2", "sd"),
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/software_header_6.svg',
                                        ]
                                    ])
                                    ->label(__("App header layout", "sd"))
                                    ->size("small")->args([
                                        "class" => "mg-t-20 mg-b-20"
                                    ]),
                                    Accordion::make([
                                        "title" => __("Breadcrumbs", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Checkbox::make("breadcrumbs.software.enabled", true)->args([
                                            "cls"   => "f-col-6  mg-b-20"
                                        ])
                                        ->label(__("Enable breadcrumbs", "sd"))
                                        ->description(__("Show breadcrumbs on top of the app", "sd")),
                                        Row::make(["class" => "input__row"])->children([
                                            Input::make("breadcrumbs.software.separator.symbol", "/")
                                            ->label(__("Separator", "sd")),
                                            Input::make("breadcrumbs.software.hometext", __('Home', 'sd'))
                                            ->label(__("Home title", "sd")),
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.breadcrumbs.software.enabled",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Accordion::make([
                                        "title" => __("App logo", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Radio::make("software_header.logo.device", "desktop")->options([
                                            ["icon" => "icon-laptop", "value" => "desktop"],
                                            ["icon" => "icon-mobile", "value" => "mobile"]
                                        ])
                                        ->args([
                                            "class" => "f-col-6 mg-auto mg-t-10 medium"
                                        ])
                                        ->label(__("Options based on device", "sd")),
                                        Row::make(["class" => "mg-t-20"])->children([
                                            Row::make(["class" => "input__row"])->children([
                                                Select::make("software_header.desktop.logo.form")->options([
                                                    [
                                                        "name" => __("Square", "sd"),
                                                        "value"=> "square",
                                                    ],
                                                    [
                                                        "name" => __("Circle", "sd"),
                                                        "value"=> "circle",
                                                    ]
                                                ])
                                                ->titleKey("name")
                                                ->valueKey("value")
                                                ->label(__("App logo form", "sd"))
                                            ]),
                                            Row::make(["class" => "input__row"])->children([
                                                Input::make("software_header.desktop.logo.height", 80)
                                                ->label(__("App logo width (in pixels)", "sd"))
                                                ->type("number"),
                                                Input::make("software_header.desktop.logo.width", 80)
                                                ->label(__("App logo height (in pixels)", "sd"))
                                                ->type("number"),
                                            ]),
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.software_header.logo.device",
                                                "value"   => "desktop",
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Row::make(["class" => "mg-t-20"])->children([
                                            Row::make(["class" => "input__row"])->children([
                                                Select::make("software_header.mobile.logo.form")->options([
                                                    [
                                                        "name" => __("Square", "sd"),
                                                        "value"=> "square",
                                                    ],
                                                    [
                                                        "name" => __("Circle", "sd"),
                                                        "value"=> "circle",
                                                    ]
                                                ])
                                                ->titleKey("name")
                                                ->valueKey("value")
                                                ->label(__("App logo form", "sd"))
                                            ]),
                                            Row::make(["class" => "input__row"])->children([
                                                Input::make("software_header.mobile.logo.height", 80)
                                                ->label(__("App logo width (in pixels)", "sd"))
                                                ->type("number"),
                                                Input::make("software_header.mobile.logo.width", 80)
                                                ->label(__("App logo height (in pixels)", "sd"))
                                                ->type("number"),
                                            ]),
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.software_header.logo.device",
                                                "value"   => "mobile",
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Accordion::make([
                                        "title" => __("App meta", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-3 mg-b-20"])->children([
                                            Checkbox::make("software_meta.enable", true)
                                            ->label(__("Enable app meta", "sd"))
                                        ]),
                                        Row::make()->children([
                                            Radio::make("software_header.meta.device", "desktop")->options([
                                                ["icon" => "icon-laptop", "value" => "desktop"],
                                                ["icon" => "icon-mobile", "value" => "mobile"]
                                            ])
                                            ->args([
                                                "class" => "f-col-6 mg-auto mg-t-10 mg-b-20 medium"
                                            ])
                                            ->label(__("Options based on device", "sd")),
                                            Row::make()->children([
                                                Template::make("software_meta.desktop.meta.layout", 1)->options([
                                                    [
                                                        "value"     => 1,
                                                        "title"     => __("Layout #1", "sd"),
                                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/software_meta_1.svg',
                                                    ],
                                                    [
                                                        "value"     => 2,
                                                        "title"     => __("Layout #2", "sd"),
                                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/software_meta_2.svg',
                                                    ]
                                                ])
                                                ->label(__("App meta layout", "sd"))
                                                ->size("small")->args([
                                                    "class" => "mg-t-20 mg-b-20"
                                                ]),
                                                Row::make(["class" => "input__row align-start"])->children([
                                                    Select::make("software_meta.desktop.elements", ["author", "date", "rating", "release", "category", "comments", "ribbon"])->options([
                                                        [
                                                            "title" => __("Date", "sd"),
                                                            "value" => "date"
                                                        ],
                                                        [
                                                            "title" => __("Author", "sd"),
                                                            "value" => "author"
                                                        ],
                                                        [
                                                            "title" => __("Category", "sd"),
                                                            "value" => "category"
                                                        ],
                                                        [
                                                            "title" => __("Comments", "sd"),
                                                            "value" => "comments"
                                                        ],
                                                        [
                                                            "title" => __("Rating", "sd"),
                                                            "value" => "rating"
                                                        ],
                                                        [
                                                            "title" => __("Release", "sd"),
                                                            "value" => "release"
                                                        ],
                                                        [
                                                            "title" => __("Ribbon", "sd"),
                                                            "value" => "ribbon"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->multiple()
                                                    ->label(__("App meta elements", "sd"))
                                                    ->description(__("Meta elements will be displayed according to the selection order", "sd")),
                                                    Select::make("software_time", "published_time")->options([
                                                        [
                                                            "title" => __("Published time", "sd"),
                                                            "value" => "published_time"
                                                        ],
                                                        [
                                                            "title" => __("Updated time", "sd"),
                                                            "value" => "modified_time"
                                                        ],
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("App date/time", "sd"))
                                                    ->args([
                                                        "depondsOn" =>  [
                                                            "prop"    => "item.software_meta.desktop.elements",
                                                            "value"   => "date",
                                                            "comparator"=> "contains"
                                                        ]
                                                    ])
                                                ])
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.software_header.meta.device",
                                                    "value"   => "desktop",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make()->children([
                                                Template::make("software_meta.mobile.meta.layout", 1)->options([
                                                    [
                                                        "value"     => 1,
                                                        "title"     => __("Layout #1", "sd"),
                                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/software_meta_1.svg',
                                                    ],
                                                    [
                                                        "value"     => 2,
                                                        "title"     => __("Layout #2", "sd"),
                                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/software_meta_2.svg',
                                                    ]
                                                ])
                                                ->label(__("App meta layout", "sd"))
                                                ->size("small")->args([
                                                    "class" => "mg-t-20 mg-b-20"
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Select::make("software_meta.mobile.elements", ["author", "date", "rating", "release", "category", "comments", "ribbon"])->options([
                                                        [
                                                            "title" => __("Date", "sd"),
                                                            "value" => "date"
                                                        ],
                                                        [
                                                            "title" => __("Author", "sd"),
                                                            "value" => "author"
                                                        ],
                                                        [
                                                            "title" => __("Category", "sd"),
                                                            "value" => "category"
                                                        ],
                                                        [
                                                            "title" => __("Comments", "sd"),
                                                            "value" => "comments"
                                                        ],
                                                        [
                                                            "title" => __("Rating", "sd"),
                                                            "value" => "rating"
                                                        ],
                                                        [
                                                            "title" => __("Release", "sd"),
                                                            "value" => "release"
                                                        ],
                                                        [
                                                            "title" => __("Ribbon", "sd"),
                                                            "value" => "ribbon"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->multiple()
                                                    ->label(__("App meta elements", "sd"))
                                                ])
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.software_header.meta.device",
                                                    "value"   => "mobile",
                                                    "comparator"=> "=="
                                                ]
                                            ])
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.software_meta.enable",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                    ]),
                                ]),
                                Accordion::make([
                                    "title" => __("Software metabox", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Row::make(["class" => "input__row mg-b-20"])->children([
                                        Input::make("info_title", __('Software details', 'sd'))
                                        ->label(__("Software box title", "sd")),
                                        Select::make("info_position", "bottom")->options([
                                            [
                                                "title" => __("Bottom", "sd"),
                                                "value" => "bottom"
                                            ],
                                            [
                                                "title" => __("Top", "sd"),
                                                "value" => "top"
                                            ],
                                            [
                                                "title" => __("In sidebar", "sd"),
                                                "value" => "side"
                                            ]
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value")
                                        ->label(__("Software box position", "sd")),
                                    ]),
                                    Template::make("info_format", "default")->options([
                                        [
                                            "value"     => "default",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/default.svg',
                                        ],
                                        [
                                            "value"     => "columns",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/columns.svg',
                                        ],
                                        [
                                            "value"     => "rows",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/rows.svg',
                                        ],
                                        [
                                            "value"     => "lines",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/lines.svg',
                                        ],
                                        [
                                            "value"     => "slider",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/slider.svg',
                                        ]
                                    ])
                                    ->label(__("Table layout", "sd"))
                                    ->size("small")
                                    ->args([
                                        "class" =>  "mg-b-10"
                                    ]),
                                    Select::make("spec.direction", "column")->options([
                                        [
                                            "title" => __("Rows", "sd"),
                                            "value" => "row"
                                        ],
                                        [
                                            "title" => __("Columns", "sd"),
                                            "value" => "column"
                                        ]
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->nullable()
                                    ->label(__("Spec flex direction", "sd"))
                                    ->args([
                                        "class" =>  "mg-b-10"
                                    ]),
                                    ItemsList::make("specs", [
                                        [
                                        "name"    => "name",
                                        "title" =>  __("Application name", "sd")
                                        ],
                                        [
                                            "name"    => "author",
                                            "title" =>  __("Developer", "sd")
                                        ],
                                        [
                                            "name"    => "system",
                                            "title" =>  __("Operating system", "sd")
                                        ],
                                        [
                                            "name"    => "release",
                                            "title" =>  __("Release date", "sd")
                                        ],
                                        [
                                            "name"    => "license",
                                            "title" =>  __("Application license", "sd")
                                        ],
                                        [
                                            "name"    => "size",
                                            "title" =>  __("Application size", "sd")
                                        ],
                                        [
                                            "name"    => "price",
                                            "title" =>  __("Application price", "sd")
                                        ],
                                        [
                                            "name"    => "license",
                                            "title" =>  __("Application license", "sd")
                                        ],
                                        [
                                            "name"    => "version",
                                            "title" =>  __("Release number", "sd")
                                        ],
                                        [
                                            "name"    => "language",
                                            "title" =>  __("Application languages", "sd")
                                        ]
                                    ])
                                    ->columns([
                                        Column::make("icon")
                                        ->label(__("Icon", "sd"))
                                        ->component("v-icon-preview"),
                                        Column::make("title")
                                        ->label(__("Name", "sd"))
                                    ])
                                    ->fields([
                                        Input::make("title")
                                        ->label(__("Title", "sd")),
                                        Input::make("name")
                                        ->label(__("Name", "sd"))
                                        ->description(__("The name must be a key of application specs array", "sd")),
                                        Icon::make("icon")
                                        ->label(__("Icon", "sd"))
                                    ])
                                    ->label($this->form->input("info_title"), false)
                                    ->uniquable("name")
                                    ->key("name")
                                ]),
                                Accordion::make([
                                    "title" => __("Related apps block", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Checkbox::make("related_software.enable", false)->args([
                                        "cls"   => "f-col-6  mg-b-20 mg-t-20"
                                    ])
                                    ->label(__("Enable related apps box", "sd")),
                                    Row::make(["class" => "input__row"])->children([
                                        Input::make("related_software.unique", soft_rand(8))->type("hidden"),
                                        Input::make("related_software.title", __("You may also like", "sd"))
                                        ->label(__("Title", "sd")),
                                        Input::make("related_software.number", 4)
                                        ->label(__("Number of results", "sd"))
                                        ->type("number"),
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.related_software.enable",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ]),
                                    Row::make(["class" => "input__row mg-b-20"])->children([
                                        Select::make("related_software.software_title", "default")->options([
                                            [
                                                "title" => __("Default", "sd"),
                                                "value" => "default"
                                            ],
                                            [
                                                "title" => __("App name", "sd"),
                                                "value" => "soft_name"
                                            ],
                                            [
                                                "title" => __("App/Post title", "sd"),
                                                "value" => "post_title"
                                            ]
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value")
                                        ->label(__("Software title", "sd"))
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.related_software.enable",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ]),
                                    Row::make()->children([
                                        Template::make("related_software.id", "block_grid")->options([
                                            [
                                                "value"     => "block_grid",
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/block_grid.svg',
                                            ],
                                            [
                                                "value"     => "block_two_columns",
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/block_two_columns.svg',
                                            ],
                                            [
                                                "value"     => "block_one_column",
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/block_one_column.svg',
                                            ],
                                            [
                                                "value"     => "slider_block",
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/slider_block.svg',
                                            ]
                                        ])
                                        ->args([
                                            "class" => "mg-b-20 mg-t-20"
                                        ])
                                        ->label(__("Related apps block template", "sd"))
                                        ->size("medium"),
                                        Accordion::make([
                                            "title" => __("Custom style", "sd"),
                                            "class" => "with-border mg-b-5 mg-t-10"
                                        ])->slot("content", [
                                            Color::make("related_software.style.background", null)
                                            ->label(__("Block background color", "sd")),
                                            Accordion::make([
                                                "title" => __("Block header style", "sd"),
                                                "class" => "with-border mg-t-10 mg-b-5"
                                            ])->slot("content", [
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Color::make("related_software.style.header.background", null)
                                                        ->label(__("Background color", "sd")),
                                                        Color::make("related_software.style.header.border", null)
                                                        ->label(__("Border color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Icon::make("related_software.style.header.icon.code")
                                                        ->label(__("Icon", "sd")),
                                                        Input::make("related_software.style.header.icon.size", null)
                                                        ->label(__("Icon size", "sd"))
                                                        ->type("number")
                                                    ]),
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Color::make("related_software.style.header.icon.background", null)
                                                        ->label(__("Icon background", "sd")),
                                                        Color::make("related_software.style.header.icon.color", null)
                                                        ->label(__("Icon color", "sd"))
                                                    ]),
                                                    Select::make("related_software.style.header.title.heading", null)->options([
                                                        [
                                                            "title"  => __("Heading 1"),
                                                            "value"  => "h1"
                                                        ],
                                                        [
                                                            "title"  => __("Heading 2"),
                                                            "value"  => "h2"
                                                        ],
                                                        [
                                                            "title"  => __("Heading 3"),
                                                            "value"  => "h3"
                                                        ],
                                                        [
                                                            "title"  => __("Heading 4"),
                                                            "value"  => "h4"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("Heading", "sd"))
                                                    ->nullable(),
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Select::make("related_software.style.header.title.font", null)->options(soft_option("fonts", []))
                                                        ->searchable()
                                                        ->titleKey("title")
                                                        ->valueKey("name")
                                                        ->label(__("Title font", "sd"))
                                                        ->nullable(),
                                                        Input::make("related_software.style.header.title.size", null)
                                                        ->label(__("Title font size", "sd"))
                                                        ->type("number")
                                                    ]), 
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Color::make("related_software.style.header.title.color", null)
                                                        ->label(__("Title color", "sd")),
                                                        Select::make("related_software.style.header.title.align", null)->options([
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
                                                        ->label(__("Title align", "sd"))
                                                        ->nullable(),
                                                    ])
                                                ])
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.title",
                                                    "value"   => [null, ""],
                                                    "comparator"=> "notIn"
                                                ]
                                            ]),
                                            Accordion::make([
                                                "title" => __("Block content style", "sd"),
                                                "class" => "with-border mg-t-10 mg-b-5"
                                            ])->slot("content", [
                                                Color::make("related_software.style.content.background", null)
                                                ->label(__("Background", "sd")),
                                                Row::make(["class" => "pd-5"])->children([
                                                    Radio::make("related_software.style.app.cursor", "default")->options([
                                                        ["name" => __("Default state", "sd"), "value" => "default"],
                                                        ["name" => __("Hover state", "sd"), "value" => "hover"]
                                                    ])
                                                    ->args([
                                                        "class" => "f-col-10 mg-auto large"
                                                    ])
                                                    ->label(__("Cursor state", "sd")),
                                                ]),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Color::make("related_software.style.app.default.background", null)
                                                        ->label(__("List element background", "sd")),
                                                        Color::make("related_software.style.app.default.border", null)
                                                        ->label(__("List element border color", "sd"))
                                                        ->args([
                                                            "depondsOn" =>  [
                                                                "prop"    => "item.related_software.id",
                                                                "value"   => ["block_grid", "slider_block"],
                                                                "comparator"=> "notIn"
                                                            ]
                                                        ])
                                                    ]),
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Input::make("related_software.style.app.default.logo.width", null)
                                                        ->label(__("App logo width", "sd"))
                                                        ->type("number"),
                                                        Input::make("related_software.style.app.default.logo.height", null)
                                                        ->label(__("App logo height", "sd"))
                                                        ->type("number"),
                                                        Select::make("related_software.style.app.default.logo.size", null)->options([
                                                            [
                                                                "title" => __("Cover", "sd"),
                                                                "value" => "cover"
                                                            ],
                                                            [
                                                                "title" => __("Fill", "sd"),
                                                                "value" => "fill"
                                                            ],
                                                            [
                                                                "title" => __("Contain", "sd"),
                                                                "value" => "contain"
                                                            ],
                                                            [
                                                                "title" => __("Unset", "sd"),
                                                                "value" => "unset"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->label(__("Size", "sd"))
                                                        ->nullable()
                                                    ]),
                                                    Accordion::make([
                                                        "title" => __("Title", "sd"),
                                                        "class" => "with-border mg-t-10 mg-b-5"
                                                    ])->slot("content", [
                                                        Select::make("related_software.style.app.default.title.heading", null)->options([
                                                            [
                                                                "title"  => __("Heading 1"),
                                                                "value"  => "h1"
                                                            ],
                                                            [
                                                                "title"  => __("Heading 2"),
                                                                "value"  => "h2"
                                                            ],
                                                            [
                                                                "title"  => __("Heading 3"),
                                                                "value"  => "h3"
                                                            ],
                                                            [
                                                                "title"  => __("Heading 4"),
                                                                "value"  => "h4"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->label(__("App heading", "sd"))
                                                        ->nullable(),
                                                        Row::make(["class" => "input__row pd-5"])->children([
                                                            Select::make("related_software.style.app.default.title.font", null)->options(soft_option("fonts", []))
                                                            ->searchable()
                                                            ->titleKey("title")
                                                            ->valueKey("name")
                                                            ->label(__("Font family", "sd"))
                                                            ->nullable(),
                                                            Color::make("related_software.style.app.default.title.color", null)
                                                            ->label(__("Text color", "sd"))
                                                        ]),
                                                        Row::make(["class" => "input__row pd-5"])->children([
                                                            Input::make("related_software.style.app.default.title.size", null)
                                                            ->label(__("Font size", "sd"))
                                                            ->type("number"),
                                                            Input::make("style.app.default.title.height", null)
                                                            ->label(__("Line height", "sd"))
                                                            ->type("number")
                                                        ]),
                                                        Select::make("related_software.style.app.default.title.align", null)->options([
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
                                                        ->label(__("Title align", "sd"))
                                                        ->nullable()
                                                    ]),
                                                    Accordion::make([
                                                        "title" => __("Excerpt", "sd"),
                                                        "class" => "with-border mg-t-10 mg-b-5"
                                                    ])->slot("content", [
                                                        Row::make(["class" => "input__row pd-5"])->children([
                                                            Select::make("related_software.style.app.default.excerpt.font", null)->options(soft_option("fonts", []))
                                                            ->searchable()
                                                            ->titleKey("title")
                                                            ->valueKey("name")
                                                            ->label(__("Font family", "sd"))
                                                            ->nullable(),
                                                            Color::make("related_software.style.app.default.excerpt.color", null)
                                                            ->label(__("Text color", "sd"))
                                                        ]),
                                                        Row::make(["class" => "input__row pd-5"])->children([
                                                            Input::make("related_software.style.app.default.excerpt.size", null)
                                                            ->label(__("Font size", "sd"))
                                                            ->type("number"),
                                                            Input::make("related_software.style.app.default.excerpt.height", null)
                                                            ->label(__("Line height", "sd"))
                                                            ->type("number")
                                                        ]),
                                                        Select::make("related_software.style.app.default.excerpt.align", null)->options([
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
                                                        ->label(__("Title align", "sd"))
                                                        ->nullable()
                                                    ]),
                                                    Accordion::make([
                                                        "title" => __("Meta", "sd"),
                                                        "class" => "with-border mg-t-10 mg-b-5"
                                                    ])->slot("content", [
                                                        Row::make(["class" => "input__row pd-5"])->children([
                                                            Select::make("related_software.style.app.default.meta.font", null)->options(soft_option("fonts", []))
                                                            ->searchable()
                                                            ->titleKey("title")
                                                            ->valueKey("name")
                                                            ->label(__("Font family", "sd"))
                                                            ->nullable(),
                                                            Color::make("related_software.style.app.default.meta.color", null)
                                                            ->label(__("Text color", "sd"))
                                                        ]),
                                                        Row::make(["class" => "input__row pd-5"])->children([
                                                            Input::make("related_software.style.app.default.meta.size", null)
                                                            ->label(__("Font size", "sd"))
                                                            ->type("number"),
                                                            Input::make("related_software.style.app.default.meta.height", null)
                                                            ->label(__("Line height", "sd"))
                                                            ->type("number")
                                                        ]),
                                                        Select::make("related_software.style.app.default.meta.align", null)->options([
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
                                                        ->label(__("Title align", "sd"))
                                                        ->nullable()
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.related_software.style.app.cursor",
                                                        "value"   => "default",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Color::make("related_software.style.app.hover.background", null)
                                                        ->label(__("List element background", "sd")),
                                                        Color::make("related_software.style.app.hover.border", null)
                                                        ->label(__("List element border color", "sd"))
                                                        ->args([
                                                            "depondsOn" =>  [
                                                                "prop"    => "item.related_software.id",
                                                                "value"   => ["block_grid", "slider_block"],
                                                                "comparator"=> "notIn"
                                                            ]
                                                        ])
                                                    ]),
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Input::make("related_software.style.app.hover.logo.width", null)
                                                        ->label(__("App logo width", "sd"))
                                                        ->type("number"),
                                                        Input::make("related_software.style.app.hover.logo.height", null)
                                                        ->label(__("App logo height", "sd"))
                                                        ->type("number")
                                                    ]),
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Color::make("related_software.style.app.hover.title.color", null)
                                                        ->label(__("Title color", "sd")),
                                                        Color::make("related_software.style.app.hover.excerpt.color", null)
                                                        ->label(__("Excerpt color", "sd")),
                                                        Color::make("related_software.style.app.hover.meta.color", null)
                                                        ->label(__("Meta color", "sd"))
                                                    ]),
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.related_software.style.app.cursor",
                                                        "value"   => "hover",
                                                        "comparator"=> "=="
                                                    ]
                                                ])
                                            ])
                                        ])
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.related_software.enable",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ]),
                                Accordion::make([
                                    "title" => __("Screenshots block", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("show_screenshots", true)
                                        ->label(__("Show app screenshots", "sd"))
                                        ->boolean(),
                                        Select::make("screenshots_position", "bottom")->options([
                                            [
                                                "title" => __("Bottom", "sd"),
                                                "value" => "bottom"
                                            ],
                                            [
                                                "title" => __("Top", "sd"),
                                                "value" => "top"
                                            ],
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value")
                                        ->label(__("Screenshots position", "sd"))
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.show_screenshots",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Input::make("screenshots_title", __('Screenshots', 'sd'))
                                        ->label(__("Screenshots title", "sd"))
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.show_screenshots",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                    ])
                                ]),
                                Accordion::make([
                                    "title" => __("Download buttons", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Accordion::make([
                                        "title" => __("Top download button", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-3 mg-b-20 mg-t-20"])->children([
                                            Checkbox::make("top_dl_btn.enable", true)
                                            ->label(__("Enable", "sd"))
                                        ]),
                                        Template::make("top_dl_btn.template", 1)->options([
                                            [
                                                "value"     => 1,
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/download_1.svg',
                                            ],
                                            [
                                                "value"     => 2,
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/download_2.svg',
                                            ],
                                            [
                                                "value"     => 3,
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/download_3.svg',
                                            ]
                                        ])
                                        ->args([
                                            "class" => "mg-b-20 mg-t-20"
                                        ])
                                        ->label(__("Button template", "sd"))
                                        ->size("medium"),
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("top_dl_btn.type", "normal")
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
                                            Select::make("top_dl_btn.position", null)
                                            ->label(__("Button position", "sd"))
                                            ->options([
                                                [
                                                    "name" => __("Center", "sd"),
                                                    "value" => "center"
                                                ],
                                                [
                                                    "name" => __("Right", "sd"),
                                                    "value" => "right"
                                                ],
                                                [
                                                    "name" => __("Left", "sd"),
                                                    "value" => "left"
                                                ]
                                            ])
                                            ->nullable()
                                            ->args([
                                                "class" => "mg-b-20"
                                            ]),
                                        ]),
                                        Row::make()->children([
                                            Row::make(["class" => "input__row"])->children([
                                                Input::make("top_dl_btn.title", __('Download', 'sd'))
                                                ->label(__("Title", "sd")),
                                                Icon::make("top_dl_btn.icon", null)
                                                ->label(__("Icon", "sd")),
                                                Select::make("top_dl_btn.behavior", "jump")
                                                ->label(__("Click behavior", "sd"))
                                                ->options([
                                                    [
                                                        "name"  => __("Go to download page", "sd"),
                                                        "value" => "jump",
                                                    ],
                                                    [
                                                        "name"  => __("Scroll to the bottom button", "sd"),
                                                        "value" => "scroll",
                                                    ]
                                                ])
                                                
                                            ]),
                                            Row::make(["class" => "input__row"])->children([
                                                Input::make("top_dl_btn.subtitle", __("Safe & Virus Free", "sd"))
                                                ->label(__("Subtitle", "sd")),
                                                Select::make("top_dl_btn.info", "size")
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
                                                    "prop"    => "item.top_dl_btn.template",
                                                    "value"   => 3,
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => ""])->children([
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("top_dl_btn.background")
                                                    ->label(__("Background", "sd")),
                                                    Color::make("top_dl_btn.color")
                                                    ->label(__("Text color", "sd")),
                                                    
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("top_dl_btn.separator")
                                                    ->label(__("Separator color", "sd"))->args([
                                                        "depondsOn" =>  [
                                                            "prop"    => "item.top_dl_btn.template",
                                                            "value"   => 2,
                                                            "comparator"=> "!="
                                                        ]
                                                    ]),
                                                    Color::make("top_dl_btn.shadow")
                                                    ->label(__("Shadow color", "sd"))
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("top_dl_btn.width")
                                                    ->label(__("Button width (in pixels)", "sd"))
                                                    ->type("number"),
                                                    Select::make("top_dl_btn.align")->options([
                                                        [
                                                            "title" => __("Center", "sd"),
                                                            "value" => "center"
                                                        ],
                                                        [
                                                            "title" => __("Right", "sd"),
                                                            "value" => "right"
                                                        ],
                                                        [
                                                            "title" => __("left", "sd"),
                                                            "value" => "left"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("Text align", "sd"))
                                                    ->nullable()
                                                ])
                                            ])
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.top_dl_btn.enable",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Accordion::make([
                                        "title" => __("Bottom download button", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-3 mg-b-20 mg-t-20"])->children([
                                            Checkbox::make("bottom_dl_btn.enable", true)
                                            ->label(__("Enable", "sd"))
                                        ]),
                                        Template::make("bottom_dl_btn.template", 1)->options([
                                            [
                                                "value"     => 1,
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/download_1.svg',
                                            ],
                                            [
                                                "value"     => 2,
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/download_2.svg',
                                            ],
                                            [
                                                "value"     => 3,
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/download_3.svg',
                                            ]
                                        ])
                                        ->args([
                                            "class" => "mg-b-20 mg-t-20"
                                        ])
                                        ->label(__("Button template", "sd"))
                                        ->size("medium"),
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("bottom_dl_btn.type", "normal")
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
                                            Select::make("bottom_dl_btn.position", null)
                                            ->label(__("Button position", "sd"))
                                            ->options([
                                                [
                                                    "name" => __("Center", "sd"),
                                                    "value" => "center"
                                                ],
                                                [
                                                    "name" => __("Right", "sd"),
                                                    "value" => "right"
                                                ],
                                                [
                                                    "name" => __("Left", "sd"),
                                                    "value" => "left"
                                                ]
                                            ])
                                            ->nullable()
                                            ->args([
                                                "class" => "mg-b-20"
                                            ]),
                                        ]),
                                        Row::make()->children([
                                            Row::make(["class" => "input__row"])->children([
                                                Input::make("bottom_dl_btn.title", __('Download', 'sd'))
                                                ->label(__("Title", "sd")),
                                                Icon::make("bottom_dl_btn.icon", null)
                                                ->label(__("Icon", "sd"))
                                                
                                            ]),
                                            Row::make(["class" => "input__row"])->children([
                                                Input::make("bottom_dl_btn.subtitle", __("Safe & Virus Free", "sd"))
                                                ->label(__("Subtitle", "sd")),
                                                Select::make("bottom_dl_btn.info", "size")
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
                                                    "prop"    => "item.bottom_dl_btn.template",
                                                    "value"   => 3,
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => ""])->children([
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("bottom_dl_btn.background")
                                                    ->label(__("Background", "sd")),
                                                    Color::make("bottom_dl_btn.color")
                                                    ->label(__("Text color", "sd")),
                                                    
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("bottom_dl_btn.separator")
                                                    ->label(__("Separator color", "sd"))->args([
                                                        "depondsOn" =>  [
                                                            "prop"    => "item.bottom_dl_btn.template",
                                                            "value"   => 2,
                                                            "comparator"=> "!="
                                                        ]
                                                    ]),
                                                    Color::make("bottom_dl_btn.shadow")
                                                    ->label(__("Shadow color", "sd"))
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("bottom_dl_btn.width")
                                                    ->label(__("Button width (in pixels)", "sd"))
                                                    ->type("number"),
                                                    Select::make("bottom_dl_btn.align")->options([
                                                        [
                                                            "title" => __("Center", "sd"),
                                                            "value" => "center"
                                                        ],
                                                        [
                                                            "title" => __("Right", "sd"),
                                                            "value" => "right"
                                                        ],
                                                        [
                                                            "title" => __("left", "sd"),
                                                            "value" => "left"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("Text align", "sd"))
                                                    ->nullable()
                                                ])
                                            ])
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.bottom_dl_btn.enable",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("gplay_link", false)
                                        ->label(__("Show google play link (If it's an android app)", "sd"))
                                        ->boolean(),
                                        Select::make("remove_latest", false)
                                        ->label(__("Remove latest from download link", "sd"))
                                        ->boolean()
                                    ])
                                ]),
                                Accordion::make([
                                    "title" => __("Rating system", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Checkbox::make("rating.enabled", true)->args([
                                        "cls"   => "f-col-6  mg-b-20"
                                    ])
                                    ->label(__("Rating", "sd"))
                                    ->description(__("Enable this to let visitors rate the applications", "sd")),
                                    Checkbox::make("rating.top", true)->args([
                                        "cls"   => "f-col-6  mg-b-20"
                                    ])
                                    ->label(__("Top rating", "sd"))
                                    ->description(__("Show rating in the top of the app page", "sd"))->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.rating.enabled",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ]),
                                    Checkbox::make("rating.bottom", true)->args([
                                        "cls"   => "f-col-6  mg-b-20"
                                    ])
                                    ->label(__("Bottom rating", "sd"))
                                    ->description(__("Show rating at the end of the app page", "sd"))->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.rating.enabled",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ]),
                                Accordion::make([
                                    "title" => __("FAQ block", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Select::make("software_faq_block", false)
                                    ->boolean()
                                    ->label(__("Enable FAQ box", "sd")),
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("software_faq_schema", true)
                                        ->boolean()
                                        ->label(__("Enable FAQ schema", "sd")),
                                        Input::make("software_faq_title", __('Frequently asked questions', 'sd'))
                                        ->label(__("FAQ title", "sd"))
                                    ])
                                    ->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.software_faq_block",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ]),
                                Accordion::make([
                                    "title" => __("Tags block", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("enable_software_tags", false)
                                        ->label(__("Show tags", "sd"))
                                        ->boolean(),
                                        Input::make("software_tag_title", "")
                                        ->label(__("Tags title", "sd"))
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.enable_software_tags",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                    ]),
                                ]),
                            ]),
                            Accordion::make([
                                "title" => __("Post page", "sd"),
                                "subtitle" => __("Customize post page elements", "sd"),
                                "uuid" => "post-page",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Template::make("post_template", "left")->options([
                                    [
                                        "value"     => "left",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/left.svg',
                                    ],
                                    [
                                        "value"     => "right",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/right.svg',
                                    ],
                                    [
                                        "value"     => "none",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/none.svg',
                                    ]
                                ])
                                ->label(__("Post template", "sd"))
                                ->size("small"),
                                Row::make(["class" =>  "input__row align-start mg-t-20"])->children([
                                    Select::make("enable_soft_info", true)
                                    ->label(__("Enable software metabox", "sd"))
                                    ->boolean(),
                                    Input::make("post_year", date("Y"))
                                    ->label(__("The year to display in title", "sd"))
                                    ->description(__("Please make sure to add the word :year in the title where you want the year will be displayed", "sd")),
                                ]),
                                Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-b-20 mg-t-20"])->children([
                                    Checkbox::make("post_schema", true)
                                    ->label(__("Enable article schema", "sd")),
                                    Checkbox::make("post_update_disable", false)
                                    ->label(__("Disable post auto update", "sd"))
                                ]),
                                Accordion::make([
                                    "title" => __("Ads", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("post_ads", true)
                                        ->label(__("Enable ads", "sd"))
                                        ->boolean(),
                                        Select::make("post_default_ads", null)
                                        ->options($this->getAdsAccounts())
                                        ->label(__("Default ads account", "sd"))
                                        ->nullable()
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.post_ads",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("post_header_banner", false)
                                        ->label(__("Display header banner", "sd")),
                                        Checkbox::make("post_footer_banner",false)
                                        ->label(__("Display footer banner", "sd")),
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.post_ads",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ]),
                                Accordion::make([
                                    "title" => __("Post header", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Template::make("post_header.layout", 1)->options([
                                            [
                                                "value"     => 1,
                                                "title"     => __("Layout #1", "sd"),
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/post_header_1.svg',
                                            ],
                                            [
                                                "value"     => 2,
                                                "title"     => __("Layout #2", "sd"),
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/post_header_2.svg',
                                            ],
                                            [
                                                "value"     => 3,
                                                "title"     => __("Layout #3", "sd"),
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/post_header_3.svg',
                                            ],
                                            [
                                                "value"     => 4,
                                                "title"     => __("Layout #4", "sd"),
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/post_header_4.svg',
                                            ]
                                        ])
                                        ->label(__("Post header layout", "sd"))
                                        ->size("small")->args([
                                            "class" => "mg-t-20 mg-b-20"
                                        ]),
                                        Accordion::make([
                                            "title" => __("Breadcrumbs", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Checkbox::make("breadcrumbs.post.enabled", true)->args([
                                                "cls"   => "f-col-6  mg-b-20"
                                            ])
                                            ->label(__("Enable breadcrumbs", "sd"))
                                            ->description(__("Show breadcrumbs on top of the post", "sd")),
                                            Row::make(["class" => "input__row"])->children([
                                                Input::make("breadcrumbs.post.separator.symbol", "/")
                                                ->label(__("Separator", "sd")),
                                                Input::make("breadcrumbs.post.hometext", __('Home', 'sd'))
                                                ->label(__("Home title", "sd")),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.breadcrumbs.post.enabled",
                                                    "value"   => true,
                                                    "comparator"=> "=="
                                                ]
                                            ])
                                        ]),
                                        Accordion::make([
                                            "title" => __("Post meta", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-3 mg-b-20"])->children([
                                                Checkbox::make("post_meta.enable", true)
                                                ->label(__("Enable post meta", "sd"))
                                            ]),
                                            Row::make()->children([
                                                Radio::make("post_header.meta.device", "desktop")->options([
                                                    ["icon" => "icon-laptop", "value" => "desktop"],
                                                    ["icon" => "icon-mobile", "value" => "mobile"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-6 mg-auto mg-t-10 mg-b-20 medium"
                                                ])
                                                ->label(__("Options based on device", "sd")),
                                                Row::make()->children([
                                                    Template::make("post_meta.desktop.meta.layout", 1)->options([
                                                        [
                                                            "value"     => 1,
                                                            "title"     => __("Layout #1", "sd"),
                                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/post_meta_1.svg',
                                                        ],
                                                        [
                                                            "value"     => 2,
                                                            "title"     => __("Layout #2", "sd"),
                                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/post_meta_2.svg',
                                                        ]
                                                    ])
                                                    ->label(__("Post meta layout", "sd"))
                                                    ->size("small")->args([
                                                        "class" => "mg-t-20 mg-b-20"
                                                    ]),
                                                    Row::make(["class" => "input__row align-start"])->children([
                                                        Select::make("post_meta.desktop.elements", ["author", "date", "category", "comments"])->options([
                                                            [
                                                                "title" => __("Date", "sd"),
                                                                "value" => "date"
                                                            ],
                                                            [
                                                                "title" => __("Author", "sd"),
                                                                "value" => "author"
                                                            ],
                                                            [
                                                                "title" => __("Category", "sd"),
                                                                "value" => "category"
                                                            ],
                                                            [
                                                                "title" => __("Comments", "sd"),
                                                                "value" => "comments"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->multiple()
                                                        ->label(__("Post meta elements", "sd"))
                                                        ->description(__("Meta elements will be displayed according to the selection order", "sd")),
                                                        Select::make("post_time", "published_time")->options([
                                                            [
                                                                "title" => __("Published time", "sd"),
                                                                "value" => "published_time"
                                                            ],
                                                            [
                                                                "title" => __("Updated time", "sd"),
                                                                "value" => "modified_time"
                                                            ],
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->label(__("Post date/time", "sd"))
                                                        ->args([
                                                            "depondsOn" =>  [
                                                                "prop"    => "item.post_meta.desktop.elements",
                                                                "value"   => "date",
                                                                "comparator"=> "contains"
                                                            ]
                                                        ])
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.post_header.meta.device",
                                                        "value"   => "desktop",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make()->children([
                                                    Template::make("post_meta.mobile.meta.layout", 1)->options([
                                                        [
                                                            "value"     => 1,
                                                            "title"     => __("Layout #1", "sd"),
                                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/post_meta_1.svg',
                                                        ],
                                                        [
                                                            "value"     => 2,
                                                            "title"     => __("Layout #2", "sd"),
                                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/post_meta_2.svg',
                                                        ]
                                                    ])
                                                    ->label(__("Post meta layout", "sd"))
                                                    ->size("small")->args([
                                                        "class" => "mg-t-20 mg-b-20"
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Select::make("post_meta.mobile.elements", ["author", "date", "category", "comments"])->options([
                                                            [
                                                                "title" => __("Date", "sd"),
                                                                "value" => "date"
                                                            ],
                                                            [
                                                                "title" => __("Author", "sd"),
                                                                "value" => "author"
                                                            ],
                                                            [
                                                                "title" => __("Category", "sd"),
                                                                "value" => "category"
                                                            ],
                                                            [
                                                                "title" => __("Comments", "sd"),
                                                                "value" => "comments"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->multiple()
                                                        ->label(__("Post meta elements", "sd"))
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.post_header.meta.device",
                                                        "value"   => "mobile",
                                                        "comparator"=> "=="
                                                    ]
                                                ])
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.post_meta.enable",
                                                    "value"   => true,
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                        ])
                                    ])
                                ]),
                                Accordion::make([
                                    "title" => __("Related posts block", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Checkbox::make("related_post.enable", false)->args([
                                        "cls"   => "f-col-6  mg-b-20 mg-t-20"
                                    ])
                                    ->label(__("Enable related posts box", "sd")),
                                    Row::make(["class" => "input__row"])->children([
                                        Input::make("related_post.unique", soft_rand(8))->type("hidden"),
                                        Input::make("related_post.title", __("You may also like", "sd"))
                                        ->label(__("Title", "sd")),
                                        Input::make("related_post.number", 4)
                                        ->label(__("Number of results", "sd"))
                                        ->type("number")->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.related_post.enable",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                    ]),
                                    Row::make()->children([
                                        Template::make("related_post.id", "block_post_list")->options([
                                            [
                                                "value"     => "block_post_list",
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/block_post_list.svg',
                                            ],
                                            [
                                                "value"     => "block_post_grid",
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/block_post_grid.svg',
                                            ],
                                            [
                                                "value"     => "block_post_slider",
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/block_post_slider.svg',
                                            ]
                                        ])
                                        ->args([
                                            "class" => "mg-b-20 mg-t-20"
                                        ])
                                        ->label(__("Related posts block template", "sd"))
                                        ->size("medium"),
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                            Checkbox::make("related_post.hide_excerpt", false)
                                            ->label(__("Hide excerpt", "sd")),
                                            Checkbox::make("related_post.hide_title", false)
                                            ->label(__("Hide title", "sd"))
                                        ]),
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                            Checkbox::make("related_post.hide_author", true)
                                            ->label(__("Hide author", "sd")),
                                            Checkbox::make("related_post.hide_time", true)
                                            ->label(__("Hide time", "sd"))
                                        ]),
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                            Checkbox::make("related_post.hide_readmore", true)
                                            ->label(__("Hide read more button", "sd"))
                                        ]),
                                        Accordion::make([
                                            "title" => __("Custom style", "sd"),
                                            "class" => "with-border mg-b-5 mg-t-10"
                                        ])->slot("content", [
                                            Color::make("related_post.style.background", null)
                                            ->label(__("Block background color", "sd")),
                                            Accordion::make([
                                                "title" => __("Block header style", "sd"),
                                                "class" => "with-border mg-t-10 mg-b-5"
                                            ])->slot("content", [
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Color::make("related_post.style.header.background", null)
                                                        ->label(__("Background color", "sd")),
                                                        Color::make("related_post.style.header.border", null)
                                                        ->label(__("Border color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Icon::make("related_post.style.header.icon.code")
                                                        ->label(__("Icon", "sd")),
                                                        Input::make("related_post.style.header.icon.size", null)
                                                        ->label(__("Icon size", "sd"))
                                                        ->type("number")
                                                    ]),
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Color::make("related_post.style.header.icon.background", null)
                                                        ->label(__("Icon background", "sd")),
                                                        Color::make("related_post.style.header.icon.color", null)
                                                        ->label(__("Icon color", "sd"))
                                                    ]),
                                                    Select::make("related_post.style.header.title.heading", null)->options([
                                                        [
                                                            "title"  => __("Heading 1"),
                                                            "value"  => "h1"
                                                        ],
                                                        [
                                                            "title"  => __("Heading 2"),
                                                            "value"  => "h2"
                                                        ],
                                                        [
                                                            "title"  => __("Heading 3"),
                                                            "value"  => "h3"
                                                        ],
                                                        [
                                                            "title"  => __("Heading 4"),
                                                            "value"  => "h4"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("Heading", "sd"))
                                                    ->nullable(),
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Select::make("related_post.style.header.title.font", null)->options(soft_option("fonts", []))
                                                        ->searchable()
                                                        ->titleKey("title")
                                                        ->valueKey("name")
                                                        ->label(__("Title font", "sd"))
                                                        ->nullable(),
                                                        Input::make("related_post.style.header.title.size", null)
                                                        ->label(__("Title font size", "sd"))
                                                        ->type("number"),
                                                    ]), 
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Color::make("related_post.style.header.title.color", null)
                                                        ->label(__("Title color", "sd")),
                                                        Select::make("related_post.style.header.title.align", null)->options([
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
                                                        ->label(__("Title align", "sd"))
                                                        ->nullable(),
                                                    ])
                                                ])
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.title",
                                                    "value"   => [null, ""],
                                                    "comparator"=> "notIn"
                                                ]
                                            ]),
                                            Accordion::make([
                                                "title" => __("Block content style", "sd"),
                                                "class" => "with-border mg-t-10 mg-b-5"
                                            ])->slot("content", [
                                                Color::make("related_post.style.content.background", null)
                                                ->label(__("Background", "sd")),
                                                Row::make(["class" => "pd-5"])->children([
                                                    Radio::make("related_post.style.app.cursor", "default")->options([
                                                        ["name" => __("Default state", "sd"), "value" => "default"],
                                                        ["name" => __("Hover state", "sd"), "value" => "hover"]
                                                    ])
                                                    ->args([
                                                        "class" => "f-col-10 mg-auto large"
                                                    ])
                                                    ->label(__("Cursor state", "sd")),
                                                ]),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Color::make("related_post.style.app.default.background", null)
                                                        ->label(__("List element background", "sd")),
                                                        Color::make("related_post.style.app.default.border", null)
                                                        ->label(__("List element border color", "sd"))
                                                        ->args([
                                                            "depondsOn" =>  [
                                                                "prop"    => "item.related_post.id",
                                                                "value"   => ["block_grid", "slider_block"],
                                                                "comparator"=> "notIn"
                                                            ]
                                                        ])
                                                    ]),
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Input::make("related_post.style.app.default.logo.width", null)
                                                        ->label(__("App logo width", "sd"))
                                                        ->type("number"),
                                                        Input::make("related_post.style.app.default.logo.height", null)
                                                        ->label(__("App logo height", "sd"))
                                                        ->type("number"),
                                                        Select::make("related_post.style.app.default.logo.size", null)->options([
                                                            [
                                                                "title" => __("Cover", "sd"),
                                                                "value" => "cover"
                                                            ],
                                                            [
                                                                "title" => __("Fill", "sd"),
                                                                "value" => "fill"
                                                            ],
                                                            [
                                                                "title" => __("Contain", "sd"),
                                                                "value" => "contain"
                                                            ],
                                                            [
                                                                "title" => __("Unset", "sd"),
                                                                "value" => "unset"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->label(__("Size", "sd"))
                                                        ->nullable()
                                                    ]),
                                                    Accordion::make([
                                                        "title" => __("Title", "sd"),
                                                        "class" => "with-border mg-t-10 mg-b-5"
                                                    ])->slot("content", [
                                                        Select::make("related_post.style.app.default.title.heading", null)->options([
                                                            [
                                                                "title"  => __("Heading 1"),
                                                                "value"  => "h1"
                                                            ],
                                                            [
                                                                "title"  => __("Heading 2"),
                                                                "value"  => "h2"
                                                            ],
                                                            [
                                                                "title"  => __("Heading 3"),
                                                                "value"  => "h3"
                                                            ],
                                                            [
                                                                "title"  => __("Heading 4"),
                                                                "value"  => "h4"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->label(__("Post heading", "sd"))
                                                        ->nullable(),
                                                        Row::make(["class" => "input__row pd-5"])->children([
                                                            Select::make("related_post.style.app.default.title.font", null)->options(soft_option("fonts", []))
                                                            ->searchable()
                                                            ->titleKey("title")
                                                            ->valueKey("name")
                                                            ->label(__("Title font", "sd"))
                                                            ->nullable(),
                                                            Color::make("related_post.style.app.default.title.color", null)
                                                            ->label(__("Title color", "sd"))
                                                        ]),
                                                        Row::make(["class" => "input__row pd-5"])->children([
                                                            Input::make("related_post.style.app.default.title.size", null)
                                                            ->label(__("Title size", "sd"))
                                                            ->type("number"),
                                                            Input::make("style.app.default.title.height", null)
                                                            ->label(__("Title line height", "sd"))
                                                            ->type("number")
                                                        ]),
                                                        Select::make("related_post.style.app.default.title.align", null)->options([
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
                                                        ->label(__("Title align", "sd"))
                                                        ->nullable()
                                                    ]),
                                                    Accordion::make([
                                                        "title" => __("Excerpt", "sd"),
                                                        "class" => "with-border mg-t-10 mg-b-5"
                                                    ])->slot("content", [
                                                        Row::make(["class" => "input__row pd-5"])->children([
                                                            Select::make("related_post.style.app.default.excerpt.font", null)->options(soft_option("fonts", []))
                                                            ->searchable()
                                                            ->titleKey("title")
                                                            ->valueKey("name")
                                                            ->label(__("Excerpt font", "sd"))
                                                            ->nullable(),
                                                            Color::make("related_post.style.app.default.excerpt.color", null)
                                                            ->label(__("Excerpt color", "sd"))
                                                        ]),
                                                        Row::make(["class" => "input__row pd-5"])->children([
                                                            Input::make("related_post.style.app.default.excerpt.size", null)
                                                            ->label(__("Excerpt size", "sd"))
                                                            ->type("number"),
                                                            Input::make("related_post.style.app.default.excerpt.height", null)
                                                            ->label(__("Excerpt line height", "sd"))
                                                            ->type("number")
                                                        ]),
                                                        Select::make("related_post.style.app.default.excerpt.align", null)->options([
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
                                                        ->label(__("Title align", "sd"))
                                                        ->nullable()
                                                    ]),
                                                    Accordion::make([
                                                        "title" => __("Meta", "sd"),
                                                        "class" => "with-border mg-t-10 mg-b-5"
                                                    ])->slot("content", [
                                                        Row::make(["class" => "input__row pd-5"])->children([
                                                            Select::make("related_post.style.app.default.meta.font", null)->options(soft_option("fonts", []))
                                                            ->searchable()
                                                            ->titleKey("title")
                                                            ->valueKey("name")
                                                            ->label(__("Meta font", "sd"))
                                                            ->nullable(),
                                                            Color::make("related_post.style.app.default.meta.color", null)
                                                            ->label(__("Meta color", "sd"))
                                                        ]),
                                                        Row::make(["class" => "input__row pd-5"])->children([
                                                            Input::make("related_post.style.app.default.meta.size", null)
                                                            ->label(__("Meta size", "sd"))
                                                            ->type("number"),
                                                            Input::make("related_post.style.app.default.meta.height", null)
                                                            ->label(__("Meta line height", "sd"))
                                                            ->type("number")
                                                        ]),
                                                        Select::make("related_post.style.app.default.excerpt.align", null)->options([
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
                                                        ->label(__("Title align", "sd"))
                                                        ->nullable()
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.related_post.style.app.cursor",
                                                        "value"   => "default",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make()->children([Row::make(["class" => "input__row pd-5"])->children([
                                                    Color::make("related_post.style.app.hover.background", null)
                                                        ->label(__("List element background", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Input::make("related_post.style.app.hover.logo.width", null)
                                                        ->label(__("App logo width", "sd"))
                                                        ->type("number"),
                                                        Input::make("related_post.style.app.hover.logo.height", null)
                                                        ->label(__("App logo height", "sd"))
                                                        ->type("number")
                                                    ]),
                                                    Row::make(["class" => "input__row pd-5"])->children([
                                                        Color::make("related_post.style.app.hover.title.color", null)
                                                        ->label(__("Title color", "sd")),
                                                        Color::make("related_post.style.app.hover.excerpt.color", null)
                                                        ->label(__("Excerpt color", "sd")),
                                                        Color::make("related_post.style.app.hover.meta.color", null)
                                                        ->label(__("Meta color", "sd"))
                                                    ]),
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.related_post.style.app.cursor",
                                                        "value"   => "hover",
                                                        "comparator"=> "=="
                                                    ]
                                                ])
                                            ])
                                        ])
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.related_post.enable",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ]),
                                Accordion::make([
                                    "title" => __("Tags block", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("enable_post_tags", false)
                                        ->label(__("Show tags", "sd"))
                                        ->boolean(),
                                        Input::make("post_tag_title", "")
                                        ->label(__("Tags title", "sd"))
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.enable_post_tags",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                    ])
                                ]),
                                Accordion::make([
                                    "title" => __("References block", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("enable_reference", false)
                                        ->label(__("Enable references", "sd"))
                                        ->boolean(),
                                        Input::make("soft_references_title", "")
                                        ->label(__("References title", "sd"))
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.enable_reference",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                    ])
                                ]),
                                Accordion::make([
                                    "title" => __("FAQ block", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Select::make("post_faq_block", false)->boolean()
                                    ->label(__("Enable FAQ box", "sd")),
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("post_faq_schema", true)
                                        ->boolean()
                                        ->label(__("Enable FAQ schema", "sd")),
                                        Input::make("post_faq_title", __('Frequently asked questions', 'sd'))
                                        ->label(__("FAQ title", "sd"))
                                    ])
                                    ->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.post_faq_block",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ]),
                                Accordion::make([
                                    "title" => __("Comments section", "sd"),
                                    "cls"   => "with-border mg-b-5",
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("enable_comments", false)
                                        ->label(__("Enable comments", "sd"))
                                        ->boolean()
                                    ]),
                                    Row::make()->children([
                                        Input::make("comment_title", __("Comments", "sd"))
                                        ->label(__("Title", "sd")),
                                        Row::make(["class" => "input__row"])->children([
                                            Color::make("comment_color")
                                            ->label(__("Color", "sd")),
                                            Icon::make("comment_icon", "comment")
                                            ->label(__("Icon", "sd"))
                                        ]),
                                        Select::make("comment.pagination", "next-prev")
                                        ->label(__("Pagination", "sd"))
                                        ->options([
                                            [
                                                "title" => __("Next & Previous pagination", "sd"),
                                                "value" => "next-prev",
                                            ],
                                            [
                                                "title" => __("Load more button", "sd"),
                                                "value" => "load",
                                            ],
                                            [
                                                "title" => __("Load on scroll", "sd"),
                                                "value" => "scroll",
                                            ],
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value")
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.enable_comments",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ]),
                                Accordion::make([
                                    "title" => __("Shortcodes", "sd"),
                                    "cls"   => "with-border mg-b-5",
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Icon::make("pros_icon", ["name" => "ok"])
                                        ->label(__("Pros icon", "sd"))
                                        ->args([
                                            "res"   => "content"
                                        ]),
                                        Icon::make("cons_icon", ["name" => "cancel"])
                                        ->label(__("Cons icon", "sd"))
                                        ->args([
                                            "res"   => "content"
                                        ])
                                    ])
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("Download page", "sd"),
                                "subtitle" => __("Customize download page elements", "sd"),
                                "uuid" => "download-page",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Template::make("download_template", "left")->options([
                                    [
                                        "value"     => "left",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/left.svg',
                                    ],
                                    [
                                        "value"     => "right",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/right.svg',
                                    ],
                                    [
                                        "value"     => "none",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/none.svg',
                                    ]
                                ])
                                ->label(__("Download page template", "sd"))
                                ->size("small"),
                                Checkbox::make("enable_download_page", false)->args([
                                    "cls"   => "f-col-6  mg-b-20 mg-t-20"
                                ])
                                ->label(__("Enable download page", "sd"))
                                ->description(__("If you disabled it, links will be displayed at the end of app page", "sd")),
                                Row::make(["class" => "input__row align-start"])->children([
                                    Slug::make("download_path", "download")
                                    ->path(get_home_url())
                                    ->label(__("Download page path", "sd"))
                                    ->description(__("Please, don't forget to save changes from ", "sd") . "<a href=\"".admin_url('options-permalink.php')."\" target=\"_blank\">".__("Settings > Permalinks.", "sd")."</a>")
                                    ->args([
                                        "isPath" =>  true
                                    ]),
                                    Select::make("download_path_var", "name")
                                    ->options([
                                        [
                                            "title" => __("Fetch by post name", "sd"),
                                            "value" => "name",
                                        ],
                                        [
                                            "title" => __("Fetch by post id", "sd"),
                                            "value" => "id",
                                        ],
                                    ])
                                    ->label(__("Download path var", "sd"))
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->description(__("This variable will be used to fetch download links", "sd"))
                                    ->nullable()
                                ])->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.enable_download_page",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ]),
                                Accordion::make([
                                    "title" => __("Ads", "sd"),
                                    "class" => "with-border mg-b-5"
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("download_ads", true)
                                        ->label(__("Enable ads", "sd"))
                                        ->boolean(),
                                        Select::make("download_default_ads", null)
                                        ->options($this->getAdsAccounts())
                                        ->label(__("Default ads account", "sd"))
                                        ->nullable()
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.download_ads",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("download_header_banner", false)
                                        ->label(__("Display header banner", "sd")),
                                        Checkbox::make("download_footer_banner",false)
                                        ->label(__("Display footer banner", "sd")),
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.download_ads",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ])->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.enable_download_page",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ]),
                                Checkbox::make("show_soft_excerpt", false)->args([
                                    "cls"   => "f-col-6  mg-b-20 mg-t-20"
                                ])
                                ->label(__("Display app excerpt", "sd"))->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.enable_download_page",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ]),
                                Checkbox::make("show_releases_btn", false)->args([
                                    "cls"   => "f-col-6  mg-b-20 mg-t-20"
                                ])
                                ->label(__("Show release button", "sd"))->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.enable_download_page",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ]),
                                Row::make()->children([
                                    Checkbox::make("enable_timer", true)->args([
                                        "cls"   => "f-col-6  mg-b-20 mg-t-20"
                                    ])
                                    ->label(__("Enable timer", "sd")),
                                    Row::make(["class" => "input__row"])->children([
                                        Input::make("download_timer", 5)
                                        ->type("number")
                                        ->label(__("Download timer", "sd")),
                                        Select::make("download_target", "redirect-link")->options([
                                            [
                                                "title" => __("Redirect to link", "sd"),
                                                "value" => "redirect-link"
                                            ],
                                            [
                                                "title" => __("Show dowload link", "sd"),
                                                "value" => "show-link"
                                            ]
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value")
                                        ->label(__("Download target", "sd"))
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.enable_timer",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ]),
                                    Textarea::make("download_description")
                                    ->label(__("Download description", "sd"))
                                    ->rows(3)
                               ])->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.enable_download_page",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ]),
                                Row::make(["class" => "input__row mg-b-10"])->children([
                                    Input::make("soft_excerpt_length")
                                    ->type("number")
                                    ->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.show_soft_excerpt",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                    ->label(__("Excerpt length", "sd"))->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.enable_download_page",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ]),
                                ItemsList::make("download.socials", [])
                                ->columns([
                                    Column::make("icon.code")
                                    ->label(__("Icon", "sd"))
                                    ->component("v-icon-preview"),
                                    Column::make("title.text")
                                    ->label(__("Title", "sd")),
                                    Column::make("link")
                                    ->label(__("Link", "sd"))
                                ])
                                ->fields([
                                    Row::make(["class" => "mg-t-10 mg-b-10"])->children([
                                        Template::make("template", "horizontal")->options([
                                            [
                                                "value"     => "horizontal",
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/horizontal.svg',
                                            ],
                                            [
                                                "value"     => "vertical",
                                                "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/vertical.svg',
                                            ]
                                        ])
                                        ->size("medium")
                                        ->label(__("Releases page template", "sd"))
                                    ]),
                                    Color::make("background")
                                    ->label(__("Button background", "sd")),
                                    Row::make(["class" => "input__row"])->children([
                                        Input::make("title.text")
                                        ->label(__("Title", "sd")),
                                        Color::make("title.color")
                                        ->label(__("Title Color", "sd")),
                                        Input::make("title.size")
                                        ->label(__("Title size (in pixels)", "sd"))
                                        ->type("number")
                                    ]),
                                    Row::make(["class" => "input__row"])->children([
                                        Icon::make("icon.code")
                                        ->label(__("Icon", "sd")),
                                        Color::make("icon.color")
                                        ->label(__("Icon color", "sd")),
                                        Input::make("icon.size")
                                        ->label(__("Icon size (in pixels)", "sd"))
                                        ->type("number")
                                    ]),
                                    Row::make(["class" => "input__row"])->children([
                                        Input::make("link")
                                        ->label(__("Link", "sd")),
                                        Select::make("target", true)->boolean()
                                        ->label(__("Open in new window", "sd"))
                                    ]),
                                    Row::make(["class" => "input__row"])->children([
                                        Input::make("height")
                                        ->label(__("Button Height (in pixels)", "sd"))
                                        ->type("number"),
                                        Select::make("width", "25%")
                                        ->options([
                                            [
                                                "name"  => __("Full width", "sd"),
                                                "value" => "100%",
                                            ],
                                            [
                                                "name"  => __("Half width", "sd"),
                                                "value" => "50%",
                                            ],
                                            [
                                                "name"  => __("Third width", "sd"),
                                                "value" => "33.33333333%",
                                            ],
                                            [
                                                "name"  => __("Quarter width", "sd"),
                                                "value" => "25%",
                                            ],
                                        ])
                                        ->nullable()
                                        ->label(__("Button Width", "sd"))
                                    ])
                                ])
                                ->duplicable()
                                ->key("icon")
                                ->label(__("Following buttons", "sd"))
                            ]),
                            Accordion::make([
                                "title" => __("Releases page", "sd"),
                                "subtitle" => __("Customize releases page elements", "sd"),
                                "uuid" => "releases-page",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Row::make(["class" => "input__row mg-b-20"])->children([
                                    Select::make("enable_version_page", true)->boolean()
                                    ->label(__("Enable releases page", "sd"))
                                ]),
                                Row::make()->children([
                                    Template::make("version_template", "left")->options([
                                        [
                                            "value"     => "left",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/left.svg',
                                        ],
                                        [
                                            "value"     => "right",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/right.svg',
                                        ],
                                        [
                                            "value"     => "none",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/none.svg',
                                        ]
                                    ])
                                    ->size("small")
                                    ->label(__("Releases page template", "sd")),
                                    Accordion::make([
                                        "title" => __("Ads", "sd"),
                                        "class" => "with-border mg-t-20 mg-b-5",
                                        "opened"=> true
                                    ])->slot("content", [
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("version_ads", true)
                                            ->label(__("Enable ads", "sd"))
                                            ->boolean(),
                                            Select::make("version_default_ads", null)
                                            ->options($this->getAdsAccounts())
                                            ->label(__("Default ads account", "sd"))
                                            ->nullable()
                                            ->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.version_ads",
                                                    "value"   => true,
                                                    "comparator"=> "=="
                                                ]
                                            ])
                                        ]),
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                            Checkbox::make("version_header_banner", false)
                                            ->label(__("Display header banner", "sd")),
                                            Checkbox::make("version_footer_banner",false)
                                            ->label(__("Display footer banner", "sd")),
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.version_ads",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ])
                                ])->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.enable_version_page",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("Category page", "sd"),
                                "subtitle" => __("Customize category page elements", "sd"),
                                "uuid" => "category-page",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Select::make("category.show_childs", false)->boolean()
                                ->label(__("Show childs", "sd")),
                                Row::make(["class" => "mg-b-20"]),
                                Template::make("category_template", "left")->options([
                                    [
                                        "value"     => "left",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/left.svg',
                                    ],
                                    [
                                        "value"     => "right",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/right.svg',
                                    ],
                                    [
                                        "value"     => "none",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/none.svg',
                                    ]
                                ])
                                ->size("small")
                                ->label(__("Category template", "sd")),
                                Row::make(["class" => "mg-b-20"]),
                                Template::make("category_display", "list")->options([
                                    [
                                        "value"     => "list",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/list.svg',
                                    ],
                                    [
                                        "value"     => "grid",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/grid.svg',
                                    ]
                                ])
                                ->label(__("Category display", "sd"))
                                ->size("small"),
                                Row::make(["class" => "input__row mg-t-20"])->children([
                                    Select::make("category.software_title", "default")->options([
                                        [
                                            "title" => __("Default", "sd"),
                                            "value" => "default"
                                        ],
                                        [
                                            "title" => __("App name", "sd"),
                                            "value" => "soft_name"
                                        ],
                                        [
                                            "title" => __("App/Post title", "sd"),
                                            "value" => "post_title"
                                        ]
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("App/Post title", "sd"))
                                ]),
                                Row::make(["class" => "input__row"])->children([
                                    Select::make("category.pagination", "number")
                                    ->label(__("Pagination", "sd"))
                                    ->options([
                                        [
                                            "title" => __("Numbers", "sd"),
                                            "value" => "number",
                                        ],
                                        [
                                            "title" => __("Next & Previous pagination", "sd"),
                                            "value" => "next-prev",
                                        ],
                                        [
                                            "title" => __("Load more button", "sd"),
                                            "value" => "load",
                                        ],
                                        [
                                            "title" => __("Load on scroll", "sd"),
                                            "value" => "scroll",
                                        ],
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value"),
                                    Input::make("category.perpage", 15)
                                    ->type("number")
                                    ->label(__("Results number", "sd"))
                                ]),
                                Row::make(["class" => "input__row mg-b-10"])->children([
                                    Select::make("category.orderby", "modified")->options([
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
                                        ],
                                        [
                                            "title" => __("Random", "sd"),
                                            "value" => "rand"
                                        ]
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("Orderby", "sd")),
                                    Select::make("category.order", "DESC")->options([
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
                                Accordion::make([
                                    "title" => __("Ads", "sd"),
                                    "class" => "with-border mg-b-5",
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("category_ads", true)
                                        ->label(__("Enable ads", "sd"))
                                        ->boolean(),
                                        Select::make("category_default_ads", null)
                                        ->options($this->getAdsAccounts())
                                        ->label(__("Default ads account", "sd"))
                                        ->nullable()
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.category_ads",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("category_header_banner", false)
                                        ->label(__("Display header banner", "sd")),
                                        Checkbox::make("category_footer_banner",false)
                                        ->label(__("Display footer banner", "sd")),
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.category_ads",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ]),
                                Row::make(["class" => "input__row mg-t-10"])->children([
                                    Select::make("category.style.header.title.heading", null)->options([
                                        [
                                            "title"  => __("Heading 1"),
                                            "value"  => "h1"
                                        ],
                                        [
                                            "title"  => __("Heading 2"),
                                            "value"  => "h2"
                                        ],
                                        [
                                            "title"  => __("Heading 3"),
                                            "value"  => "h3"
                                        ],
                                        [
                                            "title"  => __("Heading 4"),
                                            "value"  => "h4"
                                        ]
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("Page heading", "sd"))
                                    ->nullable(),
                                    Select::make("category.style.app.default.title.heading", null)->options([
                                        [
                                            "title"  => __("Heading 1"),
                                            "value"  => "h1"
                                        ],
                                        [
                                            "title"  => __("Heading 2"),
                                            "value"  => "h2"
                                        ],
                                        [
                                            "title"  => __("Heading 3"),
                                            "value"  => "h3"
                                        ],
                                        [
                                            "title"  => __("Heading 4"),
                                            "value"  => "h4"
                                        ]
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("App/Post heading", "sd"))
                                    ->nullable()
                                ]),
                                Row::make(["class" => ""])->children([
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("category.hide_excerpt", false)
                                        ->label(__("Hide excerpt", "sd")),
                                        Checkbox::make("category.hide_title",false)
                                        ->label(__("Hide title", "sd"))
                                    ]),
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("category.hide_author", false)
                                        ->label(__("Hide author", "sd")),
                                        Checkbox::make("category.hide_time",false)
                                        ->label(__("Hide time", "sd"))
                                    ]),
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("category.hide_readmore", false)
                                        ->label(__("Hide read more button", "sd"))
                                    ])
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("Developer page", "sd"),
                                "subtitle" => __("Customize developer page elements", "sd"),
                                "uuid" => "developer-page",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Row::make(["class" => "input__row align-start mg-b-20"])->children([
                                    Select::make("enable_developer", true)->boolean()
                                    ->label(__("Enable developer page", "sd")),
                                    Slug::make("developer_slug", "developer")
                                    ->path(get_home_url())
                                    ->label(__("Developer slug", "sd"))
                                    ->description(__("Please, don't forget to save changes from ", "sd") . "<a href=\"".admin_url('options-permalink.php')."\" target=\"_blank\">".__("Settings > Permalinks.", "sd")."</a>")
                                    ->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.enable_developer",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])->args([
                                        "isPath" =>  true
                                    ])
                                ]),
                                Row::make()->children([
                                    Template::make("developer_template", "left")->options([
                                        [
                                            "value"     => "left",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/left.svg',
                                        ],
                                        [
                                            "value"     => "right",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/right.svg',
                                        ],
                                        [
                                            "value"     => "none",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/none.svg',
                                        ]
                                    ])
                                    ->size("small")
                                    ->label(__("Developer page template", "sd"))
                                    ->args([
                                        "class" => "mg-b-20"
                                    ]),
                                    Template::make("developer_display", "list")->options([
                                        [
                                            "value"     => "list",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/list.svg',
                                        ],
                                        [
                                            "value"     => "grid",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/grid.svg',
                                        ]
                                    ])
                                    ->label(__("Developer page display", "sd"))
                                    ->size("small"),
                                    Row::make(["class" => "input__row mg-t-20"])->children([
                                        Select::make("developer.software_title", "default")->options([
                                            [
                                                "title" => __("Default", "sd"),
                                                "value" => "default"
                                            ],
                                            [
                                                "title" => __("App name", "sd"),
                                                "value" => "soft_name"
                                            ],
                                            [
                                                "title" => __("App title", "sd"),
                                                "value" => "post_title"
                                            ]
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value")
                                        ->label(__("Software title", "sd"))
                                    ]),
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("developer.pagination", "number")
                                        ->label(__("Pagination", "sd"))
                                        ->options([
                                            [
                                                "title" => __("Numbers", "sd"),
                                                "value" => "number",
                                            ],
                                            [
                                                "title" => __("Next & Previous pagination", "sd"),
                                                "value" => "next-prev",
                                            ],
                                            [
                                                "title" => __("Load more button", "sd"),
                                                "value" => "load",
                                            ],
                                            [
                                                "title" => __("Load on scroll", "sd"),
                                                "value" => "scroll",
                                            ],
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value"),
                                        Input::make("developer.perpage", 15)
                                        ->type("number")
                                        ->label(__("Results number", "sd"))
                                    ]),
                                    Row::make(["class" => "input__row mg-b-10"])->children([
                                        Select::make("developer.orderby", "modified")->options([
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
                                            ],
                                            [
                                                "title" => __("Random", "sd"),
                                                "value" => "rand"
                                            ]
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value")
                                        ->label(__("Orderby", "sd")),
                                        Select::make("developer.order", "DESC")->options([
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
                                    Accordion::make([
                                        "title" => __("Ads", "sd"),
                                        "class" => "with-border mg-b-5 mg-t-20",
                                        "opened"=> false
                                    ])->slot("content", [
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("developer_ads", true)
                                            ->label(__("Enable ads", "sd"))
                                            ->boolean(),
                                            Select::make("developer_default_ads", null)
                                            ->options($this->getAdsAccounts())
                                            ->label(__("Default ads account", "sd"))
                                            ->nullable()
                                            ->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.developer_ads",
                                                    "value"   => true,
                                                    "comparator"=> "=="
                                                ]
                                            ])
                                        ]),
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                            Checkbox::make("developer_header_banner", false)
                                            ->label(__("Display header banner", "sd")),
                                            Checkbox::make("developer_footer_banner",false)
                                            ->label(__("Display footer banner", "sd")),
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.developer_ads",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Row::make(["class" => "input__row mg-t-10"])->children([
                                        Select::make("developer.style.header.title.heading", null)->options([
                                            [
                                                "title"  => __("Heading 1"),
                                                "value"  => "h1"
                                            ],
                                            [
                                                "title"  => __("Heading 2"),
                                                "value"  => "h2"
                                            ],
                                            [
                                                "title"  => __("Heading 3"),
                                                "value"  => "h3"
                                            ],
                                            [
                                                "title"  => __("Heading 4"),
                                                "value"  => "h4"
                                            ]
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value")
                                        ->label(__("Page heading", "sd"))
                                        ->nullable(),
                                        Select::make("developer.style.app.default.title.heading", null)->options([
                                            [
                                                "title"  => __("Heading 1"),
                                                "value"  => "h1"
                                            ],
                                            [
                                                "title"  => __("Heading 2"),
                                                "value"  => "h2"
                                            ],
                                            [
                                                "title"  => __("Heading 3"),
                                                "value"  => "h3"
                                            ],
                                            [
                                                "title"  => __("Heading 4"),
                                                "value"  => "h4"
                                            ]
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value")
                                        ->label(__("App heading", "sd"))
                                        ->nullable()
                                    ]),
                                    Row::make(["class" => ""])->children([
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                            Checkbox::make("developer.hide_title",false)
                                            ->label(__("Hide title", "sd")),
                                            Checkbox::make("developer.hide_excerpt", false)
                                            ->label(__("Hide excerpt", "sd")),
                                        ]),
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                            Checkbox::make("developer.hide_version", false)
                                            ->label(__("Hide version", "sd")),
                                            Checkbox::make("developer.hide_size",false)
                                            ->label(__("Hide size", "sd"))
                                        ]),
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                            Checkbox::make("developer.hide_rate",false)
                                            ->label(__("Hide rating", "sd")),
                                            Checkbox::make("developer.hide_dbtn", false)
                                            ->label(__("Hide download button", "sd"))
                                        ])
                                    ])
                                ])->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.enable_developer",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("Apps category page", "sd"),
                                "subtitle" => __("Customize apps category page elements", "sd"),
                                "uuid" => "apps-category-page",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Row::make(["class" => "input__row"])->children([
                                    Select::make("enable_apps_category", true)->boolean()
                                    ->label(__("Enable apps category page", "sd")),
                                    Select::make("apps_category.show_childs", false)->boolean()
                                    ->label(__("Show childs", "sd"))->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.enable_apps_category",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ]),
                                ]),
                                Row::make(["class" => "input__row mg-b-20"])->children([
                                    Slug::make("apps_category_slug", "apps")
                                    ->path(get_home_url())
                                    ->label(__("Apps category slug", "sd"))
                                    ->description(__("Please, don't forget to save changes from ", "sd") . "<a href=\"".admin_url('options-permalink.php')."\" target=\"_blank\">".__("Settings > Permalinks.", "sd")."</a>")
                                    ->args([
                                        "isPath" =>  true
                                    ])
                                ])->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.enable_apps_category",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ]),
                                Row::make()->children([
                                    Template::make("apps_category_template", "none")->options([
                                        [
                                            "value"     => "left",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/left.svg',
                                        ],
                                        [
                                            "value"     => "right",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/right.svg',
                                        ],
                                        [
                                            "value"     => "none",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/none.svg',
                                        ]
                                    ])
                                    ->size("small")
                                    ->label(__("Apps category page template", "sd"))
                                    ->args([
                                        "class" => "mg-b-20"
                                    ]),
                                    Template::make("apps_category_display", "list")->options([
                                        [
                                            "value"     => "list",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/list.svg',
                                        ],
                                        [
                                            "value"     => "grid",
                                            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/grid.svg',
                                        ]
                                    ])
                                    ->label(__("Apps category page display", "sd"))
                                    ->size("small"),
                                    Row::make(["class" => "input__row mg-t-20"])->children([
                                        Select::make("apps_category.software_title", "default")->options([
                                            [
                                                "title" => __("Default", "sd"),
                                                "value" => "default"
                                            ],
                                            [
                                                "title" => __("App name", "sd"),
                                                "value" => "soft_name"
                                            ],
                                            [
                                                "title" => __("App title", "sd"),
                                                "value" => "post_title"
                                            ]
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value")
                                        ->label(__("Software title", "sd"))
                                    ]),
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("apps_category.pagination", "number")
                                        ->label(__("Pagination", "sd"))
                                        ->options([
                                            [
                                                "title" => __("Numbers", "sd"),
                                                "value" => "number",
                                            ],
                                            [
                                                "title" => __("Next & Previous pagination", "sd"),
                                                "value" => "next-prev",
                                            ],
                                            [
                                                "title" => __("Load more button", "sd"),
                                                "value" => "load",
                                            ],
                                            [
                                                "title" => __("Load on scroll", "sd"),
                                                "value" => "scroll",
                                            ],
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value"),
                                        Input::make("apps_category.perpage", 15)
                                        ->type("number")
                                        ->label(__("Results number", "sd"))
                                    ]),
                                    Row::make(["class" => "input__row mg-b-10"])->children([
                                        Select::make("apps_category.orderby", "modified")->options([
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
                                            ],
                                            [
                                                "title" => __("Random", "sd"),
                                                "value" => "rand"
                                            ]
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value")
                                        ->label(__("Orderby", "sd")),
                                        Select::make("apps_category.order", "DESC")->options([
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
                                    Accordion::make([
                                        "title" => __("Ads", "sd"),
                                        "class" => "with-border mg-b-5 mg-t-10",
                                        "opened"=> false
                                    ])->slot("content", [
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("apps_category_ads", true)
                                            ->label(__("Enable ads", "sd"))
                                            ->boolean(),
                                            Select::make("apps_category_default_ads", null)
                                            ->options($this->getAdsAccounts())
                                            ->label(__("Default ads account", "sd"))
                                            ->nullable()
                                            ->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.apps_category_ads",
                                                    "value"   => true,
                                                    "comparator"=> "=="
                                                ]
                                            ])
                                        ]),
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                            Checkbox::make("apps_category_header_banner", false)
                                            ->label(__("Display header banner", "sd")),
                                            Checkbox::make("apps_category_footer_banner",false)
                                            ->label(__("Display footer banner", "sd")),
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.apps_category_ads",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Row::make(["class" => "input__row mg-t-10"])->children([
                                        Select::make("apps_category.style.header.title.heading", null)->options([
                                            [
                                                "title"  => __("Heading 1"),
                                                "value"  => "h1"
                                            ],
                                            [
                                                "title"  => __("Heading 2"),
                                                "value"  => "h2"
                                            ],
                                            [
                                                "title"  => __("Heading 3"),
                                                "value"  => "h3"
                                            ],
                                            [
                                                "title"  => __("Heading 4"),
                                                "value"  => "h4"
                                            ]
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value")
                                        ->label(__("Page heading", "sd"))
                                        ->nullable(),
                                        Select::make("apps_category.style.app.default.title.heading", null)->options([
                                            [
                                                "title"  => __("Heading 1"),
                                                "value"  => "h1"
                                            ],
                                            [
                                                "title"  => __("Heading 2"),
                                                "value"  => "h2"
                                            ],
                                            [
                                                "title"  => __("Heading 3"),
                                                "value"  => "h3"
                                            ],
                                            [
                                                "title"  => __("Heading 4"),
                                                "value"  => "h4"
                                            ]
                                        ])
                                        ->titleKey("title")
                                        ->valueKey("value")
                                        ->label(__("App heading", "sd"))
                                        ->nullable()
                                    ]),
                                    Row::make(["class" => ""])->children([
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                            Checkbox::make("apps_category.hide_title",false)
                                            ->label(__("Hide title", "sd")),
                                            Checkbox::make("apps_category.hide_excerpt", false)
                                            ->label(__("Hide excerpt", "sd")),
                                        ]),
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                            Checkbox::make("apps_category.hide_version", false)
                                            ->label(__("Hide version", "sd")),
                                            Checkbox::make("apps_category.hide_size",false)
                                            ->label(__("Hide size", "sd"))
                                        ]),
                                        Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                            Checkbox::make("apps_category.hide_rate",false)
                                            ->label(__("Hide rating", "sd")),
                                            Checkbox::make("apps_category.hide_dbtn", false)
                                            ->label(__("Hide download button", "sd"))
                                        ])
                                    ])
                                ])->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.enable_apps_category",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("Tag page", "sd"),
                                "subtitle" => __("Customize tag page elements", "sd"),
                                "uuid" => "tag-page",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Template::make("tag_template", "left")->options([
                                    [
                                        "value"     => "left",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/left.svg',
                                    ],
                                    [
                                        "value"     => "right",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/right.svg',
                                    ],
                                    [
                                        "value"     => "none",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/none.svg',
                                    ]
                                ])
                                ->size("small")
                                ->label(__("Tag template", "sd")),
                                Row::make(["class" => "mg-b-20"]),
                                Template::make("tag_display", "list")->options([
                                    [
                                        "value"     => "list",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/list.svg',
                                    ],
                                    [
                                        "value"     => "grid",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/grid.svg',
                                    ]
                                ])
                                ->label(__("Tag display", "sd"))
                                ->size("small"),
                                Row::make(["class" => "input__row mg-t-20"])->children([
                                    Select::make("tag.software_title", "default")->options([
                                        [
                                            "title" => __("Default", "sd"),
                                            "value" => "default"
                                        ],
                                        [
                                            "title" => __("App name", "sd"),
                                            "value" => "soft_name"
                                        ],
                                        [
                                            "title" => __("App/Post title", "sd"),
                                            "value" => "post_title"
                                        ]
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("App/Post title", "sd"))
                                ]),
                                Row::make(["class" => "input__row"])->children([
                                    Select::make("tag.pagination", "number")
                                    ->label(__("Pagination", "sd"))
                                    ->options([
                                        [
                                            "title" => __("Numbers", "sd"),
                                            "value" => "number",
                                        ],
                                        [
                                            "title" => __("Next & Previous pagination", "sd"),
                                            "value" => "next-prev",
                                        ],
                                        [
                                            "title" => __("Load more button", "sd"),
                                            "value" => "load",
                                        ],
                                        [
                                            "title" => __("Load on scroll", "sd"),
                                            "value" => "scroll",
                                        ],
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value"),
                                    Input::make("tag.perpage", 15)
                                    ->type("number")
                                    ->label(__("Results number", "sd"))
                                ]),
                                Row::make(["class" => "input__row mg-b-10"])->children([
                                    Select::make("tag.orderby", "modified")->options([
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
                                        ],
                                        [
                                            "title" => __("Random", "sd"),
                                            "value" => "rand"
                                        ]
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("Orderby", "sd")),
                                    Select::make("tag.order", "DESC")->options([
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
                                Accordion::make([
                                    "title" => __("Ads", "sd"),
                                    "class" => "with-border mg-b-5",
                                    "opened"=> false
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("tag_ads", true)
                                        ->label(__("Enable ads", "sd"))
                                        ->boolean(),
                                        Select::make("tag_default_ads", null)
                                        ->options($this->getAdsAccounts())
                                        ->label(__("Default ads account", "sd"))
                                        ->nullable()
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.tag_ads",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("tag_header_banner", false)
                                        ->label(__("Display header banner", "sd")),
                                        Checkbox::make("tag_footer_banner",false)
                                        ->label(__("Display footer banner", "sd")),
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.tag_ads",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("OS page", "sd"),
                                "subtitle" => __("Customize operating system elements", "sd"),
                                "uuid" => "os-page",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Template::make("os_template", "left")->options([
                                    [
                                        "value"     => "left",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/left.svg',
                                    ],
                                    [
                                        "value"     => "right",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/right.svg',
                                    ],
                                    [
                                        "value"     => "none",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/none.svg',
                                    ]
                                ])
                                ->size("small")
                                ->label(__("OS template", "sd")),
                                Row::make(["class" => "mg-b-20"]),
                                Template::make("os_display", "list")->options([
                                    [
                                        "value"     => "list",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/list.svg',
                                    ],
                                    [
                                        "value"     => "grid",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/grid.svg',
                                    ]
                                ])
                                ->label(__("OS display", "sd"))
                                ->size("small"),
                                Row::make(["class" => "input__row mg-t-20"])->children([
                                    Select::make("os_page.software_title", "default")->options([
                                        [
                                            "title" => __("Default", "sd"),
                                            "value" => "default"
                                        ],
                                        [
                                            "title" => __("App name", "sd"),
                                            "value" => "soft_name"
                                        ],
                                        [
                                            "title" => __("App title", "sd"),
                                            "value" => "post_title"
                                        ]
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("Software title", "sd"))
                                ]),
                                Row::make(["class" => "input__row mg-b-10"])->children([
                                    Select::make("os_page.pagination", "number")
                                    ->label(__("Pagination", "sd"))
                                    ->options([
                                        [
                                            "title" => __("Numbers", "sd"),
                                            "value" => "number",
                                        ],
                                        [
                                            "title" => __("Next & Previous pagination", "sd"),
                                            "value" => "next-prev",
                                        ],
                                        [
                                            "title" => __("Load more button", "sd"),
                                            "value" => "load",
                                        ],
                                        [
                                            "title" => __("Load on scroll", "sd"),
                                            "value" => "scroll",
                                        ],
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value"),
                                    Input::make("os_page.perpage", 15)
                                    ->type("number")
                                    ->label(__("Results number", "sd"))
                                ]),
                                Row::make(["class" => "input__row mg-b-20"])->children([
                                    Select::make("os_page.orderby", "modified")->options([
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
                                        ],
                                        [
                                            "title" => __("Random", "sd"),
                                            "value" => "rand"
                                        ]
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("Orderby", "sd")),
                                    Select::make("os_page.order", "DESC")->options([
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
                                Accordion::make([
                                    "title" => __("Ads", "sd"),
                                    "class" => "with-border mg-b-5",
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("os_ads", true)
                                        ->label(__("Enable ads", "sd"))
                                        ->boolean(),
                                        Select::make("os_default_ads", null)
                                        ->options($this->getAdsAccounts())
                                        ->label(__("Default ads account", "sd"))
                                        ->nullable()
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.os_ads",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("os_header_banner", false)
                                        ->label(__("Display header banner", "sd")),
                                        Checkbox::make("os_footer_banner",false)
                                        ->label(__("Display footer banner", "sd")),
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.os_ads",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ]),
                                Row::make(["class" => "input__row mg-t-10"])->children([
                                    Select::make("os_page.style.header.title.heading", null)->options([
                                        [
                                            "title"  => __("Heading 1"),
                                            "value"  => "h1"
                                        ],
                                        [
                                            "title"  => __("Heading 2"),
                                            "value"  => "h2"
                                        ],
                                        [
                                            "title"  => __("Heading 3"),
                                            "value"  => "h3"
                                        ],
                                        [
                                            "title"  => __("Heading 4"),
                                            "value"  => "h4"
                                        ]
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("Page heading", "sd"))
                                    ->nullable(),
                                    Select::make("os_page.style.app.default.title.heading", null)->options([
                                        [
                                            "title"  => __("Heading 1"),
                                            "value"  => "h1"
                                        ],
                                        [
                                            "title"  => __("Heading 2"),
                                            "value"  => "h2"
                                        ],
                                        [
                                            "title"  => __("Heading 3"),
                                            "value"  => "h3"
                                        ],
                                        [
                                            "title"  => __("Heading 4"),
                                            "value"  => "h4"
                                        ]
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("App heading", "sd"))
                                    ->nullable()
                                ]),
                                Row::make(["class" => ""])->children([
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("os_page.hide_title",false)
                                        ->label(__("Hide title", "sd")),
                                        Checkbox::make("os_page.hide_excerpt", false)
                                        ->label(__("Hide excerpt", "sd")),
                                    ]),
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("os_page.hide_version", false)
                                        ->label(__("Hide version", "sd")),
                                        Checkbox::make("os_page.hide_size",false)
                                        ->label(__("Hide size", "sd"))
                                    ]),
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("os_page.hide_rate",false)
                                        ->label(__("Hide rating", "sd")),
                                        Checkbox::make("os_page.hide_dbtn", false)
                                        ->label(__("Hide download button", "sd"))
                                    ])
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("Search page", "sd"),
                                "subtitle" => __("Customize search page elements", "sd"),
                                "uuid" => "search-page",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Template::make("search_template", "left")->options([
                                    [
                                        "value"     => "left",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/left.svg',
                                    ],
                                    [
                                        "value"     => "right",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/right.svg',
                                    ],
                                    [
                                        "value"     => "none",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/none.svg',
                                    ]
                                ])
                                ->label(__("Search template", "sd"))
                                ->size("small"),
                                Row::make(["class" => "mg-b-20"]),
                                Template::make("search_display", "list")->options([
                                    [
                                        "value"     => "list",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/list.svg',
                                    ],
                                    [
                                        "value"     => "grid",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/grid.svg',
                                    ]
                                ])
                                ->label(__("Search display", "sd"))
                                ->size("small"),
                                Radio::make("search.state", "desktop")->options([
                                    ["icon" => "icon-laptop", "value" => "desktop"],
                                    ["icon" => "icon-mobile", "value" => "mobile"]
                                ])
                                ->args([
                                    "class" => "f-col-6 mg-auto mg-t-20 medium"
                                ])
                                ->label(__("Options based on device")),
                                Row::make(["class" => "input__row mg-b-10 mg-t-20"])->children([
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("search.ajax.desktop", true)
                                        ->label(__("Enable instant search", "sd"))
                                        ->boolean(),
                                        Icon::make("search.ajax.icon", "spin1")
                                        ->label(__("Search loading icon", "sd")),
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.search.state",
                                            "value"   => "desktop",
                                            "comparator"=> "=="
                                        ]
                                    ]),
                                    Select::make("search.ajax.mobile", false)
                                    ->label(__("Enable instant search", "sd"))
                                    ->boolean()
                                    ->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.search.state",
                                            "value"   => "mobile",
                                            "comparator"=> "=="
                                        ]
                                    ]),
                                ]),
                                Row::make(["class" => "input__row"])->children([
                                    Input::make("search.field.title", __("Search here", "sd"))
                                    ->label(__("Input search title", "sd")),
                                ]),
                                Accordion::make([
                                    "title" => __("Ads", "sd"),
                                    "class" => "with-border mg-b-5 mg-t-10",
                                    "opened"=> false
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("search_ads", true)
                                        ->label(__("Enable ads", "sd"))
                                        ->boolean(),
                                        Select::make("search_default_ads", null)
                                        ->options($this->getAdsAccounts())
                                        ->label(__("Default ads account", "sd"))
                                        ->nullable()
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.search_ads",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("search_header_banner", false)
                                        ->label(__("Display header banner", "sd")),
                                        Checkbox::make("search_footer_banner",false)
                                        ->label(__("Display footer banner", "sd")),
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.search_ads",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ]),
                                Row::make(["class" => "input__row mg-t-10"])->children([
                                    Select::make("search.software_title", "default")->options([
                                        [
                                            "title" => __("Default", "sd"),
                                            "value" => "default"
                                        ],
                                        [
                                            "title" => __("App name", "sd"),
                                            "value" => "soft_name"
                                        ],
                                        [
                                            "title" => __("App/Post title", "sd"),
                                            "value" => "post_title"
                                        ]
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("App/Post title", "sd"))
                                ]),
                                Row::make(["class" => "input__row"])->children([
                                    Select::make("search.pagination", "number")
                                    ->label(__("Pagination", "sd"))
                                    ->options([
                                        [
                                            "title" => __("Numbers", "sd"),
                                            "value" => "number",
                                        ],
                                        [
                                            "title" => __("Next & Previous pagination", "sd"),
                                            "value" => "next-prev",
                                        ],
                                        [
                                            "title" => __("Load more button", "sd"),
                                            "value" => "load",
                                        ],
                                        [
                                            "title" => __("Load on scroll", "sd"),
                                            "value" => "scroll",
                                        ],
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value"),
                                    Input::make("search.perpage", 15)
                                    ->type("number")
                                    ->label(__("Results number", "sd"))
                                ]),
                                Row::make(["class" => "input__row"])->children([
                                    Select::make("search.orderby", "modified")->options([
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
                                        ],
                                        [
                                            "title" => __("Post type", "sd"),
                                            "value" => "type"
                                        ],
                                        [
                                            "title" => __("Random", "sd"),
                                            "value" => "rand"
                                        ],
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("Orderby", "sd")),
                                    Select::make("search.order", "DESC")->options([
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
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("Normal page", "sd"),
                                "subtitle" => __("Customize page elements", "sd"),
                                "uuid" => "normal-page",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Template::make("page_template", "left")->options([
                                    [
                                        "value"     => "left",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/left.svg',
                                    ],
                                    [
                                        "value"     => "right",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/right.svg',
                                    ],
                                    [
                                        "value"     => "none",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/none.svg',
                                    ]
                                ])
                                ->label(__("Page template", "sd"))
                                ->size("small"),
                                Row::make(["class" => "input__row mg-t-20 mg-b-20"])->children([
                                    Select::make("soft_info_page", false)
                                    ->label(__("Enable software metabox", "sd"))
                                    ->boolean(),
                                ]),
                                Accordion::make([
                                    "title" => __("Ads", "sd"),
                                    "class" => "with-border mg-b-5",
                                    "opened"=> true
                                ])->slot("content", [
                                    Row::make(["class" => "input__row"])->children([
                                        Select::make("page_ads", true)
                                        ->label(__("Enable ads", "sd"))
                                        ->boolean(),
                                        Select::make("page_default_ads", null)
                                        ->options($this->getAdsAccounts())
                                        ->label(__("Default ads account", "sd"))
                                        ->nullable()
                                        ->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.page_ads",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                                        Checkbox::make("page_header_banner", false)
                                        ->label(__("Display header banner", "sd")),
                                        Checkbox::make("page_footer_banner",false)
                                        ->label(__("Display footer banner", "sd")),
                                    ])->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.page_ads",
                                            "value"   => true,
                                            "comparator"=> "=="
                                        ]
                                    ])
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("Ads", "sd"),
                                "subtitle" => __("Ads settings", "sd"),
                                "uuid" => "ads-settings",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Row::make(["class" => "input__row"])->children([
                                    Select::make("disable_ads", false)
                                    ->boolean()
                                    ->label(__("Disable ads", "sd")),
                                    Select::make("default_ads")->options($this->getAdsAccounts())
                                    ->if(!empty($this->getAdsAccounts()))
                                    ->label(__("Default ads account", "sd"))
                                    ->nullable()
                                ]),
                                ItemsList::make("ads_accounts", [])
                                ->columns([
                                    Column::make("id")
                                    ->label(__("Publisher ID", "sd"))
                                ])
                                ->fields([
                                    Input::make("id")
                                    ->label(__("Publisher ID", "sd")),
                                    ItemsList::make("ads", [])
                                    ->columns([
                                        Column::make("name")
                                        ->label(__("Position", "sd")),
                                        Column::make("title")
                                        ->label(__("Title", "sd"))
                                    ])
                                    ->fields([
                                        Row::make(["class" => "alert mg-b-10 info"])->children([
                                            Text::make("paragraph")->value(__("It's preferable to use a slot id than a full code.", "sd"))
                                        ]),
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("name", null)
                                            ->options([
                                                [
                                                    "id"    => "header",
                                                    "title" =>  __("Ad in header", "sd")
                                                ],
                                                [
                                                    "id"    => "footer",
                                                    "title" =>  __("Ad in footer", "sd")
                                                ],
                                                [
                                                    "id"    => "above_content",
                                                    "title" =>  __("Ad above content", "sd")
                                                ],
                                                [
                                                    "id"    => "below_content",
                                                    "title" =>  __("Ad below content", "sd")
                                                ],
                                                [
                                                    "id"    => "below_post",
                                                    "title" =>  __("Ad below post", "sd")
                                                ],
                                                [
                                                    "id"    => "download",
                                                    "title" =>  __("Ad in download page", "sd")
                                                ],
                                                [
                                                    "id"    => "version",
                                                    "title" =>  __("Ad in version page", "sd")
                                                ],
                                                [
                                                    "id"    => "ad1",
                                                    "title" =>  __("Ad shortcode 1", "sd")
                                                ],
                                                [
                                                    "id"    => "ad2",
                                                    "title" =>  __("Ad shortcode 2", "sd")
                                                ],
                                                [
                                                    "id"    => "ad3",
                                                    "title" =>  __("Ad shortcode 3", "sd")
                                                ],
                                                [
                                                    "id"    => "auto",
                                                    "title" =>  __("Auto ad in post content", "sd")
                                                ],
                                            ])
                                            ->valueKey("id")
                                            ->titleKey("title")
                                            ->label(__("Position", "sd")),
                                            Input::make("title", null)
                                            ->label(__("Title", "sd"))
                                        ]),
                                        Input::make("slot", null)
                                        ->label(__("Slot ID", "sd")),
                                        Textarea::make("code", null)
                                        ->direction("ltr")
                                        ->rows(5)
                                        ->label(__("Banner code", "sd")),
                                        Input::make("min", null)
                                        ->label(__("Minimum height (in pixels)", "sd"))
                                        ->type("number")
                                        ->description(__("Set a minimum height to prevent CLS (Cumulative Layout Shift) problem", "sd")),
                                        Radio::make("active")->options([
                                            ["icon" => "icon-mobile", "value" => "mobile"],
                                            ["icon" => "icon-laptop", "value" => "desktop"]
                                        ])
                                        ->args([
                                            "class" => "width-200 mg-auto large"
                                        ])
                                        ->label(null)
                                        ->value("mobile"),
                                        Row::make(["class" => "input__row"])->children([
                                            Input::make("after", null)
                                            ->type("number")
                                            ->label(__("After how many paragraphs will be inserted?", "sd"))->args([
                                                "step" =>  1,
                                                "min" =>  1,
                                            ]),
                                            Input::make("number", null)
                                            ->type("number")
                                            ->label(__("How many time will be inserted?", "sd"))->args([
                                                "step" =>  1,
                                                "min" =>  1,
                                            ])
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.name",
                                                "value"   => "auto",
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Row::make([])->children([
                                            Row::make(["class" => "input__row"])->children([
                                                Select::make("mobile.enable", false)
                                                ->label(__("Enable", "sd"))
                                                ->boolean(),
                                                Select::make("mobile.size", "auto")->options([
                                                    "300x250", "320x100", "320x50", "250x250", "200x200", "auto"
                                                ])->label(__("Size", "sd"))
                                            ])
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.active",
                                                "value"   => "desktop",
                                                "comparator"=> "!="
                                            ]
                                        ]),
                                        Row::make([])->children([
                                            Row::make(["class" => "input__row"])->children([
                                                Select::make("desktop.enable", false)
                                                ->label(__("Enable", "sd"))
                                                ->boolean(),
                                                Select::make("desktop.size", "auto")->options([
                                                    "336x280", "728x90", "300x600", "160x600", "468x60", "300x250", 
                                                    "320x100", "320x50", "250x250", "200x200", "auto"
                                                ])->label(__("Size", "sd"))
                                            ])
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.active",
                                                "value"   => "desktop",
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ])
                                    ->label(__("Ads", "sd"), false)
                                    ->uniquable("name")
                                    ->key("name")
                                ])
                                ->label(__("Ads accounts", "sd"), false)
                                ->key("id")
                                ->duplicable()
                                ->emits([
                                    [
                                        "event" => "submit",
                                        "data"  => "soft-options"
                                    ]
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("Socials", "sd"),
                                "subtitle" => __("Customize social buttons", "sd"),
                                "uuid" => "socials",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Checkbox::make("open_graph", false)->args([
                                    "cls"   => "f-col-5  mg-b-20 mg-t-20"
                                ])
                                ->label(__("Enable open graph", "sd")),
                                Checkbox::make("show_top_social", true)->args([
                                    "cls"   => "f-col-5  mg-b-20 mg-t-20"
                                ])
                                ->label(__("Enable top social buttons", "sd")),
                                Checkbox::make("show_bottom_social", false)->args([
                                    "cls"   => "f-col-5  mg-b-20 mg-t-20"
                                ])
                                ->label(__("Enable bottom social buttons", "sd")),
                                Checkbox::make("enable_share", true)->args([
                                    "cls"   => "f-col-5  mg-b-20 mg-t-20"
                                ])
                                ->label(__("Enable post sharing", "sd")),
                                Row::make(["class" => "input__row"])->children([
                                    Select::make("share_position", "before_download")->options([
                                        [
                                            "name" => __("Before content", "sd"),
                                            "value"=> "before_content",
                                        ],
                                        [
                                            "name" => __("Before bottom download button", "sd"),
                                            "value"=> "before_download",
                                        ],
                                        [
                                            "name" => __("After content", "sd"),
                                            "value"=> "after_content",
                                        ],
                                    ])
                                    ->titleKey("name")
                                    ->valueKey("value")
                                    ->label(__("Sharing box position", "sd")),
                                    Select::make("sharing_platforms", ["facebook", "whatsapp", "twitter", "linkedin", "pinterest", "tumblr"])
                                    ->options([
                                        [
                                            "title" => __("Facebook", "sd"),
                                            "value" => "facebook"
                                        ],
                                        [
                                            "title" => __("Whatsapp", "sd"),
                                            "value" => "whatsapp"
                                        ],
                                        [
                                            "title" => __("Twitter", "sd"),
                                            "value" => "twitter"
                                        ],
                                        [
                                            "title" => __("Linkedin", "sd"),
                                            "value" => "linkedin"
                                        ],
                                        [
                                            "title" => __("Pinterest", "sd"),
                                            "value" => "pinterest"
                                        ],
                                        [
                                            "title" => __("Tumblr", "sd"),
                                            "value" => "tumblr"
                                        ],
                                    ])
                                    ->titleKey("title")
                                    ->valueKey("value")
                                    ->label(__("Platforms to share on", "sd"))
                                    ->multiple()
                                    ->nullable()
                                ])->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.enable_share",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ]),
                                Row::make(["class" => "input__row"])->children([
                                    Input::make("software_sharing_title", __("Share this app", "sd"))
                                    ->label(__("App sharing title", "sd")),
                                    Input::make("post_sharing_title", __("Share this post", "sd"))
                                    ->label(__("Post sharing title", "sd")),
                                ])->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.enable_share",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ]),
                                ItemsList::make("socials", [])
                                ->columns([
                                    Column::make("icon")
                                    ->label(__("Icon", "sd"))
                                    ->component("v-icon-preview"),
                                    Column::make("title")
                                    ->label(__("Title", "sd")),
                                    Column::make("link")
                                    ->label(__("Link", "sd"))
                                ])
                                ->fields([
                                    Input::make("title")
                                    ->label(__("Title", "sd")),
                                    Icon::make("icon")
                                    ->label(__("Icon", "sd")),
                                    Input::make("link")
                                    ->label(__("Link", "sd"))
                                ])
                                ->key("icon")
                                ->duplicable()
                                ->label(__("Social buttons", "sd"))
                                ->args(["class" => "mg-t-10"])
                            ]),
                            Accordion::make([
                                "title" => __("Manage fonts", "sd"),
                                "subtitle" => __("Here you can upload your own fonts", "sd"),
                                "uuid" => "typography",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                ItemsList::make("fonts", [
                                    [
                                        "name"          => "Kufi",
                                        "title"         => "Kufi Regular",
                                        "path"          =>  '/assets/fonts/kufi.woff',
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        'style'			=>	'normal',
                                        'unicode-range'	=>	'',
                                        'display'		=>	'swap',
                                    ],
                                    [
                                        "name"          => "Naskh",
                                        "title"         => "Naskh Regular",
                                        "path"          =>  '/assets/fonts/naskh.woff',
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        'style'			=>	'normal',
                                        'unicode-range'	=>	'',
                                        'display'		=>	'swap',
                                    ],
                                    [
                                        "name"          => "Tajawal",
                                        "title"         => "Tajawal Regular",
                                        "path"          =>  '/assets/fonts/Tajawal-Regular.woff',
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        'style'			=>	'normal',
                                        'unicode-range'	=>	'',
                                        'display'		=>	'swap',
                                    ],
                                    [
                                        "name"          => "IBMPlexSansArabic-Regular",
                                        "title"         => "IBM Plex Sans Arabic",
                                        "path"          =>  '/assets/fonts/IBMPlexSansArabic-Regular.woff',
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        'style'			=>	'normal',
                                        'unicode-range'	=>	'',
                                        'display'		=>	'swap',
                                    ],
                                    [
                                        "name"          => "IBMPlexSans-Regular",
                                        "title"         => "IBM Plex Sans",
                                        "path"          =>  '/assets/fonts/IBMPlexSans-Regular.woff',
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        'style'			=>	'normal',
                                        'unicode-range'	=>	'',
                                        'display'		=>	'swap',
                                    ],
                                    [
                                        "name"          =>  "PT Serif",
                                        "title"         =>  "PT Serif",
                                        "path"          =>  '/assets/fonts/PTSerif-Regular.woff',
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        'style'			=>	'normal',
                                        'unicode-range'	=>	'',
                                        'display'		=>	'swap',
                                    ],
                                    [
                                        "name"          =>  "Roboto",
                                        "title"         =>  "Roboto",
                                        "path"          =>  '/assets/fonts/Roboto-Regular.woff',
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        'style'			=>	'normal',
                                        'unicode-range'	=>	'',
                                        'display'		=>	'swap',
                                    ],
                                    [
                                        "name"          =>  "Arial",
                                        "title"         =>  "Arial",
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        "path"          =>  null
                                    ],
                                    [
                                        "name"          =>  "Tahoma",
                                        "title"         =>  "Tahoma",
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        "path"          =>  null
                                    ],
                                    [
                                        "name"          =>  "Verdana",
                                        "title"         =>  "Verdana",
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        "path"          =>  null
                                    ],
                                    [
                                        "name"          =>  "Georgia",
                                        "title"         =>  "Georgia",
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        "path"          =>  null
                                    ],
                                    [
                                        "name"          =>  "Times New Roman",
                                        "title"         =>  "Times New Roman",
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        "path"          =>  null
                                    ],
                                    [
                                        "name"          =>  "Courier New",
                                        "title"         =>  "Courier New",
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        "path"          =>  null
                                    ],
                                    [
                                        "name"          =>  "Brush Script MT",
                                        "title"         =>  "Brush Script MT",
                                        "default"       =>  true,
                                        'format'		=>	'woff',
                                        'weight'		=>	400,
                                        "path"          =>  null
                                    ]
                                ])
                                ->columns([
                                    Column::make("name")
                                    ->label(__("Name", "sd")),
                                    Column::make("format")
                                    ->label(__("Font format", "sd")),
                                    Column::make("weight")
                                    ->label(__("Weight", "sd"))
                                ])
                                ->fields([
                                    Input::make("name")
                                    ->label(__("Name", "sd"))
                                    ->description(__("Make sure to enter the exact name of the font, Otherwise the font won't work", "sd")),
                                    Input::make("title")
                                    ->label(__("Title", "sd")),
                                    Input::make("default", false)
                                    ->type("hidden"),
                                    Upload::make("path")->args([
                                        "accept" => "application/font-woff2, application/font-woff, application/x-font-ttf, application/x-font-truetype, application/x-font-opentype, application/vnd.ms-fontobject, image/svg+xml",
                                        "endpoint"=>  admin_url('admin-ajax.php'),
                                        "btnCls"  =>  "btn-flat btn-round absolute-right",
                                        "event"   =>  "addFile",
                                        "isCacheable"  =>  false,
                                        "props"  => [
                                            "formFields" => [
                                                "type"       => ["value" => "file"],
                                                "action"     => ["value" => "save_file"],
                                                "nonce"      => ["value" => wp_create_nonce( 'upload_file' )],
                                                "dir"        => ["value" => "fonts"]
                                            ],
                                        ]
                                    ])
                                    ->label(__("Font url", "sd"))
                                    ->args([
                                        "depondsOn" =>  [
                                            "prop"    => "item.default",
                                            "value"   => true,
                                            "comparator"=> "!="
                                        ]
                                    ]),
                                    Row::make(["class" => "input__row align-start"])->children([
                                        Select::make("format", "woff")
                                        ->options([
                                            "woff",
                                            "woff2",
                                            "ttf",
                                            "otf",
                                            "eot",
                                            "svg"
                                        ])
                                        ->nullable()
                                        ->label(__("Font format", "sd")),
                                        Select::make("weight", 400)
                                        ->options([
                                            [
                                                "name"  => __("Thin", "sd"),
                                                "value"  => 100,
                                            ],
                                            [
                                                "name"  => __("Extra Light", "sd"),
                                                "value"  => 200,
                                            ],
                                            [
                                                "name"  => __("Light", "sd"),
                                                "value"  => 300,
                                            ],
                                            [
                                                "name"  => __("Regular", "sd"),
                                                "value"  => 400,
                                            ],
                                            [
                                                "name"  => __("Medium", "sd"),
                                                "value"  => 500,
                                            ],
                                            [
                                                "name"  => __("Semi Bold", "sd"),
                                                "value"  => 600,
                                            ],
                                            [
                                                "name"  => __("Bold", "sd"),
                                                "value"  => 700,
                                            ],
                                        ])
                                        ->titleKey("name")
                                        ->valueKey("value")
                                        ->nullable()
                                        ->label(__("Weight", "sd")),
                                        Select::make("type", "normal")
                                        ->options([
                                            [
                                                "name"  => __("normal", "sd"),
                                                "value"  => "normal",
                                            ],
                                            [
                                                "name"  => __("Italic", "sd"),
                                                "value"  => "italic",
                                            ]
                                        ])
                                        ->titleKey("name")
                                        ->valueKey("value")
                                        ->nullable()
                                        ->label(__("Style", "sd"))
                                    ])
                                ])
                                ->label(__("Fonts", "sd"))
                                ->uniquable("name")
                                ->key("name")
                                ->args([
                                    "formLabel" => __("Add/edit font", "sd")
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("Manage icons", "sd"),
                                "subtitle" => __("Here you can add/remove icons", "sd"),
                                "uuid" => "icons",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Node::make("v-icon-picker", ["isIndex" => true])
                            ]),
                            Accordion::make([
                                "title" => __("Website performance", "sd"),
                                "subtitle" => __("Website performance settings", "sd"),
                                "uuid" => "performance",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Select::make("lazy_scripts", false)
                                ->label(__("Lazyload scripts", "sd"))
                                ->description(_tr("lazy-scripts-note", "sd"))
                                ->boolean(),
                                Select::make("lazy_ads", false)
                                ->label(__("Lazyload ads", "sd"))
                                ->description(_tr("lazy-ads-note", "sd"))
                                ->boolean(),
                                Select::make("inline_css", false)
                                ->label(__("Inline CSS", "sd"))
                                ->boolean(),
                                Select::make("lazy_loading", false)
                                ->label(__("Lazyload images", "sd"))
                                ->boolean(),
                                Image::make("lazy_background")
                                ->label(__("Lazyload background", "sd"))
                                ->event("addBackground")
                                ->args([
                                    "withLabel" => true,
                                    "class" => "pd-2-5",
                                    "depondsOn" =>  [
                                        "prop"    => "item.lazy_loading",
                                        "value"   => true,
                                        "comparator"=> "=="
                                    ]
                                ]),
                                Input::make("code_number", THEME_VER)
                                ->label(__("Code number", "sd"))
                                ->description(__("This code can be used to unvalidate cached files"))
                                ->type("number")
                            ]),
                            Accordion::make([
                                "title" => __("Appearance", "sd"),
                                "subtitle" => __("Customize theme styles", "sd"),
                                "uuid" => "appearance-settings",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Template::make("theme_skin", "green")->options([
                                    [
                                        "value"     => "green",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/green.svg',
                                    ],
                                    [
                                        "value"     => "blue",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/blue.svg',
                                    ],
                                    [
                                        "value"     => "red",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/red.svg',
                                    ],
                                    [
                                        "value"     => "pink",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/pink.svg',
                                    ],
                                    [
                                        "value"     => "black",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/black.svg',
                                    ],
                                    [
                                        "value"     => "white",
                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/white.svg',
                                    ]
                                ])
                                ->label(__("Theme skin", "sd"))
                                ->size("small"),
                                Row::make(["class" => "input__row pd-2-5 mg-t-20"])->children([
                                    Accordion::make([
                                        "title" => __("Body style", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("style.default_font", "Kufi")->options($this->form->fonts)
                                            ->searchable()
                                            ->titleKey("title")
                                            ->valueKey("name")
                                            ->label(__("Default font", "sd"))
                                            ->nullable(),
                                            Input::make("style.body.width", 1150)
                                            ->label(__("Theme width", "sd"))
                                            ->type("number"),
                                        ]),
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("style.body.type", "color")->options([
                                                [
                                                    "title" => __("Image", "sd"),
                                                    "value" => "image"
                                                ],
                                                [
                                                    "title" => __("Color", "sd"),
                                                    "value" => "color"
                                                ]
                                            ])
                                            ->titleKey("title")
                                            ->valueKey("value")
                                            ->label(__("Background type", "sd")),
                                            Color::make("style.body.background.color")
                                            ->label(__("Background color", "sd"))->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.body.type",
                                                    "value"   => "color",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                        ]),
                                        Image::make("style.body.background.image")
                                        ->label(__("Image", "sd"))
                                        ->event("addBackgroundImage")
                                        ->args([
                                            "withLabel" => true,
                                            "class" => "pd-t-b-5",
                                            "depondsOn" =>  [
                                                "prop"    => "item.style.body.type",
                                                "value"   => "image",
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Row::make(["class" => ""])->children([
                                            Row::make(["class" => "input__row"])->children([
                                                Select::make("style.body.background.repeat", "no-repeat")->options([
                                                    [
                                                        "title" => __("Dont repeat", "sd"),
                                                        "value" => "no-repeat"
                                                    ],
                                                    [
                                                        "title" => __("Repeat", "sd"),
                                                        "value" => "repeat"
                                                    ],
                                                    [
                                                        "title" => __("Repeat vertically", "sd"),
                                                        "value" => "repeat-x"
                                                    ],
                                                    [
                                                        "title" => __("Repeat horizontally", "sd"),
                                                        "value" => "repeat-y"
                                                    ],
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Repeat", "sd"))
                                                ->nullable(),
                                                Select::make("style.body.background.size", "cover")->options([
                                                    [
                                                        "title" => __("Cover", "sd"),
                                                        "value" => "cover"
                                                    ],
                                                    [
                                                        "title" => __("Auto", "sd"),
                                                        "value" => "auto"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Size", "sd"))
                                                ->nullable(),
                                                Select::make("style.body.background.attachment", "scroll")->options([
                                                    [
                                                        "title" => __("Scroll", "sd"),
                                                        "value" => "scroll"
                                                    ],
                                                    [
                                                        "title" => __("Fixed", "sd"),
                                                        "value" => "fixed"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Attachment", "sd"))
                                                ->nullable()
                                            ]),
                                            Row::make(["class" => "input__row"])->children([
                                                Select::make("style.body.background.xpos", "center")->options([
                                                    [
                                                        "title" => __("Center", "sd"),
                                                        "value" => "center"
                                                    ],
                                                    [
                                                        "title" => __("Right", "sd"),
                                                        "value" => "right"
                                                    ],
                                                    [
                                                        "title" => __("Left", "sd"),
                                                        "value" => "left"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("X position", "sd"))
                                                ->nullable(),
                                                Select::make("style.body.background.ypos", "center")->options([
                                                    [
                                                        "title" => __("Center", "sd"),
                                                        "value" => "center"
                                                    ],
                                                    [
                                                        "title" => __("Top", "sd"),
                                                        "value" => "top"
                                                    ],
                                                    [
                                                        "title" => __("Bottom", "sd"),
                                                        "value" => "bottom"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Y position", "sd"))
                                                ->nullable()
                                            ])
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.style.body.type",
                                                "value"   => "image",
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Accordion::make([
                                        "title" => __("Header style", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Accordion::make([
                                            "title" => __("Logo style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Radio::make("style.logo.device", "desktop")->options([
                                                ["icon" => "icon-laptop", "value" => "desktop"],
                                                ["icon" => "icon-mobile", "value" => "mobile"]
                                            ])
                                            ->args([
                                                "class" => "f-col-6 mg-auto mg-b-10 medium"
                                            ])
                                            ->label(__("Options based on device", "sd")),
                                            Row::make(["class" => "mg-t-10"])->children([
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.logo.desktop.width", 140)
                                                    ->label(__("Logo width", "sd"))
                                                    ->type("number"),
                                                    Input::make("style.logo.desktop.height", 65)
                                                    ->label(__("Logo Height", "sd"))
                                                    ->type("number")
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.logo.desktop.margin.right")
                                                    ->label(__("Right margin", "sd"))
                                                    ->type("number"),
                                                    Input::make("style.logo.desktop.margin.left")
                                                    ->label(__("Left margin", "sd"))
                                                    ->type("number")
                                                ])
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.logo.device",
                                                    "value"   => "desktop",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "mg-t-10"])->children([
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.logo.mobile.width", 80)
                                                    ->label(__("Logo width", "sd"))
                                                    ->type("number"),
                                                    Input::make("style.logo.mobile.height", 50)
                                                    ->label(__("Logo Height", "sd"))
                                                    ->type("number")
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.logo.mobile.margin.right")
                                                    ->label(__("Right margin", "sd"))
                                                    ->type("number"),
                                                    Input::make("style.logo.mobile.margin.left")
                                                    ->label(__("Left margin", "sd"))
                                                    ->type("number")
                                                ])
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.logo.device",
                                                    "value"   => "mobile",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                        ]),
                                        Accordion::make([
                                            "title" => __("Menu icon opener style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "pd-5"])->children([
                                                Radio::make("style.menu.opener.state", "default")->options([
                                                    ["name" => __("Default state", "sd"), "value" => "default"],
                                                    ["name" => __("Hover state", "sd"), "value" => "hover"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-8 mg-auto large mg-b-10"
                                                ])
                                                ->label(__("Button state", "sd")),
                                            ]),
                                            Row::make()->children([
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("style.menu.opener.default.background")
                                                    ->label(__("Background", "sd")),
                                                    Color::make("style.menu.opener.default.color")
                                                    ->label(__("color", "sd")),
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.menu.opener.default.width")
                                                    ->label(__("Icon width", "sd"))
                                                    ->type("number"),
                                                    Input::make("style.menu.opener.default.height")
                                                    ->label(__("Icon Height", "sd"))
                                                    ->type("number"),
                                                ]),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.menu.opener.state",
                                                    "value"   => "default",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make()->children([
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("style.menu.opener.hover.background")
                                                    ->label(__("Background", "sd")),
                                                    Color::make("style.menu.opener.hover.color")
                                                    ->label(__("color", "sd")),
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.menu.opener.hover.width")
                                                    ->label(__("Icon width", "sd"))
                                                    ->type("number"),
                                                    Input::make("style.menu.opener.hover.height")
                                                    ->label(__("Icon Height", "sd"))
                                                    ->type("number"),
                                                ]),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.menu.opener.state",
                                                    "value"   => "hover",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                        ]),
                                        Accordion::make([
                                            "title" => __("Primary menu style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Radio::make("style.header.menu.primary.template.state", "desktop")->options([
                                                ["icon" => "icon-laptop", "value" => "desktop"],
                                                ["icon" => "icon-mobile", "value" => "mobile"]
                                            ])
                                            ->args([
                                                "class" => "f-col-6 mg-auto mg-b-10 medium"
                                            ])
                                            ->label(__("Template based on device", "sd")),
                                            Template::make("style.header.menu.primary.desktop.template", 1)->options([
                                                [
                                                    "value"     => 1,
                                                    "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/header_1.svg',
                                                ],
                                                [
                                                    "value"     => 2,
                                                    "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/header_2.svg',
                                                ]
                                            ])
                                            ->label(__("Desktop menu template", "sd"))
                                            ->size("medium")
                                            ->args([
                                                "class" => "mg-t-20 mg-b-20",
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.header.menu.primary.template.state",
                                                    "value"   => "desktop",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            
                                            Row::make(["class" => "input__row"])->children([
                                                Template::make("style.header.mobile.template", 1)->options([
                                                    [
                                                        "value"     => 1,
                                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/header_mobile_1.svg',
                                                    ],
                                                    [
                                                        "value"     => 2,
                                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/header_mobile_2.svg',
                                                    ],
                                                    [
                                                        "value"     => 3,
                                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/header_mobile_3.svg',
                                                    ],
                                                    [
                                                        "value"     => 4,
                                                        "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/header_mobile_4.svg',
                                                    ]
                                                ])
                                                ->label(__("Header template", "sd"))
                                                ->size("medium")
                                                ->args([
                                                    "class" => "mg-b-20",
                                                ])
                                            ])->args([
                                                "class" => "mg-t-20 mg-b-20",
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.header.menu.primary.template.state",
                                                    "value"   => "mobile",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.header.menu.primary.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.header.menu.primary.border")
                                                ->label(__("Border color", "sd")),
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Input::make("style.header.menu.primary.height")
                                                ->label(__("Menu height", "sd"))
                                                ->type("number"),
                                                Select::make("style.header.menu.primary.align")->options([
                                                    [
                                                        "title" => __("Center", "sd"),
                                                        "value" => "center"
                                                    ],
                                                    [
                                                        "title" => __("Right", "sd"),
                                                        "value" => "flex-start"
                                                    ],
                                                    [
                                                        "title" => __("left", "sd"),
                                                        "value" => "flex-end"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Menu align", "sd"))
                                                ->nullable()
                                            ]), 
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Select::make("style.header.menu.primary.font.family")->options($this->form->fonts)
                                                ->searchable()
                                                ->titleKey("title")
                                                ->valueKey("name")
                                                ->label(__("Font family", "sd"))
                                                ->nullable(),
                                                Input::make("style.header.menu.primary.font.size")
                                                ->label(__("Font size", "sd"))
                                                ->type("number"),
                                            ]),   
                                            Row::make(["class" => "pd-5"])->children([
                                                Radio::make("style.header.menu.primary.state", "default")->options([
                                                    ["name" => __("Default state", "sd"), "value" => "default"],
                                                    ["name" => __("Hover state", "sd"), "value" => "hover"],
                                                    ["name" => __("Active state", "sd"), "value" => "active"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-8 mg-auto large"
                                                ])
                                                ->label(__("Menu item state", "sd")),
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.header.menu.primary.default.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.header.menu.primary.default.color")
                                                ->label(__("Text color", "sd")),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.header.menu.primary.state",
                                                    "value"   => "default",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.header.menu.primary.hover.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.header.menu.primary.hover.color")
                                                ->label(__("Text color", "sd")),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.header.menu.primary.state",
                                                    "value"   => "hover",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.header.menu.primary.active.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.header.menu.primary.active.color")
                                                ->label(__("Text color", "sd")),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.header.menu.primary.state",
                                                    "value"   => "active",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Accordion::make([
                                                "title" => __("Icons style", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Radio::make("style.header.menu.primary.icon.state", "desktop")->options([
                                                    ["icon" => "icon-laptop", "value" => "desktop"],
                                                    ["icon" => "icon-mobile", "value" => "mobile"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-6 mg-auto mg-b-10 medium"
                                                ])
                                                ->label(__("Style based on device", "sd")),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.header.menu.primary.icon.desktop.background")
                                                        ->label(__("Background color", "sd")),
                                                        Color::make("style.header.menu.primary.icon.desktop.color")
                                                        ->label(__("Icon color", "sd"))
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.header.menu.primary.icon.desktop.size")
                                                        ->label(__("Icon size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.header.menu.primary.icon.desktop.form")->options([
                                                            [
                                                                "name" => __("Square", "sd"),
                                                                "value"=> "square",
                                                            ],
                                                            [
                                                                "name" => __("Circle", "sd"),
                                                                "value"=> "circle",
                                                            ]
                                                        ])
                                                        ->titleKey("name")
                                                        ->valueKey("value")
                                                        ->label(__("Background form", "sd"))
                                                        ->nullable()
                                                        ->args([
                                                            "depondsOn" =>  [
                                                                "prop"    => "item.style.header.menu.primary.icon.desktop.background",
                                                                "value"   => "",
                                                                "comparator"=> "notEmpty"
                                                            ]
                                                        ])
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.header.menu.primary.icon.desktop.width")
                                                        ->label(__("Icon width", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.header.menu.primary.icon.desktop.height")
                                                        ->label(__("Icon Height", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.header.menu.primary.icon.desktop.border")
                                                        ->label(__("Border color", "sd"))
                                                    ])  
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.header.menu.primary.icon.state",
                                                        "value"   => "desktop",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.header.menu.primary.icon.mobile.background")
                                                        ->label(__("Background color", "sd")),
                                                        Color::make("style.header.menu.primary.icon.mobile.color")
                                                        ->label(__("Icon color", "sd"))
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.header.menu.primary.icon.mobile.size")
                                                        ->label(__("Icon size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.header.menu.primary.icon.mobile.form")->options([
                                                            [
                                                                "name" => __("Square", "sd"),
                                                                "value"=> "square",
                                                            ],
                                                            [
                                                                "name" => __("Circle", "sd"),
                                                                "value"=> "circle",
                                                            ]
                                                        ])
                                                        ->titleKey("name")
                                                        ->valueKey("value")
                                                        ->label(__("Background form", "sd"))
                                                        ->nullable()
                                                        ->args([
                                                            "depondsOn" =>  [
                                                                "prop"    => "item.style.header.menu.primary.icon.mobile.background",
                                                                "value"   => "",
                                                                "comparator"=> "notEmpty"
                                                            ]
                                                        ]),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.header.menu.primary.icon.mobile.width", 30)
                                                        ->label(__("Icon width", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.header.menu.primary.icon.mobile.height", 30)
                                                        ->label(__("Icon Height", "sd"))
                                                        ->type("number"),
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.header.menu.primary.icon.state",
                                                        "value"   => "mobile",
                                                        "comparator"=> "=="
                                                    ]
                                                ])
                                            ]),
                                        ]),
                                        Accordion::make([
                                            "title" => __("Submenu style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Select::make("style.header.menu.secondary.indicator", false)
                                                ->label(__("Submenu triangle indicator", "sd"))
                                                ->boolean()
                                                ->nullable(),
                                                Color::make("style.header.menu.secondary.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.header.menu.secondary.border")
                                                ->label(__("Border color", "sd"))
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Select::make("style.header.menu.secondary.font.family")->options($this->form->fonts)
                                                ->searchable()
                                                ->titleKey("title")
                                                ->valueKey("name")
                                                ->label(__("Font family", "sd"))
                                                ->nullable(),
                                                Input::make("style.header.menu.secondary.font.size")
                                                ->label(__("Font size", "sd"))
                                                ->type("number"),
                                            ]),
                                            Row::make(["class" => "pd-5"])->children([
                                                Radio::make("style.header.menu.secondary.state", "default")->options([
                                                    ["name" => __("Default state", "sd"), "value" => "default"],
                                                    ["name" => __("Hover state", "sd"), "value" => "hover"],
                                                    ["name" => __("Active state", "sd"), "value" => "active"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-8 mg-auto large"
                                                ])
                                                ->label(__("Menu item state", "sd"))
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.header.menu.secondary.default.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.header.menu.secondary.default.color")
                                                ->label(__("Text color", "sd")),
                                                Color::make("style.header.menu.secondary.default.border")
                                                ->label(__("Border color", "sd")),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.header.menu.secondary.state",
                                                    "value"   => "default",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.header.menu.secondary.hover.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.header.menu.secondary.hover.color")
                                                ->label(__("Text color", "sd")),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.header.menu.secondary.state",
                                                    "value"   => "hover",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.header.menu.secondary.active.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.header.menu.secondary.active.color")
                                                ->label(__("Text color", "sd")),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.header.menu.secondary.state",
                                                    "value"   => "active",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Accordion::make([
                                                "title" => __("Icons style", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Radio::make("style.header.menu.secondary.icon.state", "desktop")->options([
                                                    ["icon" => "icon-laptop", "value" => "desktop"],
                                                    ["icon" => "icon-mobile", "value" => "mobile"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-6 mg-auto mg-b-10 medium"
                                                ])
                                                ->label(__("Style based on device", "sd")),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.header.menu.secondary.icon.desktop.background")
                                                        ->label(__("Background color", "sd")),
                                                        Color::make("style.header.menu.secondary.icon.desktop.color")
                                                        ->label(__("Icon color", "sd"))
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.header.menu.secondary.icon.desktop.size")
                                                        ->label(__("Icon size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.header.menu.secondary.icon.desktop.form")->options([
                                                            [
                                                                "name" => __("Square", "sd"),
                                                                "value"=> "square",
                                                            ],
                                                            [
                                                                "name" => __("Circle", "sd"),
                                                                "value"=> "circle",
                                                            ]
                                                        ])
                                                        ->titleKey("name")
                                                        ->valueKey("value")
                                                        ->label(__("Background form", "sd"))
                                                        ->nullable()
                                                        ->args([
                                                            "depondsOn" =>  [
                                                                "prop"    => "item.style.header.menu.secondary.icon.desktop.background",
                                                                "value"   => "",
                                                                "comparator"=> "notEmpty"
                                                            ]
                                                        ])
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.header.menu.secondary.icon.desktop.width", 30)
                                                        ->label(__("Icon width", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.header.menu.secondary.icon.desktop.height", 30)
                                                        ->label(__("Icon Height", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.header.menu.secondary.icon.desktop.border")
                                                        ->label(__("Border color", "sd"))
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.header.menu.secondary.icon.state",
                                                        "value"   => "desktop",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.header.menu.secondary.icon.mobile.background")
                                                        ->label(__("Background color", "sd")),
                                                        Color::make("style.header.menu.secondary.icon.mobile.color")
                                                        ->label(__("Icon color", "sd"))
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.header.menu.secondary.icon.mobile.size")
                                                        ->label(__("Icon size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.header.menu.secondary.icon.mobile.form")->options([
                                                            [
                                                                "name" => __("Square", "sd"),
                                                                "value"=> "square",
                                                            ],
                                                            [
                                                                "name" => __("Circle", "sd"),
                                                                "value"=> "circle",
                                                            ]
                                                        ])
                                                        ->titleKey("name")
                                                        ->valueKey("value")
                                                        ->label(__("Background form", "sd"))
                                                        ->nullable()
                                                        ->args([
                                                            "depondsOn" =>  [
                                                                "prop"    => "item.style.header.menu.secondary.icon.mobile.background",
                                                                "value"   => "",
                                                                "comparator"=> "notEmpty"
                                                            ]
                                                        ]),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.header.menu.secondary.icon.mobile.width", 30)
                                                        ->label(__("Icon width", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.header.menu.secondary.icon.mobile.height", 30)
                                                        ->label(__("Icon Height", "sd"))
                                                        ->type("number"),
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.header.menu.secondary.icon.state",
                                                        "value"   => "mobile",
                                                        "comparator"=> "=="
                                                    ]
                                                ])
                                            ]),
                                        ]),
                                        Accordion::make([
                                            "title" => __("Social icons style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "pd-5"])->children([
                                                Radio::make("style.social.state", "default")->options([
                                                    ["name" => __("Default state", "sd"), "value" => "default"],
                                                    ["name" => __("Hover state", "sd"), "value" => "hover"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-8 mg-auto large"
                                                ])
                                                ->label(__("Icon state", "sd")),
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.header.social.default.color")
                                                ->label(__("Text color", "sd")),
                                                Input::make("style.header.social.default.size")
                                                ->label(__("Icon size (in pixels)", "sd"))
                                                ->type("number")
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.social.state",
                                                    "value"   => "default",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.header.social.hover.color")
                                                ->label(__("Text color", "sd")),
                                                Input::make("style.header.social.hover.size")
                                                ->label(__("Icon size (in pixels)", "sd"))
                                                ->type("number")
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.social.state",
                                                    "value"   => "hover",
                                                    "comparator"=> "=="
                                                ]
                                            ])
                                        ]),
                                        Accordion::make([
                                            "title" => __("Search bar style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Radio::make("style.search.icon.device", "desktop")->options([
                                                ["icon" => "icon-laptop", "value" => "desktop"],
                                                ["icon" => "icon-mobile", "value" => "mobile"]
                                            ])
                                            ->args([
                                                "class" => "f-col-6 mg-auto mg-b-10 medium"
                                            ])
                                            ->label(__("Style based on device", "sd")),
                                            Row::make(["class" => "pd-5"])->children([
                                                Row::make(["class" => "pd-5"])->children([
                                                    Radio::make("style.search.icon.desktop.state", "default")->options([
                                                        ["name" => __("Default state", "sd"), "value" => "default"],
                                                        ["name" => __("Focus state", "sd"), "value" => "focus"]
                                                    ])
                                                    ->args([
                                                        "class" => "f-col-8 mg-auto large"
                                                    ])
                                                    ->label(__("Input state", "sd")),
                                                ]),
                                                Row::make(["class" => "pd-5"])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Icon::make("style.search.icon.desktop.default.code", "search")
                                                        ->label(__("Search icon", "sd")),
                                                        Input::make("style.search.icon.desktop.default.size")
                                                        ->label(__("Icon size (in pixels)", "sd"))
                                                        ->type("number")
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.search.icon.desktop.default.background")
                                                        ->label(__("Icon background", "sd")),
                                                        Color::make("style.search.icon.desktop.default.color")
                                                        ->label(__("Icon color", "sd"))
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.search.input.desktop.default.background")
                                                        ->label(__("Input background", "sd")),
                                                        Color::make("style.search.input.desktop.default.color")
                                                        ->label(__("Input color", "sd")),
                                                        Input::make("style.search.input.desktop.default.size")
                                                        ->label(__("Input font size", "sd"))
                                                        ->type("number")
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.search.icon.desktop.state",
                                                        "value"   => "default",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make(["class" => "pd-5"])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Icon::make("style.search.icon.desktop.focus.code")
                                                        ->label(__("Search icon", "sd")),
                                                        Color::make("style.search.icon.desktop.focus.background")
                                                        ->label(__("Icon background", "sd")),
                                                        Color::make("style.search.icon.desktop.focus.color")
                                                        ->label(__("Icon color", "sd"))
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.search.input.desktop.focus.background")
                                                        ->label(__("Input background", "sd")),
                                                        Color::make("style.search.input.desktop.focus.color")
                                                        ->label(__("Input color", "sd"))
                                                        ->type("number")
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.search.icon.desktop.state",
                                                        "value"   => "focus",
                                                        "comparator"=> "=="
                                                    ]
                                                ])
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.search.icon.device",
                                                    "value"   => "desktop",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "pd-5"])->children([
                                                Row::make(["class" => "pd-5"])->children([
                                                    Radio::make("style.search.icon.mobile.state", "default")->options([
                                                        ["name" => __("Default state", "sd"), "value" => "default"],
                                                        ["name" => __("Focus state", "sd"), "value" => "focus"]
                                                    ])
                                                    ->args([
                                                        "class" => "f-col-8 mg-auto large"
                                                    ])
                                                    ->label(__("Input state", "sd")),
                                                ]),
                                                Row::make(["class" => "pd-5"])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.search.icon.mobile.default.background")
                                                        ->label(__("Icon background", "sd")),
                                                        Color::make("style.search.icon.mobile.default.color")
                                                        ->label(__("Icon color", "sd")),
                                                        Input::make("style.search.icon.mobile.default.size")
                                                        ->label(__("Icon size (in pixels)", "sd"))
                                                        ->type("number")
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.search.input.mobile.default.background")
                                                        ->label(__("Input background", "sd")),
                                                        Color::make("style.search.input.mobile.default.color")
                                                        ->label(__("Input color", "sd")),
                                                        Input::make("style.search.input.mobile.default.size")
                                                        ->label(__("Input font size", "sd"))
                                                        ->type("number")
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.search.icon.mobile.state",
                                                        "value"   => "default",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make(["class" => "pd-5"])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.search.icon.mobile.focus.background")
                                                        ->label(__("Icon background", "sd")),
                                                        Color::make("style.search.icon.mobile.focus.color")
                                                        ->label(__("Icon color", "sd"))
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.search.input.mobile.focus.background")
                                                        ->label(__("Input background", "sd")),
                                                        Color::make("style.search.input.mobile.focus.color")
                                                        ->label(__("Input color", "sd"))
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.search.icon.mobile.state",
                                                        "value"   => "focus",
                                                        "comparator"=> "=="
                                                    ]
                                                ])
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.search.icon.device",
                                                    "value"   => "mobile",
                                                    "comparator"=> "=="
                                                ]
                                            ])
                                        ]),
                                        Accordion::make([
                                            "title" => __("Blocks title style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row mg-b-10"])->children([
                                                Color::make("style.post.blocks.title.color")
                                                ->label(__("Title color", "sd"))
                                            ]),
                                            Row::make(["class" => "input__row mg-b-10"])->children([
                                                Select::make("style.post.blocks.title.font")->options($this->form->fonts)
                                                ->searchable()
                                                ->titleKey("title")
                                                ->valueKey("name")
                                                ->label(__("Font family", "sd"))
                                                ->nullable(),
                                                Input::make("style.post.blocks.title.size")
                                                ->type("number")
                                                ->label(__("Font size (in pixels)", "sd")),
                                                Input::make("style.post.blocks.title.height")
                                                ->type("number")
                                                ->label(__("Line height (in pixels)", "sd"))
                                            ]),
                                        ])
                                    ]),
                                    Accordion::make([
                                        "title" => __("App page style", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Accordion::make([
                                            "title" => __("Breadcrumbs style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Select::make("style.software.breadcrumbs.font.family")->options($this->form->fonts)
                                                ->searchable()
                                                ->titleKey("title")
                                                ->valueKey("name")
                                                ->label(__("Font family", "sd"))
                                                ->nullable(),
                                                Input::make("style.software.breadcrumbs.font.size", 16)
                                                ->label(__("Font size (in pixels)", "sd"))
                                                ->type("number"),
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.software.breadcrumbs.background")
                                                ->label(__("Background color", "sd")),
                                                Color::make("style.software.breadcrumbs.color")
                                                ->label(__("Links color", "sd")),
                                                Color::make("style.software.breadcrumbs.current")
                                                ->label(__("Color of the current link", "sd"))
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.software.breadcrumbs.separator.color")
                                                ->label(__("Separator color", "sd")),
                                                Input::make("style.software.breadcrumbs.separator.padding")
                                                ->label(__("Separator space (in pixels)", "sd"))
                                                ->type("number")
                                            ])
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.breadcrumbs.software.enabled",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Accordion::make([
                                            "title" => __("App header style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Accordion::make([
                                                "title" => __("App title", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Row::make(["class" => "input__row"])->children([
                                                    Select::make("style.software.title.font.family")->options($this->form->fonts)
                                                    ->searchable()
                                                    ->titleKey("title")
                                                    ->valueKey("name")
                                                    ->label(__("Font family", "sd"))
                                                    ->nullable(),
                                                    Color::make("style.software.title.color")
                                                    ->label(__("Title color", "sd"))
                                                ]),
                                                Radio::make("style.software.title.style.device", "desktop")->options([
                                                    ["icon" => "icon-laptop", "value" => "desktop"],
                                                    ["icon" => "icon-mobile", "value" => "mobile"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-6 mg-auto mg-t-20 mg-b-10 medium"
                                                ])
                                                ->label(__("Style based on device", "sd")),
                                                Row::make(["class" => "mg-t-10"])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.software.desktop.title.font.size")
                                                        ->label(__("Font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.desktop.title.height")
                                                        ->label(__("Line height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.software.desktop.title.align")->options([
                                                            [
                                                                "title" => __("Center", "sd"),
                                                                "value" => "center"
                                                            ],
                                                            [
                                                                "title" => __("Right", "sd"),
                                                                "value" => "right"
                                                            ],
                                                            [
                                                                "title" => __("left", "sd"),
                                                                "value" => "left"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->label(__("App title align", "sd"))
                                                        ->nullable()
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.software.title.style.device",
                                                        "value"   => "desktop",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make(["class" => "mg-t-10"])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.software.mobile.title.font.size")
                                                        ->label(__("Font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.mobile.title.height")
                                                        ->label(__("Line height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.software.mobile.title.align")->options([
                                                            [
                                                                "title" => __("Center", "sd"),
                                                                "value" => "center"
                                                            ],
                                                            [
                                                                "title" => __("Right", "sd"),
                                                                "value" => "right"
                                                            ],
                                                            [
                                                                "title" => __("left", "sd"),
                                                                "value" => "left"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->label(__("App title align", "sd"))
                                                        ->nullable()
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.software.title.style.device",
                                                        "value"   => "mobile",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                            ]),
                                            Accordion::make([
                                                "title" => __("App meta", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Row::make(["class" => "input__row"])->children([
                                                    Select::make("style.software.meta.font.family")->options($this->form->fonts)
                                                    ->searchable()
                                                    ->titleKey("title")
                                                    ->valueKey("name")
                                                    ->label(__("Font family", "sd"))
                                                    ->nullable()
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("style.software.meta.color", "#69737F")
                                                    ->label(__("Meta color", "sd")),
                                                    Color::make("style.software.meta.links.color")
                                                    ->label(__("Meta links color", "sd")),
                                                    Color::make("style.software.meta.icon.color")
                                                    ->label(__("Meta icon color", "sd"))
                                                ]),
                                                Radio::make("style.software.meta.style.device", "desktop")->options([
                                                    ["icon" => "icon-laptop", "value" => "desktop"],
                                                    ["icon" => "icon-mobile", "value" => "mobile"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-6 mg-auto mg-t-20 medium"
                                                ])
                                                ->label(__("Style based on device", "sd")),
                                                Row::make(["class" => "mg-t-10"])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.software.desktop.meta.font.size")
                                                        ->label(__("Font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.desktop.meta.height")
                                                        ->label(__("Line height (in pixels)", "sd"))
                                                        ->type("number")
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.software.desktop.meta.icon.size")
                                                        ->label(__("Icon size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.software.desktop.meta.align")->options([
                                                            [
                                                                "title" => __("Center", "sd"),
                                                                "value" => "center"
                                                            ],
                                                            [
                                                                "title" => __("Right", "sd"),
                                                                "value" => "right"
                                                            ],
                                                            [
                                                                "title" => __("left", "sd"),
                                                                "value" => "left"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->label(__("App meta align", "sd"))
                                                        ->nullable()
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.software.meta.style.device",
                                                        "value"   => "desktop",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make(["class" => "mg-t-10"])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.software.mobile.meta.font.size")
                                                        ->label(__("Font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.mobile.meta.height")
                                                        ->label(__("Line height (in pixels)", "sd"))
                                                        ->type("number")
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.software.mobile.meta.icon.size")
                                                        ->label(__("Meta icon size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.software.mobile.meta.align")->options([
                                                            [
                                                                "title" => __("Center", "sd"),
                                                                "value" => "center"
                                                            ],
                                                            [
                                                                "title" => __("Right", "sd"),
                                                                "value" => "right"
                                                            ],
                                                            [
                                                                "title" => __("left", "sd"),
                                                                "value" => "left"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->label(__("App meta align", "sd"))
                                                        ->nullable()
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.software.meta.style.device",
                                                        "value"   => "mobile",
                                                        "comparator"=> "=="
                                                    ]
                                                ])
                                            ]),
                                        ]),
                                        Accordion::make([
                                            "title" => __("Content style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row"])->children([
                                                Select::make("style.software.content.background.type", "color")->options([
                                                    [
                                                        "title" => __("Image", "sd"),
                                                        "value" => "image"
                                                    ],
                                                    [
                                                        "title" => __("Color", "sd"),
                                                        "value" => "color"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Background type", "sd")),
                                                Color::make("style.software.content.background.color")
                                                ->label(__("Background color", "sd"))
                                                ->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.software.content.background.type",
                                                        "value"   => "color",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                            ]),
                                            Image::make("style.software.content.image")
                                            ->label(__("Image", "sd"))
                                            ->event("addBackgroundImage")
                                            ->args([
                                                "withLabel" => true,
                                                "class" => "pd-t-b-5",
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.software.content.background.type",
                                                    "value"   => "image",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make([])->children([
                                                Row::make(["class" => "input__row"])->children([
                                                    Select::make("style.software.content.background.repeat", "no-repeat")->options([
                                                        [
                                                            "title" => __("Dont repeat", "sd"),
                                                            "value" => "no-repeat"
                                                        ],
                                                        [
                                                            "title" => __("Repeat", "sd"),
                                                            "value" => "repeat"
                                                        ],
                                                        [
                                                            "title" => __("Repeat vertically", "sd"),
                                                            "value" => "repeat-x"
                                                        ],
                                                        [
                                                            "title" => __("Repeat horizontally", "sd"),
                                                            "value" => "repeat-y"
                                                        ],
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("Repeat", "sd"))
                                                    ->nullable(),
                                                    Select::make("style.software.content.background.size", "cover")->options([
                                                        [
                                                            "title" => __("Cover", "sd"),
                                                            "value" => "cover"
                                                        ],
                                                        [
                                                            "title" => __("Auto", "sd"),
                                                            "value" => "auto"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("Size", "sd"))
                                                    ->nullable(),
                                                    Select::make("style.software.content.background.attachment", "scroll")->options([
                                                        [
                                                            "title" => __("Scroll", "sd"),
                                                            "value" => "scroll"
                                                        ],
                                                        [
                                                            "title" => __("Fixed", "sd"),
                                                            "value" => "fixed"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("Attachment", "sd"))
                                                    ->nullable()
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Select::make("style.software.content.background.xpos", "center")->options([
                                                        [
                                                            "title" => __("Center", "sd"),
                                                            "value" => "center"
                                                        ],
                                                        [
                                                            "title" => __("Right", "sd"),
                                                            "value" => "right"
                                                        ],
                                                        [
                                                            "title" => __("Left", "sd"),
                                                            "value" => "left"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("X position", "sd"))
                                                    ->nullable(),
                                                    Select::make("style.software.content.background.ypos", "center")->options([
                                                        [
                                                            "title" => __("Center", "sd"),
                                                            "value" => "center"
                                                        ],
                                                        [
                                                            "title" => __("Top", "sd"),
                                                            "value" => "top"
                                                        ],
                                                        [
                                                            "title" => __("Bottom", "sd"),
                                                            "value" => "bottom"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("Y position", "sd"))
                                                    ->nullable()
                                                ])
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.software.content.background.type",
                                                    "value"   => "image",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Accordion::make([
                                                "title" => __("Typography", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Row::make(["class" => "input__row"])->children([
                                                    Select::make("style.software.content.font.family")->options($this->form->fonts)
                                                    ->searchable()
                                                    ->titleKey("title")
                                                    ->valueKey("name")
                                                    ->label(__("Content Font", "sd"))
                                                    ->nullable()
                                                ]),
                                                Radio::make("style.software.content.device", "desktop")->options([
                                                    ["icon" => "icon-laptop", "value" => "desktop"],
                                                    ["icon" => "icon-mobile", "value" => "mobile"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-6 mg-auto mg-b-20 mg-t-20 medium"
                                                ])
                                                ->label(__("Style based on device", "sd")),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.software.content.desktop.font.size")
                                                        ->label(__("Content Font size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.content.desktop.font.height")
                                                        ->label(__("Line height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.content.desktop.margin")
                                                        ->label(__("Paragraph margin (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row mg-b-15"])->children([
                                                        Color::make("style.software.content.desktop.text.color")
                                                        ->label(__("Text color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Select::make("style.software.content.desktop.heading.font.family")->options($this->form->fonts)
                                                        ->searchable()
                                                        ->titleKey("title")
                                                        ->valueKey("name")
                                                        ->label(__("Heading Font", "sd"))
                                                        ->nullable(),
                                                        Input::make("style.software.content.desktop.heading.height")
                                                        ->label(__("Heading height (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.software.content.desktop.heading.h1.size")
                                                        ->label(__("Heading 1 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.content.desktop.heading.h2.size")
                                                        ->label(__("Heading 2 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.content.desktop.heading.h3.size")
                                                        ->label(__("Heading 3 size", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.software.content.desktop.heading.h4.size")
                                                        ->label(__("Heading 4 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.content.desktop.heading.h5.size")
                                                        ->label(__("Heading 5 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.content.desktop.heading.h6.size")
                                                        ->label(__("Heading 6 size", "sd"))
                                                        ->type("number")
                                                    ]),
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.software.content.device",
                                                        "value"   => "desktop",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.software.content.mobile.font.size")
                                                        ->label(__("Content Font size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.content.mobile.font.height")
                                                        ->label(__("Line height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.content.mobile.margin")
                                                        ->label(__("Paragraph margin (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row mg-b-15"])->children([
                                                        Color::make("style.software.content.mobile.text.color")
                                                        ->label(__("Text color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.software.content.mobile.heading.height")
                                                        ->label(__("Heading height (in pixels)", "sd"))
                                                        ->type("number")
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.software.content.mobile.heading.h1.size")
                                                        ->label(__("Heading 1 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.content.mobile.heading.h2.size")
                                                        ->label(__("Heading 2 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.content.mobile.heading.h3.size")
                                                        ->label(__("Heading 3 size", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.software.content.mobile.heading.h4.size")
                                                        ->label(__("Heading 4 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.content.mobile.heading.h5.size")
                                                        ->label(__("Heading 5 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.software.content.mobile.heading.h6.size")
                                                        ->label(__("Heading 6 size", "sd"))
                                                        ->type("number")
                                                    ]),
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.software.content.device",
                                                        "value"   => "mobile",
                                                        "comparator"=> "=="
                                                    ]
                                                ])
                                            ]),
                                            Accordion::make([
                                                "title" => __("Links style", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Row::make(["class" => "pd-5"])->children([
                                                    Radio::make("style.software.content.links.state", "default")->options([
                                                        ["name" => __("Default state", "sd"), "value" => "default"],
                                                        ["name" => __("Hover state", "sd"), "value" => "hover"]
                                                    ])
                                                    ->args([
                                                        "class" => "f-col-8 mg-auto large"
                                                    ])
                                                    ->label(__("Content links state", "sd")),
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("style.software.content.links.default.color")
                                                    ->label(__("Text color", "sd")),
                                                    Select::make("style.software.content.links.default.decoration")
                                                    ->options([
                                                        [
                                                            "title" => __("Nothing", "sd"),
                                                            "value" => "none",
                                                        ],
                                                        [
                                                            "title" => __("Overline", "sd"),
                                                            "value" => "overline",
                                                        ],
                                                        [
                                                            "title" => __("Underline", "sd"),
                                                            "value" => "underline",
                                                        ],
                                                        [
                                                            "title" => __("Line through", "sd"),
                                                            "value" => "line-through",
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->nullable()
                                                    ->label(__("Decoration", "sd")),
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.software.content.links.state",
                                                        "value"   => "default",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("style.software.content.links.hover.color")
                                                    ->label(__("Text color", "sd")),
                                                    Select::make("style.software.content.links.hover.decoration")
                                                    ->options([
                                                        [
                                                            "title" => __("Nothing", "sd"),
                                                            "value" => "none",
                                                        ],
                                                        [
                                                            "title" => __("Overline", "sd"),
                                                            "value" => "overline",
                                                        ],
                                                        [
                                                            "title" => __("Underline", "sd"),
                                                            "value" => "underline",
                                                        ],
                                                        [
                                                            "title" => __("Line through", "sd"),
                                                            "value" => "line-through",
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->nullable()
                                                    ->label(__("Decoration", "sd")),
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.software.content.links.state",
                                                        "value"   => "hover",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                            ])
                                        ]),
                                        Accordion::make([
                                            "title" => __("License ribbon style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "pd-5"])->children([
                                                Radio::make("style.ribbon.state", "free")->options([
                                                    ["name" => __("Free", "sd"), "value" => "free"],
                                                    ["name" => __("Trial", "sd"), "value" => "trial"],
                                                    ["name" => __("Paid", "sd"), "value" => "paid"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-8 mg-auto large"
                                                ])
                                                ->label(__("License type", "sd")),
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.ribbon.free.background", null)
                                                ->label(__("Background", "sd")),
                                                Color::make("style.ribbon.free.color", null)
                                                ->label(__("Text color", "sd")),
                                                Color::make("style.ribbon.free.shadow", null)
                                                ->label(__("Shadow color", "sd"))
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.ribbon.state",
                                                    "value"   => "free",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.ribbon.trial.background", null)
                                                ->label(__("Background", "sd")),
                                                Color::make("style.ribbon.trial.color", null)
                                                ->label(__("Text color", "sd")),
                                                Color::make("style.ribbon.trial.shadow", null)
                                                ->label(__("Shadow color", "sd"))
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.ribbon.state",
                                                    "value"   => "trial",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.ribbon.paid.background", null)
                                                ->label(__("Background", "sd")),
                                                Color::make("style.ribbon.paid.color", null)
                                                ->label(__("Text color", "sd")),
                                                Color::make("style.ribbon.paid.shadow", null)
                                                ->label(__("Shadow color", "sd"))
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.ribbon.state",
                                                    "value"   => "paid",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.software_meta.desktop.elements",
                                                "value"   => "ribbon",
                                                "comparator"=> "contains"
                                            ]
                                        ]),
                                        Accordion::make([
                                            "title" => __("Rating style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.rating.star.empty", null)
                                                ->label(__("Empty star color", "sd")),
                                                Color::make("style.rating.star.full", null)
                                                ->label(__("Filled star color", "sd"))
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.rating.score.background", null)
                                                ->label(__("Rating score background", "sd")),
                                                Color::make("style.rating.score.color", null)
                                                ->label(__("Rating score color", "sd")),
                                                Input::make("style.rating.score.size", 12)
                                                ->label(__("Font size (in pixels)", "sd"))
                                                ->type("number"),
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Icon::make("style.rating.submitted", "spin2")
                                                ->label(__("Icon when rating is submitted", "sd"))
                                            ])
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.rating.enabled",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Accordion::make([
                                            "title" => __("Software metabox", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row mg-b-10"])->children([
                                                Color::make("style.spec.background")
                                                ->label(__("Spec background", "sd")),
                                                Color::make("style.spec.border.color")
                                                ->label(__("Spec border color", "sd"))
                                            ]),
                                            Row::make(["class" => "input__row mg-b-10"])->children([
                                                Select::make("style.spec.border.edge", "normal")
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
                                                ->label(__("Spec edges", "sd")),
                                                Select::make("style.spec.width", "25%")
                                                ->options([
                                                    [
                                                        "name"  => __("Full width", "sd"),
                                                        "value" => "100%",
                                                    ],
                                                    [
                                                        "name"  => __("Half width", "sd"),
                                                        "value" => "50%",
                                                    ],
                                                    [
                                                        "name"  => __("Third width", "sd"),
                                                        "value" => "33.33333333%",
                                                    ],
                                                    [
                                                        "name"  => __("Quarter width", "sd"),
                                                        "value" => "25%",
                                                    ],
                                                ])
                                                ->nullable()
                                                ->label(__("Spec width", "sd"))
                                            ]),
                                            Accordion::make([
                                                "title" => __("Spec title", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Row::make(["class" => "input__row mg-b-10"])->children([
                                                    Color::make("style.spec.title.color")
                                                    ->label(__("Spec title color", "sd")),
                                                    Color::make("style.spec.title.background")
                                                    ->label(__("Spec title background", "sd")),
                                                    Input::make("style.spec.title.width")
                                                    ->type("number")
                                                    ->label(__("Minimum width (in pixels)", "sd"))
                                                ]),
                                                Row::make(["class" => "input__row mg-b-10"])->children([
                                                    Select::make("style.spec.title.font")->options($this->form->fonts)
                                                    ->searchable()
                                                    ->titleKey("title")
                                                    ->valueKey("name")
                                                    ->label(__("Font family", "sd"))
                                                    ->nullable(),
                                                    Input::make("style.spec.title.size")
                                                    ->type("number")
                                                    ->label(__("Font size (in pixels)", "sd")),
                                                    Input::make("style.spec.title.height")
                                                    ->type("number")
                                                    ->label(__("Line height (in pixels)", "sd"))
                                                ]),
                                            ]),
                                            Accordion::make([
                                                "title" => __("Spec value", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Row::make(["class" => "input__row mg-b-10"])->children([
                                                    Color::make("style.spec.value.color")
                                                    ->label(__("Spec value color", "sd")),
                                                    Color::make("style.spec.value.background")
                                                    ->label(__("Spec value background", "sd"))
                                                ]),
                                                Row::make(["class" => "input__row mg-b-10"])->children([
                                                    Select::make("style.spec.value.font")->options($this->form->fonts)
                                                    ->searchable()
                                                    ->titleKey("title")
                                                    ->valueKey("name")
                                                    ->label(__("Font family", "sd"))
                                                    ->nullable(),
                                                    Input::make("style.spec.value.size")
                                                    ->type("number")
                                                    ->label(__("Font size (in pixels)", "sd")),
                                                    Input::make("style.spec.value.height")
                                                    ->type("number")
                                                    ->label(__("Line height (in pixels)", "sd"))
                                                ]),
                                            ]),
                                            Accordion::make([
                                                "title" => __("Spec icon", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Row::make(["class" => "input__row mg-b-10"])->children([
                                                    Color::make("style.spec.icon.color")
                                                    ->label(__("Icon color", "sd")),
                                                    Input::make("style.spec.icon.size")
                                                    ->type("number")
                                                    ->label(__("Icon size", "sd"))
                                                ]),
                                            ])
                                        ]),
                                        Accordion::make([
                                            "title" => __("Blocks title style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row mg-b-10"])->children([
                                                Color::make("style.software.blocks.title.color")
                                                ->label(__("Title color", "sd"))
                                            ]),
                                            Row::make(["class" => "input__row mg-b-10"])->children([
                                                Select::make("style.software.blocks.title.font")->options($this->form->fonts)
                                                ->searchable()
                                                ->titleKey("title")
                                                ->valueKey("name")
                                                ->label(__("Font family", "sd"))
                                                ->nullable(),
                                                Input::make("style.software.blocks.title.size")
                                                ->type("number")
                                                ->label(__("Font size (in pixels)", "sd")),
                                                Input::make("style.software.blocks.title.height")
                                                ->type("number")
                                                ->label(__("Line height (in pixels)", "sd"))
                                            ]),
                                        ])
                                    ]),
                                    Accordion::make([
                                        "title" => __("Post page style", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Accordion::make([
                                            "title" => __("Breadcrumbs style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Select::make("style.post.breadcrumbs.font.family")->options($this->form->fonts)
                                                ->searchable()
                                                ->titleKey("title")
                                                ->valueKey("name")
                                                ->label(__("Font family", "sd"))
                                                ->nullable(),
                                                Input::make("style.post.breadcrumbs.font.size")
                                                ->label(__("Font size (in pixels)", "sd"))
                                                ->type("number"),
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.post.breadcrumbs.background")
                                                ->label(__("Background color", "sd")),
                                                Color::make("style.post.breadcrumbs.color")
                                                ->label(__("Links color", "sd")),
                                                Color::make("style.post.breadcrumbs.current")
                                                ->label(__("Color of the current link", "sd"))
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.post.breadcrumbs.separator.color")
                                                ->label(__("Separator color", "sd")),
                                                Input::make("style.post.breadcrumbs.separator.padding")
                                                ->label(__("Separator space (in pixels)", "sd"))
                                                ->type("number")
                                            ])
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.breadcrumbs.post.enabled",
                                                "value"   => true,
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Accordion::make([
                                            "title" => __("Post header style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Accordion::make([
                                                "title" => __("Post title", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Row::make(["class" => "input__row"])->children([
                                                    Select::make("style.post.title.font.family")->options($this->form->fonts)
                                                    ->searchable()
                                                    ->titleKey("title")
                                                    ->valueKey("name")
                                                    ->label(__("Font family", "sd"))
                                                    ->nullable(),
                                                    Color::make("style.post.title.color")
                                                    ->label(__("Title color", "sd"))
                                                ]),
                                                Radio::make("style.post.title.style.device", "desktop")->options([
                                                    ["icon" => "icon-laptop", "value" => "desktop"],
                                                    ["icon" => "icon-mobile", "value" => "mobile"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-6 mg-auto mg-t-20 mg-b-10 medium"
                                                ])
                                                ->label(__("Style based on device", "sd")),
                                                Row::make(["class" => "mg-t-10"])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.post.desktop.title.font.size")
                                                        ->label(__("Post title font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.desktop.title.height")
                                                        ->label(__("Post title line height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.post.desktop.title.align")->options([
                                                            [
                                                                "title" => __("Center", "sd"),
                                                                "value" => "center"
                                                            ],
                                                            [
                                                                "title" => __("Right", "sd"),
                                                                "value" => "right"
                                                            ],
                                                            [
                                                                "title" => __("left", "sd"),
                                                                "value" => "left"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->label(__("Post title align", "sd"))
                                                        ->nullable()
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.post.title.style.device",
                                                        "value"   => "desktop",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make(["class" => "mg-t-10"])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.post.mobile.title.font.size")
                                                        ->label(__("Post title font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.mobile.title.height", 40)
                                                        ->label(__("Post title line height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.post.mobile.title.align")->options([
                                                            [
                                                                "title" => __("Center", "sd"),
                                                                "value" => "center"
                                                            ],
                                                            [
                                                                "title" => __("Right", "sd"),
                                                                "value" => "right"
                                                            ],
                                                            [
                                                                "title" => __("left", "sd"),
                                                                "value" => "left"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->label(__("Post title align", "sd"))
                                                        ->nullable()
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.post.title.style.device",
                                                        "value"   => "mobile",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                            ]),
                                            Accordion::make([
                                                "title" => __("Post meta", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Row::make(["class" => "input__row"])->children([
                                                    Select::make("style.post.meta.font.family")->options($this->form->fonts)
                                                    ->searchable()
                                                    ->titleKey("title")
                                                    ->valueKey("name")
                                                    ->label(__("Font family", "sd"))
                                                    ->nullable()
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("style.post.meta.color", "#69737F")
                                                    ->label(__("Meta color", "sd")),
                                                    Color::make("style.post.meta.links.color")
                                                    ->label(__("Meta links color", "sd")),
                                                    Color::make("style.post.meta.icon.color")
                                                    ->label(__("Meta icon color", "sd"))
                                                ]),
                                                Radio::make("style.post.meta.style.device", "desktop")->options([
                                                    ["icon" => "icon-laptop", "value" => "desktop"],
                                                    ["icon" => "icon-mobile", "value" => "mobile"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-6 mg-auto mg-t-20 medium"
                                                ])
                                                ->label(__("Style based on device", "sd")),
                                                Row::make(["class" => "mg-t-10"])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.post.desktop.meta.font.size")
                                                        ->label(__("Font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.desktop.meta.height")
                                                        ->label(__("Line height (in pixels)", "sd"))
                                                        ->type("number")
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.post.desktop.meta.icon.size")
                                                        ->label(__("Icon size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.post.desktop.meta.align")->options([
                                                            [
                                                                "title" => __("Center", "sd"),
                                                                "value" => "center"
                                                            ],
                                                            [
                                                                "title" => __("Right", "sd"),
                                                                "value" => "right"
                                                            ],
                                                            [
                                                                "title" => __("left", "sd"),
                                                                "value" => "left"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->label(__("Post meta align", "sd"))
                                                        ->nullable()
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.post.meta.style.device",
                                                        "value"   => "desktop",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make(["class" => "mg-t-10"])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.post.mobile.meta.font.size")
                                                        ->label(__("Font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.mobile.meta.height")
                                                        ->label(__("Line height (in pixels)", "sd"))
                                                        ->type("number")
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.post.mobile.meta.icon.size")
                                                        ->label(__("Icon size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.post.mobile.meta.align")->options([
                                                            [
                                                                "title" => __("Center", "sd"),
                                                                "value" => "center"
                                                            ],
                                                            [
                                                                "title" => __("Right", "sd"),
                                                                "value" => "right"
                                                            ],
                                                            [
                                                                "title" => __("left", "sd"),
                                                                "value" => "left"
                                                            ]
                                                        ])
                                                        ->titleKey("title")
                                                        ->valueKey("value")
                                                        ->label(__("Post meta align", "sd"))
                                                        ->nullable()
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.post.meta.style.device",
                                                        "value"   => "mobile",
                                                        "comparator"=> "=="
                                                    ]
                                                ])
                                            ]),
                                        ]),
                                        Accordion::make([
                                            "title" => __("Content style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row"])->children([
                                                Select::make("style.post.content.background.type", "color")->options([
                                                    [
                                                        "title" => __("Image", "sd"),
                                                        "value" => "image"
                                                    ],
                                                    [
                                                        "title" => __("Color", "sd"),
                                                        "value" => "color"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Background type", "sd")),
                                                Color::make("style.post.content.background.color")
                                                ->label(__("Background color", "sd"))->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.post.content.background.type",
                                                        "value"   => "color",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                            ]),
                                            Image::make("style.post.content.background.image")
                                            ->label(__("Image", "sd"))
                                            ->event("addBackgroundImage")
                                            ->args([
                                                "withLabel" => true,
                                                "class" => "pd-t-b-5",
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.post.content.background.type",
                                                    "value"   => "image",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make([])->children([
                                                Row::make(["class" => "input__row"])->children([
                                                    Select::make("style.post.content.background.repeat", "no-repeat")->options([
                                                        [
                                                            "title" => __("Dont repeat", "sd"),
                                                            "value" => "no-repeat"
                                                        ],
                                                        [
                                                            "title" => __("Repeat", "sd"),
                                                            "value" => "repeat"
                                                        ],
                                                        [
                                                            "title" => __("Repeat vertically", "sd"),
                                                            "value" => "repeat-x"
                                                        ],
                                                        [
                                                            "title" => __("Repeat horizontally", "sd"),
                                                            "value" => "repeat-y"
                                                        ],
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("Repeat", "sd"))
                                                    ->nullable(),
                                                    Select::make("style.post.content.background.size", "cover")->options([
                                                        [
                                                            "title" => __("Cover", "sd"),
                                                            "value" => "cover"
                                                        ],
                                                        [
                                                            "title" => __("Auto", "sd"),
                                                            "value" => "auto"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("Size", "sd"))
                                                    ->nullable(),
                                                    Select::make("style.post.content.background.attachment", "scroll")->options([
                                                        [
                                                            "title" => __("Scroll", "sd"),
                                                            "value" => "scroll"
                                                        ],
                                                        [
                                                            "title" => __("Fixed", "sd"),
                                                            "value" => "fixed"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("Attachment", "sd"))
                                                    ->nullable()
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Select::make("style.post.content.background.xpos", "center")->options([
                                                        [
                                                            "title" => __("Center", "sd"),
                                                            "value" => "center"
                                                        ],
                                                        [
                                                            "title" => __("Right", "sd"),
                                                            "value" => "right"
                                                        ],
                                                        [
                                                            "title" => __("Left", "sd"),
                                                            "value" => "left"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("X position", "sd"))
                                                    ->nullable(),
                                                    Select::make("style.post.content.background.ypos", "center")->options([
                                                        [
                                                            "title" => __("Center", "sd"),
                                                            "value" => "center"
                                                        ],
                                                        [
                                                            "title" => __("Top", "sd"),
                                                            "value" => "top"
                                                        ],
                                                        [
                                                            "title" => __("Bottom", "sd"),
                                                            "value" => "bottom"
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->label(__("Y position", "sd"))
                                                    ->nullable()
                                                ])
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.post.content.background.type",
                                                    "value"   => "image",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Accordion::make([
                                                "title" => __("Typography", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Row::make(["class" => "input__row"])->children([
                                                    Select::make("style.post.content.font.family")->options($this->form->fonts)
                                                    ->searchable()
                                                    ->titleKey("title")
                                                    ->valueKey("name")
                                                    ->label(__("Content Font", "sd"))
                                                    ->nullable()
                                                ]),
                                                Radio::make("style.post.content.device", "desktop")->options([
                                                    ["icon" => "icon-laptop", "value" => "desktop"],
                                                    ["icon" => "icon-mobile", "value" => "mobile"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-6 mg-auto mg-b-20 mg-t-20 medium"
                                                ])
                                                ->label(__("Style based on device", "sd")),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.post.content.desktop.font.size")
                                                        ->label(__("Content Font size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.content.desktop.font.height")
                                                        ->label(__("Line height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.content.desktop.margin")
                                                        ->label(__("Paragraph margin (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row mg-b-15"])->children([
                                                        Color::make("style.post.content.desktop.text.color")
                                                        ->label(__("Text color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Select::make("style.post.content.desktop.heading.font.family")->options($this->form->fonts)
                                                        ->searchable()
                                                        ->titleKey("title")
                                                        ->valueKey("name")
                                                        ->label(__("Heading Font", "sd"))
                                                        ->nullable(),
                                                        Input::make("style.post.content.desktop.heading.height")
                                                        ->label(__("Heading height (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.post.content.desktop.heading.h1.size")
                                                        ->label(__("Heading 1 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.content.desktop.heading.h2.size")
                                                        ->label(__("Heading 2 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.content.desktop.heading.h3.size")
                                                        ->label(__("Heading 3 size", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.post.content.desktop.heading.h4.size")
                                                        ->label(__("Heading 4 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.content.desktop.heading.h5.size")
                                                        ->label(__("Heading 5 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.content.desktop.heading.h6.size")
                                                        ->label(__("Heading 6 size", "sd"))
                                                        ->type("number")
                                                    ]),
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.post.content.device",
                                                        "value"   => "desktop",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.post.content.mobile.font.size")
                                                        ->label(__("Content Font size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.content.mobile.font.height")
                                                        ->label(__("Line height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.content.mobile.margin")
                                                        ->label(__("Paragraph margin (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row mg-b-15"])->children([
                                                        Color::make("style.post.content.mobile.text.color")
                                                        ->label(__("Text color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.post.content.mobile.heading.height")
                                                        ->label(__("Heading height (in pixels)", "sd"))
                                                        ->type("number")
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.post.content.mobile.heading.h1.size")
                                                        ->label(__("Heading 1 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.content.mobile.heading.h2.size")
                                                        ->label(__("Heading 2 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.content.mobile.heading.h3.size")
                                                        ->label(__("Heading 3 size", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.post.content.mobile.heading.h4.size")
                                                        ->label(__("Heading 4 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.content.mobile.heading.h5.size")
                                                        ->label(__("Heading 5 size", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.post.content.mobile.heading.h6.size")
                                                        ->label(__("Heading 6 size", "sd"))
                                                        ->type("number")
                                                    ]),
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.post.content.device",
                                                        "value"   => "mobile",
                                                        "comparator"=> "=="
                                                    ]
                                                ])
                                            ]),
                                            Accordion::make([
                                                "title" => __("Links style", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Row::make(["class" => "pd-5"])->children([
                                                    Radio::make("style.post.content.links.state", "default")->options([
                                                        ["name" => __("Default state", "sd"), "value" => "default"],
                                                        ["name" => __("Hover state", "sd"), "value" => "hover"]
                                                    ])
                                                    ->args([
                                                        "class" => "f-col-8 mg-auto large"
                                                    ])
                                                    ->label(__("Content links state", "sd")),
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("style.post.content.links.default.color")
                                                    ->label(__("Text color", "sd")),
                                                    Select::make("style.post.content.links.default.decoration")
                                                    ->options([
                                                        [
                                                            "title" => __("Nothing", "sd"),
                                                            "value" => "none",
                                                        ],
                                                        [
                                                            "title" => __("Overline", "sd"),
                                                            "value" => "overline",
                                                        ],
                                                        [
                                                            "title" => __("Underline", "sd"),
                                                            "value" => "underline",
                                                        ],
                                                        [
                                                            "title" => __("Line through", "sd"),
                                                            "value" => "line-through",
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->nullable()
                                                    ->label(__("Decoration", "sd")),
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.post.content.links.state",
                                                        "value"   => "default",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("style.post.content.links.hover.color")
                                                    ->label(__("Text color", "sd")),
                                                    Select::make("style.post.content.links.hover.decoration")
                                                    ->options([
                                                        [
                                                            "title" => __("Nothing", "sd"),
                                                            "value" => "none",
                                                        ],
                                                        [
                                                            "title" => __("Overline", "sd"),
                                                            "value" => "overline",
                                                        ],
                                                        [
                                                            "title" => __("Underline", "sd"),
                                                            "value" => "underline",
                                                        ],
                                                        [
                                                            "title" => __("Line through", "sd"),
                                                            "value" => "line-through",
                                                        ]
                                                    ])
                                                    ->titleKey("title")
                                                    ->valueKey("value")
                                                    ->nullable()
                                                    ->label(__("Decoration", "sd")),
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.post.content.links.state",
                                                        "value"   => "hover",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                            ])
                                        ]),
                                    ]),
                                    Accordion::make([
                                        "title" => __("Footer style", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("style.footer.background.type", "color")->options([
                                                [
                                                    "title" => __("Image", "sd"),
                                                    "value" => "image"
                                                ],
                                                [
                                                    "title" => __("Color", "sd"),
                                                    "value" => "color"
                                                ]
                                            ])
                                            ->titleKey("title")
                                            ->valueKey("value")
                                            ->label(__("Background type", "sd")),
                                            Color::make("style.footer.background.color")
                                            ->label(__("Background color", "sd"))->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.footer.background.type",
                                                    "value"   => "color",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                        ]),
                                        Image::make("style.footer.background.image")
                                        ->label(__("Image", "sd"))
                                        ->event("addBackgroundImage")
                                        ->args([
                                            "withLabel" => true,
                                            "class" => "pd-t-b-5",
                                            "depondsOn" =>  [
                                                "prop"    => "item.style.footer.background.type",
                                                "value"   => "image",
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Row::make([])->children([
                                            Row::make(["class" => "input__row"])->children([
                                                Select::make("style.footer.background.repeat", "no-repeat")->options([
                                                    [
                                                        "title" => __("Dont repeat", "sd"),
                                                        "value" => "no-repeat"
                                                    ],
                                                    [
                                                        "title" => __("Repeat", "sd"),
                                                        "value" => "repeat"
                                                    ],
                                                    [
                                                        "title" => __("Repeat vertically", "sd"),
                                                        "value" => "repeat-x"
                                                    ],
                                                    [
                                                        "title" => __("Repeat horizontally", "sd"),
                                                        "value" => "repeat-y"
                                                    ],
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Repeat", "sd"))
                                                ->nullable(),
                                                Select::make("style.footer.background.size", "cover")->options([
                                                    [
                                                        "title" => __("Cover", "sd"),
                                                        "value" => "cover"
                                                    ],
                                                    [
                                                        "title" => __("Auto", "sd"),
                                                        "value" => "auto"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Size", "sd"))
                                                ->nullable(),
                                                Select::make("style.footer.background.attachment", "scroll")->options([
                                                    [
                                                        "title" => __("Scroll", "sd"),
                                                        "value" => "scroll"
                                                    ],
                                                    [
                                                        "title" => __("Fixed", "sd"),
                                                        "value" => "fixed"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Attachment", "sd"))
                                                ->nullable()
                                            ]),
                                            Row::make(["class" => "input__row"])->children([
                                                Select::make("style.footer.background.xpos", "center")->options([
                                                    [
                                                        "title" => __("Center", "sd"),
                                                        "value" => "center"
                                                    ],
                                                    [
                                                        "title" => __("Right", "sd"),
                                                        "value" => "right"
                                                    ],
                                                    [
                                                        "title" => __("Left", "sd"),
                                                        "value" => "left"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("X position", "sd"))
                                                ->nullable(),
                                                Select::make("style.footer.background.ypos", "center")->options([
                                                    [
                                                        "title" => __("Center", "sd"),
                                                        "value" => "center"
                                                    ],
                                                    [
                                                        "title" => __("Top", "sd"),
                                                        "value" => "top"
                                                    ],
                                                    [
                                                        "title" => __("Bottom", "sd"),
                                                        "value" => "bottom"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Y position", "sd"))
                                                ->nullable()
                                            ])
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.style.footer.background.type",
                                                "value"   => "image",
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Row::make(["class" => "input__row  mg-b-10"])->children([
                                            Select::make("style.footer.font.family")->options($this->form->fonts)
                                            ->searchable()
                                            ->titleKey("title")
                                            ->valueKey("name")
                                            ->label(__("Font family", "sd"))
                                            ->nullable(),
                                            Input::make("style.footer.font.size")
                                            ->label(__("Font size (in pixels)", "sd"))
                                            ->type("number"),
                                        ]),
                                        Accordion::make([
                                            "title" => __("Footer widgets style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row"])->children([
                                                Color::make("style.footer.style.widget.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.footer.style.widget.color")
                                                ->label(__("Text color", "sd")),
                                                Color::make("style.footer.widget.border")
                                                ->label(__("Border color", "sd")),
                                            ]),
                                            Row::make(["class" => "input__row"])->children([
                                                Select::make("style.footer.widget.title.font.family")->options($this->form->fonts)
                                                ->searchable()
                                                ->titleKey("title")
                                                ->valueKey("name")
                                                ->label(__("Font family", "sd"))
                                                ->nullable(),
                                                Input::make("style.footer.widget.title.font.size")
                                                ->label(__("Font size (in pixels)", "sd"))
                                                ->type("number"),
                                                Select::make("style.footer.widget.title.align", "center")->options([
                                                    [
                                                        "title" => __("Center", "sd"),
                                                        "value" => "center"
                                                    ],
                                                    [
                                                        "title" => __("Right", "sd"),
                                                        "value" => "right"
                                                    ],
                                                    [
                                                        "title" => __("Left", "sd"),
                                                        "value" => "left"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Text align", "sd")),
                                            ]),
                                        ]),
                                        Accordion::make([
                                            "title" => __("Footer links style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "pd-5"])->children([
                                                Radio::make("footer.state", "default")->options([
                                                    ["name" => __("Default state", "sd"), "value" => "default"],
                                                    ["name" => __("Hover state", "sd"), "value" => "hover"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-8 mg-auto large"
                                                ])
                                                ->label(__("Footer links state", "sd")),
                                            ]),
                                            Row::make(["class" => "input__row"])->children([
                                                Color::make("footer.default.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("footer.default.color")
                                                ->label(__("Text color", "sd")),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.footer.state",
                                                    "value"   => "default",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "input__row"])->children([
                                                Color::make("footer.hover.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("footer.hover.color")
                                                ->label(__("Text color", "sd")),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.footer.state",
                                                    "value"   => "hover",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "input__row"])->children([
                                                Color::make("footer.active.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("footer.active.color")
                                                ->label(__("Text color", "sd")),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.footer.state",
                                                    "value"   => "active",
                                                    "comparator"=> "=="
                                                ]
                                            ])
                                        ]),
                                        Accordion::make([
                                            "title" => __("Footer 2 style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row"])->children([
                                                Color::make("style.footer.secondary.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.footer.secondary.color")
                                                ->label(__("Text color", "sd")),
                                            ]),
                                            Row::make(["class" => "input__row  mg-b-10"])->children([
                                                Select::make("style.footer.secondary.font.family")->options($this->form->fonts)
                                                ->searchable()
                                                ->titleKey("title")
                                                ->valueKey("name")
                                                ->label(__("Font family", "sd"))
                                                ->nullable(),
                                                Input::make("style.footer.secondary.font.size")
                                                ->label(__("Font size (in pixels)", "sd"))
                                                ->type("number"),
                                                Select::make("style.footer.secondary.align", "center")->options([
                                                    [
                                                        "title" => __("Center", "sd"),
                                                        "value" => "center"
                                                    ],
                                                    [
                                                        "title" => __("Right", "sd"),
                                                        "value" => "right"
                                                    ],
                                                    [
                                                        "title" => __("Left", "sd"),
                                                        "value" => "left"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Text align", "sd")),
                                            ]),
                                        ]),
                                        Accordion::make([
                                            "title" => __("Social icons style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "pd-5"])->children([
                                                Radio::make("style.footer.social.state", "default")->options([
                                                    ["name" => __("Default state", "sd"), "value" => "default"],
                                                    ["name" => __("Hover state", "sd"), "value" => "hover"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-8 mg-auto large"
                                                ])
                                                ->label(__("Icon state", "sd")),
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.footer.header.social.default.color")
                                                ->label(__("Text color", "sd")),
                                                Input::make("style.footer.header.social.default.size")
                                                ->label(__("Icon size (in pixels)", "sd"))
                                                ->type("number")
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.footer.social.state",
                                                    "value"   => "default",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.footer.header.social.hover.color")
                                                ->label(__("Text color", "sd")),
                                                Input::make("style.footer.header.social.hover.size")
                                                ->label(__("Icon size (in pixels)", "sd"))
                                                ->type("number")
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.footer.social.state",
                                                    "value"   => "hover",
                                                    "comparator"=> "=="
                                                ]
                                            ])
                                        ]),
                                        Accordion::make([
                                            "title" => __("Footer menu style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.footer.menu.background")
                                                ->label(__("Background", "sd"))
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Input::make("style.footer.menu.height")
                                                ->label(__("Menu height", "sd"))
                                                ->type("number"),
                                                Select::make("style.footer.menu.align")->options([
                                                    [
                                                        "title" => __("Center", "sd"),
                                                        "value" => "center"
                                                    ],
                                                    [
                                                        "title" => __("Right", "sd"),
                                                        "value" => "flex-start"
                                                    ],
                                                    [
                                                        "title" => __("left", "sd"),
                                                        "value" => "flex-end"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Menu align", "sd"))
                                                ->nullable()
                                            ]), 
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Select::make("style.footer.menu.font.family")->options($this->form->fonts)
                                                ->searchable()
                                                ->titleKey("title")
                                                ->valueKey("name")
                                                ->label(__("Font family", "sd"))
                                                ->nullable(),
                                                Input::make("style.footer.menu.font.size")
                                                ->label(__("Font size", "sd"))
                                                ->type("number"),
                                            ]),   
                                            Row::make(["class" => "pd-5"])->children([
                                                Radio::make("style.footer.menu.state", "default")->options([
                                                    ["name" => __("Default state", "sd"), "value" => "default"],
                                                    ["name" => __("Hover state", "sd"), "value" => "hover"],
                                                    ["name" => __("Active state", "sd"), "value" => "active"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-8 mg-auto large"
                                                ])
                                                ->label(__("Menu item state", "sd")),
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.footer.menu.default.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.footer.menu.default.color")
                                                ->label(__("Text color", "sd")),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.footer.menu.state",
                                                    "value"   => "default",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.footer.menu.hover.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.footer.menu.hover.color")
                                                ->label(__("Text color", "sd")),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.footer.menu.state",
                                                    "value"   => "hover",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Color::make("style.footer.menu.active.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.footer.menu.active.color")
                                                ->label(__("Text color", "sd")),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.footer.menu.state",
                                                    "value"   => "active",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Accordion::make([
                                                "title" => __("Icons style", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Radio::make("style.footer.menu.icon.state", "desktop")->options([
                                                    ["icon" => "icon-laptop", "value" => "desktop"],
                                                    ["icon" => "icon-mobile", "value" => "mobile"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-6 mg-auto mg-b-10 medium"
                                                ])
                                                ->label(__("Style based on device", "sd")),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.footer.menu.icon.desktop.background")
                                                        ->label(__("Background color", "sd")),
                                                        Color::make("style.footer.menu.icon.desktop.color")
                                                        ->label(__("Icon color", "sd"))
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.footer.menu.icon.desktop.size")
                                                        ->label(__("Icon size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.footer.menu.icon.desktop.form")->options([
                                                            [
                                                                "name" => __("Square", "sd"),
                                                                "value"=> "square",
                                                            ],
                                                            [
                                                                "name" => __("Circle", "sd"),
                                                                "value"=> "circle",
                                                            ]
                                                        ])
                                                        ->titleKey("name")
                                                        ->valueKey("value")
                                                        ->label(__("Background form", "sd"))
                                                        ->nullable()
                                                        ->args([
                                                            "depondsOn" =>  [
                                                                "prop"    => "item.style.footer.menu.icon.desktop.background",
                                                                "value"   => "",
                                                                "comparator"=> "notEmpty"
                                                            ]
                                                        ])
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.footer.menu.icon.desktop.width")
                                                        ->label(__("Icon width", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.footer.menu.icon.desktop.height")
                                                        ->label(__("Icon Height", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.footer.menu.icon.desktop.border")
                                                        ->label(__("Border color", "sd"))
                                                    ])  
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.footer.menu.icon.state",
                                                        "value"   => "desktop",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.footer.menu.icon.mobile.background")
                                                        ->label(__("Background color", "sd")),
                                                        Color::make("style.footer.menu.icon.mobile.color")
                                                        ->label(__("Icon color", "sd"))
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.footer.menu.icon.mobile.size")
                                                        ->label(__("Icon size (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Select::make("style.footer.menu.icon.mobile.form")->options([
                                                            [
                                                                "name" => __("Square", "sd"),
                                                                "value"=> "square",
                                                            ],
                                                            [
                                                                "name" => __("Circle", "sd"),
                                                                "value"=> "circle",
                                                            ]
                                                        ])
                                                        ->titleKey("name")
                                                        ->valueKey("value")
                                                        ->label(__("Background form", "sd"))
                                                        ->nullable()
                                                        ->args([
                                                            "depondsOn" =>  [
                                                                "prop"    => "item.style.footer.menu.icon.mobile.background",
                                                                "value"   => "",
                                                                "comparator"=> "notEmpty"
                                                            ]
                                                        ]),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.footer.menu.icon.mobile.width", 30)
                                                        ->label(__("Icon width", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.footer.menu.icon.mobile.height", 30)
                                                        ->label(__("Icon Height", "sd"))
                                                        ->type("number"),
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.footer.menu.icon.state",
                                                        "value"   => "mobile",
                                                        "comparator"=> "=="
                                                    ]
                                                ])
                                            ]),
                                        ]),
                                        Accordion::make([
                                            "title" => __("Copyright style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Select::make("style.footer.copyright.align")->options([
                                                    [
                                                        "title" => __("Center", "sd"),
                                                        "value" => "center"
                                                    ],
                                                    [
                                                        "title" => __("Right", "sd"),
                                                        "value" => "right"
                                                    ],
                                                    [
                                                        "title" => __("left", "sd"),
                                                        "value" => "left"
                                                    ]
                                                ])
                                                ->titleKey("title")
                                                ->valueKey("value")
                                                ->label(__("Menu align", "sd"))
                                                ->nullable(),
                                                Color::make("style.footer.copyright.color")
                                                ->label(__("Text color", "sd")),
                                            ]), 
                                            Row::make(["class" => "input__row pd-5"])->children([
                                                Select::make("style.footer.copyright.font.family")->options($this->form->fonts)
                                                ->searchable()
                                                ->titleKey("title")
                                                ->valueKey("name")
                                                ->label(__("Font family", "sd"))
                                                ->nullable(),
                                                Input::make("style.footer.copyright.font.size")
                                                ->label(__("Font size", "sd"))
                                                ->type("number"),
                                            ])
                                        ]),
                                        Accordion::make([
                                            "title" => __("Scroll to top button style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row"])->children([
                                                Color::make("style.totop.background")
                                                ->label(__("Background", "sd")),
                                                Color::make("style.totop.color")
                                                ->label(__("Text color", "sd")),
                                            ]),
                                            Row::make(["class" => "input__row  mg-b-10"])->children([
                                                Input::make("style.totop.size")
                                                ->label(__("Icon size (in pixels)", "sd"))
                                                ->type("number")
                                            ]),
                                        ])
                                    ]),
                                    Accordion::make([
                                        "title" => __("Scroll bar style", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Row::make(["class" => "input__row mg-b-15"])->children([
                                            Input::make("style.scrollbar.height")
                                            ->label(__("Scroll bar height (in pixels)", "sd"))
                                            ->type("number"),
                                            Input::make("style.scrollbar.width")
                                            ->label(__("Scroll bar width (in pixels)", "sd"))
                                            ->type("number"),
                                        ]),
                                        Row::make(["class" => "pd-5"])->children([
                                            Radio::make("style.scrollbar.state", "default")->options([
                                                ["name" => __("Default state", "sd"), "value" => "default"],
                                                ["name" => __("Hover state", "sd"), "value" => "hover"]
                                            ])
                                            ->args([
                                                "class" => "f-col-8 mg-auto large"
                                            ])
                                            ->label(__("Scroll bar state", "sd")),
                                        ]),
                                        Row::make(["class" => "input__row pd-5"])->children([
                                            Color::make("style.scrollbar.default.background")
                                            ->label(__("Background", "sd"))
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.style.scrollbar.state",
                                                "value"   => "default",
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Row::make(["class" => "input__row pd-5"])->children([
                                            Color::make("style.scrollbar.hover.background")
                                            ->label(__("Background", "sd"))
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.style.scrollbar.state",
                                                "value"   => "hover",
                                                "comparator"=> "=="
                                            ]
                                        ])
                                    ]),
                                    Accordion::make([
                                        "title" => __("Widgets style", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Row::make(["class" => "input__row"])->children([
                                            Color::make("style.widget.background")
                                            ->label(__("Widget background", "sd")),
                                            Color::make("style.widget.color")
                                            ->label(__("Widget text color", "sd"))
                                        ]),
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("style.widget.title.heading", null)->options([
                                                [
                                                    "title"  => __("Heading 1"),
                                                    "value"  => "h1"
                                                ],
                                                [
                                                    "title"  => __("Heading 2"),
                                                    "value"  => "h2"
                                                ],
                                                [
                                                    "title"  => __("Heading 3"),
                                                    "value"  => "h3"
                                                ],
                                                [
                                                    "title"  => __("Heading 4"),
                                                    "value"  => "h4"
                                                ]
                                            ])
                                            ->titleKey("title")
                                            ->valueKey("value")
                                            ->label(__("Heading", "sd"))
                                            ->nullable(),
                                            Select::make("style.widget.post.title.heading", null)->options([
                                                [
                                                    "title"  => __("Heading 1"),
                                                    "value"  => "h1"
                                                ],
                                                [
                                                    "title"  => __("Heading 2"),
                                                    "value"  => "h2"
                                                ],
                                                [
                                                    "title"  => __("Heading 3"),
                                                    "value"  => "h3"
                                                ],
                                                [
                                                    "title"  => __("Heading 4"),
                                                    "value"  => "h4"
                                                ]
                                            ])
                                            ->titleKey("title")
                                            ->valueKey("value")
                                            ->label(__("App/Post heading", "sd"))
                                            ->nullable()
                                        ]),
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("style.widget.title.font.family")->options($this->form->fonts)
                                            ->searchable()
                                            ->titleKey("title")
                                            ->valueKey("name")
                                            ->label(__("Title font family", "sd"))
                                            ->nullable(),
                                            Input::make("style.widget.title.font.size")
                                            ->label(__("Title font size (in pixels)", "sd"))
                                            ->type("number"),
                                        ]),
                                        Row::make(["class" => "input__row"])->children([
                                            Input::make("style.widget.icon.size")
                                            ->label(__("Icon size (in pixels)", "sd"))
                                            ->type("number"),
                                            Color::make("style.widget.icon.background")
                                            ->label(__("Icon background", "sd")),
                                            Color::make("style.widget.icon.color")
                                            ->label(__("Icon color", "sd"))
                                        ])
                                    ]),
                                    Accordion::make([
                                        "title" => __("Pagination", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Row::make(["class" => "input__row"])->children([
                                            Color::make("style.pagination.background")
                                            ->label(__("Pagination background", "sd")),
                                            Color::make("style.pagination.border")
                                            ->label(__("Pagination border", "sd"))
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.style.pagination.type",
                                                "value"   => "next-prev",
                                                "comparator"=> "!="
                                            ]
                                        ]),
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("style.pagination.align")->options([
                                                [
                                                    "title" => __("Center", "sd"),
                                                    "value" => "center"
                                                ],
                                                [
                                                    "title" => __("Right", "sd"),
                                                    "value" => "flex-start"
                                                ],
                                                [
                                                    "title" => __("left", "sd"),
                                                    "value" => "flex-end"
                                                ]
                                            ])
                                            ->titleKey("title")
                                            ->valueKey("value")
                                            ->label(__("Pagination align", "sd"))
                                            ->nullable(),
                                            Input::make("style.pagination.height", 60)
                                            ->label(__("Pagination height (in pixels)", "sd"))
                                            ->type("number"),
                                        ]),
                                        Row::make(["class" => "mg-t-10 mg-b-10"])->children([
                                            Radio::make("style.pagination.type", "number")->options([
                                                [
                                                    "name" => __("Numbers", "sd"),
                                                    "value" => "number",
                                                ],
                                                [
                                                    "name" => __("Next & Previous pagination", "sd"),
                                                    "value" => "next-prev",
                                                ],
                                                [
                                                    "name" => __("Load more button", "sd"),
                                                    "value" => "load",
                                                ],
                                                [
                                                    "name" => __("Load on scroll to bottom", "sd"),
                                                    "value" => "scroll",
                                                ]
                                            ])
                                            ->args([
                                                "class" => "f-col-8 mg-auto medium with-auto"
                                            ])
                                            ->label(__("Pagination type", "sd")),
                                        ]),
                                        Row::make()->children([
                                            Row::make(["class" => "mg-b-10"])->children([
                                                Radio::make("style.pagination.li.state", "default")->options([
                                                    ["name" => __("Default state", "sd"), "value" => "default"],
                                                    ["name" => __("Hover state", "sd"), "value" => "hover"],
                                                    ["name" => __("Active state", "sd"), "value" => "active"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-10 mg-auto medium"
                                                ])
                                                ->label(__("Pagination item state", "sd")),
                                            ]),
                                            Row::make()->children([
                                                Accordion::make([
                                                    "title" => __("Numbers style", "sd"),
                                                    "class" => "with-border mg-b-5"
                                                ])->slot("content", [
                                                    Select::make("style.pagination.li.type", "rounded")
                                                    ->label(__("Page number edges", "sd"))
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
                                                        Input::make("style.pagination.li.default.height", 40)
                                                        ->label(__("Height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.pagination.li.default.width", 40)
                                                        ->label(__("Width (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.pagination.li.default.background")
                                                        ->label(__("Background", "sd")),
                                                        Color::make("style.pagination.li.default.color")
                                                        ->label(__("Color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Select::make("style.pagination.li.default.font.family")->options($this->form->fonts)
                                                        ->searchable()
                                                        ->titleKey("title")
                                                        ->valueKey("name")
                                                        ->label(__("Font family", "sd"))
                                                        ->nullable(),
                                                        Input::make("style.pagination.li.default.font.size", 15)
                                                        ->label(__("Font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                ]),
                                                Accordion::make([
                                                    "title" => __("Next & Previous style", "sd"),
                                                    "class" => "with-border mg-b-5"
                                                ])->slot("content", [
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.pagination.arrow.default.background")
                                                        ->label(__("Background", "sd")),
                                                        Color::make("style.pagination.arrow.default.color")
                                                        ->label(__("Color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.pagination.arrow.default.height", 40)
                                                        ->label(__("Height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.pagination.arrow.default.width", 80)
                                                        ->label(__("Width (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ])
                                                ]),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.pagination.li.state",
                                                    "value"   => "default",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make()->children([
                                                Accordion::make([
                                                    "title" => __("Numbers style", "sd"),
                                                    "class" => "with-border mg-b-5"
                                                ])->slot("content", [
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.pagination.li.hover.height")
                                                        ->label(__("Height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.pagination.li.hover.width")
                                                        ->label(__("Width (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.pagination.li.hover.background")
                                                        ->label(__("Background", "sd")),
                                                        Color::make("style.pagination.li.hover.color")
                                                        ->label(__("Color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.pagination.li.hover.font.size", 17)
                                                        ->label(__("Font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                ]),
                                                Accordion::make([
                                                    "title" => __("Next & Previous style", "sd"),
                                                    "class" => "with-border mg-b-5"
                                                ])->slot("content", [
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.pagination.arrow.hover.background")
                                                        ->label(__("Background", "sd")),
                                                        Color::make("style.pagination.arrow.hover.color")
                                                        ->label(__("Color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.pagination.arrow.hover.height")
                                                        ->label(__("Height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.pagination.arrow.hover.width")
                                                        ->label(__("Width (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ])
                                                ]),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.pagination.li.state",
                                                    "value"   => "hover",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make()->children([
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.pagination.li.active.height")
                                                    ->label(__("Height (in pixels)", "sd"))
                                                    ->type("number"),
                                                    Input::make("style.pagination.li.active.width")
                                                    ->label(__("Width (in pixels)", "sd"))
                                                    ->type("number"),
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("style.pagination.li.active.background")
                                                    ->label(__("Background", "sd")),
                                                    Color::make("style.pagination.li.active.color")
                                                    ->label(__("Color", "sd")),
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.pagination.li.active.font.size")
                                                    ->label(__("Font size (in pixels)", "sd"))
                                                    ->type("number"),
                                                ]),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.pagination.li.state",
                                                    "value"   => "active",
                                                    "comparator"=> "=="
                                                ]
                                            ]),  
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.style.pagination.type",
                                                "value"   => "number",
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Row::make()->children([
                                            Row::make(["class" => "input__row"])->children([
                                                Color::make("style.pagination.next_prev.background", "#ffffff")
                                                ->label(__("Pagination background", "sd")),
                                                Color::make("style.pagination.next_prev.border", "#dee5ea")
                                                ->label(__("Pagination border", "sd")),
                                            ]),
                                            Row::make(["class" => "input__row mg-b-5"])->children([
                                                Input::make("style.pagination.next_prev.width", 160)
                                                ->label(__("Pagination width (in pixels)", "sd"))
                                                ->type("number"),
                                                Select::make("style.pagination.next_prev.type", "normal")
                                                ->label(__("Pagination edges", "sd"))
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
                                            ]),
                                            Accordion::make([
                                                "title" => __("Next & Previous", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Row::make(["class" => "mg-b-10"])->children([
                                                    Radio::make("style.pagination.next_prev.state", "default")->options([
                                                        ["name" => __("Default state", "sd"), "value" => "default"],
                                                        ["name" => __("Hover state", "sd"), "value" => "hover"],
                                                        ["name" => __("Disabled state", "sd"), "value" => "disabled"]
                                                    ])
                                                    ->args([
                                                        "class" => "f-col-10 mg-auto medium"
                                                    ])
                                                    ->label(__("Pagination item state", "sd")),
                                                ]),
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Icon::make("style.pagination.next_prev.arrow.next.icon", null)
                                                        ->label(__("Next icon", "sd")),
                                                        Icon::make("style.pagination.next_prev.arrow.previous.icon", null)
                                                        ->label(__("Previous icon", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.pagination.next_prev.arrow.default.background")
                                                        ->label(__("Background", "sd")),
                                                        Color::make("style.pagination.next_prev.arrow.default.color")
                                                        ->label(__("Color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.pagination.next_prev.arrow.default.height", 40)
                                                        ->label(__("Height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.pagination.next_prev.arrow.default.width", 40)
                                                        ->label(__("Width (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.pagination.next_prev.arrow.default.font.size", 15)
                                                        ->label(__("Font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.pagination.next_prev.state",
                                                        "value"   => "default",
                                                        "comparator"=> "=="
                                                    ]
                                                ]), 
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.pagination.next_prev.arrow.hover.background")
                                                        ->label(__("Background", "sd")),
                                                        Color::make("style.pagination.next_prev.arrow.hover.color")
                                                        ->label(__("Color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.pagination.next_prev.arrow.hover.font.size")
                                                        ->label(__("Font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.pagination.next_prev.state",
                                                        "value"   => "hover",
                                                        "comparator"=> "=="
                                                    ]
                                                ]),  
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.pagination.next_prev.arrow.disabled.background")
                                                        ->label(__("Background", "sd")),
                                                        Color::make("style.pagination.next_prev.arrow.disabled.color", "#cdcdcd")
                                                        ->label(__("Color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.pagination.next_prev.arrow.disabled.font.size")
                                                        ->label(__("Font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ])
                                                ])->args([
                                                    "depondsOn" =>  [
                                                        "prop"    => "item.style.pagination.next_prev.state",
                                                        "value"   => "disabled",
                                                        "comparator"=> "=="
                                                    ]
                                                ]), 
                                            ]),
                                            Accordion::make([
                                                "title" => __("Page number", "sd"),
                                                "class" => "with-border mg-b-5"
                                            ])->slot("content", [
                                                Row::make()->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Color::make("style.pagination.next_prev.page.background")
                                                        ->label(__("Background", "sd")),
                                                        Color::make("style.pagination.next_prev.page.color")
                                                        ->label(__("Color", "sd")),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.pagination.next_prev.page.default.height", 40)
                                                        ->label(__("Height (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Input::make("style.pagination.next_prev.page.default.width", 80)
                                                        ->label(__("Width (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.pagination.next_prev.page.font.size")
                                                        ->label(__("Font size (in pixels)", "sd"))
                                                        ->type("number"),
                                                    ])
                                                ]), 
                                            ]),
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.style.pagination.type",
                                                "value"   => "next-prev",
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Row::make()->children([
                                            Row::make(["class" => "mg-b-10"])->children([
                                                Radio::make("style.pagination.load.state", "default")->options([
                                                    ["name" => __("Default state", "sd"), "value" => "default"],
                                                    ["name" => __("Hover state", "sd"), "value" => "hover"],
                                                    ["name" => __("Fetching state", "sd"), "value" => "fetching"]
                                                ])
                                                ->args([
                                                    "class" => "f-col-10 mg-auto medium"
                                                ])
                                                ->label(__("Pagination item state", "sd")),
                                            ]),
                                            Row::make()->children([
                                                Select::make("style.pagination.load.type", "rounded")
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
                                                ->nullable(),
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.pagination.load.default.title", __("Show more", "sd"))
                                                    ->label(__("Button title (in pixels)", "sd")),
                                                    Icon::make("style.pagination.load.default.icon")
                                                    ->label(__("Button icon", "sd")),
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.pagination.load.default.height", 40)
                                                    ->label(__("Button height (in pixels)", "sd"))
                                                    ->type("number"),
                                                    Input::make("style.pagination.load.default.width", 200)
                                                    ->label(__("Button width (in pixels)", "sd"))
                                                    ->type("number"),
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("style.pagination.load.default.background")
                                                    ->label(__("Button background", "sd")),
                                                    Color::make("style.pagination.load.default.color")
                                                    ->label(__("Button color", "sd")),
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Select::make("style.pagination.load.default.font.family")->options($this->form->fonts)
                                                    ->searchable()
                                                    ->titleKey("title")
                                                    ->valueKey("name")
                                                    ->label(__("Font family", "sd"))
                                                    ->nullable(),
                                                    Input::make("style.pagination.load.default.font.size", 15)
                                                    ->label(__("Font size (in pixels)", "sd"))
                                                    ->type("number"),
                                                ]),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.pagination.load.state",
                                                    "value"   => "default",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make()->children([
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.pagination.load.hover.height")
                                                    ->label(__("Button height (in pixels)", "sd"))
                                                    ->type("number"),
                                                    Input::make("style.pagination.load.hover.width")
                                                    ->label(__("Button width (in pixels)", "sd"))
                                                    ->type("number"),
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("style.pagination.load.hover.background")
                                                    ->label(__("Button background", "sd")),
                                                    Color::make("style.pagination.load.hover.color")
                                                    ->label(__("Button color", "sd")),
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.pagination.load.hover.font.size")
                                                    ->label(__("Font size (in pixels)", "sd"))
                                                    ->type("number"),
                                                ]),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.pagination.load.state",
                                                    "value"   => "hover",
                                                    "comparator"=> "=="
                                                ]
                                            ]),
                                            Row::make()->children([
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.pagination.load.fetching.title", __("Fetching...", "sd"))
                                                    ->label(__("Button title (in pixels)", "sd")),
                                                    Input::make("style.pagination.load.fetching.font.size")
                                                    ->label(__("Font size (in pixels)", "sd"))
                                                    ->type("number")
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Input::make("style.pagination.load.fetching.height")
                                                    ->label(__("Button height (in pixels)", "sd"))
                                                    ->type("number"),
                                                    Input::make("style.pagination.load.fetching.width")
                                                    ->label(__("Button width (in pixels)", "sd"))
                                                    ->type("number"),
                                                ]),
                                                Row::make(["class" => "input__row"])->children([
                                                    Color::make("style.pagination.load.fetching.background")
                                                    ->label(__("Button background", "sd")),
                                                    Color::make("style.pagination.load.fetching.color")
                                                    ->label(__("Button color", "sd")),
                                                ]),
                                            ])->args([
                                                "depondsOn" =>  [
                                                    "prop"    => "item.style.pagination.load.state",
                                                    "value"   => "fetching",
                                                    "comparator"=> "=="
                                                ]
                                            ]),    
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.style.pagination.type",
                                                "value"   => "load",
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Row::make()->children([
                                            Row::make(["class" => "input__row"])->children([
                                                Icon::make("style.pagination.scroll.icon.code", "spin5")
                                                ->label(__("Icon", "sd")),
                                                Input::make("style.pagination.scroll.icon.size", 40)
                                                ->label(__("Icon size (in pixels)", "sd"))
                                                ->type("number")
                                            ]),
                                            Row::make(["class" => "input__row"])->children([
                                                Color::make("style.pagination.scroll.icon.color", "#D9E1ED")
                                                ->label(__("Button color", "sd")),
                                            ]),
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.style.pagination.type",
                                                "value"   => "scroll",
                                                "comparator"=> "=="
                                            ]
                                        ]),

                                    ]),
                                    Accordion::make([
                                        "title" => __("Readm more & download button style", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Accordion::make([
                                            "title" => __("Download button", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Select::make("style.dbtn.type", "normal")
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
                                            Row::make()->children([
                                                Row::make(["class" => ""])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.dbtn.title", __('Download', 'sd'))
                                                        ->label(__("Title", "sd")),
                                                        Color::make("style.dbtn.background")
                                                        ->label(__("Text background", "sd")),
                                                        Color::make("style.dbtn.color")
                                                        ->label(__("Text color", "sd"))
                                                        
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Icon::make("style.dbtn.icon.code", "download")
                                                        ->label(__("Icon", "sd")),
                                                        Color::make("style.dbtn.icon.background")
                                                        ->label(__("Icon background", "sd")),
                                                        Color::make("style.dbtn.icon.color")
                                                        ->label(__("Icon color", "sd"))
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.dbtn.width")
                                                        ->label(__("Button width (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Color::make("style.dbtn.separator")
                                                        ->label(__("Separator color", "sd"))
                                                    ])
                                                ])
                                            ])
                                        ]),
                                        Accordion::make([
                                            "title" => __("Read more button", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Select::make("style.mbtn.type", "normal")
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
                                            Row::make()->children([
                                                Row::make(["class" => ""])->children([
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.mbtn.title", __('Read more &raquo;', 'sd'))
                                                        ->label(__("Title", "sd")),
                                                        Color::make("style.mbtn.background")
                                                        ->label(__("Text background", "sd")),
                                                        Color::make("style.mbtn.color")
                                                        ->label(__("Text color", "sd"))
                                                        
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Icon::make("style.mbtn.icon.code", null)
                                                        ->label(__("Icon", "sd")),
                                                        Color::make("style.mbtn.icon.background")
                                                        ->label(__("Icon background", "sd")),
                                                        Color::make("style.mbtn.icon.color")
                                                        ->label(__("Icon color", "sd"))
                                                    ]),
                                                    Row::make(["class" => "input__row"])->children([
                                                        Input::make("style.mbtn.width")
                                                        ->label(__("Button width (in pixels)", "sd"))
                                                        ->type("number"),
                                                        Color::make("style.mbtn.separator")
                                                        ->label(__("Separator color", "sd"))
                                                    ])
                                                ])
                                            ])
                                        ]),
                                    ]),
                                    Accordion::make([
                                        "title" => __("Custom styles", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Textarea::make("style.custom")
                                        ->direction("ltr")
                                        ->rows(15)
                                        ->label(__("Custom code", "sd"))
                                        ->description(__("Add custom styles", "sd"))
                                    ]),
                                    Accordion::make([
                                        "title" => __("FAQ block style", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("style.faq.question.font.family")->options($this->form->fonts)
                                            ->searchable()
                                            ->titleKey("title")
                                            ->valueKey("name")
                                            ->label(__("Question font", "sd"))
                                            ->nullable(),
                                            Input::make("style.faq.question.font.size")
                                            ->label(__("Question font size (in pixels)", "sd"))
                                            ->type("number")
                                        ]),
                                        Row::make(["class" => "input__row"])->children([
                                            Select::make("style.faq.answer.font.family")->options($this->form->fonts)
                                            ->searchable()
                                            ->titleKey("title")
                                            ->valueKey("name")
                                            ->label(__("Answer font", "sd"))
                                            ->nullable(),
                                            Input::make("style.faq.answer.font.size", 14)
                                            ->label(__("Answer font size (in pixels)", "sd"))
                                            ->type("number")
                                        ]),
                                        Radio::make("style.faq.state", "collapsed")->options([
                                            ["name" => __("Collapsed", "sd"), "value" => "collapsed"],
                                            ["name" => __("Expanded", "sd"), "value" => "expanded"],
                                        ])
                                        ->args([
                                            "class" => "f-col-6 mg-auto mg-t-10 mg-b-10 medium"
                                        ])
                                        ->label(__("Question state")),
                                        Row::make()->children([
                                            Row::make(["class" => "input__row"])->children([
                                                Color::make("style.faq.question.collapsed.color")
                                                ->label(__("Question color", "sd")),
                                                Color::make("style.faq.question.collapsed.background")
                                                ->label(__("Question background", "sd"))
                                            ]),
                                            Row::make(["class" => "input__row"])->children([
                                                Color::make("style.faq.answer.collapsed.color")
                                                ->label(__("Answer color", "sd")),
                                                Color::make("style.faq.answer.collapsed.background")
                                                ->label(__("Answer background", "sd"))
                                            ]),
                                            Color::make("style.faq.question.collapsed.border")
                                            ->label(__("Border color", "sd"))
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.style.faq.state",
                                                "value"   => "collapsed",
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                        Row::make()->children([
                                            Row::make(["class" => "input__row"])->children([
                                                Color::make("style.faq.question.expanded.color")
                                                ->label(__("Question color", "sd")),
                                                Color::make("style.faq.question.expanded.background")
                                                ->label(__("Question background", "sd"))
                                            ]),
                                            Row::make(["class" => "input__row"])->children([
                                                Color::make("style.faq.answer.expanded.color")
                                                ->label(__("Answer color", "sd")),
                                                Color::make("style.faq.answer.expanded.background")
                                                ->label(__("Answer background", "sd"))
                                            ])
                                        ])->args([
                                            "depondsOn" =>  [
                                                "prop"    => "item.style.faq.state",
                                                "value"   => "expanded",
                                                "comparator"=> "=="
                                            ]
                                        ]),
                                    ])->if(soft_option("software_faq_block") || soft_option("post_faq_block")),
                                    Accordion::make([
                                        "title" => __("Export & import style", "sd"),
                                        "class" => "with-border mg-b-5"
                                    ])->slot("content", [
                                        
                                        Accordion::make([
                                            "title" => __("Export style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row"])->children([
                                                Textarea::make("export")
                                                ->label(__("Style export code", "sd"))
                                                ->readonly()
                                                ->copiable()
                                                ->direction("ltr")
                                                ->rows(30)
                                                ->value(base64_encode( serialize( $this->form->style )))
                                            ]),
                                        ]),
                                        Accordion::make([
                                            "title" => __("Import style", "sd"),
                                            "class" => "with-border mg-b-5"
                                        ])->slot("content", [
                                            Row::make(["class" => "input__row"])->children([
                                                Textarea::make("import")
                                                ->label(__("Style import code", "sd"))
                                                ->placeholder(__("Enter your style code", "sd"))
                                                ->direction("ltr")
                                                ->value(null)
                                                ->rows(30)
                                            ]),
                                        ])
                                    ])
                                ])
                            ]),
                            Accordion::make([
                                "title" => __("SEO options", "sd"),
                                "subtitle" => __("SEO options", "sd"),
                                "uuid" => "seo",
                                "cls"   => "c-accordion",
                                "hideable"=> true,
                                "slideable"=> false,
                            ])->slot("content", [
                                Checkbox::make("seo.search_box", false)->args([
                                    "cls"   => "f-col-6 mg-b-20 mg-t-20"
                                ])
                                ->label(__("Enable search box schema", "sd"))
                                ->description(__("This allow to show a search box in google search", "sd")),
                                Checkbox::make("seo.disable_yoast_schema", false)->args([
                                    "cls"   => "f-col-6 mg-b-20 mg-t-20"
                                ])
                                ->label(__("Disable Yoast schema", "sd"))
                                ->description(__("This will disable yoast schema", "sd")),
                            ]),
                        ])->slot("footer", [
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
                    ])->id("soft-options")
                ]),
            ])->render()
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

	/**
	 * Save options in database
	 */
	public function save_soft_options()
	{
        $message = __('Themes settings has been saved successfully!', 'sd');
		if($this->secure())
		{
            // Apply style if code submitted
            if($style = $this->request->getInput("import")){
                $style = unserialize(base64_decode($style));
                if($style){
                    $this->request->setInput("style", $style);
                    $message = __('Style has been imported successfully!', 'sd');
                }
            }

            // check if reset is true
            if($this->request->reset){
                $config_file = get_template_directory()."/app/Admin/default.conf";
                if(is_readable($config_file)){
                    $conf = file_get_contents($config_file);
                    $settings = unserialize(base64_decode($conf));
                    if(is_array($settings)){
                        $this->request->setForm($settings);
                        $message = __('Settings has been reseted successfully!', 'sd');
                    }
                    else{
                        $message = __('Settings reset failed. Please, try again.', 'sd');
                    }
                }
            }
			// We check if icons for pros and cons has changed
			if($this->form->pros_icon !== $this->request->pros_icon || $this->form->cons_icon !== $this->request->cons_icon){
                
                $icons_path = get_template_directory().'/assets/css/icons.css';
                if(file_exists($icons_path)){
                    $icons = file_get_contents($icons_path);
                    $pros_and_cons = ['pros_icon', 'cons_icon'];
                    foreach ($pros_and_cons as $key) {
                        $obj = $this->request->getInput($key);
                        if(!isset($obj["icon"])){
                            continue;
                        }
                        $regex = '/(?<='.$obj["icon"].':before { content: ).*?(?=;)/';
                        preg_match($regex, $icons, $matches);
                        $code = $matches[0];
                        if(!empty($code)){
                            $obj["code"] = $code;
                            $this->request->fill($key, $obj);
                        }
                    }
                }



			}

            $this->form->save($this->request->inputs());
            
            // Update some data according to user inputs change

            $this->saveChanges();

            $this->form->fresh();
			// $diffs = array_diff_key($this->options, $options);
			// $options = array_merge($options, $diffs);
			// if(is_array($options) && is_array($this->options)){
			// 	foreach ($options as $option => $value) {
			// 		if(!isset($this->options[$option]))
			// 		{
			// 			unset($options[$option]);
			// 		}
			// 	}
			// }
			wp_send_json_success([
				'message'   => $message,
				'code'	    =>	'success',
				'ok'	    =>	true,
                'elements'  =>  $this->getPanel(true)
			]);
		}
		wp_send_json_error([
			'message' => __('Malformed data!', 'sd'),
			'code'	=>	'danger',
            'ok'	=>	false,
		  ], 419);
	}

    private function saveChanges()
    {
        // Change the operating system if changed
        $oldOss = $this->form->os;
        $newOss = $this->request->os;
        if(
            $this->form->developer_slug != $this->request->developer_slug || 
            $this->form->apps_category_slug != $this->request->apps_category_slug ||
            $oldOss !== $newOss || 
            $this->form->download_path !== $this->request->download_path
        ){
            flush_rewrite_rules();
        }
        if($oldOss !== $newOss){
            $dif = array_filter($newOss, function($new)use($oldOss){
                $key = array_search($new["slug"], array_column($oldOss, 'slug'));
                if($key === false){
                    return $new["slug"];
                }
                return false;
            });
            if(!empty($dif)){
                $args = [
                    "post_type" => ['post', 'software', 'page'], 
                    "numberposts" => -1,
                    'fields' => 'ids',
                ];
                foreach($dif as $d){
                    $key = array_search($d["id"], array_column($oldOss, 'id'));
                    if(isset($oldOss[$key])){
                        $args['meta_query'] = [
                            [
                                'key'		=>	'soft_system',
                                'value'		=>	$oldOss[$key]["slug"],
                                'compare' => '=',
                            ],
                        ];
                        $posts = get_posts( $args );
                        foreach($posts as $id){
                            $soft_info = get_post_meta($id, "software_infos", true);
                            $soft_info["system"] = $d["slug"];
                            update_post_meta( $id, "software_infos", $soft_info);
                            update_post_meta( $id, "soft_system", $d["slug"]);
                        }
                    }
                }
            }
        }
    }

}