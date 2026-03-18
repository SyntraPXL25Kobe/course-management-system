@extends('layout.layout')

@section ('title', 'Cursussen')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Cursussen</h2>
        <a href="/addcourse" class="btn btn-primary">Nieuwe cursus</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if($courses->isEmpty())
        <div class="alert alert-info">Er zijn geen actieve cursussen.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Titel</th>
                        <th>Beschrijving</th>
                        <th>Actief</th>
                        <th>Aangemaakt op</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->title }}</td>
                            <td>{{ $course->description }}</td>
                            <td>
                                @if($course->active)
                                    <span class="badge bg-success">Ja</span>
                                @else
                                    <span class="badge bg-secondary">Nee</span>
                                @endif
                            </td>
                            <td>{{ $course->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

@endsection