<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Give the "user" role to accounts registered before sign-up assigned it.
     * Accounts that already have any role are left alone.
     */
    public function up(): void
    {
        $usersWithoutRoles = DB::table('users')
            ->whereNotExists(fn ($query) => $query->from('model_has_roles')
                ->whereColumn('model_has_roles.model_id', 'users.id')
                ->where('model_has_roles.model_type', User::class));

        // Nothing to do on a fresh install, where migrations run before the seeders.
        if ($usersWithoutRoles->doesntExist()) {
            return;
        }

        $roleId = DB::table('roles')->where('name', 'user')->where('guard_name', 'web')->value('id');

        // Fail instead of skipping, or the migration would be marked as run
        // while these accounts still have no role.
        throw_unless($roleId, RuntimeException::class, 'The "user" role is missing. Run "php artisan db:seed --class=RolePermissionSeeder", then migrate again.');

        DB::table('model_has_roles')->insertUsing(
            ['role_id', 'model_type', 'model_id'],
            $usersWithoutRoles->selectRaw('?::bigint, ?::varchar, users.id', [$roleId, User::class]),
        );
    }

    /**
     * Not reversible: these accounts can't be told apart from those that got
     * the role at sign-up.
     */
    public function down(): void
    {
        //
    }
};
