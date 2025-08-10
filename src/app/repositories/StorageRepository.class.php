<?php
class StorageRepository
{
    private $sep;
    private $server;
    private $basedir;
    private $sizes;
    private $allowed;

    public function __construct(Config $config)
    {
        $conf = $config->get('storage');

        $this->sep = DIRECTORY_SEPARATOR;
        $this->server = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
        $this->basedir = trim($conf['basedir'], '/');
        $this->sizes = $conf['sizes'];
        $this->allowed = $conf['allowed'];
    }

    public function get($origin_file_path, $size = 'full')
    {
        if (empty($origin_file_path))
            return null;

        $full_path = implode($this->sep, array($this->server, trim($origin_file_path, '/')));

        if (file_exists($full_path)) {
            if (preg_match('/\.(gif|jpg|jpeg|png)$/i', $origin_file_path)) {
                $path_info = pathinfo($full_path);

                if (array_key_exists($size, $this->sizes)) {
                    $crop_name = $this->_get_crop_name($origin_file_path, $this->sizes[$size]);
                    $crop_full_path = implode($this->sep, array($path_info['dirname'], $crop_name));

                    if (file_exists($crop_full_path)) {
                        return str_replace($this->server, '', $crop_full_path);
                    }
                }
            }

            return str_replace($this->server, '', $full_path);
        }

        return null;
    }

    public function upload($type, $file, $forced_name = '')
    {
        $base_path = $this->_get_base_path($type);
        $unique_id = date('YmdHis');
        $unique_id = uniqid();
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = sprintf('%s.%s', $unique_id, $ext);
        $save_path = implode($this->sep, array($this->server, $base_path, $filename));
        $file_cnt = 1;

        if (empty($forced_name)) {
            while (file_exists($save_path)) {
                $filename = sprintf('%s-%s.%s', $unique_id, $file_cnt++, $ext);
                $save_path = implode($this->sep, array($this->server, trim($base_path, '/'), $filename));
            }
        } else { // 테스트용
            $filename = $forced_name;
            $save_path = implode($this->sep, array($this->server, $base_path, $filename));
        }

        if (move_uploaded_file($file['tmp_name'], $save_path)) {
            return str_replace($this->server, '', $save_path);
        }

        throw new Exception('파일 업로드에 실패했습니다');
    }

    public function crop($file, $size = false)
    {
        return;
        if ($size === false) {
            foreach ($this->sizes as $item) {
                $this->_crop($file, $item);
            }
        } elseif (array_key_exists($size, $this->sizes)) {
            $this->_crop($file, $this->sizes[$size]);
        }
    }

    public function remove($file)
    {
        $full_path = implode($this->sep, array($this->server, $file));
        $path_info = pathinfo($full_path);

        // Remove All Cropped Files
        if (!empty($this->sizes)) {
            foreach ($this->sizes as $key => $size) {
                $crop_name = $this->_get_crop_name($file, $size);
                $crop_path = implode($this->sep, array($path_info['dirname'], $crop_name));

                if (file_exists($crop_path)) {
                    @unlink($crop_path);
                }
            }
        }

        // Remove Target File
        if (file_exists($full_path)) {
            @unlink($full_path);
        }
    }

