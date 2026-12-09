@extends('admin.layout')
@section('title', 'Testimonials')

@section('content')
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card-c p-4">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Patient</th><th>Feedback</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                    @forelse($testimonials as $t)
                        <tr>
                            <td><strong>{{ $t->name }}</strong><br><small class="text-muted-c">{{ collect([$t->city, $t->treatment])->filter()->join(' · ') }}</small><br><small class="text-warning">{{ str_repeat('★', $t->rating) }}</small></td>
                            <td class="small" style="max-width:340px">{{ $t->message }}</td>
                            <td><span class="badge rounded-pill text-bg-{{ $t->is_approved ? 'success' : 'warning' }}">{{ $t->is_approved ? 'Published' : 'Pending' }}</span></td>
                            <td class="text-end text-nowrap">
                                <form action="{{ route('admin.testimonials.toggle', $t) }}" method="POST" class="d-inline">@csrf @method('PATCH')
                                    <button class="btn btn-sm btn-light rounded-pill px-3" title="{{ $t->is_approved ? 'Hide' : 'Publish' }}"><i class="fa-solid {{ $t->is_approved ? 'fa-eye-slash' : 'fa-check text-success' }}"></i></button></form>
                                <form action="{{ route('admin.testimonials.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger rounded-pill px-3"><i class="fa-solid fa-trash"></i></button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted-c py-5">No testimonials yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $testimonials->links() }}
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card-c p-4">
            <h6 class="mb-3">Add Testimonial</h6>
            <form action="{{ route('admin.testimonials.store') }}" method="POST">@csrf
                <input name="name" class="form-control mb-2" placeholder="Patient name *" required>
                <input name="city" class="form-control mb-2" placeholder="City">
                <input name="treatment" class="form-control mb-2" placeholder="Treatment">
                <select name="rating" class="form-select mb-2">@for($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ str_repeat('★', $i) }}</option>@endfor</select>
                <textarea name="message" rows="4" class="form-control mb-3" placeholder="Feedback *" required></textarea>
                <button class="btn btn-primary-c w-100 py-2">Add &amp; Publish</button>
            </form>
            <p class="small text-muted-c mt-3 mb-0"><i class="fa-solid fa-circle-info me-1"></i>Only publish feedback that patients have agreed to share.</p>
        </div>
    </div>
</div>
@endsection
