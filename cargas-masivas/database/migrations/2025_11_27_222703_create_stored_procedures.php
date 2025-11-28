<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::unprepared("
            DROP PROCEDURE IF EXISTS sp_process_massive_load;
            CREATE PROCEDURE sp_process_massive_load()
            BEGIN
                -- Ensure temp_import exists or handle it. 
                -- Since it is a temporary table created in the session, we assume it exists.
                -- If it does not exist, this SP will fail at runtime, which is expected.
                
                INSERT INTO people (first_name, last_name, second_last_name, created_at, updated_at)
                SELECT DISTINCT t.first_name, t.last_name, t.second_last_name, NOW(), NOW()
                FROM temp_import t
                LEFT JOIN people p ON p.first_name = t.first_name AND p.last_name = t.last_name AND (p.second_last_name = t.second_last_name OR (p.second_last_name IS NULL AND t.second_last_name IS NULL))
                WHERE p.id IS NULL;

                INSERT INTO phones (person_id, phone_number, created_at, updated_at)
                SELECT p.id, t.phone_number, NOW(), NOW()
                FROM temp_import t
                JOIN people p ON p.first_name = t.first_name AND p.last_name = t.last_name AND (p.second_last_name = t.second_last_name OR (p.second_last_name IS NULL AND t.second_last_name IS NULL))
                WHERE t.phone_number IS NOT NULL AND t.phone_number != '';

                INSERT INTO addresses (person_id, street, exterior_number, interior_number, neighborhood, postal_code, created_at, updated_at)
                SELECT p.id, t.street, t.exterior_number, t.interior_number, t.neighborhood, t.postal_code, NOW(), NOW()
                FROM temp_import t
                JOIN people p ON p.first_name = t.first_name AND p.last_name = t.last_name AND (p.second_last_name = t.second_last_name OR (p.second_last_name IS NULL AND t.second_last_name IS NULL));
                
                -- TRUNCATE TABLE temp_import; -- Not needed if we drop the temp table after use
            END;
        ");

        DB::unprepared("
            DROP PROCEDURE IF EXISTS sp_get_people;
            CREATE PROCEDURE sp_get_people(IN p_limit INT, IN p_offset INT)
            BEGIN
                SELECT * FROM people LIMIT p_limit OFFSET p_offset;
            END;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_process_massive_load");
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_get_people");
    }
};
