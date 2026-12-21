<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CmsMenu;
use App\Models\CmsMenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CmsMenuController extends Controller
{
    public function index(): View
    {
        $menus = CmsMenu::query()->withCount('items')->orderBy('name')->paginate(20);

        return view('dashboard.cms.menus.index', compact('menus'));
    }

    public function create(): View
    {
        return view('dashboard.cms.menus.form', ['menu' => new CmsMenu(), 'items' => collect()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMenu($request);

        DB::transaction(function () use ($validated) {
            $menu = CmsMenu::create([
                'name' => $validated['name'],
                'location' => $validated['location'] ?: null,
            ]);
            $this->saveItems($menu, $validated['items'] ?? []);
        });

        return redirect()->route('admin.cms.menus.index')->with('success', 'Menu created successfully.');
    }

    public function edit(CmsMenu $menu): View
    {
        $items = $menu->items()->with('parent')->get();

        return view('dashboard.cms.menus.form', compact('menu', 'items'));
    }

    public function update(Request $request, CmsMenu $menu): RedirectResponse
    {
        $validated = $this->validateMenu($request, $menu);

        DB::transaction(function () use ($validated, $menu) {
            $menu->update([
                'name' => $validated['name'],
                'location' => $validated['location'] ?: null,
            ]);
            $this->saveItems($menu, $validated['items'] ?? []);
        });

        return redirect()->route('admin.cms.menus.index')->with('success', 'Menu updated successfully.');
    }

    public function destroy(CmsMenu $menu): RedirectResponse
    {
        $menu->delete();

        return redirect()->route('admin.cms.menus.index')->with('success', 'Menu deleted successfully.');
    }

    private function validateMenu(Request $request, ?CmsMenu $menu = null): array
    {
        $locationRule = Rule::unique('cms_menus', 'location');
        if ($menu) {
            $locationRule->ignore($menu->id);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'location' => ['nullable', 'string', Rule::in(['header', 'footer', 'footer_services', 'footer_legal']), $locationRule],
            'items' => ['nullable', 'array', 'max:80'],
            'items.*.id' => ['nullable', 'integer'],
            'items.*.title' => ['required', 'string', 'max:120'],
            'items.*.url' => ['required', 'string', 'max:500', 'regex:/^(https?:\/\/|\/(?!\/)|#|mailto:|tel:)/i'],
            'items.*.parent_id' => ['nullable', 'integer'],
            'items.*.target' => ['required', Rule::in(['_self', '_blank'])],
            'items.*.sort_order' => ['required', 'integer', 'min:0', 'max:999999'],
            'items.*.is_visible' => ['sometimes', 'boolean'],
        ]);

        $rows = $validated['items'] ?? [];
        $itemsById = [];
        $submittedIds = [];
        foreach ($rows as $index => $item) {
            if (empty($item['id'])) {
                continue;
            }

            $record = $menu
                ? $menu->allItems()->whereKey($item['id'])->first()
                : null;

            if (!$record || in_array($record->id, $submittedIds, true)) {
                throw ValidationException::withMessages([
                    "items.{$index}.id" => 'The selected menu item is invalid or appears more than once.',
                ]);
            }

            $submittedIds[] = $record->id;
            $itemsById[$record->id] = $index;
        }

        foreach ($rows as $index => $item) {
            $parentId = $item['parent_id'] ?? null;
            if (!$parentId) {
                continue;
            }

            $parentIndex = $itemsById[$parentId] ?? null;
            if ($parentIndex === null || !empty($rows[$parentIndex]['parent_id'])) {
                throw ValidationException::withMessages([
                    "items.{$index}.parent_id" => 'Submenus must be nested directly under a top-level menu item.',
                ]);
            }
        }

        return $validated;
    }

    private function saveItems(CmsMenu $menu, array $items): void
    {
        $retainedIds = [];

        foreach ($items as $item) {
            $id = $item['id'] ?? null;
            $record = $id
                ? $menu->items()->whereKey($id)->firstOrFail()
                : new CmsMenuItem(['cms_menu_id' => $menu->id]);
            $record->fill([
                'title' => $item['title'],
                'url' => $item['url'],
                'parent_id' => $item['parent_id'] ?: null,
                'target' => $item['target'],
                'sort_order' => $item['sort_order'],
                'is_visible' => (bool) ($item['is_visible'] ?? false),
            ]);
            $menu->items()->save($record);
            $retainedIds[] = $record->id;
        }

        $itemsToDelete = $menu->allItems();
        if ($retainedIds) {
            $itemsToDelete->whereNotIn('id', $retainedIds);
        }
        $itemsToDelete->delete();
    }
}
