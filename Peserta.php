<?php

declare(strict_types=1);

/**
 * Class Peserta (Model OOP sederhana tanpa database)
 * Merepresentasikan data satu peserta PKL CTI.
 */
class Peserta
{
    private string $nama;
    private string $sekolah;
    private string $jurusan;
    private string $email;
    private string $status;

    // Constructor untuk menginisialisasi properti saat objek dibuat
    public function __construct(
        string $nama,
        string $sekolah,
        string $jurusan,
        string $email,
        string $status = 'Aktif'
    ) {
        $this->nama = trim($nama);
        $this->sekolah = trim($sekolah);
        $this->jurusan = trim($jurusan);
        $this->email = trim($email);
        $this->status = trim($status);
    }

    // Getter methods (enkapsulasi: akses baca ke properti private)
    public function getNama(): string
    {
        return $this->nama;
    }

    public function getSekolah(): string
    {
        return $this->sekolah;
    }

    public function getJurusan(): string
    {
        return $this->jurusan;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    // Method validasi format email sederhana
    public function isEmailValid(): bool
    {
        return filter_var($this->email, FILTER_VALIDATE_EMAIL) !== false;
    }

    // Method untuk menampilkan ringkasan biodata peserta
    public function getBiodataLengkap(): string
    {
        return "Peserta: {$this->nama} | Email: {$this->email} | Asal: {$this->sekolah} ({$this->jurusan}) - Status: {$this->status}";
    }
}

