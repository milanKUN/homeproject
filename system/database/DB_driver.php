<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CodeIgniter Database Driver (PHP 8.2+ Compatible)
 *
 * @package     CodeIgniter
 * @subpackage  Database
 * @category    Database
 * @link        https://codeigniter.com/userguide3/database/
 */
#[\AllowDynamicProperties]
abstract class CI_DB_driver {

    /** @var string Data Source Name / connection string */
    public $dsn;
    /** @var string */
    public $username;
    /** @var string */
    public $password;
    /** @var string */
    public $hostname;
    /** @var string */
    public $database;
    /** @var string */
    public $dbdriver = 'mysqli';
    /** @var string */
    public $subdriver;
    /** @var string */
    public $dbprefix = '';
    /** @var string */
    public $char_set = 'utf8';
    /** @var string */
    public $dbcollat = 'utf8_general_ci';
    /** @var bool|mixed */
    public $encrypt = false;
    /** @var string */
    public $swap_pre = '';
    /** @var int|null */
    public $port = null;
    /** @var bool */
    public $pconnect = false;
    /** @var object|resource|bool */
    public $conn_id = false;
    /** @var object|resource|bool */
    public $result_id = false;
    /** @var bool */
    public $db_debug = false;
    /** @var float */
    public $benchmark = 0;
    /** @var int */
    public $query_count = 0;
    /** @var string */
    public $bind_marker = '?';
    /** @var bool */
    public $save_queries = true;
    /** @var array */
    public $queries = [];
    /** @var array */
    public $query_times = [];
    /** @var array */
    public $data_cache = [];
    /** @var bool */
    public $trans_enabled = true;
    /** @var bool */
    public $trans_strict = true;
    /** @var int */
    protected $_trans_depth = 0;
    /** @var bool */
    protected $_trans_status = true;
    /** @var bool */
    protected $_trans_failure = false;
    /** @var bool */
    public $cache_on = false;
    /** @var string */
    public $cachedir = '';
    /** @var bool */
    public $cache_autodel = false;
    /** @var object|null */
    public $CACHE = null;

    /** Identifier protection */
    protected $_protect_identifiers = true;
    protected $_reserved_identifiers = ['*'];
    protected $_escape_char = '`';

    // --------------------------------------------------------------------

    public function __construct($params)
    {
        if (is_array($params)) {
            foreach ($params as $key => $val) {
                $this->$key = $val;
            }
        }
        log_message('info', 'Database Driver Class Initialized');
    }

    // --------------------------------------------------------------------
    /** Initialize DB connection */
    public function initialize()
    {
        if ($this->conn_id) {
            return true;
        }

        $this->conn_id = $this->db_connect($this->pconnect);

        if (! $this->conn_id) {
            if ($this->db_debug) {
                $this->display_error('db_unable_to_connect');
            }
            return false;
        }

        return $this->db_set_charset($this->char_set);
    }

    // --------------------------------------------------------------------
    /** Default connect — overridden by drivers */
    public function db_connect() { return true; }
    public function db_pconnect() { return $this->db_connect(true); }

    // --------------------------------------------------------------------
    /** Dummy reconnect */
    public function reconnect() {}

    // --------------------------------------------------------------------
    /** Select DB — overridden by driver */
    public function db_select() { return true; }

    // --------------------------------------------------------------------
    /** Set charset safely */
    public function db_set_charset($charset)
    {
        if (method_exists($this, '_db_set_charset')) {
            return $this->_db_set_charset($charset);
        }
        return true;
    }

    // --------------------------------------------------------------------
    /** Platform */
    public function platform() { return $this->dbdriver; }

    // --------------------------------------------------------------------
    /** Escape string safely */
    protected function _escape_str($str)
    {
        return str_replace("'", "''", $str);
    }

    public function escape($str)
    {
        if (is_array($str)) {
            return array_map([$this, 'escape'], $str);
        }
        if (is_string($str)) {
            return "'" . $this->_escape_str($str) . "'";
        }
        if (is_bool($str)) {
            return $str ? 1 : 0;
        }
        if ($str === null) {
            return 'NULL';
        }
        return $str;
    }

    // --------------------------------------------------------------------
    /** Execute query — drivers must override _execute() */
    public function query($sql)
    {
        if (! $this->conn_id) {
            $this->initialize();
        }

        $time_start = microtime(true);
        $this->result_id = $this->_execute($sql);
        $time_end = microtime(true);

        $this->benchmark += $time_end - $time_start;
        $this->query_times[] = $time_end - $time_start;
        $this->queries[] = $sql;
        $this->query_count++;

        return $this->result_id;
    }

    // --------------------------------------------------------------------
    /** Dummy execute */
    protected function _execute($sql)
    {
        return false;
    }

    // --------------------------------------------------------------------
    /** Transactions */
    protected function _trans_begin() {}
    protected function _trans_commit() {}
    protected function _trans_rollback() {}

    public function trans_begin()  { return $this->_trans_begin(); }
    public function trans_commit() { return $this->_trans_commit(); }
    public function trans_rollback(){ return $this->_trans_rollback(); }

    // --------------------------------------------------------------------
    /** Close connection */
    protected function _close()
    {
        $this->conn_id = false;
    }

    public function close()
    {
        if ($this->conn_id) {
            $this->_close();
        }
    }

    // --------------------------------------------------------------------
    /** Error message */
    public function display_error($error = '', $swap = '', $native = false)
    {
        echo '<h3>Database Error</h3><p>' . htmlspecialchars($error) . '</p>';
        exit;
    }
}

// --------------------------------------------------------------------
// ✅ Compatibility bridge for PHP 8.2 / CI 3.x
// Prevents “Class CI_DB not found” in mysqli_driver.php
if (!class_exists('CI_DB', false)) {
    class CI_DB extends CI_DB_driver {}
}
