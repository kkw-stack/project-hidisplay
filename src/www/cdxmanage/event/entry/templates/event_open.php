<?php
if (!isset($data)) { // 바로 접근시 상위 페이지로 리다이렉트
    Utils::page_move('/cdxmanage/event/entry/?type=event_open');
}
?>

<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed">
    <thead>
        <tr>
            <th class="col-sm-1 center">번호</th>
            <th class="col-sm-2 center">상태</th>
            <th class="col-sm-2 center">이름</th>
            <th class="col-sm-3 center">이메일주소</th>
            <th class="col-sm-2 center">연락처</th>
            <th class="col-sm-1 center">로그인</th>
            <th class="col-sm-2 center">회원가입 일시</th>
            <th class="col-sm-2 center">최근 로그인</th>
            <th class="col-sm-2 center">탈퇴 일시</th>
            <th class="col-sm-2 center">제3자 동의</th>
            <th class="col-sm-2 center">관리</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($data)): ?>
            <?php foreach ($data as $idx => $row): ?>
                <?php
                    $view_link = '/cdxmanage/event/entry/event_open_detail' . Utils::get_querystring('?', array_merge($pagination->params, array('seq' => $row['tm_seq'])));
                ?>
                <tr style="<?php echo (Utils::get('tm_isDel', $row, 'FALSE') == 'TRUE' ? 'color: red;' : ''); ?>">
                    <td class="center"><?php echo $pagination->get_num($idx); ?></td>
                    <td class="center"><?php StatusLabel::the('member_status', Utils::get('tm_isDel', $row, 'FALSE')); ?></td>
                    <td class="center"><?php Utils::the('tm_name', $row) ?></td>
                    <td class="center"><?php Utils::the('tm_email', $row); ?></td>
                    <td class="center"><?php Utils::the('tm_phone', $row); ?></td>
                    <td class="center"><?php StatusLabel::the('member_site', Utils::get('tm_site', $row)); ?></td>
                    <td class="center"><?php Utils::the_date('regdate', $row, 'Y-m-d H:i:s'); ?></td>
                    <td class="center"><?php Utils::the('tm_lastLogin', $row); ?></td>
                    <td class="center"><?php Utils::the('tm_widthdate', $row, '-'); ?></td>
                    <td class="center"style="<?php echo Utils::get('tm_agree3', $row) == 'Y' ? 'color:blue;' : 'color:red;'; ?>">
                        <?php StatusLabel::the('agreement', Utils::get('tm_agree3', $row, 'N')); ?>
                    </td>
                    <td class="center">
                        <a href="<?php echo $view_link; ?>" class="btn btn-xs btn-default"><i class="fas fa fa-edit"></i> 회원 상세</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="11" class="center hidden-xs">검색된 데이터가 없습니다. <br />검색 조건을 다시 확인하시고 검색해 주세요</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
