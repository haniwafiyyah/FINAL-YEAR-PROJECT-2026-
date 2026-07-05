<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Invoice;
use App\Models\ServiceCharge;

class RevenueController extends Controller
{
    public function index()
    {
        $data = $this->getRevenueData();

        return view(
            'revenue_analytics',
            $data
        );
    }

    public function filter(Request $request)
    {

        $viewBy = $request->viewBy;

        $query = Invoice::query();

        $serviceQuery = ServiceCharge::where('is_active',1);

        if($viewBy == "daily")
        {
            $today = now()->toDateString();
            $query->whereDate('invoice_date',$today);
            $serviceQuery->whereDate('created_at',$today);
        }
        if($viewBy == "weekly")
        {
            $query->whereBetween(
                'invoice_date',
                [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ]
            );

            $serviceQuery->whereBetween(
                'created_at',
                [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ]
            );
        }
        if($viewBy=="monthly")
        {
            $month = explode("-",$request->month);
            $query->whereYear(
                'invoice_date',
                $month[0]
            );
            $query->whereMonth(
                'invoice_date',
                $month[1]
            );
            $serviceQuery->whereYear(
                'created_at',
                $month[0]
            );
            $serviceQuery->whereMonth(
                'created_at',
                $month[1]
            );
        }
        if($viewBy=="yearly")
        {
            $query->whereYear(
                'invoice_date',
                $request->year
            );
            $serviceQuery->whereYear(
                'created_at',
                $request->year
            );
        }
        if($viewBy=="custom")
        {
            $query->whereBetween(
                'invoice_date',
                [
                    $request->from,
                    $request->to
                ]
            );
            $serviceQuery->whereBetween(
                'created_at',
                [
                    $request->from,
                    $request->to
                ]
            );
        }

        $totalRevenue =
            $query->sum('grand_total')
            +
            $serviceQuery->sum('total_price');

        $paidRevenue =
            $query->clone()
            ->where('payment_status','Paid')
            ->sum('grand_total')
            +
            $serviceQuery->clone()
            ->where('payment_status','Paid')
            ->sum('total_price');

        $pendingRevenue =
            $query->clone()
            ->where('payment_status','Pending')
            ->sum('grand_total')
            +
            $serviceQuery->clone()
            ->where('payment_status','Pending')
            ->sum('total_price');

        $totalInvoices =
            $query->count();

        $totalServices =
            $serviceQuery
                ->sum('quantity');

        $roomBreakdown = $query->clone()
            ->select(

                'room_category',

                DB::raw("
                    SUM(
                        CASE
                        WHEN payment_status='Paid'
                        THEN grand_total
                        ELSE 0
                        END
                    ) as paid
                "),

                DB::raw("
                    SUM(
                        CASE
                        WHEN payment_status='Pending'
                        THEN grand_total
                        ELSE 0
                        END
                    ) as pending
                "),

                DB::raw("
                    SUM(grand_total) as total
                ")

            )
            ->groupBy('room_category')
            ->get();

        $serviceBreakdown = $serviceQuery->clone()
            ->select(

                'category_name',

                DB::raw("
                    SUM(
                        CASE
                        WHEN payment_status='Paid'
                        THEN total_price
                        ELSE 0
                        END
                    ) as paid
                "),

                DB::raw("
                    SUM(
                        CASE
                        WHEN payment_status='Pending'
                        THEN total_price
                        ELSE 0
                        END
                    ) as pending
                "),

                DB::raw("
                    SUM(total_price) as total
                ")

            )
            ->groupBy('category_name')
            ->get();

        $roomGrandTotal = [
            'paid'=>$roomBreakdown->sum('paid'),
            'pending'=>$roomBreakdown->sum('pending'),
            'total'=>$roomBreakdown->sum('total')
        ];

        $serviceGrandTotal=[
            'paid'=>$serviceBreakdown->sum('paid'),
            'pending'=>$serviceBreakdown->sum('pending'),
            'total'=>$serviceBreakdown->sum('total')
        ];

        switch($viewBy)
        {
            case "daily":
                // Dapatkan data tanpa merosakkan query asal
                $trendData = Invoice::where('payment_status', 'Paid')
                    ->whereDate('invoice_date', $today) // Guna $today yang anda dah define awal
                    ->select(
                        DB::raw("HOUR(invoice_date) as label"),
                        DB::raw("SUM(grand_total) as revenue")
                    )
                    ->groupBy(DB::raw("HOUR(invoice_date)"))
                    ->orderBy(DB::raw("HOUR(invoice_date)"))
                    ->get();
            break;


            case "weekly":
           
                $latestDate = Invoice::latest('invoice_date')->value('invoice_date');
                
                $date = $latestDate ? \Carbon\Carbon::parse($latestDate) : now();
                
                $trendData = $query->clone()
                    ->select(
                        DB::raw("DAYNAME(invoice_date) as label"),
                        DB::raw("SUM(grand_total) as revenue")
                    )
                    ->whereBetween('invoice_date', [
                        $date->copy()->startOfWeek()->toDateString(), 
                        $date->copy()->endOfWeek()->toDateString()
                    ])
                    ->where('payment_status', 'Paid')
                    ->groupBy(DB::raw("DATE(invoice_date)"), 'label')
        ->orderBy(DB::raw("DATE(invoice_date)"), 'ASC')
                    ->get();
            break;


            case "monthly":

                $trendData = $query->clone()

                    ->select(

                        DB::raw("WEEK(invoice_date) as week"),

                        DB::raw("SUM(grand_total) as revenue")

                    )

                    ->where('payment_status','Paid')

                    ->groupBy(

                        DB::raw("WEEK(invoice_date)")

                    )

                    ->get()

                    ->map(function($item){

                        return [

                            "label"=>"Week ".$item->week,

                            "revenue"=>$item->revenue

                        ];

                    });

            break;



            case "yearly":

                $months=[

                    1=>"Jan",
                    2=>"Feb",
                    3=>"Mar",
                    4=>"Apr",
                    5=>"May",
                    6=>"Jun",
                    7=>"Jul",
                    8=>"Aug",
                    9=>"Sep",
                    10=>"Oct",
                    11=>"Nov",
                    12=>"Dec"

                ];

                $trendData=$query->clone()

                    ->select(

                        DB::raw("MONTH(invoice_date) as month"),

                        DB::raw("SUM(grand_total) as revenue")

                    )

                    ->where('payment_status','Paid')

                    ->groupBy(

                        DB::raw("MONTH(invoice_date)")

                    )

                    ->orderBy(

                        DB::raw("MONTH(invoice_date)")

                    )

                    ->get()

                    ->map(function($item) use($months){

                        return [

                            "label"=>$months[$item->month],

                            "revenue"=>$item->revenue

                        ];

                    });

            break;



            case "custom":

                $trendData = $query->clone()

                    ->select(

                        DB::raw("DATE(invoice_date) as label"),

                        DB::raw("SUM(grand_total) as revenue")

                    )

                    ->where('payment_status','Paid')

                    ->groupBy(

                        DB::raw("DATE(invoice_date)")

                    )

                    ->orderBy(

                        DB::raw("DATE(invoice_date)")

                    )

                    ->get();

            break;

        }

        $highestRoom = $query->clone()
        ->select(
            'room_category',
            DB::raw("SUM(grand_total) as revenue")
            )
            ->where('payment_status','Paid')
            ->groupBy('room_category')
            ->orderByDesc('revenue')
            ->first();

        $popularService = $serviceQuery->clone()
        ->select(
            'service_name',
            DB::raw("SUM(quantity) as sold")
            )
            ->where('payment_status','Paid')
            ->groupBy('service_name')
            ->orderByDesc('sold')
            ->first();

        $collectionRate = $totalRevenue > 0
            ? round(($paidRevenue / $totalRevenue) * 100, 1)
            : 0;

        $outstandingRevenue = $pendingRevenue;

        $bestMonth = $query->clone()
        ->select(
            DB::raw("YEAR(invoice_date) as year"),
            DB::raw("MONTH(invoice_date) as month_number"),
            DB::raw("SUM(grand_total) as revenue")
            )
            ->where('payment_status','Paid')
            ->groupBy(
                DB::raw("YEAR(invoice_date)"),
                DB::raw("MONTH(invoice_date)")
            )
            ->orderByDesc('revenue')
            ->first();

            if($bestMonth){
                $bestMonth->month = date(
                    "F Y",
                    mktime(0,0,0,$bestMonth->month_number,1,$bestMonth->year)
                );
            }

        $highestPendingRoom = $query->clone()
            ->select(
                'room_category',
                DB::raw("SUM(grand_total) as pending")
            )
            ->where('payment_status','Pending')
            ->groupBy('room_category')
            ->orderByDesc('pending')
            ->first();

        $popularService = $serviceQuery->clone()
        ->select(
            'service_name',
            DB::raw("SUM(quantity) as sold")
            )
            ->where('payment_status','Paid')
            ->groupBy('service_name')
            ->orderByDesc('sold')
            ->first();

        $collectionRate = $totalRevenue > 0
            ? round(($paidRevenue / $totalRevenue) * 100, 1)
            : 0;

        $outstandingRevenue = $pendingRevenue;

        $bestMonth = $query->clone()
        ->select(
            DB::raw("YEAR(invoice_date) as year"),
            DB::raw("MONTH(invoice_date) as month_number"),
            DB::raw("SUM(grand_total) as revenue")
            )
            ->where('payment_status','Paid')
            ->groupBy(
                DB::raw("YEAR(invoice_date)"),
                DB::raw("MONTH(invoice_date)")
            )
            ->orderByDesc('revenue')
            ->first();

            if($bestMonth){
                $bestMonth->month = date(
                    "F Y",
                    mktime(0,0,0,$bestMonth->month_number,1,$bestMonth->year)
                );
            }

        $highestPendingRoom = $query->clone()
            ->select(
                'room_category',
                DB::raw("SUM(grand_total) as pending")
            )
            ->where('payment_status','Pending')
            ->groupBy('room_category')
            ->orderByDesc('pending')
            ->first();

        $highestRoom = $highestRoom ?? (object)['room_category' => '-', 'revenue' => 0];
        $popularService = $popularService ?? (object)['service_name' => '-', 'sold' => 0];
        $bestMonth = $bestMonth ?? (object)['month' => '-'];
        $highestPendingRoom = $highestPendingRoom ?? (object)['room_category' => '-', 'pending' => 0];

        return response()->json([
            'success'=>true,
            'totalRevenue'=>$totalRevenue ?? 0,
            'paidRevenue'=>$paidRevenue,
            'pendingRevenue'=>$pendingRevenue,
            'totalInvoices'=>$totalInvoices,
            'totalServices'=>$totalServices,
            'roomBreakdown'=>$roomBreakdown,
            'serviceBreakdown'=>$serviceBreakdown,
            'trendData' => $trendData,
            'roomGrandTotal'=>$roomGrandTotal,
            'serviceGrandTotal'=>$serviceGrandTotal,
            'highestRoom'=>$highestRoom,
            'popularService'=>$popularService,
            'collectionRate'=>$collectionRate,
            'outstandingRevenue'=>$outstandingRevenue,
            'bestMonth'=>$bestMonth,
            'highestPendingRoom'=>$highestPendingRoom
        ]);
    }
    private function getRevenueData($request = null)
    {
        // ==============================
        // ROOM REVENUE
        // ==============================

        $roomRevenue = Invoice::sum('grand_total');

        $paidRoomRevenue = Invoice::where('payment_status', 'Paid')
            ->sum('grand_total');

        $pendingRoomRevenue = Invoice::where('payment_status', 'Pending')
            ->sum('grand_total');

        // ==============================
        // SERVICE REVENUE
        // ==============================

        $serviceRevenue = ServiceCharge::where('is_active', 1)
            ->sum('total_price');

        $paidServiceRevenue = ServiceCharge::where('payment_status', 'Paid')
            ->where('is_active', 1)
            ->sum('total_price');

        $pendingServiceRevenue = ServiceCharge::where('payment_status', 'Pending')
            ->where('is_active', 1)
            ->sum('total_price');

        // ==============================
        // KPI
        // ==============================

        $totalRevenue = $roomRevenue + $serviceRevenue;

        $paidRevenue = $paidRoomRevenue + $paidServiceRevenue;

        $pendingRevenue = $pendingRoomRevenue + $pendingServiceRevenue;

        $totalInvoices = Invoice::count();

        $totalServices = ServiceCharge::where('is_active',1)
            ->sum('quantity');

        $roomBreakdown = Invoice::select(

            'room_category',

            DB::raw("
                SUM(
                    CASE
                    WHEN payment_status='Paid'
                    THEN grand_total
                    ELSE 0
                    END
                ) as paid
            "),

            DB::raw("
                SUM(
                    CASE
                    WHEN payment_status='Pending'
                    THEN grand_total
                    ELSE 0
                    END
                ) as pending
            "),

            DB::raw("SUM(grand_total) as total")
        )
        ->groupBy('room_category')
        ->orderBy('room_category')
        ->get();

        $roomGrandTotal = [
            'paid' => $roomBreakdown->sum('paid'),
            'pending' => $roomBreakdown->sum('pending'),
            'total' => $roomBreakdown->sum('total')
        ];

        $serviceBreakdown = ServiceCharge::select(

            'category_name',

            DB::raw("
                SUM(
                    CASE
                    WHEN payment_status='Paid'
                    THEN total_price
                    ELSE 0
                    END
                ) as paid
            "),

            DB::raw("
                SUM(
                    CASE
                    WHEN payment_status='Pending'
                    THEN total_price
                    ELSE 0
                    END
                ) as pending
            "),

            DB::raw("SUM(total_price) as total")
        )
        ->where('is_active',1)
        ->groupBy('category_name')
        ->orderBy('category_name')
        ->get();

        $serviceGrandTotal = [
            'paid' => $serviceBreakdown->sum('paid'),
            'pending' => $serviceBreakdown->sum('pending'),
            'total' => $serviceBreakdown->sum('total')
        ];

        $highestRoom = Invoice::select(
            'room_category',

            DB::raw('SUM(grand_total) as revenue')
            )
            ->where('payment_status','Paid')
            ->groupBy('room_category')
            ->orderByDesc('revenue')
            ->first();

        $popularService = ServiceCharge::select(
            'service_name',

            DB::raw('SUM(quantity) as sold')
            )
            ->where('payment_status','Paid')
            ->groupBy('service_name')
            ->orderByDesc('sold')
            ->first();

        $collectionRate =
            $totalRevenue > 0
            ?
            round(
            ($paidRevenue / $totalRevenue)
            *100,
            1
            )
            :
            0;
        
        $outstandingRevenue =
            $pendingRevenue;

        $bestMonth = Invoice::select(
                DB::raw("YEAR(invoice_date) as year"),
                DB::raw("MONTH(invoice_date) as month_number"),
                DB::raw("SUM(grand_total) as revenue")
            )
            ->where('payment_status', 'Paid')
            ->groupBy(
                DB::raw("YEAR(invoice_date)"),
                DB::raw("MONTH(invoice_date)")
            )
            ->orderByDesc('revenue')
            ->first();

            if ($bestMonth) {
                $bestMonth->month = date(
                    "F Y",
                    mktime(0, 0, 0, $bestMonth->month_number, 1, $bestMonth->year)
                );
            }

        $highestPendingRoom = Invoice::select(
            'room_category',

            DB::raw("SUM(grand_total) as pending")
            )
            ->where('payment_status','Pending')
            ->groupBy('room_category')
            ->orderByDesc('pending')
            ->first();

        $trendData = Invoice::select(
            DB::raw("YEAR(invoice_date) as year"),
            DB::raw("MONTH(invoice_date) as month"),
            DB::raw("SUM(grand_total) as revenue")
            )
            ->where('payment_status', 'Paid')
            ->groupBy(
            DB::raw("YEAR(invoice_date)"),
            DB::raw("MONTH(invoice_date)")
            )
            ->orderBy(DB::raw("YEAR(invoice_date)"))
            ->orderBy(DB::raw("MONTH(invoice_date)"))
            ->get()
            ->map(function ($item) {

            return [
                'label' => date(
                    'M Y',
                    mktime(0, 0, 0, $item->month, 1, $item->year)
                ),
                'revenue' => $item->revenue
            ];

        });

        return [
            'totalRevenue'=>$totalRevenue,
            'paidRevenue'=>$paidRevenue,
            'pendingRevenue'=>$pendingRevenue,
            'totalInvoices'=>$totalInvoices,
            'totalServices'=>$totalServices,
            'roomBreakdown'=>$roomBreakdown,
            'serviceBreakdown'=>$serviceBreakdown,
            'roomGrandTotal'=>$roomGrandTotal,
            'serviceGrandTotal'=>$serviceGrandTotal,
            'highestRoom'=>$highestRoom,
            'popularService'=>$popularService,
            'collectionRate'=>$collectionRate,
            'outstandingRevenue'=>$outstandingRevenue,
            'bestMonth'=>$bestMonth,
            'highestPendingRoom'=>$highestPendingRoom,
            'trendData'=>$trendData
        ];
    }
    public function downloadPdf(Request $request) // Tambah Request $request
    {
        // 1. Terima pilihan dari modal
        $reportType = $request->input('reportType');
        
        // 2. Dapatkan data (fungsi asal anda)
        $data = $this->getRevenueData($request); 

        // 3. Tambah $reportType ke dalam data supaya view boleh tahu apa nak tunjuk
        $data['reportType'] = $reportType;

        $pdf = Pdf::loadView('revenue_pdf', $data);

        return $pdf->download('Revenue_Report_' . now()->format('Y-m-d') . '.pdf');
    }
}