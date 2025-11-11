<?php

namespace App\Http\Controllers\System\Transactions;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Meja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function order(Request $request){
        \Illuminate\Support\Facades\Log::info('Order request received:', [
            'all_data' => $request->all(),
            'has_orders' => $request->has('orders'),
            'orders_data' => $request->get('orders'),
            'orders_is_array' => is_array($request->get('orders'))
        ]);
        
        if ($request->has('orders') && is_array($request->get('orders'))) {
            $validator = Validator::make($request->all(), [
                'id_meja' => 'required|exists:mejas,id',
                'id_pelanggan' => 'required|exists:pelanggans,id',
                'orders' => 'required|array|min:1',
                'orders.*.id_menu' => 'required|exists:menus,id',
                'orders.*.jumlah' => 'nullable|integer|min:1',
            ]);

            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
                }
                return redirect()->back()->withErrors($validator)->withInput();
            }

            try {
                DB::transaction(function() use ($request) {
                    $createdOrders = [];
                    foreach ($request->orders as $index => $item) {
                        \Illuminate\Support\Facades\Log::info("Creating order {$index}:", $item);
                        
                        $pesanan = Pesanan::create([
                            'id_menu' => $item['id_menu'],
                            'id_meja' => $request->id_meja,
                            'id_pelanggan' => $request->id_pelanggan,
                            'jumlah' => isset($item['jumlah']) ? (int) $item['jumlah'] : 1,
                            'id_user' => Auth::user()->id,
                        ]);
                        
                        $createdOrders[] = $pesanan->id;
                        \Illuminate\Support\Facades\Log::info("Order created with ID: {$pesanan->id}");
                    }
                    
                    \Illuminate\Support\Facades\Log::info('Total orders created:', $createdOrders);
                    
                    $meja = Meja::find($request->id_meja);
                    $meja->update(['status' => Meja::STATUS_DIISI]);
                });

                if ($request->expectsJson()) {
                    return response()->json(['success' => true]);
                }
                return redirect()->route('order.index')->with('success','Pesanan berhasil dibuat');
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Order creation error: ' . $e->getMessage());
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'errors' => ['message' => ['Gagal membuat pesanan: ' . $e->getMessage()]]], 500);
                }
                return redirect()->back()->with('failed', 'Gagal membuat pesanan: ' . $e->getMessage())->withInput();
            }
        }

        $request->validate([
            'id_menu' => 'required|exists:menus,id',
            'id_meja' => 'required|exists:mejas,id',
            'id_pelanggan' => 'required|exists:pelanggans,id',
            'jumlah' => 'nullable|integer|min:1',
        ]);

        try {
            $pesanan = DB::transaction(function() use ($request) {
                $pesanan = Pesanan::create([
                    'id_menu' => $request->id_menu,
                    'id_meja' => $request->id_meja,
                    'id_pelanggan' => $request->id_pelanggan,
                    'jumlah' => $request->filled('jumlah') ? (int) $request->jumlah : 1,
                    'id_user' => Auth::user()->id,
                ]);
                
                $meja = Meja::find($request->id_meja);
                $meja->update(['status' => Meja::STATUS_DIISI]);
                
                return $pesanan;
            });

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'pesanan_id' => $pesanan->id]);
            }
            return redirect()->route('order.index')->with('success','Pesanan berhasil dibuat');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Order creation error: ' . $e->getMessage());
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'errors' => ['message' => ['Gagal membuat pesanan: ' . $e->getMessage()]]], 500);
            }
            return redirect()->back()->with('failed', 'Gagal membuat pesanan: ' . $e->getMessage())->withInput();
        }
    }
}
