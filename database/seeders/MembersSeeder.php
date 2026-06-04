<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class MembersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            ['name' => 'John Arcie B. Abacial', 'email' => 'arcie@mcc.edu.ph', 'member_key' => 'arcie'],
            ['name' => 'Jhian Ambert S. Cunanan', 'email' => 'jhian@mcc.edu.ph', 'member_key' => 'jhian'],
            ['name' => 'Alden Euan Raine B. Cruz', 'email' => 'alden@mcc.edu.ph', 'member_key' => 'alden'],
            ['name' => 'Febbie Ann C. Escoto', 'email' => 'febbie@mcc.edu.ph', 'member_key' => 'febbie'],
            ['name' => 'Abdul-Harry H. Mohammad', 'email' => 'harry@mcc.edu.ph', 'member_key' => 'harry'],
            ['name' => 'Justin M. Quiambao', 'email' => 'justin@mcc.edu.ph', 'member_key' => 'justin'],
            ['name' => 'Andres Sebastian E. Soriano', 'email' => 'andres@mcc.edu.ph', 'member_key' => 'andres'],
            ['name' => 'Marian Sofie M. Suba', 'email' => 'marian@mcc.edu.ph', 'member_key' => 'marian'],
        ];

        foreach ($members as $member) {
            User::firstOrCreate(
                ['email' => $member['email']],
                [
                    'name' => $member['name'],
                    'password' => Hash::make('12345678'),
                    'member_key' => $member['member_key'],
                ]
            );
        }
    }
}
