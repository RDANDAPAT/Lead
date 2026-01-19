@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Leads</h4>
    <a href="{{ route('leads.create') }}" class="btn btn-success">Add Lead</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($leads as $lead)
        <tr>
            <td>{{ $lead->name }}</td>
            <td>{{ $lead->email }}</td>
            <td>{{ $lead->phone }}</td>
            <td>{{ $lead->status }}</td>
            <td>
                <a href="{{ route('leads.show', $lead->id) }}" class="btn btn-sm btn-primary">
                    View
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $leads->links() }}
@endsection
