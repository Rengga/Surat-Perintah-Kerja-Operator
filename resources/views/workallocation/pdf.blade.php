<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <style>
        @page {
            size: A4 landscape;
            margin: 12px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .header {
            border: 1px solid #999;
            padding: 7px;
            margin-bottom: 8px;
        }

        .title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            border: none;
            padding: 2px 4px;
            vertical-align: top;
        }

        .label {
            width: 100px;
        }

        .separator {
            width: 15px;
            text-align: center;
        }

        .value {
            width: auto;
        }

        .product-table {
            width: 100%;
            border-collapse: collapse;
        }

        .product-table th,
        .product-table td {
            border: 1px solid #888;
            padding: 5px 6px;
        }

        .product-table th {
            text-align: center;
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .no {
            width: 45px;
        }

        .description {
            width: 35%;
        }

        .carat {
            width: 12%;
        }

        .sku {
            width: 28%;
        }

        .qty {
            width: 10%;
        }

        .footer {
            margin-top: 20px;
            width: 100%;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }

        .signature-table td {
            border: none;
            text-align: center;
            height: 70px;
            vertical-align: bottom;
        }

        .page-break {
            page-break-before: always;
        }
    </style>

</head>

<body>

    {{-- ========================= --}}
    {{-- SURAT PERINTAH KERJA --}}
    {{-- ========================= --}}

    <div class="header">

        <div class="title">
            Surat Perintah Kerja Operator
        </div>

        <table class="info-table">

            <tr>

                <td class="label">
                    ID Operator
                </td>

                <td class="separator">
                    :
                </td>

                <td class="value">
                    {{ $workAllocation->Employee }}
                </td>

                <td class="label">
                    No SPKO
                </td>

                <td class="separator">
                    :
                </td>

                <td class="value">
                    {{ $workAllocation->SW }}
                </td>

            </tr>

            <tr>

                <td class="label">
                    Nama Operator
                </td>

                <td class="separator">
                    :
                </td>

                <td class="value">
                    {{ $workAllocation->employee->nama }}
                </td>

                <td class="label">
                    Proses
                </td>

                <td class="separator">
                    :
                </td>

                <td class="value">
                    {{ $workAllocation->Process }}
                </td>

            </tr>

            <tr>

                <td class="label">
                    Tanggal
                </td>

                <td class="separator">
                    :
                </td>

                <td class="value">
                    {{ $workAllocation->TransDate->format('d F Y H:i:s') }}
                </td>

                <td class="label">
                    Catatan
                </td>

                <td class="separator">
                    :
                </td>

                <td class="value">
                    {{ $workAllocation->Remarks ?? '' }}
                </td>

            </tr>

        </table>

    </div>


    {{-- ========================= --}}
    {{-- PRODUCT --}}
    {{-- ========================= --}}

    <table class="product-table">

        <thead>

            <tr>

                <th class="no">
                    No.
                </th>

                <th class="description">
                    Deskripsi
                </th>

                <th class="carat">
                    Carat
                </th>

                <th class="sku">
                    SKU
                </th>

                <th class="qty">
                    Qty
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach ($workAllocation->items as $item)
                <tr>

                    <td class="center">
                        {{ $item->Ordinal }}
                    </td>

                    <td>
                        {{ $item->product->description }}
                    </td>

                    <td class="center">
                        {{ $item->product->carat }}
                    </td>

                    <td class="center">
                        {{ $item->product->sub_category }}.
                        {{ $item->product->serial_no }}
                    </td>

                    <td class="center">
                        {{ $item->Qty }}
                    </td>

                </tr>
            @endforeach

        </tbody>

    </table>


    {{-- ========================= --}}
    {{-- TOTAL --}}
    {{-- ========================= --}}

    <table style="
            width:100%;
            border-collapse:collapse;
            margin-top:5px;
        ">

        <tr>

            <td style="text-align:right;">
                <strong>
                    Total Qty:
                </strong>

                {{ $workAllocation->items->sum('Qty') }}
            </td>

        </tr>

    </table>


    {{-- ========================= --}}
    {{-- SIGNATURE --}}
    {{-- ========================= --}}

    <div class="footer">

        <table class="signature-table">

            <tr>

                <td width="33%">
                    Dibuat Oleh
                    <br>
                    <br>
                    <br>
                    ____________________
                </td>

                <td width="33%">
                    Operator
                    <br>
                    <br>
                    <br>
                    ____________________
                </td>

                <td width="33%">
                    Disetujui Oleh
                    <br>
                    <br>
                    <br>
                    ____________________
                </td>

            </tr>

        </table>

    </div>


    {{-- ========================= --}}
    {{-- NOTA TERIMA KERJA --}}
    {{-- ========================= --}}

    {{-- @if ($workAllocation->workCompletion)

        <div class="page-break"></div>

        <div class="header">

            <div class="title">
                Nota Terima Kerja
            </div>

            <table class="info-table">

                <tr>

                    <td class="label">
                        ID Operator
                    </td>

                    <td class="separator">
                        :
                    </td>

                    <td class="value">
                        {{ $workAllocation->workCompletion->Employee }}
                    </td>

                    <td class="label">
                        No SPKO
                    </td>

                    <td class="separator">
                        :
                    </td>

                    <td class="value">
                        {{ $workAllocation->SW }}
                    </td>

                </tr>

                <tr>

                    <td class="label">
                        Nama Operator
                    </td>

                    <td class="separator">
                        :
                    </td>

                    <td class="value">
                        {{ $workAllocation->workCompletion->employee->nama }}
                    </td>

                    <td class="label">
                        Proses
                    </td>

                    <td class="separator">
                        :
                    </td>

                    <td class="value">
                        {{ $workAllocation->workCompletion->Process }}
                    </td>

                </tr>

                <tr>

                    <td class="label">
                        Tanggal
                    </td>

                    <td class="separator">
                        :
                    </td>

                    <td class="value">
                        {{ \Carbon\Carbon::parse($workAllocation->workCompletion->TransDate)->format('d F Y H:i:s') }}
                    </td>

                    <td class="label">
                        Catatan
                    </td>

                    <td class="separator">
                        :
                    </td>

                    <td class="value">
                        {{ $workAllocation->workCompletion->Remarks ?? '' }}
                    </td>

                </tr>

            </table>

        </div>


        <table class="product-table">

            <thead>

                <tr>

                    <th class="no">
                        No.
                    </th>

                    <th class="description">
                        Deskripsi
                    </th>

                    <th class="carat">
                        Carat
                    </th>

                    <th class="sku">
                        SKU
                    </th>

                    <th class="qty">
                        Qty
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach ($workAllocation->workCompletion->items as $item)
                    <tr>

                        <td class="center">
                            {{ $item->Ordinal }}
                        </td>

                        <td>
                            {{ $item->product->description }}
                        </td>

                        <td class="center">
                            {{ $item->product->carat }}
                        </td>

                        <td class="center">
                            {{ $item->product->sku }}
                        </td>

                        <td class="center">
                            {{ $item->Qty }}
                        </td>

                    </tr>
                @endforeach

            </tbody>

        </table>

    @endif --}}

</body>

</html>
