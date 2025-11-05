<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * URI Class (PHP 8.2+ Fixed)
 *
 * Parses URIs and determines routing
 *
 * @package     CodeIgniter
 * @subpackage  Libraries
 * @category    URI
 * @author      EllisLab Dev Team
 * @link        https://codeigniter.com/userguide3/libraries/uri.html
 */

#[\AllowDynamicProperties] // ✅ Allows dynamic properties safely
class CI_URI {

    /**
     * @var CI_Config|null Reference to Config class
     */
    public $config = null; // ✅ Declared to prevent PHP 8.2 warning

    /**
     * List of cached URI segments
     *
     * @var array
     */
    public $keyval = array();

    /**
     * Current URI string
     *
     * @var string
     */
    public $uri_string = '';

    /**
     * List of URI segments
     * Starts at 1 instead of 0.
     *
     * @var array
     */
    public $segments = array();

    /**
     * List of routed URI segments
     * Starts at 1 instead of 0.
     *
     * @var array
     */
    public $rsegments = array();

    /**
     * Permitted URI chars
     *
     * @var string
     */
    protected $_permitted_uri_chars;

    // --------------------------------------------------------------------

    public function __construct()
    {
        $this->config =& load_class('Config', 'core');

        // If query strings are enabled, we don't need to parse any segments.
        if (is_cli() OR $this->config->item('enable_query_strings') !== TRUE)
        {
            $this->_permitted_uri_chars = $this->config->item('permitted_uri_chars');

            if (is_cli())
            {
                $uri = $this->_parse_argv();
            }
            else
            {
                $protocol = $this->config->item('uri_protocol');
                empty($protocol) && $protocol = 'REQUEST_URI';

                switch ($protocol)
                {
                    case 'AUTO': // BC only
                    case 'REQUEST_URI':
                        $uri = $this->_parse_request_uri();
                        break;
                    case 'QUERY_STRING':
                        $uri = $this->_parse_query_string();
                        break;
                    case 'PATH_INFO':
                    default:
                        $uri = isset($_SERVER[$protocol])
                            ? $_SERVER[$protocol]
                            : $this->_parse_request_uri();
                        break;
                }
            }

            $this->_set_uri_string($uri);
        }

        log_message('info', 'URI Class Initialized');
    }

    // --------------------------------------------------------------------
    protected function _set_uri_string($str)
    {
        $this->uri_string = trim(remove_invisible_characters($str, FALSE), '/');

        if ($this->uri_string !== '')
        {
            if (($suffix = (string) $this->config->item('url_suffix')) !== '')
            {
                $slen = strlen($suffix);
                if (substr($this->uri_string, -$slen) === $suffix)
                {
                    $this->uri_string = substr($this->uri_string, 0, -$slen);
                }
            }

            $this->segments[0] = NULL;
            foreach (explode('/', trim($this->uri_string, '/')) as $val)
            {
                $val = trim($val);
                $this->filter_uri($val);
                if ($val !== '')
                {
                    $this->segments[] = $val;
                }
            }
            unset($this->segments[0]);
        }
    }

    // --------------------------------------------------------------------
    protected function _parse_request_uri()
    {
        if (!isset($_SERVER['REQUEST_URI'], $_SERVER['SCRIPT_NAME']))
        {
            return '';
        }

        $uri = parse_url('http://dummy'.$_SERVER['REQUEST_URI']);
        $query = isset($uri['query']) ? $uri['query'] : '';
        $uri = isset($uri['path']) ? $uri['path'] : '';

        if (isset($_SERVER['SCRIPT_NAME'][0]))
        {
            if (strpos($uri, $_SERVER['SCRIPT_NAME']) === 0)
            {
                $uri = (string) substr($uri, strlen($_SERVER['SCRIPT_NAME']));
            }
            elseif (strpos($uri, dirname($_SERVER['SCRIPT_NAME'])) === 0)
            {
                $uri = (string) substr($uri, strlen(dirname($_SERVER['SCRIPT_NAME'])));
            }
        }

        if (trim($uri, '/') === '' && strncmp($query, '/', 1) === 0)
        {
            $query = explode('?', $query, 2);
            $uri = $query[0];
            $_SERVER['QUERY_STRING'] = isset($query[1]) ? $query[1] : '';
        }
        else
        {
            $_SERVER['QUERY_STRING'] = $query;
        }

        parse_str($_SERVER['QUERY_STRING'], $_GET);

        if ($uri === '/' OR $uri === '')
        {
            return '/';
        }

        return $this->_remove_relative_directory($uri);
    }

    // --------------------------------------------------------------------
    protected function _parse_query_string()
    {
        $uri = isset($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : @getenv('QUERY_STRING');

        if (trim($uri, '/') === '')
        {
            return '';
        }
        elseif (strncmp($uri, '/', 1) === 0)
        {
            $uri = explode('?', $uri, 2);
            $_SERVER['QUERY_STRING'] = isset($uri[1]) ? $uri[1] : '';
            $uri = $uri[0];
        }

        parse_str($_SERVER['QUERY_STRING'], $_GET);
        return $this->_remove_relative_directory($uri);
    }

    // --------------------------------------------------------------------
    protected function _parse_argv()
    {
        $args = array_slice($_SERVER['argv'], 1);
        return $args ? implode('/', $args) : '';
    }

    // --------------------------------------------------------------------
    protected function _remove_relative_directory($uri)
    {
        $uris = array();
        $tok = strtok($uri, '/');
        while ($tok !== FALSE)
        {
            if ((!empty($tok) OR $tok === '0') && $tok !== '..')
            {
                $uris[] = $tok;
            }
            $tok = strtok('/');
        }

        return implode('/', $uris);
    }

    // --------------------------------------------------------------------
    public function filter_uri(&$str)
    {
        if (!empty($str) && !empty($this->_permitted_uri_chars)
            && !preg_match('/^['.$this->_permitted_uri_chars.']+$/i'.(UTF8_ENABLED ? 'u' : ''), $str))
        {
            show_error('The URI you submitted has disallowed characters.', 400);
        }
    }

    // --------------------------------------------------------------------
    public function segment($n, $no_result = NULL)
    {
        return isset($this->segments[$n]) ? $this->segments[$n] : $no_result;
    }

    public function rsegment($n, $no_result = NULL)
    {
        return isset($this->rsegments[$n]) ? $this->rsegments[$n] : $no_result;
    }

    public function segment_array()
    {
        return $this->segments;
    }

    public function rsegment_array()
    {
        return $this->rsegments;
    }

    public function total_segments()
    {
        return count($this->segments);
    }

    public function total_rsegments()
    {
        return count($this->rsegments);
    }

    public function uri_string()
    {
        return $this->uri_string;
    }

    public function ruri_string()
    {
        return ltrim(load_class('Router', 'core')->directory, '/').implode('/', $this->rsegments);
    }
}
