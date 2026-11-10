<?php

namespace Softdown\Classes;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class ActionsLoader{

	protected $actions;

	protected $filters;

	public function __construct() {
		$this->actions = array();
		$this->filters = array();

	}

	public function add_action( $hook, $component, $callback, $args = [] ) {
		$this->actions = $this->add( $this->actions, $hook, $component, $callback, $args );
	}

	public function add_filter( $hook, $component, $callback, $args = [] ) {
		$this->filters = $this->add( $this->filters, $hook, $component, $callback, $args );
	}

	private function add( $hooks, $hook, $component, $callback, $args ) {

		$hooks[] = array(
			'hook'      => $hook,
			'component' => $component,
			'callback'  => $callback,
			'args'		=> $args
		);

		return $hooks;

	}

	public function run() {

		 foreach ( $this->filters as $hook ) {
			 add_filter( $hook['hook'], array( $hook['component'], $hook['callback'] ), $hook['args'][0], $hook['args'][1]);
		 }
		 foreach ( $this->actions as $hook ) {
			 add_action( $hook['hook'], array( $hook['component'], $hook['callback'] ) );
		 }

	}

}
