<?php

include_once "chklogin.php";

if ($val == 1) {

    require_once('../config.php');

    visited(
        $_SERVER["REMOTE_ADDR"],
        "Visited:Marketing Camp Wise MIS",
        $_SERVER["REQUEST_URI"],
        isset($_SERVER["HTTP_REFERER"])
            ? $_SERVER["HTTP_REFERER"]
            : ''
    );

    include_once "head.php";
    include_once "header.php";
    include_once "sidebar.php";

?>

<!-- DataTables -->
<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<link rel="stylesheet"
href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

<!-- Select2 -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">

<style>

.dt-filter-box {
    background:#fff;
    padding:15px;
    margin-bottom:15px;
    border:1px solid #ddd;
}

.dt-filter-box .form-group {
    margin-bottom:10px;
}

.select2-container {
    width:100% !important;
}

.table-scroll-wrapper {
    width:100%;
    overflow-x:auto;
}

#lead_info {
    width:100% !important;
    white-space:nowrap;
}

.dt-buttons {
    margin-bottom:10px;
}

.dataTables_filter {
    margin-bottom:10px;
}

.filter-title {
    font-weight:bold;
    margin-bottom:10px;
    font-size:16px;
}

</style>


<div class="content-wrapper">

    <section class="content-header">

        <h1>
            Marketing Camp Wise MIS
        </h1>

    </section>


    <section class="content">

        <!-- FILTERS -->
        <div class="dt-filter-box">
			<!--
            <div class="filter-title">
                Filters
            </div>
			-->

            <div class="row">

                <div class="col-md-2">

                    <div class="form-group">

                        <label>State</label>

                        <select
                            id="filter_state"
                            class="form-control ajax-filter"
                            data-field="state"
                        >
                            <option value="">All States</option>
                        </select>

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label>City</label>

                        <select
                            id="filter_city"
                            class="form-control ajax-filter"
                            data-field="city"
                        >
                            <option value="">All Cities</option>
                        </select>

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label>Source</label>

                        <select
                            id="filter_source"
                            class="form-control ajax-filter"
                            data-field="source"
                        >
                            <option value="">All Sources</option>
                        </select>

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label>Status</label>

                        <select
                            id="filter_status"
                            class="form-control ajax-filter"
                            data-field="status"
                        >
                            <option value="">All Status</option>
                        </select>

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label>Campaign Name</label>

                        <select
                            id="filter_campaign_name"
                            class="form-control ajax-filter"
                            data-field="campaign_name"
                        >
                            <option value="">All Campaigns</option>
                        </select>

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label>Campaign ID</label>

                        <select
                            id="filter_campaign_id"
                            class="form-control ajax-filter"
                            data-field="campaign_id"
                        >
                            <option value="">All Campaign IDs</option>
                        </select>

                    </div>

                </div>

            </div>


            <div class="row">


                <div class="col-md-2">

                    <div class="form-group">

                        <label>Ad ID</label>

                        <select
                            id="filter_ad_id"
                            class="form-control ajax-filter"
                            data-field="ad_id"
                        >
                            <option value="">All Ad IDs</option>
                        </select>

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label>Ad Group ID</label>

                        <select
                            id="filter_adgroup_id"
                            class="form-control ajax-filter"
                            data-field="adgroup_id"
                        >
                            <option value="">All Ad Groups</option>
                        </select>

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label>Page ID</label>

                        <select
                            id="filter_page_id"
                            class="form-control ajax-filter"
                            data-field="page_id"
                        >
                            <option value="">All Page IDs</option>
                        </select>

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label>Form Name</label>

                        <select
                            id="filter_form_name"
                            class="form-control ajax-filter"
                            data-field="form_name"
                        >
                            <option value="">All Forms</option>
                        </select>

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label>Ad Set Name</label>

                        <select
                            id="filter_adset_name"
                            class="form-control ajax-filter"
                            data-field="adset_name"
                        >
                            <option value="">All Ad Sets</option>
                        </select>

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label>Product</label>

                        <select
                            id="filter_product"
                            class="form-control ajax-filter"
                            data-field="product"
                        >
                            <option value="">All Products</option>
                            <option value="__BLANK__">Blank</option>
                        </select>

                    </div>

                </div>

            </div>


            <div class="row">


                <div class="col-md-2">

                    <div class="form-group">

                        <label>From Date</label>

                        <input
                            type="date"
                            id="filter_s_date"
                            class="form-control"
                        >

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label>To Date</label>

                        <input
                            type="date"
                            id="filter_e_date"
                            class="form-control"
                        >

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label>Minimum Deal Size</label>

                        <input
                            type="number"
                            id="filter_price_min"
                            class="form-control"
                            min="0"
                        >

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label>Maximum Deal Size</label>

                        <input
                            type="number"
                            id="filter_price_max"
                            class="form-control"
                            min="0"
                        >

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="form-group">

                        <label>&nbsp;</label>

                        <div>

                            <button
                                type="button"
                                id="apply_filter"
                                class="btn btn-primary"
                            >
                                Apply Filter
                            </button>

                            <button
                                type="button"
                                id="reset_filter"
                                class="btn btn-default"
                            >
                                Reset
                            </button>

                            <button
                                type="button"
                                id="export_filter"
                                class="btn btn-success"
                            >
                                <i class="fa fa-download"></i>
                                Export CDR
                            </button>

                        </div>

                    </div>

                </div>


            </div>

        </div>


        <!-- TABLE -->

        <div class="portlet box yellow">

            <div class="portlet-title">

                <div class="caption">
                    <i class="fa fa-table"></i>
                    Marketing Camp Wise MIS
                </div>

            </div>


            <div class="portlet-body">

                <div class="table-scroll-wrapper">

                    <table
                        id="lead_info"
                        class="table table-bordered table-hover"
                    >

                        <thead>
                            <tr id="dynamic_table_header">
                            </tr>
                        </thead>

                        <tbody>
                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>

