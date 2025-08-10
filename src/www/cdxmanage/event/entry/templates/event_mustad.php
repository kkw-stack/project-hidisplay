<?php
if (!isset($data)) { // 바로 접근시 상위 페이지로 리다이렉트
    Utils::page_move('/cdxmanage/event/entry/?type=event_mustad');
}
?>

<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
    <thead>
        <tr>
            <th class="col-sm-1 center">번호</th>
            <th class="col-sm-2 center">내 매장 이름</th>
            <th class="col-sm-2 center">내 매장 위치</th>
            <th class="col-sm-2 center">매장 상세 위치</th>
            <th class="col-sm-2 center">이메일</th>
            <th class="col-sm-2 center">이름</th>
            <th class="col-sm-2 center">휴대전화번호</th>
            <th class="col-sm-2 center">제3자 동의</th>
            <th class="col-sm-2 center">신청일시</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($data)): ?>
            <?php foreach ($data as $idx => $row): ?>
                <tr style="<?php echo ($row['tm_isDel'] == 'TRUE' ? 'color: red;' : ''); ?>">
                    <td class="center"><?php echo $pagination->get_num($idx); ?></td>
                    <td class="center"><?php Utils::the('tem_store_name', $row); ?>
                    <td class="center"><?php Utils::the('tem_store_location', $row); ?>
                    <td class="center"><?php Utils::the('tem_store_location_detail', $row); ?>
                    <td class="center"><?php Utils::the('tm_email', $row); ?>
                    <td class="center"><?php Utils::the('tm_name', $row); ?>
                    <td class="center"><?php Utils::the('tm_phone', $row); ?>
                    <td class="center" style="<?php echo Utils::get('tem_agree', $row) == 'Y' ? 'color:blue;' : 'color:red;'; ?>">
                        <?php StatusLabel::the('agreement', Utils::get('tem_agree', $row, 'N')); ?>
                    </td>
                    <td class="center"><?php Utils::the('tem_regdate', $row); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="11" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
