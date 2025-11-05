<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Application Controller Class (PHP 8.2+ Safe)
 *
 * @package     CodeIgniter
 * @subpackage  Libraries
 * @category    Libraries
 * @author      EllisLab Dev Team
 * @link        https://codeigniter.com/userguide3/general/controllers.html
 */

#[\AllowDynamicProperties] // ✅ Allow dynamic properties safely in PHP 8.2+
class CI_Controller {

    /**
     * Reference to the CI singleton
     * @var object
     */
    private static $instance;

    /**
     * Core class references — explicitly declared to prevent
     * PHP 8.2 “dynamic property” warnings.
     */
    public ?CI_Benchmark $benchmark = null;
    public ?CI_Hooks $hooks = null;
    public ?CI_Config $config = null;
    public ?CI_URI $uri = null;
    public ?CI_Router $router = null;
    public ?CI_Output $output = null;
    public ?CI_Input $input = null;
    public ?CI_Lang $lang = null;
    public ?CI_Loader $load = null;

    /**
     * Class constructor
     */
    public function __construct()
    {
        self::$instance =& $this;

        // Assign all the class objects that were instantiated by the
        // bootstrap file (CodeIgniter.php) to local class variables
        foreach (is_loaded() as $var => $class)
        {
            $this->$var =& load_class($class);
        }

        $this->load =& load_class('Loader', 'core');
        $this->load->initialize();

        log_message('info', 'Controller Class Initialized');
    }

    // --------------------------------------------------------------------

    /**
     * Get the CI singleton
     *
     * @static
     * @return  object
     */
    public static function &get_instance()
    {
        return self::$instance;
    }
}
