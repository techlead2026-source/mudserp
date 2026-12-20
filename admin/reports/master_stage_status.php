<?php
include_once('chklogin.php');

if ($val == 1) {
    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited: Manage Master Stage Status',
        $_SERVER['REQUEST_URI'],
        isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ''
    );

    $company_id = isset($_SESSION['company_id']) ? (int)$_SESSION['company_id'] : 0;

    function statusEscape($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    /* PHP 5.4-compatible secure random token generator. */
    function statusRandomToken($length)
    {
        $bytes = false;

        if (function_exists('openssl_random_pseudo_bytes')) {
            $bytes = openssl_random_pseudo_bytes($length);
        }

        if ($bytes === false) {
            $bytes = '';
            for ($i = 0; $i < $length; $i++) {
                $bytes .= chr(mt_rand(0, 255));
            }
        }

        return bin2hex($bytes);
    }

    /* PHP 5.4-compatible hash_equals replacement. */
    function statusHashEquals($known_string, $user_string)
    {
        $known_string = (string)$known_string;
        $user_string = (string)$user_string;

        if (strlen($known_string) !== strlen($user_string)) {
            return false;
        }

        $result = 0;
        $length = strlen($known_string);

        for ($i = 0; $i < $length; $i++) {
            $result |= ord($known_string[$i]) ^ ord($user_string[$i]);
        }

        return $result === 0;
    }

    if (!isset($_SESSION['master_stage_status_csrf'])) {
        $_SESSION['master_stage_status_csrf'] = statusRandomToken(32);
    }

    function statusRedirect($type, $message)
    {
        $_SESSION['master_stage_status_flash'] = array(
            'type' => $type,
            'message' => $message
        );
        header('Location: master_stage_status.php');
        exit;
    }

    /* ======================== ADD / UPDATE / DELETE ======================== */
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $posted_token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';

        if (!statusHashEquals($_SESSION['master_stage_status_csrf'], $posted_token)) {
            statusRedirect('danger', 'Invalid request token. Please try again.');
        }

        $action = isset($_POST['action']) ? $_POST['action'] : '';

        if ($action === 'add') {
            $master_status = isset($_POST['master_status']) ? trim($_POST['master_status']) : '';

            if ($master_status === '') {
                statusRedirect('danger', 'Master Status is required.');
            }

            $check = mysqli_prepare(
                $conn,
                'SELECT id FROM master_stage_status
                 WHERE company_id = ? AND LOWER(TRIM(master_status)) = LOWER(?) LIMIT 1'
            );
            mysqli_stmt_bind_param($check, 'is', $company_id, $master_status);
            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);

            if (mysqli_stmt_num_rows($check) > 0) {
                mysqli_stmt_close($check);
                statusRedirect('warning', 'This Master Status already exists.');
            }
            mysqli_stmt_close($check);

            $insert = mysqli_prepare(
                $conn,
                'INSERT INTO master_stage_status (master_status, company_id) VALUES (?, ?)'
            );
            mysqli_stmt_bind_param($insert, 'si', $master_status, $company_id);

            if (!mysqli_stmt_execute($insert)) {
                $error = mysqli_stmt_error($insert);
                mysqli_stmt_close($insert);
                statusRedirect('danger', 'Unable to add Master Status: ' . $error);
            }

            mysqli_stmt_close($insert);
            statusRedirect('success', 'Master Status added successfully.');
        }

        if ($action === 'update') {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $master_status = isset($_POST['master_status']) ? trim($_POST['master_status']) : '';

            if ($id <= 0 || $master_status === '') {
                statusRedirect('danger', 'Invalid record or blank Master Status.');
            }

            $old_stmt = mysqli_prepare(
                $conn,
                'SELECT master_status FROM master_stage_status WHERE id = ? AND company_id = ? LIMIT 1'
            );
            mysqli_stmt_bind_param($old_stmt, 'ii', $id, $company_id);
            mysqli_stmt_execute($old_stmt);
            mysqli_stmt_bind_result($old_stmt, $old_status);

            if (!mysqli_stmt_fetch($old_stmt)) {
                mysqli_stmt_close($old_stmt);
                statusRedirect('danger', 'Master Status record not found.');
            }
            mysqli_stmt_close($old_stmt);

            /* Used statuses cannot be edited, even through a direct POST. */
            $used_stmt = mysqli_prepare(
                $conn,
                'SELECT COUNT(*) FROM master_stage_mapping
                 WHERE company_id = ? AND master_stage_status_name = ?'
            );
            mysqli_stmt_bind_param($used_stmt, 'is', $company_id, $old_status);
            mysqli_stmt_execute($used_stmt);
            mysqli_stmt_bind_result($used_stmt, $edit_used_count);
            mysqli_stmt_fetch($used_stmt);
            mysqli_stmt_close($used_stmt);

            if ((int)$edit_used_count > 0) {
                statusRedirect(
                    'warning',
                    'This status is used in ' . (int)$edit_used_count . ' stage mapping(s), so it cannot be edited.'
                );
            }

            $check = mysqli_prepare(
                $conn,
                'SELECT id FROM master_stage_status
                 WHERE company_id = ? AND LOWER(TRIM(master_status)) = LOWER(?) AND id <> ? LIMIT 1'
            );
            mysqli_stmt_bind_param($check, 'isi', $company_id, $master_status, $id);
            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);

            if (mysqli_stmt_num_rows($check) > 0) {
                mysqli_stmt_close($check);
                statusRedirect('warning', 'Another record with this Master Status already exists.');
            }
            mysqli_stmt_close($check);

            mysqli_query($conn, 'START TRANSACTION');

            $update = mysqli_prepare(
                $conn,
                'UPDATE master_stage_status SET master_status = ? WHERE id = ? AND company_id = ?'
            );
            mysqli_stmt_bind_param($update, 'sii', $master_status, $id, $company_id);
            $master_updated = mysqli_stmt_execute($update);
            mysqli_stmt_close($update);

            /* Keep existing stage mappings connected after renaming a status. */
            $mapping_updated = true;
            if ($master_updated && $old_status !== $master_status) {
                $mapping = mysqli_prepare(
                    $conn,
                    'UPDATE master_stage_mapping
                     SET master_stage_status_name = ?
                     WHERE company_id = ? AND master_stage_status_name = ?'
                );
                mysqli_stmt_bind_param($mapping, 'sis', $master_status, $company_id, $old_status);
                $mapping_updated = mysqli_stmt_execute($mapping);
                mysqli_stmt_close($mapping);
            }

            if ($master_updated && $mapping_updated) {
                mysqli_query($conn, 'COMMIT');
                statusRedirect('success', 'Master Status updated successfully.');
            }

            mysqli_query($conn, 'ROLLBACK');
            statusRedirect('danger', 'Unable to update Master Status.');
        }

        if ($action === 'delete') {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

            $record = mysqli_prepare(
                $conn,
                'SELECT master_status FROM master_stage_status WHERE id = ? AND company_id = ? LIMIT 1'
            );
            mysqli_stmt_bind_param($record, 'ii', $id, $company_id);
            mysqli_stmt_execute($record);
            mysqli_stmt_bind_result($record, $delete_status);

            if (!mysqli_stmt_fetch($record)) {
                mysqli_stmt_close($record);
                statusRedirect('danger', 'Master Status record not found.');
            }
            mysqli_stmt_close($record);

            /* Do not leave orphan records in master_stage_mapping. */
            $used = mysqli_prepare(
                $conn,
                'SELECT COUNT(*) FROM master_stage_mapping
                 WHERE company_id = ? AND master_stage_status_name = ?'
            );
            mysqli_stmt_bind_param($used, 'is', $company_id, $delete_status);
            mysqli_stmt_execute($used);
            mysqli_stmt_bind_result($used, $used_count);
            mysqli_stmt_fetch($used);
            mysqli_stmt_close($used);

            if ((int)$used_count > 0) {
                statusRedirect(
                    'warning',
                    'This status is used in ' . (int)$used_count . ' stage mapping(s). Remove those mappings first.'
                );
            }

            $delete = mysqli_prepare(
                $conn,
                'DELETE FROM master_stage_status WHERE id = ? AND company_id = ?'
            );
            mysqli_stmt_bind_param($delete, 'ii', $id, $company_id);

            if (!mysqli_stmt_execute($delete)) {
                mysqli_stmt_close($delete);
                statusRedirect('danger', 'Unable to delete Master Status.');
            }

            mysqli_stmt_close($delete);
            statusRedirect('success', 'Master Status deleted successfully.');
        }
    }

    /* ============================== FILTER ============================== */
    $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
    $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
    if ($page < 1) {
        $page = 1;
    }

    $per_page = 15;
    $like_keyword = '%' . $keyword . '%';

    if ($keyword !== '') {
        $count_stmt = mysqli_prepare(
            $conn,
            'SELECT COUNT(*) FROM master_stage_status WHERE company_id = ? AND master_status LIKE ?'
        );
        mysqli_stmt_bind_param($count_stmt, 'is', $company_id, $like_keyword);
    } else {
        $count_stmt = mysqli_prepare(
            $conn,
            'SELECT COUNT(*) FROM master_stage_status WHERE company_id = ?'
        );
        mysqli_stmt_bind_param($count_stmt, 'i', $company_id);
    }

    mysqli_stmt_execute($count_stmt);
    mysqli_stmt_bind_result($count_stmt, $total_records);
    mysqli_stmt_fetch($count_stmt);
    mysqli_stmt_close($count_stmt);

    $total_pages = max(1, (int)ceil($total_records / $per_page));
    if ($page > $total_pages) {
        $page = $total_pages;
    }
    $offset = ($page - 1) * $per_page;

    if ($keyword !== '') {
        $list_stmt = mysqli_prepare(
            $conn,
            'SELECT m.id, m.master_status, m.created_at,
                    (SELECT COUNT(*)
                     FROM master_stage_mapping AS sm
                     WHERE sm.company_id = m.company_id
                       AND sm.master_stage_status_name = m.master_status) AS used_count
             FROM master_stage_status AS m
             WHERE m.company_id = ? AND m.master_status LIKE ?
             ORDER BY m.id DESC LIMIT ?, ?'
        );
        mysqli_stmt_bind_param($list_stmt, 'isii', $company_id, $like_keyword, $offset, $per_page);
    } else {
        $list_stmt = mysqli_prepare(
            $conn,
            'SELECT m.id, m.master_status, m.created_at,
                    (SELECT COUNT(*)
                     FROM master_stage_mapping AS sm
                     WHERE sm.company_id = m.company_id
                       AND sm.master_stage_status_name = m.master_status) AS used_count
             FROM master_stage_status AS m
             WHERE m.company_id = ? ORDER BY m.id DESC LIMIT ?, ?'
        );
        mysqli_stmt_bind_param($list_stmt, 'iii', $company_id, $offset, $per_page);
    }
    mysqli_stmt_execute($list_stmt);
    $list_result = mysqli_stmt_get_result($list_stmt);

    $flash = isset($_SESSION['master_stage_status_flash'])
        ? $_SESSION['master_stage_status_flash']
        : null;
    unset($_SESSION['master_stage_status_flash']);

    include_once('head.php');
    include_once('header.php');
    include_once('sidebar.php');
