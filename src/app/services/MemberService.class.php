<?php

class MemberService
{
    private $memberRepository;
    private $withDrawRepository;
    private $encryptService;

    public function __construct(MemberRepository $memberRepository, WithDrawRepository $withDrawRepository, EncryptService $encryptService)
    {
        $this->memberRepository = $memberRepository;
        $this->withDrawRepository = $withDrawRepository;
        $this->encryptService = $encryptService;
    }

    public function get_admin_main_statics($start_date, $end_date)
    {
        return $this->memberRepository->get_registered_count_by_period($start_date, $end_date);
    }

    public function search($params, $paging)
    {
        if (!empty($params['search']) && !empty($params['search_category'])) {
            if ($params['search_category'] != 'tm_name') {
                $params['search'] = $this->encryptService->encode($params['search']);
            }
        }

        $result = $this->memberRepository->search($params, $paging);

        if (Utils::get(0, $result, [])) {
            $result[0] = array_map(function ($data) {
                if ($data['tm_isDel'] == 'TRUE') {
                    $tmp_data = $this->withDrawRepository->get($data['tm_seq']);

                    if (!empty($tmp_data)) {
                        $data['tm_name'] = $tmp_data['tm_name'];
                        $data['tm_email'] = $tmp_data['tm_email'];
                        $data['tm_sns_id'] = $tmp_data['tm_sns_id'];
                        $data['tm_phone'] = $tmp_data['tm_phone'];
                        $data['tm_company_name'] = $tmp_data['tm_company_name'];
                        $data['tm_business_number'] = $tmp_data['tm_business_number'];
                        $data['tm_company_represent_name'] = $tmp_data['tm_company_represent_name'];
                        $data['tm_industry'] = $tmp_data['tm_industry'];
                        $data['tm_position'] = $tmp_data['tm_position'];

                        $data['tm_business_number'] = $this->encryptService->decode($data['tm_business_number']);
                    } else {
                        $data['tm_name'] = '-';
                        $data['tm_sns_id'] = '-';
                        $data['tm_company_name'] = '-';
                        $data['tm_business_number'] = '-';
                        $data['tm_company_represent_name'] = '-';
                        $data['tm_industry'] = '-';
                        $data['tm_position'] = '-';
                    }
                }

                $data['tm_email'] = $this->encryptService->decode($data['tm_email']);
                $data['tm_phone'] = $this->encryptService->decode($data['tm_phone']);

                return $data;
            }, $result[0]);
        } else {
            // 탈퇴회원 tbl_member_withdraw_collab 조회
            if (Utils::get('menu_type', $params) == 'member') {
                $result = $this->withDrawRepository->search($params, $paging);

                $result[0] = array_map(function ($data) {
                    $data['tm_isDel'] = 'TRUE'; 
                    $data['tm_email'] = $this->encryptService->decode($data['tm_email']);
                    $data['tm_phone'] = $this->encryptService->decode($data['tm_phone']);

                    return $data;
                }, $result[0]);
            }
        }

        return $result;
    }

    public function update_user_password($seq)
    {
        $new_password = $this->encryptService->random(8);

        $this->memberRepository->update([
            'tm_password' => $this->encryptService->hash($new_password),
            'tm_reseted'  => $this->memberRepository->now(),
        ], $seq);

        return $new_password;
    }

    public function get_user_by_name_phone($params)
    {
        $result = $this->memberRepository->get_by_name_phone([
            'name'  => Utils::get('name', $params),
            'phone' => [
                $this->encryptService->encode(Utils::get('phone', $params)),
                $this->encryptService->encode(Utils::get_phone(Utils::get('phone', $params))),
                $this->encryptService->encode(str_replace('-', '', Utils::get_phone(Utils::get('phone', $params)))),
            ],
        ]);

        if (Utils::get('tm_seq', $result)) {
            return $this->get_data(Utils::get('tm_seq', $result));
        }

        return null;
    }

    public function get_data($id)
    {
        $result = $this->memberRepository->get($id);

        if ($result) {
            if ($result['tm_isDel'] == 'TRUE') {
                $tmp_user = $this->withDrawRepository->get($result['tm_seq']);

                if ($tmp_user) {
                    $result['tm_name'] = $tmp_user['tm_name'];
                    $result['tm_email'] = $tmp_user['tm_email'];
                    $result['tm_phone'] = $tmp_user['tm_phone'];
                    $result['tm_company_name'] = $tmp_user['tm_company_name'];
                    $result['tm_business_number'] = $tmp_user['tm_business_number'];
                    $result['tm_company_represent_name'] = $tmp_user['tm_company_represent_name'];
                    $result['tm_industry'] = $tmp_user['tm_industry'];
                    $result['tm_position'] = $tmp_user['tm_position'];
                    $result['tm_withdraw_date'] = $tmp_user['tm_withdraw_date'];
                    $result['tm_withdraw_type'] = $tmp_user['tm_withdraw_type'];
                    $result['tm_withdraw_memo'] = $tmp_user['tm_withdraw_memo'];
                } else {
                    $result['tm_name'] = '-';
                    $result['tm_email'] = '-';
                    $result['tm_sns_id'] = '-';
                    $result['tm_phone'] = '-';
                    $result['tm_company_name'] = '-';
                    $result['tm_business_number'] = '-';
                    $result['tm_company_represent_name'] = '-';
                    $result['tm_industry'] = '-';
                    $result['tm_position'] = '-';
                }
            }

            $result['tm_business_number'] = $this->encryptService->decode(($result['tm_business_number']));
            $result['tm_email'] = $this->encryptService->decode($result['tm_email']);
            $result['tm_phone'] = $this->encryptService->decode($result['tm_phone']);
        }

        return $result;
    }

    public function get_user_by_name_email_phone($params)
    {
        $email = $this->encryptService->encode(Utils::get('email', $params));

        $member = $this->memberRepository->get_by_email($email);

        if (Utils::get('tm_seq', $member)) {
            $member = $this->get_data(Utils::get('tm_seq', $member));

            if (Utils::get_phone(Utils::get('phone', $params)) != Utils::get_phone(Utils::get('tm_phone', $member))) {
                return null;
            }

            if (Utils::get('name', $params) != Utils::get('tm_name', $member)) {
                return null;
            }

            return $member;
        }

        return null;
    }

    public function get_general_member_count($params)
    {
        if (!empty($params['search']) && !empty($params['search_category'])) {
            if ($params['search_category'] != 'tm_name') {
                $params['search'] = $this->encryptService->encode($params['search']);
            }
        }

        return $this->memberRepository->get_member_count($params);
    }
}
