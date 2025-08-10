<?php
class StatusLabel
{
    private static $config = array(
        'agreement'              => array(
            'Y' => '동의',
            'N' => '미동의',
        ),
        'agreement_provide'      => array(
            'Y' => '동의',
            'N' => '-',
        ),
        'state'                  => array(
            'Y' => '노출',
            'N' => '비노출'
        ),
        'member_site'            => array(
            1 => '하이디플',
            2 => '<img src="/@resource/images/common/log_kakako_large.png" style="width:20px;"> 카카오',
            3 => '<img src="/@resource/images/common/log_naver_large.png" style="width:20px;"> 네이버',
            4 => '구글',
            5 => '<img src="/@resource/images/common/log_facebook_large.png" style="width:20px;"> 페이스북',
        ),
        'member_status'          => array(
            'TRUE'  => '회원탈퇴',
            'FALSE' => '일반',
        ),
        'portfolio_real'         => array(
            1 => '실제',
            2 => '가상',
        ),
        'tp_recommend'           => array(
            'Y' => '추천',
            'N' => '추천안함',
        ),
        'news_category'          => array(
            1 => 'Component',
            // 220614 컴포넌트 > Component 변경
            2 => '정책동향',
            // 220614 산업동향 > 정책동향 변경
            3 => '우수사례',
        ),
        'tn_categori'            => array(
            1 => '사례',
            2 => '동향',
        ),
        'tn_industry'            => array(
            1 => '기업',
            2 => '상업시설',
            3 => '문화/공공',
            4 => '교육',
            5 => '주거/숙박',
            6 => '병원',
            7 => '교통',
            8 => '기타',
        ),
        'tn_product'             => array(
            1 => 'in-TOUCH',
            2 => '비디오월',
            3 => '아웃도어',
            4 => 'OLED',
            5 => '투명 OLED',
            6 => '사이니지',
        ),
        'field'                  => array(
            1 => '하드웨어',
            2 => '소프트웨어',
            3 => '콘텐츠',
            4 => '기구부',
            5 => '설치',
            6 => '유지보수',
        ),
        'portfolio_type'         => array(
            1 => '맞춤형',
            2 => '표준형',
        ),
        'portfolio_use'          => array(
            1 => '판매/행사',
            2 => '광고매체',
            3 => '전시',
            4 => '인테리어',
            5 => '기타',
        ),
        'portfolio_use_where'    => array(
            1 => '상가/매장',
            2 => '사무실',
            3 => '숙박/병원',
            4 => '문화/공공',
            5 => '가정',
            6 => '기타',
        ),
        //업종
        'tp_business'            => array(
            1 => '기업',
            2 => '상업시설',
            3 => '문화/공공',
            4 => '교육',
            5 => '주거/숙박',
            6 => '병원',
            7 => '교통',
            8 => '기타',
        ),
        //기술
        'tp_skill'               => array(
            1 => 'LCD',
            2 => 'OLED',
            3 => '투명OLED',
            4 => 'LED',
        ),
        // 렌탈가능여부
        'tp_rental_use'          => array(
            1 => '가능',
            2 => '불가능',
        ),
        'tp_rental_type'         => array(
            1 => '가능',
            2 => '불가능',
        ),
        'parts_type'             => array(
            2 => '기구',
            1 => '디스플레이 SET',
            //7 => '설치',
            6 => '소프트웨어',
            8 => '유지보수',
            5 => '콘텐츠',
            //4 => '케이블',
            3 => '회로 BOARD',
        ),
        'portfolio_solution'     => array(
            1 => '하드웨어',
            2 => '소프트웨어',
            3 => '콘텐츠',
            4 => '기구부',
            5 => '설치',
            6 => '유지보수',
        ),
        'portfolio_price'        => array(
            1 => '3천만원 이하',
            2 => '3천~5천만원 이하',
            3 => '5천만원~1억',
            4 => '1억 이상',
            5 => '비공개',
        ),
        'portfolio_rental_price' => array(
            1 => '2백만원 이하',
            2 => '2백~5백만원 이하',
            3 => '5백만원~1천만원 이하',
            4 => '1천만원 이상',
            5 => '비공개',
        ),
        'portfolio_business' => array(
            'E' => '엔터프라이즈',
            'B' => '소규모 비즈니스',
        ),
        'quotation_resolution'   => array(
            1 => '4K',
            2 => 'FHD',
            3 => 'HD',
        ),
        'quotation_time'         => array(
            1  => '~1분',
            5  => '5분',
            10 => '~10분',
        ),
        'quotation_informal'     => array(
            1 => '이미지',
            2 => '동영상',
        ),
        'quotation_graphics'     => array(
            1 => 'CG',
            2 => '실사',
            3 => '모두',
        ),
        'whether'                => array(
            'Y' => 'O',
            'N' => 'X',
        ),
        'yes_no'                 => array(
            1 => 'YES',
            2 => 'NO',
        ),
        'payment'                => array(
            1 => '선급',
            2 => '후급',
        ),
        'product_type'           => array(
            1 => '독립형',
            2 => '원격형',
        ),
        'rental_product_type'    => array(
            1 => '연결형',
            2 => '독립형',
        ),
        'os'                     => array(
            1 => 'Android',
            2 => 'Windows',
        ),
        'product_ratio'          => array(
            1 => '가로',
            2 => '세로',
        ),
        'display_resolution'     => array(
            1 => "HD",
            2 => "FHD",
            3 => "QHD",
            4 => "4K UHD",
            5 => "8K UHD",
        ),
        'date_en'                => array(
            '01' => 'JAN',
            '02' => 'FEB',
            '03' => 'MAR',
            '04' => 'APR',
            '05' => 'MAY',
            '06' => 'JUN',
            '07' => 'JUL',
            '08' => 'AUG',
            '09' => 'SEP',
            '10' => 'OCT',
            '11' => 'NOV',
            '12' => 'DEC',
        ),
        'tq_step'                => array(
            1 => '견적제출',
            2 => '견적',
            3 => '실사요청',
            4 => '실사',
            5 => '계약요청',
            6 => '계약',
            7 => '완료',
        ),
        'tq_step_c'              => array(
            1 => '견적요청',
            2 => '견적수신',
            3 => '진행요청',
            4 => '견적문의완료',
        ),
        'tq_step_p'              => array(
            1 => '견적요청',
            2 => '진행대기',
            3 => '진행요청',
            4 => '견적문의완료',
        ),
        'data_faq'               => array(
            1 => '자주 묻는 질문',
            2 => '일반',
            3 => '회원가입',
            4 => '파트너',
            5 => '설치 사례',
            6 => '견적 의뢰하기',
        ),
        'quotation_type'         => array(
            1 => '맞춤형',
            2 => '표준형',
        ),
        'location'               => array(
            '서울'  => '서울',
            '경기도' => '경기도',
            '전라도' => '전라도',
            '경상도' => '경상도',
            '충청도' => '충청도',
            '제주도' => '제주도',
            'ALL' => 'ALL',
        ),
        'qna_status'             => array(
            'N' => '요청완료',
            'I' => '문의중',
            'C' => '답변완료',
        ),
        'quotation_status'       => array(
            'W' => '미완료',
            'I' => '처리중',
            'D' => '처리완료',
            'S' => '숨김',
        ),
        'agreement_tab'          => array(
            1 => '이용 약관',
            2 => '개인정보처리방침 약관',
            3 => '이메일 무단 수집 거부 약관',
        ),
        'faq_type'               => array(
            '1' => '하이디플',
            '2' => '회원가입',
        ),
        'qna_category'           => array(
            'name'    => '이름',
            'phone'   => '휴대폰 번호',
            'email'   => '이메일',
            'content' => '내용',
        ),
        'qna_type'               => array(
            '1' => '홈페이지 이용',
            '2' => '견적 문의 관련',
            '3' => '파트너 등록 관련',
            '4' => '기타',
        ),
        'qna_handling'           => array(
            'N' => '미완료',
            'I' => '처리중',
            'C' => '답변완료',
            'S' => '숨김',
        ),
        'portfolio_scale'        => array(
            'E' => '엔터프라이즈',
            'B' => '소규모 비즈니스',
        ),
        'qna_partner_status'             => array(
            'N' => '미완료',
            'I' => '처리중',
            'C' => '답변완료',
            'S' => '숨김',
        ),
        'qna_partner_category'             => array(
            'company'   => '기업명',
            'name'      => '이름',
            'position'  => '직책',
            'phone'     => '휴대폰 번호',
            'email'     => '이메일',
        ),
        'mail_log_type' => array(
            1   => '견적상담 답변 전달',
            2   => '견적상담 파트너스 연결',
            3   => '문의하기 답변 전달',
            4   => '입점문의 답변 전달',
            5   => '파트너스 계정 설정',
            6   => '휴면 회원 처리 스케줄러',
            7   => '개인정보 처리 스케줄러',
            8   => '장기미사용 안내',
            9   => '비밀번호 설정',
            10  => 'OTP 인증 메일',
        ),
        'sms_log_type' => array(
            1   => '문의 등록(관리자)',
            2   => '문의 등록(고객)',
            3   => '문의 답변(고객)',
            4   => '견적 등록(관리자)',
            5   => '견적 등록(고객)',
            6   => '견적 답변(고객)',
            7   => '견적 파트너스 연결(파트너스)',
            8   => '견적 파트너스 연결(고객)',
            9   => '파트너 입점문의 인증(고객)',
            10  => '파트너 입점문의 등록(관리자)',
            11  => '파트너 입점문의 등록(고객)',
            12  => '파트너 입점문의 답변(고객)',
            13  => 'OTP(관리자)',
            14  => 'OTP(파트너스)',
            15  => '아이디(이메일) 찾기(고객)',
            16  => '비밀번호 찾기(고객)',
            17  => '회원가입 인증(파트너스)',
            18  => '회원가입 인증(고객)',
            19  => '직접발송(관리자)',
        ),
    );

    public static function get($key, $value = '')
    {
        if (empty($value)) {
            return Utils::get($key, static::$config);
        }

        return Utils::get($value, Utils::get($key, static::$config, array()));
    }

    public static function the($key, $value)
    {
        echo static::get($key, $value);
    }
}
