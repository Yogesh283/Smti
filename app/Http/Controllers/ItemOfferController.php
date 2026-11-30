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
            'items' => ['nullable', 'array'],
            'items.*' => ['string', 'max:80'],
            'items_text' => ['nullable', 'string', 'max:2000'],
            'purpose' => ['nullable', 'string', 'max:120'],
            'quantity_note' => ['nullable', 'string', 'max:255'],
            'redirect_to' => ['nullable', 'string', 'max:255'],
        ]);

        $picked = collect($data['items'] ?? [])
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->unique()
            ->values();

        $extra = trim((string) ($data['items_text'] ?? ''));
        $combined = trim(implode(', ', $picked->all()).($extra !== '' ? ($picked->isNotEmpty() ? "\n".$extra : $extra) : ''));

        if (mb_strlen($combined) < 2) {
            return back()
                ->withErrors(['items_text' => 'items_required'])
                ->withInput();
        }

        if (mb_strlen($combined) > 2000) {
            return back()
                ->withErrors(['items_text' => 'items_long'])
                ->withInput();
        }

        $offer = ItemOffer::create([
            'user_id' => $request->user()->id,
            'items_text' => $combined,
            'purpose' => isset($data['purpose']) ? trim($data['purpose']) : null,
            'quantity_note' => isset($data['quantity_note']) ? trim($data['quantity_note']) : null,
            'status' => 'pending',
        ]);

        $whatsapp = app(WhatsAppReceiptService::class)->sendItemOfferReceipt($request->user(), $offer);

        $redirect = $data['redirect_to'] ?? '/item-offer';
        if (! is_string($redirect) || ! str_starts_with($redirect, url('/'))) {
            $redirect = url('/item-offer');
        }

        return redirect($redirect)
            ->with('item_offer_ok', true)
            ->with('whatsapp_status', $whatsapp['status'] ?? null)
            ->with('whatsapp_link', $whatsapp['wa_me'] ?? null);
    }
}
