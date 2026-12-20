<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');

if ($val == 1) {
   

    if (session_id() == '') {
        session_start();
    }

    /* Detect the current filename automatically so links keep working after a rename. */
    $pageFileName = basename($_SERVER['PHP_SELF']);

    /* Safely display a database value inside HTML. */
    function escapeHtml($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    /* ======================================================================
       SECTION 1: LOGGED-IN COMPANY AND BASIC PAGE VARIABLES
       ====================================================================== */
    $companyId = isset($_SESSION['company_id']) ? (int)$_SESSION['company_id'] : 0;
    $userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
    /* Every company has this non-editable Head Office branch in Branch Master.
       It is the default formula scope for payroll. */
    $defaultBranchCode = 'HO-001';
    $errors = array();
    $success = '';

    /* ======================================================================
       SECTION 2: LOAD CURRENT COMPANY BRANCHES FROM BRANCH MASTER
       ====================================================================== */
    $branches = array();
    $branchQuery = "SELECT branch_Code
                    FROM branch_master
                    WHERE company_id = '".$companyId."'
                      AND branch_Code IS NOT NULL
                      AND branch_Code <> ''
                    ORDER BY branch_Code";

    $branchResult = mysqli_query($db, $branchQuery);
    if ($branchResult) {
        while ($branchRow = mysqli_fetch_assoc($branchResult)) {
            $branches[] = $branchRow['branch_Code'];
        }
    }

    /* HO-001 is selected through Head Office Default, not as an override. */
    $overrideBranches = array();
    foreach ($branches as $branch) {
        if ($branch != $defaultBranchCode) {
            $overrideBranches[] = $branch;
        }
    }

    if (!in_array($defaultBranchCode, $branches, true)) {
        $errors[] = 'Head Office branch HO-001 was not found in Branch Master.';
    }

    /* ======================================================================
       SECTION 3: LOAD SALARY COMPONENTS

       company_id = 0       => system component available to all companies
       company_id = current => custom component for the current company only
       A company component overrides a system component with the same code.
       ====================================================================== */
    $components = array();
    $componentQuery = "SELECT
                            component_code,
                            component_name,
                            component_type,
                            source_key,
                            allowed_in_gross,
                            allowed_in_pf,
                            allowed_in_esi,
                            allowed_in_net,
                            allowed_in_ctc,
                            default_operation,
                            display_order
                       FROM payroll_salary_components
                       WHERE is_active = 1
                         AND company_id IN (0, '".$companyId."')
                       ORDER BY company_id, display_order, component_name";

    $componentResult = mysqli_query($db, $componentQuery);
    if ($componentResult) {
        while ($componentRow = mysqli_fetch_assoc($componentResult)) {
            $componentCode = $componentRow['component_code'];
            $components[$componentCode] = $componentRow;
        }
    }

    $profileId = isset($_GET['profile_id']) ? (int)$_GET['profile_id'] : 0;
    if (isset($_POST['profile_id'])) {
        $profileId = (int)$_POST['profile_id'];
    }
	
	
	/*
| Page first time open hone par current active HO-001
| salary formula automatically select aur load hoga.
| GET profile_id diya ho to user ka selected profile hi load hoga.
| POST ke time auto selection nahi chalega.
*/
if (
    $profileId <= 0
    && $_SERVER['REQUEST_METHOD'] === 'GET'
) {
    $today = date('Y-m-d');

    $currentActiveProfileQuery = "
        SELECT id
        FROM payroll_salary_formula_profiles
        WHERE company_id = '".$companyId."'
          AND branch_code = '".$defaultBranchCode."'
          AND scope_type = 'branch'
          AND status = 'active'
          AND effective_from <= '".$today."'
          AND (
                effective_to IS NULL
                OR effective_to = ''
                OR effective_to >= '".$today."'
          )
        ORDER BY
            is_default DESC,
            effective_from DESC,
            id DESC
        LIMIT 1
    ";

    $currentActiveProfileResult = mysqli_query(
        $db,
        $currentActiveProfileQuery
    );

    if (
        $currentActiveProfileResult
        && mysqli_num_rows($currentActiveProfileResult) > 0
    ) {
        $currentActiveProfile = mysqli_fetch_assoc(
            $currentActiveProfileResult
        );

        $profileId = (int)$currentActiveProfile['id'];
    }
}

    /* Starting values for a blank/new profile. */
    $profile = array(
        'profile_name'  => '',
        'description'   => '',
        'scope_type'    => 'branch',
        'branch_code'   => $defaultBranchCode,
        'settings_level'=> 'head_office',
        'effective_from'=> date('Y-m-d'),
        'effective_to'  => '',
        'status'        => 'draft',
        'is_default'    => 1,
        'is_locked'     => 0,
        'version_no'    => 1
    );
    $selected = array(
        'gross'        => array(),
        'pf_employee'  => array(),
        'pf_employer'  => array(),
        'esi_employee' => array(),
        'esi_employer' => array(),
        'net_salary'   => array(),
        'ctc'          => array()
    );

    /* ======================================================================
       SECTION 4: LOAD AN EXISTING PROFILE AND ITS RULES IN EDIT MODE
       ====================================================================== */
    if ($profileId > 0) {
        $profileQuery = "SELECT
                            profile_name,
                            description,
                            scope_type,
                            branch_code,
                            effective_from,
                            effective_to,
                            status,
                            is_default,
                            is_locked,
                            version_no
                         FROM payroll_salary_formula_profiles
                         WHERE id = '".$profileId."'
                           AND company_id = '".$companyId."'
                         LIMIT 1";
        $profileResult = mysqli_query($db, $profileQuery);

        if ($profileResult && mysqli_num_rows($profileResult) > 0) {
            $profileRow = mysqli_fetch_assoc($profileResult);
                $profile = array(
                    'profile_name'   => $profileRow['profile_name'],
                    'description'    => $profileRow['description'],
                    'scope_type'     => $profileRow['scope_type'],
                    'branch_code'    => $profileRow['branch_code'],
                    'settings_level' => ($profileRow['scope_type'] == 'branch' && $profileRow['branch_code'] != $defaultBranchCode) ? 'branch' : 'head_office',
                    'effective_from' => $profileRow['effective_from'],
                    'effective_to'   => $profileRow['effective_to'],
                    'status'         => $profileRow['status'],
                    'is_default'     => $profileRow['is_default'],
                    'is_locked'      => $profileRow['is_locked'],
                    'version_no'     => $profileRow['version_no']
                );
        } else {
            $profileId = 0;
            $errors[] = 'Selected profile is not available for this company.';
        }

        if ($profileId > 0) {
            $ruleQuery = "SELECT formula_type, component_code, operation
                          FROM payroll_salary_formula_rules
                          WHERE profile_id = '".$profileId."'
                          ORDER BY calculation_order, id";

            $ruleResult = mysqli_query($db, $ruleQuery);
            if ($ruleResult) {
                while ($ruleRow = mysqli_fetch_assoc($ruleResult)) {
                    $savedFormulaType = $ruleRow['formula_type'];
                    $savedComponentCode = $ruleRow['component_code'];
                    $savedOperation = $ruleRow['operation'];

                    if (isset($selected[$savedFormulaType])) {
                        $selected[$savedFormulaType][$savedComponentCode] = $savedOperation;
                    }
                }
            }
        }
    }

    /* ======================================================================
       SECTION 5: STARTING SELECTION FOR A NEW PROFILE

       All permitted earnings are selected in Gross Salary.
       PF and ESI are intentionally blank because their wage base may differ
       by company. The user must select the applicable components.
       ====================================================================== */
    if ($profileId == 0) {
        foreach ($components as $code => $component) {
            if ($component['allowed_in_gross']) {
                $selected['gross'][$code] = 'plus';
            }
        }

        $netDefaults = array(
            'gross_salary'        => 'plus',
            'employee_pf'         => 'minus',
            'employee_esi'        => 'minus',
            'employee_welfare'    => 'minus',
            'professional_tax'    => 'minus',
            'tds'                 => 'minus',
            'other_deduction'     => 'minus',
            'loan_deduction'      => 'minus',
            'leave_deduction'     => 'minus'
        );

        $ctcDefaults = array(
            'gross_salary'       => 'plus',
            'employer_pf'        => 'plus',
            'employer_esi'       => 'plus',
            'employer_welfare'   => 'plus',
            'pf_admin_charge'    => 'plus',
            'gratuity'           => 'plus',
			'employer_bonus_provision' => 'plus',
            'insurance_benefit'  => 'plus'
        );

        foreach ($netDefaults as $code => $operation) {
            if (isset($components[$code])) {
                $selected['net_salary'][$code] = $operation;
            }
        }

        foreach ($ctcDefaults as $code => $operation) {
            if (isset($components[$code])) {
                $selected['ctc'][$code] = $operation;
            }
        }
    }

    /* ======================================================================
       SECTION 6: READ SUBMITTED FORM DATA
       ====================================================================== */
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_profile'])) {
        $profile['profile_name'] = mysqli_real_escape_string($db, trim($_POST['profile_name'] ?? ''));
        $profile['description'] = mysqli_real_escape_string($db, trim($_POST['description'] ?? ''));
        $profile['settings_level'] = ($_POST['settings_level'] ?? 'head_office') === 'branch' ? 'branch' : 'head_office';
        $profile['scope_type'] = 'branch';
        if ($profile['settings_level'] == 'head_office') {
            $profile['branch_code'] = $defaultBranchCode;
        } else {
            $profile['branch_code'] = mysqli_real_escape_string($db, trim($_POST['branch_code'] ?? ''));
        }
        $profile['effective_from'] = mysqli_real_escape_string($db, trim($_POST['effective_from'] ?? ''));
        $profile['effective_to'] = mysqli_real_escape_string($db, trim($_POST['effective_to'] ?? ''));
        $profile['status'] = in_array($_POST['status'] ?? '', ['draft', 'active', 'inactive'], true)
            ? $_POST['status']
            : 'draft';
        $profile['is_default'] = isset($_POST['is_default']) ? 1 : 0;

        /* Read every formula separately so the code remains easy to modify. */
        $selected['gross'] = [];
        foreach (($_POST['gross_component'] ?? []) as $code => $value) {
            if (isset($components[$code]) && $components[$code]['allowed_in_gross']) {
                $selected['gross'][$code] = ($_POST['gross_operation'][$code] ?? 'plus') == 'minus' ? 'minus' : 'plus';
            }
        }

        $selected['pf_employee'] = [];
        foreach (($_POST['pf_employee_component'] ?? []) as $code => $value) {
            if (isset($components[$code]) && $components[$code]['allowed_in_pf']) {
                $selected['pf_employee'][$code] = ($_POST['pf_employee_operation'][$code] ?? 'plus') == 'minus' ? 'minus' : 'plus';
            }
        }

        $selected['pf_employer'] = [];
        foreach (($_POST['pf_employer_component'] ?? []) as $code => $value) {
            if (isset($components[$code]) && $components[$code]['allowed_in_pf']) {
                $selected['pf_employer'][$code] = ($_POST['pf_employer_operation'][$code] ?? 'plus') == 'minus' ? 'minus' : 'plus';
            }
        }

        $selected['esi_employee'] = [];
        foreach (($_POST['esi_employee_component'] ?? []) as $code => $value) {
            if (isset($components[$code]) && $components[$code]['allowed_in_esi']) {
                $selected['esi_employee'][$code] = ($_POST['esi_employee_operation'][$code] ?? 'plus') == 'minus' ? 'minus' : 'plus';
            }
        }

        $selected['esi_employer'] = [];
        foreach (($_POST['esi_employer_component'] ?? []) as $code => $value) {
            if (isset($components[$code]) && $components[$code]['allowed_in_esi']) {
                $selected['esi_employer'][$code] = ($_POST['esi_employer_operation'][$code] ?? 'plus') == 'minus' ? 'minus' : 'plus';
            }
        }

        $selected['net_salary'] = [];
        foreach (($_POST['net_salary_component'] ?? []) as $code => $value) {
            if (isset($components[$code]) && $components[$code]['allowed_in_net']) {
                $selected['net_salary'][$code] = ($_POST['net_salary_operation'][$code] ?? 'plus') == 'minus' ? 'minus' : 'plus';
            }
        }

        $selected['ctc'] = [];
        foreach (($_POST['ctc_component'] ?? []) as $code => $value) {
            if (isset($components[$code]) && $components[$code]['allowed_in_ctc']) {
                $selected['ctc'][$code] = ($_POST['ctc_operation'][$code] ?? 'plus') == 'minus' ? 'minus' : 'plus';
            }
        }

        /* Only basic validations are kept. */
        if ($profile['profile_name'] == '') {
            $errors[] = 'Profile name is required.';
        }
        if ($profile['settings_level'] == 'branch' && !in_array($profile['branch_code'], $overrideBranches, true)) {
            $errors[] = 'Please select a valid branch override.';
        }
        if ($profile['effective_from'] == '') {
            $errors[] = 'Effective From date is required.';
        }
        if ($profile['effective_to'] != '' && $profile['effective_to'] < $profile['effective_from']) {
            $errors[] = 'Effective To cannot be before Effective From.';
        }
        if (php8_count($selected['gross']) == 0) {
            $errors[] = 'Select at least one Gross Salary component.';
        }

        /* ==================================================================
           SECTION 7: INSERT OR UPDATE PROFILE USING NORMAL MYSQLI QUERY
           ================================================================== */
        if (php8_count($errors) == 0) {
            $effectiveToSql = $profile['effective_to'] == ''
                ? "NULL"
                : "'".$profile['effective_to']."'";

            if ($profileId > 0) {
                $saveProfileQuery = "UPDATE payroll_salary_formula_profiles SET
                                        branch_code = '".$profile['branch_code']."',
                                        scope_type = '".$profile['scope_type']."',
                                        profile_name = '".$profile['profile_name']."',
                                        description = '".$profile['description']."',
                                        effective_from = '".$profile['effective_from']."',
                                        effective_to = ".$effectiveToSql.",
                                        status = '".$profile['status']."',
                                        is_default = '".$profile['is_default']."',
                                        version_no = version_no + 1,
                                        updated_by = '".$userId."',
                                        updated_at = NOW()
                                     WHERE id = '".$profileId."'
                                       AND company_id = '".$companyId."'";
            } else {
                $saveProfileQuery = "INSERT INTO payroll_salary_formula_profiles
                                    (
                                        company_id, branch_code, scope_type, profile_name,
                                        description, effective_from, effective_to, status,
                                        is_default, is_locked, version_no, created_by,
                                        updated_by, created_at, updated_at
                                    )
                                    VALUES
                                    (
                                        '".$companyId."',
                                        '".$profile['branch_code']."',
                                        '".$profile['scope_type']."',
                                        '".$profile['profile_name']."',
                                        '".$profile['description']."',
                                        '".$profile['effective_from']."',
                                        ".$effectiveToSql.",
                                        '".$profile['status']."',
                                        '".$profile['is_default']."',
                                        '0', '1', '".$userId."', '".$userId."', NOW(), NOW()
                                    )";
            }

            if (mysqli_query($db, $saveProfileQuery)) {
                if ($profileId == 0) {
                    $profileId = mysqli_insert_id($db);
                }

                /* Keep only one primary profile for the same company/branch scope. */
                if ($profile['is_default'] == 1) {
                    $removeOldPrimaryQuery = "UPDATE payroll_salary_formula_profiles
                                              SET is_default = '0'
                                              WHERE company_id = '".$companyId."'
                                                AND branch_code = '".$profile['branch_code']."'
                                                AND id != '".$profileId."'";
                    mysqli_query($db, $removeOldPrimaryQuery);
                }

                /* Remove old formula rows before inserting the current selection. */
                mysqli_query(
                    $db,
                    "DELETE FROM payroll_salary_formula_rules WHERE profile_id = '".$profileId."'"
                );

                /* ==========================================================
                   SECTION 8A: SAVE GROSS SALARY RULES
                   ========================================================== */
                $order = 0;
                foreach ($selected['gross'] as $code => $operation) {
                    $order += 10;
                    $code = mysqli_real_escape_string($db, $code);
                    mysqli_query($db, "INSERT INTO payroll_salary_formula_rules
                        (profile_id, formula_type, component_code, operation, calculation_order, created_at)
                        VALUES ('".$profileId."','gross','".$code."','".$operation."','".$order."',NOW())");
                }

                /* SECTION 8B: SAVE EMPLOYEE PF RULES */
                $order = 0;
                foreach ($selected['pf_employee'] as $code => $operation) {
                    $order += 10;
                    $code = mysqli_real_escape_string($db, $code);
                    mysqli_query($db, "INSERT INTO payroll_salary_formula_rules
                        (profile_id, formula_type, component_code, operation, calculation_order, created_at)
                        VALUES ('".$profileId."','pf_employee','".$code."','".$operation."','".$order."',NOW())");
                }

                /* SECTION 8C: SAVE EMPLOYER PF RULES */
                $order = 0;
                foreach ($selected['pf_employer'] as $code => $operation) {
                    $order += 10;
                    $code = mysqli_real_escape_string($db, $code);
                    mysqli_query($db, "INSERT INTO payroll_salary_formula_rules
                        (profile_id, formula_type, component_code, operation, calculation_order, created_at)
                        VALUES ('".$profileId."','pf_employer','".$code."','".$operation."','".$order."',NOW())");
                }

                /* SECTION 8D: SAVE EMPLOYEE ESI RULES */
                $order = 0;
                foreach ($selected['esi_employee'] as $code => $operation) {
                    $order += 10;
                    $code = mysqli_real_escape_string($db, $code);
                    mysqli_query($db, "INSERT INTO payroll_salary_formula_rules
                        (profile_id, formula_type, component_code, operation, calculation_order, created_at)
                        VALUES ('".$profileId."','esi_employee','".$code."','".$operation."','".$order."',NOW())");
                }

                /* SECTION 8E: SAVE EMPLOYER ESI RULES */
                $order = 0;
                foreach ($selected['esi_employer'] as $code => $operation) {
                    $order += 10;
                    $code = mysqli_real_escape_string($db, $code);
                    mysqli_query($db, "INSERT INTO payroll_salary_formula_rules
                        (profile_id, formula_type, component_code, operation, calculation_order, created_at)
                        VALUES ('".$profileId."','esi_employer','".$code."','".$operation."','".$order."',NOW())");
                }

                /* SECTION 8F: SAVE NET SALARY RULES */
                $order = 0;
                foreach ($selected['net_salary'] as $code => $operation) {
                    $order += 10;
                    $code = mysqli_real_escape_string($db, $code);
                    mysqli_query($db, "INSERT INTO payroll_salary_formula_rules
                        (profile_id, formula_type, component_code, operation, calculation_order, created_at)
                        VALUES ('".$profileId."','net_salary','".$code."','".$operation."','".$order."',NOW())");
                }

                /* SECTION 8G: SAVE CTC RULES */
                $order = 0;
                foreach ($selected['ctc'] as $code => $operation) {
                    $order += 10;
                    $code = mysqli_real_escape_string($db, $code);
                    mysqli_query($db, "INSERT INTO payroll_salary_formula_rules
                        (profile_id, formula_type, component_code, operation, calculation_order, created_at)
                        VALUES ('".$profileId."','ctc','".$code."','".$operation."','".$order."',NOW())");
                }

                $success = 'Salary formula profile saved successfully.';
            } else {
                $errors[] = 'Profile could not be saved: '.mysqli_error($db);
            }
        }
    }

    /* ======================================================================
       SECTION 9: LOAD ALL PROFILES FOR THE LEFT PANEL
       ====================================================================== */
    $profiles = [];
    $profileListQuery = "SELECT
                            id, profile_name, scope_type, branch_code,
                            effective_from, effective_to, status,
                            is_default, is_locked, version_no
                         FROM payroll_salary_formula_profiles
                         WHERE company_id = '".$companyId."'
                         ORDER BY is_default DESC,
                                  status = 'active' DESC,
                                  effective_from DESC,
                                  id DESC";

    $profileListResult = mysqli_query($db, $profileListQuery);
    if ($profileListResult) {
        while ($profileListRow = mysqli_fetch_assoc($profileListResult)) {
            $profiles[] = [
                'id'      => $profileListRow['id'],
                'name'    => $profileListRow['profile_name'],
                'scope'   => $profileListRow['scope_type'],
                'branch'  => $profileListRow['branch_code'],
                'from'    => $profileListRow['effective_from'],
                'to'      => $profileListRow['effective_to'],
                'status'  => $profileListRow['status'],
                'default' => $profileListRow['is_default'],
                'locked'  => $profileListRow['is_locked'],
                'version' => $profileListRow['version_no']
            ];
        }
    }

    visited($_SERVER['REMOTE_ADDR'], 'Visited:HRMS Management/Salary Formula Builder', $_SERVER['REQUEST_URI'], isset($_SERVER['HTTP_REFERER'])?$_SERVER['HTTP_REFERER']:'');
    include_once('head.php'); include_once('header.php'); include_once('sidebar.php');
?>
<style>
.sfb-wrap{padding:18px 15px 35px;background:#f4f7fb}.sfb-hero{background:linear-gradient(125deg,#172554,#2563eb);color:#fff;border-radius:16px;padding:24px;margin-bottom:18px;box-shadow:0 12px 35px rgba(37,99,235,.18)}.sfb-hero h2{margin:0 0 6px;font-weight:700}.sfb-hero p{margin:0;opacity:.88}.sfb-shell{display:flex;gap:18px;align-items:flex-start}.sfb-side{width:285px;flex:0 0 285px;background:#fff;border:1px solid #e5eaf2;border-radius:14px;overflow:hidden;position:sticky;top:12px}.sfb-side-head{padding:16px;border-bottom:1px solid #edf0f5}.sfb-new{display:block;background:#2563eb;color:#fff!important;text-align:center;border-radius:9px;padding:10px;font-weight:600}.sfb-profile{display:block;padding:13px 15px;border-bottom:1px solid #edf0f5;color:#24324a!important}.sfb-profile:hover,.sfb-profile.active{background:#eff6ff}.sfb-profile strong{display:block}.sfb-meta{font-size:12px;color:#718096;margin-top:4px}.sfb-main{min-width:0;flex:1}.sfb-card{background:#fff;border:1px solid #e5eaf2;border-radius:14px;padding:20px;margin-bottom:16px;box-shadow:0 4px 15px rgba(15,23,42,.035)}.sfb-title{display:flex;align-items:flex-start;gap:12px;margin-bottom:16px}.sfb-number{width:34px;height:34px;border-radius:10px;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;font-weight:700;flex:0 0 34px}.sfb-title h4{margin:0 0 4px;font-weight:700}.sfb-title p{margin:0;color:#64748b}.sfb-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.sfb-field label{display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:6px}.sfb-field input,.sfb-field select,.sfb-field textarea{width:100%;border:1px solid #d8e0eb;border-radius:8px;padding:9px 11px;background:#fff}.sfb-field textarea{height:76px;resize:vertical}.sfb-span{grid-column:1/-1}.sfb-branch{display:none}.sfb-components{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.sfb-component{border:1px solid #e2e8f0;border-radius:10px;padding:11px;display:flex;align-items:center;gap:10px;transition:.2s}.sfb-component.on{border-color:#60a5fa;background:#f0f7ff}.sfb-component input[type=checkbox]{width:17px;height:17px}.sfb-component label{flex:1;margin:0;cursor:pointer}.sfb-component select{width:74px;border:1px solid #d8e0eb;border-radius:7px;padding:6px}.sfb-preview{margin-top:12px;border-radius:9px;background:#f8fafc;padding:11px 13px;color:#475569;font-size:13px}.sfb-preview strong{color:#1e293b}.sfb-alert{border-radius:10px;padding:12px 15px;margin-bottom:14px}.sfb-error{background:#fff1f2;color:#9f1239;border:1px solid #fecdd3}.sfb-success{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}.sfb-actions{position:sticky;bottom:0;background:rgba(255,255,255,.96);border:1px solid #dbe4ef;border-radius:12px;padding:12px 16px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 -8px 28px rgba(15,23,42,.08);z-index:5}.sfb-save{border:0;background:#16a34a;color:#fff;border-radius:9px;padding:11px 24px;font-weight:700}.sfb-save[disabled]{background:#94a3b8}.sfb-badge{display:inline-block;border-radius:20px;padding:2px 8px;font-size:11px;background:#e2e8f0;margin-right:4px}.sfb-badge.active{background:#dcfce7;color:#166534}.sfb-note{background:#fffbeb;border:1px solid #fde68a;color:#854d0e;border-radius:9px;padding:10px 12px;margin-bottom:14px}.sfb-help{display:block;color:#64748b;font-size:12px;font-weight:400;margin:5px 0 0 24px;line-height:1.45}.sfb-summary{background:#eff6ff;border:1px solid #bfdbfe;color:#1e3a8a;border-radius:10px;padding:12px 15px;margin-bottom:16px}.sfb-empty{padding:22px;text-align:center;color:#718096}@media(max-width:1000px){.sfb-shell{display:block}.sfb-side{width:100%;position:static;margin-bottom:16px}.sfb-components{grid-template-columns:1fr}}@media(max-width:650px){.sfb-grid{grid-template-columns:1fr}.sfb-span{grid-column:auto}.sfb-wrap{padding:10px}.sfb-card{padding:15px}.sfb-actions{display:block}.sfb-save{width:100%;margin-top:9px}}
</style>
<div class="content-wrapper"><section class="content-bar"><ol class="breadcrumb"><li><a href="../index.php"><i class="fa fa-home"></i> Dashboard</a></li><li><a href="index.php">Human Resource</a></li><li class="active">Salary Formula Builder</li></ol></section>
<section class="sfb-wrap">
  <div class="sfb-hero"><h2>Salary Formula Builder</h2><p>Define the default formula for HO-001, then create an override only when another branch needs different salary rules.</p></div>
  <div class="sfb-summary"><strong>New profile starting selection:</strong> all permitted earnings are selected for Gross Salary; standard employee deductions are selected for Net Salary; employer costs are selected for CTC. PF and ESI wage-base components are not selected automatically and must be configured.</div>
  <?php if (php8_count($errors) > 0) { ?>
      <div class="sfb-alert sfb-error">
          <strong>Please correct:</strong>
          <ul>
              <?php foreach ($errors as $error) { ?>
                  <li><?php echo escapeHtml($error); ?></li>
              <?php } ?>
          </ul>
      </div>
  <?php } ?>

  <?php if ($success != '') { ?>
      <div class="sfb-alert sfb-success">
          <?php echo escapeHtml($success); ?>
      </div>
  <?php } ?>

  <div class="sfb-shell">
    <aside class="sfb-side">
      <div class="sfb-side-head">
          <a class="sfb-new" href="<?php echo escapeHtml($pageFileName); ?>">+ New Formula Profile</a>
      </div>

      <?php if (php8_count($profiles) == 0) { ?>
          <div class="sfb-empty">No profile created yet.</div>
      <?php } ?>

      <?php foreach ($profiles as $item) { ?>
          <a class="sfb-profile <?php echo ($profileId == $item['id']) ? 'active' : ''; ?>"
             href="<?php echo escapeHtml($pageFileName); ?>?profile_id=<?php echo (int)$item['id']; ?>">

              <strong><?php echo escapeHtml($item['name']); ?></strong>

              <span class="sfb-meta">
                  <?php
                  if ($item['scope'] == 'branch' && $item['branch'] == $defaultBranchCode) {
                      echo 'Head Office Default: ' . escapeHtml($defaultBranchCode);
                  } elseif ($item['scope'] == 'branch') {
                      echo 'Branch Override: ' . escapeHtml($item['branch']);
                  } else {
                      echo 'Old Company Setup';
                  }
                  ?>
                  · v<?php echo (int)$item['version']; ?>
              </span>

              <span class="sfb-badge <?php echo escapeHtml($item['status']); ?>">
                  <?php echo escapeHtml(ucfirst($item['status'])); ?>
              </span>

              <?php if ($item['default']) { ?>
                  <span class="sfb-badge">Primary</span>
              <?php } ?>

              <?php if ($item['locked']) { ?>
                  <span class="sfb-badge">Locked</span>
              <?php } ?>
          </a>
      <?php } ?>
    </aside>

    <main class="sfb-main">
    <form method="post"
          action="<?php echo escapeHtml($pageFileName); ?><?php echo ($profileId > 0) ? '?profile_id='.(int)$profileId : ''; ?>"
          id="formulaForm">

      <input type="hidden" name="profile_id" value="<?php echo (int)$profileId; ?>">
      <section class="sfb-card"><div class="sfb-title"><span class="sfb-number">1</span><div><h4>Profile & Scope</h4><p>HO-001 is the default payroll formula. Use an override only for a branch with different rules.</p></div></div>
        <?php if(!empty($profile['is_locked'])){ ?><div class="sfb-note"><i class="fa fa-lock"></i> This version is locked and cannot be edited because it may be linked to payroll history. Create a new version for future changes.</div><?php } ?>
        <div class="sfb-grid"><div class="sfb-field"><label>Profile Name *</label><input maxlength="150" required name="profile_name" value="<?php echo escapeHtml($profile['profile_name']); ?>" placeholder="e.g. Default Salary Formula"></div><div class="sfb-field"><label>Settings Level *</label><select name="settings_level" id="settingsLevel"><option value="head_office" <?php echo $profile['settings_level']==='head_office'?'selected':''; ?>>Head Office Default (HO-001)</option><option value="branch" <?php echo $profile['settings_level']==='branch'?'selected':''; ?>>Other Branch Override</option></select><span class="sfb-help">Branches without their own override automatically use the HO-001 formula.</span></div>
          <div class="sfb-field sfb-branch" id="branchField"><label>Branch Override (Branch Master) *</label><select name="branch_code"><option value="">Select Branch</option><?php foreach($overrideBranches as $branch){ ?><option value="<?php echo escapeHtml($branch); ?>" <?php echo $profile['branch_code']===$branch?'selected':''; ?>><?php echo escapeHtml($branch); ?></option><?php } ?></select></div>
          <div class="sfb-field"><label>Status *</label><select name="status"><option value="draft" <?php echo $profile['status']==='draft'?'selected':''; ?>>Draft</option><option value="active" <?php echo $profile['status']==='active'?'selected':''; ?>>Active</option><option value="inactive" <?php echo $profile['status']==='inactive'?'selected':''; ?>>Inactive</option></select></div>
          <div class="sfb-field"><label>Effective From *</label><input type="date" required name="effective_from" value="<?php echo escapeHtml($profile['effective_from']); ?>"></div><div class="sfb-field"><label>Effective To (optional)</label><input type="date" name="effective_to" value="<?php echo escapeHtml($profile['effective_to']); ?>"></div>
          <div class="sfb-field sfb-span"><label>Description</label><textarea maxlength="500" name="description" placeholder="Describe when this profile should be used..."><?php echo escapeHtml($profile['description']); ?></textarea></div>
          <div class="sfb-field sfb-span">
              <label><input type="checkbox" name="is_default" value="1" <?php echo !empty($profile['is_default'])?'checked':''; ?>> Set as the primary profile for this scope</label>
              <span class="sfb-help">For HO-001, it becomes the default formula for branches without an override. For another branch, it becomes that branch's primary formula. Saving it removes the Primary mark from other profiles of the same branch.</span>
          </div>
        </div>
      </section>
      <!-- ================================================================
           SECTION 2: GROSS SALARY
           ================================================================ -->
      <section class="sfb-card formula-section">
        <div class="sfb-title"><span class="sfb-number">2</span><div><h4>Gross Salary</h4><p>Select earnings to add in Gross Salary.</p></div></div>
        <div class="sfb-components">
          <?php foreach ($components as $componentCode => $component) { ?>
            <?php if ($component['allowed_in_gross'] != 1) { continue; } ?>
            <?php $checked = isset($selected['gross'][$componentCode]); ?>
            <?php $operation = $checked ? $selected['gross'][$componentCode] : $component['default_operation']; ?>
            <div class="sfb-component <?php echo $checked ? 'on' : ''; ?>">
              <input class="rule-check" type="checkbox" id="gross_<?php echo escapeHtml($componentCode); ?>" name="gross_component[<?php echo escapeHtml($componentCode); ?>]" value="1" <?php echo $checked ? 'checked' : ''; ?>>
              <label for="gross_<?php echo escapeHtml($componentCode); ?>"><strong><?php echo escapeHtml($component['component_name']); ?></strong></label>
              <select class="rule-op" name="gross_operation[<?php echo escapeHtml($componentCode); ?>]"><option value="plus" <?php echo $operation == 'plus' ? 'selected' : ''; ?>>+</option><option value="minus" <?php echo $operation == 'minus' ? 'selected' : ''; ?>>−</option></select>
            </div>
          <?php } ?>
        </div>
        <div class="sfb-preview"><strong>Formula preview:</strong> <span class="preview-text">No component selected</span></div>
      </section>

      <!-- SECTION 3: EMPLOYEE PF WAGE BASE -->
      <section class="sfb-card formula-section">
        <div class="sfb-title"><span class="sfb-number">3</span><div><h4>Employee PF Wage Base</h4><p>Select components on which Employee PF will be calculated.</p></div></div>
        <div class="sfb-components">
          <?php foreach ($components as $componentCode => $component) { ?>
            <?php if ($component['allowed_in_pf'] != 1) { continue; } ?>
            <?php $checked = isset($selected['pf_employee'][$componentCode]); ?>
            <?php $operation = $checked ? $selected['pf_employee'][$componentCode] : $component['default_operation']; ?>
            <div class="sfb-component <?php echo $checked ? 'on' : ''; ?>">
              <input class="rule-check" type="checkbox" id="pf_employee_<?php echo escapeHtml($componentCode); ?>" name="pf_employee_component[<?php echo escapeHtml($componentCode); ?>]" value="1" <?php echo $checked ? 'checked' : ''; ?>>
              <label for="pf_employee_<?php echo escapeHtml($componentCode); ?>"><strong><?php echo escapeHtml($component['component_name']); ?></strong></label>
              <select class="rule-op" name="pf_employee_operation[<?php echo escapeHtml($componentCode); ?>]"><option value="plus" <?php echo $operation == 'plus' ? 'selected' : ''; ?>>+</option><option value="minus" <?php echo $operation == 'minus' ? 'selected' : ''; ?>>−</option></select>
            </div>
          <?php } ?>
        </div>
        <div class="sfb-preview"><strong>Formula preview:</strong> <span class="preview-text">No component selected</span></div>
      </section>

      <!-- SECTION 4: EMPLOYER PF WAGE BASE -->
      <section class="sfb-card formula-section">
        <div class="sfb-title"><span class="sfb-number">4</span><div><h4>Employer PF Wage Base</h4><p>Select components on which Employer PF will be calculated.</p></div></div>
        <div class="sfb-components">
          <?php foreach ($components as $componentCode => $component) { ?>
            <?php if ($component['allowed_in_pf'] != 1) { continue; } ?>
            <?php $checked = isset($selected['pf_employer'][$componentCode]); ?>
            <?php $operation = $checked ? $selected['pf_employer'][$componentCode] : $component['default_operation']; ?>
            <div class="sfb-component <?php echo $checked ? 'on' : ''; ?>">
              <input class="rule-check" type="checkbox" id="pf_employer_<?php echo escapeHtml($componentCode); ?>" name="pf_employer_component[<?php echo escapeHtml($componentCode); ?>]" value="1" <?php echo $checked ? 'checked' : ''; ?>>
              <label for="pf_employer_<?php echo escapeHtml($componentCode); ?>"><strong><?php echo escapeHtml($component['component_name']); ?></strong></label>
              <select class="rule-op" name="pf_employer_operation[<?php echo escapeHtml($componentCode); ?>]"><option value="plus" <?php echo $operation == 'plus' ? 'selected' : ''; ?>>+</option><option value="minus" <?php echo $operation == 'minus' ? 'selected' : ''; ?>>−</option></select>
            </div>
          <?php } ?>
        </div>
        <div class="sfb-preview"><strong>Formula preview:</strong> <span class="preview-text">No component selected</span></div>
      </section>

      <!-- SECTION 5: EMPLOYEE ESI WAGE BASE -->
      <section class="sfb-card formula-section">
        <div class="sfb-title"><span class="sfb-number">5</span><div><h4>Employee ESI Wage Base</h4><p>Select components on which Employee ESI will be calculated.</p></div></div>
        <div class="sfb-components">
          <?php foreach ($components as $componentCode => $component) { ?>
            <?php if ($component['allowed_in_esi'] != 1) { continue; } ?>
            <?php $checked = isset($selected['esi_employee'][$componentCode]); ?>
            <?php $operation = $checked ? $selected['esi_employee'][$componentCode] : $component['default_operation']; ?>
            <div class="sfb-component <?php echo $checked ? 'on' : ''; ?>">
              <input class="rule-check" type="checkbox" id="esi_employee_<?php echo escapeHtml($componentCode); ?>" name="esi_employee_component[<?php echo escapeHtml($componentCode); ?>]" value="1" <?php echo $checked ? 'checked' : ''; ?>>
              <label for="esi_employee_<?php echo escapeHtml($componentCode); ?>"><strong><?php echo escapeHtml($component['component_name']); ?></strong></label>
              <select class="rule-op" name="esi_employee_operation[<?php echo escapeHtml($componentCode); ?>]"><option value="plus" <?php echo $operation == 'plus' ? 'selected' : ''; ?>>+</option><option value="minus" <?php echo $operation == 'minus' ? 'selected' : ''; ?>>−</option></select>
            </div>
          <?php } ?>
        </div>
        <div class="sfb-preview"><strong>Formula preview:</strong> <span class="preview-text">No component selected</span></div>
      </section>

      <!-- SECTION 6: EMPLOYER ESI WAGE BASE -->
      <section class="sfb-card formula-section">
        <div class="sfb-title"><span class="sfb-number">6</span><div><h4>Employer ESI Wage Base</h4><p>Select components on which Employer ESI will be calculated.</p></div></div>
        <div class="sfb-components">
          <?php foreach ($components as $componentCode => $component) { ?>
            <?php if ($component['allowed_in_esi'] != 1) { continue; } ?>
            <?php $checked = isset($selected['esi_employer'][$componentCode]); ?>
            <?php $operation = $checked ? $selected['esi_employer'][$componentCode] : $component['default_operation']; ?>
            <div class="sfb-component <?php echo $checked ? 'on' : ''; ?>">
              <input class="rule-check" type="checkbox" id="esi_employer_<?php echo escapeHtml($componentCode); ?>" name="esi_employer_component[<?php echo escapeHtml($componentCode); ?>]" value="1" <?php echo $checked ? 'checked' : ''; ?>>
              <label for="esi_employer_<?php echo escapeHtml($componentCode); ?>"><strong><?php echo escapeHtml($component['component_name']); ?></strong></label>
              <select class="rule-op" name="esi_employer_operation[<?php echo escapeHtml($componentCode); ?>]"><option value="plus" <?php echo $operation == 'plus' ? 'selected' : ''; ?>>+</option><option value="minus" <?php echo $operation == 'minus' ? 'selected' : ''; ?>>−</option></select>
            </div>
          <?php } ?>
        </div>
        <div class="sfb-preview"><strong>Formula preview:</strong> <span class="preview-text">No component selected</span></div>
      </section>

      <!-- SECTION 7: NET SALARY -->
      <section class="sfb-card formula-section">
        <div class="sfb-title"><span class="sfb-number">7</span><div><h4>Net Salary</h4><p>Add Gross Salary and subtract employee deductions.</p></div></div>
        <div class="sfb-components">
          <?php foreach ($components as $componentCode => $component) { ?>
            <?php if ($component['allowed_in_net'] != 1) { continue; } ?>
            <?php $checked = isset($selected['net_salary'][$componentCode]); ?>
            <?php $operation = $checked ? $selected['net_salary'][$componentCode] : $component['default_operation']; ?>
            <div class="sfb-component <?php echo $checked ? 'on' : ''; ?>">
              <input class="rule-check" type="checkbox" id="net_salary_<?php echo escapeHtml($componentCode); ?>" name="net_salary_component[<?php echo escapeHtml($componentCode); ?>]" value="1" <?php echo $checked ? 'checked' : ''; ?>>
              <label for="net_salary_<?php echo escapeHtml($componentCode); ?>"><strong><?php echo escapeHtml($component['component_name']); ?></strong></label>
              <select class="rule-op" name="net_salary_operation[<?php echo escapeHtml($componentCode); ?>]"><option value="plus" <?php echo $operation == 'plus' ? 'selected' : ''; ?>>+</option><option value="minus" <?php echo $operation == 'minus' ? 'selected' : ''; ?>>−</option></select>
            </div>
          <?php } ?>
        </div>
        <div class="sfb-preview"><strong>Formula preview:</strong> <span class="preview-text">No component selected</span></div>
      </section>

      <!-- SECTION 8: CTC -->
      <section class="sfb-card formula-section">
        <div class="sfb-title"><span class="sfb-number">8</span><div><h4>Cost to Company (CTC)</h4><p>Add Gross Salary and applicable employer contributions.</p></div></div>
        <div class="sfb-components">
          <?php foreach ($components as $componentCode => $component) { ?>
            <?php if ($component['allowed_in_ctc'] != 1) { continue; } ?>
            <?php $checked = isset($selected['ctc'][$componentCode]); ?>
            <?php $operation = $checked ? $selected['ctc'][$componentCode] : $component['default_operation']; ?>
            <div class="sfb-component <?php echo $checked ? 'on' : ''; ?>">
              <input class="rule-check" type="checkbox" id="ctc_<?php echo escapeHtml($componentCode); ?>" name="ctc_component[<?php echo escapeHtml($componentCode); ?>]" value="1" <?php echo $checked ? 'checked' : ''; ?>>
              <label for="ctc_<?php echo escapeHtml($componentCode); ?>"><strong><?php echo escapeHtml($component['component_name']); ?></strong></label>
              <select class="rule-op" name="ctc_operation[<?php echo escapeHtml($componentCode); ?>]"><option value="plus" <?php echo $operation == 'plus' ? 'selected' : ''; ?>>+</option><option value="minus" <?php echo $operation == 'minus' ? 'selected' : ''; ?>>−</option></select>
            </div>
          <?php } ?>
        </div>
        <div class="sfb-preview"><strong>Formula preview:</strong> <span class="preview-text">No component selected</span></div>
      </section>
      <div class="sfb-actions"><span><?php echo $profileId>0?'Editing profile version '.(int)$profile['version_no']:'Creating a new independent profile'; ?></span><button class="sfb-save" type="submit" name="save_profile" value="1" <?php echo !empty($profile['is_locked'])?'disabled':''; ?>><i class="fa fa-save"></i> Save Formula Profile</button></div>
    </form></main>
  </div>
</section></div>
<script>
(function () {

    /* Display the branch dropdown only for an override. */
    function showOrHideBranch() {
        var scopeDropdown = document.getElementById('settingsLevel');
        var branchField = document.getElementById('branchField');

        if (!scopeDropdown || !branchField) {
            return;
        }

        if (scopeDropdown.value === 'branch') {
            branchField.style.display = 'block';
        } else {
            branchField.style.display = 'none';
        }
    }

    /* Display selected components in a readable formula preview. */
    function updateFormulaPreview(formulaSection) {
        var formulaParts = [];
        var componentCards = formulaSection.querySelectorAll('.sfb-component');

        for (var index = 0; index < componentCards.length; index++) {
            var currentCard = componentCards[index];
            var checkbox = currentCard.querySelector('.rule-check');
            var operation = currentCard.querySelector('.rule-op');
            var componentName = currentCard.querySelector('label strong');

            currentCard.className = checkbox.checked
                ? 'sfb-component on'
                : 'sfb-component';

            if (checkbox.checked) {
                var sign = operation.value === 'minus' ? '− ' : '+ ';
                formulaParts.push(sign + componentName.textContent);
            }
        }

        var previewBox = formulaSection.querySelector('.preview-text');
        previewBox.textContent = formulaParts.length > 0
            ? formulaParts.join(' ')
            : 'No component selected';
    }

    var scopeDropdown = document.getElementById('settingsLevel');
    if (scopeDropdown) {
        scopeDropdown.onchange = showOrHideBranch;
    }
    showOrHideBranch();

    var formulaSections = document.querySelectorAll('.formula-section');
    for (var sectionIndex = 0; sectionIndex < formulaSections.length; sectionIndex++) {
        (function (currentSection) {
            var controls = currentSection.querySelectorAll('input,select');

            for (var controlIndex = 0; controlIndex < controls.length; controlIndex++) {
                controls[controlIndex].onchange = function () {
                    updateFormulaPreview(currentSection);
                };
            }

            updateFormulaPreview(currentSection);
        })(formulaSections[sectionIndex]);
    }

    /* Run basic date and branch validation before form submission. */
    var formulaForm = document.getElementById('formulaForm');
    if (formulaForm) {
        formulaForm.onsubmit = function () {
            var effectiveFrom = formulaForm.elements['effective_from'].value;
            var effectiveTo = formulaForm.elements['effective_to'].value;
            var selectedScope = formulaForm.elements['settings_level'].value;
            var selectedBranch = formulaForm.elements['branch_code'].value;

            if (effectiveTo && effectiveFrom && effectiveTo < effectiveFrom) {
                alert('Effective To cannot be before Effective From.');
                return false;
            }

            if (selectedScope === 'branch' && !selectedBranch) {
                alert('Please select a branch override from Branch Master.');
                return false;
            }

            return true;
        };
    }
})();
</script>
<?php include_once('footer.php'); } ?>
