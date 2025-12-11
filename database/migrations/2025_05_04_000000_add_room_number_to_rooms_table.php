<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRoomNumberToRoomsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('rooms', 'room_number')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->string('room_number')->nullable()->after('id');
                $table->unique('room_number');
            });
        }
    }

    public function down()
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropUnique(['room_number']);
            $table->dropColumn('room_number');
        });
    }

}
