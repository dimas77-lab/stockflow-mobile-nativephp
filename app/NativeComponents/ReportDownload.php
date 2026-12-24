<?php

namespace App\NativeComponents;

use Native\Mobile\AsyncTask;
use Native\Mobile\Facades\Share;
use Throwable;

class ReportDownload extends StockflowScreen
{
    public string $fileName = '';

    public bool $loading = true;

    public function navTitle(): string
    {
        return 'Unduh Export';
    }

    public function mount(): void
    {
        parent::mount();

        if (! $this->requireAuth()) {
            return;
        }

        $api = $this->api();
        $exportLog = (string) $this->param('exportLog');
        $url = $api->downloadUrl('/reports/orders/export/'.$exportLog.'/download');
        $token = $api->token();
        $filename = 'order-export-'.$exportLog.'.xlsx';
        $directory = storage_path('app/stockflow-exports');

        // File downloads can be large: run the HTTP fetch + write on a
        // background PHP thread so the UI paints the spinner immediately.
        AsyncTask::dispatch(static function () use ($url, $token, $filename, $directory) {
            $request = \Illuminate\Support\Facades\Http::acceptJson()->timeout(60);

            if ($token) {
                $request = $request->withToken($token);
            }

            $response = $request->get($url);

            if (! $response->successful()) {
                return [
                    'ok' => false,
                    'status' => $response->status(),
                    'message' => $response->json('message') ?: 'Export belum siap atau file tidak ditemukan.',
                ];
            }

            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($filename)) ?: 'export.xlsx';
            $path = $directory.DIRECTORY_SEPARATOR.$safeName;
            file_put_contents($path, $response->body());

            return ['ok' => true, 'path' => $path, 'file_name' => $safeName];
        })->finished(function (array $result) {
            $this->loading = false;

            if (empty($result['ok'])) {
                $this->error = (string) ($result['message'] ?? 'Gagal mengunduh file export.');

                return;
            }

            $this->fileName = (string) ($result['file_name'] ?? 'export.xlsx');
            $this->notice = 'File siap dibagikan atau disimpan.';

            if (! empty($result['path'])) {
                Share::file('Export Order', $this->fileName, (string) $result['path']);
            }
        })->failed(function (Throwable $e) {
            $this->loading = false;
            $this->error = 'Gagal mengunduh file: '.$e->getMessage();
        });
    }
}
