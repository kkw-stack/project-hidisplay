<?php

class Utils
{
    public static function startWith($haystack, $needle)
    {
        return strpos($haystack, $needle) === 0;
    }

    public static function is_mobile()
    {
        // FROM wp_is_mobile
        $is_mobile = false;

        if (
            !empty($_SERVER['HTTP_USER_AGENT']) && (
                strpos($_SERVER['HTTP_USER_AGENT'], 'Mobile') !== false // Many mobile devices (all iPhone, iPad, etc.)
                || strpos($_SERVER['HTTP_USER_AGENT'], 'Android') !== false
                || strpos($_SERVER['HTTP_USER_AGENT'], 'Silk/') !== false
                || strpos($_SERVER['HTTP_USER_AGENT'], 'Kindle') !== false
                || strpos($_SERVER['HTTP_USER_AGENT'], 'BlackBerry') !== false
                || strpos($_SERVER['HTTP_USER_AGENT'], 'Opera Mini') !== false
                || strpos($_SERVER['HTTP_USER_AGENT'], 'Opera Mobi') !== false
            )
            // && strpos($_SERVER['HTTP_USER_AGENT'], 'iPad') === false // IPAD PC 로 인식
        ) {
            $is_mobile = true;
        }

        // return preg_match('/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i', $_SERVER['HTTP_USER_AGENT']);

        return $is_mobile;
    }

    public static function pre($var, $var_name = '', $var_dump = false)
    {
        echo '<pre>' . ($var_name ? "{$var_name} :: " : '');
        if ($var_dump) {
            var_dump($var);
        } else {
            print_r($var);
        }
        echo '</pre>';
    }

    public static function is_jt()
    {
        return in_array(
            static::get_client_ip(),
            [
                '59.20.140.229', // JT OFFICE
                '13.125.170.97', // JT VPN IP
            ]
        );
    }

    public static function get_client_ip()
    {
        if (getenv('HTTP_CLIENT_IP')) {
            return getenv('HTTP_CLIENT_IP');
        } elseif (getenv('HTTP_X_FORWARDED_FOR')) {
            return getenv('HTTP_X_FORWARDED_FOR');
        } elseif (getenv('HTTP_X_FORWARDED')) {
            return getenv('HTTP_X_FORWARDED');
        } elseif (getenv('HTTP_FORWARDED_FOR')) {
            return getenv('HTTP_FORWARDED_FOR');
        } elseif (getenv('HTTP_FORWARDED')) {
            return getenv('HTTP_FORWARDED');
        } elseif (getenv('REMOTE_ADDR')) {
            return getenv('REMOTE_ADDR');
        }

        return '알수없음';
    }

    public static function get_site_name()
    {
        return '하이디플';
    }

