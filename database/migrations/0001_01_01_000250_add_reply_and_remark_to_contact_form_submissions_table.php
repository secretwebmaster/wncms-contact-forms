<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('contact_form_submissions')) {
            Schema::table('contact_form_submissions', function (Blueprint $table) {
                $table->text('reply')->nullable();
                $table->text('remark')->nullable();
            });

            $superadmin = Role::firstOrCreate(['name' => 'superadmin']);
            $admin = Role::firstOrCreate(['name' => 'admin']);
            $permission = Permission::firstOrCreate(['name' => 'contact_form_submission_edit']);
            if ($superadmin) {
                $superadmin->givePermissionTo($permission);
            }
            if ($admin) {
                $admin->givePermissionTo($permission);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_form_submissions');
    }
};
