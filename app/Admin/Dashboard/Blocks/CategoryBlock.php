<?php

namespace Softdown\Admin\Dashboard\Blocks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

use Softdown\Admin\Dashboard\Fields\Accordion;
use Softdown\Admin\Dashboard\Fields\Checkbox;
use Softdown\Admin\Dashboard\Fields\Color;
use Softdown\Admin\Dashboard\Fields\Icon;
use Softdown\Admin\Dashboard\Fields\Input;
use Softdown\Admin\Dashboard\Fields\Radio;
use Softdown\Admin\Dashboard\Fields\Row;
use Softdown\Admin\Dashboard\Fields\Select;

/**
 * Category Block Class
 */
class CategoryBlock extends BaseBlock
{
    protected $id = "block_category";
    // protected $name = __("Category block", "sd");
    protected $width = "f-col-12";

    public function fields()
    {
        return [
            "id"        => $this->id,
            "class"     => $this->width,
            "title"     => __("Category block", "sd"),
            "preview"   => get_template_directory_uri(  ) . '/app/Admin/assets/images/'.$this->id.'.svg',
            "fields"    => [
                Input::make("id")->type("hidden")->value($this->id),
                Input::make("name")->type("hidden")->value(__("Category block", "sd")),
                Input::make("key")->type("hidden"),
                Input::make("post_type")->type("hidden")->value("post"),
                Input::make("title")
                ->label(__("Title", "sd")),
                Row::make(["class" => "input__row"])->children([ 
                    Select::make("categories", null)
                    ->label(__("Category", "sd"))
                    ->options($this->getCategories("all"))
                    ->titleKey("name")
                    ->valueKey("id")
                    ->searchable()
                    ->multiple()
                    ->nullable(),
                    Select::make("display", "box")
                    ->label(__("Display", "sd"))
                    ->options([
                        [
                            "name"  => "list",
                            "title" => __("List", "sd")
                        ],
                        [
                            "name"  => "box",
                            "title" => __("Box", "sd")
                        ],
                    ])
                    ->titleKey("title")
                    ->valueKey("name")
                    ->nullable()
                ]),
                Row::make(["class" => "sd-grid f-col-4 mg-t-20 mg-b-20"])->children([
                    Checkbox::make("posts_count", true)
                    ->label(__("Show posts count", "sd")),
                    Checkbox::make("show_icon", true)
                    ->label(__("Show category icon", "sd")),
                    Checkbox::make("show_childs", true)
                    ->label(__("Show category childrens", "sd")),
                    Checkbox::make("show_child_icon", true)
                    ->label(__("Show children icon", "sd"))->args([
                        "depondsOn" =>  [
                            "prop"    => "item.show_childs",
                            "value"   => true,
                            "comparator"=> "=="
                        ]
                    ]),
                ]),
                Row::make(["class" => "input__row"])->children([
                    Input::make("childs_number", 3)
                    ->label(__("How many childrens to show?", "sd"))
                    ->type("number")
                    ->args([
                        "depondsOn" =>  [
                            "prop"    => "item.show_childs",
                            "value"   => true,
                            "comparator"=> "=="
                        ],
                        "min"   => 2
                    ])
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
                                Icon::make("style.header.icon.code")
                                ->label(__("Icon", "sd")),
                                Input::make("style.header.icon.size", null)
                                ->label(__("Icon size", "sd"))
                                ->type("number"),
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
                                Input::make("style.header.title.size", null)
                                ->label(__("Title font size", "sd"))
                                ->type("number"),
                                Color::make("style.header.title.color", null)
                                ->label(__("Title color", "sd"))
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
                        "title" => __("Parent category style", "sd"),
                        "class" => "with-border mg-t-10 mg-b-5"
                    ])->slot("content", [
                        Row::make(["class" => "pd-5"])->children([
                            Radio::make("style.parent.state", "default")->options([
                                ["name" => __("Default state", "sd"), "value" => "default"],
                                ["name" => __("Hover state", "sd"), "value" => "hover"]
                            ])
                            ->args([
                                "class" => "f-col-6 mg-auto large"
                            ])
                            ->label(__("Cursor state", "sd")),
                        ]),
                        Row::make()->children([
                            Color::make("style.parent.default.background", null)
                            ->label(__("Category background", "sd")),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Color::make("style.parent.default.icon.color", null)
                                ->label(__("Icon color", "sd")),
                                Input::make("style.parent.default.icon.size", null)
                                ->label(__("Icon size", "sd"))
                                ->type("number"),
                            ])->args([
                                "depondsOn" =>  [
                                    "prop"    => "item.show_icon",
                                    "value"   => true,
                                    "comparator"=> "=="
                                ]
                            ]),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Select::make("style.parent.default.font.family", null)->options(soft_option("fonts", []))
                                ->searchable()
                                ->titleKey("title")
                                ->valueKey("name")
                                ->label(__("Text font", "sd")),
                                Color::make("style.parent.default.text.color", null)
                                ->label(__("Text color", "sd")),
                                Input::make("style.parent.default.text.size", null)
                                ->label(__("Font size", "sd"))
                                ->type("number"),
                            ]),
                        ])->args([
                            "depondsOn" =>  [
                                "prop"    => "item.style.parent.state",
                                "value"   => "default",
                                "comparator"=> "=="
                            ]
                        ]),
                        Row::make()->children([
                            Color::make("style.parent.hover.background", null)
                            ->label(__("Category background", "sd")),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Color::make("style.parent.hover.icon.color", null)
                                ->label(__("Icon color", "sd")),
                                Input::make("style.parent.hover.icon.size", null)
                                ->label(__("Icon size", "sd"))
                                ->type("number"),
                            ]),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Color::make("style.parent.hover.text.color", null)
                                ->label(__("Text color", "sd")),
                                Input::make("style.parent.hover.text.size", null)
                                ->label(__("Font size", "sd"))
                                ->type("number"),
                            ]),
                        ])->args([
                            "depondsOn" =>  [
                                "prop"    => "item.style.parent.state",
                                "value"   => "hover",
                                "comparator"=> "=="
                            ]
                        ])
                    ]),
                    Accordion::make([
                        "title" => __("Childrens category style", "sd"),
                        "class" => "with-border mg-t-10 mg-b-5"
                    ])->slot("content", [
                        Row::make(["class" => "pd-5"])->children([
                            Radio::make("style.children.state", "default")->options([
                                ["name" => __("Default state", "sd"), "value" => "default"],
                                ["name" => __("Hover state", "sd"), "value" => "hover"]
                            ])
                            ->args([
                                "class" => "f-col-6 mg-auto large"
                            ])
                            ->label(__("Menu item state", "sd")),
                        ]),
                        Row::make()->children([
                            Color::make("style.children.default.background", null)
                            ->label(__("Category background", "sd")),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Color::make("style.children.default.icon.color", null)
                                ->label(__("Icon color", "sd")),
                                Input::make("style.children.default.icon.size", null)
                                ->label(__("Icon size", "sd"))
                                ->type("number"),
                            ])->args([
                                "depondsOn" =>  [
                                    "prop"    => "item.show_child_icon",
                                    "value"   => true,
                                    "comparator"=> "=="
                                ]
                            ]),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Select::make("style.children.text.font.family", null)->options(soft_option("fonts", []))
                                ->searchable()
                                ->titleKey("title")
                                ->valueKey("name")
                                ->label(__("Text font", "sd")),
                                Color::make("style.children.default.text.color", null)
                                ->label(__("Text color", "sd")),
                                Input::make("style.children.default.text.size", null)
                                ->label(__("Font size", "sd"))
                                ->type("number"),
                            ]),
                        ])->args([
                            "depondsOn" =>  [
                                "prop"    => "item.style.children.state",
                                "value"   => "default",
                                "comparator"=> "=="
                            ]
                        ]),
                        Row::make()->children([
                            Color::make("style.children.hover.background", null)
                            ->label(__("Category background", "sd")),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Color::make("style.children.hover.icon.color", null)
                                ->label(__("Icon color", "sd")),
                                Input::make("style.children.hover.icon.size", null)
                                ->label(__("Icon size", "sd"))
                                ->type("number"),
                            ]),
                            Row::make(["class" => "input__row pd-5"])->children([
                                Color::make("style.children.hover.text.color", null)
                                ->label(__("Text color", "sd")),
                                Input::make("style.children.hover.text.size", null)
                                ->label(__("Font size", "sd"))
                                ->type("number"),
                            ]),
                        ])->args([
                            "depondsOn" =>  [
                                "prop"    => "item.style.children.state",
                                "value"   => "hover",
                                "comparator"=> "=="
                            ]
                        ])
                    ])->args([
                        "depondsOn" =>  [
                            "prop"    => "item.show_childs",
                            "value"   => true,
                            "comparator"=> "=="
                        ]
                    ]),
                ])
            ]
        ];
    }
}
