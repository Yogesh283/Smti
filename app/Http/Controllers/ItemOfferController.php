<?php

namespace App\Http\Controllers;

use App\Models\ItemOffer;
use App\Services\WhatsAppReceiptService;
use Illuminate\Http\Request;

class ItemOfferController extends Controller
{
    public function create()
    {
        $offers = ItemOffer::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->limit(10)
            ->get();

        return view('website.item-offer', [
            'offers' => $offers,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items_text' => ['required', 'string', 'min:3', 'max:2000'],
            'purpose' => ['nullable', 'string', 'max:120'],
            'quantity_note' => ['nullable', 'string', 'max:255'],
        ], [
            'items_text.required' => 'items_required',
            'items_text.min' => 'items_required',
            'items_text.max' => 'items_long',
        ]);

        $offer = ItemOffer::create([
            'user_id' => $request->user()->id,
            'items_text' => trim($data['items_text']),
            'purpose' => isset($data['purpose']) ? trim($data['purpose']) : null,
            'quantity_note' => isset($data['quantity_note']) ? trim($data['quantity_note']) : null,
            'status' => 'pending',
        ]);

        $whatsapp = app(WhatsAppReceiptService::class)->sendItemOfferReceipt($request->user(), $offer);

        return redirect('/item-offer')
            ->with('item_offer_ok', true)
            ->with('whatsapp_status', $whatsapp['status'] ?? null)
            ->with('whatsapp_link', $whatsapp['wa_me'] ?? null);
    }
}