?>

<div style="min-height:903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i> Dashboard</a></li>
            <li><a href="index.php">Human Resource</a></li>
            <li class="active">Master Stage Status</li>
        </ol>
    </section>

    <section class="content-header">
        <h1>Manage Master Stage Status</h1>
        <ul class="nav navbar-nav navbar-right">
            <li class="cus-btn">
                <a href="#addStatusModal" data-toggle="modal" title="Add Master Status">
                    <i class="fa fa-plus"></i>
                </a>
            </li>
        </ul>
    </section>

    <section class="tab-info">
        <div class="container-fluid">
            <?php if ($flash) { ?>
                <div class="alert alert-<?php echo statusEscape($flash['type']); ?> alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?php echo statusEscape($flash['message']); ?>
                </div>
            <?php } ?>

            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <form method="GET" action="master_stage_status.php" class="form-inline" style="margin-bottom:15px;">
                        <input type="text"
                               name="keyword"
                               class="form-control"
                               value="<?php echo statusEscape($keyword); ?>"
                               placeholder="Search Master Status">
                        <button type="submit" class="btn blue"><i class="fa fa-search"></i> Search</button>
                        <?php if ($keyword !== '') { ?>
                            <a href="master_stage_status.php" class="btn btn-default">Reset</a>
                        <?php } ?>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="cus-list">
        <div class="container-fluid">
            <div class="portlet box yellow">
                <div class="portlet-title">
                    <div class="caption"><i class="fa fa-cogs"></i> Master Stage Status List</div>
                </div>
                <div class="portlet-body">
                    <div class="table-scrollable">
                        <table class="table table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Master Status</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $serial = $offset + 1;
                                if (mysqli_num_rows($list_result) > 0) {
                                    while ($row = mysqli_fetch_assoc($list_result)) {
                                ?>
                                    <tr>
                                        <td><?php echo $serial++; ?></td>
                                        <td><?php echo statusEscape($row['master_status']); ?></td>
                                        <td>
                                            <?php
                                            echo !empty($row['created_at'])
                                                ? date('d-m-Y h:i A', strtotime($row['created_at']))
                                                : '-';
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ((int)$row['used_count'] > 0) { ?>
                                            <button type="button"
                                                    class="btn btn-xs btn-default"
                                                    title="Used in <?php echo (int)$row['used_count']; ?> stage mapping(s); editing is disabled"
                                                    disabled>
                                                <i class="fa fa-pencil"></i>
                                            </button>

                                            <button type="button"
                                                    class="btn btn-xs btn-default"
                                                    title="Used in <?php echo (int)$row['used_count']; ?> stage mapping(s); deletion is disabled"
                                                    disabled>
                                                <i class="fa fa-trash"></i>
                                            </button>

                                            <span class="label label-warning" title="This status is already mapped">
                                                In Use (<?php echo (int)$row['used_count']; ?>)
                                            </span>
                                            <?php } else { ?>
                                            <button type="button"
                                               class="btn btn-xs btn-primary edit-status-btn"
                                               data-toggle="modal"
                                               data-target="#editStatusModal"
                                               data-id="<?php echo (int)$row['id']; ?>"
                                               data-status="<?php echo statusEscape($row['master_status']); ?>"
                                               title="Edit">
                                                <i class="fa fa-pencil"></i>
                                            </button>

                                            <form method="POST"
                                                  action="master_stage_status.php"
                                                  style="display:inline-block;"
                                                  onsubmit="return confirm('Are you sure you want to delete this Master Status?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo statusEscape($_SESSION['master_stage_status_csrf']); ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                                                <button type="submit" class="btn btn-xs btn-danger" title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php
                                    }
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="4" class="text-center">No Master Status found.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <?php
                    mysqli_stmt_close($list_stmt);
                    $from = $total_records > 0 ? $offset + 1 : 0;
                    $to = min($offset + $per_page, $total_records);
                    ?>

                    <div class="row">
                        <div class="col-md-5">
                            <div class="dataTables_info">
                                Showing <?php echo $from; ?> to <?php echo $to; ?> of <?php echo (int)$total_records; ?> entries
                            </div>
                        </div>
                        <div class="col-md-7 text-right">
                            <?php if ($total_pages > 1) { ?>
                                <ul class="pagination" style="margin:0;">
                                    <?php
                                    $start_page = max(1, $page - 4);
                                    $end_page = min($total_pages, $page + 4);

                                    $query_base = array();
                                    if ($keyword !== '') {
                                        $query_base['keyword'] = $keyword;
                                    }

                                    $query_base['p'] = 1;
                                    ?>
                                    <li class="<?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                        <a href="<?php echo $page <= 1 ? 'javascript:void(0)' : 'master_stage_status.php?' . statusEscape(http_build_query($query_base)); ?>">
                                            <i class="fa fa-angle-double-left"></i>
                                        </a>
                                    </li>

                                    <?php for ($i = $start_page; $i <= $end_page; $i++) {
                                        $query_base['p'] = $i;
                                    ?>
                                        <li class="<?php echo $i === $page ? 'active' : ''; ?>">
                                            <a href="master_stage_status.php?<?php echo statusEscape(http_build_query($query_base)); ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php } ?>

                                    <?php $query_base['p'] = $total_pages; ?>
                                    <li class="<?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                        <a href="<?php echo $page >= $total_pages ? 'javascript:void(0)' : 'master_stage_status.php?' . statusEscape(http_build_query($query_base)); ?>">
                                            <i class="fa fa-angle-double-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- ========================== ADD STATUS MODAL ========================== -->
<div class="modal fade" id="addStatusModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="POST" action="master_stage_status.php" autocomplete="off">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title"><i class="fa fa-plus"></i> Add Master Status</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo statusEscape($_SESSION['master_stage_status_csrf']); ?>">
                    <input type="hidden" name="action" value="add">

                    <div class="form-group">
                        <label>Master Status <span style="color:red;">*</span></label>
                        <input type="text"
                               name="master_status"
                               class="form-control"
                               maxlength="255"
                               placeholder="Enter Master Status"
                               required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn blue"><i class="fa fa-save"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================== EDIT STATUS MODAL ========================= -->
<div class="modal fade" id="editStatusModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="POST" action="master_stage_status.php" autocomplete="off">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title"><i class="fa fa-pencil"></i> Edit Master Status</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo statusEscape($_SESSION['master_stage_status_csrf']); ?>">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" id="edit_status_id" value="">

                    <div class="form-group">
                        <label>Master Status <span style="color:red;">*</span></label>
                        <input type="text"
                               name="master_status"
                               id="edit_master_status"
                               class="form-control"
                               maxlength="255"
                               placeholder="Enter Master Status"
                               required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn blue"><i class="fa fa-save"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).on('click', '.edit-status-btn', function () {
    $('#edit_status_id').val($(this).attr('data-id'));
    $('#edit_master_status').val($(this).attr('data-status'));
});

$('#addStatusModal').on('shown.bs.modal', function () {
    $(this).find('input[name="master_status"]').focus();
});

$('#editStatusModal').on('shown.bs.modal', function () {
    $('#edit_master_status').focus().select();
});
</script>

<?php
    include_once('footer.php');
}
?>
