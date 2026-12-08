<?php

namespace Tests\Feature;

use App\Models\Instansi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class KioskPresensiTest extends TestCase
{
    use RefreshDatabase;

    private Instansi $instansi;

    private User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->instansi = Instansi::create([
            'nama_dinas' => 'Dinas Komunikasi dan Informatika',
            'kode_unit_kerja' => 'DISKOMINFO-01',
            'alamat' => 'Jl. Pemuda No. 1',
            'qr_absensi_enabled' => true,
            'kiosk_token' => 'test-kiosk-token-secret-12345678',
        ]);

        $this->adminUser = User::create([
            'name' => 'Admin Dinas',
            'email' => 'admin.dinas@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin_instansi',
            'instansi_id' => $this->instansi->id,
        ]);
    }

    public function test_public_kiosk_page_accessible_with_valid_token(): void
    {
        $response = $this->get(route('kiosk.presensi.public', $this->instansi->kiosk_token));

        $response->assertStatus(200);
        $response->assertSee('Dinas Komunikasi dan Informatika');
        $response->assertSee('Dynamic QR Presensi Kantor');
    }

    public function test_public_kiosk_page_returns_404_with_invalid_token(): void
    {
        $response = $this->get('/kiosk/presensi/invalid-fake-token');

        $response->assertStatus(404);
    }

    public function test_auth_kiosk_page_accessible_by_admin_instansi(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('dinas.kiosk.presensi'));

        $response->assertStatus(200);
        $response->assertSee('Dinas Komunikasi dan Informatika');
    }

    public function test_fetch_live_qr_returns_json_payload(): void
    {
        $response = $this->getJson(URL::temporarySignedRoute(
            'kiosk.live_qr',
            now()->addHour(),
            ['kiosk_token' => $this->instansi->kiosk_token]
        ));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'svg',
            'remaining_seconds',
            'interval',
            'expires_at',
            'server_time',
        ]);
        $this->assertTrue($response->json('success'));
        $this->assertStringContainsString('<svg', $response->json('svg'));
    }

    public function test_public_live_qr_rejects_unsigned_request(): void
    {
        $this->getJson(route('kiosk.live_qr', ['kiosk_token' => $this->instansi->kiosk_token]))
            ->assertStatus(403);
    }

    public function test_public_kiosk_page_does_not_mint_token_on_every_request(): void
    {
        $before = $this->instansi->updated_at;

        $this->travel(1)->minutes();
        $this->get(route('kiosk.presensi.public', $this->instansi->kiosk_token))->assertOk();

        $this->assertEquals($before->toDateTimeString(), $this->instansi->fresh()->updated_at->toDateTimeString());
    }

    public function test_kiosk_renders_consistent_wita_schedule_and_extracted_assets(): void
    {
        $response = $this->get(route('kiosk.presensi.public', $this->instansi->kiosk_token));

        $response->assertOk();
        $response->assertSee('07:30 WITA');
        $response->assertSee('16:00 WITA');
        $response->assertDontSee('WIB');
        $response->assertSee('data-kiosk-root', false);
        $response->assertSee('data-timezone="Asia/Makassar"', false);
        $response->assertSee('id="qr-offline-banner"', false);
        $response->assertDontSee('onclick="toggleFullScreen()"', false);
        $response->assertDontSee('<style>', false);
    }

    public function test_kiosk_dashboard_link_visibility_matches_authentication_role(): void
    {
        $dashboardUrl = route('dinas.dashboard');

        $this->get(route('kiosk.presensi.public', $this->instansi->kiosk_token))
            ->assertOk()
            ->assertDontSee($dashboardUrl, false);

        $this->actingAs($this->adminUser)
            ->get(route('dinas.kiosk.presensi'))
            ->assertOk()
            ->assertSee($dashboardUrl, false);
    }

    public function test_kiosk_controller_passes_structured_view_data(): void
    {
        $response = $this->get(route('kiosk.presensi.public', $this->instansi->kiosk_token));

        $response->assertOk();
        $response->assertViewHas('kiosk', function (array $kiosk): bool {
            return $kiosk['timezone'] === 'Asia/Makassar'
                && $kiosk['timezone_label'] === 'WITA'
                && $kiosk['interval'] === 30
                && $kiosk['radius_absen'] === 50
                && $kiosk['can_access_dashboard'] === false
                && count($kiosk['instructions']) === 3;
        });
    }
}
