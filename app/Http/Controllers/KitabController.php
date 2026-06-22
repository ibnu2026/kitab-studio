<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Services\WordReader;
use App\Services\ArabicTokenizer;
use App\Services\WordGenerator;
use App\Models\Kitab;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class KitabController extends Controller
{
    public function index(): View
    {
        /** @noinspection PhpUndefinedMethodInspection */
        $kitabs = Kitab::orderBy('created_at', 'desc')->get();

        return view('index', compact('kitabs'));
    }

    public function upload(
        Request $request,
        WordReader $reader,
        ArabicTokenizer $tokenizer,
        WordGenerator $generator
    ): RedirectResponse {
        try {
            // DEBUG: See what Laravel receives from form
            Log::info('DEBUG - Request all:', ['data' => json_encode($request->all())]);
            Log::info('DEBUG - Request files:', ['has_files' => $request->hasFile('file')]);
            Log::info('DEBUG - Has file input:', ['value' => $request->hasFile('file') ? 'YES' : 'NO']);
            Log::info('DEBUG - Content-Type:', ['type' => $request->header('Content-Type')]);
            
            // Validate input
            $validated = $request->validate([
                'file' => 'required|file|mimes:docx',
                'paper_size' => 'required|in:A4,F4,A5',
            ]);

            // Get the file
            $uploadedFile = $request->file('file');
            
            if (!$uploadedFile || !$uploadedFile->isValid()) {
                Log::error('File upload failed: File not valid');
                return back()->with('error', 'File tidak valid. Pastikan Anda mengupload file DOCX yang benar.');
            }

            // Get file info
            $originalName = $uploadedFile->getClientOriginalName();
            $baseName = pathinfo($originalName, PATHINFO_FILENAME);
            
            Log::info("Upload started: {$originalName}");

            // Store file to local disk
            $storedPath = $uploadedFile->store('uploads', 'local');
            Log::info("File stored at: {$storedPath}");
            
            if (!$storedPath) {
                Log::error('File storage failed');
                return back()->with('error', 'Gagal menyimpan file');
            }

            // Get full file path
            $fullPath = Storage::disk('local')->path($storedPath);
            Log::info("Full path: {$fullPath}");

            if (!file_exists($fullPath)) {
                Log::error("File not found at: {$fullPath}");
                return back()->with('error', 'File tidak ditemukan setelah upload');
            }

            // Read file content
            $text = $reader->read($fullPath);
            if (empty($text)) {
                Log::error('File content is empty');
                Storage::disk('local')->delete($storedPath);
                return back()->with('error', 'File DOCX kosong atau tidak dapat dibaca');
            }

            Log::info("File content read successfully, length: " . strlen($text));

            // Tokenize words
            $words = $tokenizer->split($text);
            if (empty($words)) {
                Log::error('Tokenization failed');
                Storage::disk('local')->delete($storedPath);
                return back()->with('error', 'Gagal memproses kata dari file');
            }

            Log::info("Tokenization successful, word count: " . count($words));

            // Ensure output directory exists
            $outputDir = storage_path('app/output');
            if (!file_exists($outputDir)) {
                mkdir($outputDir, 0755, true);
            }

            // Get parameters
            $paperSize = $request->input('paper_size');
            $tafsir = $request->boolean('tafsir');

            Log::info("Generating files: paperSize={$paperSize}, tafsir={$tafsir}");

            // Generate output files
            $files = $generator->generate(
                $words,
                $outputDir,
                $baseName,
                $paperSize,
                $tafsir
            );

            if (empty($files)) {
                Log::error('File generation failed');
                Storage::disk('local')->delete($storedPath);
                return back()->with('error', 'Gagal menghasilkan file output');
            }

            Log::info("Files generated: " . json_encode($files));

            // Save to database
            $kitab = Kitab::create([
                'nama_kitab' => $baseName,
                'file_asli' => $originalName,
                'file_hasil' => $files,
            ]);

            Log::info("Database record created: {$kitab->id}");

            // Delete uploaded file
            Storage::disk('local')->delete($storedPath);

            return redirect()->route('riwayat')->with('success', 'Konversi kitab berhasil! File dapat diunduh di riwayat.');
                
        } catch (\Exception $e) {
            Log::error('Upload error: ' . $e->getMessage() . ' ' . $e->getFile() . ':' . $e->getLine());
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function destroy(Kitab $kitab): RedirectResponse
    {
        $files = $kitab->file_hasil;

        if (!is_array($files)) {
            $files = [$files];
        }

        foreach ($files as $file) {
            $path = storage_path('app/output/' . $file);

            if (file_exists($path)) {
                unlink($path);
            }
        }

        $kitab->delete();

        return redirect()->route('riwayat')->with('success', 'Data kitab berhasil dihapus.');
    }

    public function riwayat(): View
    {
        /** @noinspection PhpUndefinedMethodInspection */
        $kitabs = Kitab::orderBy('created_at', 'desc')->paginate(10);

        return view('riwayat', compact('kitabs'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Validate input
        $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $path = $request->file('photo')->store('photos', 'public');
            $user->photo = $path;
            $user->save();
            
            return back()->with('success', 'Foto profil berhasil diperbarui');
        }

        // Update user data
        $user->name = $request->input('name') ?? $user->name;
        $user->email = $request->input('email') ?? $user->email;

        // Update password if provided
        if ($request->filled('new_password')) {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|min:6|confirmed',
            ]);

            if (!Hash::check($request->input('current_password'), $user->password)) {
                return back()->with('error', 'Password saat ini salah');
            }

            $user->password = Hash::make($request->input('new_password'));
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui');
    }
}
