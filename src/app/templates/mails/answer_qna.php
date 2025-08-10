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

<!-- Header -->
<table cellpadding="0" cellspacing="0" style="width:100%;max-width:900px;margin: 0;padding: 20px 20px 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;border-collapse: separate;border-spacing: 0;">
    <tbody style="margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">
        <tr style="margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">
            <td style="padding-bottom: 28px;border-bottom: 1px solid #d9d9d9;margin: 0;outline: 0;font-weight: normal;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;text-align: left;">
                <img src="https://hidipl.com/@resource/images/mail/logo_hidipl.png" alt="하이디플" style="display: block;min-width: 220px;width: 220px;margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">
            </td>
        </tr>
    </tbody>
</table>
<!-- //Header -->

<table cellpadding="0" cellspacing="0" style="width:100%;max-width:900px;margin: 0;padding: 0 20px;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;border-collapse: separate;border-spacing: 0;">
    <tbody style="margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">
        <tr style="margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">
            <td style="padding:40px 0 24px;font-size: 21px;line-height: 32px;letter-spacing: -0.2px;color: #111;font-weight:700;margin: 0;border: 0;outline: 0;font-style: inherit;vertical-align: bottom;-moz-box-sizing: border-box;box-sizing: border-box;text-align: left;">
                <?php Utils::the('name', $data); ?>님께서 <?php Utils::the_date('created', $data, 'Y.m.d (H:i)'); ?>에
                하이디플에 남겨주신 문의의 답변 내용입니다.
            </td>
        </tr>
        <tr style="margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">
            <td style="display:block;padding:32px;background-color: #f8f8f8;margin: 16px 0 40px;border: 0;outline: 0;font-style: inherit;vertical-align: bottom;-moz-box-sizing: border-box;box-sizing: border-box;text-align: left;">
                <table cellpadding="0" cellspacing="0" style="width:100%;margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;border-collapse: separate;border-spacing: 0;">
                    <tbody style="margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">
                        <?php /* ?>
                        <tr style="display:block;font-size:17px;line-height: 31px;letter-spacing: -0.2px;margin-bottom: 6px;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">
                            <td style="display:inline-block;width: 12%;color:#000;white-space: nowrap;padding: 0;border: 0;outline: 0;font-weight: 700;font-style: inherit;vertical-align: top;-moz-box-sizing: border-box;box-sizing: border-box;">
                                문의유형
                            </td>
                            <td style="display:inline-block;width: 87%;color:#000;margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: top;-moz-box-sizing: border-box;box-sizing: border-box;">
                                <?php StatusLabel::the('qna_type', Utils::get('type', $data)); ?>
                            </td>
                        </tr>
                        <?php */ ?>
                        <tr style="display:block;font-size:17px;line-height: 31px;letter-spacing: -0.2px;margin-bottom: 6px;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">
                            <td style="display:inline-block;width: 12%;color:#000;white-space: nowrap;padding: 0;border: 0;outline: 0;font-weight: 700;font-style: inherit;vertical-align: top;-moz-box-sizing: border-box;box-sizing: border-box;">
                                문의내용
                            </td>
                            <td style="display:inline-block;width: 87%;color:#000;margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: top;-moz-box-sizing: border-box;box-sizing: border-box;">
                                <?php echo nl2br(Utils::get('content', $data)); ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <tr style="display:block;margin-bottom: 60px;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">
            <td style="padding-bottom:80px;font-size: 17px;line-height: 31px;letter-spacing: -0.2px;color: #666;font-weight:500;margin: 0;padding: 0;border: 0;outline: 0;font-style: inherit;vertical-align: bottom;-moz-box-sizing: border-box;box-sizing: border-box;text-align: left;">
                <?php Utils::the('answer', $data); ?>
            </td>
        </tr>
        <tr style="margin: 42px 0 60px;display: block;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">
            <td style="margin-right:4px;display: inline-block;padding: 0;border: 0;outline: 0;font-weight: normal;font-style: inherit;vertical-align: bottom;-moz-box-sizing: border-box;box-sizing: border-box;text-align: left;">
                <a href="https://hidipl.com/" style="display: inline-block;padding:18px 48px;background-color: #b263a2;border: 2px solid #b263a2;font-size: 17px;font-weight:700;letter-spacing: -0.2px;color: #fff;text-align: center;margin: 0;outline: 0;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;text-decoration: none;">
                    <span style="margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">홈페이지 바로가기</span>
                </a>
            </td>
            <?php if(!empty(Utils::get('author', $data))): ?>
                <td style="margin-top:8px;display: inline-block;padding: 0;border: 0;outline: 0;font-weight: normal;font-style: inherit;vertical-align: bottom;-moz-box-sizing: border-box;box-sizing: border-box;text-align: left;">
                    <a href="https://hidipl.com/collab/member/login" style="display: inline-block;padding:18px 48px;border:2px solid #000;font-size: 17px;font-weight:700;letter-spacing: -0.2px;color: #000;text-align: center;margin: 0;outline: 0;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;text-decoration: none;">
                        <span style="margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">로그인 바로가기</span>
                    </a>
                </td>
            <?php endif; ?>
        </tr>
    </tbody>
</table>

<!-- FOOTER -->
<table cellpadding="0" cellspacing="0" style="width:100%;max-width:900px;background-color:#111;margin: 0;padding: 48px 34px;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;border-collapse: separate;border-spacing: 0;">
    <tr style="margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;">
        <td style="font-size: 15px;line-height: 26px;letter-spacing: -0.2px;color: rgba(255,255,255,0.5);margin: 0;padding: 0;border: 0;outline: 0;font-weight: normal;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;text-align: left;">
            하이디플<span style="display: inline-block;width: 17px;text-align: center;">·</span>대표 임경호<span style="display: inline-block;width: 17px;text-align: center;">·</span>이메일 <a href="mailto:admin@hidipl.com" style="color: #8c8b8c;text-decoration: none;">admin@hidipl.com</a>
        </td>
    </tr>
    <tr style="margin: 0;padding: 0;border: 0;outline: 0;font-weight: inherit;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;margin: 0;padding: 0;border: 0;outline: 0;font-weight: normal;font-style: inherit;vertical-align: baseline;-moz-box-sizing: border-box;box-sizing: border-box;text-align: left;">
        <td style="display:block; margin-top:16px; font-size: 15px;line-height: 26px;color: rgba(255,255,255,0.2);">Copyright 2025. 하이디플 Co. All Rights Reserved.</td>
    </tr>
</table>
<!-- // FOOTER -->
