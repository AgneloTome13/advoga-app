<?php

namespace Database\Seeders;

use App\Models\CaseUpdate;
use App\Models\Client;
use App\Models\Lawyer;
use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@escritorio.co.ao',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Advogados
        $lawyerUser1 = User::create([
            'name' => 'Dra. Ana Ferreira',
            'email' => 'ana.ferreira@escritorio.co.ao',
            'password' => Hash::make('password'),
            'role' => 'lawyer',
            'status' => 'active',
        ]);
        $lawyer1 = Lawyer::create([
            'user_id' => $lawyerUser1->id,
            'oab_number' => 'OA-1234',
            'specialty' => 'Direito Comercial',
        ]);

        $lawyerUser2 = User::create([
            'name' => 'Dr. Miguel Santos',
            'email' => 'miguel.santos@escritorio.co.ao',
            'password' => Hash::make('password'),
            'role' => 'lawyer',
            'status' => 'active',
        ]);
        $lawyer2 = Lawyer::create([
            'user_id' => $lawyerUser2->id,
            'oab_number' => 'OA-5678',
            'specialty' => 'Direito Laboral',
        ]);

        // Clientes
        $clientUser1 = User::create([
            'name' => 'João Kiala',
            'email' => 'joao.kiala@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'status' => 'active',
        ]);
        $client1 = Client::create([
            'user_id' => $clientUser1->id,
            'phone' => '923 000 111',
            'document_number' => '004587412LA042',
        ]);

        $clientUser2 = User::create([
            'name' => 'Empresa Muxima Lda',
            'email' => 'geral@muxima.co.ao',
            'password' => Hash::make('password'),
            'role' => 'client',
            'status' => 'active',
        ]);
        $client2 = Client::create([
            'user_id' => $clientUser2->id,
            'phone' => '222 300 400',
            'document_number' => '5417896230',
        ]);

        // Processos de exemplo
        $case1 = LegalCase::create([
            'case_number' => '2026/001',
            'title' => 'Ação de Cobrança de Dívida',
            'description' => 'Processo relativo à cobrança de valores em dívida por incumprimento contratual.',
            'status' => 'in_progress',
            'priority' => 'high',
            'client_id' => $client1->id,
            'lawyer_id' => $lawyer1->id,
        ]);

        CaseUpdate::create([
            'legal_case_id' => $case1->id,
            'user_id' => $lawyerUser1->id,
            'description' => 'Processo criado e documentação inicial recebida.',
            'visibility' => 'client',
        ]);
        CaseUpdate::create([
            'legal_case_id' => $case1->id,
            'user_id' => $lawyerUser1->id,
            'description' => 'Petição inicial submetida no tribunal.',
            'visibility' => 'client',
        ]);
        CaseUpdate::create([
            'legal_case_id' => $case1->id,
            'user_id' => $lawyerUser1->id,
            'description' => 'Nota interna: aguardar resposta da contraparte antes de avançar.',
            'visibility' => 'internal',
        ]);

        $case2 = LegalCase::create([
            'case_number' => '2026/002',
            'title' => 'Rescisão de Contrato de Trabalho',
            'description' => 'Assessoria jurídica em processo de rescisão de contrato de trabalho.',
            'status' => 'awaiting_documents',
            'priority' => 'normal',
            'client_id' => $client2->id,
            'lawyer_id' => $lawyer2->id,
        ]);

        CaseUpdate::create([
            'legal_case_id' => $case2->id,
            'user_id' => $lawyerUser2->id,
            'description' => 'Processo criado. Aguarda-se envio de documentação laboral pelo cliente.',
            'visibility' => 'client',
        ]);

        $case3 = LegalCase::create([
            'case_number' => '2026/003',
            'title' => 'Consultoria Contratual',
            'description' => 'Revisão e elaboração de contrato comercial.',
            'status' => 'new',
            'priority' => 'low',
            'client_id' => $client1->id,
            'lawyer_id' => $lawyer1->id,
        ]);

        CaseUpdate::create([
            'legal_case_id' => $case3->id,
            'user_id' => $lawyerUser1->id,
            'description' => 'Processo criado.',
            'visibility' => 'client',
        ]);
    }
}
