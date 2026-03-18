@extends('layout.layout')

@section ('title', 'Nieuwe cursus')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Cursus toevoegen</h4>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="/addcourse" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="title" class="form-label">Titel</label>
                                <input type="text" id="title" name="title" class="form-control"
                                    placeholder="Voer de cursustitel in">
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Beschrijving</label>
                                <textarea id="description" name="description" class="form-control" rows="4"
                                    placeholder="Voer een beschrijving in"></textarea>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" id="active" name="active" class="form-check-input" value="1">
                                <label for="active" class="form-check-label">Actief</label>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Cursus opslaan</button>
                                <a href="/" class="btn btn-secondary">Annuleren</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection