<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

include_once('chklogin.php');

require_once('../config.php');

header(
    'Content-Type: application/json'
);


if ($val != 1) {

    echo json_encode(
        array(
            'success' => false,
            'message' => 'Session expired'
        )
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| COMPANY
|--------------------------------------------------------------------------
*/

$company =
    isset($_SESSION['company'])
    ? $_SESSION['company']
    : '';


$companyEsc =
    mysqli_real_escape_string(
        $conn,
        $company
    );


/*
|--------------------------------------------------------------------------
| GET lead_info COLUMNS
|--------------------------------------------------------------------------
*/

function getLeadColumns($conn)
{
    static $columns = null;


    if(
        $columns !== null
    )
    {
        return $columns;
    }


    $columns =
        array();


    $qry =
        "SHOW COLUMNS
         FROM lead_info";


    $rs =
        mysqli_query(
            $conn,
            $qry
        );


    while(
        $row =
        mysqli_fetch_assoc($rs)
    )
    {

        $columns[] =
            $row['Field'];

    }


    return $columns;
}


/*
|--------------------------------------------------------------------------
| PRETTY COLUMN NAME
|--------------------------------------------------------------------------
*/

function prettyColumnName($name)
{
    $name =
        str_replace(
            '_',
            ' ',
            $name
        );


    $name =
        ucwords(
            $name
        );


    return $name;
}


/*
|--------------------------------------------------------------------------
| ACTION
|--------------------------------------------------------------------------
*/

$action =
    isset($_REQUEST['action'])
    ? $_REQUEST['action']
    : '';


/*
|--------------------------------------------------------------------------
| COLUMN STRUCTURE
|--------------------------------------------------------------------------
*/

if(
    $action == 'columns'
)
{

    $dbColumns =
        getLeadColumns(
            $conn
        );


    $returnColumns =
        array();


    foreach(
        $dbColumns
        as $field
    )
    {

        $returnColumns[] =
            array(

                'name' =>
                    $field,

                'title' =>
                    prettyColumnName(
                        $field
                    )

            );

    }


    echo json_encode(
        array(
            'success' => true,
            'columns' => $returnColumns
        )
    );


    exit;
}


/*
|--------------------------------------------------------------------------
| FILTER DROPDOWN OPTIONS
|--------------------------------------------------------------------------
*/

if(
    $action == 'filter_options'
)
{

    /*
    |--------------------------------------------------------------------------
    | IMPORTANT ALLOWLIST
    |--------------------------------------------------------------------------
    */

    $allowedFilters =
        array(

            'state',
            'city',
            'source',
            'status',
            'campaign_name',
            'campaign_id',
            'ad_id',
            'adgroup_id',
            'page_id',
            'form_name',
            'adset_name',
            'product'

        );


    $field =
        isset($_GET['field'])
        ? $_GET['field']
        : '';


    if(
        !in_array(
            $field,
            $allowedFilters
        )
    )
    {

        echo json_encode(
            array(
                'results' =>
                    array()
            )
        );

        exit;
    }


    $search =
        isset($_GET['q'])
        ? trim($_GET['q'])
        : '';


    $searchEsc =
        mysqli_real_escape_string(
            $conn,
            $search
        );


    /*
    |--------------------------------------------------------------------------
    | AJAX DISTINCT
    |--------------------------------------------------------------------------
    |
    | Maximum only 50 options.
    |
    */

    $sql =
        "SELECT DISTINCT `".$field."`
         FROM lead_info
         WHERE company='".$companyEsc."'
           AND `".$field."` IS NOT NULL
           AND `".$field."` <> ''";


    if(
        $search != ''
    )
    {

        $sql .=
            " AND `".$field."`
              LIKE '%".$searchEsc."%'";

    }


    $sql .=
        " ORDER BY `".$field."`
          LIMIT 50";


    $rs =
        mysqli_query(
            $conn,
            $sql
        );


    $results =
        array();


    if(
        $rs
    )
    {

        while(
            $row =
            mysqli_fetch_assoc($rs)
        )
        {

            $value =
                $row[$field];


            $results[] =
                array(

                    'id' =>
                        $value,

                    'text' =>
                        $value

                );

        }

    }


    echo json_encode(
        array(
            'results' =>
                $results
        )
    );


    exit;
}


/*
|--------------------------------------------------------------------------
| DATATABLE DATA
|--------------------------------------------------------------------------
*/

if(
    $action == 'data'
)
{

    $dbColumns =
        getLeadColumns(
            $conn
        );


    /*
    |--------------------------------------------------------------------------
    | DATATABLE PARAMS
    |--------------------------------------------------------------------------
    */

    $draw =
        isset($_POST['draw'])
        ? intval($_POST['draw'])
        : 1;


    $start =
        isset($_POST['start'])
        ? intval($_POST['start'])
        : 0;


    $length =
        isset($_POST['length'])
        ? intval($_POST['length'])
        : 25;


    /*
    |--------------------------------------------------------------------------
    | LIMIT MAXIMUM
    |--------------------------------------------------------------------------
    */

    if(
        $length <= 0 ||
        $length > 100
    )
    {
        $length = 25;
    }


    /*
    |--------------------------------------------------------------------------
    | BASE WHERE
    |--------------------------------------------------------------------------
    */

    $conditions =
        array();


    $conditions[] =
        "company='".$companyEsc."'";


    /*
    |--------------------------------------------------------------------------
    | SAME RULE AS OLD PAGE
    |--------------------------------------------------------------------------
    */

    $conditions[] =
        "status <> 'Junk Lead'";


    /*
    |--------------------------------------------------------------------------
    | CUSTOM FILTERS
    |--------------------------------------------------------------------------
    */

    $filters =
        isset($_POST['filters'])
        ? $_POST['filters']
        : array();


    $exactFilterFields =
        array(

            'state',
            'city',
            'source',
            'status',
            'campaign_name',
            'campaign_id',
            'ad_id',
            'adgroup_id',
            'page_id',
            'form_name',
            'adset_name'

        );


    foreach(
        $exactFilterFields
        as $field
    )
    {

        if(
            isset($filters[$field]) &&
            $filters[$field] !== ''
        )
        {

            $value =
                mysqli_real_escape_string(
                    $conn,
                    $filters[$field]
                );


            $conditions[] =
                "`".$field."`='".$value."'";

        }

    }


    /*
    |--------------------------------------------------------------------------
    | PRODUCT
    |--------------------------------------------------------------------------
    */

    if(
        isset($filters['product']) &&
        $filters['product'] !== ''
    )
    {

        if(
            $filters['product'] ==
            '__BLANK__'
        )
        {

            $conditions[] =
                "(
                    product=''
                    OR product IS NULL
                )";

        }
        else
        {

            $product =
                mysqli_real_escape_string(
                    $conn,
                    $filters['product']
                );


            $conditions[] =
                "product='".$product."'";

        }

    }


    /*
    |--------------------------------------------------------------------------
    | DATE RANGE
    |--------------------------------------------------------------------------
    */

    if(
        isset($filters['s_date']) &&
        $filters['s_date'] != ''
    )
    {

        $sDate =
            mysqli_real_escape_string(
                $conn,
                $filters['s_date']
            );


        $conditions[] =
            "date >= '".$sDate." 00:00:00'";

    }


    if(
        isset($filters['e_date']) &&
        $filters['e_date'] != ''
    )
    {

        $eDate =
            mysqli_real_escape_string(
                $conn,
                $filters['e_date']
            );


        /*
        |--------------------------------------------------------------------------
        | < next day allows index usage
        |--------------------------------------------------------------------------
        */

        $nextDate =
            date(
                'Y-m-d',
                strtotime(
                    $eDate .
                    ' +1 day'
                )
            );


        $conditions[] =
            "date < '".$nextDate." 00:00:00'";

    }


    /*
    |--------------------------------------------------------------------------
    | DEAL SIZE
    |--------------------------------------------------------------------------
    */

    if(
        isset($filters['price_min']) &&
        $filters['price_min'] !== ''
    )
    {

        $min =
            floatval(
                $filters['price_min']
            );


        $conditions[] =
            "CAST(dealsize AS DECIMAL(15,2))
             >= ".$min;

    }


    if(
        isset($filters['price_max']) &&
        $filters['price_max'] !== ''
    )
    {

        $max =
            floatval(
                $filters['price_max']
            );


        $conditions[] =
            "CAST(dealsize AS DECIMAL(15,2))
             <= ".$max;

    }


    /*
    |--------------------------------------------------------------------------
    | GLOBAL DATATABLE SEARCH
    |--------------------------------------------------------------------------
    |
    | Do NOT search all 50+ columns.
    | It becomes extremely slow.
    |
    */

    $globalSearch =
        '';


    if(
        isset($_POST['search']['value'])
    )
    {

        $globalSearch =
            trim(
                $_POST['search']['value']
            );

    }


    if(
        $globalSearch != ''
    )
    {

        $search =
            mysqli_real_escape_string(
                $conn,
                $globalSearch
            );


        $searchFields =
            array(

                'sno',
                'person_name',
                'lead_company',
                'contact',
                'email',
                'product',
                'source',
                'status',
                'campaign_name',
                'campaign_id',
                'ad_id',
                'adgroup_id',
                'page_id',
                'form_name',
                'adset_name',
                'state',
                'city'

            );


        $searchConditions =
            array();


        foreach(
            $searchFields
            as $field
        )
        {

            if(
                in_array(
                    $field,
                    $dbColumns
                )
            )
            {

                $searchConditions[] =
                    "`".$field."`
                     LIKE '%".$search."%'";

            }

        }


        if(
            php8_count($searchConditions) > 0
        )
        {

            $conditions[] =
                "(" .
                implode(
                    " OR ",
                    $searchConditions
                ) .
                ")";

        }

    }


    /*
    |--------------------------------------------------------------------------
    | WHERE
    |--------------------------------------------------------------------------
    */

    $whereSql =
        implode(
            " AND ",
            $conditions
        );


    /*
    |--------------------------------------------------------------------------
    | TOTAL WITHOUT USER FILTER
    |--------------------------------------------------------------------------
    */

    $totalSql =
        "SELECT COUNT(*) AS total
         FROM lead_info
         WHERE company='".$companyEsc."'
           AND status <> 'Junk Lead'";


    $totalResult =
        mysqli_query(
            $conn,
            $totalSql
        );


    $totalRow =
        mysqli_fetch_assoc(
            $totalResult
        );


    $recordsTotal =
        intval(
            $totalRow['total']
        );


    /*
    |--------------------------------------------------------------------------
    | FILTERED COUNT
    |--------------------------------------------------------------------------
    */

    $filteredSql =
        "SELECT COUNT(*) AS total
         FROM lead_info
         WHERE ".$whereSql;


    $filteredResult =
        mysqli_query(
            $conn,
            $filteredSql
        );


    $filteredRow =
        mysqli_fetch_assoc(
            $filteredResult
        );


    $recordsFiltered =
        intval(
            $filteredRow['total']
        );


    /*
    |--------------------------------------------------------------------------
    | SORT
    |--------------------------------------------------------------------------
    */

    $orderField =
        'sno';


    $orderDir =
        'DESC';


    if(
        isset($_POST['order'][0])
    )
    {

        $columnIndex =
            intval(
                $_POST['order'][0]['column']
            );


        if(
            isset(
                $_POST['columns']
                [$columnIndex]
                ['data']
            )
        )
        {

            $requestedField =
                $_POST['columns']
                [$columnIndex]
                ['data'];


            if(
                in_array(
                    $requestedField,
                    $dbColumns
                )
            )
            {

                $orderField =
                    $requestedField;

            }

        }


        if(
            isset(
                $_POST['order'][0]['dir']
            ) &&
            strtolower(
                $_POST['order'][0]['dir']
            ) == 'asc'
        )
        {

            $orderDir =
                'ASC';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | SELECT COLUMNS
    |--------------------------------------------------------------------------
    */

    $selectColumns =
        array();


    foreach(
        $dbColumns
        as $field
    )
    {

        $selectColumns[] =
            "`".$field."`";

    }


    /*
    |--------------------------------------------------------------------------
    | MAIN QUERY
    |--------------------------------------------------------------------------
    */

    $dataSql =
        "SELECT " .
        implode(
            ",",
            $selectColumns
        ) . "
         FROM lead_info
         WHERE ".$whereSql."
         ORDER BY `".$orderField."`
         ".$orderDir."
         LIMIT ".$start.",
         ".$length;


    $dataResult =
        mysqli_query(
            $conn,
            $dataSql
        );


    $data =
        array();


    if(
        $dataResult
    )
    {

        while(
            $row =
            mysqli_fetch_assoc(
                $dataResult
            )
        )
        {

            /*
            |--------------------------------------------------------------------------
            | Remove line breaks from displayed cells
            |--------------------------------------------------------------------------
            */

            foreach(
                $row
                as $key => $value
            )
            {

                if(
                    $value === null
                )
                {

                    $row[$key] =
                        '';

                }
                else
                {

                    $row[$key] =
                        str_replace(
                            array(
                                "\r",
                                "\n",
                                "\t"
                            ),
                            ' ',
                            $value
                        );

                }

            }


            $data[] =
                $row;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSE
    |--------------------------------------------------------------------------
    */

    echo json_encode(
        array(

            'draw' =>
                $draw,

            'recordsTotal' =>
                $recordsTotal,

            'recordsFiltered' =>
                $recordsFiltered,

            'data' =>
                $data

        )
    );


    exit;
}


/*
|--------------------------------------------------------------------------
| INVALID ACTION
|--------------------------------------------------------------------------
*/

echo json_encode(
    array(
        'success' => false,
        'message' => 'Invalid action'
    )
);

?>