</div>


<?php

include_once "footer.php";

?>


<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>


<script>

var leadTable = null;


/*
|--------------------------------------------------------------------------
| GET CURRENT FILTERS
|--------------------------------------------------------------------------
*/

function getLeadFilters()
{
    return {

        state:
            $('#filter_state').val(),

        city:
            $('#filter_city').val(),

        source:
            $('#filter_source').val(),

        status:
            $('#filter_status').val(),

        campaign_name:
            $('#filter_campaign_name').val(),

        campaign_id:
            $('#filter_campaign_id').val(),

        ad_id:
            $('#filter_ad_id').val(),

        adgroup_id:
            $('#filter_adgroup_id').val(),

        page_id:
            $('#filter_page_id').val(),

        form_name:
            $('#filter_form_name').val(),

        adset_name:
            $('#filter_adset_name').val(),

        product:
            $('#filter_product').val(),

        s_date:
            $('#filter_s_date').val(),

        e_date:
            $('#filter_e_date').val(),

        price_min:
            $('#filter_price_min').val(),

        price_max:
            $('#filter_price_max').val()

    };
}


/*
|--------------------------------------------------------------------------
| AJAX SELECT2 FILTERS
|--------------------------------------------------------------------------
*/

function initializeAjaxFilters()
{
    $('.ajax-filter').each(function(){

        var $select = $(this);

        var field = $select.data('field');


        $select.select2({

            allowClear: true,

            placeholder: 'Select / Search',

            minimumInputLength: 0,

            ajax: {

                url: 'marketing_camp_data.php',

                dataType: 'json',

                delay: 400,

                data: function(params)
                {
                    return {

                        action:
                            'filter_options',

                        field:
                            field,

                        q:
                            params.term || ''

                    };
                },

                processResults: function(data)
                {
                    return {
                        results:
                            data.results
                    };
                },

                cache: true
            }

        });

    });
}


/*
|--------------------------------------------------------------------------
| GET TABLE COLUMNS FROM DATABASE
|--------------------------------------------------------------------------
*/

