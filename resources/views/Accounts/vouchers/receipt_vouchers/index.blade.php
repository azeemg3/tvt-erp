@extends('layouts.app')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h5>Receipt Vouchers</h5>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item">Accounts</li>
                            <li class="breadcrumb-item active">Receipt Voucher List</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-12">
                    <div class="card rounded-0">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-2">
                                    <input type="text" class="form-control form-control-sm" placeholder="From Date">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control form-control-sm" placeholder="To Date">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control form-control-sm" placeholder="Searh With Voucher#">
                                </div>
                                <div class="col-md-2">
                                    <button type="text" class="btn btn-flat btn-xs btn-dark"><i class="fas fa-search"></i> </button>
                                </div>
                            </div>
                            <button class="btn btn-xs btn-dark float-right" onclick="add_new()">Add New</button>
                            <table id="example2" class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Voucher#</th>
                                    <th>Trans Date</th>
                                    <th>Narration</th>
                                    <th>Amount</th>
                                    <th>Attachment</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody id="get_data"></tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer clearfix">
                            <div class="pagination-panel"></div>
                        </div>
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    @include('Accounts.vouchers.receipt_vouchers.modal')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        function add_new() {
            $(".select2").select2();
            $("#new").modal();
            document.getElementById("form").reset();
            $("#form input[name~='id']").val(0);
            $("#new").find('.btn-success').text('Submit');
            window.rvResetLines();
            window.rvAddLine();
        }
        $("#form").submit(function (e) {
            $("#loader").show();
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                url:"{{ route('receipt_vouchers.store') }}",
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                type:"POST",
                dataType:"JSON",
                data: formData,
                contentType: false,
                cache: false,
                processData: false,
                success:function (data) {
                    $("#form input[name~='id']").val(0);
                    toastr.success('Operation Successfully..');
                    document.getElementById("form").reset();
                    $("#new").modal('hide');
                    get_data();
                    $("#loader").hide();
                },error:function(ajaxcontent) {
                    vali=ajaxcontent.responseJSON.errors;
                    var errors='';
                    $.each(vali, function( index, value ) {
                        $("#form input[name~='" + index + "']").css('border', '1px solid red');
                        toastr.error(value);
                    });
                    $("#loader").hide();
                }
            })
        });
        get_data();
        function get_data(page){
            $("#loader").show();
            $.ajax({
                url:"{{ url('Accounts/vouchers/get_receipt_vouchers') }}?page="+page,
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                type:"POST",
                dataType:"JSON",
                success:function (data) {
                    htmlData='';
                    for(i in data.data){
                        htmlData+='<tr id="'+data.data[i].trans_code+'">';
                        htmlData+='<td>'+(Number(i)+1)+'</td>';
                        htmlData+='<td>'+data.data[i].trans_code+'</td>';
                        htmlData+='<td>'+data.data[i].trans_date+'</td>';
                        htmlData+='<td>'+data.data[i].remarks+'</td>';
                        htmlData+='<td>'+data.data[i].amount+'</td>';
                        if(data.data[i].attach_file==null){
                            htmlData += '<td>N/A</td>';
                        }else {
                            htmlData += '<td><a  class="btn btn-success btn-xs" href="' + data.data[i].attach_file + '" download><i class="fa fa-download"></i> Attached Document</a></td>';
                        }
                        htmlData+='<td>';
                        htmlData+='<a  class="btn btn-primary btn-xs" href="javascript:void(0)" onclick="edit(\''+data.data[i].trans_code+'\')"><i class="fa fa-edit"></i> </a>';
                        htmlData+=' <a  class="btn btn-danger btn-xs" href="javascript:void(0)" onclick="del_rec(\''+data.data[i].trans_code+'\', \'{{ url('Accounts/vouchers/receipt_vouchers') }}/'+data.data[i].trans_code+'\')"><i class="fa fa-trash"></i> </a>';
                        htmlData+=' <a  class="btn btn-default btn-xs" href="{{ url('Accounts/vouchers/receipt_vouchers') }}/'+data.data[i].trans_code+'" target="_blank"><i class="fa fa-print"></i> </a>';
                            htmlData+='</td>';
                        htmlData+='</tr>';
                    }
                    $("#get_data").html(htmlData);
                    pagination(data.total, data.per_page, data.current_page, data.to ,get_data);
                    $("#loader").hide();
                }
            })
        }
        function edit(id) {
            $("#new").modal();
            $.ajax({
                url: "{{ url('Accounts/vouchers/receipt_vouchers') }}/" + id + "/edit",
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                success: function (data) {
                    for (i=0; i<Object.keys(data).length; i++){
                        $("#form input[name~='"+Object.keys(data)[i]+"']").val(Object.values(data)[i]);
                        $("#form select[name~='"+Object.keys(data)[i]+"']").val(Object.values(data)[i]);
                        $("#form textarea[name~='"+Object.keys(data)[i]+"']").val(Object.values(data)[i]);
                    }
                    $("#form input[name~='id']").val(data.trans_code);
                    $('.select2').select2();
                    $("#new").find(".btn-success").text('Update');
                    // receipt lines (older vouchers come back with a single line)
                    window.rvResetLines();
                    (data.lines || []).forEach(function (line) {
                        window.rvAddLine(line);
                    });
                    window.rvAddLine();
                }
            })
        }
    </script>
@endsection

