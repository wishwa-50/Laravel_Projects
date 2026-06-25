<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop the old procedure first
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_store_plants_bulk;');

        // Create the new transaction-safe version
        DB::unprepared('
            CREATE PROCEDURE `sp_store_plants_bulk`(
                IN p_name VARCHAR(255),
                IN p_plant_type_id INT,
                IN p_plant_state_id INT,
                IN p_bulk_id INT,
                IN p_remark TEXT,
                IN p_count INT,
                IN p_start_code VARCHAR(50)
            )
            BEGIN
                DECLARE v_num INT DEFAULT 0;
                DECLARE v_prefix VARCHAR(50);
                DECLARE v_start_number INT;
                DECLARE v_current_code VARCHAR(50);
                DECLARE v_num_length INT;

                -- Extract numeric part and prefix
                SET v_start_number = CAST(REGEXP_SUBSTR(p_start_code, "[0-9]+$") AS UNSIGNED);
                SET v_prefix = REGEXP_REPLACE(p_start_code, "[0-9]+$", "");
                SET v_num_length = LENGTH(REGEXP_SUBSTR(p_start_code, "[0-9]+$"));

                -- Continue numbering if existing codes already present
                SELECT COALESCE(MAX(CAST(REGEXP_SUBSTR(plant_code, "[0-9]+$") AS UNSIGNED)), v_start_number - 1)
                INTO v_start_number
                FROM plants
                WHERE plant_code REGEXP CONCAT("^", v_prefix, "[0-9]+$");

                WHILE v_num < p_count DO
                    SET v_current_code = CONCAT(
                        v_prefix,
                        LPAD(v_start_number + v_num + 1, v_num_length, "0")
                    );

                    IF NOT EXISTS (SELECT 1 FROM plants WHERE plant_code = v_current_code) THEN
                        INSERT INTO plants (
                            name,
                            plant_code,
                            plant_type_id,
                            plant_state_id,
                            bulk_id,
                            remark,
                            created_at,
                            updated_at
                        )
                        VALUES (
                            CONCAT(p_name, " ", v_start_number + v_num + 1),
                            v_current_code,
                            p_plant_type_id,
                            p_plant_state_id,
                            p_bulk_id,
                            p_remark,
                            NOW(),
                            NOW()
                        );
                    END IF;

                    SET v_num = v_num + 1;
                END WHILE;
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_store_plants_bulk;');
    }
};
