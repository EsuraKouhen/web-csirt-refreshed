<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Menampilkan formulir pengaturan kontak (WhatsApp, Telegram, Email) dan dokumen RFC2350 / PGP Public Key.
     */
    public function edit()
    {
        $settings = [
            'whatsapp_number' => SiteSetting::getValue('whatsapp_number', '000000000000'),
            'telegram_number' => SiteSetting::getValue('telegram_number', '000000000000'),
            'contact_email' => SiteSetting::getValue('contact_email', 'csirt@bekasikab.go.id'),
            'rfc2350_file' => SiteSetting::getValue('rfc2350_file'),
            'pgp_key_file' => SiteSetting::getValue('pgp_key_file'),
        ];

        return view('admin.settings.edit', compact('settings'));
    }

    /**
     * Memvalidasi dan menyimpan pembaruan kontak serta unggahan file RFC2350 dan PGP Public Key.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'telegram_number' => ['nullable', 'string', 'max:50'],
            'contact_email' => ['nullable', 'email', 'max:120'],
            'rfc2350_file' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'pgp_key_file' => ['nullable', 'file', 'mimes:txt,asc,pgp', 'max:1024'],
        ]);

        SiteSetting::setValue('whatsapp_number', $validated['whatsapp_number'] ?? null);
        SiteSetting::setValue('telegram_number', $validated['telegram_number'] ?? null);
        SiteSetting::setValue('contact_email', $validated['contact_email'] ?? null);

        $this->storeDocumentSetting($request, 'rfc2350_file');
        $this->storeDocumentSetting($request, 'pgp_key_file');

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan kontak & dokumen berhasil diperbarui.');
    }

    /**
     * Memperbarui email dan/atau kata sandi akun administrator yang sedang masuk.
     */
    public function updateAccount(Request $request)
    {
        $admin = $request->user();
        $validated = $request->validate([
            'admin_email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($admin->id)],
            'current_password' => ['required', 'current_password'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $newEmail = mb_strtolower(trim($validated['admin_email']));
        $newPassword = $validated['new_password'] ?? null;

        if ($newEmail === $admin->email && blank($newPassword)) {
            return back()
                ->withErrors(['admin_email' => 'Masukkan email baru atau kata sandi baru untuk diperbarui.'])
                ->withInput($request->only('admin_email'));
        }

        $admin->email = $newEmail;
        if (filled($newPassword)) {
            // Cast hashed pada model User mengenkripsi kata sandi sebelum disimpan.
            $admin->password = $newPassword;
        }
        $admin->save();

        return redirect()->route('admin.settings.edit')->with('success', 'Email dan kata sandi admin berhasil diperbarui.');
    }

    /**
     * Menyimpan file dokumen baru ke disk public dan menghapus file lama jika ada.
     */
    private function storeDocumentSetting(Request $request, string $key): void
    {
        if (! $request->hasFile($key)) {
            return;
        }

        $oldPath = SiteSetting::getValue($key);
        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        $newPath = $request->file($key)->store('dokumen', 'public');
        SiteSetting::setValue($key, $newPath);
    }
}
