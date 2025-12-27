<?php
namespace App\Models;
use Illuminate\Support\Arr;

class Home
{
    public static function all()
    {
        return [
            [
                'id' => 1,
                'Nama' => 'Sr Basuki mahemun',
                'Alamat' => 'kota malang',
                'NIM' => '2023101001'
            ],
            [
                'id' => 2,
                'Nama' => 'Stephen Ismail',
                'Alamat' => 'kota Bandung',
                'NIM' => '2023101002'
            ]
        ];
    }

    public static function find($id): array
    {
        $home = Arr::first(static::all(), fn($home) => $home["id"] === $id);
        if (!$home) {
            abort(404);
        }
        return $home;
    }
}