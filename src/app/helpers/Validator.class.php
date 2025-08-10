<?php
class Validator
{
    public static function email($input)
    {
        if (empty($input)) {
            throw new Exception('이메일을 입력해주세요.');
        }
        $result = filter_var($input, FILTER_VALIDATE_EMAIL);

        if (!$result) {
            throw new Exception('이메일을 다시 확인해주세요.');
        }
        return $result;
    }

    public static function password($password)
    {
        $pattern1 = '/[0-9]/';
        $pattern2 = '/[a-zA-Z]/';
        $pattern3 = '/[~!@\#$%<>^&*]/'; // 원하는 특수문자 추가 제거
        $pattern4 = '/(\w)\1\1/';

        if (preg_match($pattern4, $password)) {
            throw new Exception('비밀번호는 3회이상의 연속된 문자를 사용할 수 없습니다.');
        }

        if (!preg_match($pattern1, $password) || !preg_match($pattern2, $password) || !preg_match($pattern3, $password) || strlen($password) < 8 || strlen($password) > 50) {
            throw new Exception('영문+숫자+특수기호 8자리 이상으로 구성하여야 합니다.');
        }

        return true;
    }

    public static function phone($phone)
    {
        //전화번호 데이터에 대한 패턴 작성
        $phonePattern = '/^010-?[0-9]{4}-?[0-9]{4}$/';

        if (empty($phone)) {
            throw new Exception('휴대폰 번호를 입력해 주세요.');
        }

        //패턴 체크(유효성 검사)
        if (!preg_match($phonePattern, $phone, $match)) {
            throw new Exception('SMS수신이 가능한 휴대전화번호를 입력해 주세요.');
        }

        return $phone;
    }
}
