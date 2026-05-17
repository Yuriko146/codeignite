<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CI_Controller {

	private static $instance;

	public $load;

	public function __construct()
	{
		self::$instance =& $this;

		foreach (is_loaded() as $var => $class)
		{
			$this->$var =& load_class($class);
		}

		$this->load =& load_class('Loader', 'core');
		$this->load->initialize();
		log_message('info', 'Controller Class Initialized');
	}

	public static function &get_instance()
	{
		return self::$instance;
	}

}

class CI_Model {

	public function __construct()
	{
		log_message('info', 'Model Class Initialized');
	}

	public function __get($key)
	{
		$CI =& get_instance();
		return $CI->$key;
	}

}