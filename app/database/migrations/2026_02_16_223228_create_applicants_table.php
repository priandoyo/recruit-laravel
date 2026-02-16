<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('applicants', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('university');
        $table->string('status');
        $table->timestamps();
    });

    DB::table('applicants')->insert([
        ['name'=>'Andi','university'=>'UGM','status'=>'Accepted'],
        ['name'=>'Budi','university'=>'UI','status'=>'Rejected'],
        ['name'=>'Siti','university'=>'ITB','status'=>'Accepted'],
        ['name'=>'Rina','university'=>'BINUS','status'=>'Rejected'],
        ['name'=>'Dodi','university'=>'UGM','status'=>'Accepted'],
        ['name'=>'Tina','university'=>'ITS','status'=>'Rejected'],
        ['name'=>'Fajar','university'=>'UNPAD','status'=>'Accepted'],
        ['name'=>'Ayu','university'=>'UNDIP','status'=>'Rejected'],
        ['name'=>'Rudi','university'=>'UB','status'=>'Accepted'],
        ['name'=>'Maya','university'=>'UI','status'=>'Rejected'],
    ]);
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
