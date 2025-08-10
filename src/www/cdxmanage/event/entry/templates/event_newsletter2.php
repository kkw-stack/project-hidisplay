<?php
if (!isset($data)) { // 바로 접근시 상위 페이지로 리다이렉트
    Utils::page_move('/cdxmanage/event/entry/?type=event_newsletter2');
}
?>

<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
    <thead>
        <tr>
            <th class="col-sm-1 center">번호</th>
            <th class="col-sm-2 center">성</th>
            <th class="col-sm-2 center">이름</th>
            <th class="col-sm-3 center">이메일주소</th>
            <th class="col-sm-2 center">연락처</th>
            <th class="col-sm-2 center">사업종류</th>
            <th class="col-sm-2 center">활동산업</th>
            <th class="col-sm-2 center">개인정보 동의</th>
            <th class="col-sm-2 center">마케팅 동의</th>
            <th class="col-sm-2 center">제3자 동의</th>
            <th class="col-sm-2 center">신청일시</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($data)): ?>
            <?php foreach ($data as $idx => $row): ?>
                <tr style="<?php echo (Utils::get('tm_isDel', $row, 'FALSE') == 'TRUE' ? 'color: red;' : ''); ?>">
                    <td class="center"><?php echo $pagination->get_num($idx); ?></td>
                    <td class="center"><?php Utils::the('ten_first_name', $row); ?></td>
                    <td class="center"><?php Utils::the('ten_last_name', $row); ?></td>
                    <td class="center"><?php Utils::the('ten_email', $row); ?></td>
                    <td class="center"><?php Utils::the('ten_phone', $row); ?></td>
                    <td class="center"><?php Utils::the('ten_type1', $row); ?></td>
                    <td class="center"><?php Utils::the('ten_type2', $row); ?></td>
                    <td class="center" style="<?php echo Utils::get('ten_agree1', $row) == 'Y' ? 'color:blue;' : 'color:red;'; ?>">
                        <?php StatusLabel::the('agreement', Utils::get('ten_agree1', $row, 'N')); ?>
                    </td>
                    <td class="center" style="<?php echo Utils::get('ten_agree2', $row) == 'Y' ? 'color:blue;' : 'color:red;'; ?>">
                        <?php StatusLabel::the('agreement', Utils::get('ten_agree2', $row, 'N')); ?>
                    </td>
                    <td class="center" style="<?php echo Utils::get('ten_agree3', $row) == 'Y' ? 'color:blue;' : 'color:red;'; ?>">
                        <?php StatusLabel::the('agreement', Utils::get('ten_agree3', $row, 'N')); ?>
                    </td>
                    <td class="center"><?php Utils::the('ten_regdate', $row); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="11" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
