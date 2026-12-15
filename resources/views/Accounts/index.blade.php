@extends('layouts.app')

@section('content')
    <div class="content-wrapper acc-dash">
        <div class="content-header">
            <div class="container-fluid">
                <div class="d-flex flex-wrap align-items-center justify-content-between">
                    <div class="mb-2">
                        <h1 class="m-0 text-dark">{{ __('main.accounts_dashboard') }}</h1>
                        <ol class="breadcrumb mt-1">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Accounts</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                    <div class="mb-2 d-flex align-items-center">
                        <span class="acc-asof"><i class="far fa-calendar-alt mr-1"></i> As on {{ date('d M Y', strtotime($asOn)) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                {{-- KPI cards --}}
                @php
                    $kpis = [
                        ['label' => 'Total Receivable', 'box' => $receivableBox, 'icon' => 'fas fa-hand-holding-usd', 'tone' => 'teal', 'url' => $clientsUrl, 'link' => 'View clients', 'hint' => 'Owed to us by clients'],
                        ['label' => 'Total Payable', 'box' => $payableBox, 'icon' => 'fas fa-file-invoice-dollar', 'tone' => 'red', 'url' => $vendorsUrl, 'link' => 'View vendors', 'hint' => 'Owed by us to vendors'],
                        ['label' => 'Bank & Petty Cash', 'box' => $bankBox, 'icon' => 'fas fa-university', 'tone' => 'blue', 'url' => $cashBankUrl, 'link' => 'Cash & bank statement', 'hint' => 'Net balance across accounts'],
                    ];
                @endphp
                <div class="row">
                    @foreach($kpis as $kpi)
                        <div class="col-lg-4 col-md-6">
                            <div class="card acc-kpi acc-tone-{{ $kpi['tone'] }}">
                                <div class="card-body">
                                    <div class="d-flex align-items-start justify-content-between">
                                        <div class="min-width-0">
                                            <p class="acc-kpi-label">{{ $kpi['label'] }}</p>
                                            <h3 class="acc-kpi-value">
                                                {{ $kpi['box']['amount'] }}
                                                @if($kpi['box']['side'])
                                                    <span class="acc-kpi-side">{{ $kpi['box']['side'] }}</span>
                                                @endif
                                            </h3>
                                            <small class="text-muted">{{ $kpi['hint'] }}</small>
                                        </div>
                                        <span class="acc-kpi-icon"><i class="{{ $kpi['icon'] }}"></i></span>
                                    </div>
                                </div>
                                <a href="{{ $kpi['url'] }}" class="acc-kpi-link">
                                    {{ $kpi['link'] }} <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Charts --}}
                <div class="row">
                    <div class="col-12">
                        <div class="card acc-chart-card">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title">Accounts Receivable</h3>
                                    <small class="acc-sub">Top clients by outstanding balance</small>
                                </div>
                                <a href="{{ $clientsUrl }}" class="btn btn-sm btn-default ml-auto">View all</a>
                            </div>
                            <div class="card-body">
                                @if(count($receivableChart))
                                    <div id="r-container" class="acc-chart"></div>
                                @else
                                    <div class="acc-empty"><i class="fas fa-check-circle"></i><p>No outstanding receivable balances.</p></div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card acc-chart-card">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title">Accounts Payable</h3>
                                    <small class="acc-sub">Top vendors by outstanding balance</small>
                                </div>
                                <a href="{{ $vendorsUrl }}" class="btn btn-sm btn-default ml-auto">View all</a>
                            </div>
                            <div class="card-body">
                                @if(count($payableChart))
                                    <div id="container" class="acc-chart"></div>
                                @else
                                    <div class="acc-empty"><i class="fas fa-check-circle"></i><p>No outstanding payable balances.</p></div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card acc-chart-card">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title">Bank Accounts</h3>
                                    <small class="acc-sub">Balance per bank / petty cash account</small>
                                </div>
                                <a href="{{ $cashBankUrl }}" class="btn btn-sm btn-default ml-auto">Statement</a>
                            </div>
                            <div class="card-body">
                                @if(count($bankChart))
                                    <div id="pie-container" class="acc-chart"></div>
                                @else
                                    <div class="acc-empty"><i class="fas fa-info-circle"></i><p>No bank / petty cash balances to display.</p></div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <style>
        .acc-dash .acc-asof {
            display: inline-flex; align-items: center;
            height: 34px; padding: 0 .75rem;
            background: #fff; border: 1px solid var(--dt-border); border-radius: var(--dt-radius);
            color: var(--dt-title); font-weight: 500; font-size: .8rem;
        }
        .acc-dash .acc-kpi { overflow: hidden; }
        .acc-dash .acc-kpi .card-body { padding: 1.1rem 1.2rem; }
        .acc-dash .acc-kpi-label { color: var(--dt-text); font-weight: 500; margin-bottom: .35rem; font-size: .85rem; }
        .acc-dash .acc-kpi-value {
            font-size: 1.6rem; font-weight: 700; color: var(--dt-dark);
            margin-bottom: .2rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            font-variant-numeric: tabular-nums;
        }
        .acc-dash .acc-kpi-side {
            font-size: .7rem; font-weight: 600; vertical-align: middle;
            padding: .2em .5em; border-radius: var(--dt-radius-sm); margin-left: .25rem;
            background: var(--dt-light); color: var(--dt-title);
        }
        .acc-dash .acc-kpi-icon {
            width: 46px; height: 46px; border-radius: var(--dt-radius-lg);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.15rem; flex-shrink: 0; margin-left: .75rem;
        }
        .acc-dash .acc-kpi-link {
            display: flex; align-items: center; justify-content: space-between;
            padding: .6rem 1.2rem; border-top: 1px solid var(--dt-border);
            font-size: .8rem; font-weight: 500; color: var(--dt-title); background: #fafbfd;
        }
        .acc-dash .acc-kpi-link:hover { background: var(--dt-light); }
        .acc-dash .acc-kpi-link i { font-size: .7rem; transition: transform .15s; }
        .acc-dash .acc-kpi-link:hover i { transform: translateX(3px); }

        .acc-dash .acc-tone-teal .acc-kpi-icon { background: var(--dt-primary-soft); color: var(--dt-primary); }
        .acc-dash .acc-tone-red  .acc-kpi-icon { background: var(--dt-danger-soft); color: var(--dt-danger); }
        .acc-dash .acc-tone-blue .acc-kpi-icon { background: var(--dt-secondary-soft); color: var(--dt-secondary); }
        .acc-dash .acc-tone-teal { border-top: 3px solid var(--dt-primary); }
        .acc-dash .acc-tone-red  { border-top: 3px solid var(--dt-danger); }
        .acc-dash .acc-tone-blue { border-top: 3px solid var(--dt-secondary); }
        .acc-dash .acc-tone-teal .acc-kpi-link:hover { color: var(--dt-primary); }
        .acc-dash .acc-tone-red  .acc-kpi-link:hover { color: var(--dt-danger); }
        .acc-dash .acc-tone-blue .acc-kpi-link:hover { color: var(--dt-secondary); }

        .acc-dash .acc-chart-card > .card-header { display: flex; align-items: center; }
        .acc-dash .acc-chart-card > .card-header::after { display: none; }
        .acc-dash .acc-chart-card .card-title { float: none; display: block; margin-bottom: 0; }
        .acc-dash .acc-sub { color: var(--dt-muted); font-size: .75rem; }
        .acc-dash .acc-chart { min-height: 340px; }
        .acc-dash .acc-empty { text-align: center; padding: 3rem 1rem; color: var(--dt-muted); }
        .acc-dash .acc-empty i { font-size: 1.8rem; color: #c3d8d5; margin-bottom: .6rem; }
        .acc-dash .acc-empty p { margin: 0; }
    </style>
@endsection

@push('scripts')
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script>
        (function () {
            var receivableChart = @json($receivableChart);
            var payableChart = @json($payableChart);
            var bankChart = @json($bankChart);

            // Theme the charts to match the app skin
            var C = { teal: '#0f766e', red: '#b91c1c', blue: '#2563eb', text: '#67707d', title: '#2f3a4b', grid: '#eef0f3' };
            var axisLabel = { style: { color: C.text, fontSize: '11px' } };
            Highcharts.setOptions({
                lang: { thousandsSep: ',' },
                chart: { style: { fontFamily: '"Geist", -apple-system, "Segoe UI", Roboto, sans-serif' }, backgroundColor: 'transparent' },
                title: { text: '' },
                credits: { enabled: false },
                legend: { enabled: false },
                tooltip: {
                    backgroundColor: '#1e293b', borderWidth: 0, borderRadius: 8, shadow: false,
                    style: { color: '#fff', fontSize: '12px' }
                },
                xAxis: { lineColor: C.grid, tickColor: C.grid, labels: axisLabel },
                yAxis: { gridLineColor: C.grid, title: { text: '' }, labels: axisLabel },
                exporting: { buttons: { contextButton: { symbolStroke: C.text, theme: { fill: 'transparent' } } } }
            });

            function barHeight(n) { return Math.max(300, n * 34 + 60); }

            // Receivable: horizontal bars read long client names cleanly
            if (receivableChart.length && document.getElementById('r-container')) {
                Highcharts.chart('r-container', {
                    chart: { type: 'bar', height: barHeight(receivableChart.length) },
                    xAxis: { type: 'category', labels: { style: { color: C.title, fontSize: '12px' } } },
                    yAxis: { min: 0, labels: axisLabel },
                    tooltip: { pointFormat: 'Receivable: <b>{point.y:,.2f}</b>' },
                    plotOptions: { bar: { borderRadius: 4, borderWidth: 0, pointPadding: .12, groupPadding: .05 } },
                    series: [{
                        name: 'Receivable',
                        color: C.teal,
                        data: receivableChart.map(function (p) { return [p.name, p.y]; }),
                        dataLabels: {
                            enabled: true, format: '{point.y:,.0f}',
                            style: { color: C.title, fontSize: '11px', fontWeight: '600', textOutline: 'none' }
                        }
                    }]
                });
            }

            if (payableChart.length && document.getElementById('container')) {
                Highcharts.chart('container', {
                    chart: { type: 'bar', height: barHeight(payableChart.length) },
                    xAxis: { type: 'category', labels: { style: { color: C.title, fontSize: '12px' } } },
                    yAxis: { min: 0, labels: axisLabel },
                    tooltip: { pointFormat: 'Payable: <b>{point.y:,.2f}</b>' },
                    plotOptions: { bar: { borderRadius: 4, borderWidth: 0, pointPadding: .12, groupPadding: .05 } },
                    series: [{
                        name: 'Accounts Payable',
                        color: C.red,
                        data: payableChart.map(function (p) { return [p.name, p.y]; }),
                        dataLabels: {
                            enabled: true, format: '{point.y:,.0f}',
                            style: { color: C.title, fontSize: '11px', fontWeight: '600', textOutline: 'none' }
                        }
                    }]
                });
            }

            // Bank balances are net and can be negative (overdraft), so use bars, red when below zero
            if (bankChart.length && document.getElementById('pie-container')) {
                Highcharts.chart('pie-container', {
                    chart: { type: 'bar', height: barHeight(bankChart.length) },
                    xAxis: { type: 'category', labels: { style: { color: C.title, fontSize: '12px' } } },
                    yAxis: { labels: axisLabel, plotLines: [{ value: 0, color: '#d1d4d8', width: 1 }] },
                    tooltip: { pointFormat: 'Balance: <b>{point.y:,.2f}</b>' },
                    plotOptions: { bar: { borderRadius: 4, borderWidth: 0, pointPadding: .12, groupPadding: .05 } },
                    series: [{
                        name: 'Balance',
                        color: C.blue,
                        negativeColor: C.red,
                        data: bankChart.map(function (p) { return [p.name, p.y]; }),
                        dataLabels: {
                            enabled: true, format: '{point.y:,.0f}',
                            style: { color: C.title, fontSize: '11px', fontWeight: '600', textOutline: 'none' }
                        }
                    }]
                });
            }
        })();
    </script>
@endpush
