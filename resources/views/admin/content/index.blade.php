@extends('layouts.admin')

@section('title', 'CMS Content Editor - Arzu Clinic CRM')

@section('content')
<div class="admin-top-bar">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 800; color: #0f172a;">Website Content Management (CMS)</h1>
        <p style="color: #64748b;">Edit website headings, banners, and multilingual text in English and Arabic.</p>
    </div>
</div>

<div style="display: flex; flex-direction: column; gap: 24px;">
    @foreach($contents as $c)
        <div class="card">
            <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 15px;">
                Key: <code style="color: var(--primary); background: #f0fdfa; padding: 2px 8px; border-radius: 4px;">{{ $c->key }}</code>
            </h3>

            <form action="{{ route('admin.content.update', $c->id) }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label class="form-label">English Content</label>
                        <textarea name="content_en" rows="3" class="form-control">{{ $c->content_en }}</textarea>
                    </div>
                    <div>
                        <label class="form-label">Arabic Content</label>
                        <textarea name="content_ar" rows="3" class="form-control" dir="rtl">{{ $c->content_ar }}</textarea>
                    </div>
                </div>
                <div style="margin-top: 15px; text-align: right;">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-floppy-disk"></i> Update Content
                    </button>
                </div>
            </form>
        </div>
    @endforeach
</div>
@endsection
