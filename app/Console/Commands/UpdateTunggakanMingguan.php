<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class UpdateTunggakanCommand extends Command
{
    protected $signature = 'tunggakan:update';
    protected $description = 'Menambah tunggakan mingguan untuk setiap siswa';

    public function handle()
    {
        $users = User::where('jabatan', 'Siswa')->get();

        foreach ($users as $user) {
            $user->jumlah_tunggakan = ($user->jumlah_tunggakan ?? 0) + 5000; // aman dari null
            $user->is_tunggakan = 1; // gunakan angka 1 untuk “ada tunggakan”
            $user->save();
        }

        $this->info('Tunggakan mingguan berhasil diperbarui.');
    }
}
