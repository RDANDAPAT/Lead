@extends('layouts.app')

@section('content')
<div class="d-flex">
        <div class="card mb-4 w-25">
            <div class="card-header">Lead Details</div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $lead->name }}</p>
                <p><strong>Email:</strong> {{ $lead->email }}</p>
                <p><strong>Phone:</strong> {{ $lead->phone }}</p>
                <p><strong>Status:</strong> {{ $lead->status }}</p>
            </div>
        </div>

        <div class="card mb-4 w-75 ms-2">
            <div class="card-header d-flex justify-content-between"><span>Add Note</span> <a href="{{route('leads.index')}}" class="btn btn-secondary btn-sm">Back</a></div>
            <div class="card-body">
                <form method="POST" action="{{ route('leads.notes.store', $lead->id) }}">
                    @csrf

                    <div class="mb-3">
                        <textarea name="note" class="form-control" rows="5"></textarea>
                        @error('note') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="d-flex flex-row-reverse">
                        <button class="btn btn-primary">Add Note</button>
                    </div>
                </form>
            </div>
        </div>
</div>



<div class="card">
    <div class="card-header">Notes</div>
    <div class="card-body">
        @forelse($lead->notes as $note)
            <div class="border p-2 mb-2">
                {{ $note->note }}
                <br>
                <small class="text-muted">{{ $note->created_at->diffForHumans() }}</small>
            </div>
        @empty
            <p>No notes found.</p>
        @endforelse
    </div>
</div>
@endsection
