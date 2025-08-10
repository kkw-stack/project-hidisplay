<?php
exit;
try {
    $quotationService = Container::instance()->resolve(QuotationService::class);
    $sender = Container::instance()->resolve(SendService::class);
    // ($to_mail, $title, $content, $files, $sender_name)
    // $result = $sender->send_public_mail("sungjong.hwang@lgdisplay.co.kr", "TEST MAIL", "TEST");

    $quotation = $quotationService->get_data(20);
    $result = $sender->send_admin_mail(
        "sungjong.hwang@lgdisplay.co.kr",
        // "jt201@outlook.kr",
        '[하이디플] 고객 연결과 정보 전달드립니다.',
        $sender->get_template_connect_partner(
            $quotation
        ),
        []
    );

    echo '<pre>$result :: '; print_r($result); echo '</pre>';
} catch (Exception $e) {
    echo "<pre>"; print_r($e); echo '</pre>';
}
exit;
$names = Container::instance()->resolve(PartnerService::class)->get_active_partner_names();
Utils::pre($names);
exit;
echo date('Y-m-d H:i:s');
exit;
Utils::pre(Container::instance()->resolve(EncryptService::class)->hash('wjdekdns82!@#'));
exit;
phpinfo();
exit;
Utils::pre($_SERVER);
exit;
$db = Container::instance()->resolve(DataBase::class)->getDB('main');
$items = $db->rawQuery("SELECT p.id, p.title, p.content, p.is_show, p.regdate FROM jt_portfolio AS p INNER JOIN tbl_partner AS tp ON tp.tp_seq = p.author WHERE p.status = 'Y'");
?>
    <table>
        <?php foreach ($items as $idx => $item): ?>
            <tr>
                <td><?php echo $idx + 1; ?></td>
                <td><?php echo $item['id']; ?></td>
                <td><?php echo $item['title']; ?></td>
                <td><?php echo nl2br(strip_tags($item['content'])); ?></td>
                <td><?php echo $item['is_show']; ?></td>
                <td><?php echo $item['regdate']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php
exit;
Utils::pre($items);
exit;

/*
황성종 peacet1004@gmail.com  010-5217-0527
황성종 sungjong.hwang@lgdisplay.com 010-5217-0527
*/
$encryptService = Container::instance()->resolve(EncryptService::class);
Utils::pre($encryptService->hash('wjdekdns82!@'));
Utils::pre($encryptService->decode('rwzmNfXCuuEyGbuEkbCweguv3WW1fveKT2/W5hUXmJo='));
Utils::pre($encryptService->encode('peacet1004@gmail.com'));
Utils::pre($encryptService->encode('sungjong.hwang@lgdisplay.com'));
exit;


// try {
//     $sitemapService = Container::instance()->resolve(SitemapService::class);
//     $sitemapService->generate_all();
// } catch (Exception $e) {
//     Utils::pre($e);
// }
// exit;


// $sendService = Container::instance()->resolve(SendService::class);
// $memberService = Container::instance()->resolve(MemberService::class);
// $member = $memberService->get_data(7520);
// $new_password = $memberService->update_user_password(Utils::get('tm_seq', $member));

// $domain = 'https://wedisplay-renewal.studio-jt.co.kr';
// $template_path = Template::get('mails/reset_password.php');

// ob_start();
// include $template_path;
// $content = ob_get_clean();

// // public function send_mail($to_mail, $title, $content, $files, $sender_name)
// if (!empty($_REQUEST['send_to'])) {
//     // $sendService->send_mail('jsh@studio-jt.co.kr', '하이디플 비밀번호 설정하기', $content, [], '하이디플');
//     // $sendService->send_mail($_REQUEST['send_to'] . '@studio-jt.co.kr', '하이디플 비밀번호 설정하기', $content, [], '하이디플');
//     $sendService->send_mail($_REQUEST['send_to'], '하이디플 비밀번호 설정하기', $content, [], '하이디플');
// }

// echo $content; exit;
// $sendService->send_reset_password($member, $new_password);
// exit;
// $encrypt = Container::instance()->resolve(EncryptService::class);
// echo $encrypt->decode('YT4nS43AQ1qCLvLhWjd0HsdNou6YmLLTH+8blqBvcN4=');
// // exit;
// echo hash("sha256", 'wjdekdns82'); exit;
// $origin = '/data/portfolio/2023/03/64095342ad342.png';
// $size = 'portfolio_slide';
// $storageRepository = Container::instance()->resolve(StorageRepository::class);
// $storageRepository->crop($origin, $size);

// $result = $storageRepository->get($origin, $size);

// echo '<img src="' . $origin . '" />';
// echo '<img src="' . $result . '" />';
// phpinfo();
