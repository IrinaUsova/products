<?php

use App\Models\Status;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('name');
            $table->softDeletes();
        });

        Status::create(['id' => 1, 'name' => 'new', 'created_at' => now(), 'updated_at' => now()]);
        Status::create(['id' => 2, 'name' => 'in_progress', 'created_at' => now(), 'updated_at' => now()]);
        Status::create(['id' => 3, 'name' => 'success', 'created_at' => now(), 'updated_at' => now()]);
        Status::create(['id' => 4, 'name' => 'failed', 'created_at' => now(), 'updated_at' => now()]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('statuses');
    }
};
