<?php

namespace Tests\Feature;

use App\Models\Meja;
use App\Models\Pegawai;
use Tests\TestCase;

class TeamModulesTest extends TestCase
{
    private const ADMIN_PASSWORD = 'admin-password-for-test';

    private const USER_PASSWORD = 'user-password-for-test';

    private const ADMIN_TOKEN = 'admin-token-only-used-in-automated-tests';

    private const USER_TOKEN = 'user-token-only-used-in-automated-tests';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'menu_demo.admin_password' => self::ADMIN_PASSWORD,
            'menu_demo.user_password' => self::USER_PASSWORD,
            'menu_demo.admin_token' => self::ADMIN_TOKEN,
            'menu_demo.user_token' => self::USER_TOKEN,
        ]);

        $this->artisan('migrate', ['--no-interaction' => true])->assertSuccessful();
        $this->seed();
    }

    public function test_guest_cannot_access_meja_or_pegawai_routes(): void
    {
        $this->get('/meja')->assertRedirect('/login');
        $this->get('/pegawai')->assertRedirect('/login');
    }

    public function test_visitor_can_read_meja_and_pegawai_but_receives_403_on_mutations(): void
    {
        $this->post('/login', ['email' => 'user@menu.test', 'password' => self::USER_PASSWORD])
            ->assertRedirect('/menu');

        $this->get('/meja')->assertOk()->assertSee('Master Meja')->assertDontSee('tombol-ubah-meja');
        $this->get('/meja/create')->assertForbidden();
        $this->post('/meja', $this->mejaData())->assertForbidden();

        $this->get('/pegawai')->assertOk()->assertSee('Staff')->assertDontSee('tombol-ubah-pegawai');
        $this->post('/pegawai', $this->pegawaiData())->assertForbidden();
    }

    public function test_admin_can_manage_meja_and_pegawai_crud(): void
    {
        $this->post('/login', ['email' => 'admin@menu.test', 'password' => self::ADMIN_PASSWORD])
            ->assertRedirect('/menu');

        $this->get('/meja/create')->assertOk();
        $this->post('/meja', $this->mejaData())->assertRedirect('/meja');
        $meja = Meja::where('nomor', 'M01')->firstOrFail();
        $this->get('/meja/'.$meja->id.'/edit')->assertOk()->assertSee('M01');
        $this->put('/meja/'.$meja->id, ['status' => 'Booked'] + $this->mejaData())->assertRedirect('/meja');
        $this->assertSame('Booked', $meja->fresh()->status);
        $this->delete('/meja/'.$meja->id)->assertRedirect('/meja');
        $this->assertModelMissing($meja);

        $this->post('/pegawai', $this->pegawaiData())->assertRedirect('/pegawai');
        $pegawai = Pegawai::where('nama_pegawai', 'Budi Santoso')->firstOrFail();
        $this->get('/pegawai/'.$pegawai->id.'/edit')->assertOk()->assertSee('Budi Santoso');
        $this->put('/pegawai/'.$pegawai->id, ['jabatan' => 'Kasir'] + $this->pegawaiData())->assertRedirect('/pegawai');
        $this->assertSame('Kasir', $pegawai->fresh()->jabatan);
        $this->delete('/pegawai/'.$pegawai->id)->assertRedirect('/pegawai');
        $this->assertModelMissing($pegawai);
    }

    public function test_api_exposes_meja_and_pegawai_endpoints_with_role_protection(): void
    {
        $this->getJson('/api/v1/meja')->assertUnauthorized();
        $this->getJson('/api/v1/pegawai')->assertUnauthorized();

        $this->withToken(self::USER_TOKEN)->getJson('/api/v1/meja')->assertOk();
        $this->withToken(self::USER_TOKEN)->getJson('/api/v1/pegawai')->assertOk();
        $this->postJson('/api/v1/meja', $this->mejaData())->assertForbidden();
        $this->postJson('/api/v1/pegawai', $this->pegawaiData())->assertForbidden();

        $mejaRes = $this->withToken(self::ADMIN_TOKEN)->postJson('/api/v1/meja', $this->mejaData())
            ->assertCreated()->assertJsonPath('data.nomor', 'M01');
        $mejaId = $mejaRes->json('data.id');
        $this->getJson('/api/v1/meja/'.$mejaId)->assertOk()->assertJsonPath('data.zonasi', 'VIP');
        $this->patchJson('/api/v1/meja/'.$mejaId, ['status' => 'Occupied'])->assertOk()->assertJsonPath('data.status', 'Occupied');
        $this->deleteJson('/api/v1/meja/'.$mejaId)->assertNoContent();

        $pegawaiRes = $this->withToken(self::ADMIN_TOKEN)->postJson('/api/v1/pegawai', $this->pegawaiData())
            ->assertCreated()->assertJsonPath('data.nama_pegawai', 'Budi Santoso');
        $pegawaiId = $pegawaiRes->json('data.id');
        $this->getJson('/api/v1/pegawai/'.$pegawaiId)->assertOk()->assertJsonPath('data.jabatan', 'Chef');
        $this->patchJson('/api/v1/pegawai/'.$pegawaiId, ['status' => 'Tidak Aktif'])->assertOk()->assertJsonPath('data.status', 'Tidak Aktif');
        $this->deleteJson('/api/v1/pegawai/'.$pegawaiId)->assertNoContent();
    }

    /** @return array{nomor: string, kapasitas: int, zonasi: string, status: string} */
    private function mejaData(): array
    {
        return ['nomor' => 'M01', 'kapasitas' => 4, 'zonasi' => 'VIP', 'status' => 'Available'];
    }

    /** @return array{nama_pegawai: string, nomor_kontak: string, jabatan: string, status: string} */
    private function pegawaiData(): array
    {
        return ['nama_pegawai' => 'Budi Santoso', 'nomor_kontak' => '081234567890', 'jabatan' => 'Chef', 'status' => 'Aktif'];
    }
}
