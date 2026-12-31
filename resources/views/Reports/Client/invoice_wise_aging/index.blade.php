@extends('layouts.app')

@section('content')
    <style>
        #report-area {
            font-family: Arial, Helvetica, sans-serif;
            color: #111;
            background: #fff;
            min-height: calc(100vh - 240px);
            display: flex;
            flex-direction: column;
        }
        .aging-top-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }
        .aging-top-header td {
            vertical-align: top;
            border: none;
            padding: 0;
        }
        .aging-logo img { max-width: 110px; max-height: 70px; }
        .aging-company-name {
            font-size: 20px;
            font-weight: 700;
            color: #1a3a8a;
            margin: 0 0 2px;
            letter-spacing: 0.3px;
        }
        .aging-report-title {
            font-size: 14px;
            font-weight: 700;
            color: #111;
            margin: 0 0 2px;
        }
        .aging-dates {
            font-size: 12px;
            font-style: italic;
            margin: 0;
        }
        .aging-client-box {
            display: inline-block;
            background: #cfe8f5;
            border: 1px solid #9ec9df;
            padding: 8px 14px;
            min-width: 160px;
            text-align: center;
            font-weight: 700;
            font-size: 13px;
            line-height: 1.35;
        }
        .aging-print-meta {
            width: 100%;
            font-size: 11px;
            font-style: italic;
            margin: 6px 0 10px;
            border-collapse: collapse;
        }
        .aging-print-meta td { border: none; padding: 0; }
        .aging-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-bottom: 14px;
        }
        .aging-table .section-bar td {
            background: #6c757d;
            color: #fff;
            text-align: center;
            font-weight: 700;
            font-size: 12px;
            padding: 5px;
            border: 1px solid #5a6268;
        }
        .aging-table thead th {
            background: #d9d9d9;
            border: 1px solid #9a9a9a;
            padding: 5px 4px;
            font-size: 10px;
            font-weight: 700;
            text-align: center;
            white-space: nowrap;
        }
        .aging-table tbody td {
            border: 1px solid #b0b0b0;
            padding: 4px 5px;
            vertical-align: top;
        }
        .aging-table .text-right { text-align: right; white-space: nowrap; }
        .aging-table .text-center { text-align: center; }
        .aging-table .neg { color: #c00000; font-weight: 700; }
        .aging-table .total-row td {
            background: #d9d9d9;
            font-weight: 700;
            border: 1px solid #9a9a9a;
        }
        .aging-table .client-total td {
            background: #bfbfbf;
            font-weight: 700;
            border: 1px solid #8a8a8a;
        }
        .aging-table .empty-row td {
            text-align: center;
            color: #777;
            padding: 12px;
        }
        .aging-total-label { text-align: right !important; padding-right: 8px !important; }
        .report-actions .btn { margin-right: 6px; margin-bottom: 6px; }
        .btn-excel { background-color: #17a2b8; border-color: #17a2b8; color: #fff; }
        .btn-word { background-color: #007bff; border-color: #007bff; color: #fff; }
        .btn-pdf { background-color: #dc3545; border-color: #dc3545; color: #fff; }
        .btn-email { background-color: #fff; border-color: #007bff; color: #007bff; }
        .btn-print-report { background-color: #8b1538; border-color: #8b1538; color: #fff; }
        .report-footer {
            border-top: 1px solid #ccc;
            margin-top: auto;
            padding-top: 8px;
            font-size: 10px;
            color: #555;
        }
        .report-footer table { width: 100%; border-collapse: collapse; }
        .report-footer td { border: none; }
        @media print {
            .no-report { display: none !important; }
            div.report-show { display: block !important; }
            table.report-show, table.aging-table, table.aging-top-header, table.aging-print-meta { display: table !important; }
            .content-wrapper { margin: 0 !important; padding: 0 !important; }
            .main-footer, .main-header, .main-sidebar, .card { border: none !important; box-shadow: none !important; }
            .card-body { padding: 0 !important; }
            @page { size: landscape; margin: 8mm 8mm 14mm 8mm; }
            .aging-table { font-size: 9px; }
            #report-area {
                min-height: auto;
                display: block;
                padding-bottom: 28px;
            }
            .report-footer {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                margin-top: 0;
                background: #fff;
                padding: 6px 0 0;
            }
        }
    </style>

    <div class="content-wrapper">
        <section class="content-header no-report">
            <div class="container-fluid">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item">Reports</li>
                    <li class="breadcrumb-item">Clients Report</li>
                    <li class="breadcrumb-item active">Invoice Wise Aging</li>
                </ol>
            </div>
        </section>

        <section class="content">
            <div class="card rounded-0">
                <div class="card-body">
                    <form id="form" class="no-report">
                        <div class="row">
                            <div class="col-md-2">
                                <input type="text" name="df" id="df" class="form-control form-control-sm date" placeholder="From Date">
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="dt" id="dt" class="form-control form-control-sm date" placeholder="To Date">
                            </div>
                            <div class="col-md-4">
                                <select name="ledger" class="form-control form-control-sm select2" required>
                                    <option value="">Select Client</option>
                                    {!! App\Models\Accounts\TransactionAccount::client_dd() !!}
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-flat btn-xs btn-dark" onclick="get_data()">
                                    <i class="fas fa-search"></i> Search
                                </button>
                            </div>
                        </div>
                    </form>

                    <div id="report-area" class="mt-3">
                        <table class="aging-top-header report-show" id="report_header">
                            <tr>
                                <td style="width:18%;">
                                    <div class="aging-logo">
                                        <img src="{{ $company->logo_url }}" alt="Logo" onerror="this.style.display='none'">
                                    </div>
                                </td>
                                <td style="width:54%; text-align:center;">
                                    <div class="aging-company-name">{{ $company->name }}</div>
                                    <div class="aging-report-title">Invoice Wise Aging</div>
                                    <div class="aging-dates">
                                        From : <span id="display_from">-</span> To : <span id="display_to">-</span>
                                    </div>
                                </td>
                                <td style="width:28%; text-align:right;">
                                    <div class="aging-client-box" id="client_box">
                                        <div id="client_code">Select Client</div>
                                        <div id="client_name"></div>
                                    </div>
                                </td>
                            </tr>
                        </table>

                        <table class="aging-print-meta report-show">
                            <tr>
                                <td style="width:50%;">Print On : <span id="print_on"></span></td>
                                <td style="width:50%; text-align:center;">Print By : <span id="print_by">{{ Auth::user()->name ?? '' }}</span></td>
                            </tr>
                        </table>

                        <table id="table2excel" class="aging-table report-show">
                            <thead>
                            <tr class="section-bar"><td colspan="8">Invoices/DN/UB</td></tr>
                            <tr>
                                <th style="width:16%;">Invoice No / Date / XO No</th>
                                <th style="width:34%;">Name of Passenger / Remarks</th>
                                <th>Net Invoice</th>
                                <th>Less Refund</th>
                                <th>Less:<br>Receipts</th>
                                <th>Add:<br>Payment</th>
                                <th>Balance<br>Amount</th>
                                <th>Days<br>Over</th>
                            </tr>
                            </thead>
                            <tbody id="report_body">
                            <tr class="empty-row"><td colspan="8">Select a client and run the report.</td></tr>
                            </tbody>
                        </table>

                        <div class="report-actions no-report">
                            <button type="button" class="btn btn-sm btn-excel exportToExcel"><i class="fa fa-file-excel"></i> Excel</button>
                            <button type="button" class="btn btn-sm btn-word exportToWord"><i class="fa fa-file-word"></i> Word</button>
                            <button type="button" class="btn btn-sm btn-pdf" onclick="exportPdf()"><i class="fa fa-file-pdf"></i> PDF</button>
                            <button type="button" class="btn btn-sm btn-email" onclick="emailReport()"><i class="fa fa-envelope"></i> Email</button>
                            <button type="button" id="printDiv" class="btn btn-sm btn-print-report"><i class="fa fa-print"></i> Print</button>
                        </div>

                        @include('Reports.partials.report_screen_footer')
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ URL::asset('public/export_excel/jquery.table2excel.js') }}"></script>
    <script>
        bootstrapReportFilters('#form', function () {
            setDefaultDates();
            updatePrintMeta();
        });

        function setDefaultDates() {
            var today = new Date();
            var isoFmt = function (d) {
                return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
            };
            if (!$('#df').val()) {
                $('#df').val('2010-07-01');
            }
            if (!$('#dt').val()) {
                $('#dt').val(isoFmt(today));
            }
            $('#display_from').text(formatDateDisplay($('#df').val()));
            $('#display_to').text(formatDateDisplay($('#dt').val()));
        }

        function formatDateDisplay(dateStr) {
            if (!dateStr) return '-';
            var parts = String(dateStr).substring(0, 10).split('-');
            if (parts.length === 3) {
                return parts[2] + '/' + parts[1] + '/' + parts[0];
            }
            return dateStr;
        }

        function formatNumber(num) {
            num = parseFloat(num) || 0;
            if (Math.abs(num) < 0.005) {
                return '';
            }
            return Math.round(num).toLocaleString('en-US');
        }

        function formatBalance(num) {
            num = parseFloat(num) || 0;
            if (Math.abs(num) < 0.005) {
                return '';
            }
            var text = Math.round(num).toLocaleString('en-US');
            if (num < 0) {
                return '<span class="neg">' + text + '</span>';
            }
            return text;
        }

        function updatePrintMeta(name) {
            var now = new Date();
            var pad = function (n) { return ('0' + n).slice(-2); };
            $('#print_on').text(
                pad(now.getDate()) + '/' + pad(now.getMonth() + 1) + '/' + now.getFullYear()
            );
            if (name) {
                $('#print_by').text(name);
            }
        }

        function renderRows(rows) {
            var html = '';
            for (var i = 0; i < rows.length; i++) {
                var r = rows[i];
                var remarks = (r.passenger_remarks || '');
                if (r.extra_remarks) {
                    remarks += (remarks ? '<br>' : '') + String(r.extra_remarks).replace(/\n/g, '<br>');
                }
                var doc = r.doc_label || '';
                if (r.xo_no) {
                    doc += (doc ? '<br>' : '') + 'XO: ' + r.xo_no;
                }
                html += '<tr>';
                html += '<td>' + doc + '</td>';
                html += '<td>' + remarks + '</td>';
                html += '<td class="text-right">' + formatNumber(r.net_invoice) + '</td>';
                html += '<td class="text-right">' + formatNumber(r.less_refund) + '</td>';
                html += '<td class="text-right">' + formatNumber(r.less_receipts) + '</td>';
                html += '<td class="text-right">' + formatNumber(r.add_payment) + '</td>';
                html += '<td class="text-right">' + formatBalance(r.balance_amount) + '</td>';
                html += '<td class="text-right">' + (r.days_over ? r.days_over : '') + '</td>';
                html += '</tr>';
            }
            return html;
        }

        function totalRow(label, totals, cssClass) {
            cssClass = cssClass || 'total-row';
            var html = '<tr class="' + cssClass + '">';
            html += '<td colspan="2" class="aging-total-label">' + label + '</td>';
            html += '<td class="text-right">' + formatNumber(totals.net_invoice) + '</td>';
            html += '<td class="text-right">' + formatNumber(totals.less_refund) + '</td>';
            html += '<td class="text-right">' + formatNumber(totals.less_receipts) + '</td>';
            html += '<td class="text-right">' + formatNumber(totals.add_payment) + '</td>';
            html += '<td class="text-right">' + formatBalance(totals.balance_amount) + '</td>';
            html += '<td></td>';
            html += '</tr>';
            return html;
        }

        function get_data() {
            var ledger = $('select[name="ledger"]').val();
            if (!ledger) {
                toastr.warning('Please select a client.');
                return;
            }

            $("#loader").show();
            $('#display_from').text(formatDateDisplay($('input[name="df"]').val()));
            $('#display_to').text(formatDateDisplay($('input[name="dt"]').val()));

            $.ajax({
                url: "{{ url('reports/client/get_invoice_wise_aging') }}",
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                type: 'POST',
                dataType: 'JSON',
                data: $("#form").serialize(),
                success: function (data) {
                    $('#client_code').text(data.client_code || '');
                    $('#client_name').text(data.client_name || data.ledger_name || '');
                    updatePrintMeta(data.printed_by);

                    var html = '';
                    if (data.invoices && data.invoices.length) {
                        html += renderRows(data.invoices);
                    } else {
                        html += '<tr class="empty-row"><td colspan="8">No invoice records for selected filters.</td></tr>';
                    }
                    html += totalRow('Invoices/DN/UB Total :', data.invoice_totals || {});

                    html += '<tr class="section-bar"><td colspan="8">Un-Adjusted Vouchers</td></tr>';
                    if (data.unadjusted_vouchers && data.unadjusted_vouchers.length) {
                        html += renderRows(data.unadjusted_vouchers);
                    } else {
                        html += '<tr class="empty-row"><td colspan="8">No un-adjusted vouchers.</td></tr>';
                    }
                    html += totalRow('Un-Adjusted Vouchers Total :', data.unadjusted_totals || {});
                    html += totalRow('Client Total', data.client_totals || {}, 'client-total');

                    $('#report_body').html(html);
                    $("#loader").hide();
                },
                error: function (xhr) {
                    $("#loader").hide();
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to load report.';
                    toastr.error(msg);
                }
            });
        }

        function exportPdf() {
            var ledger = $('select[name="ledger"]').val();
            if (!ledger) {
                toastr.warning('Please select a client.');
                return;
            }
            var $form = $('<form>', {
                method: 'POST',
                action: "{{ url('reports/client/pdf_invoice_wise_aging') }}",
                target: '_blank'
            });
            $form.append($('<input>', { type: 'hidden', name: '_token', value: $('meta[name="csrf-token"]').attr('content') }));
            $form.append($('<input>', { type: 'hidden', name: 'df', value: $('input[name="df"]').val() }));
            $form.append($('<input>', { type: 'hidden', name: 'dt', value: $('input[name="dt"]').val() }));
            $form.append($('<input>', { type: 'hidden', name: 'ledger', value: ledger }));
            $form.appendTo('body').submit().remove();
        }

        function emailReport() {
            var subject = encodeURIComponent('Invoice Wise Aging - ' + @json($company->name));
            var body = encodeURIComponent(
                'Please find the Invoice Wise Aging report.\n\nClient: ' +
                ($('#client_code').text() + ' ' + $('#client_name').text()).trim() +
                '\nFrom: ' + $('#display_from').text() +
                '\nTo: ' + $('#display_to').text()
            );
            window.location.href = 'mailto:?subject=' + subject + '&body=' + body;
        }

        $('#printDiv').on('click', function () { window.print(); });

        $(document).on('click', '.exportToExcel', function () {
            $("#table2excel").table2excel({
                exclude: ".noExl",
                name: "Invoice Wise Aging",
                filename: "invoice_wise_aging_" + new Date().toISOString().replace(/[\-\:\.]/g, "") + ".xls",
                fileext: ".xls",
                preserveColors: true
            });
        });

        $(document).on('click', '.exportToWord', function () {
            var header = document.getElementById('report_header').outerHTML;
            var meta = document.querySelector('.aging-print-meta').outerHTML;
            var table = document.getElementById('table2excel').outerHTML;
            var footer = document.getElementById('report_footer').outerHTML;
            var html = '<html><head><meta charset="utf-8"></head><body>' + header + meta + table + footer + '</body></html>';
            var blob = new Blob(['\ufeff', html], {type: 'application/msword'});
            var link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'invoice_wise_aging_' + new Date().toISOString().slice(0, 10) + '.doc';
            link.click();
        });
    </script>
@endpush
