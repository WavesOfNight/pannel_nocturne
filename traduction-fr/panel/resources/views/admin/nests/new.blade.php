@extends('layouts.admin')

@section('title')
    Nouveau nest
@endsection

@section('content-header')
    <h1>Nouveau nest<small>Configure un nouveau nest à déployer sur tous les nœuds.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.nests') }}">Nests</a></li>
        <li class="active">Nouveau</li>
    </ol>
@endsection

@section('content')
<form action="{{ route('admin.nests.new') }}" method="POST">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Nouveau nest</h3>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label class="control-label">Nom</label>
                        <div>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" />
                            <p class="text-muted"><small>Un nom de catégorie explicite qui regroupe tous les eggs de ce nest.</small></p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Description</label>
                        <div>
                            <textarea name="description" class="form-control" rows="6">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    {!! csrf_field() !!}
                    <button type="submit" class="btn btn-primary pull-right">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
