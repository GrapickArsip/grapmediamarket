<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(){ $orders=auth()->user()->orders()->latest()->paginate(10); return view('customer.orders.index',compact('orders')); }
    public function show(Order $order){ abort_unless($order->user_id===auth()->id() || auth()->user()->role==='admin',403); return view('customer.orders.show',['order'=>$order->load('items','payment','progress','brief','files','invoice')]); }
    public function guestShow(Order $order, string $token)
    {
        $this->authorizeGuestOrder($order, $token);

        return view('customer.orders.show', ['order' => $order->load('items', 'payment', 'progress', 'brief', 'files', 'invoice')]);
    }

    public function guestBrief(Request $request, Order $order, string $token)
    {
        $this->authorizeGuestOrder($order, $token);

        return $this->saveBrief($request, $order);
    }

    public function brief(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        return $this->saveBrief($request, $order);
    }

    public function paymentProof(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        return $this->savePaymentProof($request, $order);
    }

    public function guestPaymentProof(Request $request, Order $order, string $token)
    {
        $this->authorizeGuestOrder($order, $token);

        return $this->savePaymentProof($request, $order);
    }

    private function savePaymentProof(Request $request, Order $order)
    {
        abort_unless($order->payment_method === 'manual', 422);
        $data = $request->validate([
            'proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'note' => 'nullable|string|max:1000',
        ]);

        $path = $data['proof']->store('payment-proofs', 'public');
        $order->payment()->update([
            'proof_path' => $path,
            'status' => 'waiting_verification',
        ]);
        $order->update([
            'payment_status' => 'WAITING_VERIFICATION',
            'project_status' => 'Menunggu Konfirmasi',
            'admin_note' => $data['note'] ?? $order->admin_note,
        ]);
        $order->progress()->create([
            'status' => 'Menunggu Konfirmasi',
            'description' => 'Bukti pembayaran manual telah diunggah.',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi admin.');
    }

    private function saveBrief(Request $request, Order $order)
    {
        $data = $request->validate([
            'brief' => 'required|string|max:10000',
            'files.*' => 'nullable|file|mimes:pdf,zip,jpg,jpeg,png|max:10240',
        ]);
        $order->brief()->updateOrCreate(['order_id' => $order->id], ['brief' => $data['brief']]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('project-files', 'public');
                $order->files()->create([
                    'uploaded_by' => auth()->id(),
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'type' => $file->getClientMimeType(),
                ]);
            }
        }

        $order->update(['project_status' => 'Dalam Antrian']);

        return back()->with('success', 'Brief proyek berhasil dikirim.');
    }

    private function authorizeGuestOrder(Order $order, string $token): void
    {
        abort_unless(
            $order->user_id === null && $order->guest_token !== null && hash_equals($order->guest_token, $token),
            404
        );
    }
}
