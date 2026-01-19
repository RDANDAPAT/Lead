@extends('layouts.app')

@section('content')
<div class="card">
    {{-- <div class=""> --}}
        <div class="card-header d-flex justify-content-between">
            <h5>Create Lead</h5>
            <a href="{{route('leads.index')}}" class="btn btn-secondary btn-sm">Back</a>
        </div>
    {{-- </div> --}}
    <div class="card-body">
        <form method="POST" action="{{ route('leads.store') }}">
            @csrf
        <div class="row">
            <div class="mb-3 col-md-4">
                <label>Name</label>
                <input name="name" class="form-control" value="{{ old('name') }}">
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3 col-md-4">
                <label>Email</label>
                <input name="email" class="form-control" value="{{ old('email') }}">
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3 col-md-4">
                <label>Phone</label>
                <input name="phone" class="form-control" value="{{ old('phone') }}">
                @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
        </div>
        <div class="d-flex flex-row-reverse">
            <button class="btn btn-primary">Save</button>
        </div>
        </form>
    </div>
</div>
@endsection
