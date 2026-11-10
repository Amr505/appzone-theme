<?php

namespace Softdown\Admin\Dashboard\Blocks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

use Softdown\Admin\Dashboard\Fields\Accordion;
use Softdown\Admin\Dashboard\Fields\Checkbox;
use Softdown\Admin\Dashboard\Fields\Color;
use Softdown\Admin\Dashboard\Fields\Column;
use Softdown\Admin\Dashboard\Fields\Icon;
use Softdown\Admin\Dashboard\Fields\Input;
use Softdown\Admin\Dashboard\Fields\ItemsList;
use Softdown\Admin\Dashboard\Fields\Radio;
use Softdown\Admin\Dashboard\Fields\Row;
use Softdown\Admin\Dashboard\Fields\Select;

/**
 * Software Block Class
 */
class SoftwareBlock extends BaseBlock
{
    protected $id = null;
    protected $width = "f-col-12";

    public function fields()
    {
        return [
            "id"        => $this->id,
            "class"     => $this->width,
            "title"     => $this->getTitle(),
            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/'.$this->id.'.svg',
            "fields"    => [
                Input::make("id")->type("hidden")->value($this->id),
                Input::make("key")->type("hidden"),
                Input::make("name")->type("hidden")->value($this->getTitle()),
                Input::make("unique")->type("hidden")->args([
                    "unique" => true
                ]),
                Input::make("post_type")->type("hidden")->value("software"),
                Input::make("title")
                ->label(__("Title", "sd")),
                Row::make(["class" => "input__row"])->children([
                    Select::make("system", "all")
                    ->label(__("Operating system", "sd"))
                    ->options(array_merge([[
                        "slug"  => "all",
                        "title" => __("All", "sd")
                    ]], soft_option("os", [])))
                    ->titleKey("title")
                    ->valueKey("slug")
                    ->nullable(),
                    Select::make("category", null)
                    ->label(__("Category", "sd"))
                    ->options($this->getCategories())
                    ->titleKey("name")
                    ->valueKey("id")
                    ->searchable()
                    ->nullable()
                ]),
                Row::make(["class" => "input__row"])->children([
                    Select::make("orderby", "recent")
                    ->options([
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
                    ->label(__("Order by", "sd"))
                    ->nullable(),
                    Select::make("order", "DESC")->options([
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
                Input::make("perPage", 8)
                ->label(__("Results number", "sd"))
                ->type("number")->args(["min" => 3]),
                Select::make("include", [])
                ->label(__("Custom applications", "sd"))
                ->endpoint("/wp-json/softdown/v2/apps?_fields=id,title")
                ->valueKey("id")
                ->titleKey("title")
                ->props(["id", "title"])
                ->searchable()
                ->refreshable()
                ->multiple()
                ->nullable(),
                Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-b-20"])->children([
                    Checkbox::make("hide_title", false)
                    ->label(__("Hide title", "sd")),
                    Checkbox::make("hide_excerpt", false)
                    ->label(__("Hide excerpt", "sd"))
                ]),
                Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-t-20 mg-b-20"])->children([
                    Checkbox::make("hide_dbtn", false)
                    ->label(__("Hide download button", "sd")),
                    Checkbox::make("hide_size",false)
                    ->label(__("Hide app size", "sd"))
                ]),
                Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-b-20"])->children([
                    Checkbox::make("hide_version", false)
                    ->label(__("Hide app version", "sd")),
                    Checkbox::make("hide_rate",false)
                    ->label(__("Hide app rate", "sd"))
                ]),
                Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-2 mg-b-20"])->children([
                    Checkbox::make("enable_more", false)
                    ->label(__("Enable header more button", "sd")),
                    Checkbox::make("enable_os_icon", false)
                    ->label(__("Enable OS icon", "sd"))
                ]),
                Select::make("software_title", "default")
                ->options([
                    [
                        "name"  => __("Default", "sd"),
                        "value" => "default"
                    ],
                    [
                        "name"  => __("App name", "sd"),
                        "value" => "software_name"
                    ],
                    [
                        "name"  => __("Post title", "sd"),
                        "value" => "post_title"
                    ]
                ])
                ->titleKey("name")
                ->valueKey("value")
                ->label(__("Custom title", "sd"))
                ->nullable(),
                ItemsList::make("css_cls", [])
                ->label(__("Custom classes", "sd"), false)
                ->columns([
                Column::make("option")->label(__("Class name", "sd")),
                ]),
                Accordion::make([
                    "title" => __("Custom style", "sd"),
                    "class" => "with-border mg-b-5 mg-t-10"
                ])->slot("content", [
                    Color::make("style.background", null)
                    ->label(__("Block background color", "sd")),
                    Accordion::make([
                        "title" => __("Block header style", "sd"),
                        "class" => "with-border mg-t-10 mg-b-5"
                    ])->slot("content", [
                        Row::make()->children([
                            Row::make(["class" => "input__row pd-5"])->children([
                                Color::make("style.header.background", null)
                                ->label(__("Background color", "sd")),
                                Color::make("style.header.border", null)
                                ->label(__("Border color", "sd")),
                            ]),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Icon::make("style.header.icon.code")
                                ->label(__("Icon", "sd")),
                                Input::make("style.header.icon.size", null)
                                ->label(__("Icon size", "sd"))
                                ->type("number")
                            ]),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Color::make("style.header.icon.background", null)
                                ->label(__("Icon background", "sd")),
                                Color::make("style.header.icon.color", null)
                                ->label(__("Icon color", "sd"))
                            ]),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Select::make("style.header.title.font", null)->options(soft_option("fonts", []))
                                ->searchable()
                                ->titleKey("title")
                                ->valueKey("name")
                                ->label(__("Title font", "sd"))
                                ->nullable(),
                                Select::make("style.header.title.heading", null)->options([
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
                                ->searchable()
                                ->titleKey("title")
                                ->valueKey("value")
                                ->label(__("Heading", "sd"))
                                ->nullable(),
                                Input::make("style.header.title.size", null)
                                ->label(__("Title font size", "sd"))
                                ->type("number"),
                            ]), 
                            Row::make(["class" => "input__row pd-5"])->children([
                                Color::make("style.header.title.color", null)
                                ->label(__("Title color", "sd")),
                                Select::make("style.header.title.align", null)->options([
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
                        Color::make("style.content.background", null)
                        ->label(__("Background", "sd")),
                        Row::make(["class" => "pd-5"])->children([
                            Radio::make("style.app.cursor", "default")->options([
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
                                Color::make("style.app.default.background", null)
                                ->label(__("List element background", "sd")),
                                Input::make("style.app.default.width", null)
                                ->label(__("List element width", "sd"))
                                ->type("number")->args([
                                    "depondsOn" =>  [
                                        "prop"    => "item.id",
                                        "value"   => ["block_grid", "slider_block"],
                                        "comparator"=> "in"
                                    ]
                                ]),
                            ]),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Color::make("style.app.default.border", null)
                                ->label(__("List element border color", "sd")),
                            ])->args([
                                "depondsOn" =>  [
                                    "prop"    => "item.id",
                                    "value"   => ["block_grid", "slider_block"],
                                    "comparator"=> "notIn"
                                ]
                            ]),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Input::make("style.app.default.logo.width", null)
                                ->label(__("App logo width", "sd"))
                                ->type("number"),
                                Input::make("style.app.default.logo.height", null)
                                ->label(__("App logo height", "sd"))
                                ->type("number"),
                                Select::make("style.app.default.logo.size", null)->options([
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
                                ->label(__("Object fit", "sd"))
                                ->nullable()
                            ]),
                            Accordion::make([
                                "title" => __("Title", "sd"),
                                "class" => "with-border mg-t-10 mg-b-5"
                            ])->slot("content", [
                                Row::make(["class" => "input__row pd-5"])->children([
                                    Select::make("style.app.default.title.font", null)->options(soft_option("fonts", []))
                                    ->searchable()
                                    ->titleKey("title")
                                    ->valueKey("name")
                                    ->label(__("Font family", "sd"))
                                    ->nullable(),
                                    Select::make("style.app.default.title.heading", null)->options([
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
                                    Color::make("style.app.default.title.color", null)
                                    ->label(__("Text color", "sd"))
                                ]),
                                Row::make(["class" => "input__row pd-5"])->children([
                                    Input::make("style.app.default.title.size", null)
                                    ->label(__("Font size", "sd"))
                                    ->type("number"),
                                    Input::make("style.app.default.title.height", null)
                                    ->label(__("Line height", "sd"))
                                    ->type("number")
                                ]),
                                Select::make("style.app.default.title.align", null)->options([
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
                                    Select::make("style.app.default.excerpt.font", null)->options(soft_option("fonts", []))
                                    ->searchable()
                                    ->titleKey("title")
                                    ->valueKey("name")
                                    ->label(__("Font family", "sd"))
                                    ->nullable(),
                                    Color::make("style.app.default.excerpt.color", null)
                                    ->label(__("Text color", "sd"))
                                ]),
                                Row::make(["class" => "input__row pd-5"])->children([
                                    Input::make("style.app.default.excerpt.size", null)
                                    ->label(__("Excerpt size", "sd"))
                                    ->type("number"),
                                    Input::make("style.app.default.excerpt.height", null)
                                    ->label(__("Line height", "sd"))
                                    ->type("number")
                                ]),
                                Select::make("style.app.default.excerpt.align", null)->options([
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
                            Accordion::make([
                                "title" => __("Meta", "sd"),
                                "class" => "with-border mg-t-10 mg-b-5"
                            ])->slot("content", [
                                Row::make(["class" => "input__row pd-5"])->children([
                                    Select::make("style.app.default.meta.font", null)->options(soft_option("fonts", []))
                                    ->searchable()
                                    ->titleKey("title")
                                    ->valueKey("name")
                                    ->label(__("Font family", "sd"))
                                    ->nullable(),
                                    Color::make("style.app.default.meta.color", null)
                                    ->label(__("Color", "sd"))
                                ]),
                                Row::make(["class" => "input__row pd-5"])->children([
                                    Input::make("style.app.default.meta.size", null)
                                    ->label(__("Font size", "sd"))
                                    ->type("number"),
                                    Input::make("style.app.default.meta.height", null)
                                    ->label(__("Line height", "sd"))
                                    ->type("number")
                                ]),
                                Select::make("style.app.default.meta.align", null)->options([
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
                                ->nullable()
                            ]),
                            Accordion::make([
                                "title" => __("System icon", "sd"),
                                "class" => "with-border mg-t-10 mg-b-5"
                            ])->slot("content", [
                                Row::make(["class" => "input__row pd-5"])->children([
                                    Input::make("style.app.default.os.size", null)
                                    ->label(__("Icon size", "sd"))
                                    ->type("number")
                                ]),
                                Row::make(["class" => "input__row pd-5"])->children([
                                    Color::make("style.app.default.os.background", null)
                                    ->label(__("Icon background", "sd")),
                                    Color::make("style.app.default.os.color", null)
                                    ->label(__("Icon color", "sd")),
                                ]),
                                Row::make(["class" => "input__row pd-5"])->children([
                                    select::make("style.app.default.os.position", "left")
                                    ->label(__("Icon position", "sd"))
                                    ->options([
                                        [
                                            "name"  => __("Left", "sd"),
                                            "value"  => "left",
                                        ],
                                        [
                                            "name"  => __("Right", "sd"),
                                            "value"  => "right",
                                        ],
                                    ])
                                ])
                            ])->args([
                                "depondsOn" =>  [
                                    "prop"    => "item.enable_os_icon",
                                    "value"   => true,
                                    "comparator"=> "=="
                                ]
                            ])
                        ])->args([
                            "depondsOn" =>  [
                                "prop"    => "item.style.app.cursor",
                                "value"   => "default",
                                "comparator"=> "=="
                            ]
                        ]),
                        Row::make()->children([Row::make(["class" => "input__row pd-5"])->children([
                            Color::make("style.app.hover.background", null)
                                ->label(__("List element background", "sd")),
                            ]),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Input::make("style.app.hover.logo.width", null)
                                ->label(__("App logo width", "sd"))
                                ->type("number"),
                                Input::make("style.app.hover.logo.height", null)
                                ->label(__("App logo height", "sd"))
                                ->type("number")
                            ]),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Color::make("style.app.hover.title.color", null)
                                ->label(__("Title color", "sd")),
                                Color::make("style.app.hover.excerpt.color", null)
                                ->label(__("Excerpt color", "sd")),
                                Color::make("style.app.hover.meta.color", null)
                                ->label(__("Meta color", "sd"))
                            ]),
                        ])->args([
                            "depondsOn" =>  [
                                "prop"    => "item.style.app.cursor",
                                "value"   => "hover",
                                "comparator"=> "=="
                            ]
                        ])
                    ])
                ])
            ]
        ];
    }
}
