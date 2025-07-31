<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Invoice;
use App\Models\InvoiceDetail;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class CartController extends Controller
{
    //
    public function cart(Request $request){
        $data['cart'] = Cart::where('member_id', Auth::user()->member->id)->get();
        return view('cart', $data);
    }
    public function addCart(String $id){
        try{
            $id = Crypt::decrypt($id);
        }catch(DecryptException $e){
            return redirect()->back();
        }

        $product = Product::find($id);

        $cart = Cart::where('product_id', $id)->first();

        Cart::updateOrCreate([
            'product_id' => $id,
            'member_id' => Auth::user()->member->id,
        ],[
            'price' => $product->price,
            'quantity' => ($cart->quantity ?? 0) + 1,
        ]);

        return redirect('/cart');
    }
    public function delCart(String $id){
        $id = $this->decryptId($id);

        $cart = Cart::findOrFail($id);
        $cart->delete();

        return redirect()->back()->with('success', 'Produk telah dihapus dari keranjang');
    }
    public function upCart(Request $request, String $id){
        $id = $this->decryptId($id);

        Cart::where('id', $id)->update([
            'quantity' => $request->quantity,
        ]);
        return redirect()->back()->with('success', 'Keranjang telah diubah');
    }
    public function checkout(){
        $cart = Cart::where('member_id', Auth::user()->member->id)->get();
        if($cart->count() > 0){
            $invoice = Invoice::create([
                'no_invoice' => date('Ymdhis') . sprintf('%08d', Auth::user()->member->id),
                'expired_date' => Carbon::now()->addDays(2),
                'status' => '0',
                'proof_payment' => '-',
                'member_id' => Auth::user()->member->id,
            ]);

            foreach($cart as $item){
                InvoiceDetail::create([
                    'invoice_id' => $invoice->id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'product_id' => $item->product_id,
                ]);
                Cart::find($item->id)->delete();
            }

            return redirect('payment/'.Crypt::encrypt($invoice->no_invoice));
        }
    }
    private function decryptId($id){
        try{
            return Crypt::decrypt($id);
        }catch(DecryptException $e){
            abort(404);
        }
    }
}
