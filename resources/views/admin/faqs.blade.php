@extends('admin.layout')
@section('title', 'FAQs')

@section('content')
<div class="row g-4">
    <div class="col-xl-8">
        @foreach($faqs as $f)
            <div class="card-c p-4 mb-3">
                <form action="{{ route('admin.faqs.update', $f) }}" method="POST">@csrf @method('PUT')
                    <div class="d-flex gap-2 mb-2">
                        <input type="number" name="sort_order" value="{{ $f->sort_order }}" class="form-control" style="width:80px" title="Order">
                        <input name="question" value="{{ $f->question }}" class="form-control fw-semibold" required>
                    </div>
                    <textarea name="answer" rows="3" class="form-control mb-2" required>{{ $f->answer }}</textarea>
                    <div class="d-flex justify-content-end gap-2">
                        <button class="btn btn-sm btn-primary-c px-3 py-2">Save</button>
                        <button type="submit" form="del{{ $f->id }}" class="btn btn-sm btn-light text-danger px-3 py-2"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </form>
                <form id="del{{ $f->id }}" action="{{ route('admin.faqs.destroy', $f) }}" method="POST" onsubmit="return confirm('Delete this FAQ?')">@csrf @method('DELETE')</form>
            </div>
        @endforeach
    </div>
    <div class="col-xl-4">
        <div class="card-c p-4">
            <h6 class="mb-3">Add FAQ</h6>
            <form action="{{ route('admin.faqs.store') }}" method="POST">@csrf
                <input name="question" class="form-control mb-2" placeholder="Question *" required>
                <textarea name="answer" rows="5" class="form-control mb-3" placeholder="Answer *" required></textarea>
                <button class="btn btn-primary-c w-100 py-2">Add FAQ</button>
            </form>
            <p class="small text-muted-c mt-3 mb-0">The first 5 FAQs appear on the home page; all appear on the Contact page.</p>
        </div>
    </div>
</div>
@endsection
