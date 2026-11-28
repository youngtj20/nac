@props(['name' => 'body', 'label' => 'Content', 'value' => null, 'required' => false])

<div>
    <div class="mb-1.5 flex font-medium items-center justify-between">
        <label class="admin-label !mb-0">{{ $label }} @if($required)<span class="text-red-500">*</span>@endif</label>
        <span class="text-[10.5px] text-slate-400">Basic HTML formatting is supported</span>
    </div>

    <div data-editor>
        <div class="overflow-hidden rounded-lg border border-slate-300 bg-white focus-within:border-brand-500 focus-within:ring-4 focus-within:ring-brand-500/10">
            <div class="flex flex-wrap items-center gap-0.5 border-b border-slate-200 bg-slate-50 px-2 py-1.5">
                <button type="button" data-editor-cmd="bold" class="editor-toolbar-btn font-bold" title="Bold">B</button>
                <button type="button" data-editor-cmd="italic" class="editor-toolbar-btn italic" title="Italic">I</button>
                <button type="button" data-editor-cmd="underline" class="editor-toolbar-btn underline" title="Underline">U</button>
                <span class="mx-1 h-4 w-px bg-slate-200"></span>
                <button type="button" data-editor-cmd="formatBlock" data-editor-value="h2" class="editor-toolbar-btn" title="Heading 2">H2</button>
                <button type="button" data-editor-cmd="formatBlock" data-editor-value="h3" class="editor-toolbar-btn" title="Heading 3">H3</button>
                <button type="button" data-editor-cmd="formatBlock" data-editor-value="p" class="editor-toolbar-btn" title="Paragraph">P</button>
                <span class="mx-1 h-4 w-px bg-slate-200"></span>
                <button type="button" data-editor-cmd="insertUnorderedList" class="editor-toolbar-btn" title="Bulleted list">&bull; List</button>
                <button type="button" data-editor-cmd="insertOrderedList" class="editor-toolbar-btn" title="Numbered list">1. List</button>
                <button type="button" data-editor-cmd="createLink" class="editor-toolbar-btn" title="Insert link">Link</button>
                <button type="button" data-editor-cmd="formatBlock" data-editor-value="blockquote" class="editor-toolbar-btn" title="Blockquote">Quote</button>
                <span class="mx-1 h-4 w-px bg-slate-200"></span>
                <button type="button" data-editor-cmd="removeFormat" class="editor-toolbar-btn" title="Clear formatting">Clear</button>
            </div>
            <div contenteditable="true" data-editor-content class="admin-editor max-h-[560px] overflow-y-auto" spellcheck="true">{!! safe_html(old($name, $value)) !!}</div>
        </div>

        <textarea name="{{ $name }}" data-editor-input class="hidden">{{ old($name, $value) }}</textarea>
    </div>

    @error($name)
        <p class="mt-1 text-[11.5px] font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
