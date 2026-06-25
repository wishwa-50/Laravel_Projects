<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Throwable;

trait CommonCRUDTrait
{
    public function commonCreate($input, $model)
    {
        try {
            DB::beginTransaction();
            $input['created_by'] = auth()->user()->id;

            if (is_string($model)) {
                $model = new $model();
            }

            $data = $model::create($input);
            DB::commit();

            return $data;
        } catch (Throwable $th) {
            DB::rollBack();
            // Extract only the error description
            $fullMessage = $th->getMessage();
            preg_match('/SQLSTATE\[\w+\]:.*?:\s\d+\s(.*)\s\(Connection:/', $fullMessage, $matches);
            $cleanMessage = $matches[1] ?? 'A database error occurred.';

            return [
                'success' => false,
                'error' => $cleanMessage
            ];
        }
    }

    public function commonUpdate($id, $input, $model)
    {
        try {
            DB::beginTransaction();
            $input['updated_by'] = auth()->user()->id;
            $data = $model::find($id);

            if ($data) {
                $data->update($input);
                DB::commit();

                return $data;
            }

            return [
                'success' => false,
                'error' => 'Record not found'
            ];
        } catch (Throwable $th) {
            DB::rollBack();
            // Extract only the error description
            $fullMessage = $th->getMessage();
            preg_match('/SQLSTATE\[\w+\]:.*?:\s\d+\s(.*)\s\(Connection:/', $fullMessage, $matches);
            $cleanMessage = $matches[1] ?? 'A database error occurred.';

            return [
                'success' => false,
                'error' => $cleanMessage
            ];
        }
    }


    protected function capitalizeFields(array $input, array $fields)
    {
        foreach ($fields as $field) {
            if (isset($input[$field])) {
                $input[$field] = ucwords(strtolower($input[$field]));
            }
        }
        return $input;
    }
}
