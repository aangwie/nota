<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;
use Symfony\Component\Process\Process;
use Throwable;

class AppSettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan aplikasi.
     */
    public function index(): View
    {
        return view('settings.app', [
            'repositoryUrl' => $this->repositoryUrl(),
            'githubTokenSaved' => filled($this->githubToken()),
        ]);
    }

    /**
     * Simpan token GitHub dan tarik update terbaru dari repositori.
     */
    public function updateFromGithub(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'github_token' => ['nullable', 'string', 'max:255', 'regex:/^github_pat_[A-Za-z0-9_]+$/'],
        ], [
            'github_token.regex' => 'Format token GitHub tidak valid. Gunakan format github_pat_xxxxxxxxxxxxxxxxxxx.',
        ]);

        $inputToken = filled($data['github_token'] ?? null) ? trim($data['github_token']) : null;
        $token = $inputToken ?? $this->githubToken();

        if ($inputToken) {
            Setting::put('github_token', Crypt::encryptString($inputToken));
        }

        $repositoryUrl = $this->repositoryUrl();

        if (! $repositoryUrl) {
            return $this->terminalResponse(
                'git pull',
                'Repositori GitHub tidak terdeteksi pada proyek ini.',
                1,
                null,
                'Update dari GitHub gagal.',
            );
        }

        $branch = $this->currentBranch();
        $authenticatedUrl = $this->authenticatedUrl($repositoryUrl, $token);
        $displayCommand = "git pull --ff-only origin {$branch}";

        try {
            $process = new Process(['git', 'pull', '--ff-only', $authenticatedUrl, $branch], base_path(), [
                'GIT_TERMINAL_PROMPT' => '0',
                'GIT_MERGE_AUTOEDIT' => 'no',
            ]);
            $process->setTimeout(120);
            $process->run();

            $output = trim($process->getOutput()."\n".$process->getErrorOutput());
            $exitCode = $process->getExitCode() ?? 1;
        } catch (Throwable $exception) {
            $output = $exception->getMessage();
            $exitCode = 1;
        }

        if ($token) {
            $output = str_replace($token, '***', $output);
        }

        return $this->terminalResponse(
            $displayCommand,
            $output,
            $exitCode,
            'Update dari GitHub berhasil.',
            'Update dari GitHub gagal.',
        );
    }

    /**
     * Jalankan migrasi database.
     */
    public function migrate(): RedirectResponse
    {
        return $this->runArtisan(
            'migrate',
            ['--force' => true],
            'php artisan migrate --force',
            'Migrasi database berhasil dijalankan.',
            'Migrasi database gagal.',
        );
    }

    /**
     * Bersihkan seluruh cache aplikasi.
     */
    public function clearCache(): RedirectResponse
    {
        return $this->runArtisan(
            'optimize:clear',
            [],
            'php artisan optimize:clear',
            'Cache aplikasi berhasil dibersihkan.',
            'Gagal membersihkan cache aplikasi.',
        );
    }

    /**
     * Buat symlink storage.
     */
    public function storageLink(): RedirectResponse
    {
        return $this->runArtisan(
            'storage:link',
            ['--force' => true],
            'php artisan storage:link --force',
            'Symlink storage berhasil dibuat.',
            'Gagal membuat symlink storage.',
        );
    }

    /**
     * Jalankan perintah Artisan dan kembalikan log terminal.
     *
     * @param  array<string, mixed>  $parameters
     */
    private function runArtisan(string $command, array $parameters, string $displayCommand, string $successMessage, string $errorMessage): RedirectResponse
    {
        try {
            $exitCode = Artisan::call($command, $parameters);
            $output = Artisan::output();
        } catch (Throwable $exception) {
            $exitCode = 1;
            $output = $exception->getMessage();
        }

        return $this->terminalResponse($displayCommand, $output, $exitCode, $successMessage, $errorMessage);
    }

    /**
     * Simpan log terminal pada session dan kembali ke halaman pengaturan.
     */
    private function terminalResponse(string $command, string $output, int $exitCode, ?string $successMessage, ?string $errorMessage): RedirectResponse
    {
        $output = trim($output);

        return back()->with([
            'terminal_command' => $command,
            'terminal_output' => $output !== '' ? $output : '(tidak ada output)',
            'terminal_exit_code' => $exitCode,
            'success' => $exitCode === 0 ? $successMessage : null,
            'error' => $exitCode !== 0 ? $errorMessage : null,
        ]);
    }

    /**
     * Ambil URL repositori dari git remote.
     */
    private function repositoryUrl(): ?string
    {
        try {
            $process = new Process(['git', 'config', '--get', 'remote.origin.url'], base_path());
            $process->run();

            $url = trim($process->getOutput());

            return $process->isSuccessful() && $url !== '' ? $url : null;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Ambil nama branch aktif.
     */
    private function currentBranch(): string
    {
        try {
            $process = new Process(['git', 'rev-parse', '--abbrev-ref', 'HEAD'], base_path());
            $process->run();

            $branch = trim($process->getOutput());

            return $process->isSuccessful() && $branch !== '' ? $branch : 'main';
        } catch (Throwable) {
            return 'main';
        }
    }

    /**
     * Ambil token GitHub tersimpan.
     */
    private function githubToken(): ?string
    {
        $stored = Setting::get('github_token');

        if (! $stored) {
            return null;
        }

        try {
            return Crypt::decryptString($stored);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Sisipkan token ke URL repositori GitHub.
     */
    private function authenticatedUrl(string $repositoryUrl, ?string $token): string
    {
        if (! $token) {
            return $repositoryUrl;
        }

        if (preg_match('#^git@github\.com:(.+)$#', $repositoryUrl, $matches)) {
            return 'https://x-access-token:'.rawurlencode($token).'@github.com/'.$matches[1];
        }

        $parts = parse_url($repositoryUrl);

        if (($parts['scheme'] ?? null) !== 'https' || ($parts['host'] ?? null) !== 'github.com') {
            return $repositoryUrl;
        }

        return 'https://x-access-token:'.rawurlencode($token).'@github.com'.($parts['path'] ?? '');
    }
}
