<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;

class MigrateHJVentureDatabase extends Command
{
    protected $signature = 'app:migrate-h-j-venture-database';
    protected $description = 'Migrate data from legacy DB to new customers table, with detailed error logging';

    public function handle()
    {
        $this->info('Starting migration...');
        Log::info('--- Migration started at ' . now()->toDateTimeString() . ' ---');

        DB::connection('second_db')
          ->table('customer')
          ->orderBy('id')
          ->chunkById(500, function ($rows) {

              Log::info('Processing chunk: source IDs '
                . $rows->first()->id . ' → ' . $rows->last()->id
                . ' — total ' . count($rows) . ' rows');

              $batch = [];

              foreach ($rows as $row) {
                  $batch[] = $this->mapRowToNew($row);
              }

              if (empty($batch)) {
                  Log::warning('Chunk starting at source id '
                    . $rows->first()->id . ' produced empty batch.');
                  return;
              }

              try {
                  DB::connection('mysql')
                    ->table('customers')
                    ->insert($batch);

                  Log::info('Bulk insert succeeded: inserted ' . count($batch) . ' rows, source IDs '
                    . $rows->first()->id . ' → ' . $rows->last()->id);

              } catch (QueryException $e) {
                  // Log error with full SQL and bindings if possible
                  $sql = method_exists($e, 'getRawSql')
                         ? $e->getRawSql()
                         : $e->getSql();

                  Log::error('Bulk insert failed for chunk source IDs '
                    . $rows->first()->id . ' → ' . $rows->last()->id
                    . '. SQL: ' . $sql
                    . '. Error: ' . $e->getMessage());

                  // Fallback: try per‑row insert, to isolate bad records
                  foreach ($batch as $i => $record) {
                      try {
                          DB::connection('mysql')
                            ->table('customers')
                            ->insert($record);

                      } catch (QueryException $eRow) {
                          $rowInfo = json_encode($record, JSON_UNESCAPED_UNICODE);
                          $rawSqlRow = method_exists($eRow, 'getRawSql')
                                       ? $eRow->getRawSql()
                                       : null;

                          Log::error(' Row insert failed for record index ' . $i
                            . ' (source id ~ ' . ($rows[$i]->id ?? 'unknown') . '). '
                            . 'Error: ' . $eRow->getMessage()
                            . ($rawSqlRow ? ' | SQL: ' . $rawSqlRow : '')
                            . ' | Data: ' . $rowInfo);
                          // optionally: collect failed rows into a separate table or file
                      }
                  }
              }

          }, 'id');

        Log::info('--- Migration finished at ' . now()->toDateTimeString() . ' ---');
        $this->info('Migration completed — check log for details.');
    }

    protected function mapRowToNew($row)
    {
        return [
            'code'                => $row->code ?? '',
            'nic'                 => $row->nic ?? '',
            'branch_id'           => $row->branch_id ?? 1,
            'province_id'         => null,
            'district_id'         => null,
            'city_id'             => null,
            'city'                => null,
            'postal_code'         => null,
            'full_name'           => $row->full_name ?? '',
            'name_with_initial'   => $row->cname ?? '',
            'gender'              => in_array(strtolower($row->gender), ['male','female','other'])
                                      ? strtolower($row->gender)
                                      : 'other',
            'dob'                 => $row->dob ?? null,
            'religion'            => null,
            'nationality'         => null,
            'permanent_address'   => $row->cadd ?? null,
            'residential'         => $row->office_address ?? null,
            'marital_status'      => null,
            'mobile_no'           => $row->mobile ?? null,
            'land_line'           => $row->tel ?? null,
            'image'               => null,
            'status'              => 'pending',
            'joining_fee'         => null,
            'joining_date'        => null,
            'created_by'          => null,
            'updated_by'          => null,
            'deleted_by'          => null,
            'deleted_at'          => null,
            'group_member_status' => 'not-member',
            'g_s_division_name_id'=> null,
            'title_id'            => null,
            'meber_fee_user'      => null,
            'created_at'          => now(),
            'updated_at'          => now(),
        ];
    }
}