@push('scripts')
    <style>
        .rv-lines td { vertical-align: top !important; }
        .rv-lines .rv-no { color: var(--dt-muted, #818993); font-weight: 600; padding-top: .55rem !important; }
        .rv-lines textarea.rv-narration { min-height: 32px; height: 32px; resize: vertical; }
        .rv-lines .rv-amount { font-weight: 600; }
        .rv-lines .rv-over { border-color: #d97706 !important; box-shadow: 0 0 0 3px rgba(217, 119, 6, .15) !important; }
        .rv-lines tr.rv-line-new td { animation: rvFlash 1s ease-out; }
        .rv-lines tfoot td { background: var(--dt-head, #f6f8fb); }
        @keyframes rvFlash { from { background: #ebf2f1; } to { background: transparent; } }
    </style>
    <script>
        (function ($) {
            var invUrl = "{{ url('Accounts/vouchers/fetch_client_inv') }}/";
            var balUrl = "{{ url('Accounts/vouchers/fetch_inv_balance') }}/";
            var $body = $('#rv-lines-body');
            var tpl = document.getElementById('rv-line-tpl');

            function renumber() {
                $body.find('tr.rv-line').each(function (i) {
                    $(this).find('.rv-no').text(i + 1);
                    $(this).find('[data-field]').each(function () {
                        $(this).attr('name', 'lines[' + i + '][' + $(this).data('field') + ']');
                    });
                });
                updateTotal();
            }

            function updateTotal() {
                var total = 0, count = 0;
                $body.find('.rv-amount').each(function () {
                    var v = parseFloat(this.value);
                    if (v > 0) { total += v; count++; }
                });
                $('#rv-total').text(total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                $('#rv-line-count').text(count);
            }

            function paymentTypeText() {
                var $pt = $('#form .pt');
                return $pt.val() ? $.trim($pt.find('option:selected').text()) : '';
            }

            function loadInvoices($row, clientId, selected, done) {
                var $inv = $row.find('.rv-inv');
                $inv.html('<option value="">Select</option>');
                $row.find('.rv-balance').val('');
                if (!clientId) { return; }
                $.ajax({
                    url: invUrl + clientId,
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    success: function (data) {
                        var html = '<option value="">Select Invoice</option>';
                        for (var i in data) {
                            html += '<option value="' + data[i].id + '">' + data[i].id + '</option>';
                        }
                        $inv.html(html);
                        if (selected) {
                            $inv.val(selected);
                            loadBalance($row, selected);
                        }
                        if (done) { done(); }
                    }
                });
            }

            function loadBalance($row, invId) {
                var $bal = $row.find('.rv-balance');
                $bal.val('');
                if (!invId) { checkOver($row); return; }
                $.ajax({
                    url: balUrl + invId,
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    success: function (data) {
                        $bal.val(data);
                        checkOver($row);
                    }
                });
            }

            // soft warning only: amount above the invoice balance
            function checkOver($row) {
                var bal = parseFloat($row.find('.rv-balance').val());
                var amt = parseFloat($row.find('.rv-amount').val());
                $row.find('.rv-amount').toggleClass('rv-over', !isNaN(bal) && amt > bal)
                    .attr('title', (!isNaN(bal) && amt > bal) ? 'Amount is more than the invoice balance' : '');
            }

            window.rvResetLines = function () {
                $body.find('select.rv-client').each(function () {
                    if ($(this).data('select2')) { $(this).select2('destroy'); }
                });
                $body.empty();
                updateTotal();
            };

            // line: optional {payment_from, SID, narration, amount} when editing
            window.rvAddLine = function (line) {
                var $row = $(document.importNode(tpl.content, true)).find('tr.rv-line');
                $body.append($row);
                $row.find('select.rv-client').select2({dropdownParent: $('#new'), width: '100%'});
                renumber();
                if (line) {
                    $row.find('.rv-client').val(line.payment_from).trigger('change.select2');
                    $row.find('.rv-narration').val(line.narration || '');
                    $row.find('.rv-amount').val(line.amount);
                    loadInvoices($row, line.payment_from, line.SID);
                    updateTotal();
                }
                return $row;
            };

            function isLast($row) {
                return $row.is($body.find('tr.rv-line').last());
            }

            // client chosen: fill narration and load that client's invoices
            $(document).on('change', '#rv-lines-body .rv-client', function () {
                var $row = $(this).closest('tr');
                var client = this.value ? $.trim($(this).find('option:selected').text()) : '';
                $row.find('.rv-narration').val(client ? ('Received ' + paymentTypeText() + ' From ' + client) : '');
                loadInvoices($row, this.value);
            });

            $(document).on('change', '#rv-lines-body .rv-inv', function () {
                loadBalance($(this).closest('tr'), this.value);
            });

            // amount entered on the last line: open a new line automatically
            $(document).on('input change', '#rv-lines-body .rv-amount', function () {
                var $row = $(this).closest('tr');
                updateTotal();
                checkOver($row);
                if (parseFloat(this.value) > 0 && isLast($row)) {
                    window.rvAddLine().addClass('rv-line-new');
                }
            });

            // Enter on amount: go to the next line's client instead of submitting
            $(document).on('keydown', '#rv-lines-body .rv-amount', function (e) {
                if (e.key !== 'Enter') { return; }
                e.preventDefault();
                var $next = $(this).closest('tr').next('tr.rv-line');
                if (!$next.length) { $next = window.rvAddLine(); }
                $next.find('select.rv-client').select2('open');
            });

            $(document).on('click', '#rv-lines-body .rv-remove', function () {
                var $row = $(this).closest('tr');
                var $sel = $row.find('select.rv-client');
                if ($sel.data('select2')) { $sel.select2('destroy'); }
                $row.remove();
                if (!$body.find('tr.rv-line').length) { window.rvAddLine(); }
                renumber();
            });
        })(jQuery);
    </script>
@endpush<!-- jQuery -->