<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title> {{ $workAllocation->SW }} </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            margin: 30px;
        }

        .text-center {
            text-align: center;
        }

        .mb-20 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
        }

        .borderless td {
            border: none;
            padding: 4px;
        }

        .no-print {
            margin-bottom: 20px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>

<body>
    <div class="no-print"> <button onclick="window.print()"> Print </button> </div>
    <h2 class="text-center"> SURAT PERINTAH KERJA </h2>
    <h3 class="text-center mb-20"> {{ $workAllocation->SW }} </h3>
    <table class="borderless mb-20">
        <tr>
            <td width="20%"> Operator </td>
            <td width="30%"> : {{ $workAllocation->employee->nama }} </td>
            <td width="20%"> Tanggal </td>
            <td width="30%"> : {{ $workAllocation->TransDate->format('d-m-Y') }} </td>
        </tr>
        <tr>
            <td> Proses </td>
            <td> : {{ $workAllocation->Process }} </td>
            <td> Remarks </td>
            <td> : {{ $workAllocation->Remarks }} </td>
        </tr>
    </table>
    <table>
        <thead>
            <tr>
                <th width="8%"> No </th>
                <th> Product </th>
                <th width="20%"> Carat </th>
                <th width="15%"> Qty </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($workAllocation->items as $item)
                <tr>
                    <td class="text-center"> {{ $item->Ordinal }} </td>
                    <td> {{ $item->product->description }} </td>
                    <td> {{ $item->product->carat }} </td>
                    <td class="text-center"> {{ $item->Qty }} </td>
                </tr>
            @endforeach
        </tbody>
    </table> <br> <br>
    <table class="borderless">
        <tr>
            <td class="text-center" width="33%"> Dibuat Oleh </td>
            <td class="text-center" width="33%"> Operator </td>
            <td class="text-center" width="33%"> Disetujui Oleh </td>
        </tr>
        <tr>
            <td style="height: 80px;"></td>
            <td></td>
            <td></td>
        </tr>
    </table>
    <div style="page-break-before: always;"></div>
    @if ($workAllocation->workCompletion)
        <h2 class="text-center"> NOTA TERIMA KERJA </h2>
        <h3 class="text-center mb-20"> {{ $workAllocation->SW }} </h3>
        <table class="borderless mb-20">
            <tr>
                <td width="20%"> Operator </td>
                <td width="30%"> : {{ $workAllocation->workCompletion->employee->nama }} </td>
                <td width="20%"> Tanggal </td>
                <td width="30%"> :
                    {{ \Carbon\Carbon::parse($workAllocation->workCompletion->TransDate)->format('d-m-Y') }} </td>
            </tr>
            <tr>
                <td> Proses </td>
                <td> : {{ $workAllocation->workCompletion->Process }} </td>
                <td> SPK </td>
                <td> : {{ $workAllocation->SW }} </td>
            </tr>
        </table>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Product</th>
                    <th>Qty</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($workAllocation->workCompletion->items as $item)
                    <tr>
                        <td> {{ $item->Ordinal }} </td>
                        <td> {{ $item->product->description }} </td>
                        <td> {{ $item->Qty }} </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>

</html>
