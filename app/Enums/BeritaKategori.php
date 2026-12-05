<?php

namespace App\Enums;

enum BeritaKategori: string
{
    case KerjaSama = 'Kerja sama';
    case Prakerin = 'Prakerin';
    case Rekrutmen = 'Rekrutmen';
    case KelasIndustri = 'Kelas industri';
    case Lainnya = 'Lainnya';

    /**
     * Label human-readable untuk ditampilkan di UI.
     */
    public function label(): string
    {
        return $this->value;
    }

    /**
     * Ikon FontAwesome yang sesuai kategori.
     */
    public function ikon(): string
    {
        return match ($this) {
            self::KerjaSama => 'fa-handshake',
            self::Prakerin => 'fa-person-walking-luggage',
            self::Rekrutmen => 'fa-user-tie',
            self::KelasIndustri => 'fa-microchip',
            self::Lainnya => 'fa-newspaper',
        };
    }
}
