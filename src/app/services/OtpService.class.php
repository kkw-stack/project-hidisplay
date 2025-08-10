<?php
class OtpService
{
    private $otpRepository;
    private $sendService;
    private $encryptService;

    public function __construct(OtpRepository $otpRepository, SendService $sendService, EncryptService $encryptService)
    {
        $this->otpRepository = $otpRepository;
        $this->sendService = $sendService;
        $this->encryptService = $encryptService;
    }

    public function send($phone, $target = '')
    {
        $number = rand(1000, 9999);
        $phone = str_replace('-', '', $phone);
        $msg = '[' . Utils::get_site_name() . '] 모바일 인증 코드는 [' . $number . ']입니다. "타인 노출 금지"';

        if ('inquiry' === $target) {
            $category = 9;
        } elseif ('admin' === $target) {
            $category = 13;
        } elseif ('partner' === $target) {
            $category = 14;
        } elseif ('idcheck' === $target) {
            $category = 15;
        } elseif ('passwordcheck' == $target) {
            $category = 16;
        } elseif ('partnerjoin' == $target) {
            $category = 17;
        } elseif ('clientjoin' == $target) {
            $category = 18;
        }

        $result = $this->sendService->send_sms($msg, $phone, '', '', '', '', '', '', '', $category);

        if ($result) {
            $this->otpRepository->insert(
                array(
                    'tpc_phone'   => $this->encryptService->encode($phone),
                    'tpc_number'  => $number,
                    'tpc_regdate' => $this->otpRepository->call('now'),
                )
            );
        }

        return true;
    }

    public function send_email($params)
    {   
        $number = rand(1000, 9999);
        $phone = str_replace('-', '', Utils::get('phone', $params));

        $content = $this->sendService->get_template_authentication_otp(Utils::get('email', $params), $number);

        $result = $this->sendService->send_public_mail(Utils::get('email', $params), 10, '[하이디플] OTP 인증 코드', $content);

        if ($result) {
            $this->otpRepository->insert(
                array(
                    'tpc_phone'   => $this->encryptService->encode($phone),
                    'tpc_number'  => $number,
                    'tpc_regdate' => $this->otpRepository->call('now'),
                )
            );
        }

        return true;
    }

    public function verify($params)
    {
        if (!Utils::get('phone', $params) || !Utils::get('certify', $params)) {
            throw new Exception('잘못된 접근입니다.');
        }

        $phone = $this->encryptService->encode(str_replace('-', '', $params['phone']));
        $code = Utils::get('certify', $params);

        $result = $this->otpRepository->get_by_code($phone) == $code;

        if (!$result) {
            throw new Exception('인증번호가 올바르지 않습니다.');
        }

        return true;
    }

    public function get_admin_main_statics($start, $end)
    {
        $result = $this->otpRepository->get_statics_by_period($start, $end);

        return $result;
    }
}
