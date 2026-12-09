<?php

use App\Models\Alternatif;
use App\Models\HasilPerhitungan;
use App\Models\Kriteria;
use App\Models\User;

test('user can register, login with username or email, and logout', function () {
    $this->post('/register', [
        'name' => 'Budi Santoso',
        'username' => 'budisantoso',
        'email' => 'budi@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/dashboard');

    $this->assertAuthenticated();

    $this->post('/logout')->assertRedirect('/');
    $this->assertGuest();

    $this->post('/login', [
        'login' => 'budisantoso',
        'password' => 'password123',
    ])->assertRedirect('/dashboard');

    $this->assertAuthenticated();
});

test('multi-user isolation prevents accessing another users data', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $altB = Alternatif::create([
        'user_id' => $userB->id,
        'kode_alternatif' => 'B1',
        'nama_alternatif' => 'Rahasia B',
    ]);

    $kritB = Kriteria::create([
        'user_id' => $userB->id,
        'kode_kriteria' => 'C1',
        'nama_kriteria' => 'Kriteria B',
        'bobot' => 50,
        'atribut' => 'benefit',
    ]);

    $this->actingAs($userA);

    $this->put("/alternatif/{$altB->id}", [
        'kode_alternatif' => 'B1',
        'nama_alternatif' => 'Hack',
    ])->assertForbidden();

    $this->delete("/kriteria/{$kritB->id}")->assertForbidden();
});

test('authenticated user can run full saw flow and export pdf and excel', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->post('/alternatif', ['kode_alternatif' => 'A1', 'nama_alternatif' => 'Alpha'])->assertRedirect();
    $this->post('/alternatif', ['kode_alternatif' => 'A2', 'nama_alternatif' => 'Beta'])->assertRedirect();

    $this->post('/kriteria', ['kode_kriteria' => 'C1', 'nama_kriteria' => 'Harga', 'bobot' => 40, 'atribut' => 'cost'])->assertRedirect();
    $this->post('/kriteria', ['kode_kriteria' => 'C2', 'nama_kriteria' => 'Kualitas', 'bobot' => 60, 'atribut' => 'benefit'])->assertRedirect();

    $a1 = Alternatif::where('user_id', $user->id)->where('kode_alternatif', 'A1')->firstOrFail();
    $a2 = Alternatif::where('user_id', $user->id)->where('kode_alternatif', 'A2')->firstOrFail();
    $c1 = Kriteria::where('user_id', $user->id)->where('kode_kriteria', 'C1')->firstOrFail();
    $c2 = Kriteria::where('user_id', $user->id)->where('kode_kriteria', 'C2')->firstOrFail();

    $this->post('/penilaian', [
        'alternatif_id' => $a1->id,
        'nilai' => [$c1->id => 100, $c2->id => 80],
    ])->assertRedirect();

    $this->post('/penilaian', [
        'alternatif_id' => $a2->id,
        'nilai' => [$c1->id => 80, $c2->id => 90],
    ])->assertRedirect();

    $this->post('/perhitungan')->assertRedirect();

    $hasil = HasilPerhitungan::where('user_id', $user->id)->firstOrFail();
    expect($hasil->details()->count())->toBe(2)
        ->and($hasil->details()->first()->kode_alternatif)->toBe('A2');

    $this->get("/laporan/{$hasil->id}/pdf")->assertOk();
    $this->get("/laporan/{$hasil->id}/excel")->assertOk();
});