    public function validate($file)
    {
        // 서버에 설정된 값보다 큰파일을 업로드 한다면 확인
        if ($file['size'] > $this->_get_server_file_upload_size()) {
            throw new Exception("파일의 용량이 서버에 설정된 값보다 큰 파일입니다.");
        }

        // 이미지나 플래시 파일에 악성코드를 심어 업로드 하는 경우를 방지
        if (preg_match('/\.(gif|jpg|jpeg|png|swf)$/i', $file['name'])) {
            $timg = @getimagesize($file['tmp_name']);
            if (!empty($timg[2]) && ($timg[2] < 1 || $timg[2] > 16)) {
                throw new Exception(' 파일이 악성코드가 의심되는 파일입니다.');
            }
        }

        // 확장자 검사
        if (!in_array(strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)), $this->allowed)) {
            throw new Exception('파일 확장자가 허용된 확장자 파일이 아닙니다.');
        }
    }

    private function _get_server_file_upload_size()
    {
        $size = strtoupper(ini_get('upload_max_filesize'));
        $units = ['', 'K', 'M', 'G'];

        preg_match('/(\d+)\s?([KMG]?)/', $size, $matches);
        [$_, $nr, $unit] = $matches;
        $exp = array_search($unit, $units);

        return (int) $nr * pow(1024, $exp);
    }

    private function _get_base_path($type)
    {
        $real_path = implode($this->sep, array($this->server, $this->basedir, $type, date('Y'), date('m')));

        if (!file_exists($real_path)) {
            @mkdir($real_path, 0777, true);
        }

        return trim(str_replace($_SERVER['DOCUMENT_ROOT'], '', $real_path), $this->sep);
    }

    private function _crop($origin_path, $size)
    {
        $origin_full_path = implode($this->sep, array($this->server, trim($origin_path, $this->sep)));
        $mime_type = mime_content_type($origin_full_path);

        if (!in_array($mime_type, array('image/jpeg', 'image/png', 'image/gif'))) {
            return;
        }

        $origin_size = getimagesize($origin_full_path);

        $origin_width = $origin_size[0];
        $origin_height = $origin_size[1];

        if (($size['width'] == 0 || $origin_width <= $size['width']) && ($size['height'] == 0 || $origin_height <= $size['height'])) {
            return;
        }

        $is_crop = ((is_bool($size['crop']) && $size['crop']) || is_array($size['crop']));
        $path_info = pathinfo(str_replace($this->server, '', $origin_path));
        $new_filename = $this->_get_crop_name($origin_path, $size);
        $target_path = implode($this->sep, array($this->server, trim($path_info['dirname'], $this->sep), $new_filename));

        if ($is_crop) { // CROP
            $location = array('center', 'middle');
            if (is_array($size['crop'])) {
                $location[0] = !empty($size['crop'][0]) && in_array($size['crop'][0], array('left', 'center', 'right')) ? $size['crop'][0] : $location[0];
                $location[1] = !empty($size['crop'][1]) && in_array($size['crop'][1], array('top', 'middle', 'bottom')) ? $size['crop'][1] : $location[1];
            }

            $pos_x = 0;
            $pos_y = 0;
            $dst_w = min($size['width'] > 0 ? $size['width'] : $origin_width, $origin_width);
            $dst_h = min($size['height'] > 0 ? $size['height'] : $origin_height, $origin_height);

            if ($location[0] == 'center') {
                $pos_x = max(0, floor(($origin_width - $size['width']) / 2));
            } elseif ($location[0] == 'right') {
                $pos_x = max(0, $origin_width - $size['width']);
            }

            if ($location[1] == 'middle') {
                $pos_y = max(0, floor(($origin_height - $size['height']) / 2));
            } elseif ($location[1] == 'bottom') {
                $pos_y = max(0, $origin_height - $size['height']);
            }

        } else { // RESIZE
            //비율을 구함
            $size['width'] = ($size['width'] == 0 ? $origin_width : $size['width']);
            $size['height'] = ($size['height'] == 0 ? $origin_height : $size['height']);
            $ratio_w = ($size['width'] / $origin_width);
            $ratio_h = ($size['height'] / $origin_height);

            $rule = min($ratio_w, $ratio_h);

            $dst_w = intVal($rule == $ratio_w ? $size['width'] : ceil($origin_width * $rule));
            $dst_h = intVal($rule == $ratio_h ? $size['height'] : ceil($origin_height * $rule));

            $pos_x = 0;
            $pos_y = 0;
        }

        if ($mime_type == 'image/jpeg') {
            $origin_img = imagecreatefromjpeg($origin_full_path);
        } elseif ($mime_type == 'image/gif') {
            $origin_img = imagecreatefromgif($origin_full_path);
        } elseif ($mime_type == 'image/png') {
            $origin_img = imagecreatefrompng($origin_full_path);
        }

        $new_img = imagecreatetruecolor($size['crop'] ? $size['width'] : $dst_w, $size['crop'] ? $size['height'] : $dst_h);

        if ($mime_type == 'image/gif' || $mime_type == 'image/png') {
            imagecolortransparent($new_img, imagecolorallocatealpha($new_img, 0, 0, 0, 127));
            imagealphablending($new_img, false);
            imagesavealpha($new_img, true);
        }

        if ($is_crop) {
            $new_img = imageCrop(
                $origin_img,
                array(
                    'x'      => $pos_x,
                    'y'      => $pos_y,
                    'width'  => $dst_w,
                    'height' => $dst_h,
                )
            );
        } else {
            imagecopyresampled($new_img, $origin_img, $pos_x, $pos_y, 0, 0, $dst_w, $dst_h, $origin_width, $origin_height);
        }

        if ($mime_type == 'image/jpeg') {
            imagejpeg($new_img, $target_path, 96);
        } elseif ($mime_type == 'image/gif') {
            imagegif($new_img, $target_path);
        } elseif ($mime_type == 'image/png') {
            imagepng($new_img, $target_path);
        }
    }

    private function _get_crop_name($file, $size)
    {
        $path_info = pathinfo($file);
        $is_crop = ((is_bool($size['crop']) && $size['crop']) || is_array($size['crop']));
        return sprintf('%s-%s-%sx%s.%s', $path_info['filename'], $is_crop ? 'crop' : 'resize', $size['width'], $size['height'], $path_info['extension']);
    }
}
