<style>
    a[x-apple-data-detectors] {
        color: inherit !important;
        text-decoration: none !important;
        font-size: inherit !important;
        font-family: inherit !important;
        font-weight: inherit !important;
        line-height: inherit !important;
    }

</style>
<table cellpadding="0" cellspacing="0" style="width:100%; background-color:#fafafa;">
    <tbody>
        <tr>
            <td style="padding:52px 0">
                <!--  폰트 -->
                <div style="max-width:1380px;width: 100%;margin:0 auto">
                    <table cellpadding="0" cellspacing="0"
                        style="max-width:1380px;width:100%;background-color:#fff;border: 1px solid #ededed;-webkit-text-size-adjust:100%;text-align:left">
                        <tbody>
                            <!-- Header -->
                            <tr>
                                <td
                                    style="max-width:1380px;width:100%;font-size: 18px; line-height: 1.5; letter-spacing: -0.36px; color: #000; text-align: center; padding: 120px 0 0;">
                                    <img src="https://hidipl.com/@resource/images/mail/logo_hidipl.png" alt="하이디플" style="display:block; margin: 0 auto">
                                    <p style="font-weight: 500; margin: 32px auto 0;">하이디플 관리자 발신 이메일 입니다.</p>
                                </td>
                            </tr>
                            <!-- //Header -->

                            <tr>
                                <td >
                                    <table cellpadding="0" cellspacing="0" style="width:100%;">
                                        <tbody>
                                            <tr>
                                                <td style="padding:64px 0;font-size: 16px; line-height: 1.5; letter-spacing: -0.36px; color: #7f7f7f; text-align: center;">
                                                    안녕하세요, 하이디플 관리자 입니다.<br>
                                                    <br>
                                                    본 메일은 <span><?php Utils::the('tm_name', $member); ?>(<?php Utils::the('tm_email', $member); ?>)</span> 회원님의 임시 비밀번호를 안내해 드리기 위한 메일입니다.
                                                    <br>
                                                    <br>
                                                    임시 비밀번호 : <?php echo $new_password; ?>
                                                    <br>
                                                    <br>
                                                    임시 비밀번호를 사용해서 로그인 하신후 마이페이지에서 바로 비밀번호를 변경해주세요.
                                                    <br>
                                                    <br>
                                                    감사합니다.
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    style="padding-top:64px; border-top: 1px solid  #ededed; font-size: 16px; line-height: 1.5; letter-spacing: -0.36px; color: #000; text-align: center;">
                                                    <div style="font-weight: 500;">임시 비밀번호 : <?php echo $new_password; ?></div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td height="32"></td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 175px;">
                                                    <table cellpadding="0" cellspacing="0" style="width:100%;">
                                                        <tr>
                                                            <td width="414" height="88"></td>
                                                            <td width="472" height="88">
                                                                <div style="width: 100%; height: 100%; text-align: center;">
                                                                    <a href="https://hidipl.com/collab/member/login" style="display: inline-block;  background-color: #000; font-size: 20px; letter-spacing: -0.44px; color: #fff; text-align: center; text-decoration: none; margin: 0 auto;">
                                                                        <span style="display: inline-block; width: 472px; height: 88px; line-height: 88px; ">로그인 하기</span>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                            <td width="414" height="88"></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>
        <!-- FOOTER -->
        <tr>
            <td style="background-color: #202020;">
                <table cellpadding="0" cellspacing="0" style="max-width: 1380px;width: 100%;margin: 0 auto;">
                    <tr>
                        <td style="height: 56px;"></td>
                    </tr>
                    <tr>
                        <td style="width: 100%;vertical-align: top;text-align: center;">
                            <table cellpadding="0" cellspacing="0" style="width:100%; margin: 0 auto;">
                                <tr>
                                    <td style="font-size: 12px;line-height: 21px;letter-spacing: -0.28px;color: #8c8b8c;">
                                        <div>하이디플<span style="display: inline-block;width: 26px;text-align: center;">|</span>대표 임경호<span style="display: inline-block;width: 26px;text-align: center;">|</span>이메일 <a href="mailto:admin@hidipl.com" style="color: #8c8b8c;text-decoration: none;">admin@hidipl.com</a> </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 11px;line-height: 21px;letter-spacing: -0.24px;color: #646364;">Copyright 2025. 하이디플 Co. All Rights Reserved.</td>
                                </tr>
                                <tr>
                                    <td style="height: 45px;"></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- // FOOTER -->
    </tbody>
</table>
