@php
    $footerCompany = $company ?? \App\Models\Company::current();
@endphp
<table width="100%" style="border-top:1px solid #ccc; font-size:8px; color:#555; font-family: DejaVu Sans, sans-serif;">
    <tr>
        <td width="70%" style="text-align:left; border:none; padding-top:4px;">
            Copyright &copy; {{ date('Y') }} {{ $footerCompany->name }}. All rights reserved.
            @if(!empty($footerCompany->powered_by))
                &nbsp;|&nbsp; {{ $footerCompany->powered_by }}
            @endif
        </td>
        <td width="30%" style="text-align:right; border:none; padding-top:4px;">
            Version {{ $footerCompany->app_version }}
        </td>
    </tr>
</table>
