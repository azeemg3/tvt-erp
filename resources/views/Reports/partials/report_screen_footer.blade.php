@php
    $footerCompany = $company ?? \App\Models\Company::current();
@endphp
<div class="report-footer report-show" id="report_footer">
    <table>
        <tr>
            <td style="text-align:left;">
                Copyright &copy; {{ date('Y') }} {{ $footerCompany->name }}. All rights reserved.
                @if(!empty($footerCompany->powered_by))
                    &nbsp;|&nbsp; {{ $footerCompany->powered_by }}
                @endif
            </td>
            <td style="text-align:right;">
                Version {{ $footerCompany->app_version }}
            </td>
        </tr>
    </table>
</div>
