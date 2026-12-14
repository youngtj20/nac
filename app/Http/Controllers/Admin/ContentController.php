<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContentController extends Controller
{
    public function edit(): View
    {
        $fields = config('site_content.fields', []);
        $saved = settings();

        $groups = collect(config('site_content.groups', []))->map(function (array $group) use ($fields, $saved) {
            $group['fields'] = collect($group['fields'])
                ->mapWithKeys(function (string $key) use ($fields, $saved) {
                    $field = $fields[$key] ?? ['label' => $key, 'type' => 'text', 'default' => ''];
                    $storedKey = "content.{$key}";
                    $hasStored = array_key_exists($storedKey, $saved);
                    $stored = $hasStored ? $saved[$storedKey] : null;
                    $field['key'] = $key;
                    $field['value'] = $hasStored ? (string) $stored : ($field['default'] ?? '');
                    $field['stored'] = $stored;
                    $field['id'] = str_replace('.', '_', $key);

                    return [$key => $field];
                });

            return $group;
        });

        return view('admin.content.edit', compact('groups'));
    }

    public function update(Request $request): RedirectResponse
    {
        $fields = config('site_content.fields', []);
        $input = $request->input('content', []);
        $files = $request->file('content', []);
        $remove = $request->input('remove', []);

        foreach ($fields as $key => $field) {
            $type = $field['type'] ?? 'text';

            if ($type === 'toggle') {
                Setting::updateOrCreate(
                    ['key' => "content.{$key}"],
                    ['value' => ! empty($input[$key]) ? '1' : '0', 'group' => 'content']
                );

                continue;
            }

            if ($type === 'image') {
                if (! empty($remove[$key])) {
                    $current = setting("content.{$key}");

                    if ($current) {
                        delete_media($current);
                    }

                    Setting::query()->where('key', "content.{$key}")->delete();
                    continue;
                }

                $file = $files[$key] ?? null;

                if ($file) {
                    Validator::make(['file' => $file], [
                        'file' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                    ], [], ['file' => strtolower($field['label'] ?? $key)])->validate();

                    $path = upload_media($file, 'content', setting("content.{$key}"));

                    Setting::updateOrCreate(
                        ['key' => "content.{$key}"],
                        ['value' => $path, 'group' => 'content']
                    );
                }

                continue;
            }

            if (! array_key_exists($key, $input)) {
                continue;
            }

            Setting::updateOrCreate(
                ['key' => "content.{$key}"],
                ['value' => $input[$key], 'group' => 'content']
            );
        }

        return redirect()->route('admin.content.edit')->with('status', 'Site content saved.');
    }
}
