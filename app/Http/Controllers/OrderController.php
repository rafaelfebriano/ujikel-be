<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\StatusHistory;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // ambil semua order
    public function index()
    {

        $orders = Order::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'data order',
            'data' => $orders,
        ]);

    }

    // tambah order
    public function store(Request $request)
    {
        $request->validate([

            'customer_name' => 'required',
            'customer_phone' => 'required',
            'customer_address' => 'required',
            'weight' => 'required',
            'total_price' => 'required',
            'finish_date' => 'required',
            'clothing_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;

        // upload image
        if ($request->hasFile('clothing_image')) {
            $imagePath = $request->file('clothing_image')->store('orders', 'public');
        }

        $order = Order::create([

            'tracking_code' => 'LDY-'.rand(1000, 9999),
            'user_id' => auth('api')->user()->id,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'weight' => $request->weight,
            'total_price' => $request->total_price,
            'status' => 'pending',
            'order_date' => now(),
            'finish_date' => $request->finish_date,
            'notes' => $request->notes,
            'clothing_image' => $imagePath,

        ]);

        return response()->json([
            'success' => true,
            'message' => 'order berhasil dibuat',
            'data' => $order,
        ]);

    }

    // detail order
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $oldStatus = $order->status;

        $data = [

            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'weight' => $request->weight,
            'total_price' => $request->total_price,
            'status' => $request->status,
            'finish_date' => $request->finish_date,
            'notes' => $request->notes,

        ];


        if ($request->hasFile('clothing_image')) {

            $imagePath = $request
                ->file('clothing_image')
                ->store('orders', 'public');

            $data['clothing_image'] = $imagePath;

        }


        $order->update($data);

        if ($oldStatus !== $request->status) {

            StatusHistory::create([

                'order_id' => $order->id,
                'status' => $request->status,
                'updated_by' => auth('api')->id(),

            ]);

        }

        return response()->json([
            'success' => true,
            'message' => 'order berhasil diupdate',

        ]);
    }

   
    public function show($id)
    {
        try {

            $order = Order::find($id);

            return response()->json([
                'success' => true,
                'data' => $order,
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);

        }
    }

    // delete
    public function destroy($id)
    {
        // cari order
        $order = Order::findOrFail($id);

        // simpan histori penghapusan
        StatusHistory::create([

            'order_id' => $order->id,
            'status' => 'deleted',
            'updated_by' => auth('api')->id(),

        ]);

        // hapus order
        $order->delete();

        return response()->json([

            'success' => true,
            'message' => 'order berhasil dihapus',

        ]);
    }

    public function invoice($id)
    {
        // ambil order
        $order = Order::findOrFail($id);

        // generate pdf
        $pdf = Pdf::loadView(
            'invoice',
            compact('order')
        );

        // download pdf
        return $pdf->download(
            'invoice-laundry-'.$order->tracking_code.'.pdf'
        );
    }

    public function tracking($code)
    {
        $order = Order::where(
            'tracking_code',
            $code
        )->first();

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'kode tracking tidak temukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $order,
        ]);
    }
}
