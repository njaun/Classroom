@extends('layouts.app')
@section('title', 'New Class')
@section('content')
<div class="page-header">
    <div class="page-title">Create a class</div>
    <div class="page-subtitle">Set up a new classroom for your students</div>
</div>

<div class="page-body">
    <div style="max-width:520px;">
        @if($errors->any())
        <div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        @endif

        <div class="card">
            <form method="POST" action="{{ route('classes.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Class name</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name') }}" required placeholder="e.g. Mathematics 10A">
                </div>
                <div class="form-group">
                    <label class="form-label">Description <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                    <textarea name="description" class="form-textarea" placeholder="What is this class about?">{{ old('description') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Accent color</label>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:4px;">
                        @foreach(['#6366f1','#ec4899','#f59e0b','#22c55e','#06b6d4','#ef4444','#8b5cf6','#f97316'] as $color)
                        <label style="cursor:pointer;">
                            <input type="radio" name="color" value="{{ $color }}" style="display:none;" {{ old('color','#6366f1')===$color?'checked':'' }}>
                            <div style="width:26px;height:26px;border-radius:50%;background:{{ $color }};border:2px solid transparent;transition:.15s;" class="color-swatch" data-color="{{ $color }}"></div>
                        </label>
                        @endforeach
                    </div>
                </div>
                <div class="flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">Create class</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('input[name="color"]').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.color-swatch').forEach(s => s.style.borderColor = 'transparent');
            radio.nextElementSibling.style.borderColor = '#fff';
        });
        if (radio.checked) radio.nextElementSibling.style.borderColor = '#fff';
    });
</script>
@endpush
@endsection
