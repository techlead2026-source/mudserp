<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

  visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
  $temp_list = '';
  $comp_list = array('0', $_SESSION['company_id']);
  $comp_li = implode("','", $comp_list);








  //---------------------------------------------------------------//
  /*-------------*/
  include_once("head.php");    /*----------*/
  /*-------------*/
  include_once("header.php");   /*----------*/
  /*-------------*/
  include_once("sidebar.php");   /*----------*/
  //==============================================================//

  function emailHistoryInput($key)
  {
    return isset($_GET[$key]) && is_string($_GET[$key]) ? trim($_GET[$key]) : '';
  }

  function emailHistoryDate($value)
  {
    if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/D', $value, $parts)) {
      $value = $parts[3] . '-' . $parts[2] . '-' . $parts[1];
    }

    if (!preg_match('/^([1-9]\d{3})-(\d{2})-(\d{2})$/D', $value, $parts)
        || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
      return false;
    }

    return $value;
  }

  function emailHistoryHtml($value)
  {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
  }

  $canViewAddresses = in_array($_SESSION['user_id'], array('Manish Gupta', 'MMPL','techteam2'), true);
  $textFilters = array('subject' => 'Subject', 'type' => 'Type');
  if ($canViewAddresses) {
    $textFilters['from_email'] = 'From Email';
    $textFilters['to_email'] = 'To Email';
  }

  $companyId = (int) $_SESSION['company_id'];
  $where = array("company_id = '$companyId'");
  $filters = array();

  foreach ($textFilters as $column => $label) {
    $value = emailHistoryInput($column);
    if ($column === 'to_email' && $value === '') {
      $value = emailHistoryInput('to_mail');
    }
    if ($value !== '') {
      $filters[$column] = $value;
      // Treat the search term as literal text, with wildcards around it.
      $pattern = mysql_real_escape_string(strtr($value, array('!' => '!!', '%' => '!%', '_' => '!_')), $db);
      $where[] = "`$column` LIKE '%$pattern%' ESCAPE '!'";
    }
  }

  $startDateInput = emailHistoryInput('s_date');
  $endDateInput = emailHistoryInput('e_date');
  $startDate = emailHistoryDate($startDateInput);
  $endDate = emailHistoryDate($endDateInput);
  $reportError = '';

  if (($startDateInput !== '' && $startDate === false) || ($endDateInput !== '' && $endDate === false)) {
    $reportError = 'Enter a valid date in DD-MM-YYYY or YYYY-MM-DD format.';
  } elseif ($startDate && $endDate && $startDate > $endDate) {
    $reportError = 'Start Date must be on or before End Date.';
  }

  if ($startDate) {
    $where[] = "`date` >= '$startDate'";
    $filters['s_date'] = $startDateInput;
  }
  if ($endDate) {
    $where[] = "`date` < DATE_ADD('$endDate', INTERVAL 1 DAY)";
    $filters['e_date'] = $endDateInput;
  }

  $table = 'mudsborg_email_history.email_history_test';
  $whereSql = implode(' AND ', $where);
  $pageSize = 15;
  $total = 0;
  $lastPage = 1;
  $page = 1;
  $offset = 0;
  $result = false;

  if ($reportError === '') {
    $countResult = mysql_query("SELECT COUNT(*) AS total FROM $table WHERE $whereSql", $db);
    if ($countResult) {
      $countRow = mysql_fetch_assoc($countResult);
      $total = (int) $countRow['total'];
      mysql_free_result($countResult);

      $lastPage = max(1, (int) ceil($total / $pageSize));
      $page = min($lastPage, max(1, (int) emailHistoryInput('p')));
      $offset = ($page - 1) * $pageSize;
      $columns = 'sno, subject, type, `date`, status';
      if ($canViewAddresses) {
        $columns .= ', from_email, to_email';
        $ccSelect = "'' AS cc_email";
        $fields = mysql_query("SHOW COLUMNS FROM $table", $db);
        if ($fields) {
          $names = array();
          while ($field = mysql_fetch_assoc($fields)) {
            $names[] = strtolower($field['Field']);
          }
          mysql_free_result($fields);
          foreach (array('cc_email', 'cc', 'email_cc', 'cc_mail', 'ccemail') as $name) {
            if (in_array($name, $names, true)) {
              $ccSelect = "`$name` AS cc_email";
              break;
            }
          }
        }
        $columns .= ', ' . $ccSelect;
      }
      $result = mysql_query(
        "SELECT $columns FROM $table WHERE $whereSql ORDER BY sno DESC LIMIT $offset, $pageSize",
        $db
      );
    }
    if (!$result) {
      error_log('Email history report query failed: ' . mysql_error($db));
      $reportError = 'Could not load email history.';
    }
  }

  $pageUrl = function ($pageNumber) use ($filters) {
    return emailHistoryHtml('?' . http_build_query(array_merge($filters, array('p' => $pageNumber)), '', '&'));
  };

