<?php
Utils::check_admin_permission('partner');
?>

<?php Template::load('layout/admin/header.php'); ?>

<style>
    th {
        background: #eee;
        text-align: center;
    }

    .itext {
        font-size: 14px;
        line-height: 1.42857143;
        color: #555;
        background-color: #fff;
        background-image: none;
        border: 1px solid #ccc;
        height: 34px;
        padding: 6px 12px;
        font-size: 14px;
        line-height: 1.42857143;
        border-radius: 4px;
    }

    input {
        border: 1px solid #E5E7E9;
        border-radius: 6px;
        height: 40px;
        padding: 2px;
        outline: none;
    }

    input[type=radio] {
        vertical-align: middle;
    }

    label {
        vertical-align: sub;
    }

    .fa-warning {
        color: #ff9900;
    }

    p.description {
        font-size: 12px;
        padding-top: 3px;
    }

</style>

<header class="page-header">
    <h2>🧑‍🤝‍🧑 파트너스 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>파트너스 관리</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel">
        <div class="panel-heading">
            <h2 class="panel-title">파트너스 등록</h2>
        </div>

        <div class="panel-body">
            <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
                <h4>계정 정보(담당자)</h4>
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th class="col-sm-1">담당자 이름</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_manage_name" class="form-control" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1">담당자 연락처</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_manage_phone" class="form-control" maxlength="13" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1">담당자 직책</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_position" class="form-control" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1" style="background-color:#666666; color:#fff;">담당자 이메일(ID)<span class="required">*</span></th>
                            <td class="col-sm-5">
                                <input type="email" name="tm_email" class="form-control" />

                                <p class="description" style="color:#ff3300;"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 회사 이메일(ID)를 입력해 주세요.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <h4>파트너스 정보</h4>
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th class="col-sm-1">파트너스 명</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_name" class="form-control" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1">대표자</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_ceo" class="form-control" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1">사업자 등록 번호</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_companyNumber" class="form-control" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1">회사 전화번호</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_tel" class="form-control" maxlength="12" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1">프로젝트 수 (3년 평균) : 건</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_project_cnt" class="form-control" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1">매출 (3년 평균) :억원</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_sales" class="form-control" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1">업력 :년</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_history" class="form-control" />
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button class="btn btn-primary" id="btn-save">저장 및 계정 설정 메일발송</button>
                        <a href="/cdxmanage/partner<?php echo Utils::get_querystring('?', $_GET); ?>" class="btn btn-default"><i class="fas fa fa-list"></i> 목록으로 </a>
                    </div>
                </div>
            </form>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    var changed = false;
    $(window).on('beforeunload', function () {
        if (changed) {
            return false;
        }
    });
    $('#view_form').on('change', 'input, textarea', function () {
        changed = true;
    });

    $('#view_form').on('submit', function () {
        var $form = $(this);
        var data = new FormData(this);

        try {
            JT.validator.email(data.get('tm_email'));
        } catch (e) {
            alert(e.message);
            return false;
        }

        JT.sender.post('/cdxmanage/partner/proc/create', data, function (res) {
            alert(res.msg);

            if (res.code) {
                changed = false;
                location.href = '/cdxmanage/partner';
            }
        });

        return false;
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