    public static function showError()
    {
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);
    }

    public static function add_admin_log($msg)
    {
        Container::instance()->resolve(AdminLoggerService::class)->add($msg);
    }

    public static function check_admin_permission($menu_key = '', $is_ajax = false)
    {
        $user_id = 0;
        $user_data = null;

        try {
            $user_id = static::get_current_admin('id');
            if (empty($user_id)) {
                throw new Exception('로그인이 필요한 서비스입니다.');
            }

            // 허용 IP 체크
            $user_data = Container::instance()->resolve(AdminAuthService::class)->get_data($user_id);
            // if (!in_array(static::get_client_ip(), $user_data['allowed_ip'])) {
            //     throw new Exception('접근할 수 없는 IP 입니다.');
            // }
        } catch (Exception $e) {
            Container::instance()->resolve(AdminAuthService::class)->remove_admin_session();

            if ($is_ajax) {
                static::send_json(
                    [
                        'code' => false,
                        'msg'  => $e->getMessage(),
                    ]
                );
            } else {
                // static::page_move('/cdxmanage/login', $e->getMessage());
                static::page_move('/cdxmanage/login');
            }
        }


        if (!$is_ajax && strpos($_SERVER['REQUEST_URI'], '/cdxmanage/manager') === false) {
            // 비밀번호 변경 90일 경과 체크
            $last_updated = new DateTime($user_data['mm_pwd_last_updatedate']);

            if ($last_updated->diff(new DateTime())->days >= 90) {
                static::page_move('/cdxmanage/manager', '비밀번호 설정일이 90일을 경과했습니다. \n재설정 부탁드립니다.');
            }
        }

        try {
            if (static::get_current_admin('is_master')) {
                return true;
            }

            if (!empty($menu_key)) {
                $menus = Container::instance()->resolve(AdminAuthService::class)->get_admin_menu();

                if (is_array($menu_key)) {
                    foreach ($menu_key as $key) {
                        if (array_key_exists($key, $menus)) {
                            return true;
                        }
                    }
                } elseif (array_key_exists($menu_key, $menus)) {
                    return true;
                }

                throw new Exception('접근 권한이 없습니다.');
            }
        } catch (Exception $e) {
            if ($is_ajax) {
                static::send_json(
                    [
                        'code' => false,
                        'msg'  => $e->getMessage(),
                    ]
                );
            } else {
                static::page_back($e->getMessage());
            }
        }
    }

    public static function get_current_admin($key = '', $default = null)
    {
        $current_user = Session::get('admin_user_info');
        return (!empty($key) ? static::get($key, $current_user, $default) : $current_user);
    }

    public static function get($key, $param, $default = null)
    {
        if (is_array($param) && !empty($param) && array_key_exists($key, $param)) {
            if (!empty($param[$key])) {
                if (is_string($param[$key])) {
                    if (static::is_serialized($param[$key])) {
                        return unserialize(trim($param[$key]));
                    } else {
                        return trim($param[$key]);
                    }
                } else {
                    return $param[$key];
                }
            }
            return (is_string($default) ? trim($default) : $default);
        }

        return $default;
    }

    public static function is_serialized($data, $strict = true)
    {
        // If it isn't a string, it isn't serialized.
        if (!is_string($data)) {
            return false;
        }
        $data = trim($data);
        if ('N;' === $data) {
            return true;
        }
        if (strlen($data) < 4) {
            return false;
        }
        if (':' !== $data[1]) {
            return false;
        }
        if ($strict) {
            $lastc = substr($data, -1);
            if (';' !== $lastc && '}' !== $lastc) {
                return false;
            }
        } else {
            $semicolon = strpos($data, ';');
            $brace = strpos($data, '}');
            // Either ; or } must exist.
            if (false === $semicolon && false === $brace) {
                return false;
            }
            // But neither must be in the first X characters.
            if (false !== $semicolon && $semicolon < 3) {
                return false;
            }
            if (false !== $brace && $brace < 4) {
                return false;
            }
        }
        $token = $data[0];
        switch ($token) {
            case 's':
                if ($strict) {
                    if ('"' !== substr($data, -2, 1)) {
                        return false;
                    }
                } elseif (false === strpos($data, '"')) {
                    return false;
                }
            // Or else fall through.
            case 'a':
            case 'O':
            case 'E':
                return (bool) preg_match("/^{$token}:[0-9]+:/s", $data);
            case 'b':
            case 'i':
            case 'd':
                $end = $strict ? '$' : '';
                return (bool) preg_match("/^{$token}:[0-9.E+-]+;$end/", $data);
        }
        return false;
    }

    public static function send_json($data)
    {
        echo json_encode($data);
        exit;
    }

    public static function page_move($url = '', $msg = '')
    {
        echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8">';
        echo '<script type="text/javascript">';

        if (!empty($msg)) {
            echo 'alert("' . $msg . '");';
        }

        echo 'location.href = "' . (!empty($url) ? $url : '/') . '"';
        echo '</script>';
        exit;
    }

    public static function page_back($msg = '')
    {
        echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8">';
        echo '<script type="text/javascript">';

        if (!empty($msg)) {
            echo 'alert("' . $msg . '");';
        }

        echo 'history.back();';
        echo '</script>';
        exit;
    }

    public static function checked($value, $compare)
    {
        if ($value == $compare) {
            echo 'checked';
        }
    }

    public static function selected($value, $compare)
    {
        if ($value == $compare) {
            echo 'selected';
        }
    }

    public static function disabled($value, $compare)
    {
        if ($value == $compare) {
            echo 'disabled';
        }
    }

    public static function the($key, $param, $default = null)
    {
        echo static::get($key, $param, $default);
    }

    public static function the_highlight($key, $params, $search = '')
    {
        echo static::get_highlight($key, $params, $search);
    }

    public static function get_highlight($key, $params, $search = '')
    {
        $search = urldecode(trim($search));
        $result = static::get($key, $params, '');
        if (!empty($search)) {
            foreach (explode(' ', $search) as $tmp_search) {
                $result = preg_replace('/(' . preg_quote($tmp_search, '/') . ')/i', '<span class="jt-search--highlight">$1</span>', $result);
            }
        }
        return $result;
    }

    public static function console($var, $var_name = '')
    {
        echo '<script>console.log(' . ($var_name ? '"' . $var_name . '", ' : '') . json_encode($var) . ')</script>';
    }

    public static function the_date($key, $param, $format = 'Y-m-d')
    {
        echo static::get_date($key, $param, $format);
    }

    public static function get_date($key, $param, $format = 'Y-m-d', $use_default = true)
    {
        try {
            if (static::get($key, $param)) {
                return date($format, strtotime(static::get($key, $param)));
            } elseif ($use_default !== true) {
                return null;
            } else {
                return date($format);
            }
        } catch (Exception $e) {
            if ($use_default !== true) {
                return null;
            }

            return date($format);
        }
    }

    public static function the_checked($key, $param, $default, $compare)
    {
        echo static::get_checked($key, $param, $default, $compare);
    }

    public static function get_checked($key, $param, $default, $compare)
    {
        return (static::get($key, $param, $default) == $compare ? 'checked' : '');
    }

    public static function the_selected($key, $param, $default, $compare)
    {
        echo static::get_selected($key, $param, $default, $compare);
    }

    public static function get_selected($key, $param, $default, $compare)
    {
        return (static::get($key, $param, $default) == $compare ? 'selected' : '');
    }

    public static function the_disabled($key, $param, $default, $compare)
    {
        echo static::get_disabled($key, $param, $default, $compare);
    }

    public static function get_disabled($key, $param, $default, $compare)
    {
        return (static::get($key, $param, $default) == $compare ? 'disabled' : '');
    }

    public static function the_antispambot($email_address, $hex_encoding = 0)
    {
        echo static::get_antispambot($email_address, $hex_encoding);
    }

    public static function the_escape($key, $param, $default = null)
    {
        echo static::get_escape($key, $param, $default);
    }

    public static function get_escape($key, $param, $default = null)
    {
        $result = static::get($key, $param, $default);

        if (!empty($param[$key])) {
            if (is_string($result)) {
                return nl2br(htmlspecialchars($param[$key]));
            }
        }

        return $result;
    }

    public static function the_escape_highlight($key, $param, $search = '')
    {
        echo static::get_escape_highlight($key, $param, $search);
    }

    public static function get_escape_highlight($key, $param, $search = '')
    {
        $search = urldecode(trim($search));
        $result = static::get($key, $param, '');

        if (!empty($param[$key])) {
            if (is_string($result)) {
                $result = htmlspecialchars($param[$key]);
            }
        }

        if (!empty($search)) {
            foreach (explode(' ', $search) as $tmp_search) {
                $result = preg_replace('/(' . preg_quote($tmp_search, '/') . ')/i', '<span class="jt-search--highlight">$1</span>', $result);
            }
        }

        return $result;
    }

    public static function get_antispambot($email_address, $hex_encoding = 0)
    {
        if (!empty($email_address)) {
            $email_no_spam_address = '';
            for ($i = 0, $len = strlen($email_address); $i < $len; $i++) {
                $j = rand(0, 1 + $hex_encoding);
                if (0 == $j) {
                    $email_no_spam_address .= '&#' . ord($email_address[$i]) . ';';
                } elseif (1 == $j) {
                    $email_no_spam_address .= $email_address[$i];
                } elseif (2 == $j) {
                    $email_no_spam_address .= '%' . sprintf('%0' . 2 . 's', dechex(ord($email_address[$i])));
                }
            }

            return str_replace('@', '&#64;', $email_no_spam_address);
        }

        return $email_address;
    }

    public static function get_querystring($prefix = '?', $params = [], $remove_empty = true)
    {
        $params = ($remove_empty && !empty($params) ? array_filter($params, function ($value) {
            return !empty($value);
        }) : $params);

        $result = http_build_query($params);

        return $result ? "{$prefix}{$result}" : '';
    }

    public static function the_image($path, $size = 'full')
    {
        echo static::get_image($path, $size);
    }

    public static function get_image($path, $size = 'full')
    {
        $storageRepository = Container::instance()->resolve(StorageRepository::class);
        return $storageRepository->get($path, $size);
    }

    public static function format_file_inputs($file_input)
    {
        $res = [];

        if (is_array($file_input) && !empty($file_input)) {
            foreach ($file_input as $key => $files) {
                if (empty($files['tmp_name'])) {
                    continue;
                }

                if (!is_array($files['tmp_name'])) {
                    if (!empty($files['tmp_name']) && empty($files['error'])) {
                        $res[$key] = $files;
                    }
                    continue;
                }

                foreach (array_keys($files['tmp_name']) as $idx) {
                    if (empty($files['tmp_name'][$idx]) || !empty($files['error'][$idx])) {
                        continue;
                    }

                    if (!isset($res[$key])) {
                        $res[$key] = [];
                    }

                    $res[$key][$idx] = [
                        'name'     => $files['name'][$idx],
                        'type'     => $files['type'][$idx],
                        'tmp_name' => $files['tmp_name'][$idx],
                        'error'    => $files['error'][$idx],
                        'size'     => $files['size'][$idx],
                    ];
                }
            }
        }

        return $res;
    }

    public static function the_phone($value)
    {
        echo static::get_phone($value);
    }

    public static function get_phone($value)
    {
        return preg_replace('/(0(?:2|[0-9]{2}))([0-9]+)([0-9]{4}$)/', "$1-$2-$3", $value);
    }

    public static function is_post()
    {
        return strtolower($_SERVER['REQUEST_METHOD']) === 'post';
    }

    public static function page_num($params)
    {
        return max(1, intVal(static::get('page', $params, 1)));
    }

    public static function get_page($params, $page_name = 'page')
    {
        return max(1, intVal(static::get($page_name, $params, 1)));
    }

    public static function masking($type, $params)
    {
		$params = str_replace('-', '', $params);
		$strlen = mb_strlen($params, 'utf-8');
		$value = '';

		$hyphen = '-';

		if ($type == 'N') {
            if ($strlen == 2) {
                $value = mb_substr($params, 0, 1) . '*';
            } elseif ($strlen == 3) {
                $value = mb_substr($params, 0, 1) . '*' . mb_substr($params, 2, 1);
            } elseif ($strlen == 4) {
                $value = mb_substr($params, 0, 1) . '**' . mb_substr($params, 3, 1);
            } elseif ($strlen >= 5) {
                $value = mb_substr($params, 0, 1) . '***' . mb_substr($params, 4, $strlen);
            } else {
                trigger_error('Not a known format parametter', E_USER_NOTICE);
            }
		} else if ($type == 'P') {
            if ($strlen == 10) {
                $value = mb_substr($params, 0, 3) . "{$hyphen}***{$hyphen}" . mb_substr($params, 6, 4);
            } elseif ($strlen == 11) {
                $value = mb_substr($params, 0, 3) . "{$hyphen}****{$hyphen}" . mb_substr($params, 7, 4);
            } else {
                trigger_error('Not a known format parametter', E_USER_NOTICE);
            }
        } else if ($type == 'E') {
            if (!empty($params)) {
                $em   = explode('@', $params);
                $id = implode('@', array_slice($em, 0, count($em) - 1));
                $len  = floor(strlen($id) / 2);

                $value = substr($id, 0, $len) . str_repeat('*', $len) . "@" . end($em);
            } else {
                trigger_error('Not a known format parametter', E_USER_NOTICE);
            }
		} else {
			trigger_error('Type Error', E_USER_NOTICE);
		}

		return $value;
	}
}
