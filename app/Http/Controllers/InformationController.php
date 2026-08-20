<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InformationController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $sql = "
            SELECT
                tanggal,
                SUM(jumlah_spko) AS jumlah_spko,
                SUM(jumlah_nthko) AS jumlah_nthko
            FROM (
                SELECT
                    DATE(TransDate) AS tanggal,
                    COUNT(*) AS jumlah_spko,
                    0 AS jumlah_nthko
                FROM workallocation
                GROUP BY DATE(TransDate)

                UNION ALL

                SELECT
                    DATE(TransDate) AS tanggal,
                    0 AS jumlah_spko,
                    COUNT(*) AS jumlah_nthko
                FROM workcompletion
                GROUP BY DATE(TransDate)
            ) AS daily_information
            WHERE 1 = 1
        ";

        $bindings = [];

        if ($startDate) {
            $sql .= " AND tanggal >= ? ";
            $bindings[] = $startDate;
        }

        if ($endDate) {
            $sql .= " AND tanggal <= ? ";
            $bindings[] = $endDate;
        }

        $sql .= "
            GROUP BY tanggal
            ORDER BY tanggal DESC
        ";

        $data = DB::select($sql, $bindings);

        return view(
            'information.index',
            compact(
                'data',
                'startDate',
                'endDate'
            )
        );
    }

    public function detail($tanggal)
    {
        $spko = DB::select(
            "
            SELECT
                wa.ID,
                wa.SW,
                wa.TransDate,
                wa.Process,
                wa.Remarks,
                e.nama AS employee_name,
                COUNT(wai.Ordinal) AS total_item,
                COALESCE(SUM(wai.Qty), 0) AS total_qty,
                COALESCE(SUM(wai.Weight), 0) AS total_weight
            FROM workallocation wa
            LEFT JOIN employee e
                ON e.Id_employee = wa.Employee
            LEFT JOIN workallocationitem wai
                ON wai.IDM = wa.ID
            WHERE DATE(wa.TransDate) = ?
            GROUP BY
                wa.ID,
                wa.SW,
                wa.TransDate,
                wa.Process,
                wa.Remarks,
                e.nama
            ORDER BY wa.ID DESC
            ",
            [$tanggal]
        );

        $nthko = DB::select(
            "
            SELECT
                wc.ID,
                wc.WorkAllocation,
                wc.TransDate,
                wc.Process,
                wc.Remarks,
                e.nama AS employee_name,
                COUNT(wci.Ordinal) AS total_item,
                COALESCE(SUM(wci.Qty), 0) AS total_qty,
                COALESCE(SUM(wci.Weight), 0) AS total_weight
            FROM workcompletion wc
            LEFT JOIN employee e
                ON e.Id_employee = wc.Employee
            LEFT JOIN workcompletionitem wci
                ON wci.IDM = wc.ID
            WHERE DATE(wc.TransDate) = ?
            GROUP BY
                wc.ID,
                wc.WorkAllocation,
                wc.TransDate,
                wc.Process,
                wc.Remarks,
                e.nama
            ORDER BY wc.ID DESC
            ",
            [$tanggal]
        );

        return view(
            'information.detail',
            compact(
                'tanggal',
                'spko',
                'nthko'
            )
        );
    }
}
