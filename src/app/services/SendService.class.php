<?php
class SendService
{
    private $mailLogRepository;
    private $smsLogRepository;
    private $mail_config;
    private $sms_config;

    private $curl;
    private $domain;

    public function __construct(MailLogRepository $mailLogRepository, SmsLogRepository $smsLogRepository, CurlWrapper $curl, Config $config)
    {
        $this->mailLogRepository = $mailLogRepository;
        $this->smsLogRepository  = $smsLogRepository;

        $this->curl = $curl;
        $this->curl->addOption(CURLOPT_RETURNTRANSFER, true);
        $this->curl->addOption(CURLOPT_SSL_VERIFYPEER, false);

        $this->domain = $config->get('domain');

        $this->mail_config = $config->get('mail');
        $this->mail_config['reply'] = (!empty($this->mail_config['reply']) ? $this->mail_config['reply'] : $this->mail_config['from']);

        $this->sms_config = $config->get('sms');
        $this->sms_config['base_url'] = 'https://apis.aligo.in';
    }

    public function send_admin_mail($to_mail, $type, $title, $content, $files = array(), $sender_name = '하이디플')
    {
        if (!Utils::get_current_admin('id'))
            throw new Exception('잘못된 접근입니다.');

        try {
            $result = $this->send_mail($to_mail, $type, $title, $content, $files, $sender_name);

            if ($result) {
                return $result;
            } else {
                throw new Exception('Unknown Error');
            }
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function send_public_mail($to_mail, $type, $title, $content, $files = array(), $sender_name = '하이디플', $log = true)
    {
        try {
            $result = $this->send_mail($to_mail, $type, $title, $content, $files, $sender_name, $log);

            if ($result) {
                return $result;
            } else {
                throw new Exception('Unknown Error');
            }
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function send_sms(
        $msg,
        // 메세지 내용 : euc-kr로 치환이 가능한 문자열만 사용하실 수 있습니다. (이모지 사용불가능)
        $receiver,
        // 수신번호
        $msg_type = '',
        //  SMS, LMS, MMS등 메세지 타입을 지정
        // ※ msg_type 미지정시 글자수/그림유무가 판단되어 자동변환됩니다. 단, 개행문자/특수문자등이 2Byte로 처리되어 SMS 가 LMS로 처리될 가능성이 존재하므로 반드시 msg_type을 지정하여 사용하시기 바랍니다.
        $subject = '',
        //  LMS, MMS 제목 (미입력시 본문중 44Byte 또는 엔터 구분자 첫라인)
        $sender = '',
        // 발신번호(API 등록 필요)
        $rdate = '',
        // 예약일자 - 20161004 : 2016-10-04일기준
        $rtime = '',
        // 예약시간 - 1930 : 오후 7시30분
        // $destination = '', // 수신인 %고객명% 치환
        $image = '',
        // MMS 이미지 파일 위치 (저장된 경로)
        $testmode_yn = false, // Y 인경우 실제문자 전송X , 자동취소(환불) 처리
        // SMS 유형
        $category = null
    )
    {
        /**** Response 항목 안내 ****
        // result_code : 전송성공유무 (성공:1 / 실패: -100 부터 -999)
        // message : success (성공시) / reserved (예약성공시) / 그외 (실패상세사유가 포함됩니다)
        // msg_id : 메세지 고유ID = 고유값을 반드시 기록해 놓으셔야 sms_list API를 통해 전화번호별 성공/실패 유무를 확인하실 수 있습니다
        // error_cnt : 에러갯수 = receiver 에 포함된 전화번호중 문자전송이 실패한 갯수
        // success_cnt : 성공갯수 = 이동통신사에 전송요청된 갯수
        // msg_type : 전송된 메세지 타입 = SMS / LMS / MMS (보내신 타입과 다른경우 로그로 기록하여 확인하셔야 합니다)
        /**** Response 예문 끝 ****/

        if ($msg_type == 'LMS' && empty($subject)) {
            $subject = Utils::get_site_name();
        }

        $data = array(
            'user_id'     => $this->sms_config['user_id'],
            'key'         => $this->sms_config['key'],
            'msg'         => stripslashes($msg),
            'receiver'    => str_replace('-', '', $receiver),
            'sender'      => str_replace('-', '', $sender ?: $this->sms_config['sender']),
            'msg_type'    => $msg_type,
            'subject'     => $subject,
            'image'       => $image,
            'rdate'       => $rdate,
            'rtime'       => $rtime,
            'testmode_yn' => ($testmode_yn ? 'Y' : 'N'),
        );

        $result = $this->curl->post($this->sms_config['base_url'] . '/send/', $data);

        $result = json_decode($result, true);

        if (Utils::get('result_code', $result) == 1) {
            $this->add_sms_log(Utils::get_current_admin('id'), $data['receiver'], $category, $data['msg'], $result['msg_type'], 'OK', Utils::get('message', $result));
            
            return true;
        } else {
            $this->add_sms_log(Utils::get_current_admin('id'), $data['receiver'], null, $data['msg'], null, 'ERR', Utils::get('message', $result));

            throw new Exception(Utils::get('message', $result));
        }
    }

    public function cancel_sms($msg_id)
    {
        /**** Response 항목 안내 ****
        // result_code : 전송성공유무 (성공:1 / 실패: -100 부터 -999)
        // message : 실패시 상세사유 내용이 포함됩니다
        // cancel_date : 취소일자
        /**** Response 예문 끝 ****/

        /*** 에러코드 ****
        -801 : 메세지ID 미입력
        -802 : 메세지ID 오류
        -803 : 예약대기중인 문자 없음
        -804 : 발송 5분전까지만 취소가능
        -805 : 전송완료로 취소불가
        -809 : 기타오류
        /*****/

        $data = array(
            'user_id' => $this->sms_config['user_id'],
            'key'     => $this->sms_config['key'],
            'mid'     => $msg_id,
        );

        $result = $this->curl->post($this->sms_config['base_url'] . '/cancel/', $data);
        $result = json_decode($result, true);

        if (Utils::get('result_code', $result) == 1) {
            return true;
        } else {
            throw new Exception(Utils::get('message', $result));
        }
    }

    public function get_template_create_partner($email, $code)
    {
        $domain = $this->domain;
        $template_path = Template::get('mails/create_partner.php');

        ob_start();
        include $template_path;
        $result = ob_get_clean();

        return $result;
    }


    public function get_template_answer_quotation($name, $created, $answer)
    {
        $domain = $this->domain;
        $template_path = Template::get('mails/answer_quotation.php');

        ob_start();
        include $template_path;
        $result = ob_get_clean();

        return $result;
    }

    public function get_template_answer_qna($data)
    {
        $domain = $this->domain;
        $template_path = Template::get('mails/answer_qna.php');

        ob_start();
        include $template_path;
        $result = ob_get_clean();

        return $result;
    }

    public function get_template_answer_qna_partner($data)
    {
        $domain = $this->domain;
        $template_path = Template::get('mails/answer_qna_partner.php');

        ob_start();
        include $template_path;
        $result = ob_get_clean();

        return $result;
    }

    public function get_template_connect_partner($data)
    {
        $domain = $this->domain;
        $template_path = Template::get('mails/quotation_connect_partner.php');

        ob_start();
        include $template_path;
        $result = ob_get_clean();

        return $result;
    }

    public function get_template_authentication_otp($email, $number)
    {
        $domain = $this->domain;
        $template_path = Template::get('mails/authentication_otp.php');

        ob_start();
        include $template_path;
        $result = ob_get_clean();

        return $result;
    }

    public function send_reset_password($member, $new_password) {
        $domain = $this->domain;
        $template_path = Template::get('mails/reset_password.php');

        ob_start();
        include $template_path;
        $content = ob_get_clean();

        return $this->send_public_mail(Utils::get('tm_email', $member), 9, '하이디플 비밀번호 설정하기', $content);
        
        return 1;
    }

    private function add_mail_log($email, $user_id = null, $type = null, $title, $content, $status, $msg, $log = '')
    {
        $this->mailLogRepository->insert(
            array(
                'tms_email'     => $email,
                'tms_mmseq'     => $user_id,
                'tms_type'      => $type,
                'tms_title'     => $title,
                'tms_content'   => $content,
                'tms_status'    => $status,
                'tms_message'   => $msg,
                'tms_log'       => $log,
                'tms_regdate'   => $this->mailLogRepository->call('now'),
            )
        );
    }

    private function add_sms_log($user_id = null, $phone, $category = null, $content, $type, $result, $msg)
    {
        $this->smsLogRepository->insert(
            array(
                'author'    => $user_id,
                'phone'     => Utils::get_phone($phone),
                'category'  => $category,
                'content'   => $content,
                'type'      => $type,
                'result'    => $result,
                'message'   => $msg,
                'regdate'   => $this->smsLogRepository->call('now'),
            )
        );
    }

    public function send_mail($to_mail, $type, $title, $content, $files, $sender_name, $log = true)
    {   
        $mailer = new PHPMailer(true);
        $to_mail = array_filter(is_array($to_mail) ? $to_mail : explode(';', $to_mail));

        if (empty($to_mail)) {
            return false;
        }

        $mailer->isSMTP();
        $mailer->CharSet = 'UTF-8';
        $mailer->SMTPDebug = true;
        $mailer->Debugoutput = 'html';
        $mailer->Host = $this->mail_config['host'];
        $mailer->SMTPSecure = 'ssl';
        $mailer->Port = 465;
        $mailer->SMTPAuth = true;
        $mailer->Username = $this->mail_config['user'];
        $mailer->Password = $this->mail_config['password'];

        if ($_REQUEST["test"] == "201") {
            $mailer->setFrom("201@studio-jt.co.kr", $sender_name);
            $mailer->addReplyTo("201@studio-jt.co.kr", $sender_name);
        } else {
            $mailer->setFrom($this->mail_config['from'], $sender_name);
            $mailer->addReplyTo($this->mail_config['reply'], $sender_name);
        }

        foreach ($to_mail as $item) {
            $mailer->addAddress($item);
        }

        $mailer->Subject = $title;
        $mailer->msgHTML($content);

        if (!empty($files)) {
            foreach ($files as $file) {
                if (is_array($file)) {
                    if (array_key_exists('path', $file) && array_key_exists('name', $file)) {
                        $mailer->addAttachment($_SERVER['DOCUMENT_ROOT'] . Utils::get('path', $file), Utils::get('name', $file));
                    } else {
                        throw new Exception('잘못된 파일 형식입니다.');
                    }
                } else {
                    $mailer->addAttachment($file);
                }
            }
        }

        ob_start();
        $result = $mailer->send();
        $message = (string) ob_get_clean();

        if ($result) {
            if ($log) {
                foreach ($to_mail as $tmp_mail) {
                    $this->add_mail_log($tmp_mail, Utils::get_current_admin('id'), $type, $title, $content, 'OK', '', $message);
                }
            }

            return true;
        } else {
            $errMessage = isset($mailer->ErrorInfo) && !empty($mailer->ErrorInfo) ? $mailer->ErrorInfo : '처리 중 오류가 발생했습니다.';

            if ($log) {
                foreach ($to_mail as $tmp_mail) {
                    $this->add_mail_log($tmp_mail, Utils::get_current_admin('id'), $type, $title, $content, 'ERR', $errMessage, $message);
                }
            }

            throw new Exception($errMessage);
        }

        return true;
    }
}
