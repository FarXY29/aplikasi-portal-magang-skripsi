<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class QrScannerTest extends TestCase
{
    public function test_public_scanner_exposes_mobile_camera_flow(): void
    {
        $response = $this->get(route('qr.scanner'));

        $response->assertOk()
            ->assertSee('id="btn-start-scan"', false)
            ->assertSee('x-data="qrScannerManager()"', false)
            ->assertSee('id="qr-scanner-config"', false)
            ->assertSee('HTTPS', false);

        $scannerModule = file_get_contents(resource_path('js/public/qr-scanner.js'));
        $this->assertIsString($scannerModule);
        $this->assertStringContainsString("facingMode: 'environment'", $scannerModule);
        $this->assertStringContainsString('window.Html5Qrcode', $scannerModule);
    }

    public function test_https_forwarded_host_and_app_public_url_is_used_for_public_links(): void
    {
        $this->withServerVariables([
            'HTTP_X_FORWARDED_HOST' => 'portal-ujicoba.ngrok-free.app',
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])->get(route('qr.scanner'));
        config(['app.public_url' => 'https://portal-ujicoba.ngrok-free.app']);
        (new AppServiceProvider($this->app))->boot();

        $this->assertSame(
            'https://portal-ujicoba.ngrok-free.app/verify-certificate/demo-token',
            URL::route('certificate.verify', 'demo-token')
        );
    }
}
