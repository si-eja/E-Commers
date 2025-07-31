<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceDetail;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    //
    public function index(String $id){
        try{
            $id = Crypt::decrypt($id);
        }catch(DecryptException $e){
            return redirect()->back();
        }
        if(Auth::user()->level == "member"){
            $data['invoice'] = Invoice::where('member_id', Auth::user()->member->id)->get();
            return view('tabinv', $data);
        }else{
            $data['invoice'] = Invoice::get();
            return view('admin.invoice', $data);
        }
    }
    public function invup(Request $request,String $id){
        try{
            $id = Crypt::decrypt($id);
        }catch(DecryptException $e){
            return redirect()->back();
        }
        Invoice::where('no_invoice', $id)->update([
            'status'=> $request->status
        ]);
        return redirect()->back();
    }
    public function payment(String $id){
        try{
            $id = Crypt::decrypt($id);
        }catch(DecryptException $e){
            return redirect()->back();
        }

        $data['invoice'] = Invoice::where('no_invoice', $id)->first();
        return view('payment', $data);
    }
    public function confirm(Request $request, String $id){
        try{
            $id = Crypt::decrypt($id);
        }catch(DecryptException $e){
            return redirect()->back()->with('danger', $e->getMessage());
        }
        $validate = $request->validate([
            'proof_payment' => 'image|max:3072|mimes:png,jpg,jpeg,webp,svg||required',
        ]);
        $invoice = Invoice::where('no_invoice', $id)->first();
        
        if($request->hasFile('proof_payment')){
            if(Storage::exists('proof-payment/'. $invoice->proof_payment)){
                Storage::delete(['proof-payment/'. $invoice->proof_payment]);
            }
            
            $image = $request->file('proof_payment');
            $fileName = time()."-".$request->name.".".$image->getClientOriginalExtension();
            $image->storeAs('proof-payment/'. $fileName);
            
            $validate['proof_payment'] = $fileName;
        }
        $invoice->update($validate);
        return redirect('invoice/'.Crypt::encrypt($invoice->id))->with('success', 'Pembayaran diproses');
    }
    public function change(String $id){
        try{
            $id = Crypt::decrypt($id);
        }catch(DecryptException $e){
            return redirect()->back();
        }
        
        $data['invoice'] = Invoice::where('id', $id)->first();
        return view('payudate', $data);
    }
    public function delete(String $id){
        try{
            $id = Crypt::decrypt($id);
        }catch(DecryptException $e){
            return redirect()->back();
        }
        $invoice = Invoice::findOrFail($id);

        if(Storage::exists('proof-payment/'. $invoice->proof_payment)){
            Storage::delete(['proof-payment/'. $invoice->proof_payment]);
        }
        $invoice->delete();
        return redirect()->back()->with('success', 'Pembayaran telah dihapus');
    }
}
