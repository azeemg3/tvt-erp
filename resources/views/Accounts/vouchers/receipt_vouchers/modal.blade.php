<div class="modal" id="new">
    <div class="modal-dialog modal-xl">
        <form id="form">
            <input type="hidden" name="id" value="0">
            <div class="modal-content rounded-0">
                <!-- Modal Header -->
                <div class="modal-header rounded-0 bg-warning">
                    <h5 class="modal-title">Receipt Voucher</h5>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-3">
                            <label for="exampleInputEmail1">Transaction Date</label>
                            <input name="trans_date" class="form-control form-control-sm date" placeholder="Transaction Date">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="exampleInputEmail1">Posting Date</label>
                            <input name="posting_date" class="form-control form-control-sm date" placeholder="Posting Date">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="exampleInputEmail1">Bank/Cash A/C</label>
                            <select name="payment_to" class="form-control form-control-sm select2">
                                <option value="payment_to">Select</option>
                                {!! App\Models\Accounts\TransactionAccount::bank_cash() !!}
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="exampleInputEmail1">Payment Type</label>
                            <select name="payment_type" class="form-control form-control-sm select2 pt">
                                <option value="">Select</option>
                                {!! App\Helpers\Account::payment_type() !!}
                            </select>
                        </div>
                    </div>
                    {{-- Receipt lines: a new row opens automatically once an amount is entered on the last row --}}
                    <div class="rv-lines-wrap mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="mb-0">Receipt Lines</label>
                            <small class="text-muted">Enter an amount and a new line opens automatically &middot; press <kbd>Enter</kbd> to jump to it</small>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0 rv-lines">
                                <thead>
                                <tr>
                                    <th style="width: 36px;">#</th>
                                    <th style="width: 24%;">Client A/C</th>
                                    <th style="width: 110px;">Inv List</th>
                                    <th>Narration</th>
                                    <th style="width: 120px;">Balance</th>
                                    <th style="width: 140px;">Amount</th>
                                    <th style="width: 40px;"></th>
                                </tr>
                                </thead>
                                <tbody id="rv-lines-body"></tbody>
                                <tfoot>
                                <tr>
                                    <td colspan="5" class="text-right"><strong>Total</strong> <small class="text-muted">(<span id="rv-line-count">0</span> line(s))</small></td>
                                    <td class="text-right"><strong id="rv-total">0.00</strong></td>
                                    <td></td>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <template id="rv-line-tpl">
                        <tr class="rv-line">
                            <td class="rv-no text-center"></td>
                            <td>
                                <select data-field="payment_from" class="form-control form-control-sm rv-client">
                                    <option value="">Select</option>
                                    {!! App\Models\Accounts\TransactionAccount::client_dd() !!}
                                </select>
                            </td>
                            <td>
                                <select data-field="SID" class="form-control form-control-sm rv-inv">
                                    <option value="">Select</option>
                                </select>
                            </td>
                            <td><textarea data-field="narration" class="form-control form-control-sm rv-narration" rows="1" placeholder="Narration"></textarea></td>
                            <td><input type="number" class="form-control form-control-sm rv-balance" readonly tabindex="-1" placeholder="Balance"></td>
                            <td><input type="number" step="0.01" min="0" data-field="amount" class="form-control form-control-sm rv-amount text-right" placeholder="Paid Amount"></td>
                            <td class="text-center"><button type="button" class="btn btn-xs btn-default rv-remove" title="Remove line" tabindex="-1"><i class="fas fa-times"></i></button></td>
                        </tr>
                    </template>
                    <div class="row">
                        <div class="form-group col-md-2">
                            <label>Cheque</label>
                            <input type="text" name="cheque" class="form-control form-control-sm" placeholder="e.g Cheque#">
                        </div>
                        <div class="form-group col-md-2">
                            <label>Currency</label>
                            <select class="form-control form-control-sm" name="currency">
                                <option value="">Select</option>
                            </select>
                        </div>
                        <div class="form-group col-md-2">
                            <label>Conversion Rate</label>
                            <input type="text" name="conversion_rate" class="form-control form-control-sm" placeholder="Conversion Rate">
                        </div>
                        <div class="form-group col-md-2">
                            <label>Ref#</label>
                            <input type="text" name="" class="form-control form-control-sm" placeholder="Refrence #">
                        </div>
                        <div class="form-group col-md-2">
                            <label>Attach File</label>
                            <input type="file" name="attach_file" class="form-control form-control-sm" placeholder="Refrence #">
                        </div>
                    </div>
                    <!-- Modal footer -->
                    <div class="clearfix"></div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success btn-xs">Submit</button>
                        <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal">Close</button>
                    </div>
                </div>

            </div>
        </form>
    </div>

</div>