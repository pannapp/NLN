<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NongSan;
use App\Models\LoaiNongSan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = NongSan::with('loaiNongSan');

        if ($request->has('search') && $request->search) {
            $query->where('Ten', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category') && $request->category) {
            $query->where('LNS_id', $request->category);
        }

        $products = $query->get();
        $categories = LoaiNongSan::all();

        return view('customer.products', compact('products', 'categories'));
    }

    public function addToCart(Request $request)
    {
        $cart = session()->get('cart', []);
        $errors = [];

        foreach ($request->products as $productId => $data) {
            if (isset($data['quantity']) && $data['quantity'] > 0) {
                $product = NongSan::find($productId);
                if ($product) {
                    if ($product->SoLuongTon >= $data['quantity']) {
                        $cart[$productId] = [
                            'product' => $product,
                            'quantity' => $data['quantity']
                        ];
                    } else {
                        $errors[] = "Sản phẩm {$product->Ten} chỉ còn {$product->SoLuongTon} kg trong kho.";
                    }
                }
            }
        }

        session()->put('cart', $cart);
        
        if (!empty($errors)) {
            return redirect()->route('customer.cart')->with('warning', implode(' ', $errors));
        }
        
        return redirect()->route('customer.cart')->with('success', 'Thêm vào giỏ hàng thành công!');
    }

    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('customer.cart', compact('cart'));
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->route('customer.cart')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('customer.cart')->with('error', 'Giỏ hàng trống!');
        }

        $user = Auth::user();
        $khachHang = $user->khachHang;

        if (!$khachHang) {
            return redirect()->route('customer.cart')->with('error', 'Không tìm thấy thông tin khách hàng!');
        }

        DB::beginTransaction();
        try {
            // Kiểm tra tồn kho
            foreach ($cart as $id => $item) {
                $product = NongSan::find($id);
                if (!$product || $product->SoLuongTon < $item['quantity']) {
                    DB::rollBack();
                    return redirect()->route('customer.cart')
                        ->with('error', "Sản phẩm {$product->Ten} không đủ số lượng trong kho!");
                }
            }

            // Tính tổng tiền (lấy giá từ bảng don_gia, nếu không có dùng mặc định)
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['quantity'] * 50000; // Giá mặc định 50k/kg
            }

            // Lấy trạng thái "Chờ"
            $trangThaiCho = DB::table('trang_thai')->where('Ten', 'Chờ')->first();
            
            // Tạo đơn hàng
            $order = \App\Models\DonDatHang::create([
                'KH_id' => $khachHang->id,
                'TT_id' => $trangThaiCho->id ?? 1,
                'NgayDat' => now(),
                'NgayGiao' => null,
                'DatCoc' => 0,
                'TongTien' => $total,
                'DiaChi' => $request->address,
                'TinhThanh' => $request->city,
            ]);

            // Tạo chi tiết đơn hàng và trừ tồn kho
            foreach ($cart as $id => $item) {
                \App\Models\ChiTietDH::create([
                    'DH_id' => $order->id,
                    'NS_id' => $id,
                    'DV_id' => 1, // Kg
                    'SoLuong' => $item['quantity'],
                    'DonGia' => 50000,
                ]);
                
                // Trừ tồn kho
                DB::table('nong_san')
                    ->where('id', $id)
                    ->decrement('SoLuongTon', $item['quantity']);
            }

            DB::commit();
            
            // Xóa giỏ hàng
            session()->forget('cart');

            return redirect()->route('customer.orders')->with('success', 'Đặt hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('customer.cart')
                ->with('error', 'Có lỗi xảy ra khi đặt hàng: ' . $e->getMessage());
        }
    }
}
