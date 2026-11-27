<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Arquivo;
use App\Models\Member;
use App\Models\PrayerRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! config('ibrsp.demo') || ! str_ends_with((string) config('ibrsp.admin_email'), '@ibrsp.test')) {
            throw new \RuntimeException('Demonstração exige IBRSP_DEMO=true e administrador @ibrsp.test.');
        }
        $this->call(RolesAndAdminSeeder::class);
        $admin = User::where('email', config('ibrsp.admin_email'))->firstOrFail();
        Member::firstOrCreate(['user_id' => $admin->id], ['name' => $admin->name, 'email' => $admin->email]);
        $names = ['Ana Exemplo', 'Bruno Exemplo', 'Clara Exemplo', 'Daniel Exemplo', 'Elisa Exemplo', 'Felipe Exemplo'];
        $memberPassword = config('ibrsp.member_password');
        if (! $memberPassword) {
            throw new \RuntimeException('Defina IBRSP_MEMBER_PASSWORD antes de criar a demonstração.');
        }
        foreach ($names as $index => $name) {
            $member = User::firstOrCreate(['email' => 'membro'.($index + 1).'@ibrsp.test'], [
                'name' => $name, 'password' => $memberPassword, 'email_verified_at' => now(),
            ]);
            $member->assignRole('Membro');
            Member::firstOrCreate(['user_id' => $member->id], ['name' => $member->name, 'email' => $member->email]);
        }
        Announcement::firstOrCreate(['title' => 'Bem-vindo à nossa área de membros'], [
            'user_id' => $admin->id, 'pinned' => true, 'published_at' => now()->subDay(),
            'body' => 'Este é um ambiente de demonstração. Aqui você poderá acompanhar os comunicados, consultar os materiais das aulas, encontrar os irmãos e compartilhar motivos de oração. Todos os nomes e pedidos desta apresentação são fictícios.',
        ]);
        Announcement::firstOrCreate(['title' => 'A Palavra também faz parte da nossa semana'], [
            'user_id' => $admin->id, 'published_at' => now(),
            'body' => 'Exemplo de comunicado: as apresentações da Escola Bíblica Dominical podem ser organizadas por série, professor e data, facilitando a revisão dos estudos em casa.',
        ]);
        $member = User::where('email', 'membro1@ibrsp.test')->firstOrFail();
        PrayerRequest::firstOrCreate(['subject' => 'Crescer juntos no conhecimento da Palavra'], [
            'user_id' => $member->id, 'person' => 'Nossa comunidade (exemplo)', 'categories' => ['Vida espiritual', 'Leitura bíblica'],
            'body' => 'Pedido fictício de demonstração: oremos para que o estudo da Palavra fortaleça nossa fé e nossa comunhão.',
            'audience' => 'membros', 'status' => 'em_oracao',
        ]);
        PrayerRequest::firstOrCreate(['subject' => 'Gratidão pela comunhão entre os irmãos'], [
            'user_id' => $member->id, 'person' => 'Nossa comunidade (exemplo)', 'categories' => ['Ação de graças'],
            'body' => 'Exemplo fictício de ação de graças para conhecer o acompanhamento dos pedidos.',
            'audience' => 'membros', 'status' => 'respondido',
        ]);
        Arquivo::firstOrCreate(['name' => 'Como organizar os materiais da EBD'], [
            'user_id' => $admin->id, 'category' => 'ebd', 'series' => 'Conhecendo a biblioteca',
            'description' => 'Exemplo de organização: adicione as apresentações por série, professor e data. A pasta original de EBD foi identificada e está documentada para a importação posterior.',
            'external_url' => 'https://reformadasp.org/nossa-fe/', 'size' => 0, 'disk' => 'local',
        ]);
    }
}
