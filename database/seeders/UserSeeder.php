<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (!User::where('email', 'admin@bhinasosial.sch.id')->exists()) {
            $admin = User::create([
                'name' => 'Super Admin',
                'username' => 'superuser',
                'email' => 'admin@bhinasosial.sch.id',
                'password' => Hash::make('password'),
                'pin' => Hash::make('110995'),
                'verification_key' => Hash::make('ABCDEF'),
                'verification_key_plain' => 'ABCDEF',
                'verification_enabled' => true,
            ]);
            $admin->assignRole('super_admin');
        } else {
            User::where('email', 'admin@bhinasosial.sch.id')->update([
                'pin' => Hash::make('110995'),
                'verification_key' => Hash::make('ABCDEF'),
                'verification_key_plain' => 'ABCDEF',
                'verification_enabled' => true,
            ]);
        }

        // Sample: 1 role (guru)
        if (!User::where('email', 'guru@bhinasosial.sch.id')->exists()) {
            $guru = User::create([
                'name' => 'Guru Test',
                'username' => 'guru.test',
                'email' => 'guru@bhinasosial.sch.id',
                'password' => Hash::make('password'),
            ]);
            $guru->assignRole('guru');
        }

        // Sample: 2 roles (guru + wali_kelas)
        if (!User::where('email', 'wali@bhinasosial.sch.id')->exists()) {
            $wali = User::create([
                'name' => 'Wali Kelas Test',
                'username' => 'wali.test',
                'email' => 'wali@bhinasosial.sch.id',
                'password' => Hash::make('password'),
            ]);
            $wali->assignRole(['guru', 'wali_kelas']);
        }

        // Sample: operator (read-only data)
        if (!User::where('email', 'operator@bhinasosial.sch.id')->exists()) {
            $operator = User::create([
                'name' => 'Operator Test',
                'username' => 'operator.test',
                'email' => 'operator@bhinasosial.sch.id',
                'password' => Hash::make('password'),
            ]);
            $operator->assignRole('operator');
        }

        // Sample: keylock (bypass unlock dialog & generate keys)
        if (!User::where('email', 'keylock@bhinasosial.sch.id')->exists()) {
            $keylock = User::create([
                'name' => 'Keylock Test',
                'username' => 'keylock.test',
                'email' => 'keylock@bhinasosial.sch.id',
                'password' => Hash::make('password'),
            ]);
            $keylock->assignRole('keylock');
        }
    }
}
