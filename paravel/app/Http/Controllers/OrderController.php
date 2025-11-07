<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class OrderController extends Controller
{
    function orders(Request $request){

        $query = Order::query();

        if($request->startDate && $request->endDate){
            $start = Carbon::parse($request->startDate)->startOfDay();
            $end = Carbon::parse($request->endDate)->endOfDay();
            $query->whereBetween('created_at', [$start, $end]);
        }
        elseif($request->startDate){
            $start = Carbon::parse($request->startDate)->startOfDay();
            $query->where('created_at', '>=', $start);
        }
        elseif($request->endDate){
            $end = Carbon::parse($request->endDate)->endOfDay();
            $query->where('created_at', '<=', $end);
        }

        $orders = $query->latest()->get();

        //orders by month
        $monthlyOrders = Order::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
        ->when($request->startDate, function($q) use ($request){
            $q->whereDate('created_at', '>=', $request->startDate);
        })
        ->when($request->endDate, function($q) use ($request){
            $q->whereDate('created_at', '<=', $request->endDate);
        })
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total', 'month');

        $orderData = [];
        for($i=1; $i<=12; $i++){
            $orderData[] = $monthlyOrders[$i] ?? 0;
        }


        //order by day
        $dailyOrders = Order::selectRaw('DATE(created_at) as day, COUNT(*) as total')
        ->when($request->startDate, function($q) use ($request){
            $q->whereDate('created_at', '>=', $request->startDate);
        })
        ->when($request->endDate, function($q) use ($request){
            $q->whereDate('created_at', '<=', $request->endDate);
        })
        ->groupBy('day')
        ->orderBy('day')
        ->pluck('total', 'day');

        $days = $dailyOrders->keys()->toArray();
        $dayWiseData = $dailyOrders->values()->toArray();

        //sales amoun t by month
        $monthySales = Order::selectRaw('MONTH(created_at) as month, SUM(total) as total_amount')
        ->when($request->startDate, function($q) use ($request){
            $q->whereDate('created_at', '>=', $request->startDate);
        })
        ->when($request->endDate, function($q) use ($request){
            $q->whereDate('created_at', '<=', $request->endDate);
        })
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total_amount', 'month');

        $salesData = [];
        for($i=1; $i<=12; $i++){
            $salesData[] = $monthySales[$i] ?? 0;
        }


        
        return view('backend.order.order', [
            'orders'=>$orders,
            'orderData'=>$orderData,
            'days'=>$days,
            'dayWiseData'=>$dayWiseData,
            'salesData'=>$salesData,
        ]);
    }

    function change_status(Request $request, $id){

        Order::find($id)->update([
            'status'=>$request->status
        ]);
        return back();
    }

    function invoice_download($id){
        $data = Order::find($id);
        $pdf = Pdf::loadView('pdf.invoice', [
            'data'=>$data,
        ]);
        return $pdf->download('invoice.pdf');
    }
    function invoice_print($id){
        $data = Order::find($id);
        $pdf = Pdf::loadView('pdf.invoice', [
            'data'=>$data,
        ]);
        return $pdf->stream();
    }
}
