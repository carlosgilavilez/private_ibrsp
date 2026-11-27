<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('source_key')->nullable()->unique();
            $table->string('source_label')->nullable();
            $table->json('source_data')->nullable();
            $table->string('name')->index();
            $table->string('email')->nullable()->index();
            foreach (['telefone', 'aniversario', 'endereco', 'profissao', 'filhos', 'foto', 'motivo_exclusao'] as $field) {
                $table->string($field)->nullable();
            }
            $table->timestamps();
            $table->softDeletes();
        });

        $users = DB::table('users')->whereNull('deleted_at')
            ->whereNotIn('email', config('ibrsp.directory_hidden_emails', []))
            ->whereIn('id', DB::table('model_has_roles')->where('model_type', App\Models\User::class)
                ->whereIn('role_id', DB::table('roles')->whereIn('name', ['Membro', 'Miembro', 'Admin', 'Administrador', 'Líder', 'Lider'])->select('id'))->select('model_id'))
            ->get();
        foreach ($users as $user) {
            $record = ['id' => $user->id, 'user_id' => $user->id, 'source_key' => 'legacy-user:'.$user->id, 'source_label' => 'Cadastro existente', 'created_at' => $user->created_at, 'updated_at' => $user->updated_at];
            foreach (['name', 'email', 'telefone', 'aniversario', 'endereco', 'profissao', 'filhos', 'foto'] as $field) {
                $record[$field] = $user->$field ?? null;
            }
            DB::table('members')->insert($record);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
