<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    function myorder($id){
        $myorders = Order::where('customer_id', $id)->get();
        return response()->json([
            'myorders'=>$myorders,
        ]);
    }

    function invoice_download($id){
        $data = Order::find($id);
        $pdf = Pdf::loadView('pdf.invoice', [
            'data'=>$data,
        ]);
        return $pdf->download('invoice.pdf');
    }
}