?>
  <!----------------------- Start : Your page Content ----------------------->

  <!-- Content Wrapper. Contains page content -->



  <div style="min-height: 903px;" class="content-wrapper">

    <section class="content-header">
      <h1>Email Messages</h1>
	  <div class="text-right">
		 <form action="download_email_history.php" method="get">
          <input type="hidden" name="s_date" value="<?php echo emailHistoryHtml($startDateInput); ?>">
          <input type="hidden" name="e_date" value="<?php echo emailHistoryHtml($endDateInput); ?>">
          <button type="submit" class="dow-btn" title="Export Customer Details" aria-label="Export Customer Details"
            style="margin-left:400px"><i class="fa fa-download"></i></button>
        </form>
	  </div>
    </section>

    <div class="col-md-12">
      <section class="search">
        <form method="get" action="email_history_test.php" id="search-box">
          <input type="hidden" name="p" value="1">
          <?php foreach ($textFilters as $column => $label) { ?>
            <div class="col-md-2 no-padding-left">
              <div class="form-group">
                <input type="text" name="<?php echo emailHistoryHtml($column); ?>" class="form-control"
                  placeholder="<?php echo emailHistoryHtml($label); ?>" aria-label="<?php echo emailHistoryHtml($label); ?>"
                  value="<?php echo isset($filters[$column]) ? emailHistoryHtml($filters[$column]) : ''; ?>">
              </div>
            </div>
          <?php } ?>
          <div class="col-md-1 no-padding-left">
            <div class="form-group">
              <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Start Date"
                aria-label="Start Date" autocomplete="off" value="<?php echo emailHistoryHtml($startDateInput); ?>">
            </div>
          </div>
          <div class="col-md-1 no-padding-left">
            <div class="form-group">
              <input type="text" name="e_date" id="e_date" class="form-control" placeholder="End Date"
                aria-label="End Date" autocomplete="off" value="<?php echo emailHistoryHtml($endDateInput); ?>">
            </div>
          </div>
          <div class="col-md-1 no-padding-left">
            <div class="form-group">
              <button type="submit" class="btn blue">Search</button>
            </div>
          </div>
        </form>


      </section>
    </div>

    <section class="tab-info">
      <div class="container-fluid">
        <div class="row">
          <div id="home" class="tab-pane fade in active">
            <div class="col-md-12 col-sm-12 col-xs-12">
              <div class="portlet box yellow">
                <div class="portlet-title">
                  <div class="caption">
                    <i class="fa fa-gift"></i>Compose Messages
                  </div>
                  <!--  <div class="pull-right" style="padding-right:35px";><p style="padding: 11px 0px 0px;"><strong>Available SMS Balance : <?php echo $sms_bal; ?></strong></p></div> -->
                </div>


        <!-- Important Note about page -->
        <div class="row">
          <div class="col-md-12">
            <div class="box box-default no-border-radius">
              <div style="cursor: move;" class="box-header ui-sortable-handle">
              </div>
              <div class="box-body">
                <div class="table-scrollable">
                  <table class="table table-bordered ">
                    <thead>
                      <tr>
                        <th>Sno</th>
                        <?php if ($canViewAddresses) { ?>
                          <th>From Mail</th>
                          <th>To Mail</th>
                          <th>CC Email</th>
                        <?php } ?>
                        <th>Subject</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Message</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if ($reportError !== '' || $total === 0) { ?>
                        <tr>
                          <td colspan="<?php echo $canViewAddresses ? 9 : 6; ?>">
                            <?php echo emailHistoryHtml($reportError !== '' ? $reportError : 'No emails found.'); ?>
                          </td>
                        </tr>
                      <?php } else {
                        $shownCount = 0;
                        while ($row = mysql_fetch_assoc($result)) {
                          $shownCount++;
                      ?>
                        <tr>
                          <td><?php echo $shownCount; ?></td>
                          <?php if ($canViewAddresses) { ?>
                            <td><?php echo emailHistoryHtml($row['from_email']); ?></td>
                            <td><?php echo emailHistoryHtml($row['to_email']); ?></td>
                            <td class="js-email-cc" style="overflow-wrap:anywhere;"><?php
                              $ccText = trim((string)$row['cc_email']);
                              echo $ccText === '' ? '—' : emailHistoryHtml(preg_replace('/[,;]\s*/', ', ', $ccText));
                            ?></td>
                          <?php } ?>
                          <td><?php echo emailHistoryHtml($row['subject']); ?></td>
                          <td><?php echo emailHistoryHtml($row['type']); ?></td>
                          <td><?php echo emailHistoryHtml($row['date']); ?></td>
                          <td><?php echo emailHistoryHtml($row['status']); ?></td>
                          <td>
                            <button type="button" class="btn btn-primary btn-xs js-show-email-message"
                              data-sno="<?php echo emailHistoryHtml($row['sno']); ?>">Show</button>
                          </td>
                        </tr>
                      <?php } } ?>
                    </tbody>
                  </table>
                </div>

                <?php if ($reportError === '') {
                  $shownCount = isset($shownCount) ? $shownCount : 0;
                  $start = $shownCount ? $offset + 1 : 0;
                  $end = $shownCount ? $offset + $shownCount : 0;
                ?>
                  <div class="row">
                    <div class="col-md-5 col-sm-6">
                      <div aria-live="polite" class="dataTables_info">
                        Showing <?php echo $start; ?> to <?php echo $end; ?> of <?php echo $total; ?> entries
                      </div>
                    </div>
                    <?php if ($lastPage > 1) { ?>
                      <div class="col-md-7 col-sm-6">
                        <div class="dataTables_paginate paging_bootstrap_full_number">
                          <ul class="pagination">
                            <?php if ($page > 1) { ?>
                              <li><a href="<?php echo $pageUrl(1); ?>" title="First"><i class="fa fa-angle-double-left"></i></a></li>
                              <li><a href="<?php echo $pageUrl($page - 1); ?>" title="Previous"><i class="fa fa-angle-left"></i></a></li>
                            <?php } ?>
                            <?php for ($number = max(1, $page - 4); $number <= min($lastPage, $page + 4); $number++) { ?>
                              <li<?php echo $number === $page ? ' class="active"' : ''; ?>>
                                <a href="<?php echo $pageUrl($number); ?>"><?php echo $number; ?></a>
                              </li>
                            <?php } ?>
                            <?php if ($page < $lastPage) { ?>
                              <li><a href="<?php echo $pageUrl($page + 1); ?>" title="Next"><i class="fa fa-angle-right"></i></a></li>
                              <li><a href="<?php echo $pageUrl($lastPage); ?>" title="Last"><i class="fa fa-angle-double-right"></i></a></li>
                            <?php } ?>
                          </ul>
                        </div>
                      </div>
                    <?php } ?>
                  </div>
                <?php } ?>

              </div>
            </div>
          </div>
        </div>
        <!-- /Important Note about page -->
      </div>

              </div>
            </div>
          </div>

        </div>

    </section>
  </div>
  <div class="modal fade" id="email-message-modal" tabindex="-1" role="dialog" aria-labelledby="email-message-title">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
          <h4 class="modal-title" id="email-message-title">Email Message</h4>
        </div>
        <div class="modal-body">
          <?php if ($canViewAddresses) { ?>
          <p style="overflow-wrap:anywhere;"><strong>CC Email</strong> <span id="email-message-cc"></span></p>
          <?php } ?>
          <p id="email-message-feedback" role="status" aria-live="polite"></p>
          <iframe id="email-message-frame" title="Email message" sandbox
            style="display:none; width:100%; height:60vh; border:0;"></iframe>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <script>
