<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\ActivityLog; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    /**
     * Display all settings.
     */
    public function index()
    {
        $settings = Setting::orderBy('key')->get();

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update settings in bulk.
     */
    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);
        $changes = [];

        DB::beginTransaction();
        try {
            foreach ($data as $key => $value) {
                $setting = Setting::where('key', $key)->first();
                if ($setting && $setting->value !== (string) $value) {
                    $setting->update(['value' => $value]);
                    $changes[] = "Changed '{$key}' from '{$setting->value}' to '{$value}'";
                }
            }

            $booleans = Setting::where('type', 'boolean')->get();
            foreach ($booleans as $bool) {
                $newValue = $request->has($bool->key) ? '1' : '0';
                if ($bool->value !== $newValue) {
                    $bool->update(['value' => $newValue]);
                    $changes[] = "Toggled '{$bool->key}' from '{$bool->value}' to '{$newValue}'";
                }
            }

            DB::commit();

            if (!empty($changes)) {
                ActivityLog::record(
                    'Update Settings',
                    'Applied bulk configuration changes. Changes: ' . implode('; ', array_slice($changes, 0, 5)) . (count($changes) > 5 ? ' and more...' : '')
                );
            }

            return back()->with('success', 'System settings updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error applying changes. Database rollback initiated.');
        }
    }
}
