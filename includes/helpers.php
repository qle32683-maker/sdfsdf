<?php
if (!function_exists('create_slug')) {
    function create_slug($str) {
        if (empty($str)) return '';
        $str = mb_strtolower($str, 'UTF-8');
        // Các ký tự tiếng Việt
        $unicode = array(
            'a'=>'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd'=>'đ',
            'e'=>'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i'=>'í|ì|ỉ|ĩ|ị',
            'o'=>'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u'=>'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y'=>'ý|ỳ|ỷ|ỹ|ỵ',
        );
        foreach($unicode as $nonUnicode=>$uni) {
            $str = preg_replace("/($uni)/i", $nonUnicode, $str);
        }
        // Thay ký tự đặc biệt, dấu cách bằng dấu gạch ngang
        $str = preg_replace('/[^a-zA-Z0-9\s]/', '', $str);
        $str = preg_replace('/[\s]+/', '-', trim($str));
        return $str;
    }
}

if (!function_exists('get_cat_map')) {
    function get_cat_map() {
        return [
           'dien-thoai' => 'Điện Thoại',
           'laptop'     => 'Laptop',
           'apple'      => 'Apple',
           'phu-kien'   => 'Phụ Kiện',
           'dong-ho'    => 'Đồng Hồ',
           'pc-may-in'  => 'PC, Máy in',
           'tablet'     => 'Tablet',
           'may-cu'     => 'Máy cũ',
           'sim'        => 'Sim'
        ];
    }
}
?>
