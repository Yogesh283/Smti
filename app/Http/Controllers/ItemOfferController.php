<?php

namespace App\Http\Controllers;

use App\Models\ItemOffer;
use App\Models\User;
use App\Services\WhatsAppReceiptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ItemOfferController extends Controller
{
    public function create()
    {
        $offers = collect();
        if (auth()->check()) {
            $offers = ItemOffer::query()
                ->where('user_id', auth()->id())
                ->latest()
                ->limit(10)
                ->get();
        }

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
            'donor_name' => ['nullable', 'string', 'max:120'],
            'donor_mobile' => ['nullable', 'string', 'max:15'],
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

        $user = $request->user();
        if (! $user) {
            $mobile = preg_replace('/\D+/', '', (string) ($data['donor_mobile'] ?? ''));
            $name = trim((string) ($data['donor_name'] ?? ''));
            if (strlen($mobile) < 10 || $name === '') {
                return back()->withErrors(['donor_mobile' => 'required'])->withInput();
            }
            $user = User::query()->where('mobile', $mobile)->first();
            if (! $user) {
                $user = User::create([
                    'name' => $name,
                    'mobile' => $mobile,
                    'email' => $mobile.'@guest.local',
                    'password' => Hash::make(Str::random(32)),
                ]);
            }
        }

        $offer = ItemOffer::create([
            'user_id' => $user->id,
            'items_text' => $combined,
            'purpose' => isset($data['purpose']) ? trim($data['purpose']) : null,
            'quantity_note' => isset($data['quantity_note']) ? trim($data['quantity_note']) : null,
            'status' => 'pending',
        ]);

        $whatsapp = app(WhatsAppReceiptService::class)->sendItemOfferReceipt($user, $offer);

        $redirect = $data['redirect_to'] ?? url('/donate#item-donate');
        if (! is_string($redirect) || ! str_starts_with($redirect, url('/'))) {
            $redirect = url('/donate#item-donate');
        }

        return redirect($redirect)
            ->with('item_offer_ok', true)
            ->with('whatsapp_status', $whatsapp['status'] ?? null)
            ->with('whatsapp_link', $whatsapp['wa_me'] ?? null);
    }
}