function loadTableStructure()
{
    $.ajax({

        url:
            'marketing_camp_data.php',

        type:
            'GET',

        dataType:
            'json',

        data: {
            action:
                'columns'
        },

        success: function(response)
        {

            if(
                !response.success
            )
            {
                alert(
                    response.message
                );

                return;
            }


            var columns =
                response.columns;


            var headerHtml =
                '';


            var dtColumns =
                [];


            $.each(
                columns,
                function(index, column)
                {

                    headerHtml +=
                        '<th>' +
                        escapeHtml(
                            column.title
                        ) +
                        '</th>';


                    dtColumns.push({

                        data:
                            column.name,

                        name:
                            column.name,

                        defaultContent:
                            ''

                    });

                }
            );


            $('#dynamic_table_header')
                .html(
                    headerHtml
                );


            initializeDataTable(
                dtColumns
            );

        },

        error: function()
        {
            alert(
                'Unable to load lead columns.'
            );
        }

    });
}


/*
|--------------------------------------------------------------------------
| DATATABLE
|--------------------------------------------------------------------------
*/

function initializeDataTable(columns)
{
    leadTable =
        $('#lead_info')
        .DataTable({

            processing:
                true,

            serverSide:
                true,

            deferRender:
                true,

            searchDelay:
                600,

            pageLength:
                25,

            lengthMenu:
                [
                    [25,50,100],
                    [25,50,100]
                ],

            scrollX:
                true,

            autoWidth:
                false,

            dom:
                'Blfrtip',

            buttons: [

                {
                    extend:
                        'colvis',

                    text:
                        'Show / Hide Columns'
                }

            ],

            ajax: {

                url:
                    'marketing_camp_data.php',

                type:
                    'POST',

                data: function(d)
                {

                    d.action =
                        'data';

                    d.filters =
                        getLeadFilters();

                }

            },

            columns:
                columns,

            order:
                [[0, 'desc']]

        });
}


/*
|--------------------------------------------------------------------------
| APPLY FILTER
|--------------------------------------------------------------------------
*/

$('#apply_filter')
.on(
    'click',
    function()
    {

        if(leadTable)
        {
            leadTable
                .ajax
                .reload();
        }

    }
);


/*
|--------------------------------------------------------------------------
| RESET FILTER
|--------------------------------------------------------------------------
*/

$('#reset_filter')
.on(
    'click',
    function()
    {

        $('.ajax-filter')
            .val(null)
            .trigger('change');


        $('#filter_s_date')
            .val('');

        $('#filter_e_date')
            .val('');

        $('#filter_price_min')
            .val('');

        $('#filter_price_max')
            .val('');


        if(leadTable)
        {

            leadTable
                .search('')
                .ajax
                .reload();

        }

    }
);


/*
|--------------------------------------------------------------------------
| EXPORT
|--------------------------------------------------------------------------
*/

$('#export_filter')
.on(
    'click',
    function()
    {

        var filters =
            getLeadFilters();


        var form =
            $('<form>', {

                method:
                    'POST',

                action:
                    'export_cdr.php',

                target:
                    '_blank'

            });


        $.each(
            filters,
            function(key, value)
            {

                form.append(

                    $('<input>', {

                        type:
                            'hidden',

                        name:
                            key,

                        value:
                            value || ''

                    })

                );

            }
        );


        form.append(

            $('<input>', {

                type:
                    'hidden',

                name:
                    'export',

                value:
                    'Export CDR'

            })

        );


        $('body')
            .append(
                form
            );


        form.submit();

        form.remove();

    }
);


/*
|--------------------------------------------------------------------------
| ESCAPE
|--------------------------------------------------------------------------
*/

function escapeHtml(text)
{
    return $('<div>')
        .text(
            text
        )
        .html();
}


/*
|--------------------------------------------------------------------------
| START
|--------------------------------------------------------------------------
*/

$(document)
.ready(
    function()
    {

        initializeAjaxFilters();

        loadTableStructure();

    }
);

</script>


<?php

}

?>