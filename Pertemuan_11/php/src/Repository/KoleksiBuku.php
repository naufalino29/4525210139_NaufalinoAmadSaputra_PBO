<?php
declare(strict_types=1);

namespace Perpustakaan\Repository;

use Countable;
use Perpustakaan\Model\Buku;

final class KoleksiBuku implements Countable
{
    /** @var array<string, Buku> */
    private array $data = [];

    /**
     * @param Buku[] $dataAwal
     */
    public function __construct(array $dataAwal = [])
    {
        foreach ($dataAwal as $buku) {
            $this->simpan($buku);
        }
    }

    public function simpan(Buku $buku): void
    {
        $this->data[$buku->getNomorInduk()] = $buku;
    }

    public function cariByIsbn(string $isbn): ?Buku
    {
        return $this->data[$isbn] ?? null;
    }

    /**
     * @return Buku[]
     */
    public function semua(): array
    {
        return array_values($this->data);
    }

    public function hapus(string $isbn): bool
    {
        if (!isset($this->data[$isbn])) {
            return false;
        }
        unset($this->data[$isbn]);
        return true;
    }

    public function count(): int
    {
        return count($this->data);
    }

    /**
     * @param callable(Buku): bool $predikat
     */
    public function filter(callable $predikat): self
    {
        $hasil = array_filter($this->data, $predikat);
        return new self(array_values($hasil));
    }

    /**
     * @template T
     * @param callable(Buku): T $mapper
     * @return T[]
     */
    public function map(callable $mapper): array
    {
        return array_values(array_map($mapper, $this->data));
    }

    /**
     * @param callable(Buku): (string|int) $pengambilKunci
     * @return array<string|int, Buku[]>
     */
    public function kelompokkan(callable $pengambilKunci): array
    {
        $hasil = [];
        foreach ($this->data as $buku) {
            $kunci = $pengambilKunci($buku);
            $hasil[$kunci][] = $buku;
        }
        return $hasil;
    }

    /**
     * @param callable(Buku): (int|float) $pengambilNilai
     */
    public function jumlahkan(callable $pengambilNilai): float
    {
        $total = 0.0;
        foreach ($this->data as $buku) {
            $total += (float) $pengambilNilai($buku);
        }
        return $total;
    }
}