$(function() {
  $('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
  $('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});

  var modal = $('#email-message-modal');
  var frame = $('#email-message-frame');
  var feedback = $('#email-message-feedback');
  var pendingRequest = null;

  $('.js-show-email-message').on('click', function() {
    if (pendingRequest) {
      pendingRequest.abort();
    }
 
    frame.hide().removeAttr('srcdoc');
    feedback.text('Loading message…').show();
    $('#email-message-cc').text($(this).closest('tr').find('.js-email-cc').text());
    modal.modal('show');

    pendingRequest = $.ajax({
      url: 'ajax_email_history_message_test.php',
      type: 'GET',
      dataType: 'text',
      data: {sno: $(this).attr('data-sno')}
    }).done(function(message, status, xhr) {
      var contentType = xhr.getResponseHeader('Content-Type') || '';
      if (contentType.indexOf('text/plain') !== 0) {
        feedback.text('Could not load this message. Please try again.');
        return;
      }
      if ($.trim(message) === '') {
        feedback.text('This email has no message.');
        return;
      }

      frame.attr('srcdoc', message).show();
      feedback.hide();
    }).fail(function(xhr, status) {
      if (status !== 'abort') {
        feedback.text(xhr.status === 404
          ? 'Email message not found.'
          : 'Could not load this message. Please try again.');
      }
    }).always(function() {
      pendingRequest = null;
    });
  });

  modal.on('hide.bs.modal', function() {
    if (pendingRequest) {
      pendingRequest.abort();
    }
    frame.hide().removeAttr('srcdoc');
  });
});
</script>
  <?php include_once("footer.php"); ?>
<?php
}

?>
