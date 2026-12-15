<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\PointTransaction;
use App\Models\User;
use App\Services\LoyaltyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerLeadController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('cari', ''));
        $segment = $request->query('segmen', 'all');
        $tier = $request->query('tier', 'all');

        $customerQuery = User::where('role', 'pelanggan')->withCount('orders')->latest();
        if (in_array($segment, ['grosir_hajatan', 'wisatawan', 'retail_lokal'], true)) {
            $customerQuery->where('segment', $segment);
        }
        if (in_array($tier, ['silver', 'gold', 'platinum'], true)) {
            $customerQuery->where('level_member', $tier);
        }
        if ($search !== '') {
            $customerQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        $customers = $customerQuery->get();

        $leadQuery = Lead::with('convertedUser')->latest();
        if ($search !== '') {
            $leadQuery->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }
        $leads = $leadQuery->get();

        return view('admin.customers.index', compact(
            'customers',
            'leads',
            'search',
            'segment',
            'tier'
        ));
    }

    public function storeCustomer(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
            'phone' => preg_replace('/[\s\-()]/', '', (string) $request->input('phone', '')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,13}$/', 'unique:users,phone'],
            'segment' => ['required', 'in:retail_lokal,wisatawan,grosir_hajatan'],
            'address' => ['nullable', 'string', 'max:400'],
        ], [
            'email.unique' => 'Email atau Nomor WhatsApp sudah terdaftar di sistem.',
            'phone.unique' => 'Email atau Nomor WhatsApp sudah terdaftar di sistem.',
        ]);

        DB::transaction(function () use ($validated) {
            $expiry = now()->addMonths(LoyaltyService::POINTS_EXPIRY_MONTHS);
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make('password123'),
                'role' => 'pelanggan',
                'segment' => $validated['segment'],
                'level_member' => 'silver',
                'points' => LoyaltyService::REGISTRATION_BONUS_POINTS,
                'points_expired_at' => $expiry,
                'address' => $validated['address'] ?? null,
            ]);

            PointTransaction::create([
                'user_id' => $user->id,
                'type' => 'earn_register',
                'points' => LoyaltyService::REGISTRATION_BONUS_POINTS,
                'description' => 'Bonus registrasi member baru (ditambahkan oleh Admin)',
                'expires_at' => $expiry,
            ]);
        });

        return back()->with('success', "Pelanggan {$validated['name']} berhasil ditambahkan (+20 poin awal, sandi default: password123).");
    }

    public function updateCustomer(Request $request, User $customer): RedirectResponse
    {
        $request->merge([
            'phone' => preg_replace('/[\s\-()]/', '', (string) $request->input('phone', '')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'phone' => ['required', 'string', Rule::unique('users', 'phone')->ignore($customer->id)],
            'segment' => ['required', 'in:retail_lokal,wisatawan,grosir_hajatan'],
            'level_member' => ['required', 'in:silver,gold,platinum'],
            'address' => ['nullable', 'string', 'max:400'],
        ]);

        $customer->update($validated);

        return back()->with('success', "Data pelanggan {$customer->name} berhasil diperbarui.");
    }

    public function storeLead(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'company' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:25'],
            'city' => ['nullable', 'string', 'max:100'],
            'interest_notes' => ['nullable', 'string', 'max:500'],
        ]);

        Lead::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'] ?: null,
            'company' => $validated['company'] ?: null,
            'email' => $validated['email'] ?: null,
            'phone' => preg_replace('/[\s\-()]/', '', $validated['phone']),
            'city' => $validated['city'] ?: 'Magelang',
            'interest_notes' => $validated['interest_notes'] ?: 'Dicatat oleh Admin Bakpia Bulek',
            'status' => 'new',
        ]);

        return back()->with('success', "Lead {$validated['first_name']} berhasil ditambahkan.");
    }

    /**
     * Konversi Lead menjadi Pelanggan Member (+20 Poin Awal).
     */
    public function convertLead(Lead $lead): RedirectResponse
    {
        if ($lead->status === 'converted' && $lead->converted_user_id) {
            return back()->with('error', 'Lead ini sudah dikonversi menjadi pelanggan sebelumnya.');
        }

        $cleanPhone = preg_replace('/[\s\-()]/', '', $lead->phone);
        $email = $lead->email
            ? strtolower(trim($lead->email))
            : 'lead.'.strtolower(preg_replace('/[^a-z0-9]/i', '', $lead->first_name)).'.'.$lead->id.'@bakpiabulek.id';

        if (User::where('email', $email)->orWhere('phone', $cleanPhone)->exists()) {
            $existing = User::where('email', $email)->orWhere('phone', $cleanPhone)->first();
            $lead->update([
                'status' => 'converted',
                'converted_user_id' => $existing->id,
            ]);

            return back()->with('success', "Lead ditautkan ke akun pelanggan yang sudah terdaftar ({$existing->name}).");
        }

        $fullName = trim($lead->first_name.' '.($lead->last_name ?? ''));
        $segment = str_contains(strtolower((string) $lead->interest_notes), 'hajatan') || str_contains(strtolower((string) $lead->company), 'panitia')
            ? 'grosir_hajatan'
            : (strtolower((string) $lead->city) !== 'magelang' ? 'wisatawan' : 'retail_lokal');

        DB::transaction(function () use ($lead, $fullName, $email, $cleanPhone, $segment) {
            $expiry = now()->addMonths(LoyaltyService::POINTS_EXPIRY_MONTHS);
            $user = User::create([
                'name' => $fullName,
                'email' => $email,
                'phone' => $cleanPhone,
                'password' => Hash::make('password123'),
                'role' => 'pelanggan',
                'segment' => $segment,
                'level_member' => 'silver',
                'points' => LoyaltyService::REGISTRATION_BONUS_POINTS,
                'points_expired_at' => $expiry,
                'address' => $lead->city ?: 'Magelang',
            ]);

            PointTransaction::create([
                'user_id' => $user->id,
                'type' => 'earn_register',
                'points' => LoyaltyService::REGISTRATION_BONUS_POINTS,
                'description' => 'Bonus konversi Lead menjadi Member Baru (+20 Poin)',
                'expires_at' => $expiry,
            ]);

            $lead->update([
                'status' => 'converted',
                'converted_user_id' => $user->id,
            ]);
        });

        return back()->with('success', "Lead {$fullName} berhasil dikonversi menjadi Pelanggan Silver (+20 Poin, email: {$email}, sandi: password123).");
    }

    /**
     * Impor CSV Leads (format: First Name, Last Name, Company, Email, Mobile, City).
     */
    public function importLeadsCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['nullable', 'file', 'mimes:csv,txt', 'max:2048'],
            'csv_text' => ['nullable', 'string'],
        ]);

        $content = '';
        if ($request->hasFile('csv_file')) {
            $content = (string) file_get_contents($request->file('csv_file')->getRealPath());
        } else {
            $content = trim((string) $request->input('csv_text', ''));
        }

        if ($content === '') {
            return back()->with('error', 'Unggah file CSV atau tempel data CSV terlebih dahulu.');
        }

        $lines = preg_split('/\r\n|\r|\n/', $content);
        $imported = 0;
        $skipped = 0;

        $knownPhones = Lead::pluck('phone')->map(fn ($p) => preg_replace('/[\s\-()]/', '', (string) $p))->flip()->all();

        foreach ($lines as $idx => $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $cols = str_getcsv($line);
            if ($idx === 0 && (str_contains(strtolower($cols[0] ?? ''), 'first') || str_contains(strtolower($cols[0] ?? ''), 'nama'))) {
                continue;
            }

            if (count($cols) < 5) {
                $skipped++;
                continue;
            }

            // Format standar: First Name, Last Name, Company, Email, Mobile, City
            $firstName = trim((string) ($cols[0] ?? ''));
            $lastName = trim((string) ($cols[1] ?? ''));
            $company = trim((string) ($cols[2] ?? ''));
            $email = strtolower(trim((string) ($cols[3] ?? '')));
            $phone = preg_replace('/[\s\-()]/', '', (string) ($cols[4] ?? ''));
            $city = trim((string) ($cols[5] ?? 'Magelang')) ?: 'Magelang';

            if ($firstName === '' || $phone === '' || isset($knownPhones[$phone])) {
                $skipped++;
                continue;
            }

            Lead::create([
                'first_name' => $firstName,
                'last_name' => $lastName !== '' ? $lastName : null,
                'company' => $company !== '' ? $company : null,
                'email' => filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null,
                'phone' => $phone,
                'city' => $city,
                'interest_notes' => 'Diimpor dari CSV Leads oleh Admin',
                'status' => 'new',
            ]);

            $knownPhones[$phone] = true;
            $imported++;
        }

        return back()->with(
            $imported > 0 ? 'success' : 'error',
            "Impor CSV selesai: {$imported} lead baru berhasil ditambahkan, {$skipped} baris dilewati (duplikat/format tidak valid)."
        );
    }

    public function destroyLead(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return back()->with('success', 'Data lead berhasil dihapus.');
    }
}
