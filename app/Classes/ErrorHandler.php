<?php

namespace Softdown\Classes;

class ErrorHandler{

	private $errors = [];

	function __construct(){

	}

	/**
	 * Push array to the array
	 */
	public function add($error)
	{
		if($error){
			$this->errors[] = $error;
		}
	}

	/**
	 * Return all $errors
	 */
	public function all(){
		return $this->errors;
	}

	/**
	 * Check if errors not empty
	 */
	public function hasError()
	{
		return !empty($this->errors);
	}

	/**
	 * Check if errors not empty
	 */
	public function notEmpty()
	{
		return $this->hasError();
	}

	/**
	 * Check if errors not empty
	 */
	public function isNotEmpty()
	{
		return $this->hasError();
	}

	/**
	 * Check if errors are empty
	 */
	public function empty()
	{
		return !$this->notEmpty();
	}

	/**
	 * Check if errors are empty
	 */
	public function isEmpty()
	{
		return !$this->notEmpty();
	}

	/**
	 * Get last Error
	 */
	public function last()
	{
		return end($this->errors);
	}

	/**
	 * Get last Error
	 */
	public function clear()
	{
		$this->errors = [];
	}
}